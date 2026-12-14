<?php
require_once __DIR__ . '/includes/functions.php';
$slug = $_GET['slug'] ?? '';
if (!isset($ROOMS[$slug])) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}
$r = $ROOMS[$slug];
$page = [
    'title' => $r['name'],
    'description' => $r['name'] . ' at Ranthambore Nature Camp, a ' . STAR_RATING . '-star resort 2 km from the Ranthambore National Park gate. ' . $r['short'] . ' Sleeps ' . $r['sleeps'] . ', breakfast included.',
    'image' => $r['images'][0],
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'HotelRoom',
        'name' => $r['name'],
        'description' => $r['intro'],
        'image' => array_map(fn($i) => SITE_URL . img($i), $r['images']),
        'occupancy' => ['@type' => 'QuantitativeValue', 'maxValue' => $r['max'] ?? 2],
        'amenityFeature' => array_map(fn($f) => ['@type' => 'LocationFeatureSpecification', 'name' => $f[1], 'value' => true], $r['features']),
    ],
];
include __DIR__ . '/includes/header.php';
$others = array_diff_key($ROOMS, [$slug => 1]);
page_banner($r['images'][0], $r['name'], 'Your Stay', $r['short'], ['Rooms' => '/#rooms', $r['name'] => '']);
?>
<section class="section room-overview has-leaf">
  <div class="wrap room-intro">
    <div>
      <?= title_block('About the room', 'Overview') ?>
      <p class="lede"><?= e($r['intro']) ?></p>
      <ul class="room-facts">
        <li><?= icon('users') ?><span><b>Sleeps</b><?= e($r['sleeps']) ?></span></li>
        <li><?= icon('bed') ?><span><b>Room</b><?= e($r['type']) ?></span></li>
        <li><?= icon('pin') ?><span><b>Location</b>2 km to the park gate</span></li>
      </ul>
    </div>
    <aside class="booking-card" aria-labelledby="book-h">
      <h2 id="book-h">Book this room</h2>
      <p class="muted">Choose your dates and we'll reply with availability and a quote.</p>
      <?php booking_bar($slug, 'book-bar-stacked'); ?>
      <div class="booking-card-alt">
        <a class="btn btn-wa" href="<?= e(wa_link('Hello, I would like to check availability for the ' . $r['name'] . ' at ' . SITE_NAME . '.')) ?>" target="_blank" rel="noopener">Ask on WhatsApp</a>
        <p class="form-note">Or call <a href="<?= e(tel(PHONE_1)) ?>"><?= e(PHONE_1) ?></a></p>
      </div>
    </aside>
  </div>
</section>

<section class="room-photos" aria-label="<?= e($r['name']) ?> photos">
  <div class="wrap room-gallery">
    <?php foreach (array_slice($r['images'], 0, 5) as $i => $im): ?>
    <a href="<?= e(img($im)) ?>" data-lightbox><?= picture($im, $r['name'] . ' photo ' . ($i + 1)) ?></a>
    <?php endforeach; ?>
  </div>
</section>

<section class="section">
  <div class="wrap two-col room-details">
    <div>
      <?= title_block('In your room', 'Amenities') ?>
      <ul class="amenity-list one">
        <?php foreach ($r['features'] as [$ic, $label]): ?><li><?= icon($ic) ?><?= e($label) ?></li><?php endforeach; ?>
      </ul>
    </div>
    <div>
      <?= title_block('Meals with your stay', 'Meal Plans') ?>
      <p>Breakfast is included. You can add meals when you book:</p>
      <ul class="plan-list">
        <?php foreach ($r['plans'] as $mp): ?><li><b><?= e($mp['code']) ?></b><?= e($mp['plan']) ?></li><?php endforeach; ?>
      </ul>
      <dl class="policies-short">
        <div><dt><?= icon('clock') ?> Check-in</dt><dd><?= e($POLICIES['Check-in']) ?></dd></div>
        <div><dt><?= icon('clock') ?> Check-out</dt><dd><?= e($POLICIES['Check-out']) ?></dd></div>
        <div><dt><?= icon('users') ?> Children</dt><dd><?= e($POLICIES['Children']) ?></dd></div>
      </dl>
      <p><a class="text-link" href="/faq/">All policies and FAQs</a></p>
    </div>
  </div>
</section>

<section class="section band-dark stays-band">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('More ways to stay', 'Other Rooms') ?>
      <p>Every stay includes breakfast, the pool and help with your safaris.</p>
    </div>
    <div class="stay-grid stay-grid-2">
      <?php foreach ($others as $os => $o): ?>
      <article class="stay-card">
        <a class="stay-img" href="/<?= e($os) ?>/"><?= picture($o['images'][0], $o['name']) ?></a>
        <div class="stay-body">
          <h3><a href="/<?= e($os) ?>/"><?= e($o['name']) ?></a></h3>
          <p class="stay-meta"><?= e($o['sleeps']) ?></p>
          <p><?= e($o['short']) ?></p>
          <p class="stay-links"><a class="text-link" href="/<?= e($os) ?>/">Discover</a><a class="text-link" href="/contact-us/?stay=<?= e($os) ?>#enquire">Reserve</a></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
