<?php
/*
 * SECOND CHARGE MORTGAGES
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 * CONFIRM: whether second charge mortgages are advised on directly or referred to a specialist.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'second-charge',
    'group' => 'mortgages',
    'meta_title'       => 'Second Charge Mortgage Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Second charge mortgages explained in plain English: how they work, the costs and risks, and the alternatives we’ll compare for you.',
    'h1'    => ['Second charge mortgages,', 'explained.'],
    'intro' => 'A second charge mortgage is a separate loan secured on your home, alongside your existing mortgage. It can be an option if you want to raise money without changing your current mortgage – but it’s important to weigh it up carefully.',
    'who'   => [
        'Homeowners who want to keep their current mortgage deal',
        'People who would pay a large charge to leave their current deal early',
        'Homeowners funding home improvements',
        'People whose current lender won’t lend them more',
    ],
    'help'  => [
        ['Compare all your options', 'We look at borrowing more from your current lender, remortgaging and unsecured borrowing as well as a second charge, so you can see what suits you.'],
        ['Explain the total cost', 'We show you what you’d repay in total, including interest and fees, not just the monthly payment.'],
        ['Research suitable lenders', 'If a second charge is right for you, we look for lenders that fit your circumstances.'],
        ['Guide you through the application', 'We explain each step, from the valuation to the legal work, and keep you updated.'],
    ],
    'consider' => [
        'A second charge loan is secured on your home. If you don’t keep up repayments on your mortgage or the second charge, your home may be repossessed.',
        'Interest rates on second charge mortgages are often higher than on a first mortgage.',
        'Using a second charge to pay off other debts can lower your monthly payments, but you may pay back more overall if the debt is spread over a longer time – and debts that weren’t secured will become secured on your home.',
        'Fees can be added to the loan, which means paying interest on them.',
        'Other options, such as borrowing more from your current lender or an unsecured loan, may suit you better.',
    ],
    'faqs' => [
        ['What is a second charge mortgage?', 'It’s a loan secured on your home that sits behind your main mortgage. You make separate monthly payments to each lender.'],
        ['Why choose this instead of remortgaging?', 'It can make sense if you’re on a good rate you don’t want to lose, or if leaving your current deal would mean a large early repayment charge.'],
        ['How much can I borrow?', 'It depends on how much equity you have in your home, your income and outgoings, and your credit history.'],
        ['Can I get one with a poor credit history?', 'Some lenders will consider it, but interest rates are usually higher. We’ll be honest about what’s realistic.'],
        ['Are second charge mortgages regulated?', 'Second charge mortgages on the home you live in are regulated by the Financial Conduct Authority.'],
    ],
    'warnings' => [$warnings['second_charge'], $warnings['repossession']],
    'note'     => '[CONFIRM: Does Vijay advise on second charge mortgages directly, or refer clients to a specialist? Update this page to match.]',
];

require SITE_ROOT . '/includes/service-page.php';
