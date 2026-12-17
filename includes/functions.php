<?php
/*
 * Shared helpers. You shouldn't need to edit this file to change content —
 * use includes/config.php instead.
 */

/** Escape text for safe output in HTML. */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** True if a setting is empty or still a [PLACEHOLDER]. */
function is_placeholder($value)
{
    $value = trim((string) $value);
    return $value === '' || $value[0] === '[';
}

/** Output a value, highlighting it if it's still a placeholder. */
function text_or_placeholder($value, $fallback = '[TO BE CONFIRMED]')
{
    $value = trim((string) $value);
    if ($value === '') {
        $value = $fallback;
    }
    if ($value[0] === '[') {
        return '<span class="placeholder">' . e($value) . '</span>';
    }
    return e($value);
}

/** Link to a file with a version number based on when it last changed, so browsers pick up edits. */
function asset($path)
{
    $file = SITE_ROOT . '/' . ltrim($path, '/');
    $version = is_file($file) ? filemtime($file) : '1';
    return '/' . ltrim($path, '/') . '?v=' . $version;
}

/** Contact links. Each returns plain placeholder text until the detail is set in config.php. */
function phone_href()
{
    global $site;
    return is_placeholder($site['phone_e164']) ? '' : 'tel:' . preg_replace('/[^0-9+]/', '', $site['phone_e164']);
}

function email_href()
{
    global $site;
    return is_placeholder($site['email']) ? '' : 'mailto:' . $site['email'];
}

function whatsapp_href()
{
    global $site;
    $number = preg_replace('/[^0-9]/', '', (string) $site['whatsapp']);
    return $number === '' ? '' : 'https://wa.me/' . $number;
}

/**
 * Render a contact link with an icon. If the detail isn't set yet, shows a highlighted placeholder instead.
 * $type: phone | email | whatsapp
 */
function contact_link($type, $class = '', $label = null)
{
    global $site;
    $icons = [
        'phone'    => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z" fill="currentColor"/>',
        'email'    => '<path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2zm0 2v.4l8 5 8-5V7H4zm16 2.75-7.47 4.67a1 1 0 0 1-1.06 0L4 9.75V17h16V9.75z" fill="currentColor"/>',
        'whatsapp' => '<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.15l-.3-.18-3 .78.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.25-.12-1.46-.72-1.69-.8-.23-.08-.39-.12-.55.12-.17.25-.64.8-.78.96-.14.17-.29.19-.53.06a6.7 6.7 0 0 1-3.32-2.9c-.25-.43.25-.4.72-1.33.08-.17.04-.31-.02-.43-.06-.12-.55-1.33-.76-1.82-.2-.48-.4-.41-.55-.42h-.47a.9.9 0 0 0-.65.3 2.73 2.73 0 0 0-.85 2.03 4.74 4.74 0 0 0 1 2.52 10.86 10.86 0 0 0 4.16 3.68c1.55.67 2.16.73 2.93.61.47-.07 1.46-.6 1.66-1.17.2-.58.2-1.07.14-1.17-.06-.1-.22-.17-.47-.29z" fill="currentColor"/>',
    ];
    $hrefs  = ['phone' => phone_href(), 'email' => email_href(), 'whatsapp' => whatsapp_href()];
    $texts  = ['phone' => $site['phone_display'], 'email' => $site['email'], 'whatsapp' => 'WhatsApp'];
    $missing = ['phone' => '[PHONE]', 'email' => '[EMAIL]', 'whatsapp' => '[WHATSAPP NUMBER]'];

    $icon = '<svg class="icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">' . $icons[$type] . '</svg>';
    $href = $hrefs[$type];
    $text = $label !== null ? $label : $texts[$type];

    if ($href === '') {
        return '<span class="contact-link ' . e($class) . '">' . $icon . '<span class="placeholder">' . e($missing[$type]) . '</span></span>';
    }
    $extra = $type === 'whatsapp' ? ' target="_blank" rel="noopener"' : '';
    $sr = $type === 'whatsapp' ? '<span class="visually-hidden"> (opens in a new tab)</span>' : '';
    return '<a class="contact-link ' . e($class) . '" href="' . e($href) . '"' . $extra . '>' . $icon . '<span>' . e($text) . '</span>' . $sr . '</a>';
}

/** The house mark on its own (exact paths from the original logo). */
function logo_mark($class = 'brand-mark')
{
    return '<svg class="' . e($class) . '" viewBox="0 0 64 56" fill="none" aria-hidden="true" focusable="false">'
        . '<path d="M5 29 31.5 7 58 29" stroke="#092b55" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>'
        . '<path d="M14 27v22h35V27" stroke="#08a995" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>'
        . '<path d="M27 49V34h10v15" stroke="#08a995" stroke-width="4" stroke-linejoin="round"/>'
        . '</svg>';
}

/** True when the given URL is the current page or a parent section of it. */
function is_current($url, $exact = false)
{
    $current = $GLOBALS['page']['path'] ?? '/';
    if ($exact || $url === '/') {
        return $current === $url;
    }
    return strpos($current, $url) === 0;
}

/** aria-current attribute for menu links. */
function current_attr($url)
{
    return is_current($url, true) ? ' aria-current="page"' : '';
}

/** Absolute URL for canonical and sharing tags. */
function absolute_url($path)
{
    global $site;
    return rtrim($site['url'], '/') . $path;
}

/**
 * The Finwell logo (house mark + wordmark), reused exactly from the original site.
 * Always shown on a light background; on dark sections it sits on a white panel.
 */
function logo()
{
    return logo_mark()
        . '<span class="brand-text"><span class="brand-name">Fin<span>well</span></span><span class="brand-sub">MORTGAGES</span></span>';
}

/** A placeholder marker for template text, e.g. ph('ICO NUMBER') → highlighted "[ICO NUMBER]". */
function ph($label)
{
    return '<span class="placeholder">[' . e($label) . ']</span>';
}

/**
 * Hero for simple inner pages (About, Contact, legal).
 * $crumbs: [['Home', '/'], ['Legal', null], ['Privacy Policy', null]] – the last one is the current page.
 */
function page_hero($crumbs, $eyebrow, $h1_main, $h1_accent = '', $lead = '')
{
    ob_start(); ?>
<section class="page-hero page-hero-compact" aria-labelledby="page-heading">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <?php $last = count($crumbs) - 1; foreach ($crumbs as $i => $crumb): ?>
          <li><?php if ($i === $last): ?><span aria-current="page"><?= e($crumb[0]) ?></span><?php elseif (!empty($crumb[1])): ?><a href="<?= e($crumb[1]) ?>"><?= e($crumb[0]) ?></a><?php else: ?><?= e($crumb[0]) ?><?php endif; ?></li>
        <?php endforeach; ?>
      </ol>
    </nav>
    <div class="overview-intro">
      <?php if ($eyebrow !== ''): ?><p class="eyebrow"><?= e($eyebrow) ?></p><?php endif; ?>
      <h1 id="page-heading"><?= e($h1_main) ?><?php if ($h1_accent !== ''): ?> <span class="accent"><?= e($h1_accent) ?></span><?php endif; ?></h1>
      <?php if ($lead !== ''): ?><p class="lead"><?= $lead ?></p><?php endif; ?>
    </div>
  </div>
</section>
<?php
    return ob_get_clean();
}

/** schema.org data for the business. Only includes details that have been confirmed (no placeholders). */
function business_schema()
{
    global $site;
    $data = [
        '@context'    => 'https://schema.org',
        '@type'       => 'FinancialService',
        '@id'         => absolute_url('/') . '#business',
        'name'        => $site['name'],
        'url'         => absolute_url('/'),
        'logo'        => absolute_url('/assets/img/apple-touch-icon.png'),
        'image'       => absolute_url('/assets/img/og-image.png'),
        'description' => $site['description'],
        'slogan'      => $site['tagline'],
        'areaServed'  => [['@type' => 'Country', 'name' => 'United Kingdom']],
        'employee'    => ['@type' => 'Person', 'name' => $site['adviser_name'], 'jobTitle' => $site['adviser_role']],
    ];
    if (!is_placeholder($site['area'])) {
        array_unshift($data['areaServed'], ['@type' => 'Place', 'name' => $site['area']]);
    }
    if ($site['phone_e164'] !== '') {
        $data['telephone'] = $site['phone_e164'];
    }
    if (!is_placeholder($site['email'])) {
        $data['email'] = $site['email'];
    }
    $same_as = array_values(array_filter(array_merge(array_values($site['social']), [$site['google_profile_url']]), function ($url) {
        return !is_placeholder($url);
    }));
    if ($same_as) {
        $data['sameAs'] = $same_as;
    }
    return $data;
}

/** Print schema.org data safely inside a <script> tag. */
function json_ld($data)
{
    return '<script type="application/ld+json">'
        . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_PRETTY_PRINT)
        . '</script>';
}
