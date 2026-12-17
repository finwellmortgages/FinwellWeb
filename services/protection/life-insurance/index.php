<?php
/*
 * LIFE INSURANCE
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'life-insurance',
    'group' => 'protection',
    'meta_title'       => 'Life Insurance Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Life insurance explained in plain English. We’ll help you work out how much cover you might need to protect your family and your home.',
    'h1'    => ['Life insurance,', 'in plain English.'],
    'intro' => 'Life insurance can pay out a lump sum if you die during the policy term, helping your family pay off the mortgage, cover bills or keep up with everyday costs. We’ll help you work out how much cover you might need and what it would cost.',
    'who'   => [
        'Homeowners with a mortgage',
        'Parents and anyone with people who depend on them',
        'Couples who rely on both incomes',
        'Anyone who wants to leave something for their loved ones',
    ],
    'help'  => [
        ['Work out what you need', 'We look at your mortgage, other debts, family costs and any cover you already have, such as death-in-service benefit from your employer.'],
        ['Explain the types of cover', 'We explain level and decreasing term cover, and single and joint policies, so you can see what fits.'],
        ['Compare insurers', 'We compare policies from the insurers available to us, looking at what’s covered as well as the price.'],
        ['Help with the application and trusts', 'We help you complete the application accurately and explain how putting a policy in trust works.'],
    ],
    'consider' => [
        'Decreasing term cover is often cheaper and can be matched to a repayment mortgage, but the amount it pays out falls over time.',
        'Level term cover pays out the same amount throughout the policy, so it can help with family costs as well as the mortgage.',
        'A joint policy usually pays out once, on the first death. Two single policies cost more but could pay out twice.',
        'You must answer all health and lifestyle questions fully and honestly. If you don’t, a claim could be refused.',
        'Premiums depend on your age, health, lifestyle and the amount of cover. Some policies have reviewable premiums, which can go up.',
        'Term policies pay nothing if you outlive the policy term.',
    ],
    'faqs' => [
        ['How much life insurance do I need?', 'A common starting point is enough to clear your mortgage and other debts, plus enough to support your family for a number of years, minus any cover you already have. We’ll work through the numbers with you.'],
        ['What’s the difference between level and decreasing cover?', 'Level cover pays the same amount whenever you die during the term. Decreasing cover pays less as time goes on, usually in line with a repayment mortgage.'],
        ['Do I need it if I have death-in-service benefit at work?', 'It may help, but it’s usually tied to your job, so you’d lose it if you left. It may also not be enough on its own.'],
        ['What does “writing a policy in trust” mean?', 'It can help the payout reach the people you choose more quickly, and may mean it isn’t counted as part of your estate. Trusts are legal arrangements – we can explain the options, but we don’t give legal or tax advice.'],
        ['Will I need a medical?', 'Usually not. Most applications just involve health and lifestyle questions. Sometimes the insurer will ask for a report from your GP or a medical, depending on your age, health and the amount of cover.'],
        ['What happens if I stop paying?', 'Your cover ends. Term life insurance has no cash-in value, so you won’t get any money back.'],
    ],
    'warnings' => [$warnings['protection'], $warnings['no_cash_value']],
];

require SITE_ROOT . '/includes/service-page.php';
