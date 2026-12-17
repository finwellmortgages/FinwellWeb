/**
 * CORS helpers shared by the Edge Functions.
 * Only the origins listed are allowed; anything else gets no CORS headers,
 * so browsers on other sites cannot read the response.
 */

export function parseOrigins(value: string | undefined, fallback: string[]): string[] {
  const list = (value ?? "").split(",").map((s) => s.trim().replace(/\/+$/, "")).filter(Boolean);
  return list.length ? list : fallback;
}

export function corsHeaders(origin: string | null, allowed: string[], methods = "POST, OPTIONS"): Record<string, string> {
  const headers: Record<string, string> = { "Vary": "Origin" };
  if (origin && allowed.includes(origin)) {
    headers["Access-Control-Allow-Origin"] = origin;
    headers["Access-Control-Allow-Methods"] = methods;
    headers["Access-Control-Allow-Headers"] = "Content-Type, apikey, Authorization, x-client-info";
    headers["Access-Control-Max-Age"] = "86400";
  }
  return headers;
}

export function isAllowedOrigin(origin: string | null, allowed: string[]): boolean {
  return !!origin && allowed.includes(origin);
}

/** Default allowed origins. Override per project with the ALLOWED_ORIGINS secret (comma-separated). */
export const DEFAULT_ALLOWED_ORIGINS = [
  "https://finwellmortgages.co.uk",
  "https://www.finwellmortgages.co.uk",
  "http://localhost:8000",
];
