# Supabase setup: appointment form and Google reviews

The form on the Home and Contact pages sends enquiries to the Supabase Edge Function
`submit-enquiry`. It saves each enquiry to `public.enquiries`, then emails the owner
and sends the customer a short confirmation.

Do these steps yourself. Never paste real keys into the repo, into code or into chat.
Wherever you see `your_..._here` or `[PROJECT-REF]`, use your own value.

---
## 0. Create table

```sql
create table public.enquiries (
  id              uuid primary key default gen_random_uuid(),
  created_at      timestamptz not null default now(),
  full_name       text not null check (char_length(full_name) between 2 and 120),
  email           text not null,
  phone           text,
  service         text not null,
  contact_method  text not null check (contact_method in ('phone','email','whatsapp')),
  preferred_date  date,
  preferred_time  text not null check (preferred_time in ('morning','afternoon','evening','any')),
  message         text,
  consent         boolean not null check (consent = true),
  consent_text    text not null,
  source_page     text,
  user_agent      text,
  ip_hash         text,
  status          text not null default 'new'
                  check (status in ('new','contacted','booked','closed','spam')),
  email_sent      boolean not null default false,
  notes           text
);

-- Row Level Security on, with no policies: the public can't read or write.
-- Only the Edge Function, using the service role key, can access it.
alter table public.enquiries enable row level security;
revoke all on table public.enquiries from anon, authenticated;

-- Speeds up the rate-limit check
create index enquiries_email_created_idx   on public.enquiries (email, created_at desc);
create index enquiries_ip_hash_created_idx on public.enquiries (ip_hash, created_at desc);

```

## 1. Check the database (Supabase SQL Editor)

Run these checks first. They only read and change nothing.

```sql
-- RLS must be ON (relrowsecurity = true)
select relname, relrowsecurity
from pg_class
where oid = 'public.enquiries'::regclass;

-- There should be NO policies (no rows returned). The Edge Function uses the
-- service role, which bypasses RLS, so the public needs no access at all.
select policyname, roles, cmd
from pg_policies
where schemaname = 'public' and tablename = 'enquiries';

-- id and created_at need defaults (gen_random_uuid() and now())
select column_name, column_default
from information_schema.columns
where table_schema = 'public' and table_name = 'enquiries'
  and column_name in ('id', 'created_at', 'status', 'email_sent');
```

Then run whichever of these you need:

```sql
-- Only if relrowsecurity was false:
alter table public.enquiries enable row level security;

-- Recommended: website visitors' keys can never read or write this table,
-- even if a policy is added by mistake later. (The service role is unaffected.)
revoke all on table public.enquiries from anon, authenticated;

-- Recommended: these indexes keep the "3 per hour" rate-limit check fast.
create index if not exists enquiries_email_created_idx
  on public.enquiries (email, created_at desc);
create index if not exists enquiries_ip_hash_created_idx
  on public.enquiries (ip_hash, created_at desc);
```

If a policy appeared in the second check, tell me what it is before removing it.

---

## 2. Set up Resend

1. In Resend, go to **Domains**, add `finwellmortgages.co.uk`, and add the DNS records it
   shows at your DNS provider. Wait until the domain shows as **Verified**.
2. Go to **API Keys** and create a key with **Sending access** for that domain only.
   Copy it straight into the command in step 3. Don't save it anywhere else.

---

## 3. Set the secrets

**Using the CLI** (from the `Finwellweb` folder, after `supabase login` and
`supabase link --project-ref [PROJECT-REF]`):

```
supabase secrets set RESEND_API_KEY=your_resend_key_here
supabase secrets set "RESEND_FROM=Finwell Mortgages <enquiries@finwellmortgages.co.uk>"
supabase secrets set NOTIFY_EMAIL=your_inbox_here@example.com
supabase secrets set REPLY_TO_EMAIL=your_reply_address_here@example.com
supabase secrets set IP_HASH_SALT=your_long_random_salt_here
```

**Or in the dashboard:** Project Settings → Edge Functions → Secrets → add each name and value.

Notes:
- `RESEND_FROM` must use the domain you verified in Resend.
- `REPLY_TO_EMAIL` is optional. It's where customer replies go; if you leave it out, `NOTIFY_EMAIL` is used.
- `IP_HASH_SALT` must be at least 16 characters, otherwise the form returns an error. To make one in
  PowerShell, run the command below and copy the output straight into the secret. Keep it
  the same once it's set.
  ```powershell
  $b = New-Object byte[] 32; [Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($b); ($b | % { $_.ToString('x2') }) -join ''
  ```
- `ALLOWED_ORIGINS` is optional. By default the function accepts
  `https://finwellmortgages.co.uk`, `https://www.finwellmortgages.co.uk` and
  `http://localhost:8000`. Once the site is live you can drop the local address with:
  `supabase secrets set "ALLOWED_ORIGINS=https://finwellmortgages.co.uk,https://www.finwellmortgages.co.uk"`
- You don't need to set `SUPABASE_URL` or `SUPABASE_SERVICE_ROLE_KEY`; Supabase provides them automatically.

---

## 4. Deploy the function

```
supabase functions deploy submit-enquiry --no-verify-jwt
```

**Why `--no-verify-jwt`:** visitors aren't logged in, so the website has no user token to
send. The function protects itself in other ways instead:
- it only accepts your domains (CORS);
- it checks every field on the server;
- it has a spam trap (honeypot);
- it allows at most 3 enquiries per email or IP per hour;
- it never returns any stored data.

`supabase/config.toml` sets the same thing, and the dashboard has a matching
"Enforce JWT verification" switch, which should be off for this function.

---

## 5. Connect the website

In `includes/config.php`, set:

```php
'enquiry_endpoint' => 'https://[PROJECT-REF].supabase.co/functions/v1/submit-enquiry',
```

This URL is not a secret. No keys go in the website code.

---

## 6. Test it

1. Run the site locally (`php -S localhost:8000`) and send the form with your own details.
   You should see the thank-you message and get both emails.
2. In Table Editor → `enquiries`, the new row should show `status = new` and `email_sent = true`.
3. Send three more enquiries from the same email within an hour. The fourth should show
   "You’ve already sent us an enquiry".
4. To read the function's logs, go to Edge Functions → submit-enquiry → Logs. They hold enquiry IDs only,
   never names, emails or IPs.

Use this query to find any enquiry whose emails failed, so you can follow it up by hand:

```sql
select id, created_at, full_name, service, contact_method
from public.enquiries
where email_sent = false and status = 'new'
order by created_at desc;
```

---

## How it works

| Step | What happens |
|---|---|
| Browser | Checks the form, then posts JSON to the function (15-second timeout). |
| CORS | Requests from any site other than the allowed domains are refused (403). |
| Validation | Every field is checked again on the server, and values outside the allowed lists are rejected (400 with field messages). |
| Honeypot | If the hidden "website" field is filled in, the function returns success but saves and sends nothing. |
| IP | The visitor's IP is SHA-256 hashed with `IP_HASH_SALT`. The raw IP is never stored. |
| Rate limit | More than 3 enquiries per email or per IP hash in an hour returns 429. |
| Save | The row is inserted with the service role key (server only), with `status = new` and `email_sent = false`. |
| Reply | The visitor sees success as soon as the row is saved. |
| Emails | Sent in the background through Resend. If both succeed, `email_sent` is set to `true`. If either fails, the enquiry stays saved and `email_sent` stays `false`. |

Code: `supabase/functions/submit-enquiry/`. To change wording, the phone number or the
response time, edit `settings.ts` and `emails.ts`, then deploy again.
Tests: `deno test supabase/functions/` (uses fake endpoints and no real keys).

---

# Google reviews (`google-reviews` function)

The Home page shows your Google rating and up to 5 reviews, exactly as Google provides
them. Until this is set up, or whenever Google can't be reached, the page shows a
"Read our reviews on Google" link instead. Made-up reviews are never shown.

## 7. Set it up

1. **Google profile link (do this first, even without the API).** In `includes/config.php`,
   set `google_profile_url` to the link Google gives you for your reviews. To find it, go to your
   Business Profile → **Read reviews** or **Ask for reviews**, and copy the link.
2. **Find your Place ID.** Search for your business in Google's Place ID Finder:
   https://developers.google.com/maps/documentation/places/web-service/place-id
   The ID starts with `ChIJ...`. It isn't secret, but it's kept with the other settings.
3. **Create the API key in Google Cloud Console:**
   - Create a project (or use an existing one) and turn on billing.
   - Go to APIs & Services → Library and enable **Places API (New)**.
   - Go to APIs & Services → Credentials → **Create credentials → API key**.
   - Edit the key. Under **API restrictions**, choose **Restrict key** and tick only
     **Places API (New)**. Leave application restrictions as **None**: the key is
     only ever used on Supabase's servers, which have no fixed IP address.
   - **Recommended:** go to APIs & Services → Places API (New) → Quotas and set a low daily cap,
     for example 300 requests a day. Then go to Billing → Budgets & alerts and add a budget alert.
4. **Set the secrets and deploy:**
   ```
   supabase secrets set GOOGLE_PLACES_API_KEY=your_google_key_here
   supabase secrets set GOOGLE_PLACE_ID=your_place_id_here
   supabase functions deploy google-reviews --no-verify-jwt
   ```
5. **Connect the website.** In `includes/config.php`, set:
   ```php
   'reviews_endpoint' => 'https://[PROJECT-REF].supabase.co/functions/v1/google-reviews',
   ```
6. **Check it.** Load the Home page and scroll to "What our clients say". You should see your
   rating, the reviews, and the line "Reviews from Google Maps".

## Costs

Asking Google for reviews is billed as **Place Details Enterprise + Atmosphere**. Check the
current prices and free monthly allowance on Google's pricing page. To keep the
number of calls down:
- the function only calls Google when someone scrolls near the reviews section;
- it keeps the answer for 15 minutes (`CACHE_SECONDS` in `handler.ts`), so a busy page makes
  at most about 4 calls an hour for each running copy of the function;
- the daily quota cap in step 3 is a hard limit. If it's reached, visitors see the Google link.

## What Google requires (and how the site meets it)

| Requirement | How it's done |
|---|---|
| Google Maps attribution | "Reviews from **Google Maps**" is shown under the reviews, as text on one line. |
| Credit the author | Each review shows the author's name and photo, with a link to their Google profile. |
| Link to the source | Each review has a "View on Google Maps" link. |
| Explain ordering and filtering | "Up to 5 reviews, shown in the order Google provides (most relevant first). We don’t choose, edit or filter them." |
| Mark translations | "Translated by Google", with a "Show original" button. |
| Recommended: report link and trust notice | A "Report review" link on each review, and "Reviews aren’t verified by Google, but Google checks for and removes fake content when it’s identified." |
| Don't store reviews | Nothing is saved. The answer is kept in memory for 15 minutes only. |

Before going live, check Google Maps Platform's terms for any limit on short-term caching.
If needed, lower `CACHE_SECONDS`.

Privacy and consent: reviews only load after the visitor allows "Google reviews" in the cookie
banner, or presses "Show Google reviews" in the reviews section. Until then, the Google
link is shown and nothing is requested. Reviewers' profile photos load from Google's servers
(`googleusercontent.com`). The Privacy and Cookie Policies cover this (`js/consent.js`).

Code: `supabase/functions/google-reviews/`, `includes/reviews.php` and `js/reviews.js`.
