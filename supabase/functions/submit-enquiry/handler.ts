/**
 * submit-enquiry – request handler.
 *
 * Flow: CORS check → JSON body → validate → honeypot → hash IP → rate limit
 *       → save to public.enquiries → reply success → send both emails in the
 *       background → mark email_sent = true.
 *
 * The enquiry is always saved before any email is attempted, and an email
 * failure never changes the visitor's success response.
 *
 * Dependencies are passed in so the handler can be tested without network access.
 */
import { corsHeaders, isAllowedOrigin, parseOrigins } from "../_shared/cors.ts";
import { customerEmail, ownerEmail } from "./emails.ts";
import { DEFAULT_ALLOWED_ORIGINS, RATE_LIMIT_MAX, RATE_LIMIT_WINDOW_MINUTES } from "./settings.ts";
import { type Enquiry, validate } from "./validate.ts";

export interface Deps {
  env: (name: string) => string | undefined;
  fetch: typeof fetch;
  now: () => Date;
  waitUntil: (task: Promise<unknown>) => void;
  log?: (message: string) => void;
}

const MAX_BODY_BYTES = 10_000;
const TIMEOUT_MS = 10_000;

export function createHandler(deps: Deps) {
  const log = deps.log ?? ((m: string) => console.log(m));

  return async function handle(req: Request): Promise<Response> {
    const allowed = parseOrigins(deps.env("ALLOWED_ORIGINS"), DEFAULT_ALLOWED_ORIGINS);
    const origin = req.headers.get("origin");
    const cors = corsHeaders(origin, allowed);

    const json = (status: number, body: Record<string, unknown>) =>
      new Response(JSON.stringify(body), {
        status,
        headers: { ...cors, "Content-Type": "application/json; charset=utf-8", "Cache-Control": "no-store" },
      });

    if (!isAllowedOrigin(origin, allowed)) {
      return json(403, { ok: false, error: "forbidden", message: "Requests from this site are not allowed." });
    }
    if (req.method === "OPTIONS") return new Response(null, { status: 204, headers: cors });
    if (req.method !== "POST") return json(405, { ok: false, error: "method_not_allowed", message: "Use POST." });

    if (!(req.headers.get("content-type") ?? "").toLowerCase().includes("application/json")) {
      return json(415, { ok: false, error: "unsupported_media_type", message: "Send the enquiry as JSON." });
    }

    const raw = await req.text();
    if (new TextEncoder().encode(raw).length > MAX_BODY_BYTES) {
      return json(413, { ok: false, error: "too_large", message: "Your enquiry is too long. Please shorten your message." });
    }

    let body: unknown;
    try {
      body = JSON.parse(raw);
    } catch {
      return json(400, { ok: false, error: "invalid_json", message: "We couldn’t read your enquiry. Please try again." });
    }

    const supabaseUrl = (deps.env("SUPABASE_URL") ?? "").replace(/\/+$/, "");
    const serviceKey = deps.env("SUPABASE_SERVICE_ROLE_KEY") ?? "";
    const salt = deps.env("IP_HASH_SALT") ?? "";
    if (!supabaseUrl || !serviceKey || salt.length < 16) {
      log("config error: SUPABASE_URL, SUPABASE_SERVICE_ROLE_KEY or IP_HASH_SALT (16+ characters) is missing");
      return json(500, { ok: false, error: "not_configured", message: "Sorry, our form isn’t working right now. Please call or email us instead." });
    }

    const now = deps.now();
    const result = validate(body, now);
    if (!result.ok) {
      return json(400, { ok: false, error: "validation", message: "Please check the highlighted fields.", fields: result.fields });
    }

    // Spam trap filled in: pretend it worked, save nothing, send nothing.
    if (result.honeypot) {
      log("honeypot triggered – enquiry discarded");
      return json(200, { ok: true });
    }

    const enquiry = result.enquiry;
    const ipHash = await hashIp(clientIp(req), salt);
    const db = restClient(supabaseUrl, serviceKey, deps.fetch);

    // Rate limit: separate counts by email and by IP hash, within the window.
    const since = new Date(now.getTime() - RATE_LIMIT_WINDOW_MINUTES * 60_000).toISOString();
    try {
      const checks = [db.count({ email: enquiry.email, since })];
      if (ipHash) checks.push(db.count({ ip_hash: ipHash, since }));
      const counts = await Promise.all(checks);
      if (counts.some((n) => n >= RATE_LIMIT_MAX)) {
        log("rate limit reached");
        return json(429, {
          ok: false,
          error: "rate_limited",
          message: "We’ve already received several enquiries from you in the last hour. Please call or email us instead, or try again later.",
        });
      }
    } catch (err) {
      // If the check itself fails, carry on: losing a real enquiry is worse.
      log(`rate limit check failed: ${errorText(err)}`);
    }

    let id: string;
    try {
      id = await db.insert({
        ...enquiry,
        user_agent: (req.headers.get("user-agent") ?? "").slice(0, 500) || null,
        ip_hash: ipHash,
        status: "new",
        email_sent: false,
      });
    } catch (err) {
      log(`insert failed: ${errorText(err)}`);
      return json(500, { ok: false, error: "save_failed", message: "Sorry, we couldn’t send your enquiry. Please try again, or call or email us instead." });
    }
    log(`enquiry saved: ${id}`);

    deps.waitUntil(sendEmails(deps, db, enquiry, id, now, log));

    return json(200, { ok: true });
  };
}

/** Send both emails, then mark email_sent = true. Never throws. */
export async function sendEmails(
  deps: Deps,
  db: ReturnType<typeof restClient>,
  enquiry: Enquiry,
  id: string,
  receivedAt: Date,
  log: (m: string) => void,
): Promise<boolean> {
  const apiKey = deps.env("RESEND_API_KEY") ?? "";
  const from = deps.env("RESEND_FROM") ?? "";
  const notify = deps.env("NOTIFY_EMAIL") ?? "";
  const replyTo = deps.env("REPLY_TO_EMAIL") || notify;
  if (!apiKey || !from || !notify) {
    log(`emails skipped for ${id}: RESEND_API_KEY, RESEND_FROM or NOTIFY_EMAIL not set`);
    return false;
  }

  const send = async (key: string, payload: Record<string, unknown>) => {
    try {
      const res = await deps.fetch("https://api.resend.com/emails", {
        method: "POST",
        headers: { "Authorization": `Bearer ${apiKey}`, "Content-Type": "application/json", "Idempotency-Key": `enquiry-${id}-${key}` },
        body: JSON.stringify(payload),
        signal: AbortSignal.timeout(TIMEOUT_MS),
      });
      if (!res.ok) log(`${key} email failed for ${id}: HTTP ${res.status}`);
      await res.body?.cancel();
      return res.ok;
    } catch (err) {
      log(`${key} email failed for ${id}: ${errorText(err)}`);
      return false;
    }
  };

  const owner = ownerEmail(enquiry, id, receivedAt);
  const customer = customerEmail(enquiry);
  const [ownerOk, customerOk] = await Promise.all([
    send("owner", { from, to: [notify], reply_to: enquiry.email, subject: owner.subject, html: owner.html, text: owner.text }),
    send("customer", { from, to: [enquiry.email], reply_to: replyTo, subject: customer.subject, html: customer.html, text: customer.text }),
  ]);

  if (!ownerOk || !customerOk) return false;
  try {
    await db.markEmailSent(id);
    log(`emails sent for ${id}`);
    return true;
  } catch (err) {
    log(`email_sent update failed for ${id}: ${errorText(err)}`);
    return false;
  }
}

/** First address in x-forwarded-for (set by Supabase's gateway). */
export function clientIp(req: Request): string | null {
  const forwarded = req.headers.get("x-forwarded-for") ?? req.headers.get("x-real-ip") ?? "";
  const ip = forwarded.split(",")[0].trim();
  return ip || null;
}

/** SHA-256 of salt + IP, as hex. The raw IP is never stored. */
export async function hashIp(ip: string | null, salt: string): Promise<string | null> {
  if (!ip) return null;
  const digest = await crypto.subtle.digest("SHA-256", new TextEncoder().encode(`${salt}:${ip}`));
  return Array.from(new Uint8Array(digest), (b) => b.toString(16).padStart(2, "0")).join("");
}

/** Minimal PostgREST client using the service role key (server side only). */
export function restClient(baseUrl: string, key: string, fetchFn: typeof fetch) {
  const endpoint = `${baseUrl}/rest/v1/enquiries`;
  const headers: Record<string, string> = { apikey: key };
  // Legacy JWT keys also go in Authorization; new sb_secret_ keys must not.
  if (!key.startsWith("sb_")) headers["Authorization"] = `Bearer ${key}`;

  return {
    async count(filter: { email?: string; ip_hash?: string; since: string }): Promise<number> {
      const params = new URLSearchParams({ select: "id", created_at: `gte.${filter.since}` });
      if (filter.email) params.set("email", `eq.${filter.email}`);
      if (filter.ip_hash) params.set("ip_hash", `eq.${filter.ip_hash}`);
      const res = await fetchFn(`${endpoint}?${params}`, {
        method: "HEAD",
        headers: { ...headers, Prefer: "count=exact" },
        signal: AbortSignal.timeout(TIMEOUT_MS),
      });
      if (!res.ok) throw new Error(`count HTTP ${res.status}`);
      const total = Number((res.headers.get("content-range") ?? "").split("/")[1]);
      if (!Number.isFinite(total)) throw new Error("count missing");
      return total;
    },

    async insert(row: Record<string, unknown>): Promise<string> {
      const res = await fetchFn(`${endpoint}?select=id`, {
        method: "POST",
        headers: { ...headers, "Content-Type": "application/json", Prefer: "return=representation" },
        body: JSON.stringify(row),
        signal: AbortSignal.timeout(TIMEOUT_MS),
      });
      if (!res.ok) throw new Error(`insert HTTP ${res.status}: ${(await res.text()).slice(0, 300)}`);
      const data = await res.json();
      const id = Array.isArray(data) ? data[0]?.id : data?.id;
      if (typeof id !== "string") throw new Error("insert returned no id");
      return id;
    },

    async markEmailSent(id: string): Promise<void> {
      const res = await fetchFn(`${endpoint}?id=eq.${encodeURIComponent(id)}`, {
        method: "PATCH",
        headers: { ...headers, "Content-Type": "application/json", Prefer: "return=minimal" },
        body: JSON.stringify({ email_sent: true }),
        signal: AbortSignal.timeout(TIMEOUT_MS),
      });
      if (!res.ok) throw new Error(`update HTTP ${res.status}`);
    },
  };
}

function errorText(err: unknown): string {
  return err instanceof Error ? err.message : String(err);
}
