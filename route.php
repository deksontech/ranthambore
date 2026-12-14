<?php
/**
 * Front controller. On Hostinger, .htaccess sends every request that isn't
 * a real file here. Locally, run:  php -S localhost:8000 route.php
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . trim(rawurldecode($path), '/');

// Built-in PHP server: let it serve real static files directly.
if (PHP_SAPI === 'cli-server' && $path !== '/' && is_file(__DIR__ . $path) && !preg_match('#^/(includes|content|data|tools)/#', $path) && !str_ends_with($path, '.php')) {
    return false;
}

// Permanent redirects for old and duplicate URLs from the WordPress site.
$redirects = [
    '/site-seeing' => '/sightseeing/',
    '/super-deluxe-room' => '/family-room/',
    '/how-to-reach-ranthambore-from-jaipur-delhi-mumbai' => '/ranthambore-reopens-the-best-time-to-visit-season-by-season-2026-guide/',
    '/ranthambore-national-park-tigers-population-famous-name' => '/ranthambore-national-park-tigers-population-famous-names/',
    '/contact' => '/contact-us/',
    '/home' => '/',
    '/packages' => '/offers/',
    '/weddings' => '/weddings-and-groups/',
    '/feed' => '/blog/',
];
if (isset($redirects[$path])) {
    header('Location: ' . $redirects[$path], true, 301);
    exit;
}

$pages = [
    '/' => 'index.php',
    '/about' => 'about.php',
    '/gallery' => 'gallery.php',
    '/blog' => 'blog.php',
    '/contact-us' => 'contact.php',
    '/faq' => 'faq.php',
    '/jungle-safari' => 'jungle-safari.php',
    '/chambal-safari' => 'chambal-safari.php',
    '/sightseeing' => 'sightseeing.php',
    '/thank-you' => 'thank-you.php',
    '/sitemap.xml' => 'sitemap.php',
    '/offers' => 'offers.php',
    '/dining' => 'dining.php',
    '/experiences' => 'experiences.php',
    '/facilities' => 'facilities.php',
    '/weddings-and-groups' => 'weddings-and-groups.php',
    '/privacy-policy' => 'privacy-policy.php',
    '/terms' => 'terms.php',
    '/book.php' => 'book.php',
];

// Pages use a trailing slash; redirect /about to /about/ (but not files like sitemap.xml).
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isFileLike = (bool)preg_match('/\.[a-z0-9]+$/i', $path);
if ($path !== '/' && !$isFileLike && !str_ends_with($uri, '/')) {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . $path . '/' . ($qs ? '?' . $qs : ''), true, 301);
    exit;
}

// Local-only helper for importing the old blog (remove after launch)
if ($path === '/import-posts' && PHP_SAPI === 'cli-server' && is_file(__DIR__ . '/tools/import-posts.php')) {
    require __DIR__ . '/tools/import-posts.php';
    return true;
}

if (isset($pages[$path])) {
    require __DIR__ . '/' . $pages[$path];
    return true;
}

$slug = ltrim($path, '/');
if (preg_match('/^[a-z0-9-]+$/', $slug)) {
    require_once __DIR__ . '/includes/functions.php';
    if (isset($ROOMS[$slug])) {
        $_GET['slug'] = $slug;
        require __DIR__ . '/room.php';
        return true;
    }
    if (find_post($slug)) {
        $_GET['slug'] = $slug;
        require __DIR__ . '/post.php';
        return true;
    }
}

require __DIR__ . '/404.php';
return true;
