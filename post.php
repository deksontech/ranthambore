<?php
require_once __DIR__ . '/includes/functions.php';
$post = find_post($_GET['slug'] ?? '');
if (!$post) {
    include __DIR__ . '/404.php';
    exit;
}

// Give every h2 an id so the contents list can link to it
$toc = [];
$body = preg_replace_callback('#<h2>(.*?)</h2>#s', function ($m) use (&$toc) {
    $text = trim(strip_tags($m[1]));
    $id = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-');
    $base = $id; $n = 2;
    while (isset($toc[$id])) $id = $base . '-' . $n++;
    $toc[$id] = $text;
    return '<h2 id="' . $id . '">' . $m[1] . '</h2>';
}, $post['body']);
if (!empty($post['faq'])) $toc['faq'] = 'Frequently asked questions';

// Optional photo inside the article, placed before the third section
if (!empty($post['inline']) && is_file(__DIR__ . '/assets/images/' . $post['inline'][0])) {
    [$isrc, $icap] = $post['inline'];
    $fig = '<figure class="article-figure">' . picture($isrc, $icap) . '<figcaption>' . e($icap) . '</figcaption></figure>';
    $pos = 0;
    for ($i = 0; $i < 3 && $pos !== false; $i++) $pos = strpos($body, '<h2', $pos + ($i ? 1 : 0));
    $body = $pos !== false ? substr_replace($body, $fig, $pos, 0) : $body . $fig;
}

$url = SITE_URL . '/' . $post['slug'] . '/';
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $post['title'],
    'description' => $post['description'],
    'image' => SITE_URL . img($post['image']),
    'datePublished' => $post['date'],
    'dateModified' => $post['updated'] ?? $post['date'],
    'author' => ['@type' => 'Organization', 'name' => SITE_NAME, 'url' => SITE_URL . '/'],
    'publisher' => ['@type' => 'Organization', 'name' => SITE_NAME, 'logo' => ['@type' => 'ImageObject', 'url' => SITE_URL . img('logo.png')]],
    'mainEntityOfPage' => $url,
];
$crumbSchema = ['@type' => 'BreadcrumbList', 'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Journal', 'item' => SITE_URL . '/blog/'],
    ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $url],
]];
$graph = [array_diff_key($schema, ['@context' => 1]), $crumbSchema];
if (!empty($post['faq'])) {
    $graph[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $post['faq'])];
}
$page = [
    'title' => $post['title'],
    'description' => $post['description'],
    'image' => $post['image'],
    'article' => true,
    'canonical' => $post['canonical'] ?? null,
    'schema' => ['@context' => 'https://schema.org', '@graph' => $graph],
];
include __DIR__ . '/includes/header.php';

$all = array_values(listed_posts());
$idx = array_search($post['slug'], array_column($all, 'slug'));
$newer = ($idx !== false && $idx > 0) ? $all[$idx - 1] : null;
$older = $idx !== false ? ($all[$idx + 1] ?? null) : null;
$more = array_slice(array_filter($all, fn($p) => $p['slug'] !== $post['slug']), 0, 3);
$mins = reading_time($post['body']);
$shareText = rawurlencode($post['title'] . ' ' . $url);
?>
<article class="post">
  <header class="post-hero">
    <?= picture($post['image'], $post['image_alt'] ?? $post['title'], '', true) ?>
    <div class="wrap post-hero-inner">
      <p class="crumbs"><a href="/">Home</a> / <a href="/blog/">Journal</a></p>
      <span class="script post-script" aria-hidden="true">From the Journal</span>
      <h1><?= e($post['title']) ?></h1>
      <p class="post-standfirst"><?= e($post['excerpt']) ?></p>
      <p class="post-byline">
        <span>By the team at <?= e(SITE_NAME) ?></span>
        <span><time datetime="<?= e($post['date']) ?>"><?= e(nice_date($post['date'])) ?></time></span>
        <span><?= $mins ?> min read</span>
      </p>
    </div>
  </header>

  <div class="wrap post-grid">
    <aside class="post-rail">
      <?php if (count($toc) > 2): ?>
      <details class="post-toc" open data-toc>
        <summary>In this guide</summary>
        <ol>
          <?php foreach ($toc as $id => $label): ?>
          <li><a href="#<?= e($id) ?>"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ol>
      </details>
      <?php endif; ?>
      <div class="post-share">
        <span>Share</span>
        <a href="https://wa.me/?text=<?= $shareText ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp">WhatsApp</a>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($url) ?>" target="_blank" rel="noopener" aria-label="Share on Facebook">Facebook</a>
        <button type="button" data-copy-link="<?= e($url) ?>">Copy link</button>
      </div>
    </aside>

    <div class="prose post-body">
      <?= $body /* trusted content written in content/posts */ ?>
      <?php if (!empty($post['faq'])): ?>
      <h2 id="faq">Frequently asked questions</h2>
      <div class="faq">
        <?php foreach ($post['faq'] as [$q, $a]): ?>
        <details><summary><?= e($q) ?></summary><div><p><?= e($a) ?></p></div></details>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <section class="post-stay" aria-label="Stay with us">
        <?= picture('camp/aerial-sunset.jpg', 'Ranthambore Nature Camp from above at sunset') ?>
        <div>
          <span class="script" aria-hidden="true">Stay with us</span>
          <h2>Two kilometres from the park gate</h2>
          <p>AC Swiss tents, Deluxe and Family Rooms, a pool and a restaurant in a guava orchard on Ranthambore Road. We book your safari permits too.</p>
          <div class="post-stay-actions">
            <a class="btn btn-gold" href="/contact-us/#enquire">Check availability</a>
            <a class="text-link" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">Or ask us on WhatsApp</a>
          </div>
        </div>
      </section>

      <?php if ($newer || $older): ?>
      <nav class="post-pager" aria-label="More stories">
        <?php if ($older): ?><a class="prev" href="/<?= e($older['slug']) ?>/"><small>Previous story</small><?= e($older['title']) ?></a><?php else: ?><span></span><?php endif; ?>
        <?php if ($newer): ?><a class="next" href="/<?= e($newer['slug']) ?>/"><small>Next story</small><?= e($newer['title']) ?></a><?php endif; ?>
      </nav>
      <?php endif; ?>
    </div>
  </div>
</article>

<?php if ($more): ?>
<section class="section band-sand">
  <div class="wrap">
    <div class="head-row"><?= title_block('Keep reading', 'More Guides') ?><p><a class="text-link" href="/blog/">All stories</a></p></div>
    <div class="posts">
      <?php foreach ($more as $p): ?>
      <a class="post-card" href="/<?= e($p['slug']) ?>/">
        <?= picture($p['image'], $p['image_alt'] ?? $p['title']) ?>
        <p class="post-meta"><?= e(nice_date($p['date'])) ?>, <?= reading_time($p['body']) ?> min read</p>
        <h3><?= e($p['title']) ?></h3>
        <p class="muted"><?= e($p['excerpt']) ?></p>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
