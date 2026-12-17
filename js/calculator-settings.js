/*
 * FINWELL MORTGAGES – CALCULATOR SETTINGS
 * ---------------------------------------
 * Everything the calculators rely on that might change lives here.
 * Update this file when rates change, then update RATES_LAST_CHECKED.
 *
 * COMPLIANCE: The calculators and their wording must be approved by Winstree
 * Financial Services' compliance team before going live.
 */
window.FINWELL_CALCULATOR_SETTINGS = {

  /* Shown under the stamp duty calculator. Change this whenever you re-check the rates. */
  RATES_LAST_CHECKED: '17 December 2026',

  /* ---------------------------------------------------------------------------
   * AFFORDABILITY
   * Estimated borrowing = (annual income + other income × otherIncomeShare
   *                        − monthly commitments × 12) × income multiple.
   * The low and high ends of the range use multipleLow and multipleHigh.
   * ------------------------------------------------------------------------- */
  affordability: {
    multipleLow: 4,          // lower end of the range (4 × income)
    multipleHigh: 4.5,       // upper end of the range (4.5 × income)
    otherIncomeShare: 1      // share of "other income" counted (1 = 100%, 0.5 = 50%)
  },

  /* ---------------------------------------------------------------------------
   * REPAYMENT
   * ------------------------------------------------------------------------- */
  repayment: {
    maxTermYears: 40,
    maxRatePercent: 20
  },

  /* ---------------------------------------------------------------------------
   * STAMP DUTY – residential property only.
   *
   * Bands: each { upTo: <upper limit in £, or null for "and above">, rate: <% on the
   * portion of the price in that band> }. Bands must be in order, lowest first.
   *
   * Sources (checked on RATES_LAST_CHECKED):
   *  England & NI (SDLT): https://www.gov.uk/stamp-duty-land-tax/residential-property-rates
   *    Higher rates:      https://www.gov.uk/guidance/stamp-duty-land-tax-buying-an-additional-residential-property
   *    (Standard and first-time buyer rates from 1 April 2025; higher rates from 1 April 2025.
   *     The Budget of 28 October 2026 made no change to these rates.)
   *  Scotland (LBTT):   https://revenue.scot/taxes/land-buildings-transaction-tax/residential-property
   *    ADS:             https://revenue.scot/taxes/land-buildings-transaction-tax/additional-dwelling-supplement-ads
   *    (Rates as of 1 April 2021; ADS 8% from 5 December 2024. No change in the 2026-27 Scottish Budget.)
   *  Wales (LTT):       https://www.gov.wales/land-transaction-tax-rates-and-bands
   *    (Main rates from 10 October 2022; higher rates from 11 December 2024.)
   *
   * Not included: the 2% SDLT surcharge for non-UK residents, non-residential and
   * mixed-use property, multiple dwellings, leases and other reliefs.
   * ------------------------------------------------------------------------- */
  stampDuty: {
    england: {
      label: 'England & Northern Ireland',
      taxName: 'Stamp Duty Land Tax (SDLT)',
      shortName: 'SDLT',
      sourceName: 'GOV.UK',
      sourceUrl: 'https://www.gov.uk/stamp-duty-land-tax/residential-property-rates',
      standard: [
        { upTo: 125000,  rate: 0 },
        { upTo: 250000,  rate: 2 },
        { upTo: 925000,  rate: 5 },
        { upTo: 1500000, rate: 10 },
        { upTo: null,    rate: 12 }
      ],
      firstTimeBuyer: {
        maxPrice: 500000,      // above this, relief isn't available and standard rates apply
        bands: [
          { upTo: 300000, rate: 0 },
          { upTo: 500000, rate: 5 }
        ]
      },
      additional: {
        type: 'bands',         // higher rates replace the standard bands
        minPrice: 40000,       // below this, the higher rates don't apply
        bands: [
          { upTo: 125000,  rate: 5 },
          { upTo: 250000,  rate: 7 },
          { upTo: 925000,  rate: 10 },
          { upTo: 1500000, rate: 15 },
          { upTo: null,    rate: 17 }
        ]
      }
    },

    scotland: {
      label: 'Scotland',
      taxName: 'Land and Buildings Transaction Tax (LBTT)',
      shortName: 'LBTT',
      sourceName: 'Revenue Scotland',
      sourceUrl: 'https://revenue.scot/taxes/land-buildings-transaction-tax/residential-property',
      standard: [
        { upTo: 145000, rate: 0 },
        { upTo: 250000, rate: 2 },
        { upTo: 325000, rate: 5 },
        { upTo: 750000, rate: 10 },
        { upTo: null,   rate: 12 }
      ],
      firstTimeBuyer: {
        maxPrice: null,        // no maximum price; relief raises the nil-rate band to £175,000 (saving up to £600)
        bands: [
          { upTo: 175000, rate: 0 },
          { upTo: 250000, rate: 2 },
          { upTo: 325000, rate: 5 },
          { upTo: 750000, rate: 10 },
          { upTo: null,   rate: 12 }
        ]
      },
      additional: {
        type: 'supplement',    // Additional Dwelling Supplement: a % of the whole price, on top of LBTT
        name: 'Additional Dwelling Supplement (ADS)',
        minPrice: 40000,       // ADS doesn't apply below this price
        rate: 8
      }
    },

    wales: {
      label: 'Wales',
      taxName: 'Land Transaction Tax (LTT)',
      shortName: 'LTT',
      sourceName: 'Welsh Revenue Authority',
      sourceUrl: 'https://www.gov.wales/land-transaction-tax-rates-and-bands',
      standard: [
        { upTo: 225000,  rate: 0 },
        { upTo: 400000,  rate: 6 },
        { upTo: 750000,  rate: 7.5 },
        { upTo: 1500000, rate: 10 },
        { upTo: null,    rate: 12 }
      ],
      firstTimeBuyer: null,    // Wales has no separate first-time buyer relief; main rates apply
      additional: {
        type: 'bands',
        minPrice: 40000,
        bands: [
          { upTo: 180000,  rate: 5 },
          { upTo: 250000,  rate: 8.5 },
          { upTo: 400000,  rate: 10 },
          { upTo: 750000,  rate: 12.5 },
          { upTo: 1500000, rate: 15 },
          { upTo: null,    rate: 17 }
        ]
      }
    }
  }
};
