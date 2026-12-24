<?php
/*
 * COMPLIANCE: All website content must be approved by Winstree Financial
 * Services' compliance team before going live.
 *
 * SITE SETTINGS — edit your details here and they update on every page.
 * Anything in [SQUARE BRACKETS] is a placeholder still to be filled in.
 * Placeholders show with a yellow highlight on the site so they are easy to spot.
 */

$site = [
    'name'          => 'Finwell Mortgages',
    'url'           => 'https://www.finwellmortgages.co.uk',
    'tagline'       => 'A clearer path to your next home',
    'description'   => 'Friendly, plain-English mortgage and protection advice for homeowners, first-time buyers, landlords and business owners.',

    'adviser_name'  => 'Premananth Vijayakumar',
    'adviser_short' => 'Vijay',
    'adviser_role'  => 'Mortgage & Protection Adviser',

    // Phone as you want it shown, and in international format for tap-to-call (e.g. +447700900123).
    'phone_display' => '074666 01807',
    'phone_e164'    => '+447466601807',
    'email'         => 'vijay@finwellmortgages.co.uk',
    // WhatsApp number in international format without + or spaces (e.g. 447700900123).
    'whatsapp'      => '+447466601807',
    'hours'         => '8:30am–6:00pm Mon–Fri, 9:00am–1:00pm Sat',
    'area'          => 'Bexleyheath / London / Kent',

    // Fee wording shown on the site. Must match what you actually charge.
    'fee_wording'   => 'We may charge a fee for mortgage advice. The exact amount depends on your circumstances, and we will confirm it in writing before we start work.',

    // Link to your Google Business Profile reviews.
    'google_profile_url' => '',

    // Social links: leave blank to hide. Example: 'facebook' => 'https://www.facebook.com/...'
    'social' => [
        'facebook'  => 'https://www.facebook.com/finwellmortgages/',
        'instagram' => '',
        'linkedin'  => '',
    ],

    // Appointment form: the submit-enquiry Edge Function URL, e.g.
    // 'https://[PROJECT-REF].supabase.co/functions/v1/submit-enquiry'. Empty = form shows "not connected yet".
    // See docs/supabase-setup.md.
    'enquiry_endpoint' => 'https://ytuxvpmpvoburxotgvda.supabase.co/functions/v1/submit-enquiry',
    // Reviews: the google-reviews Edge Function URL, e.g.
    // 'https://[PROJECT-REF].supabase.co/functions/v1/google-reviews'. Empty = "Read our reviews on Google" link only.
    // See docs/supabase-setup.md (section 7).
    'reviews_endpoint' => 'https://ytuxvpmpvoburxotgvda.supabase.co/functions/v1/google-reviews',
];

// The consent wording is stored with each enquiry, so change it here only.
$consent_text = 'I agree to Finwell Mortgages contacting me about my enquiry and processing my data as set out in the Privacy Policy';

/*
 * REGULATORY INFORMATION — wording supplied by the owner; use exactly.
 * Must be approved by Winstree Financial Services' compliance team.
 */
$regulatory = [
    'risk_warning'  => 'YOUR PROPERTY MAY BE REPOSSESSED IF YOU DO NOT KEEP UP REPAYMENTS ON YOUR MORTGAGE',
    'ar_statement'  => 'Finwell mortgages is an appointed representative of independent mortgage firm Winstree Financial Services Ltd which is authorised and regulated by the Financial Conduct Authority. FCA register number 810624.',
    'fca_intro'     => 'You can find my individual authorization by FCA here:',
    'fca_url'       => 'https://register.fca.org.uk/s/individual?id=003Sk00000l6yRXIAY',
    'fca_link_text' => 'View my FCA register entry',
    'company'       => 'Registered in England. Registration number 11232942. Registered Office Wellington House, 90/92 Butt Road, Colchester, Essex CO3 3DA.',
    'uk_only'       => 'The guidance and/or information contained within the website is subject to UK regulatory regime and is therefore targeted at consumers based in the UK.',
];

/*
 * PRODUCT RISK WARNINGS — reused word for word on the service pages.
 * Must be approved by Winstree Financial Services' compliance team.
 */
$warnings = [
    'repossession'   => $regulatory['risk_warning'],
    'buy_to_let'     => 'The Financial Conduct Authority does not regulate most Buy to Let mortgages.',
    'commercial'     => 'Commercial mortgages are not regulated by the Financial Conduct Authority.',
    'second_charge'  => 'Think carefully before securing other debts against your home.',
    'equity_release' => 'Equity release may involve a home reversion plan or lifetime mortgage which is secured against your property. To understand the features and risks, ask for a personalised illustration.',
    'estate_benefits'=> 'Equity release will reduce the value of your estate and may affect your entitlement to means-tested benefits.',
    'protection'     => 'The cover provided depends on the terms and conditions of your policy, including any exclusions.',
    'no_cash_value'  => 'These policies have no cash-in value at any time. If you stop paying your premiums, your cover will end.',
    'general_insurance' => 'Cover depends on the terms, conditions, limits and exclusions of your policy. Please read your policy documents carefully.',
];

// "How this is arranged" wording for services referred to a specialist colleague
// (commercial, second charge, equity release). Shown on those service pages.
$specialist_referral = 'We arrange this through a trusted, authorised colleague who specialises in this area. We’ll make the introduction and stay in touch throughout.';

/*
 * SERVICES — used by the menu, footer, home page cards and appointment form.
 * 'value' must match the allowed `service` values in the Supabase enquiries table.
 */
$services = [
    'mortgages' => [
        'title' => 'Mortgages',
        'url'   => '/services/mortgages/',
        'items' => [
            ['value' => 'residential',              'title' => 'Residential Mortgages',            'url' => '/services/mortgages/residential/',              'summary' => 'Advice on a mortgage for the home you live in, whether you’re buying or switching.'],
            ['value' => 'first-time-buyer',         'title' => 'First-Time Buyers',                'url' => '/services/mortgages/first-time-buyers/',        'summary' => 'Step-by-step help with your first mortgage, from deposit to moving in.'],
            ['value' => 'remortgage',               'title' => 'Remortgage',                       'url' => '/services/mortgages/remortgage/',               'summary' => 'Reviewing your options when your current deal ends or your needs change.'],
            ['value' => 'moving-home',              'title' => 'Moving Home',                      'url' => '/services/mortgages/moving-home/',              'summary' => 'Arranging the mortgage for your next move, including whether you can take your current deal with you.'],
            ['value' => 'buy-to-let',               'title' => 'Buy-to-Let Mortgages',             'url' => '/services/mortgages/buy-to-let/',               'summary' => 'Mortgages for landlords, whether it’s your first rental property or you have several.'],
            ['value' => 'second-charge',            'title' => 'Second Charge Mortgages',          'url' => '/services/mortgages/second-charge/',            'summary' => 'Borrowing secured on your home alongside your existing mortgage.'],
            ['value' => 'commercial',               'title' => 'Commercial Mortgages',             'url' => '/services/mortgages/commercial/',               'summary' => 'Finance for business premises and commercial property.'],
            ['value' => 'equity-release',           'title' => 'Equity Release',                   'url' => '/services/mortgages/equity-release/',           'summary' => 'Ways for older homeowners to release money tied up in their home.'],
            ['value' => 'retirement-interest-only', 'title' => 'Retirement Interest-Only Mortgages','url' => '/services/mortgages/retirement-interest-only/', 'summary' => 'Interest-only borrowing in later life, usually repaid when your home is eventually sold.'],
        ],
    ],
    'protection' => [
        'title' => 'Insurance & Protection',
        'url'   => '/services/protection/',
        'items' => [
            ['value' => 'life-insurance',      'title' => 'Life Insurance',                 'url' => '/services/protection/life-insurance/',                'summary' => 'Cover that can pay out to help your family if you die during the policy term.'],
            ['value' => 'critical-illness',    'title' => 'Critical Illness Cover',         'url' => '/services/protection/critical-illness-cover/',        'summary' => 'A payout if you’re diagnosed with one of the serious illnesses your policy covers.'],
            ['value' => 'income-protection',   'title' => 'Income Protection',              'url' => '/services/protection/income-protection/',             'summary' => 'A regular income if you can’t work because of illness or injury.'],
            ['value' => 'business-protection', 'title' => 'Business Protection',            'url' => '/services/protection/business-protection/',           'summary' => 'Key person, shareholder protection and relevant life cover for businesses.'],
            ['value' => 'landlord-insurance',  'title' => 'Landlord Insurance',             'url' => '/services/protection/landlord-insurance/',            'summary' => 'Cover for rental properties, such as the building and landlord liability.'],
            ['value' => 'buildings-contents',  'title' => 'Buildings & Contents Insurance', 'url' => '/services/protection/buildings-contents-insurance/',  'summary' => 'Cover for the structure of your home and the things inside it.'],
        ],
    ],
];

$calculators = [
    ['title' => 'Affordability', 'url' => '/calculators/affordability/', 'summary' => 'Get a rough idea of how much you might be able to borrow.'],
    ['title' => 'Repayment',     'url' => '/calculators/repayment/',     'summary' => 'See what your monthly payments and total cost could look like.'],
    ['title' => 'Stamp Duty',    'url' => '/calculators/stamp-duty/',    'summary' => 'Work out the tax on a purchase in England & NI, Scotland or Wales.'],
];

$legal_pages = [
    ['title' => 'Privacy Policy',    'url' => '/legal/privacy/'],
    ['title' => 'Cookie Policy',     'url' => '/legal/cookies/'],
    ['title' => 'Complaints',        'url' => '/legal/complaints/'],
    ['title' => 'Terms of Business', 'url' => '/legal/terms-of-business/'],
    ['title' => 'Accessibility',     'url' => '/legal/accessibility/'],
];
