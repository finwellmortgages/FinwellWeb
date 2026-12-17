<?php
/*
 * BUY-TO-LET MORTGAGES
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'buy-to-let',
    'group' => 'mortgages',
    'meta_title'       => 'Buy-to-Let Mortgage Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Buy-to-let mortgage advice for first-time and portfolio landlords, including limited company purchases. Clear, plain-English guidance.',
    'h1'    => ['Mortgages for landlords,', 'new and experienced.'],
    'intro' => 'Whether you’re buying your first rental property or adding to a portfolio, we’ll help you understand how buy-to-let lending works and find options that suit your plans.',
    'who'   => [
        'First-time landlords',
        'Experienced and portfolio landlords',
        'Buying through a limited company',
        'Homeowners letting out a former home',
        'Landlords remortgaging a rental property',
    ],
    'help'  => [
        ['Explain how lenders assess you', 'Buy-to-let lending is mostly based on the expected rent. We explain how lenders work this out and what it means for how much you can borrow.'],
        ['Find suitable lenders', 'Whether you’re buying in your own name or through a limited company, we research lenders that fit your circumstances.'],
        ['Plan your costs', 'We help you think through the deposit, higher stamp duty, fees, insurance, letting costs and maintenance.'],
        ['Look at your protection', 'We can talk through landlord insurance and personal protection, so a problem doesn’t put your plans at risk.'],
    ],
    'consider' => [
        'Lenders usually expect a bigger deposit for buy-to-let, often 25% or more, and base the loan mainly on the expected rent.',
        'There may be times when the property is empty or tenants don’t pay. Make sure you could still cover the mortgage if that happens.',
        'Rental income is taxable, and the tax rules for landlords have changed in recent years. Buying through a limited company has pros and cons. We don’t give tax advice, so please speak to an accountant.',
        'Buying an additional property usually means paying higher rates of stamp duty (or its equivalent in Scotland and Wales).',
        'Landlords have legal responsibilities, including safety checks and protecting tenants’ deposits.',
        'Property values can fall as well as rise.',
    ],
    'faqs' => [
        ['How much deposit do I need for buy-to-let?', 'Usually at least 25% of the property’s value, although some lenders accept less. A bigger deposit can give you access to more deals.'],
        ['How do lenders work out how much I can borrow?', 'Most lenders check that the expected rent covers the mortgage payment by a set margin, often 125% to 145%, worked out at a test interest rate. Some also take your personal income into account.'],
        ['Can I buy through a limited company?', 'Yes. Many landlords do, and there are lenders that specialise in it. The tax effects can be significant, so speak to an accountant before you decide.'],
        ['What is a consumer buy-to-let mortgage?', 'It’s for people who didn’t buy the property as a business investment – for example, if you’re letting out a home you used to live in or one you inherited. These mortgages are regulated by the Financial Conduct Authority.'],
        ['Can I have an interest-only buy-to-let mortgage?', 'Yes, many are interest-only. Your monthly payments are lower, but you’ll still owe the full amount at the end and will need a plan to repay it, such as selling the property.'],
        ['Do I need landlord insurance?', 'Lenders usually insist on buildings insurance, and many landlords also take out landlord insurance to cover things like liability and loss of rent.'],
    ],
    'warnings' => [$warnings['buy_to_let'], $warnings['repossession']],
];

require SITE_ROOT . '/includes/service-page.php';
