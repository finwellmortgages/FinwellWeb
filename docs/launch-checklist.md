# Finwell Mortgages website – launch checklist

The website is built on the `website-build` branch. `main` still holds the live
"coming soon" page. **Don't merge into `main` until everything below is done and
Winstree Financial Services' compliance team has approved the site in writing.**
Pushing `main` may publish straight to Hostinger.

Yellow highlighted text on the site marks a placeholder. Search the code for `[` to find them.

---

## 1. Compliance approval (must be done before launch)

- [ ] Send Winstree's compliance team the staging link (see section 6) or screenshots of every page,
      plus the two email templates (`supabase/functions/submit-enquiry/emails.ts`).
- [ ] Get written approval for: all page content, the service pages' risk warnings, the
      calculators and their disclaimer, the cookie banner wording, the customer
      confirmation email, and the legal pages.
- [ ] Make any changes they ask for, then remove the "DRAFT TEMPLATE" notice from the legal
      pages (`includes/legal-page.php`).
- [ ] Keep a record of the approval and the date.

## 2. Business details – `includes/config.php`

| Setting | Currently | What to enter |
|---|---|---|
| `phone_display` | `[PHONE]` | Phone number as shown, e.g. `01206 000000` |
| `phone_e164` | empty | The same number in international format, e.g. `+441206000000` (makes the tap-to-call links work) |
| `email` | `[EMAIL]` | Public email address |
| `whatsapp` | empty | WhatsApp number, digits only with country code, e.g. `447700900123` |
| `hours` | `[HOURS]` | Office hours, e.g. `Monday to Friday, 9am to 5.30pm` |
| `area` | `[TOWN / AREA]` | Town or area. **Also appears in page titles** for search engines |
| `fee_wording` | example text | Your actual fee wording, as approved by Winstree |
| `google_profile_url` | empty | Link to your Google reviews (turns on the "Read our reviews on Google" button) |
| `social` → facebook / instagram / linkedin | empty | Profile links, or leave empty to hide. Until at least one is set, the footer shows `[SOCIAL MEDIA LINKS]` |
| `enquiry_endpoint` | empty | The `submit-enquiry` URL once deployed (see `docs/supabase-setup.md`) |
| `reviews_endpoint` | empty | The `google-reviews` URL once deployed |

## 3. Content to write or confirm

**Home and About**
- [ ] Adviser photo: save it as `assets/img/vijay.jpg` (about 480×560) and replace the placeholder
      block on the Home and About pages (the code to use is in a comment next to it).
- [ ] Short personal bio (Home and About).
- [ ] Qualifications (About), or remove the line.
- [ ] How you meet clients – phone, video, in person (About).
- [ ] Range of service – whole of market or panel, for mortgages, protection and general insurance (About, Terms of Business).

**Service pages – what you're permitted to do**
- [ ] Second charge mortgages – advise directly or refer?
- [ ] Commercial mortgages – arrange directly or refer?
- [ ] Equity release – advise directly (this needs the specialist qualification and permission) or refer?
- [ ] Retirement interest-only mortgages – advise directly or refer?
- [ ] Landlord insurance – arranged directly or referred to a partner (who)?
- [ ] Buildings & contents insurance – arranged directly or referred to a partner (who)?

If you refer any of these to someone else, the page wording needs to change to match. I can do this.

**Contact page and emails**
- [ ] Response time, e.g. "within one working day". It appears on the Contact page and in
      `supabase/functions/submit-enquiry/settings.ts` (`RESPONSE_TIME`). Keep the two the same.
- [ ] Phone number in `settings.ts` (`CONTACT_PHONE`), for the customer confirmation email.

**Privacy Policy** (`legal/privacy/index.php`)
- [ ] Data controller (Finwell Mortgages, Winstree, or both)
- [ ] ICO registration number
- [ ] Postal address
- [ ] How client information is collected and stored, plus a link to Winstree's privacy notice if one applies
- [ ] Supabase data region; any other providers (email, CRM, sourcing systems); international transfer safeguards
- [ ] Retention periods: enquiries and client records
- [ ] Lawful basis for health information (protection)
- [ ] Last updated date

**Cookie Policy** (`legal/cookies/index.php`)
- [ ] Last updated date. If you ever add analytics, add it to this page, `js/consent.js` and the banner first.

**Complaints** (`legal/complaints/index.php`)
- [ ] Complaints email, phone and postal address (normally Winstree's)
- [ ] Confirm the steps and timescales match Winstree's complaints procedure
- [ ] Last updated date

**Terms of Business** (`legal/terms-of-business/index.php`)
- [ ] Ideally replace with Winstree's approved Terms of Business
- [ ] Otherwise fill in: company details, range of service, when fees are payable and whether
      they're refundable, commission, cancellation rights, FSCS wording, governing law
- [ ] Last updated date

**Accessibility** (`legal/accessibility/index.php`)
- [ ] Known issues (or remove the line), testing date and method, last updated date

**Calculators**
- [ ] Stamp duty rates were checked on 17 December 2026 against GOV.UK, Revenue Scotland and
      the Welsh Revenue Authority. Check them again before launch and after every UK, Scottish
      or Welsh Budget, then update `js/calculator-settings.js` and `RATES_LAST_CHECKED`.

## 4. Supabase, Resend and Google (see `docs/supabase-setup.md`)

- [ ] Run the SQL checks: RLS on, no policies; recommended revoke and indexes
- [ ] Verify the domain in Resend and create a sending-only API key
- [ ] Set the secrets: `RESEND_API_KEY`, `RESEND_FROM`, `NOTIFY_EMAIL`, `IP_HASH_SALT`
      (optional: `REPLY_TO_EMAIL`, `ALLOWED_ORIGINS`)
- [ ] Deploy `submit-enquiry` with `--no-verify-jwt`; set `enquiry_endpoint`
- [ ] Google: Place ID, restricted API key, daily quota cap and budget alert; set
      `GOOGLE_PLACES_API_KEY` and `GOOGLE_PLACE_ID`
- [ ] Deploy `google-reviews` with `--no-verify-jwt`; set `reviews_endpoint`
- [ ] Check Google Maps Platform's terms on short-term caching (`CACHE_SECONDS`, currently 15 minutes)
- [ ] Once live, remove `http://localhost:8000` from `ALLOWED_ORIGINS`
- [ ] Send a test enquiry: check both emails, the `enquiries` row and `email_sent = true`

## 5. Hostinger and the domain

- [ ] In hPanel, set PHP to version 8.1 or newer
- [ ] Connect the GitHub repository using hPanel's Git deployment, with `public_html` as the
      folder. Note which branch it deploys and whether auto-deploy is on.
- [ ] Point the domain's DNS at Hostinger (both `finwellmortgages.co.uk` and `www`)
- [ ] Turn on the free SSL certificate for both, and check `https://www.finwellmortgages.co.uk` loads
- [ ] Then turn on the HTTPS and www redirect in `.htaccess` (remove the `#` from the three
      lines), and later the HSTS header
- [ ] Check on the live server:
  - `/sitemap.xml` loads
  - a made-up address shows the 404 page
  - `/includes/config.php`, `/docs/`, `/supabase/` and `/.git/` are all blocked
- [ ] The DNS records Resend asked for are in place, and the domain shows as verified there

## 6. Staging review (recommended)

Before replacing the coming-soon page, put the new site somewhere private for checking.
- [ ] In hPanel, create a subdomain such as `staging.finwellmortgages.co.uk`, deploy the
      `website-build` branch to it, and password-protect it (hPanel → Password protect directories).
- [ ] While you're testing there, add the staging address to `ALLOWED_ORIGINS`.
- [ ] Check every page on a phone and a computer, send a test enquiry, and try the calculators,
      the cookie banner and the reviews.
- [ ] Share it with Winstree for approval (section 1).

## 7. Go live

- [ ] Sections 1–6 are done and the approval is recorded
- [ ] Merge `website-build` into `main` and push (this publishes the site)
- [ ] Check the live site: every page, the form (a real test enquiry), the reviews, the banner and the 404 page
- [ ] In Google Search Console, verify the domain and submit `https://www.finwellmortgages.co.uk/sitemap.xml`
- [ ] Update your Google Business Profile with the website address
- [ ] Test the Home page in Google's Rich Results Test (structured data)

## 8. After launch

- [ ] Check the `enquiries` table regularly. Follow up any row where `email_sent = false`.
- [ ] Re-check stamp duty rates after each Budget
- [ ] Review the legal pages once a year, or whenever you change how you handle data
- [ ] Before adding analytics or any other third-party tool: update the Cookie Policy and the
      consent banner, and get compliance approval
