// Run: deno test supabase/functions/submit-enquiry/
import { assert, assertEquals } from "jsr:@std/assert@1";
import { validate } from "./validate.ts";

const NOW = new Date("2026-12-17T10:00:00Z");

const good = {
  full_name: "  Jane Smith ",
  email: "Jane.Smith@Example.co.uk",
  phone: "07700 900123",
  service: "remortgage",
  contact_method: "phone",
  preferred_date: "2026-12-20",
  preferred_time: "morning",
  message: "Line one\nLine two",
  consent: true,
  consent_text: "I agree…",
  source_page: "/contact/",
  website: "",
};

Deno.test("accepts a complete enquiry and tidies values", () => {
  const r = validate(good, NOW);
  assert(r.ok);
  assertEquals(r.honeypot, false);
  assertEquals(r.enquiry.full_name, "Jane Smith");
  assertEquals(r.enquiry.email, "jane.smith@example.co.uk");
  assertEquals(r.enquiry.message, "Line one\nLine two");
  assertEquals(r.enquiry.preferred_time, "morning");
});

Deno.test("empty body gives an error for each required field", () => {
  const r = validate({}, NOW);
  assert(!r.ok);
  assertEquals(Object.keys(r.fields).sort(), ["consent", "contact_method", "email", "full_name", "service"]);
});

Deno.test("phone is required for phone and WhatsApp, optional for email", () => {
  for (const method of ["phone", "whatsapp"]) {
    const r = validate({ ...good, phone: "", contact_method: method }, NOW);
    assert(!r.ok && "phone" in r.fields, method);
  }
  const r = validate({ ...good, phone: "", contact_method: "email" }, NOW);
  assert(r.ok);
  assertEquals(r.enquiry.phone, null);
});

Deno.test("rejects values outside the allowed lists", () => {
  const r = validate({ ...good, service: "payday-loans", contact_method: "fax" }, NOW);
  assert(!r.ok);
  assert("service" in r.fields && "contact_method" in r.fields);
});

Deno.test("bad email and phone formats", () => {
  for (const email of ["jane", "jane@", "jane@example", "a b@example.com", "x@y.com,z@w.com"]) {
    const r = validate({ ...good, email }, NOW);
    assert(!r.ok && "email" in r.fields, email);
  }
  const r = validate({ ...good, phone: "call me" }, NOW);
  assert(!r.ok && "phone" in r.fields);
});

Deno.test("dates: today is fine, past and far future are not (UK time)", () => {
  assert(validate({ ...good, preferred_date: "2026-12-17" }, NOW).ok);
  // 23:30 UTC on 31 Mar 2026 is 00:30 on 1 Apr in the UK (BST)
  const lateNight = new Date("2026-03-31T23:30:00Z");
  const r0 = validate({ ...good, preferred_date: "2026-03-31" }, lateNight);
  assert(!r0.ok && "preferred_date" in r0.fields);
  for (const d of ["2026-12-16", "2028-01-01", "2026-13-01", "17/12/2026"]) {
    const r = validate({ ...good, preferred_date: d }, NOW);
    assert(!r.ok && "preferred_date" in r.fields, d);
  }
  const blank = validate({ ...good, preferred_date: "" }, NOW);
  assert(blank.ok && blank.enquiry.preferred_date === null);
});

Deno.test("unknown preferred time falls back to any", () => {
  const r = validate({ ...good, preferred_time: "midnight" }, NOW);
  assert(r.ok && r.enquiry.preferred_time === "any");
});

Deno.test("consent must be true and have wording", () => {
  for (const consent of [false, "false", "yes", 1, undefined]) {
    const r = validate({ ...good, consent }, NOW);
    assert(!r.ok && "consent" in r.fields, String(consent));
  }
  const r = validate({ ...good, consent_text: "" }, NOW);
  assert(!r.ok && "consent" in r.fields);
});

Deno.test("length limits", () => {
  const long = validate({ ...good, full_name: "a".repeat(121), message: "b".repeat(2001) }, NOW);
  assert(!long.ok && "full_name" in long.fields && "message" in long.fields);
  assert(validate({ ...good, message: "b".repeat(2000) }, NOW).ok);
});

Deno.test("source page must be a site path", () => {
  const r = validate({ ...good, source_page: "https://evil.example/" }, NOW);
  assert(r.ok && r.enquiry.source_page === null);
});

Deno.test("honeypot is reported, not treated as an error", () => {
  const r = validate({ ...good, website: "http://spam.example" }, NOW);
  assert(r.ok && r.honeypot);
});

Deno.test("non-object input is handled", () => {
  for (const input of [null, "text", 42, []]) assert(!validate(input, NOW).ok);
});
