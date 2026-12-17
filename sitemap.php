<?php
/*
 * XML sitemap, served as /sitemap.xml (see .htaccess).
 * Built from the page lists in includes/config.php, so new services, calculators
 * and legal pages are included automatically. lastmod = when the page file last changed.
 */
require __DIR__ . '/includes/bootstrap.php';

$paths = ['/', '/services/'];
foreach ($services as $group) {
    $paths[] = $group['url'];
    foreach ($group['items'] as $item) {
        $paths[] = $item['url'];
    }
}
$paths[] = '/calculators/';
foreach ($calculators as $calc) {
    $paths[] = $calc['url'];
}
$paths[] = '/about/';
$paths[] = '/contact/';
foreach ($legal_pages as $legal) {
    $paths[] = $legal['url'];
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach (array_unique($paths) as $path) {
    $file = SITE_ROOT . $path . 'index.php';
    if (!is_file($file)) {
        continue;
    }
    echo "  <url>\n    <loc>", e(absolute_url($path)), "</loc>\n";
    echo '    <lastmod>', date('Y-m-d', filemtime($file)), "</lastmod>\n  </url>\n";
}
echo "</urlset>\n";
