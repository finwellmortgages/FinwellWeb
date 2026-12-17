/**
 * Email templates for submit-enquiry.
 *
 * COMPLIANCE: The customer confirmation wording must be approved by Winstree
 * Financial Services' compliance team before going live. It must never contain
 * financial details – it only confirms we received the enquiry.
 *
 * Every value from the visitor is HTML-escaped before it goes into a template.
 */
import type { Enquiry } from "./validate.ts";
import {
  ADVISER_NAME,
  BUSINESS_NAME,
  CONTACT_METHODS,
  CONTACT_PHONE,
  PREFERRED_TIMES,
  REGULATORY_FOOTER,
  RESPONSE_TIME,
  SERVICES,
  WEBSITE_URL,
} from "./settings.ts";

export interface EmailContent {
  subject: string;
  html: string;
  text: string;
}

const NAVY = "#092B55";
const TEXT = "#18324F";
const MUTED = "#56677B";

export function escapeHtml(value: string): string {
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
export function ownerEmail(enquiry: Enquiry, id: string, receivedAt: Date): EmailContent {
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
export function customerEmail(enquiry: Enquiry): EmailContent {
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
