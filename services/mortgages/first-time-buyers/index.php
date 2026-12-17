<?php
/*
 * FIRST-TIME BUYERS
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'first-time-buyer',
    'group' => 'mortgages',
    'meta_title'       => 'First-Time Buyer Mortgage Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Buying your first home? We’ll guide you step by step, from working out your budget to getting the keys, in plain English and with no pressure.',
    'h1'    => ['Your first home,', 'explained step by step.'],
    'intro' => 'Buying your first home is exciting, but there’s a lot to take in. We’ll guide you through every stage – from working out what you can afford to the day you get the keys.',
    'who'   => [
        'People buying a home for the first time',
        'Buying on your own, with a partner, or with a friend or family member',
        'Using a deposit gifted by family',
        'Saving with a Lifetime ISA or other savings',
    ],
    'help'  => [
        ['Work out your budget', 'We look at what lenders may offer and what the monthly payments could be, including the other costs of buying, like legal fees and surveys.'],
        ['Get a decision in principle', 'We help you get a decision in principle, so you can show estate agents you’re ready to buy.'],
        ['Find a suitable mortgage', 'We compare options from the lenders available to us, including deals for smaller deposits where they’re right for you.'],
        ['Guide you to completion', 'We explain each step and keep in touch with the lender, solicitor and estate agent, so you always know what’s happening.'],
    ],
    'consider' => [
        'A smaller deposit can get you on the ladder sooner, but usually means higher interest rates and a greater risk of negative equity if house prices fall.',
        'Budget for more than the deposit: legal fees, surveys, any mortgage fees, moving costs and, depending on the price and where you buy, stamp duty or its equivalent.',
        'If family are gifting you money for your deposit, lenders will usually want a signed letter confirming it’s a gift and not a loan.',
        'If you’re buying with someone, think about how you’ll own the property and what would happen if one of you wanted to sell. Your solicitor can advise on the legal side.',
        'Government schemes and accounts such as the Lifetime ISA have rules and limits that can change. We’ll check what’s available when we talk.',
    ],
    'faqs' => [
        ['How much deposit do I need?', 'Some lenders accept a deposit of 5% of the purchase price. Saving a bigger deposit usually gives you more choice and lower interest rates, so it’s worth weighing up waiting a little longer against buying sooner.'],
        ['Do first-time buyers pay stamp duty?', 'It depends on where you buy and the price. In England and Northern Ireland, first-time buyers may pay less stamp duty on cheaper homes. Scotland and Wales have their own taxes and rules. Our stamp duty calculator gives you an estimate.'],
        ['What is a decision in principle?', 'It’s a statement from a lender saying how much it may be willing to lend, based on some basic checks. It isn’t a guaranteed offer, but it shows estate agents and sellers that you’re a serious buyer.'],
        ['Can my family help me buy?', 'Yes. The most common way is a gifted deposit. Some lenders also offer mortgages where a family member’s savings or income support your application. These carry risks for your family too, so they may want to take their own advice.'],
        ['Can I get a mortgage if I’m self-employed?', 'Yes. Lenders usually ask for one to two years of accounts or tax calculations, although some will consider less. We’ll help you get your paperwork in order.'],
        ['What happens after I get a mortgage offer?', 'Your solicitor completes the legal work and searches. When everything is ready, you exchange contracts and agree a completion date – the day the money is sent and you get the keys.'],
    ],
    'warnings' => [$warnings['repossession']],
];

require SITE_ROOT . '/includes/service-page.php';
