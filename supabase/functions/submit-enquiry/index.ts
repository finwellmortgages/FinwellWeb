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
import { createHandler } from "./handler.ts";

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
