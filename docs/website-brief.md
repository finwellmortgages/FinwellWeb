# Finwell Mortgages – website brief

<!-- COMPLIANCE: All website content must be approved by Winstree Financial Services' compliance team before going live. -->

This is the content and design brief for the Finwell Mortgages website. Section 2 (technical setup) overrides section 1 where they differ. Section 3 records decisions made during the build.

---

## 1. Content and design brief

Build a complete, professional website for Finwell Mortgages, a UK mortgage and protection business. Make it warm, trustworthy and easy to understand for everyday homeowners, first-time buyers, landlords and business owners.

### About the business
- Business name: Finwell Mortgages
- Adviser: Premananth Vijayakumar ("Vijay"), Mortgage & Protection Adviser
- Phone: [PHONE] | Email: [EMAIL] | WhatsApp: [NUMBER] | Office hours: [HOURS]
- Area covered: [TOWN / AREA], helping clients across the UK
- Fees: [e.g. "We may charge a fee for mortgage advice. The exact amount depends on your circumstances, and we will confirm it in writing before we start work."]
- Tagline: "A clearer path to your next home"

Use placeholders in [SQUARE BRACKETS] for anything not yet given. Do NOT invent reviews, testimonials, statistics, awards, lender numbers or years of experience.

### Brand
- Colours: navy #092B55 (primary), teal #08A995 (accent), dark teal #087F76 (hover), slate #18324F (body text), grey #66788D (secondary text), white and very light mint/grey backgrounds
- Font: Inter (headings Extra Bold 800 with slightly tight letter spacing; body Regular 400)
- Logo: a house icon next to the wordmark "Fin" (navy) + "well" (teal) in Inter 800, with "MORTGAGES" in small, letter-spaced grey capitals underneath. Reuse the existing logo exactly; do not redraw it.
- Tone: friendly, plain English, no jargon, never pushy. Clean, modern and calm, with plenty of white space.

### Header (every page)
- A slim top bar with phone and email as clickable links (tel: and mailto:), plus a WhatsApp link
- Below it, a sticky main header with the logo, the menu and a "Book an appointment" button
- Menu, in this order: Home | Services | Calculators | About Us | Contact Us
  - Services dropdown, two groups:
    - Mortgages: Residential Mortgages, First-Time Buyers, Remortgage, Moving Home, Buy-to-Let Mortgages, Second Charge Mortgages, Commercial Mortgages, Equity Release, Retirement Interest-Only Mortgages
    - Insurance & Protection: Life Insurance, Critical Illness Cover, Income Protection, Business Protection, Landlord Insurance, Buildings & Contents Insurance
  - Calculators dropdown: Affordability, Repayment, Stamp Duty
- On mobile, a hamburger menu with tap-to-call and email buttons

### Home page sections (in this order)
1. Hero – the tagline, a short intro line, and two buttons: "Book an appointment" and "Try our calculators"
2. Our services – cards for each mortgage and protection service, each linking to its page
3. How it works – 4 steps: Free chat → We search the market → Recommendation & application → Completion and aftercare
4. Mortgage calculators – tabs for the three calculators
5. Meet your adviser – a photo placeholder, a short bio and a "Book an appointment" button
6. Google reviews – real reviews from the Google Business Profile
7. Appointment form
8. Regulatory information just above the footer, then the footer

### Calculators
Plain JavaScript, clear labels, £ formatting, results that update as the visitor types, and a "Speak to an adviser" button under each result. Under every calculator: "These calculators are for illustration only and are not a mortgage offer or advice. Results depend on your circumstances and lender criteria."

1. Affordability – single or joint application, annual income for each applicant, other annual income, monthly commitments (loans, credit cards, childcare). Output: an estimated borrowing range using an income multiple of 4 to 4.5 times income, reduced for commitments. Keep the multiples in one easy-to-change setting.
2. Repayment – loan amount, interest rate (%), term (years), repayment or interest-only. Output: monthly payment, total interest, total amount repayable, and a simple chart of the balance over time.
3. Stamp duty – country selector for England & Northern Ireland (SDLT), Scotland (LBTT) and Wales (LTT). Inputs: property price and buyer type (first-time buyer, home mover, or additional property / buy-to-let). Show the tax due and a band-by-band breakdown. Use CURRENT official rates from GOV.UK, Revenue Scotland and the Welsh Revenue Authority (look them up; do not rely on memory). Include first-time buyer relief and its price limits, and the higher rates for additional dwellings (including Scotland's ADS). Store all rates in one commented settings object and show "Rates last checked: [DATE]".

### Appointment form
- Fields: full name, email, phone, service (dropdown of every service), preferred contact method (phone, email or WhatsApp), preferred date and time, message
- Required consent checkbox: "I agree to Finwell Mortgages contacting me about my enquiry and processing my data as set out in the Privacy Policy" (linking to the Privacy Policy)
- Validation, a friendly thank-you message after sending, and spam protection (honeypot field)
- Also shown on the Contact Us page, with phone, email, WhatsApp and office hours

### Google reviews
- Real reviews from the Google Business Profile only: star ratings, reviewer names, dates, overall rating and review count, and a "See all reviews on Google" button
- Never show made-up or sample reviews. Until connected, show a "Read our reviews on Google" button linking to [GOOGLE PROFILE LINK]

### Service pages
Each includes: a clear headline and short intro saying who it's for; "How we can help" in 3–5 points; a balanced "Things to consider" section; 4–6 FAQs as an accordion; the correct risk warning; and a "Book an appointment" button.

Product-specific warnings:
- Buy-to-Let: "The Financial Conduct Authority does not regulate most Buy to Let mortgages."
- Commercial: "Commercial mortgages are not regulated by the Financial Conduct Authority."
- Second Charge: "Think carefully before securing other debts against your home."
- Equity Release and RIO: "Equity release may involve a home reversion plan or lifetime mortgage which is secured against your property. To understand the features and risks, ask for a personalised illustration." Also say clearly that it will reduce the value of the estate and may affect entitlement to means-tested benefits.
- Protection: say that cover depends on the policy terms and conditions.
- Landlord and Buildings & Contents insurance: [whether arranged directly or referred to a partner – to be confirmed]

### Regulatory information (just above the footer, on EVERY page – this wording exactly)
First line prominent, in capitals and bold:

YOUR PROPERTY MAY BE REPOSSESSED IF YOU DO NOT KEEP UP REPAYMENTS ON YOUR MORTGAGE

Finwell mortgages is an appointed representative of independent mortgage firm Winstree Financial Services Ltd which is authorised and regulated by the Financial Conduct Authority. FCA register number 810624.

You can find my individual authorization by FCA here: https://register.fca.org.uk/s/individual?id=003Sk00000l6yRXIAY
(a link that opens in a new tab, with the link text "View my FCA register entry")

Registered in England. Registration number 11232942. Registered Office Wellington House, 90/92 Butt Road, Colchester, Essex CO3 3DA.

The guidance and/or information contained within the website is subject to UK regulatory regime and is therefore targeted at consumers based in the UK.

### Footer
- Logo, short description, quick links, list of services, contact details, social media icons [LINKS]
- Links to Privacy Policy, Cookie Policy, Complaints (including the right to refer to the Financial Ombudsman Service), Terms of Business and Accessibility – template pages with placeholders
- © [YEAR] Finwell Mortgages. All rights reserved.

### Compliance
- Fair, clear and not misleading language (FCA Consumer Duty). No "guaranteed approval", "best rates", "cheapest", and no pressure tactics.
- Cookie consent banner that only sets non-essential cookies (including analytics and Google review scripts) after the visitor accepts.
- Every page carries a comment saying the content must be approved by Winstree Financial Services' compliance team before going live.

### Technical
- Fully responsive, mobile-first, fast, accessible (WCAG 2.2 AA: contrast, alt text, keyboard navigation, labelled form fields)
- SEO: unique title and meta description per page, local SEO for [TOWN], schema.org FinancialService / LocalBusiness markup, clean URLs
- Easy to edit and host

---

## 2. Technical setup (overrides section 1)

- Code: GitHub repo finwellmortgages/FinwellWeb, default branch main. Build on branch `website-build`; merge to main only when the owner says so.
- Hosting: Hostinger, deployed from the GitHub repo. Domain finwellmortgages.co.uk.
- Database: Supabase. Email: Resend (sending domain to be verified).

### Architecture
1. Front end: no build step, served directly by Hostinger.
2. Supabase stores every enquiry in `public.enquiries` (created by the owner). Do not run migrations or change the database; provide SQL for the owner to run.
3. Edge Function `submit-enquiry` (TypeScript/Deno):
   - CORS limited to https://finwellmortgages.co.uk, https://www.finwellmortgages.co.uk and the local test address
   - Server-side validation, honeypot rejection, rate limit (same email or IP more than 3 times in 1 hour)
   - Inserts into `public.enquiries` using the service role key (Supabase secret only)
   - Sends via Resend: (a) a notification to the owner with all details; (b) a short confirmation to the customer saying when they'll hear back, with the phone number and regulatory footer, and NO financial details
   - Sets `email_sent = true` when emails send. If email fails, the enquiry is still saved and the visitor still sees success.
   - Clear JSON success/error responses
4. Edge Function `google-reviews`: fetches Google Business Profile reviews via the Google Places API (key as a Supabase secret only), short cache, follows Google's display and attribution rules. If not configured, the site shows a "Read our reviews on Google" link. Never show made-up reviews.
5. Calculators run entirely in the browser; nothing is stored.

### Security rules
- Never put secret keys (Supabase service role, Resend, Google) in front-end code, the repo or messages. The front end may only use the Supabase project URL and publishable/anon key.
- `.gitignore` covers `.env`, `.env.*` and `supabase/.temp`; `.env.example` has variable names only.
- The owner sets secrets and runs SQL.
- `enquiries` has Row Level Security on, with no public read access.

### Database table `public.enquiries` (created by the owner)
Columns: id (uuid), created_at, full_name, email, phone, service, contact_method ('phone' | 'email' | 'whatsapp'), preferred_date, preferred_time ('morning' | 'afternoon' | 'evening' | 'any'), message, consent (must be true), consent_text, source_page, user_agent, ip_hash, status ('new' | 'contacted' | 'booked' | 'closed' | 'spam'), email_sent, notes.

Allowed `service` values: residential, first-time-buyer, remortgage, moving-home, buy-to-let, second-charge, commercial, equity-release, retirement-interest-only, life-insurance, critical-illness, income-protection, business-protection, landlord-insurance, buildings-contents, not-sure.

Store a hashed IP only (SHA-256 with a secret salt), never the raw IP.

### Brand source
The original "coming soon" page (`index.php` on main) is the source of truth for the logo, colours and typography. Brand tokens live in `css/brand.css`:

| Token | Value | Use |
|---|---|---|
| --navy | #092B55 | primary, headings, logo |
| --navy-deep | #061D3B | dark sections, footer |
| --teal | #08A995 | accents, "well", highlights |
| --teal-dark | #087F76 | hover, teal text on white |
| --ink | #18324F | body text |
| --slate | #66788D | secondary text |
| --slate-light | #8794A2 | captions, meta |
| --teal-tint | rgba(8,169,149,0.10) | badges, soft backgrounds |
| --navy-tint | rgba(9,43,85,0.10) | borders, cards |

Font: Inter 400, 600, 700, 800. Theme colour #092B55. Favicon, Apple touch icon and a 1200×630 sharing image made from the house mark.

### Build phases (stop for the owner's OK after each)
1. Site structure, header/footer, design system and Home page
2. Service pages (mortgages, then protection)
3. The three calculators (rates checked against official sources and calculators)
4. Appointment form, `submit-enquiry` Edge Function and email templates
5. `google-reviews` Edge Function and reviews section
6. About, Contact and legal pages, then SEO, cookie banner and accessibility checks
7. Final review and deployment

Always ask before installing anything, changing anything outside the repo, deploying Edge Functions, committing, pushing, or deleting/overwriting files.

---

## 3. Decisions log

- **PHP includes** (chosen by the owner): pages are PHP files that share one header, footer and settings file. No build step; Hostinger runs PHP.
- **Contrast:** white text on #08A995 is about 2.9:1 and fails WCAG AA. Buttons use navy, or #087F76 with white text. #08A995 is used for accents, icons, large display text and text on dark backgrounds. #8794A2 (slate-light) and #66788D on tinted backgrounds are below 4.5:1, so small secondary text uses a slightly darker `--text-muted` (#56677B). #087F76 is 4.9:1 on white but only 4.4:1 on the tinted section backgrounds, so small teal text, links and badges use `--teal-text` (#066B64, 5.5:1 or more everywhere); #087F76 stays for buttons, icons, focus rings and large heading accents. Form field borders use #74859A (3.8:1).
- **Fonts:** Inter is served from the site itself (not Google Fonts), so no visitor data goes to Google before consent.
- **Regulatory wording:** used exactly as given. Flagged for compliance: "Finwell mortgages" (lower-case m), "authorization" (US spelling), whether "independent" is accurate, and whose company details the registration number and office belong to.
- **Enquiries:** the form posts to the `submit-enquiry` Edge Function, with JWT verification off; protection comes from CORS, validation, the honeypot and a rate limit. The enquiry is saved before any email is sent, and emails go out in the background, so an email failure never loses an enquiry. Only a salted SHA-256 hash of the IP is stored.
- **Reviews:** loaded from `google-reviews` only after the visitor allows "Google reviews" (the brief classes them as non-essential). They're shown unedited, in Google's order, with Google Maps and author attribution; there's a 15-minute in-memory cache and nothing is stored.
- **Consent:** stored in localStorage (`fw-consent`) as essential storage, for 12 months. Accept and reject have equal weight. There are no analytics; any added later must go through `js/consent.js`.
- **Legal pages** are templates with visible placeholders and a draft notice, and need completing and compliance approval before launch.
- **Launch:** see `docs/launch-checklist.md`. A password-protected staging subdomain is recommended for Winstree's review before `main` is updated.
