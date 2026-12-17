<?php
/*
 * MOVING HOME
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'moving-home',
    'group' => 'mortgages',
    'meta_title'       => 'Moving Home Mortgage Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Moving home? We’ll help you decide whether to take your current mortgage with you or start afresh, and keep things moving through the chain.',
    'h1'    => ['Moving home?', 'Let’s sort the mortgage.'],
    'intro' => 'Moving means juggling a sale, a purchase and a mortgage all at once. We’ll help you work out your options – whether that’s taking your current deal with you or starting afresh – and keep things moving.',
    'who'   => [
        'Homeowners selling one home and buying another',
        'Moving up the ladder or downsizing',
        'Anyone with a fixed or tracker deal that hasn’t ended yet',
        'People whose circumstances have changed since their last mortgage',
    ],
    'help'  => [
        ['Check your current mortgage', 'We look at whether your deal can be moved to a new home (called porting) and whether any early repayment charges apply.'],
        ['Compare your options', 'We compare porting your mortgage with taking out a new one, so you can see the costs of each.'],
        ['Plan the costs of moving', 'We help you budget for stamp duty, legal fees, estate agent fees and removals alongside your mortgage.'],
        ['Keep the timings on track', 'We keep in touch with your lender, solicitor and estate agent to help things run smoothly through the chain.'],
    ],
    'consider' => [
        'Porting isn’t automatic. Your lender will check your income and the new property again, and any extra borrowing may be on a different rate.',
        'Leaving your current deal early may mean paying an early repayment charge. Sometimes it’s still worth it – we’ll help you work it out.',
        'If your sale and purchase dates don’t line up, think about how you’d manage – for example with temporary accommodation or storage.',
        'Remember to budget for stamp duty (or its equivalent in Scotland and Wales), legal fees, estate agent fees and removal costs.',
    ],
    'faqs' => [
        ['Can I take my mortgage with me?', 'Many mortgages can be “ported” to a new property, but it isn’t guaranteed. Your lender will need to approve the new property and reassess your circumstances.'],
        ['What if I need to borrow more?', 'If you port your mortgage, the extra amount is usually a separate deal, possibly at a different rate and on different terms. We’ll compare this with switching to a new lender.'],
        ['Do I have to sell before I buy?', 'Most people sell and buy at the same time, as part of a chain. If you want to buy first, we can talk through the options and their risks.'],
        ['How can I avoid an early repayment charge?', 'You may be able to port your current deal, or time your move for when the deal ends. We’ll look at the numbers with you.'],
        ['How much stamp duty will I pay?', 'It depends on the price and where you’re buying. Our stamp duty calculator gives an estimate for England and Northern Ireland, Scotland and Wales.'],
    ],
    'warnings' => [$warnings['repossession']],
];

require SITE_ROOT . '/includes/service-page.php';
