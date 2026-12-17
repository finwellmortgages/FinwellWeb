<?php
/*
 * RESIDENTIAL MORTGAGES
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'residential',
    'group' => 'mortgages',
    'meta_title'       => 'Residential Mortgage Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Friendly, plain-English residential mortgage advice. We’ll help you understand your options and find a mortgage that suits your plans and budget.',
    'h1'    => ['Mortgage advice for', 'the home you live in.'],
    'intro' => 'Whether you’re buying your next home or reviewing the mortgage you already have, we’ll help you understand your options and find a mortgage that fits your plans and your budget.',
    'who'   => [
        'People buying a home to live in',
        'Homeowners whose current deal is ending',
        'Self-employed people, contractors and anyone with more complex income',
        'Anyone who wants a clear explanation before committing',
    ],
    'help'  => [
        ['Understand your situation', 'We look at your income, outgoings, deposit and plans, so we can work out what’s realistic and affordable for you.'],
        ['Research suitable options', 'We compare mortgages from the lenders available to us, looking at the overall cost – not just the interest rate.'],
        ['Explain it in plain English', 'We set out the features, costs and risks of our recommendation, including fees and any early repayment charges.'],
        ['Help with the application', 'We help you gather your documents, submit the application and keep in touch with the lender, solicitor and estate agent.'],
    ],
    'consider' => [
        'A fixed rate gives you certainty over your payments for a set period, but you may pay a charge if you leave early. Variable and tracker rates can go up as well as down.',
        'A longer mortgage term lowers your monthly payments, but you’ll usually pay more interest overall.',
        'With an interest-only mortgage your monthly payments are lower, but you’ll still owe the full amount at the end of the term and will need a reliable plan to repay it.',
        'Arrangement fees can be paid upfront or added to the loan. If you add them, you’ll pay interest on them too.',
        'Think about how you’d manage if your income fell or interest rates rose.',
    ],
    'faqs' => [
        ['How much can I borrow?', 'Lenders look at your income, your regular outgoings and your credit history. Many lend up to around four to four and a half times income, but it varies, and their affordability checks matter more than a simple multiple. Our affordability calculator gives a rough idea, and we can give you a clearer picture when we talk.'],
        ['How much deposit do I need?', 'Some lenders accept a deposit of 5% of the purchase price. A larger deposit usually gives you access to more deals and lower interest rates.'],
        ['What’s the difference between fixed and variable rates?', 'With a fixed rate, your interest rate stays the same for a set period, such as two or five years. With a variable rate – including tracker and discounted rates – your payments can change during the deal.'],
        ['How long does it take to get a mortgage?', 'It varies by lender. Once your application is submitted, a mortgage offer often takes a few weeks, depending on things like the property valuation and how quickly documents are provided.'],
        ['What documents will I need?', 'Usually proof of identity and address, recent payslips or (if you’re self-employed) tax calculations or accounts, and recent bank statements. We’ll give you a checklist for your situation.'],
        ['Will talking to you affect my credit score?', 'No. An initial conversation doesn’t involve a credit check. Some lenders use a soft search for a decision in principle and others a hard search – we’ll always tell you before anything is done that could show on your credit file.'],
    ],
    'warnings' => [$warnings['repossession']],
];

require SITE_ROOT . '/includes/service-page.php';
