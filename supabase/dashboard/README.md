# Single-file Edge Functions for the Supabase dashboard

`submit-enquiry.ts` and `google-reviews.ts` are generated copies of the functions in
`supabase/functions/`, joined into one file each so they can be pasted into the
dashboard editor. Don't edit them by hand.

## Deploy from the dashboard

For each function (`submit-enquiry`, then `google-reviews`):

1. Supabase dashboard → **Edge Functions** → **Deploy a new function** → **Via Editor**.
2. Name it exactly `submit-enquiry` (or `google-reviews`). The website calls these names.
3. Delete the sample code, paste in the whole of the matching `.ts` file, and click **Deploy**.
4. Open the function's **Details** (settings) and turn **off** "Enforce JWT verification". Save.

Secrets go in **Edge Functions → Secrets**, never in these files. See `docs/supabase-setup.md`.

## After changing the function code

Regenerate the files from the `Finwellweb` folder, then paste and deploy again:

```
deno run --allow-read=supabase --allow-write=supabase/dashboard supabase/dashboard/build.ts
```
