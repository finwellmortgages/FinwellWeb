<?php
/*
 * CRITICAL ILLNESS COVER
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'critical-illness',
    'group' => 'protection',
    'meta_title'       => 'Critical Illness Cover Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Critical illness cover explained: what it pays for, how policies differ, and how it fits alongside life insurance and income protection.',
    'h1'    => ['Critical illness cover,', 'when you need it most.'],
    'intro' => 'Critical illness cover can pay a lump sum if you’re diagnosed with one of the serious illnesses listed in your policy, such as some cancers, a heart attack or a stroke. It can give you breathing space to focus on your recovery.',
    'who'   => [
        'Homeowners with a mortgage',
        'Self-employed people with no sick pay',
        'Families who rely on one or both incomes',
        'Anyone without savings to fall back on',
    ],
    'help'  => [
        ['Explain what’s covered', 'Each insurer has its own list of conditions and definitions. We explain what they mean in plain English.'],
        ['Compare policies properly', 'We compare how conditions are defined, partial payments and children’s cover – not just the price.'],
        ['Fit it with other cover', 'We look at how critical illness cover could work alongside life insurance and income protection.'],
        ['Help with the application', 'We help you answer the health questions fully and accurately, so your cover is right from the start.'],
    ],
    'consider' => [
        'Policies only pay out for the conditions they list, and only when your diagnosis meets the policy’s definition. Some conditions are covered only at certain stages or levels of severity.',
        'Critical illness cover usually costs more than life insurance on its own.',
        'Existing or previous medical conditions may be excluded or may increase the price.',
        'You must answer all health and lifestyle questions fully and honestly. If you don’t, a claim could be refused.',
        'Critical illness cover pays a single lump sum, while income protection pays a regular income. Many people consider both.',
    ],
    'faqs' => [
        ['What illnesses are covered?', 'It depends on the policy. Most cover a core list of conditions such as some cancers, heart attack and stroke, and many cover far more. The exact definitions matter, and we’ll explain them.'],
        ['How is this different from income protection?', 'Critical illness cover pays a one-off lump sum on diagnosis of a listed condition. Income protection pays a monthly income if you can’t work because of any illness or injury covered by the policy.'],
        ['Can my children be covered?', 'Many policies include some cover for children at no extra cost. We’ll check what each policy offers.'],
        ['What if I already have a health condition?', 'You may still be able to get cover, but that condition might be excluded or the price could be higher. It’s always worth asking.'],
        ['Can I combine it with life insurance?', 'Yes. A combined policy usually pays out once – either on diagnosis of a covered illness or on death, whichever happens first.'],
    ],
    'warnings' => [$warnings['protection'], $warnings['no_cash_value']],
];

require SITE_ROOT . '/includes/service-page.php';
