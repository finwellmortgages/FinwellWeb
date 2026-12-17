<?php
/*
 * RETIREMENT INTEREST-ONLY (RIO) MORTGAGES
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 * CONFIRM: whether RIO mortgages are advised on directly or referred to a specialist.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'retirement-interest-only',
    'group' => 'mortgages',
    'meta_title'       => 'Retirement Interest-Only Mortgages in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Retirement interest-only (RIO) mortgages explained: how they work, how they compare with equity release, and what to think about first.',
    'h1'    => ['Retirement interest-only', 'mortgages.'],
    'intro' => 'A retirement interest-only (RIO) mortgage lets you borrow against your home in later life, paying only the interest each month. The loan itself is usually repaid when your home is sold – typically when you die or move into long-term care.',
    'who'   => [
        'Older homeowners whose interest-only mortgage is ending',
        'Homeowners in later life who want to borrow but keep payments manageable',
        'People who can afford monthly interest payments from their pension or other income',
    ],
    'help'  => [
        ['Review your situation', 'We look at your income in retirement, your home and what you want to achieve.'],
        ['Compare the alternatives', 'We compare a RIO mortgage with a standard mortgage, a lifetime mortgage and downsizing, so you can see the trade-offs.'],
        ['Check it stays affordable', 'We think about what would happen if your income changed – for example if you or your partner died.'],
        ['Explain the long-term effects', 'We explain how the loan is repaid and what it means for your estate.'],
    ],
    'consider' => [
        'You must keep up the monthly interest payments for as long as you have the mortgage. If you don’t, your home may be repossessed.',
        'Think about whether you could still afford the payments if your income fell, for example if you or your partner died.',
        'Because the loan is repaid from the sale of your home, it will reduce the value of your estate and what you can leave to your family.',
        'Borrowing against your home may affect your entitlement to means-tested benefits.',
        'Unlike most lifetime mortgages, the amount you owe doesn’t grow as long as you pay the interest each month.',
        'There may be early repayment charges if you repay the loan early.',
    ],
    'faqs' => [
        ['How is a RIO mortgage different from a standard interest-only mortgage?', 'A RIO mortgage has no fixed end date. The loan is usually repaid when your home is sold after you die or move into long-term care.'],
        ['How is it different from a lifetime mortgage?', 'With a RIO mortgage you pay the interest every month, so the debt doesn’t grow, and the lender checks you can afford the payments. With most lifetime mortgages, the interest is added to the loan instead.'],
        ['Is there an age limit?', 'Minimum ages vary by lender and are often 55 or over. There’s usually no maximum age.'],
        ['What happens if I can’t keep up the payments?', 'Speak to your lender as soon as possible. If you can’t keep up the payments, your home may be repossessed.'],
        ['What happens if there are two of us?', 'With a joint mortgage, the loan is usually repaid when the last borrower dies or moves into long-term care.'],
    ],
    'warnings' => [$warnings['equity_release'], $warnings['estate_benefits'], $warnings['repossession']],
    'note'     => '[CONFIRM: Does Vijay advise on retirement interest-only mortgages directly, or refer clients to a specialist? Update this page to match.]',
];

require SITE_ROOT . '/includes/service-page.php';
