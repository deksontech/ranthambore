<?php
/**
 * Expects $page = [
 *   'title' => string, 'description' => string,
 *   'image' => 'camp/x.jpg' (optional), 'body' => 'class' (optional),
 *   'schema' => array (optional extra JSON-LD), 'noindex' => bool
 * ]
 */
require_once __DIR__ . '/functions.php';

$page = $page ?? [];
$title = !empty($page['title']) ? $page['title'] . ' | ' . SITE_NAME : SITE_NAME . ' | ' . STAR_RATING . '-Star Resort 2 km from Ranthambore Gate';
$desc = $page['description'] ?? 'A ' . STAR_RATING . '-star resort with cottage rooms and AC Swiss tents in a guava orchard 2 km from the Ranthambore National Park main gate, with jungle and Chambal safaris arranged for you.';
$canonical = SITE_URL . (!empty($page['canonical']) ? $page['canonical'] : current_path());
$ogImage = SITE_URL . img($page['image'] ?? 'camp/aerial-sunset.jpg');
$here = current_path();

$lodging = [
    '@context' => 'https://schema.org',
    '@type' => 'Hotel',
    'name' => SITE_NAME,
    'url' => SITE_URL . '/',
    'image' => SITE_URL . img('camp/aerial-sunset.jpg'),
    'starRating' => ['@type' => 'Rating', 'ratingValue' => (string)STAR_RATING],
    'description' => 'A ' . STAR_RATING . '-star resort in a guava orchard, 2 km from the main gate of Ranthambore National Park.',
    'telephone' => PHONE_1,
    'email' => SITE_EMAIL,
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Village Khilchipur, Ranthambore Road',
        'addressLocality' => 'Sawai Madhopur',
        'addressRegion' => 'Rajasthan',
        'postalCode' => '322001',
        'addressCountry' => 'IN',
    ],
    'amenityFeature' => array_map(fn($a) => ['@type' => 'LocationFeatureSpecification', 'name' => $a, 'value' => true],
        ['Swimming pool', 'Restaurant', 'Free Wi-Fi', 'Air-conditioning', 'Safari booking']),
    'sameAs' => array_values(array_filter([FACEBOOK, INSTAGRAM])),
];
?><!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (!empty($page['noindex'])): ?><meta name="robots" content="noindex"><?php endif; ?>
<meta property="og:type" content="<?= !empty($page['article']) ? 'article' : 'website' ?>">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($page['title'] ?? SITE_NAME) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#1e4a3c">
<link rel="icon" href="/assets/images/logo.png">
<link rel="preload" href="/assets/fonts/eb-garamond-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/jost-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/css/style.css?v=13">
<script type="application/ld+json"><?= json_encode($lodging, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php if (!empty($page['schema'])): ?>
<script type="application/ld+json"><?= json_encode($page['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
<?php if (GA4_ID): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(GA4_ID) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e(GA4_ID) ?>');</script>
<?php endif; ?>
<?php if (META_PIXEL): ?>
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?= e(META_PIXEL) ?>');fbq('track','PageView');</script>
<?php endif; ?>
</head>
<body class="<?= e($page['body'] ?? '') ?>">
<a class="skip" href="#main">Skip to content</a>
<?php include __DIR__ . '/pugmark.php'; ?>
<header class="site-header" data-header>
  <div class="wrap header-row">
    <a class="brand" href="/" aria-label="<?= e(SITE_NAME) ?> home">
      <img src="/assets/images/logo.png" alt="" width="52" height="52">
      <span class="brand-name">Ranthambore Nature Camp<small><?= STAR_RATING ?>-star resort, Sawai Madhopur</small></span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
      <span class="nav-toggle-bars" aria-hidden="true"></span><span class="sr">Menu</span>
    </button>
    <nav id="site-nav" class="site-nav" aria-label="Main">
      <ul>
        <?php foreach ($NAV as $item):
            $active = $here === $item['href'] || (!empty($item['children']) && in_array($here, array_column($item['children'], 'href'), true));
        ?>
        <li class="<?= !empty($item['children']) ? 'has-sub' : '' ?>">
          <a href="<?= e($item['href']) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
          <?php if (!empty($item['children'])): ?>
          <ul class="sub">
            <?php foreach ($item['children'] as $c): ?>
            <li><a href="<?= e($c['href']) ?>"<?= $here === $c['href'] ? ' aria-current="page"' : '' ?>><?= e($c['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ul>
      <div class="nav-actions">
        <a class="nav-phone" href="<?= e(tel(PHONE_1)) ?>"><?= icon('phone') ?><span><?= e(PHONE_1) ?></span></a>
        <a class="btn btn-gold nav-cta" href="/contact-us/#enquire">Book now</a>
      </div>
    </nav>
  </div>
</header>
<main id="main">
