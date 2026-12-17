<?php
/*
 * REMORTGAGE
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'remortgage',
    'group' => 'mortgages',
    'meta_title'       => 'Remortgage Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Is your mortgage deal ending? We’ll help you compare switching lender with staying with your current one, so you can choose what suits you.',
    'h1'    => ['Is your mortgage deal', 'coming to an end?'],
    'intro' => 'When your current deal ends, your lender will usually move you onto its standard variable rate, which is often higher. We’ll help you review your options in good time, so you can decide what’s right for you.',
    'who'   => [
        'Homeowners whose deal ends in the next six months',
        'Anyone already on their lender’s standard variable rate',
        'Homeowners thinking about borrowing more, for example for home improvements',
        'People who want to change their mortgage term or repayment type',
    ],
    'help'  => [
        ['Plan ahead', 'Many lenders let you secure a new deal several months before your current one ends. We’ll help you start in good time.'],
        ['Compare switching and staying', 'We look at deals from other lenders alongside the options from your current lender, so you can see both side by side.'],
        ['Look at the whole cost', 'We compare fees, legal and valuation costs and any early repayment charges – not just the headline interest rate.'],
        ['Manage the switch', 'We handle the paperwork and keep in touch with the lender and solicitor until your new mortgage starts.'],
    ],
    'consider' => [
        'Check whether you’d pay an early repayment charge for leaving your current deal before it ends.',
        'A lower rate with a high fee can cost more overall than a slightly higher rate with no fee. It depends on how much you borrow.',
        'Borrowing more increases the amount secured on your home. Moving other debts into your mortgage can lower your monthly payments, but you may pay back more in total because the debt is spread over a longer time.',
        'If your circumstances have changed – for example your income has dropped – staying with your current lender may be simpler, as switching deals with them often involves fewer checks.',
        'Extending your mortgage term lowers your payments but means you’ll pay more interest overall.',
    ],
    'faqs' => [
        ['When should I start looking?', 'Ideally around six months before your deal ends. Many lenders let you secure a new rate in advance, so you can avoid moving onto the standard variable rate.'],
        ['What’s the difference between a remortgage and a product transfer?', 'A remortgage means moving your mortgage to a new lender. A product transfer means taking a new deal with your current lender. We’ll compare both for you.'],
        ['Can I borrow more when I remortgage?', 'Often, yes, depending on your income, your outgoings and your home’s value. Think carefully, because borrowing more increases the debt secured on your home.'],
        ['Will I need a solicitor?', 'Moving to a new lender usually needs some legal work, and some lenders offer it free as part of the deal. A product transfer usually doesn’t need a solicitor.'],
        ['What happens if I do nothing?', 'Most lenders move you onto their standard variable rate when your deal ends. This is often higher than the deals available, so your payments could go up.'],
        ['Can I remortgage before my deal ends?', 'Yes, but you may have to pay an early repayment charge. We’ll work out whether switching early is worth it for you.'],
    ],
    'warnings' => [$warnings['repossession']],
];

require SITE_ROOT . '/includes/service-page.php';
