// Run: deno test supabase/functions/submit-enquiry/
// Uses fake Supabase and Resend endpoints – no network, no real keys.
import { assert, assertEquals, assertMatch, assertStringIncludes } from "jsr:@std/assert@1";
import { createHandler, type Deps, hashIp } from "./handler.ts";
import { customerEmail, escapeHtml, ownerEmail } from "./emails.ts";

const ORIGIN = "https://www.finwellmortgages.co.uk";
const NOW = new Date("2026-12-17T10:00:00Z");

const ENV: Record<string, string> = {
  SUPABASE_URL: "https://test-project.supabase.co",
  SUPABASE_SERVICE_ROLE_KEY: "test-service-key",
  IP_HASH_SALT: "test-salt-0123456789abcdef",
  RESEND_API_KEY: "test-resend-key",
  RESEND_FROM: "Finwell Mortgages <hello@example.com>",
  NOTIFY_EMAIL: "owner@example.com",
};

const enquiry = {
  full_name: "Jane <b>Smith</b>",
  email: "jane@example.com",
  phone: "07700 900123",
  service: "first-time-buyer",
  contact_method: "phone",
  preferred_date: "2026-12-20",
  preferred_time: "afternoon",
  message: "Hello <script>alert(1)</script>",
  consent: true,
  consent_text: "I agree to Finwell Mortgages contacting me",
  source_page: "/contact/",
  website: "",
};

interface Call { url: string; method: string; headers: Headers; body: string }

function setup(opts: { env?: Record<string, string | undefined>; counts?: number[]; insertStatus?: number; resendStatus?: number } = {}) {
  const calls: Call[] = [];
  const tasks: Promise<unknown>[] = [];
  const logs: string[] = [];
  const counts = [...(opts.counts ?? [0, 0])];
  const env = { ...ENV, ...(opts.env ?? {}) };

  // deno-lint-ignore require-await
  const fakeFetch = (async (input: string | URL | Request, init?: RequestInit) => {
    const url = String(input);
    const method = init?.method ?? "GET";
    calls.push({ url, method, headers: new Headers(init?.headers), body: String(init?.body ?? "") });
    if (url.startsWith("https://api.resend.com/")) {
      return new Response("{}", { status: opts.resendStatus ?? 200 });
    }
    if (method === "HEAD") {
      return new Response(null, { status: 200, headers: { "content-range": `*/${counts.shift() ?? 0}` } });
    }
    if (method === "POST") {
      const status = opts.insertStatus ?? 201;
      return new Response(status < 300 ? JSON.stringify([{ id: "11111111-2222-3333-4444-555555555555" }]) : "{}", { status });
    }
    if (method === "PATCH") return new Response(null, { status: 204 });
    return new Response(null, { status: 404 });
  }) as typeof fetch;

  const deps: Deps = {
    env: (k) => env[k],
    fetch: fakeFetch,
    now: () => NOW,
    waitUntil: (t) => tasks.push(t),
    log: (m) => logs.push(m),
  };
  return { handle: createHandler(deps), calls, tasks, logs };
}

function post(body: unknown, headers: Record<string, string> = {}) {
  return new Request("https://test-project.supabase.co/functions/v1/submit-enquiry", {
    method: "POST",
    headers: { "Origin": ORIGIN, "Content-Type": "application/json", "X-Forwarded-For": "203.0.113.7, 10.0.0.1", "User-Agent": "TestBrowser/1.0", ...headers },
    body: typeof body === "string" ? body : JSON.stringify(body),
  });
}

Deno.test("preflight from an allowed origin", async () => {
  const { handle } = setup();
  const res = await handle(new Request("https://x/", { method: "OPTIONS", headers: { Origin: ORIGIN } }));
  assertEquals(res.status, 204);
  assertEquals(res.headers.get("access-control-allow-origin"), ORIGIN);
});

Deno.test("other origins and missing origin are refused, with no CORS header", async () => {
  const { handle, calls } = setup();
  for (const origin of ["https://evil.example", "https://finwellmortgages.co.uk.evil.example"]) {
    const res = await handle(post(enquiry, { Origin: origin }));
    assertEquals(res.status, 403);
    assertEquals(res.headers.get("access-control-allow-origin"), null);
  }
  const noOrigin = new Request("https://x/", { method: "POST", headers: { "Content-Type": "application/json" }, body: "{}" });
  assertEquals((await handle(noOrigin)).status, 403);
  assertEquals(calls.length, 0);
});

Deno.test("local test origin and both domains are allowed by default", async () => {
  const { handle } = setup();
  for (const origin of ["http://localhost:8000", "https://finwellmortgages.co.uk", ORIGIN]) {
    const res = await handle(new Request("https://x/", { method: "OPTIONS", headers: { Origin: origin } }));
    assertEquals(res.status, 204, origin);
  }
});

Deno.test("ALLOWED_ORIGINS secret overrides the default list", async () => {
  const { handle } = setup({ env: { ALLOWED_ORIGINS: "https://staging.example.com/" } });
  assertEquals((await handle(new Request("https://x/", { method: "OPTIONS", headers: { Origin: "https://staging.example.com" } }))).status, 204);
  assertEquals((await handle(new Request("https://x/", { method: "OPTIONS", headers: { Origin: ORIGIN } }))).status, 403);
});

Deno.test("wrong method, content type, size and JSON", async () => {
  const { handle } = setup();
  assertEquals((await handle(new Request("https://x/", { method: "GET", headers: { Origin: ORIGIN } }))).status, 405);
  assertEquals((await handle(post("a=b", { "Content-Type": "application/x-www-form-urlencoded" }))).status, 415);
  assertEquals((await handle(post({ ...enquiry, message: "x".repeat(20_000) }))).status, 413);
  const bad = await handle(post("{not json"));
  assertEquals(bad.status, 400);
  assertEquals((await bad.json()).error, "invalid_json");
});

Deno.test("missing server settings give a clear 500", async () => {
  for (const key of ["SUPABASE_URL", "SUPABASE_SERVICE_ROLE_KEY", "IP_HASH_SALT"]) {
    const { handle, calls } = setup({ env: { [key]: undefined } });
    const res = await handle(post(enquiry));
    assertEquals(res.status, 500, key);
    assertEquals((await res.json()).error, "not_configured");
    assertEquals(calls.length, 0);
  }
});

Deno.test("validation errors come back per field", async () => {
  const { handle, calls } = setup();
  const res = await handle(post({ ...enquiry, email: "nope", consent: false }));
  assertEquals(res.status, 400);
  const data = await res.json();
  assertEquals(data.ok, false);
  assertEquals(Object.keys(data.fields).sort(), ["consent", "email"]);
  assertEquals(calls.length, 0);
});

Deno.test("honeypot: fake success, nothing saved or sent", async () => {
  const { handle, calls, tasks } = setup();
  const res = await handle(post({ ...enquiry, website: "spam" }));
  assertEquals(res.status, 200);
  assertEquals((await res.json()).ok, true);
  assertEquals(calls.length, 0);
  assertEquals(tasks.length, 0);
});

Deno.test("success: saves with hashed IP, sends two emails, marks email_sent", async () => {
  const { handle, calls, tasks } = setup();
  const res = await handle(post(enquiry));
  assertEquals(res.status, 200);
  assertEquals(await res.json(), { ok: true });
  assertEquals(res.headers.get("access-control-allow-origin"), ORIGIN);

  // Two rate-limit counts, then the insert.
  const heads = calls.filter((c) => c.method === "HEAD");
  assertEquals(heads.length, 2);
  assertStringIncludes(decodeURIComponent(heads[0].url), "email=eq.jane@example.com");
  assertStringIncludes(decodeURIComponent(heads[0].url), "created_at=gte.2026-12-17T09:00:00.000Z");
  const expectedHash = await hashIp("203.0.113.7", ENV.IP_HASH_SALT);
  assertStringIncludes(heads[1].url, `ip_hash=eq.${expectedHash}`);

  const insert = calls.find((c) => c.method === "POST" && c.url.includes("/rest/v1/enquiries"))!;
  assertEquals(insert.headers.get("apikey"), "test-service-key");
  const row = JSON.parse(insert.body);
  assertEquals(row.ip_hash, expectedHash);
  assertMatch(row.ip_hash, /^[0-9a-f]{64}$/);
  assert(!insert.body.includes("203.0.113.7"), "raw IP must never be stored");
  assertEquals(row.status, "new");
  assertEquals(row.email_sent, false);
  assertEquals(row.user_agent, "TestBrowser/1.0");
  assertEquals(row.consent, true);
  assert(!("website" in row));

  // Emails are sent after the response.
  assertEquals(tasks.length, 1);
  assertEquals(await tasks[0], true);
  const emails = calls.filter((c) => c.url.startsWith("https://api.resend.com/"));
  assertEquals(emails.length, 2);
  const owner = JSON.parse(emails[0].body);
  const customer = JSON.parse(emails[1].body);
  assertEquals(owner.to, ["owner@example.com"]);
  assertEquals(owner.reply_to, "jane@example.com");
  assertEquals(customer.to, ["jane@example.com"]);
  assertEquals(customer.reply_to, "owner@example.com");
  assertEquals(emails[0].headers.get("authorization"), "Bearer test-resend-key");
  assertEquals(emails[0].headers.get("idempotency-key"), "enquiry-11111111-2222-3333-4444-555555555555-owner");

  const patch = calls.find((c) => c.method === "PATCH")!;
  assertStringIncludes(patch.url, "id=eq.11111111-2222-3333-4444-555555555555");
  assertEquals(JSON.parse(patch.body), { email_sent: true });
});

Deno.test("new-style sb_secret_ keys are not sent as a Bearer token", async () => {
  const { handle, calls } = setup({ env: { SUPABASE_SERVICE_ROLE_KEY: "sb_secret_test" } });
  await handle(post(enquiry));
  const insert = calls.find((c) => c.method === "POST" && c.url.includes("/rest/v1/"))!;
  assertEquals(insert.headers.get("apikey"), "sb_secret_test");
  assertEquals(insert.headers.get("authorization"), null);
});

Deno.test("rate limit by email or by IP returns 429 and saves nothing", async () => {
  for (const counts of [[3, 0], [0, 3], [5, 5]]) {
    const { handle, calls } = setup({ counts });
    const res = await handle(post(enquiry));
    assertEquals(res.status, 429, String(counts));
    assertEquals((await res.json()).error, "rate_limited");
    assert(!calls.some((c) => c.method === "POST"));
  }
  const { handle } = setup({ counts: [2, 2] });
  assertEquals((await handle(post(enquiry))).status, 200);
});

Deno.test("database failure returns 500 and sends no email", async () => {
  const { handle, calls, tasks } = setup({ insertStatus: 500 });
  const res = await handle(post(enquiry));
  assertEquals(res.status, 500);
  assertEquals((await res.json()).error, "save_failed");
  assertEquals(tasks.length, 0);
  assert(!calls.some((c) => c.url.startsWith("https://api.resend.com/")));
});

Deno.test("email failure: visitor still sees success, email_sent stays false", async () => {
  const { handle, calls, tasks, logs } = setup({ resendStatus: 500 });
  const res = await handle(post(enquiry));
  assertEquals(res.status, 200);
  assertEquals(await tasks[0], false);
  assert(!calls.some((c) => c.method === "PATCH"));
  assert(logs.some((l) => l.includes("email failed")));
});

Deno.test("Resend not configured: enquiry still saved and success shown", async () => {
  const { handle, calls, tasks } = setup({ env: { RESEND_API_KEY: undefined } });
  const res = await handle(post(enquiry));
  assertEquals(res.status, 200);
  assertEquals(await tasks[0], false);
  assert(calls.some((c) => c.method === "POST" && c.url.includes("/rest/v1/")));
  assert(!calls.some((c) => c.url.startsWith("https://api.resend.com/")));
});

Deno.test("logs never contain personal details", async () => {
  const { handle, tasks, logs } = setup({ resendStatus: 500 });
  await handle(post(enquiry));
  await tasks[0];
  const all = logs.join("\n");
  for (const secret of ["jane@example.com", "Jane", "07700", "203.0.113.7"]) assert(!all.includes(secret), secret);
});

Deno.test("emails escape everything the visitor typed", () => {
  const e = { ...enquiry, contact_method: "phone" as const, preferred_time: "afternoon" as const, consent: true as const };
  const owner = ownerEmail(e, "id-1", NOW);
  assert(!owner.html.includes("<script>"));
  assert(!owner.html.includes("<b>Smith"));
  assertStringIncludes(owner.html, escapeHtml("<script>alert(1)</script>"));
  assertStringIncludes(owner.text, "Hello <script>alert(1)</script>");
  assertStringIncludes(owner.html, "First-Time Buyers");
  assertStringIncludes(owner.html, "Sunday 20 December 2026");
});

Deno.test("customer email has the regulatory footer and no enquiry details", () => {
  const e = { ...enquiry, contact_method: "whatsapp" as const, preferred_time: "afternoon" as const, consent: true as const };
  const c = customerEmail(e);
  assertStringIncludes(c.text, "YOUR PROPERTY MAY BE REPOSSESSED IF YOU DO NOT KEEP UP REPAYMENTS ON YOUR MORTGAGE");
  assertStringIncludes(c.text, "FCA register number 810624");
  assertStringIncludes(c.text, "on WhatsApp");
  assertStringIncludes(c.html, "Hello Jane,");
  for (const detail of ["First-Time Buyers", "07700", "alert(1)", "20 December", "£"]) {
    assert(!c.text.includes(detail) && !c.html.includes(detail), detail);
  }
});
