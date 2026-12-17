/*
 * FINWELL MORTGAGES – CALCULATORS
 * Affordability, repayment and stamp duty. Everything runs in the browser:
 * nothing is sent anywhere or stored. Rates and settings: js/calculator-settings.js
 */
(function () {
  'use strict';

  var S = window.FINWELL_CALCULATOR_SETTINGS;
  if (!S) return;

  var gbp = new Intl.NumberFormat('en-GB', { style: 'currency', currency: 'GBP', minimumFractionDigits: 0, maximumFractionDigits: 0 });
  var gbp2 = new Intl.NumberFormat('en-GB', { style: 'currency', currency: 'GBP', minimumFractionDigits: 2, maximumFractionDigits: 2 });
  var plain = new Intl.NumberFormat('en-GB', { maximumFractionDigits: 2 });

  /* ---------- Helpers ---------- */
  function num(input) {
    if (!input) return 0;
    var n = parseFloat(String(input.value).replace(/[^0-9.]/g, ''));
    return isFinite(n) && n > 0 ? n : 0;
  }
  function radio(form, name) {
    var checked = form.querySelector('input[name="' + name + '"]:checked');
    return checked ? checked.value : '';
  }
  function out(form, name) { return form.querySelector('[data-out="' + name + '"]'); }
  function setText(form, name, text) { var el = out(form, name); if (el) el.textContent = text; }
  function announce(form, text) {
    // Screen readers hear the result once the visitor pauses typing, not on every keystroke.
    clearTimeout(form._announceTimer);
    form._announceTimer = setTimeout(function () {
      var live = form.querySelector('[data-live]');
      if (live) live.textContent = text;
    }, 900);
  }
  function cell(tag, text, attrs) {
    var el = document.createElement(tag);
    el.textContent = text;
    if (attrs) Object.keys(attrs).forEach(function (k) { el.setAttribute(k, attrs[k]); });
    return el;
  }
  function pct(rate) { return plain.format(rate) + '%'; }

  // Format £ inputs with thousands separators when the visitor leaves the field.
  document.addEventListener('focusout', function (event) {
    var input = event.target;
    if (!input.matches || !input.matches('input[data-money]')) return;
    var n = num(input);
    input.value = n ? Math.round(n).toLocaleString('en-GB') : '';
  });

  /* ---------- Banded tax (SDLT, LBTT, LTT) ---------- */
  function bandedTax(price, bands) {
    var rows = [];
    var lower = 0;
    var total = 0;
    for (var i = 0; i < bands.length && price > lower; i++) {
      var band = bands[i];
      var upper = band.upTo === null ? price : Math.min(price, band.upTo);
      var amount = upper - lower;
      var tax = amount * band.rate / 100;
      rows.push({ from: lower, to: band.upTo, rate: band.rate, amount: amount, tax: tax });
      total += tax;
      if (band.upTo === null) break;
      lower = band.upTo;
    }
    return { rows: rows, total: total };
  }

  function stampDuty(countryKey, buyer, price) {
    var c = S.stampDuty[countryKey];
    var bands = c.standard;
    var notes = [];
    var supplement = null;

    if (buyer === 'first-time') {
      if (!c.firstTimeBuyer) {
        notes.push('Wales has no separate first-time buyer relief, so the main rates apply.');
      } else if (c.firstTimeBuyer.maxPrice && price > c.firstTimeBuyer.maxPrice) {
        notes.push('First-time buyer relief isn’t available on homes costing more than ' + gbp.format(c.firstTimeBuyer.maxPrice) + ', so the standard rates apply.');
      } else {
        bands = c.firstTimeBuyer.bands;
        notes.push('Includes first-time buyer relief. You usually qualify only if everyone buying has never owned a home, in the UK or abroad, and will live in this one as their main home.');
      }
    }

    if (buyer === 'additional') {
      var extra = c.additional;
      if (price < extra.minPrice) {
        notes.push('The higher rates for additional properties don’t apply to properties under ' + gbp.format(extra.minPrice) + '.');
      } else if (extra.type === 'bands') {
        bands = extra.bands;
        notes.push('Includes the higher rates for additional properties.');
      } else if (extra.type === 'supplement') {
        supplement = { name: extra.name, rate: extra.rate, amount: price, tax: price * extra.rate / 100 };
        notes.push('Includes the ' + extra.name + ' of ' + pct(extra.rate) + ' of the whole price, on top of ' + c.shortName + '.');
      }
      notes.push('If you’re replacing your main home, different rules may apply. We can talk this through with you.');
    }

    if (countryKey === 'england') {
      notes.push('Buyers who aren’t UK residents usually pay a 2% surcharge, which isn’t included here.');
    }

    var result = bandedTax(price, bands);
    var exact = result.total + (supplement ? supplement.tax : 0);
    return {
      country: c,
      rows: result.rows,
      supplement: supplement,
      total: Math.floor(exact + 1e-9), // tax is rounded down to the nearest pound
      notes: notes
    };
  }
  // Exposed so the results can be tested against the official worked examples.
  window.FinwellStampDuty = stampDuty;

  function bandLabel(row) {
    if (row.to === null) return 'Over ' + gbp.format(row.from);
    return (row.from === 0 ? 'Up to ' : gbp.format(row.from + 1) + ' to ') + gbp.format(row.to);
  }

  function renderStampDuty(form) {
    var countryKey = radio(form, 'country') || 'england';
    var buyer = radio(form, 'buyer') || 'mover';
    var price = Math.round(num(form.elements.price));
    var c = S.stampDuty[countryKey];
    var breakdown = form.querySelector('[data-breakdown]');

    setText(form, 'checked', S.RATES_LAST_CHECKED);
    setText(form, 'source-name', c.sourceName);
    out(form, 'source').href = c.sourceUrl;

    var titleText = c.shortName + (buyer === 'additional' && c.additional.type === 'supplement' ? ' and ADS' : '') + ' to pay';
    setText(form, 'title', titleText);

    if (!price) {
      setText(form, 'tax', gbp.format(0));
      setText(form, 'explain', 'Enter the property price to see the ' + c.taxName + ' due.');
      breakdown.hidden = true;
      return;
    }

    var r = stampDuty(countryKey, buyer, price);
    setText(form, 'tax', gbp.format(r.total));
    var effective = price ? (r.total / price * 100) : 0;
    setText(form, 'explain', r.total === 0
      ? 'There’s no ' + c.shortName + ' to pay on a price of ' + gbp.format(price) + '.'
      : 'That’s ' + plain.format(Math.round(effective * 100) / 100) + '% of the ' + gbp.format(price) + ' price, based on the ' + c.taxName + ' rates for ' + c.label + '.');

    var body = out(form, 'bands');
    body.innerHTML = '';
    r.rows.forEach(function (row) {
      var tr = document.createElement('tr');
      tr.appendChild(cell('th', bandLabel(row), { scope: 'row' }));
      tr.appendChild(cell('td', pct(row.rate)));
      tr.appendChild(cell('td', gbp.format(row.amount)));
      tr.appendChild(cell('td', gbp2.format(row.tax)));
      body.appendChild(tr);
    });
    if (r.supplement) {
      var tr = document.createElement('tr');
      tr.appendChild(cell('th', r.supplement.name, { scope: 'row' }));
      tr.appendChild(cell('td', pct(r.supplement.rate)));
      tr.appendChild(cell('td', gbp.format(r.supplement.amount)));
      tr.appendChild(cell('td', gbp2.format(r.supplement.tax)));
      body.appendChild(tr);
    }
    setText(form, 'total', gbp.format(r.total));

    var notes = out(form, 'notes');
    notes.innerHTML = '';
    r.notes.forEach(function (note) { notes.appendChild(cell('li', note)); });
    breakdown.hidden = false;

    announce(form, titleText + ': ' + gbp.format(r.total) + '.');
  }

  /* ---------- Affordability ---------- */
  function renderAffordability(form) {
    var A = S.affordability;
    var joint = radio(form, 'applicants') === '2';
    form.querySelector('[data-joint-only]').hidden = !joint;

    var income = num(form.elements.income1) + (joint ? num(form.elements.income2) : 0);
    var other = num(form.elements.other) * A.otherIncomeShare;
    var commitments = num(form.elements.commitments) * 12;
    var basis = income + other - commitments;

    if (!income) {
      setText(form, 'range', gbp.format(0));
      setText(form, 'explain', 'Enter ' + (joint ? 'both incomes' : 'your income') + ' to see an estimate.');
      return;
    }
    if (basis <= 0) {
      setText(form, 'range', gbp.format(0));
      setText(form, 'explain', 'Your yearly commitments are higher than your income, so we can’t give an estimate. Lenders look at each situation differently – it’s worth talking it through with us.');
      announce(form, 'No estimate: commitments are higher than income.');
      return;
    }

    var low = Math.floor(basis * A.multipleLow / 1000) * 1000;
    var high = Math.floor(basis * A.multipleHigh / 1000) * 1000;
    var range = gbp.format(low) + ' to ' + gbp.format(high);
    setText(form, 'range', range);
    setText(form, 'explain',
      'Based on ' + plain.format(A.multipleLow) + ' to ' + plain.format(A.multipleHigh) + ' times a total income of ' + gbp.format(income + other) + ' a year' +
      (commitments ? ', less ' + gbp.format(commitments) + ' a year of commitments' : '') +
      '. Lenders work this out in different ways, so the amount you could actually borrow may be higher or lower.');
    announce(form, 'You might be able to borrow ' + range + '.');
  }

  /* ---------- Repayment ---------- */
  function balances(principal, monthlyRate, years, payment, interestOnly) {
    var points = [{ year: 0, balance: principal }];
    for (var y = 1; y <= years; y++) {
      var m = y * 12;
      var b;
      if (interestOnly) b = principal;
      else if (monthlyRate === 0) b = principal - payment * m;
      else {
        var g = Math.pow(1 + monthlyRate, m);
        b = principal * g - payment * (g - 1) / monthlyRate;
      }
      points.push({ year: y, balance: Math.max(0, y === years && !interestOnly ? 0 : b) });
    }
    return points;
  }

  function renderRepayment(form) {
    var R = S.repayment;
    var principal = num(form.elements.loan);
    var ratePct = num(form.elements.rate);
    var years = Math.round(num(form.elements.term));
    var interestOnly = radio(form, 'type') === 'interest-only';
    var chart = form.querySelector('[data-chart]');
    var reset = function (message) {
      setText(form, 'monthly', gbp.format(0));
      setText(form, 'interest', '–');
      setText(form, 'total', '–');
      setText(form, 'explain', message);
      chart.hidden = true;
    };

    if (!principal || !years || form.elements.rate.value.trim() === '') return reset('Enter a loan amount, interest rate and term.');
    if (years > R.maxTermYears) return reset('Enter a term of up to ' + R.maxTermYears + ' years.');
    if (ratePct > R.maxRatePercent) return reset('Enter an interest rate of up to ' + R.maxRatePercent + '%.');

    var r = ratePct / 100 / 12;
    var n = years * 12;
    var payment, totalInterest, totalRepayable;
    if (interestOnly) {
      payment = principal * r;
      totalInterest = payment * n;
      totalRepayable = totalInterest + principal;
    } else {
      payment = r === 0 ? principal / n : principal * r / (1 - Math.pow(1 + r, -n));
      totalRepayable = payment * n;
      totalInterest = totalRepayable - principal;
    }

    setText(form, 'monthly', gbp2.format(payment));
    setText(form, 'interest', gbp.format(totalInterest));
    setText(form, 'total', gbp.format(totalRepayable));
    setText(form, 'explain', interestOnly
      ? 'This covers the interest only. At the end of the ' + years + '-year term you’d still owe the full ' + gbp.format(principal) + ', so you’d need a plan to repay it. Assumes the rate stays at ' + pct(ratePct) + ' for the whole term.'
      : 'Assumes the rate stays at ' + pct(ratePct) + ' for the whole ' + years + '-year term. In practice, rates usually change when a deal ends.');

    var points = balances(principal, r, years, payment, interestOnly);
    chart.hidden = false; // visible first, so the chart can measure its width
    drawChart(form, points, years, interestOnly);
    var body = out(form, 'table');
    body.innerHTML = '';
    points.slice(1).forEach(function (p) {
      var tr = document.createElement('tr');
      tr.appendChild(cell('th', 'Year ' + p.year, { scope: 'row' }));
      tr.appendChild(cell('td', gbp.format(p.balance)));
      body.appendChild(tr);
    });
    chart.hidden = false;
    announce(form, 'Monthly payment ' + gbp2.format(payment) + '. Total repayable ' + gbp.format(totalRepayable) + '.');
  }

  /* ---------- Balance chart (SVG, single series) ---------- */
  var SVG_NS = 'http://www.w3.org/2000/svg';
  function svgEl(tag, attrs) {
    var el = document.createElementNS(SVG_NS, tag);
    Object.keys(attrs || {}).forEach(function (k) { el.setAttribute(k, attrs[k]); });
    return el;
  }
  // Round gridline steps (e.g. £50k, £100k) so the axis reads cleanly.
  function niceStep(v) {
    if (v <= 0) return 1;
    var pow = Math.pow(10, Math.floor(Math.log10(v)));
    var steps = [1, 2, 2.5, 5, 10];
    for (var i = 0; i < steps.length; i++) if (steps[i] * pow >= v) return steps[i] * pow;
    return 10 * pow;
  }
  function compact(v) {
    if (v >= 1e6) return '£' + plain.format(Math.round(v / 1e5) / 10) + 'm';
    if (v >= 1e3) return '£' + plain.format(Math.round(v / 1e3)) + 'k';
    return gbp.format(v);
  }

  function drawChart(form, points, years, interestOnly) {
    var wrap = form.querySelector('[data-chart-area]');
    // Drawn at the box's real width so text stays a readable 12px on phones.
    var W = Math.max(300, Math.round(wrap.clientWidth || 640));
    var H = W < 500 ? 220 : 260, L = 54, Rm = 22, T = 14, B = 34;
    var plotW = W - L - Rm, plotH = H - T - B;
    var stepY = niceStep(points[0].balance / 4);
    var ticksY = Math.max(1, Math.ceil(points[0].balance / stepY));
    var maxY = stepY * ticksY;
    var x = function (year) { return L + (year / years) * plotW; };
    var y = function (v) { return T + (1 - v / maxY) * plotH; };

    wrap.innerHTML = '';
    var first = points[0].balance, last = points[points.length - 1].balance;
    var svg = svgEl('svg', {
      viewBox: '0 0 ' + W + ' ' + H, class: 'balance-chart', role: 'img',
      'aria-label': interestOnly
        ? 'Chart: the balance stays at ' + gbp.format(first) + ' for the whole ' + years + '-year term.'
        : 'Chart: the balance falls from ' + gbp.format(first) + ' to ' + gbp.format(last) + ' over ' + years + ' years.'
    });

    // Recessive grid and y-axis labels
    for (var i = 0; i <= ticksY; i++) {
      var v = stepY * i;
      svg.appendChild(svgEl('line', { x1: L, x2: W - Rm, y1: y(v), y2: y(v), class: i === 0 ? 'chart-axis' : 'chart-grid' }));
      var label = svgEl('text', { x: L - 8, y: y(v) + 4, 'text-anchor': 'end', class: 'chart-label' });
      label.textContent = compact(v);
      svg.appendChild(label);
    }
    // x-axis labels
    var step = years <= 10 ? 2 : (years <= 25 ? 5 : 10);
    if (W < 500 && years > 10) step = 10;
    for (var yr = 0; yr <= years; yr += step) {
      var anchor = yr === 0 ? 'start' : (x(yr) > W - Rm - 20 ? 'end' : 'middle');
      var xl = svgEl('text', { x: yr === 0 ? x(0) : x(yr), y: H - 12, 'text-anchor': anchor, class: 'chart-label' });
      xl.textContent = yr === 0 ? 'Now' : yr + ' yrs';
      svg.appendChild(xl);
    }

    // Area + line
    var line = points.map(function (p, idx) { return (idx ? 'L' : 'M') + x(p.year).toFixed(1) + ' ' + y(p.balance).toFixed(1); }).join(' ');
    svg.appendChild(svgEl('path', { d: line + ' L' + x(years) + ' ' + y(0) + ' L' + x(0) + ' ' + y(0) + ' Z', class: 'chart-area' }));
    svg.appendChild(svgEl('path', { d: line, class: 'chart-line' }));

    // Hover layer: crosshair, dot and tooltip
    var cross = svgEl('line', { y1: T, y2: T + plotH, class: 'chart-cross', visibility: 'hidden' });
    var dot = svgEl('circle', { r: 5, class: 'chart-dot', visibility: 'hidden' });
    svg.appendChild(cross);
    svg.appendChild(dot);
    var hit = svgEl('rect', { x: L, y: T, width: plotW, height: plotH, fill: 'transparent' });
    svg.appendChild(hit);
    wrap.appendChild(svg);

    var tip = document.createElement('div');
    tip.className = 'chart-tip';
    tip.hidden = true;
    tip.setAttribute('aria-hidden', 'true');
    wrap.appendChild(tip);

    function show(evt) {
      var box = svg.getBoundingClientRect();
      var px = (evt.clientX - box.left) * (W / box.width);
      var year = Math.max(0, Math.min(years, Math.round((px - L) / plotW * years)));
      var p = points[year];
      cross.setAttribute('x1', x(year)); cross.setAttribute('x2', x(year));
      dot.setAttribute('cx', x(year)); dot.setAttribute('cy', y(p.balance));
      cross.setAttribute('visibility', 'visible'); dot.setAttribute('visibility', 'visible');
      tip.textContent = '';
      tip.appendChild(cell('strong', year === 0 ? 'Start' : 'After ' + year + (year === 1 ? ' year' : ' years')));
      tip.appendChild(cell('span', gbp.format(p.balance) + ' owed'));
      tip.hidden = false;
      var left = x(year) / W * box.width;
      tip.style.left = Math.min(Math.max(left, 70), box.width - 70) + 'px';
      tip.style.top = (y(p.balance) / H * box.height) + 'px';
    }
    function hide() {
      cross.setAttribute('visibility', 'hidden'); dot.setAttribute('visibility', 'hidden'); tip.hidden = true;
    }
    hit.addEventListener('pointermove', show);
    hit.addEventListener('pointerdown', show);
    hit.addEventListener('pointerleave', hide);
  }

  /* ---------- Wire up ---------- */
  var renderers = { 'affordability': renderAffordability, 'repayment': renderRepayment, 'stamp-duty': renderStampDuty };
  Array.prototype.forEach.call(document.querySelectorAll('form.calc'), function (form) {
    var render = renderers[form.getAttribute('data-calc')];
    if (!render) return;
    var run = function () { render(form); };
    form.addEventListener('input', run);
    form.addEventListener('change', run);
    run();
  });

  // Redraw charts at the new size when the window is resized.
  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      Array.prototype.forEach.call(document.querySelectorAll('form.calc[data-calc="repayment"]'), renderRepayment);
    }, 200);
  });

  /* ---------- Tabs (WAI-ARIA tabs pattern) ---------- */
  Array.prototype.forEach.call(document.querySelectorAll('[data-tabs]'), function (container) {
    var tabs = Array.prototype.slice.call(container.querySelectorAll('[role="tab"]'));
    var panels = tabs.map(function (tab) { return document.getElementById(tab.getAttribute('aria-controls')); });

    function select(index, focus) {
      tabs.forEach(function (tab, i) {
        var on = i === index;
        tab.setAttribute('aria-selected', String(on));
        tab.tabIndex = on ? 0 : -1;
        panels[i].hidden = !on;
        panels[i].removeAttribute('data-hidden-until-js');
      });
      if (focus) tabs[index].focus();
      // A chart drawn while its tab was hidden needs redrawing at its real size.
      Array.prototype.forEach.call(panels[index].querySelectorAll('form.calc[data-calc="repayment"]'), renderRepayment);
    }

    tabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () { select(i, false); });
      tab.addEventListener('keydown', function (event) {
        var next = null;
        if (event.key === 'ArrowRight') next = (i + 1) % tabs.length;
        else if (event.key === 'ArrowLeft') next = (i - 1 + tabs.length) % tabs.length;
        else if (event.key === 'Home') next = 0;
        else if (event.key === 'End') next = tabs.length - 1;
        if (next !== null) { event.preventDefault(); select(next, true); }
      });
    });

    var initial = Math.max(0, tabs.findIndex(function (t) { return t.getAttribute('aria-selected') === 'true'; }));
    select(initial, false);
  });
})();
