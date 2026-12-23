// GENERATED FILE: do not edit. Built from supabase/functions/ by supabase/dashboard/build.ts.
// Paste this whole file into the Supabase dashboard editor for the "submit-enquiry" function,
// deploy it, then turn OFF "Enforce JWT verification" in the function's settings.
// Secrets are set in the dashboard (Edge Functions → Secrets), never in this file.

// ───── _shared/cors.ts ─────

/**
 * CORS helpers shared by the Edge Functions.
 * Only the origins listed are allowed; anything else gets no CORS headers,
 * so browsers on other sites cannot read the response.
 */

function parseOrigins(value: string | undefined, fallback: string[]): string[] {
  const list = (value ?? "").split(",").map((s) => s.trim().replace(/\/+$/, "")).filter(Boolean);
  return list.length ? list : fallback;
}

function corsHeaders(origin: string | null, allowed: string[], methods = "POST, OPTIONS"): Record<string, string> {
  const headers: Record<string, string> = { "Vary": "Origin" };
  if (origin && allowed.includes(origin)) {
    headers["Access-Control-Allow-Origin"] = origin;
    headers["Access-Control-Allow-Methods"] = methods;
    headers["Access-Control-Allow-Headers"] = "Content-Type, apikey, Authorization, x-client-info";
    headers["Access-Control-Max-Age"] = "86400";
  }
  return headers;
}

function isAllowedOrigin(origin: string | null, allowed: string[]): boolean {
  return !!origin && allowed.includes(origin);
}

/** Default allowed origins. Override per project with the ALLOWED_ORIGINS secret (comma-separated). */
const DEFAULT_ALLOWED_ORIGINS = [
  "https://finwellmortgages.co.uk",
  "https://www.finwellmortgages.co.uk",
  "http://localhost:8000",
];

// ───── submit-enquiry/settings.ts ─────

/**
 * submit-enquiry – NON-SECRET settings (safe to commit).
 * Secrets (API keys, salt, email addresses) are Supabase secrets – see .env.example.
 *
 * COMPLIANCE: Email wording must be approved by Winstree Financial Services'
 * compliance team before going live.
 */

const BUSINESS_NAME = "Finwell Mortgages";
const ADVISER_NAME = "Vijay";

/** Shown in the customer confirmation email. Replace the placeholders before going live. */
const CONTACT_PHONE = "[PHONE]";
const RESPONSE_TIME = "[RESPONSE TIME – e.g. within one working day]";
const WEBSITE_URL = "https://www.finwellmortgages.co.uk";

/** Default allowed origins (CORS) live in ../_shared/cors.ts. Override with the ALLOWED_ORIGINS secret. */

/** Rate limit: no more than this many enquiries from the same email or IP in the window. */
const RATE_LIMIT_MAX = 3;
const RATE_LIMIT_WINDOW_MINUTES = 60;

/** Must match the `service` values allowed in public.enquiries and the website's form. */
const SERVICES: Record<string, string> = {
  "residential": "Residential Mortgages",
  "first-time-buyer": "First-Time Buyers",
  "remortgage": "Remortgage",
  "moving-home": "Moving Home",
  "buy-to-let": "Buy-to-Let Mortgages",
  "second-charge": "Second Charge Mortgages",
  "commercial": "Commercial Mortgages",
  "equity-release": "Equity Release",
  "retirement-interest-only": "Retirement Interest-Only Mortgages",
  "life-insurance": "Life Insurance",
  "critical-illness": "Critical Illness Cover",
  "income-protection": "Income Protection",
  "business-protection": "Business Protection",
  "landlord-insurance": "Landlord Insurance",
  "buildings-contents": "Buildings & Contents Insurance",
  "not-sure": "Not sure yet",
};

const CONTACT_METHODS: Record<string, string> = {
  phone: "Phone call",
  email: "Email",
  whatsapp: "WhatsApp",
};

const PREFERRED_TIMES: Record<string, string> = {
  any: "Any time",
  morning: "Morning",
  afternoon: "Afternoon",
  evening: "Evening",
};

/** Regulatory footer for the customer email – same wording as the website. */
const REGULATORY_FOOTER = [
  "YOUR PROPERTY MAY BE REPOSSESSED IF YOU DO NOT KEEP UP REPAYMENTS ON YOUR MORTGAGE",
  "Finwell mortgages is an appointed representative of independent mortgage firm Winstree Financial Services Ltd which is authorised and regulated by the Financial Conduct Authority. FCA register number 810624.",
  "Registered in England. Registration number 11232942. Registered Office Wellington House, 90/92 Butt Road, Colchester, Essex CO3 3DA.",
  "The guidance and/or information contained within the website is subject to UK regulatory regime and is therefore targeted at consumers based in the UK.",
];

// ───── submit-enquiry/validate.ts ─────

/**
 * Server-side validation for enquiries. Never trust the browser's checks alone.
 */

interface Enquiry {
  full_name: string;
  email: string;
  phone: string | null;
  service: string;
  contact_method: "phone" | "email" | "whatsapp";
  preferred_date: string | null;
  preferred_time: "morning" | "afternoon" | "evening" | "any";
  message: string | null;
  consent: true;
  consent_text: string;
  source_page: string | null;
}

type ValidationResult =
  | { ok: true; enquiry: Enquiry; honeypot: boolean }
  | { ok: false; fields: Record<string, string> };

const EMAIL = /^[^\s@,;:<>()[\]"]+@[^\s@,;:<>()[\]"]+\.[^\s@,;:<>()[\]"]{2,}$/;
const PHONE = /^\+?[0-9 ()-]{9,20}$/;
const DATE = /^\d{4}-\d{2}-\d{2}$/;

/** Trim, collapse control characters and cap length. Returns "" for non-strings. */
function clean(value: unknown, max: number, multiline = false): string {
  if (typeof value !== "string") return "";
  let s = value.replace(/\r\n?/g, "\n");
  // Strip control characters (keep newlines and tabs in multiline fields).
  // deno-lint-ignore no-control-regex
  s = multiline ? s.replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F\u007F]/g, "") : s.replace(/[\u0000-\u001F\u007F]/g, " ");
  s = s.trim();
  return s.length > max ? s.slice(0, max) : s;
}

/** Today's date in the UK, as YYYY-MM-DD. */
function ukToday(now: Date): string {
  return new Intl.DateTimeFormat("en-CA", { timeZone: "Europe/London", year: "numeric", month: "2-digit", day: "2-digit" }).format(now);
}

function validate(input: unknown, now: Date = new Date()): ValidationResult {
  const body = (input && typeof input === "object" ? input : {}) as Record<string, unknown>;
  const fields: Record<string, string> = {};

  // Spam trap: real visitors never fill in the hidden "website" field.
  const honeypot = clean(body.website, 200) !== "";

  const rawName = typeof body.full_name === "string" ? body.full_name.trim() : "";
  const full_name = clean(body.full_name, 120);
  if (full_name.length < 2) fields.full_name = "Enter your full name";
  else if (rawName.length > 120) fields.full_name = "Your name must be 120 characters or fewer";

  const email = clean(body.email, 254).toLowerCase();
  if (!email) fields.email = "Enter your email address";
  else if (!EMAIL.test(email)) fields.email = "Enter an email address in the right format, like name@example.com";

  const contact_method = clean(body.contact_method, 20);
  if (!(contact_method in CONTACT_METHODS)) fields.contact_method = "Choose how you’d like us to contact you";

  const phone = clean(body.phone, 30);
  if (phone && !PHONE.test(phone)) fields.phone = "Enter a phone number, like 07700 900123";
  else if (!phone && (contact_method === "phone" || contact_method === "whatsapp")) {
    fields.phone = "Enter your phone number so we can " + (contact_method === "whatsapp" ? "message you on WhatsApp" : "call you");
  }

  const service = clean(body.service, 40);
  if (!(service in SERVICES)) fields.service = "Choose what you’d like help with";

  let preferred_date: string | null = clean(body.preferred_date, 10) || null;
  if (preferred_date) {
    const today = ukToday(now);
    const latest = ukToday(new Date(now.getTime() + 366 * 86400000));
    const valid = DATE.test(preferred_date) && !Number.isNaN(Date.parse(preferred_date + "T12:00:00Z"));
    if (!valid) fields.preferred_date = "Enter a valid date";
    else if (preferred_date < today) fields.preferred_date = "Choose a date from today onwards";
    else if (preferred_date > latest) fields.preferred_date = "Choose a date within the next year";
  } else {
    preferred_date = null;
  }

  let preferred_time = clean(body.preferred_time, 20) || "any";
  if (!(preferred_time in PREFERRED_TIMES)) preferred_time = "any";

  const rawMessage = typeof body.message === "string" ? body.message.trim() : "";
  const message = clean(body.message, 2000, true) || null;
  if (rawMessage.length > 2000) fields.message = "Your message must be 2,000 characters or fewer";

  const consent = body.consent === true || body.consent === "true";
  if (!consent) fields.consent = "Tick the box to agree to us contacting you about your enquiry";
  const consent_text = clean(body.consent_text, 500);
  if (consent && !consent_text) fields.consent = "Consent wording is missing. Please refresh the page and try again";

  let source_page: string | null = clean(body.source_page, 200) || null;
  if (source_page && !source_page.startsWith("/")) source_page = null;

  if (Object.keys(fields).length) return { ok: false, fields };

  return {
    ok: true,
    honeypot,
    enquiry: {
      full_name,
      email,
      phone: phone || null,
      service,
      contact_method: contact_method as Enquiry["contact_method"],
      preferred_date,
      preferred_time: preferred_time as Enquiry["preferred_time"],
      message,
      consent: true,
      consent_text,
      source_page,
    },
  };
}

// ───── submit-enquiry/emails.ts ─────

/**
 * Email templates for submit-enquiry.
 *
 * COMPLIANCE: The customer confirmation wording must be approved by Winstree
 * Financial Services' compliance team before going live. It must never contain
 * financial details – it only confirms we received the enquiry.
 *
 * Every value from the visitor is HTML-escaped before it goes into a template.
 */

interface EmailContent {
  subject: string;
  html: string;
  text: string;
}

const NAVY = "#092B55";
const TEXT = "#18324F";
const MUTED = "#56677B";

function escapeHtml(value: string): string {
  return value
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

/** Keep subjects on one line and free of anything odd. */
function subjectSafe(value: string): string {
  return value.replace(/[\r\n\t]+/g, " ").slice(0, 80);
}

function ukDate(iso: string | null): string {
  if (!iso) return "No preference";
  const d = new Date(iso + "T12:00:00Z");
  // Built from parts so it always reads "Sunday 20 December 2026", whatever the runtime's locale data.
  const parts = Object.fromEntries(
    new Intl.DateTimeFormat("en-GB", { weekday: "long", day: "numeric", month: "long", year: "numeric", timeZone: "UTC" })
      .formatToParts(d).map((p) => [p.type, p.value]),
  );
  return `${parts.weekday} ${parts.day} ${parts.month} ${parts.year}`;
}

function ukDateTime(d: Date): string {
  return new Intl.DateTimeFormat("en-GB", {
    day: "numeric", month: "long", year: "numeric", hour: "2-digit", minute: "2-digit", timeZone: "Europe/London",
  }).format(d);
}

function layout(title: string, body: string, footer: string): string {
  return `<!DOCTYPE html>
<html lang="en-GB">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>${escapeHtml(title)}</title></head>
<body style="margin:0;padding:0;background:#F3F6F9;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F3F6F9;">
<tr><td align="center" style="padding:24px 12px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#FFFFFF;border-radius:8px;">
<tr><td style="background:${NAVY};padding:20px 28px;border-radius:8px 8px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:20px;font-weight:bold;color:#FFFFFF;">${escapeHtml(BUSINESS_NAME)}</td></tr>
<tr><td style="padding:28px;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.55;color:${TEXT};">${body}</td></tr>
${footer ? `<tr><td style="padding:20px 28px 28px;border-top:1px solid #DDE4EB;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.5;color:${MUTED};">${footer}</td></tr>` : ""}
</table>
</td></tr>
</table>
</body>
</html>`;
}

function rows(enquiry: Enquiry, receivedAt: Date): Array<[string, string]> {
  return [
    ["Name", enquiry.full_name],
    ["Email", enquiry.email],
    ["Phone", enquiry.phone ?? "Not given"],
    ["Help with", SERVICES[enquiry.service] ?? enquiry.service],
    ["Contact by", CONTACT_METHODS[enquiry.contact_method] ?? enquiry.contact_method],
    ["Preferred date", ukDate(enquiry.preferred_date)],
    ["Preferred time", PREFERRED_TIMES[enquiry.preferred_time] ?? enquiry.preferred_time],
    ["Message", enquiry.message ?? "None"],
    ["Consent", `Yes – “${enquiry.consent_text}”`],
    ["Sent from page", enquiry.source_page ?? "Unknown"],
    ["Received", ukDateTime(receivedAt)],
  ];
}

/** Notification to the business, with every detail of the enquiry. */
function ownerEmail(enquiry: Enquiry, id: string, receivedAt: Date): EmailContent {
  const service = SERVICES[enquiry.service] ?? enquiry.service;
  const subject = subjectSafe(`New enquiry: ${service} – ${enquiry.full_name}`);
  const list = rows(enquiry, receivedAt);

  const tableRows = list.map(([label, value]) =>
    `<tr><th align="left" valign="top" style="padding:8px 12px 8px 0;border-bottom:1px solid #DDE4EB;font-weight:bold;white-space:nowrap;">${escapeHtml(label)}</th>` +
    `<td valign="top" style="padding:8px 0;border-bottom:1px solid #DDE4EB;white-space:pre-wrap;word-break:break-word;">${escapeHtml(value)}</td></tr>`
  ).join("");

  const html = layout(subject, `
<h1 style="margin:0 0 16px;font-size:22px;color:${NAVY};">New website enquiry</h1>
<p style="margin:0 0 20px;">Someone has asked for an appointment through the website. Reply to this email to answer them directly.</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;">${tableRows}</table>
<p style="margin:20px 0 0;font-size:13px;color:${MUTED};">Enquiry reference: ${escapeHtml(id)}<br>Saved in Supabase (table: enquiries, status: new).</p>`, "");

  const text = [
    "New website enquiry",
    "",
    ...list.map(([label, value]) => `${label}: ${value}`),
    "",
    `Enquiry reference: ${id}`,
    "Saved in Supabase (table: enquiries, status: new).",
  ].join("\n");

  return { subject, html, text };
}

/** Short, friendly confirmation to the customer. NO financial details. */
function customerEmail(enquiry: Enquiry): EmailContent {
  const firstName = enquiry.full_name.split(/\s+/)[0] || enquiry.full_name;
  const subject = `Thanks for getting in touch with ${BUSINESS_NAME}`;
  const method = enquiry.contact_method === "email" ? "by email" : enquiry.contact_method === "whatsapp" ? "on WhatsApp" : "by phone";

  const footerHtml = REGULATORY_FOOTER.map((line, i) =>
    `<p style="margin:0 0 8px;${i === 0 ? "font-weight:bold;color:" + NAVY + ";" : ""}">${escapeHtml(line)}</p>`
  ).join("");

  const html = layout(subject, `
<p style="margin:0 0 16px;">Hello ${escapeHtml(firstName)},</p>
<p style="margin:0 0 16px;">Thank you for your enquiry. We’ve received it and ${escapeHtml(ADVISER_NAME)} will be in touch ${escapeHtml(method)} ${escapeHtml(RESPONSE_TIME)}.</p>
<p style="margin:0 0 16px;">If you’d like to speak to us sooner, call <strong>${escapeHtml(CONTACT_PHONE)}</strong>.</p>
<p style="margin:0 0 16px;">Please don’t reply with bank details, passwords or copies of documents. We’ll explain what we need and how to share it safely when we speak.</p>
<p style="margin:0 0 16px;">If you didn’t send this enquiry, you can ignore this email.</p>
<p style="margin:0;">Kind regards,<br>${escapeHtml(ADVISER_NAME)}<br>${escapeHtml(BUSINESS_NAME)}<br><a href="${WEBSITE_URL}" style="color:#066B64;">${escapeHtml(WEBSITE_URL.replace("https://", ""))}</a></p>`, footerHtml);

  const text = [
    `Hello ${firstName},`,
    "",
    `Thank you for your enquiry. We’ve received it and ${ADVISER_NAME} will be in touch ${method} ${RESPONSE_TIME}.`,
    "",
    `If you’d like to speak to us sooner, call ${CONTACT_PHONE}.`,
    "",
    "Please don’t reply with bank details, passwords or copies of documents. We’ll explain what we need and how to share it safely when we speak.",
    "",
    "If you didn’t send this enquiry, you can ignore this email.",
    "",
    "Kind regards,",
    ADVISER_NAME,
    BUSINESS_NAME,
    WEBSITE_URL,
    "",
    "---",
    ...REGULATORY_FOOTER,
  ].join("\n");

  return { subject, html, text };
}

// ───── submit-enquiry/handler.ts ─────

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

interface Deps {
  env: (name: string) => string | undefined;
  fetch: typeof fetch;
  now: () => Date;
  waitUntil: (task: Promise<unknown>) => void;
  log?: (message: string) => void;
}

const MAX_BODY_BYTES = 10_000;
const TIMEOUT_MS = 10_000;

function createHandler(deps: Deps) {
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
async function sendEmails(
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
function clientIp(req: Request): string | null {
  const forwarded = req.headers.get("x-forwarded-for") ?? req.headers.get("x-real-ip") ?? "";
  const ip = forwarded.split(",")[0].trim();
  return ip || null;
}

/** SHA-256 of salt + IP, as hex. The raw IP is never stored. */
async function hashIp(ip: string | null, salt: string): Promise<string | null> {
  if (!ip) return null;
  const digest = await crypto.subtle.digest("SHA-256", new TextEncoder().encode(`${salt}:${ip}`));
  return Array.from(new Uint8Array(digest), (b) => b.toString(16).padStart(2, "0")).join("");
}

/** Minimal PostgREST client using the service role key (server side only). */
function restClient(baseUrl: string, key: string, fetchFn: typeof fetch) {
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

// ───── submit-enquiry/index.ts ─────

/**
 * Supabase Edge Function: submit-enquiry
 * Receives the appointment form, saves it to public.enquiries and sends emails.
 *
 * Secrets (set with `supabase secrets set`, never committed):
 *   RESEND_API_KEY, RESEND_FROM, NOTIFY_EMAIL, IP_HASH_SALT
 *   optional: REPLY_TO_EMAIL, ALLOWED_ORIGINS
 * Provided automatically by Supabase: SUPABASE_URL, SUPABASE_SERVICE_ROLE_KEY
 *
 * Deploy with JWT verification off (the public website calls it directly):
 *   supabase functions deploy submit-enquiry --no-verify-jwt
 */

declare const EdgeRuntime: { waitUntil(p: Promise<unknown>): void } | undefined;

const handler = createHandler({
  env: (name) => Deno.env.get(name),
  fetch: (input, init) => fetch(input, init),
  now: () => new Date(),
  waitUntil: (task) => {
    if (typeof EdgeRuntime !== "undefined" && EdgeRuntime?.waitUntil) EdgeRuntime.waitUntil(task);
    else task.catch(() => {});
  },
});

Deno.serve(handler);
