<?php
// Finwell Mortgages — Coming Soon page
// Update these details before publishing.
$brandName = 'Finwell';
$contactEmail = 'YOUR-EMAIL@example.com';
$contactPhone = 'YOUR-PHONE-NUMBER';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#092b55">
  <meta name="description" content="Finwell Mortgages — straightforward mortgage guidance. Our new website is coming soon.">
  <title>Coming Soon | Finwell Mortgages</title>
  <style>
    :root {
      --navy: #092b55;
      --navy-deep: #061d3b;
      --teal: #08a995;
      --ink: #18324f;
      --muted: #66788d;
      --paper: #f5f9fc;
      --white: #ffffff;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      color: var(--ink);
      background:
        radial-gradient(circle at 85% 15%, rgba(8,169,149,.12), transparent 28rem),
        linear-gradient(135deg, #f8fbfd 0%, #edf4f8 100%);
      display: flex;
      flex-direction: column;
    }
    .topbar {
      width: min(1120px, calc(100% - 48px));
      margin: 0 auto;
      padding: 28px 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }
    .brand { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; color: var(--navy); }
    .brand-mark {
      width: 46px; height: 42px; display: block; flex: 0 0 auto;
    }
    .brand-name { font-size: 25px; line-height: 1; font-weight: 800; letter-spacing: -1.1px; }
    .brand-name span { color: var(--teal); }
    .brand-sub { display: block; margin-top: 5px; font-size: 9px; letter-spacing: 3.1px; font-weight: 700; color: #6c7d8f; }
    .top-note { color: var(--muted); font-size: 13px; }
    main {
      width: min(1120px, calc(100% - 48px));
      margin: auto;
      padding: 54px 0 80px;
      display: grid;
      grid-template-columns: 1.05fr .95fr;
      align-items: center;
      gap: 54px;
    }
    .eyebrow {
      display: inline-flex; align-items: center; gap: 9px;
      color: #087f76; background: rgba(8,169,149,.10);
      border: 1px solid rgba(8,169,149,.18);
      border-radius: 999px; padding: 9px 14px;
      font-size: 11px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;
    }
    .pulse { width: 7px; height: 7px; border-radius: 50%; background: var(--teal); box-shadow: 0 0 0 4px rgba(8,169,149,.12); }
    h1 {
      color: var(--navy-deep); font-size: clamp(44px, 6vw, 70px);
      line-height: 1.02; letter-spacing: -3.5px; margin: 25px 0 20px;
      max-width: 650px;
    }
    h1 span { color: var(--teal); }
    .intro { max-width: 550px; color: var(--muted); font-size: 18px; line-height: 1.75; margin: 0 0 30px; }
    .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; }
    .button {
      display: inline-flex; align-items: center; justify-content: center;
      min-height: 49px; padding: 0 21px; border-radius: 9px;
      background: var(--navy); color: white; text-decoration: none;
      font-weight: 700; font-size: 14px; box-shadow: 0 10px 24px rgba(9,43,85,.16);
      transition: transform .18s ease, background .18s ease;
    }
    .button:hover { background: #0d3c70; transform: translateY(-2px); }
    .small-note { color: #8190a0; font-size: 12px; margin-top: 19px; }
    .visual {
      position: relative; min-height: 390px; display: grid; place-items: center;
    }
    .visual-card {
      width: min(100%, 440px); aspect-ratio: 1 / .92; position: relative;
      border-radius: 30px; background: linear-gradient(145deg, #0a3568, #071f42);
      box-shadow: 0 30px 70px rgba(7,31,66,.20); overflow: hidden;
      display: grid; place-items: center;
    }
    .visual-card:before, .visual-card:after {
      content: ""; position: absolute; border: 1px solid rgba(255,255,255,.12); border-radius: 50%;
      width: 370px; height: 370px;
    }
    .visual-card:after { width: 500px; height: 500px; }
    .house { width: 74%; max-width: 310px; position: relative; z-index: 1; }
    .floating {
      position: absolute; z-index: 2; background: white; border-radius: 14px;
      padding: 14px 17px; box-shadow: 0 12px 30px rgba(6,29,59,.14);
      color: var(--navy); font-size: 12px; font-weight: 750;
    }
    .floating.one { left: -12px; top: 52px; }
    .floating.two { right: -12px; bottom: 55px; }
    .floating span { display: block; color: var(--muted); font-weight: 500; margin-top: 4px; font-size: 11px; }
    footer {
      width: min(1120px, calc(100% - 48px)); margin: 0 auto;
      border-top: 1px solid rgba(9,43,85,.10); padding: 19px 0 25px;
      display: flex; justify-content: space-between; gap: 14px; flex-wrap: wrap;
      color: #8794a2; font-size: 11px;
    }
    @media (max-width: 760px) {
      .topbar { width: min(100% - 36px, 560px); padding: 22px 0; }
      .top-note { display: none; }
      main { width: min(100% - 36px, 560px); padding: 40px 0 54px; grid-template-columns: 1fr; gap: 35px; }
      h1 { letter-spacing: -2.5px; }
      .intro { font-size: 16px; }
      .visual { min-height: 300px; }
      .visual-card { width: min(88%, 390px); }
      .floating.one { left: 0; }
      .floating.two { right: 0; }
      footer { width: min(100% - 36px, 560px); }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <a class="brand" href="#" aria-label="Finwell Mortgages home">
      <svg class="brand-mark" viewBox="0 0 64 56" fill="none" aria-hidden="true">
        <path d="M5 29 31.5 7 58 29" stroke="#092b55" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M14 27v22h35V27" stroke="#08a995" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M27 49V34h10v15" stroke="#08a995" stroke-width="4" stroke-linejoin="round"/>
      </svg>
      <span>
        <span class="brand-name">Fin<span>well</span></span>
        <span class="brand-sub">MORTGAGES</span>
      </span>
    </a>
    <div class="top-note">A clearer path to your next home</div>
  </header>

  <main>
    <section>
      <div class="eyebrow"><span class="pulse"></span> Website launching soon today</div>
      <h1>Good things are <span>coming home.</span></h1>
      <p class="intro">
        We’re building a fresh online home for Finwell Mortgages.
        Soon, you’ll be able to find out more about our mortgage services
        and how we can help you take your next step with confidence.
      </p>
      <div class="actions">
        <?php if ($contactEmail !== 'YOUR-EMAIL@example.com'): ?>
          <a class="button" href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>">Email our team</a>
        <?php endif; ?>
        <?php if ($contactPhone !== 'YOUR-PHONE-NUMBER'): ?>
          <a class="button" href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $contactPhone), ENT_QUOTES, 'UTF-8') ?>">Call us</a>
        <?php endif; ?>
      </div>
      <p class="small-note">In the meantime, please check back soon for updates.</p>
    </section>

    <section class="visual" aria-label="Finwell Mortgages illustration">
      <div class="floating one">A home for your plans<span>Mortgage guidance, made clearer</span></div>
      <div class="visual-card">
        <svg class="house" viewBox="0 0 360 300" fill="none" aria-hidden="true">
          <path d="M38 142 180 28l142 114" stroke="#12C6AD" stroke-width="17" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M75 132v132h210V132" stroke="white" stroke-width="13" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M145 264v-91h70v91" stroke="#12C6AD" stroke-width="12" stroke-linejoin="round"/>
          <path d="M102 170h38v38h-38zM220 170h38v38h-38z" fill="white" opacity=".92"/>
          <path d="M102 226h25" stroke="white" stroke-width="8" stroke-linecap="round"/>
          <path d="M235 226h23" stroke="white" stroke-width="8" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="floating two">Your next chapter<span>Starts with a conversation</span></div>
    </section>
  </main>

  <footer>
    <span>© <?= date('Y') ?> <?= htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8') ?> Mortgages. All rights reserved.</span>
    <span>Mortgage website coming soon</span>
  </footer>
</body>
</html>
