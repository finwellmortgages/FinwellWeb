/**
 * Supabase Edge Function: google-reviews
 * Returns the Google rating and up to 5 reviews for the website's reviews section.
 *
 * Secrets (set with `supabase secrets set`, never committed):
 *   GOOGLE_PLACES_API_KEY, GOOGLE_PLACE_ID   optional: ALLOWED_ORIGINS
 *
 * Deploy with JWT verification off (the public website calls it directly):
 *   supabase functions deploy google-reviews --no-verify-jwt
 */
import { createHandler } from "./handler.ts";

Deno.serve(createHandler({
  env: (name) => Deno.env.get(name),
  fetch: (input, init) => fetch(input, init),
  now: () => Date.now(),
}));
