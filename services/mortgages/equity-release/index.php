<?php
/*
 * EQUITY RELEASE
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 * CONFIRM: equity release advice needs a specialist qualification and permission.
 * Confirm whether Vijay advises directly or refers clients to a specialist.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'equity-release',
    'group' => 'mortgages',
    'meta_title'       => 'Equity Release Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Equity release explained clearly: lifetime mortgages and home reversion plans, the costs and risks, and the alternatives to consider first.',
    'h1'    => ['Equity release,', 'explained clearly.'],
    'intro' => 'Equity release lets homeowners in later life access some of the money tied up in their home without having to move. It’s a big decision with long-term effects, so we’ll take time to explain how it works, what it costs and the alternatives.',
    'who'   => [
        'Homeowners aged 55 or over (age limits depend on the plan)',
        'People wanting a lump sum or extra income in retirement',
        'Homeowners wanting to pay off an existing mortgage',
        'People thinking about helping their family financially',
    ],
    'help'  => [
        ['Look at every option first', 'We talk through alternatives such as downsizing, using savings, a retirement interest-only mortgage or other borrowing before equity release.'],
        ['Explain the types of plan', 'We explain how lifetime mortgages and home reversion plans work, and how they differ.'],
        ['Show you the long-term cost', 'We give you a personalised illustration showing how the amount you owe could grow over time.'],
        ['Involve the people who matter', 'We encourage you to involve your family. You’ll also need your own solicitor to give independent legal advice before the plan goes ahead.'],
    ],
    'consider' => [
        'With a lifetime mortgage, interest is usually added to the loan and charged on the growing balance, so the amount you owe can grow quickly over time.',
        'Equity release will reduce the value of your estate, so there will be less to leave to your family.',
        'Releasing money from your home may affect your entitlement to means-tested benefits.',
        'Early repayment charges can be high if you repay the plan early or switch to another plan.',
        'With a home reversion plan, you sell all or part of your home for less than its market value.',
        'Plans that meet Equity Release Council standards include a no-negative-equity guarantee, so you’ll never owe more than the value of your home when it’s sold.',
    ],
    'faqs' => [
        ['What is equity release?', 'It’s a way of releasing money from your home while you continue to live there. The two main types are lifetime mortgages and home reversion plans.'],
        ['How old do I need to be?', 'Lifetime mortgages are usually available from age 55, and home reversion plans from around 60 or 65, depending on the provider.'],
        ['Will I still own my home?', 'With a lifetime mortgage, yes – the loan is secured on your home. With a home reversion plan, you sell all or part of your home but keep the right to live there for life.'],
        ['Do I have to make monthly payments?', 'Not usually. Some plans let you make optional payments to reduce how much the loan grows.'],
        ['Can I move house later?', 'Most plans can be moved to a new home, as long as the new property meets the provider’s criteria.'],
        ['Should I involve my family?', 'We strongly encourage it. Equity release affects what you can leave to them, so it helps if they understand your decision.'],
    ],
    'warnings' => [$warnings['equity_release'], $warnings['estate_benefits']],
    'note'     => '[CONFIRM: Equity release advice needs a specialist qualification and permission. Does Vijay advise on equity release directly, or refer clients to a specialist? Update this page to match.]',
];

require SITE_ROOT . '/includes/service-page.php';
