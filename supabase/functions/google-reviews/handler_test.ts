// Run: deno test supabase/functions/google-reviews/
// Uses a fake Google endpoint – no network, no real key.
import { assert, assertEquals, assertStringIncludes } from "jsr:@std/assert@1";
import { CACHE_SECONDS, createHandler, safeUrl } from "./handler.ts";

const ORIGIN = "https://www.finwellmortgages.co.uk";
const ENV = { GOOGLE_PLACES_API_KEY: "test-google-key", GOOGLE_PLACE_ID: "ChIJtestPlaceId123" };

const PLACE = {
  id: "ChIJtestPlaceId123",
  displayName: { text: "Finwell Mortgages", languageCode: "en" },
  rating: 4.9,
  userRatingCount: 12,
  googleMapsUri: "https://maps.google.com/?cid=123",
  googleMapsLinks: {
    placeUri: "https://maps.google.com/?cid=123",
    reviewsUri: "https://www.google.com/maps/place//data=!4m4!3m3!1s0x0:0x7b!9m1!1b1",
    writeAReviewUri: "https://www.google.com/maps/place//data=!4m3!3m2!1s0x0:0x7b!12e1",
  },
  reviews: [
    {
      name: "places/x/reviews/1",
      relativePublishTimeDescription: "2 months ago",
      rating: 5,
      text: { text: "Very <b>helpful</b>", languageCode: "en" },
      originalText: { text: "Very <b>helpful</b>", languageCode: "en" },
      authorAttribution: {
        displayName: "A Reviewer",
        uri: "https://www.google.com/maps/contrib/1/reviews",
        photoUri: "https://lh3.googleusercontent.com/a/photo=s128",
      },
      publishTime: "2026-10-01T10:00:00Z",
      flagContentUri: "https://www.google.com/local/review/rap/report?postId=1",
      googleMapsUri: "https://www.google.com/maps/reviews/data=1",
    },
    {
      rating: 4,
      text: { text: "Very good service", languageCode: "en" },
      originalText: { text: "Très bon service", languageCode: "fr" },
      authorAttribution: { displayName: "B Reviewer", uri: "javascript:alert(1)", photoUri: "https://evil.example/x.png" },
      relativePublishTimeDescription: "a year ago",
    },
  ],
};

function setup(opts: { env?: Record<string, string | undefined>; status?: number; throws?: boolean } = {}) {
  const env = { ...ENV, ...(opts.env ?? {}) } as Record<string, string | undefined>;
  const calls: { url: string; headers: Headers }[] = [];
  let clock = 1_000_000;
  const logs: string[] = [];
  // deno-lint-ignore require-await
  const fakeFetch = (async (input: string | URL | Request, init?: RequestInit) => {
    calls.push({ url: String(input), headers: new Headers(init?.headers) });
    if (opts.throws) throw new Error("network down");
    return new Response(JSON.stringify(PLACE), { status: opts.status ?? 200 });
  }) as typeof fetch;
  const handle = createHandler({ env: (k) => env[k], fetch: fakeFetch, now: () => clock, log: (m) => logs.push(m) });
  return { handle, calls, logs, advance: (ms: number) => (clock += ms) };
}

const get = (origin: string | null = ORIGIN) =>
  new Request("https://x.supabase.co/functions/v1/google-reviews", { headers: origin ? { Origin: origin } : {} });

Deno.test("returns rating and reviews in Google's order, with attribution", async () => {
  const { handle, calls } = setup();
  const res = await handle(get());
  assertEquals(res.status, 200);
  assertEquals(res.headers.get("access-control-allow-origin"), ORIGIN);
  assertEquals(res.headers.get("cache-control"), `public, max-age=${CACHE_SECONDS}`);
  const data = await res.json();
  assertEquals(data.attribution, "Google Maps");
  assertEquals(data.place.rating, 4.9);
  assertEquals(data.place.userRatingCount, 12);
  assertEquals(data.reviews.map((r: { author: string }) => r.author), ["A Reviewer", "B Reviewer"]);
  assertEquals(data.reviews[0].text, "Very <b>helpful</b>"); // passed through unedited; the browser shows it as text
  assertEquals(data.reviews[0].relativeTime, "2 months ago");
  assertStringIncludes(data.ordering, "most relevant first");

  assertEquals(calls.length, 1);
  assertEquals(calls[0].headers.get("x-goog-api-key"), "test-google-key");
  assertEquals(calls[0].headers.get("x-goog-fieldmask"), "id,displayName,rating,userRatingCount,reviews,googleMapsUri,googleMapsLinks");
  assertStringIncludes(calls[0].url, "/v1/places/ChIJtestPlaceId123?");
});

Deno.test("the API key never appears in the response", async () => {
  const { handle } = setup();
  const text = await (await handle(get())).text();
  assert(!text.includes("test-google-key"));
});

Deno.test("translated reviews are flagged and keep the original", async () => {
  const { handle } = setup();
  const data = await (await handle(get())).json();
  assertEquals(data.reviews[0].translated, false);
  assertEquals(data.reviews[0].originalText, null);
  assertEquals(data.reviews[1].translated, true);
  assertEquals(data.reviews[1].originalText, "Très bon service");
});

Deno.test("unsafe or non-Google links are dropped", async () => {
  const { handle } = setup();
  const data = await (await handle(get())).json();
  assertEquals(data.reviews[1].authorUri, null);
  assertEquals(data.reviews[1].authorPhotoUri, null);
  assertEquals(data.reviews[0].authorPhotoUri, "https://lh3.googleusercontent.com/a/photo=s128");
  assertEquals(safeUrl("http://www.google.com/"), null);
  assertEquals(safeUrl("https://google.com.evil.example/"), null);
  assertEquals(safeUrl("https://maps.google.com/?cid=1"), "https://maps.google.com/?cid=1");
});

Deno.test("short cache: one Google call within the cache time, a fresh one after", async () => {
  const { handle, calls, advance } = setup();
  await handle(get());
  advance(60_000);
  const second = await handle(get());
  assertEquals(second.status, 200);
  assertEquals(second.headers.get("cache-control"), `public, max-age=${CACHE_SECONDS - 60}`);
  assertEquals(calls.length, 1);
  advance(CACHE_SECONDS * 1000);
  await handle(get());
  assertEquals(calls.length, 2);
});

Deno.test("not configured: 503 so the site shows its Google link", async () => {
  for (const env of [{ GOOGLE_PLACES_API_KEY: undefined }, { GOOGLE_PLACE_ID: undefined }, { GOOGLE_PLACE_ID: "bad id!" }]) {
    const { handle, calls } = setup({ env });
    const res = await handle(get());
    assertEquals(res.status, 503);
    assertEquals((await res.json()).error, "not_configured");
    assertEquals(res.headers.get("cache-control"), "no-store");
    assertEquals(calls.length, 0);
  }
});

Deno.test("Google errors give 502 and are not cached", async () => {
  for (const opts of [{ status: 403 }, { throws: true }]) {
    const { handle, calls, logs } = setup(opts);
    assertEquals((await handle(get())).status, 502);
    assertEquals((await handle(get())).status, 502);
    assertEquals(calls.length, 2);
    assert(logs.length > 0 && !logs.join().includes("test-google-key"));
  }
});

Deno.test("CORS: other origins refused, preflight allowed, GET only", async () => {
  const { handle, calls } = setup();
  assertEquals((await handle(get("https://evil.example"))).status, 403);
  assertEquals((await handle(get(null))).status, 403);
  const pre = await handle(new Request("https://x/", { method: "OPTIONS", headers: { Origin: ORIGIN } }));
  assertEquals(pre.status, 204);
  assertEquals(pre.headers.get("access-control-allow-methods"), "GET, OPTIONS");
  assertEquals((await handle(new Request("https://x/", { method: "POST", headers: { Origin: ORIGIN } }))).status, 405);
  assertEquals(calls.length, 0);
});

Deno.test("missing fields from Google are handled", async () => {
  const { handle } = setup();
  // Replace the fake response with an almost-empty place.
  const h = createHandler({
    env: (k) => (ENV as Record<string, string>)[k],
    fetch: (() => Promise.resolve(new Response("{}"))) as typeof fetch,
    now: () => 0,
  });
  const data = await (await h(get())).json();
  assertEquals(data.reviews, []);
  assertEquals(data.place.rating, null);
  assertEquals(data.place.mapsUri, null);
  await handle(get());
});
