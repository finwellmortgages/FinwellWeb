<?php
/*
 * CALCULATORS – markup for the affordability, repayment and stamp duty calculators.
 * The calculations run in the browser (js/calculators.js); nothing is sent or stored.
 * Rates and settings live in js/calculator-settings.js.
 *
 * Usage:
 *   calculator_tabs('home')               – all three as tabs
 *   calculator_panel('stamp-duty', 'sd')  – one calculator on its own
 */

$calculator_disclaimer = 'These calculators are for illustration only and are not a mortgage offer or advice. Results depend on your circumstances and lender criteria.';

function money_input($id, $name, $label, $hint = '', $optional = false)
{
    $described = $hint !== '' ? ' aria-describedby="' . e($id) . '-hint"' : '';
    $html  = '<div class="field">';
    $html .= '<label for="' . e($id) . '">' . e($label) . ($optional ? ' <span class="field-note">(optional)</span>' : '') . '</label>';
    if ($hint !== '') {
        $html .= '<p class="field-hint field-hint-above" id="' . e($id) . '-hint">' . e($hint) . '</p>';
    }
    $html .= '<div class="input-affix"><span class="affix" aria-hidden="true">£</span>';
    $html .= '<input id="' . e($id) . '" name="' . e($name) . '" type="text" inputmode="numeric" autocomplete="off" data-money' . $described . '></div>';
    $html .= '</div>';
    return $html;
}

function calculator_panel($type, $prefix, $heading_level = 3)
{
    global $calculator_disclaimer;
    $p = $prefix . '-' . $type;
    ob_start();

    if ($type === 'affordability'): ?>
      <form class="calc" data-calc="affordability" id="<?= e($p) ?>" novalidate onsubmit="return false">
        <div class="calc-grid">
          <div class="calc-inputs">
            <fieldset class="field">
              <legend>Is this a single or joint application?</legend>
              <div class="segmented">
                <label><input type="radio" name="applicants" value="1" checked> Just me</label>
                <label><input type="radio" name="applicants" value="2"> Joint</label>
              </div>
            </fieldset>
            <?= money_input($p . '-income1', 'income1', 'Your annual income before tax') ?>
            <div data-joint-only hidden>
              <?= money_input($p . '-income2', 'income2', 'Second applicant’s annual income before tax') ?>
            </div>
            <?= money_input($p . '-other', 'other', 'Other annual income', 'For example regular overtime, bonus or rental income.', true) ?>
            <?= money_input($p . '-commitments', 'commitments', 'Monthly commitments', 'Loan and credit card payments, childcare and other regular commitments.', true) ?>
          </div>
          <div class="calc-result" aria-labelledby="<?= e($p) ?>-result-title">
            <h3 class="calc-result-title" id="<?= e($p) ?>-result-title">You might be able to borrow</h3>
            <p class="calc-figure" data-out="range">£0</p>
            <p class="calc-explain" data-out="explain">Enter your income to see an estimate.</p>
            <a class="btn btn-teal" href="/contact/?service=not-sure#appointment">Speak to an adviser</a>
          </div>
        </div>
        <p class="visually-hidden" role="status" aria-live="polite" data-live></p>
        <p class="disclaimer"><?= e($calculator_disclaimer) ?></p>
      </form>

    <?php elseif ($type === 'repayment'): ?>
      <form class="calc" data-calc="repayment" id="<?= e($p) ?>" novalidate onsubmit="return false">
        <div class="calc-grid">
          <div class="calc-inputs">
            <?= money_input($p . '-loan', 'loan', 'Loan amount') ?>
            <div class="field-row">
              <div class="field">
                <label for="<?= e($p) ?>-rate">Interest rate</label>
                <div class="input-affix input-affix-end"><input id="<?= e($p) ?>-rate" name="rate" type="text" inputmode="decimal" autocomplete="off"><span class="affix" aria-hidden="true">%</span></div>
              </div>
              <div class="field">
                <label for="<?= e($p) ?>-term">Term</label>
                <div class="input-affix input-affix-end"><input id="<?= e($p) ?>-term" name="term" type="text" inputmode="numeric" autocomplete="off" aria-describedby="<?= e($p) ?>-term-unit"><span class="affix" id="<?= e($p) ?>-term-unit">years</span></div>
              </div>
            </div>
            <fieldset class="field">
              <legend>Repayment type</legend>
              <div class="segmented">
                <label><input type="radio" name="type" value="repayment" checked> Repayment</label>
                <label><input type="radio" name="type" value="interest-only"> Interest-only</label>
              </div>
            </fieldset>
          </div>
          <div class="calc-result" aria-labelledby="<?= e($p) ?>-result-title">
            <h3 class="calc-result-title" id="<?= e($p) ?>-result-title">Your monthly payment</h3>
            <p class="calc-figure" data-out="monthly">£0</p>
            <dl class="calc-stats">
              <div><dt>Total interest</dt><dd data-out="interest">–</dd></div>
              <div><dt>Total amount repayable</dt><dd data-out="total">–</dd></div>
            </dl>
            <p class="calc-explain" data-out="explain">Enter a loan amount, interest rate and term.</p>
            <a class="btn btn-teal" href="/contact/?service=not-sure#appointment">Speak to an adviser</a>
          </div>
        </div>
        <div class="calc-chart" data-chart hidden>
          <h3 class="calc-chart-title" id="<?= e($p) ?>-chart-title">Balance owed over time</h3>
          <div class="chart-wrap" data-chart-area></div>
          <details class="chart-table">
            <summary>Show the yearly figures</summary>
            <div class="table-scroll" tabindex="0" role="region" aria-labelledby="<?= e($p) ?>-chart-title">
              <table>
                <caption class="visually-hidden">Balance owed at the end of each year</caption>
                <thead><tr><th scope="col">Year</th><th scope="col">Balance owed</th></tr></thead>
                <tbody data-out="table"></tbody>
              </table>
            </div>
          </details>
        </div>
        <p class="visually-hidden" role="status" aria-live="polite" data-live></p>
        <p class="disclaimer"><?= e($calculator_disclaimer) ?></p>
      </form>

    <?php elseif ($type === 'stamp-duty'): ?>
      <form class="calc" data-calc="stamp-duty" id="<?= e($p) ?>" novalidate onsubmit="return false">
        <div class="calc-grid">
          <div class="calc-inputs">
            <fieldset class="field">
              <legend>Where is the property?</legend>
              <div class="segmented segmented-3">
                <label><input type="radio" name="country" value="england" checked> England &amp; NI</label>
                <label><input type="radio" name="country" value="scotland"> Scotland</label>
                <label><input type="radio" name="country" value="wales"> Wales</label>
              </div>
            </fieldset>
            <fieldset class="field">
              <legend>Which describes you?</legend>
              <div class="stack-choices">
                <label class="choice"><input type="radio" name="buyer" value="first-time"> First-time buyer</label>
                <label class="choice"><input type="radio" name="buyer" value="mover" checked> Moving home (replacing your main home)</label>
                <label class="choice"><input type="radio" name="buyer" value="additional"> Additional property or buy-to-let</label>
              </div>
            </fieldset>
            <?= money_input($p . '-price', 'price', 'Property price') ?>
          </div>
          <div class="calc-result" aria-labelledby="<?= e($p) ?>-result-title">
            <h3 class="calc-result-title" id="<?= e($p) ?>-result-title" data-out="title">Stamp Duty Land Tax to pay</h3>
            <p class="calc-figure" data-out="tax">£0</p>
            <p class="calc-explain" data-out="explain">Enter the property price to see the tax due.</p>
            <a class="btn btn-teal" href="/contact/?service=not-sure#appointment">Speak to an adviser</a>
          </div>
        </div>
        <div class="calc-breakdown" data-breakdown hidden>
          <h3 class="calc-chart-title" id="<?= e($p) ?>-breakdown-title">How it’s worked out</h3>
          <div class="table-scroll" tabindex="0" role="region" aria-labelledby="<?= e($p) ?>-breakdown-title">
            <table>
              <caption class="visually-hidden">Tax due on each band of the price</caption>
              <thead><tr><th scope="col">Band</th><th scope="col">Rate</th><th scope="col">Taxable amount</th><th scope="col">Tax</th></tr></thead>
              <tbody data-out="bands"></tbody>
              <tfoot><tr><th scope="row" colspan="3">Total</th><td data-out="total"></td></tr></tfoot>
            </table>
          </div>
          <ul class="calc-notes" data-out="notes"></ul>
        </div>
        <p class="visually-hidden" role="status" aria-live="polite" data-live></p>
        <p class="disclaimer"><?= e($calculator_disclaimer) ?> Stamp duty estimates are for residential property bought by UK residents and don’t include every relief or surcharge.</p>
        <p class="rates-checked">Rates last checked: <span data-out="checked"></span> · Source: <a data-out="source" href="#" target="_blank" rel="noopener"><span data-out="source-name"></span><span class="visually-hidden"> (opens in a new tab)</span></a></p>
      </form>
    <?php endif;

    $html = ob_get_clean();
    if ($heading_level !== 3) {
        // Inside tabs the panel has its own heading, so result headings move down a level.
        $html = str_replace(['<h3 ', '</h3>'], ['<h' . $heading_level . ' ', '</h' . $heading_level . '>'], $html);
    }
    return $html;
}

function calculator_tabs($prefix)
{
    $tabs = [
        'affordability' => 'Affordability',
        'repayment'     => 'Repayment',
        'stamp-duty'    => 'Stamp duty',
    ];
    ob_start(); ?>
    <div class="calc-tabs" data-tabs>
      <div class="tab-list" role="tablist" aria-label="Mortgage calculators">
        <?php $first = true; foreach ($tabs as $key => $label): ?>
          <button class="tab" type="button" role="tab" id="<?= e($prefix) ?>-tab-<?= e($key) ?>"
                  aria-controls="<?= e($prefix) ?>-panel-<?= e($key) ?>" aria-selected="<?= $first ? 'true' : 'false' ?>"<?= $first ? '' : ' tabindex="-1"' ?>><?= e($label) ?></button>
        <?php $first = false; endforeach; ?>
      </div>
      <?php $first = true; foreach ($tabs as $key => $label): ?>
        <div class="tab-panel" role="tabpanel" id="<?= e($prefix) ?>-panel-<?= e($key) ?>" aria-labelledby="<?= e($prefix) ?>-tab-<?= e($key) ?>" tabindex="0"<?= $first ? '' : ' data-hidden-until-js'; ?>>
          <h3 class="tab-panel-title"><?= e($label) ?> calculator</h3>
          <?= calculator_panel($key, $prefix, 4) ?>
        </div>
      <?php $first = false; endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}

/** Script tags for pages that show calculators. */
function calculator_scripts()
{
    return '<script src="' . e(asset('js/calculator-settings.js')) . '" defer></script>'
         . '<script src="' . e(asset('js/calculators.js')) . '" defer></script>';
}
