/**
 * Server-side validation for enquiries. Never trust the browser's checks alone.
 */
import { CONTACT_METHODS, PREFERRED_TIMES, SERVICES } from "./settings.ts";

export interface Enquiry {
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

export type ValidationResult =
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
export function ukToday(now: Date): string {
  return new Intl.DateTimeFormat("en-CA", { timeZone: "Europe/London", year: "numeric", month: "2-digit", day: "2-digit" }).format(now);
}

export function validate(input: unknown, now: Date = new Date()): ValidationResult {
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
