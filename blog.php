<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Ranthambore Travel Guides',
    'description' => 'Practical guides to planning a Ranthambore trip: when to go, jeep or canter, two-day itineraries, tigers, birds and Ranthambore Fort.',
    'image' => 'places/jogi-mahal.jpg',
];
include __DIR__ . '/includes/header.php';
$posts = array_values(listed_posts());
$lead = array_shift($posts);
?>
<?php page_banner('places/jogi-mahal.jpg', 'Ranthambore travel guides', 'Our Journal', 'Written by our team to help you plan: when to come, how to book safaris, and what to do between drives.', ['Journal' => '']); ?>

<section class="section has-leaf">
  <div class="wrap posts">
    <?php if ($lead): ?>
    <a class="post-card posts-lead" href="/<?= e($lead['slug']) ?>/">
      <?= picture($lead['image'], $lead['image_alt'] ?? $lead['title'], '', true) ?>
      <div>
        <p class="post-meta"><?= nice_date($lead['date']) ?>, <?= reading_time($lead['body']) ?> min read</p>
        <h2 class="h3" style="font-size:clamp(1.75rem,3vw,2.4rem)"><?= e($lead['title']) ?></h2>
        <p class="muted"><?= e($lead['excerpt']) ?></p>
      </div>
    </a>
    <?php endif; ?>
    <?php foreach ($posts as $p): ?>
    <a class="post-card" href="/<?= e($p['slug']) ?>/">
      <?= picture($p['image'], $p['image_alt'] ?? $p['title']) ?>
      <p class="post-meta"><?= nice_date($p['date']) ?>, <?= reading_time($p['body']) ?> min read</p>
      <h2 style="font-size:1.4rem;margin-bottom:.4em"><?= e($p['title']) ?></h2>
      <p class="muted"><?= e($p['excerpt']) ?></p>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
