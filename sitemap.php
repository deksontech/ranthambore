<?php
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/xml; charset=utf-8');
$urls = ['/', '/about/', '/deluxe-room/', '/ac-swiss-camp/', '/family-room/', '/jungle-safari/', '/chambal-safari/', '/sightseeing/', '/gallery/', '/blog/', '/faq/', '/contact-us/', '/offers/', '/dining/', '/experiences/', '/facilities/', '/weddings-and-groups/', '/privacy-policy/', '/terms/'];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo '  <url><loc>' . e(SITE_URL . $u) . "</loc></url>\n";
}
foreach (listed_posts() as $p) {
    echo '  <url><loc>' . e(SITE_URL . '/' . $p['slug'] . '/') . '</loc><lastmod>' . e($p['date']) . "</lastmod></url>\n";
}
echo "</urlset>\n";
