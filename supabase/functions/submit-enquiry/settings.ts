/**
 * submit-enquiry – NON-SECRET settings (safe to commit).
 * Secrets (API keys, salt, email addresses) are Supabase secrets – see .env.example.
 *
 * COMPLIANCE: Email wording must be approved by Winstree Financial Services'
 * compliance team before going live.
 */

export const BUSINESS_NAME = "Finwell Mortgages";
export const ADVISER_NAME = "Vijay";

/** Shown in the customer confirmation email. Replace the placeholders before going live. */
export const CONTACT_PHONE = "[PHONE]";
export const RESPONSE_TIME = "[RESPONSE TIME – e.g. within one working day]";
export const WEBSITE_URL = "https://www.finwellmortgages.co.uk";

/** Default allowed origins (CORS). Override with the ALLOWED_ORIGINS secret (comma-separated). */
export const DEFAULT_ALLOWED_ORIGINS = [
  "https://finwellmortgages.co.uk",
  "https://www.finwellmortgages.co.uk",
  "http://localhost:8000",
];

/** Rate limit: no more than this many enquiries from the same email or IP in the window. */
export const RATE_LIMIT_MAX = 3;
export const RATE_LIMIT_WINDOW_MINUTES = 60;

/** Must match the `service` values allowed in public.enquiries and the website's form. */
export const SERVICES: Record<string, string> = {
  "residential": "Residential Mortgages",
  "first-time-buyer": "First-Time Buyers",
  "remortgage": "Remortgage",
  "moving-home": "Moving Home",
  "buy-to-let": "Buy-to-Let Mortgages",
  "second-charge": "Second Charge Mortgages",
  "commercial": "Commercial Mortgages",
  "equity-release": "Equity Release",
  "retirement-interest-only": "Retirement Interest-Only Mortgages",
  "life-insurance": "Life Insurance",
  "critical-illness": "Critical Illness Cover",
  "income-protection": "Income Protection",
  "business-protection": "Business Protection",
  "landlord-insurance": "Landlord Insurance",
  "buildings-contents": "Buildings & Contents Insurance",
  "not-sure": "Not sure yet",
};

export const CONTACT_METHODS: Record<string, string> = {
  phone: "Phone call",
  email: "Email",
  whatsapp: "WhatsApp",
};

export const PREFERRED_TIMES: Record<string, string> = {
  any: "Any time",
  morning: "Morning",
  afternoon: "Afternoon",
  evening: "Evening",
};

/** Regulatory footer for the customer email – same wording as the website. */
export const REGULATORY_FOOTER = [
  "YOUR PROPERTY MAY BE REPOSSESSED IF YOU DO NOT KEEP UP REPAYMENTS ON YOUR MORTGAGE",
  "Finwell mortgages is an appointed representative of independent mortgage firm Winstree Financial Services Ltd which is authorised and regulated by the Financial Conduct Authority. FCA register number 810624.",
  "Registered in England. Registration number 11232942. Registered Office Wellington House, 90/92 Butt Road, Colchester, Essex CO3 3DA.",
  "The guidance and/or information contained within the website is subject to UK regulatory regime and is therefore targeted at consumers based in the UK.",
];
