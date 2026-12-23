// GENERATED FILE: do not edit. Built from supabase/functions/ by supabase/dashboard/build.ts.
// Paste this whole file into the Supabase dashboard editor for the "google-reviews" function,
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

// ───── google-reviews/handler.ts ─────

/**
 * google-reviews – returns the business's Google rating and up to 5 reviews,
 * exactly as Google provides them (Places API (New), Place Details).
 *
 * - The API key stays server-side (Supabase secret GOOGLE_PLACES_API_KEY).
 * - Only the fields the website shows are requested (field mask).
 * - Results are kept in memory for a short time only (CACHE_SECONDS), to avoid
 *   repeat calls when several people load the page at once. Nothing is stored.
 * - Reviews are passed through unedited, in Google's order (most relevant first).
 * - If the function isn't configured or Google fails, the website shows its
 *   "Read our reviews on Google" link instead. It never shows made-up reviews.
 */

interface Deps {
  env: (name: string) => string | undefined;
  fetch: typeof fetch;
  now: () => number;
  log?: (message: string) => void;
}

const CACHE_SECONDS = 15 * 60;
const TIMEOUT_MS = 8_000;
const FIELD_MASK = "id,displayName,rating,userRatingCount,reviews,googleMapsUri,googleMapsLinks";
const PLACE_ID = /^[A-Za-z0-9_-]{10,300}$/;

interface PublicReview {
  author: string;
  authorUri: string | null;
  authorPhotoUri: string | null;
  rating: number | null;
  relativeTime: string;
  publishTime: string | null;
  text: string;
  originalText: string | null;
  translated: boolean;
  mapsUri: string | null;
  flagUri: string | null;
}

interface ReviewsPayload {
  ok: true;
  place: {
    name: string;
    rating: number | null;
    userRatingCount: number | null;
    mapsUri: string | null;
    reviewsUri: string | null;
    writeReviewUri: string | null;
  };
  reviews: PublicReview[];
  attribution: "Google Maps";
  ordering: string;
}

/** Only allow https links to Google-owned hosts. Anything else is dropped. */
function safeUrl(value: unknown): string | null {
  if (typeof value !== "string") return null;
  try {
    const url = new URL(value);
    if (url.protocol !== "https:") return null;
    const host = url.hostname.toLowerCase();
    const google = host === "google.com" || host.endsWith(".google.com") || host.endsWith(".googleusercontent.com") ||
      host === "goo.gl" || host.endsWith(".goo.gl") || host === "g.page";
    return google ? url.toString() : null;
  } catch {
    return null;
  }
}

const str = (v: unknown, max = 5000) => (typeof v === "string" ? v.slice(0, max) : "");
const num = (v: unknown) => (typeof v === "number" && Number.isFinite(v) ? v : null);

// deno-lint-ignore no-explicit-any
function shapePlace(data: any): ReviewsPayload {
  const links = data?.googleMapsLinks ?? {};
  const reviews: PublicReview[] = (Array.isArray(data?.reviews) ? data.reviews : []).slice(0, 5).map(
    // deno-lint-ignore no-explicit-any
    (r: any) => {
      const text = str(r?.text?.text);
      const original = str(r?.originalText?.text);
      const lang = str(r?.text?.languageCode, 20);
      const originalLang = str(r?.originalText?.languageCode, 20);
      const translated = !!original && !!lang && !!originalLang && lang !== originalLang;
      const rating = num(r?.rating);
      return {
        author: str(r?.authorAttribution?.displayName, 200) || "Google user",
        authorUri: safeUrl(r?.authorAttribution?.uri),
        authorPhotoUri: safeUrl(r?.authorAttribution?.photoUri),
        rating: rating !== null && rating >= 1 && rating <= 5 ? rating : null,
        relativeTime: str(r?.relativePublishTimeDescription, 100),
        publishTime: str(r?.publishTime, 40) || null,
        text,
        originalText: translated ? original : null,
        translated,
        mapsUri: safeUrl(r?.googleMapsUri),
        flagUri: safeUrl(r?.flagContentUri),
      };
    },
  );
  return {
    ok: true,
    place: {
      name: str(data?.displayName?.text, 200),
      rating: num(data?.rating),
      userRatingCount: num(data?.userRatingCount),
      mapsUri: safeUrl(data?.googleMapsUri) ?? safeUrl(links.placeUri),
      reviewsUri: safeUrl(links.reviewsUri),
      writeReviewUri: safeUrl(links.writeAReviewUri),
    },
    reviews,
    attribution: "Google Maps",
    ordering: "Up to 5 reviews, shown in the order Google provides (most relevant first). We don’t choose, edit or filter them.",
  };
}

function createHandler(deps: Deps) {
  const log = deps.log ?? ((m: string) => console.log(m));
  let cache: { body: string; expires: number } | null = null;

  return async function handle(req: Request): Promise<Response> {
    const allowed = parseOrigins(deps.env("ALLOWED_ORIGINS"), DEFAULT_ALLOWED_ORIGINS);
    const origin = req.headers.get("origin");
    const cors = corsHeaders(origin, allowed, "GET, OPTIONS");

    const json = (status: number, body: string, maxAge = 0) =>
      new Response(body, {
        status,
        headers: {
          ...cors,
          "Content-Type": "application/json; charset=utf-8",
          "Cache-Control": maxAge ? `public, max-age=${maxAge}` : "no-store",
        },
      });
    const error = (status: number, code: string) => json(status, JSON.stringify({ ok: false, error: code }));

    if (!isAllowedOrigin(origin, allowed)) return error(403, "forbidden");
    if (req.method === "OPTIONS") return new Response(null, { status: 204, headers: cors });
    if (req.method !== "GET") return error(405, "method_not_allowed");

    const now = deps.now();
    if (cache && cache.expires > now) {
      return json(200, cache.body, Math.max(1, Math.floor((cache.expires - now) / 1000)));
    }

    const key = deps.env("GOOGLE_PLACES_API_KEY") ?? "";
    const placeId = deps.env("GOOGLE_PLACE_ID") ?? "";
    if (!key || !PLACE_ID.test(placeId)) {
      return error(503, "not_configured");
    }

    try {
      const url = `https://places.googleapis.com/v1/places/${encodeURIComponent(placeId)}?languageCode=en-GB&regionCode=GB`;
      const res = await deps.fetch(url, {
        headers: { "X-Goog-Api-Key": key, "X-Goog-FieldMask": FIELD_MASK },
        signal: AbortSignal.timeout(TIMEOUT_MS),
      });
      if (!res.ok) {
        log(`Google Places error: HTTP ${res.status}`);
        await res.body?.cancel();
        return error(502, "upstream_error");
      }
      const body = JSON.stringify(shapePlace(await res.json()));
      cache = { body, expires: now + CACHE_SECONDS * 1000 };
      return json(200, body, CACHE_SECONDS);
    } catch (err) {
      log(`Google Places request failed: ${err instanceof Error ? err.message : String(err)}`);
      return error(502, "upstream_error");
    }
  };
}

// ───── google-reviews/index.ts ─────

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

Deno.serve(createHandler({
  env: (name) => Deno.env.get(name),
  fetch: (input, init) => fetch(input, init),
  now: () => Date.now(),
}));
