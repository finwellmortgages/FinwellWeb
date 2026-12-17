<?php
/*
 * INCOME PROTECTION
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'income-protection',
    'group' => 'protection',
    'meta_title'       => 'Income Protection Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Income protection explained in plain English: how it pays a monthly income if you can’t work through illness or injury, and what to look for.',
    'h1'    => ['Protect your income,', 'protect your plans.'],
    'intro' => 'Income protection can pay you a regular monthly income if you can’t work because of illness or injury, until you return to work, retire or the policy ends. For most people, their income is what keeps everything else running.',
    'who'   => [
        'Employees whose sick pay wouldn’t last long',
        'Self-employed people with no sick pay',
        'Homeowners with a mortgage to pay',
        'Anyone whose household relies on their income',
    ],
    'help'  => [
        ['Check what you already have', 'We look at your employer’s sick pay, statutory sick pay and your savings, so you only pay for cover you need.'],
        ['Choose the waiting period', 'We help you decide how long to wait before payments start, balancing cost against what you could manage without.'],
        ['Compare the cover', 'We compare how insurers decide whether you can work, and how long they’d pay for.'],
        ['Help with the application', 'We help you answer the health and income questions fully and accurately.'],
    ],
    'consider' => [
        'Policies usually pay a percentage of your income, not all of it.',
        'A longer waiting period before payments start makes the policy cheaper, but you’ll need to cover yourself until then.',
        'Short-term policies only pay for a limited time per claim, such as one or two years. Long-term policies can pay until retirement but cost more.',
        'How the insurer decides whether you can work matters. “Own occupation” cover pays if you can’t do your own job, and is usually the most comprehensive.',
        'Premiums can be guaranteed or reviewable. Reviewable premiums can go up.',
    ],
    'faqs' => [
        ['How much does income protection pay?', 'Usually a percentage of your income before tax, often between 50% and 70%, depending on the insurer and your circumstances.'],
        ['When do payments start?', 'After a waiting period you choose, often between four weeks and a year. Many people match it to when their sick pay ends.'],
        ['How is it different from critical illness cover?', 'Income protection pays a regular income while you can’t work because of illness or injury. Critical illness cover pays a single lump sum on diagnosis of a listed condition.'],
        ['Can I get it if I’m self-employed?', 'Yes. The insurer will usually base your cover on your earnings as shown in your accounts or tax returns.'],
        ['Does it cover redundancy?', 'No. Income protection covers illness and injury. Cover for unemployment is a different type of insurance.'],
    ],
    'warnings' => [$warnings['protection'], $warnings['no_cash_value']],
];

require SITE_ROOT . '/includes/service-page.php';
