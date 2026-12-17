<?php
/*
 * BUSINESS PROTECTION
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'business-protection',
    'group' => 'protection',
    'meta_title'       => 'Business Protection Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Key person insurance, shareholder protection and relevant life cover, explained in plain English for business owners and directors.',
    'h1'    => ['Protection for', 'your business.'],
    'intro' => 'If a key person in your business died or became seriously ill, could the business carry on? Business protection can help your business cope with losing a key person, help the remaining owners keep control, and provide life cover for directors and employees.',
    'who'   => [
        'Limited company directors and shareholders',
        'Partnerships and LLPs',
        'Businesses that depend on one or two key people',
        'Businesses with loans that a key person has guaranteed',
    ],
    'help'  => [
        ['Key person protection', 'Cover that pays the business if someone vital to it dies or becomes seriously ill, to help with lost profits, recruitment or loan repayments.'],
        ['Shareholder and partnership protection', 'Cover that gives the remaining owners the money to buy a deceased or seriously ill owner’s share, so the business stays in the right hands.'],
        ['Relevant life cover', 'A life insurance policy paid for by the company for a director or employee, similar to death-in-service benefit.'],
        ['Work with your advisers', 'We work alongside your accountant and solicitor, who handle the tax and legal side, such as agreements between owners.'],
    ],
    'consider' => [
        'Working out how much cover you need takes care – for example, how much profit a key person generates, or what each owner’s share is worth.',
        'Shareholder protection usually needs a legal agreement between the owners as well as the insurance. Your solicitor can help with this.',
        'The tax treatment of business protection depends on your circumstances and how the policy is set up, and tax rules can change. We don’t give tax advice, so please speak to your accountant.',
        'Your cover should be reviewed as the business grows or the owners change.',
    ],
    'faqs' => [
        ['What is key person insurance?', 'It’s a policy taken out by the business on someone whose loss would seriously affect it, such as a founder, director or top salesperson. The payout goes to the business.'],
        ['What happens to my shares if I die?', 'Without planning, your shares usually pass under your will, possibly to family members who may not want to be involved. Shareholder protection can give your co-owners the money to buy them, and your family a fair price.'],
        ['What is relevant life cover?', 'It’s individual life insurance for a director or employee, paid for by the business. The payout goes to the person’s family, usually through a trust.'],
        ['Who pays for business protection?', 'It’s usually paid for by the business, although some arrangements are paid for by the owners themselves.'],
        ['Do I need a solicitor?', 'For shareholder or partnership protection, usually yes – to draw up the agreement between owners. We’ll work alongside them.'],
    ],
    'warnings' => [$warnings['protection'], $warnings['no_cash_value']],
];

require SITE_ROOT . '/includes/service-page.php';
