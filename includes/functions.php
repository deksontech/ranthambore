<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/icons.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/** Path to an image in assets/images, with a cache-safe URL. */
function img(string $path): string
{
    return '/assets/images/' . ltrim($path, '/');
}

/** <img> tag with lazy loading and real dimensions where known. */
function picture(string $path, string $alt, string $class = '', bool $eager = false): string
{
    $file = __DIR__ . '/../assets/images/' . $path;
    $dims = '';
    if (is_file($file) && ($s = @getimagesize($file))) {
        $dims = ' width="' . $s[0] . '" height="' . $s[1] . '"';
    }
    $load = $eager ? ' fetchpriority="high"' : ' loading="lazy" decoding="async"';
    $cls = $class ? ' class="' . e($class) . '"' : '';
    return '<img src="' . e(img($path)) . '" alt="' . e($alt) . '"' . $dims . $load . $cls . '>';
}

/** Row of star icons for the hotel class, with an accessible label. */
function stars(string $class = ''): string
{
    $svg = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="m12 2.5 2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9z"/></svg>';
    return '<span class="stars ' . e($class) . '" role="img" aria-label="' . STAR_RATING . '-star resort">' . str_repeat($svg, STAR_RATING) . '</span>';
}

/** Section heading in capitals with a handwritten script accent beneath. */
function title_block(string $title, string $script, string $class = '', string $tag = 'h2'): string
{
    return '<div class="title-block ' . e($class) . '"><' . $tag . '>' . e($title) . '</' . $tag . '><span class="script" aria-hidden="true">' . e($script) . '</span></div>';
}

/** Full-width photo banner with wavy edge, crumbs, capital title and script accent. */
function page_banner(string $image, string $title, string $script, string $sub = '', array $crumbs = []): void
{
    echo '<section class="banner">' . picture($image, '', '', true) . '<div class="wrap">';
    if ($crumbs) {
        $parts = ['<a href="/">Home</a>'];
        foreach ($crumbs as $label => $href) $parts[] = $href ? '<a href="' . e($href) . '">' . e($label) . '</a>' : e($label);
        echo '<p class="crumbs">' . implode(' / ', $parts) . '</p>';
    }
    echo title_block($title, $script, 'light', 'h1');
    if ($sub !== '') echo '<p class="banner-sub">' . e($sub) . '</p>';
    echo '</div></section>';
}

/** Closing call-to-action band used at the foot of inner pages. */
function cta_band(string $title = 'Reserve your stay', string $script = 'Come Stay With Us'): void
{
    echo '<section class="section band-dark cta-dark has-leaf"><div class="wrap cta-inner">' . title_block($title, $script, 'center')
       . '<p>Tell us your dates. We\'ll reply with availability and a quote, usually within a few hours.</p>'
       . '<div class="reserve-actions"><a class="btn btn-gold" href="/contact-us/#enquire">Send an enquiry</a>'
       . '<a class="btn btn-ghost-light" href="' . e(wa_link()) . '" target="_blank" rel="noopener">WhatsApp us</a>'
       . '<a class="reserve-phone" href="' . e(tel(PHONE_1)) . '">' . e(PHONE_1) . '</a></div></div></section>';
}

function is_local(): bool
{
    $h = strtolower($_SERVER['HTTP_HOST'] ?? '');
    return str_starts_with($h, 'localhost') || str_starts_with($h, '127.0.0.1');
}

/** Wildlife photos dropped into assets/images/wildlife. Caption comes from the file name. */
function wildlife_photos(): array
{
    $files = glob(__DIR__ . '/../assets/images/wildlife/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
    sort($files);
    return array_map(function ($f) {
        // File name pattern: "01-caption-words__photographer-name.jpg" (number and credit optional)
        $name = preg_replace('/^\d+[-_ ]*/', '', pathinfo($f, PATHINFO_FILENAME));
        $parts = explode('__', $name, 2);
        $nice = fn($t) => trim(preg_replace('/[-_]+/', ' ', $t));
        return [
            'src'     => 'wildlife/' . basename($f),
            'caption' => ucfirst($nice($parts[0])),
            'credit'  => isset($parts[1]) ? ucwords($nice($parts[1])) : '',
        ];
    }, $files);
}

function wildlife_section(string $class = ''): void
{
    $photos = wildlife_photos();
    if (!$photos && !is_local()) return;
    echo '<section class="section wildlife ' . e($class) . '"><div class="wrap"><div class="head-row">'
       . title_block('Neighbours in the forest', 'Wildlife')
       . '<p>Tigers, leopards, sloth bears and more than 300 kinds of birds share the reserve next door.</p></div>';
    if (!$photos) {
        echo '<p class="dev-note">Only visible on localhost: add the resort\'s wildlife photos to <code>assets/images/wildlife/</code> and they will appear here and in the gallery. This section stays hidden on the live site until then.</p>';
    } else {
        echo '<div class="wild-grid">';
        foreach (array_slice($photos, 0, 9) as $i => $p) {
            echo '<a class="wild-item" href="' . e(img($p['src'])) . '" data-lightbox>' . picture($p['src'], $p['caption'] . ($p['credit'] ? ', photo by ' . $p['credit'] : '')) . '<span>' . e($p['caption']) . ($p['credit'] ? '<small>Photo: ' . e($p['credit']) . '</small>' : '') . '</span></a>';
        }
        echo '</div>';
    }
    echo '</div></section>';
}

/** Guest reviews slider with the Google rating. Hidden if there are no reviews. */
function reviews_section(string $class = ''): void
{
    global $REVIEWS;
    if (!$REVIEWS) return;
    echo '<section class="section reviews ' . e($class) . '"><div class="wrap">'
       . '<div class="head-row">' . title_block('What our guests say', 'Guest Stories')
       . '<a class="rating-badge" href="' . e(GOOGLE_REVIEWS_URL) . '" target="_blank" rel="noopener"><b>' . e(GOOGLE_RATING) . '</b>'
       . '<span class="stars">' . str_repeat('<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="m12 2.5 2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9z"/></svg>', 5) . '</span>'
       . '<span>' . number_format(GOOGLE_REVIEWS) . ' reviews on Google</span></a></div>'
       . '<div class="rev-track" data-carousel="reviews" tabindex="0" aria-label="Guest reviews">';
    foreach ($REVIEWS as $r) {
        echo '<figure class="rev-card"><span class="stars" role="img" aria-label="5 out of 5">' . str_repeat('<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="m12 2.5 2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9z"/></svg>', 5) . '</span>'
           . '<blockquote>' . e($r['text']) . '</blockquote>'
           . '<figcaption><b>' . e($r['name']) . '</b>' . e($r['trip']) . ', Google review</figcaption></figure>';
    }
    echo '</div><div class="fac-nav rev-nav"><button type="button" data-car-prev="reviews" aria-label="Previous reviews">‹ Prev</button><span aria-hidden="true">/</span><button type="button" data-car-next="reviews" aria-label="Next reviews">Next ›</button>'
       . '<a class="text-link" href="' . e(GOOGLE_REVIEWS_URL) . '" target="_blank" rel="noopener">Read all reviews</a></div></div></section>';
}

/** Card for a package. */
function package_card(string $slug, array $p): string
{
    $wa = wa_link('Hello, I would like details of the ' . $p['name'] . ' package at ' . SITE_NAME . '.');
    $h = '<article class="pkg" id="' . e($slug) . '"><div class="pkg-img framed">' . picture($p['image'], $p['name']) . '<span class="pkg-tag">' . e($p['tag']) . '</span></div><div class="pkg-body">'
       . '<p class="stay-meta">' . e($p['length']) . '</p><h3>' . e($p['name']) . '</h3><p class="pkg-dates">' . icon('calendar') . ' ' . e($p['dates']) . '</p>'
       . '<p>' . e($p['summary']) . '</p><ul class="ticks">';
    foreach ($p['includes'] as $inc) $h .= '<li>' . e($inc) . '</li>';
    $h .= '</ul><p class="pkg-price">Price on request</p><div class="pkg-actions"><a class="btn btn-gold" href="/contact-us/?package=' . e($slug) . '#enquire">Enquire</a><a class="btn btn-wa" href="' . e($wa) . '" target="_blank" rel="noopener">WhatsApp</a></div></div></article>';
    return $h;
}

/** Park status for the current date: core zones open 1 Oct to 30 Jun. */
function park_status(): array
{
    $m = (int)date('n'); $y = (int)date('Y');
    $open = !in_array($m, [7, 8, 9], true);
    $start = $m >= 10 ? $y : $y - 1;
    $season = $start . '–' . substr((string)($start + 1), -2);
    return $open
        ? ['open' => true, 'text' => 'Park open for the ' . $season . ' season']
        : ['open' => false, 'text' => 'Park reopens 1 October ' . $y];
}

function wa_link(string $text = ''): string
{
    $t = $text !== '' ? $text : 'Hello, I would like to enquire about a stay at ' . SITE_NAME . '.';
    return 'https://wa.me/' . WHATSAPP . '?text=' . rawurlencode($t);
}

function tel(string $phone): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
}

function current_path(): string
{
    $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return rtrim($p, '/') . '/';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

/* ---------- Journal (blog) ---------- */

/** Returns all posts, newest first. Each post file returns an array. */
function all_posts(): array
{
    static $posts = null;
    if ($posts !== null) return $posts;
    $posts = [];
    foreach (glob(__DIR__ . '/../content/posts/*.php') as $f) {
        $p = include $f;
        if (is_array($p) && !empty($p['slug'])) {
            $posts[$p['slug']] = $p;
        }
    }
    uasort($posts, fn($a, $b) => strcmp($b['date'], $a['date']));
    return $posts;
}

/** Posts shown in the journal, home page and sitemap. Older repeats of the same topic
 *  stay reachable at their old URLs but point Google to the main guide (canonical). */
function listed_posts(): array
{
    return array_filter(all_posts(), fn($p) => empty($p['canonical']));
}

function find_post(string $slug): ?array
{
    $all = all_posts();
    return $all[$slug] ?? null;
}

function nice_date(string $ymd): string
{
    return date('j F Y', strtotime($ymd));
}

function reading_time(string $html): int
{
    return max(1, (int)round(str_word_count(strip_tags($html)) / 220));
}

/** Compact availability bar (hero / room pages). Sends guests to the enquiry form with their choices filled in. */
function booking_bar(string $room = '', string $class = ''): void
{
    global $ROOMS;
    $today = date('Y-m-d');
    ?>
<form class="book-bar <?= e($class) ?>" action="/contact-us/#enquire" method="get" aria-label="Check availability">
  <label class="bb-field"><span><?= icon('calendar') ?> Check-in</span><input type="date" name="checkin" min="<?= $today ?>" required></label>
  <label class="bb-field"><span><?= icon('calendar') ?> Check-out</span><input type="date" name="checkout" min="<?= $today ?>" required></label>
  <label class="bb-field bb-small"><span><?= icon('users') ?> Guests</span>
    <select name="adults"><?php for ($i = 1; $i <= 8; $i++): ?><option value="<?= $i ?>"<?= $i === 2 ? ' selected' : '' ?>><?= $i ?> adult<?= $i > 1 ? 's' : '' ?></option><?php endfor; ?></select>
  </label>
  <label class="bb-field"><span><?= icon('bed') ?> Room</span>
    <select name="stay"><option value="">Any room</option><?php foreach ($ROOMS as $slug => $r): ?><option value="<?= e($slug) ?>"<?= $room === $slug ? ' selected' : '' ?>><?= e($r['name']) ?></option><?php endforeach; ?></select>
  </label>
  <button class="btn btn-amber" type="submit">Check availability</button>
</form>
<?php
}

/** Renders the shared booking enquiry form. $room preselects a stay. */
function booking_form(string $room = '', string $id = 'enquire'): void
{
    global $ROOMS, $PACKAGES;
    include __DIR__ . '/booking-form.php';
}
