<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => '',
    'description' => 'Ranthambore Nature Camp is a ' . STAR_RATING . '-star resort with air-conditioned Swiss tents, Deluxe and Family Rooms in a guava orchard 2 km from the Ranthambore National Park main gate, with a pool, restaurant and safaris arranged for you.',
    'body' => 'home',
    'image' => 'camp/aerial-pool-dusk.jpg',
];
include __DIR__ . '/includes/header.php';
$latest = array_slice(listed_posts(), 0, 3);
$slides = [
    ['camp/aerial-pool-dusk.jpg', 'The resort from above at dusk, the pool lit among the trees'],
    ['camp/pool-sunset.jpg', 'The pool at sunset'],
    ['camp/cottages-dusk.jpg', 'Cottages lit up in the evening'],
];
$experiences = [
    ['jungle-safari', 'Jungle safari', 'camp/jeep.jpg', 'Open jeeps and canters into the tiger reserve, morning and afternoon. We book your permits and the vehicle collects you at the door.'],
    ['chambal-safari', 'Chambal river safari', 'places/chambal.jpg', 'A boat trip among gharials, mugger crocodiles, river dolphins and skimmers. A favourite with birders.'],
    ['sightseeing', 'Fort and countryside', 'places/fort.jpg', 'Climb the thousand-year-old fort to Trinetra Ganesh Temple, or ride a camel cart through the villages.'],
];
$facilities = [
    ['camp/pool-sunset.jpg', 'Swimming pool'],
    ['camp/restaurant.jpg', 'Restaurant'],
    ['camp/bonfire.jpg', 'Bonfire evenings'],
    ['camp/lawn-dinner.jpg', 'Lawn dining'],
    ['camp/garden-path.jpg', 'Gardens and orchard'],
    ['camp/reception.jpg', 'Reception and lounge'],
    ['camp/jeep.jpg', 'Safari desk'],
];
?>
<section class="lux-hero">
  <div class="hero-slides" data-slides>
    <?php foreach ($slides as $i => [$src, $alt]): ?>
    <div class="hero-slide<?= $i === 0 ? ' is-on' : '' ?>"><?= picture($src, $alt, '', $i === 0) ?></div>
    <?php endforeach; ?>
  </div>
  <?php if (is_file(__DIR__ . '/assets/video/hero.mp4')): $vt = filemtime(__DIR__ . '/assets/video/hero.mp4'); ?>
  <video class="hero-video" data-hero-video muted loop playsinline preload="none" poster="/assets/video/hero-poster.jpg?v=<?= $vt ?>" aria-hidden="true">
    <?php if (is_file(__DIR__ . '/assets/video/hero-mobile.mp4')): ?><source src="/assets/video/hero-mobile.mp4?v=<?= $vt ?>" type="video/mp4" media="(max-width: 760px)"><?php endif; ?>
    <source src="/assets/video/hero.mp4?v=<?= $vt ?>" type="video/mp4">
  </video>
  <button type="button" class="hero-video-toggle" data-video-toggle hidden aria-label="Pause background video"><span aria-hidden="true"></span></button>
  <?php endif; ?>
  <div class="lux-hero-inner">
    <?php $ps = park_status(); ?>
    <p class="live-badge<?= $ps['open'] ? '' : ' closed' ?>" data-live><span class="live-dot" aria-hidden="true"></span><?= e($ps['text']) ?><span class="live-temp" data-temp hidden></span></p>
    <?= stars('hero-stars') ?>
    <h1>Ranthambore Nature Camp</h1>
    <span class="script hero-script" aria-hidden="true">Wild &amp; Peaceful</span>
    <p>A <?= STAR_RATING ?>-star jungle resort, two kilometres from the gates of Ranthambore National Park</p>
  </div>
  <div class="wrap hero-book"><?php booking_bar(); ?></div>
</section>

<section class="section intro has-leaf">
  <div class="wrap intro-grid">
    <div class="framed intro-photo"><?= picture('camp/aerial-sunset.jpg', 'The resort and surrounding farmland from above at sunset') ?></div>
    <div class="intro-text">
      <?= title_block('A resort in a guava orchard', 'Welcome') ?>
      <p class="lede">Set among guava trees on Ranthambore Road, the camp is close enough to the park that your dawn safari begins within minutes of your door.</p>
      <p>Days follow the rhythm of the forest: an early drive into tiger country, a long breakfast, the pool through the heat of the afternoon, and dinner on the lawn under the stars. Air-conditioned Swiss tents, cottage rooms and spacious Family Rooms make the hours in between unhurried.</p>
      <a class="btn btn-forest" href="/about/">Step into our world</a>
    </div>
  </div>
</section>

<section class="stats-band">
  <div class="wrap stats">
    <div><b data-count="2">2</b><span class="unit">km</span><p>to the park's main gate</p></div>
    <div><b data-count="4.7" data-decimals="1">4.7</b><span class="unit">★</span><p>from <?= number_format(GOOGLE_REVIEWS) ?> Google reviews</p></div>
    <div><b data-count="300">300</b><span class="unit">+</span><p>bird species in the reserve</p></div>
    <div><b data-count="1000">1,000</b><span class="unit">yrs</span><p>of history at Ranthambore Fort</p></div>
  </div>
</section>

<section class="section band-dark stays-band" id="rooms">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Comfort among the trees', 'Our Rooms') ?>
      <p>Three ways to stay, each with breakfast included. Send your dates and we'll reply with availability and a quote.</p>
    </div>
    <div class="stay-grid">
      <?php foreach ($ROOMS as $slug => $r): ?>
      <article class="stay-card">
        <a class="stay-img" href="/<?= e($slug) ?>/"><?= picture($r['images'][0], $r['name']) ?></a>
        <div class="stay-body">
          <h3><a href="/<?= e($slug) ?>/"><?= e($r['name']) ?></a></h3>
          <p class="stay-meta"><?= e($r['sleeps']) ?></p>
          <p><?= e($r['short']) ?></p>
          <p class="stay-links"><a class="text-link" href="/<?= e($slug) ?>/">Discover</a><a class="text-link" href="/contact-us/?stay=<?= e($slug) ?>#enquire">Reserve</a></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section offers-home has-leaf">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Stays with the extras arranged', 'Packages') ?>
      <p>Safaris, meals and sightseeing bundled into one easy booking. <a class="text-link" href="/offers/">All offers</a></p>
    </div>
    <div class="pkg-grid">
      <?php foreach (array_slice($PACKAGES, 0, 3, true) as $slug => $p): ?>
      <a class="pkg-mini" href="/offers/#<?= e($slug) ?>">
        <span class="pkg-img framed"><?= picture($p['image'], $p['name']) ?><span class="pkg-tag"><?= e($p['tag']) ?></span></span>
        <span class="stay-meta"><?= e($p['length']) ?></span>
        <h3><?= e($p['name']) ?></h3>
        <p><?= e($p['summary']) ?></p>
        <span class="text-link">View package</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section day has-leaf">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Follow the rhythm of the forest', 'A Day at the Camp') ?>
      <p>Safari times move with the seasons; we set your day around them. <span class="day-hint">Scroll sideways to follow the day.</span></p>
    </div>
  </div>
  <ol class="day-track" data-carousel="day" tabindex="0" aria-label="A day at the camp">
      <li class="day-step">
        <span class="day-img"><?= picture('camp/jeep.jpg', 'Tea and pickup') ?></span>
        <span class="day-mark"><svg class="pug" aria-hidden="true"><use href="#pugmark"/></svg></span>
        <span class="day-time">5:30 am</span>
        <h3>Tea and pickup</h3>
        <p>Hot tea at reception, then the safari vehicle collects you at the door.</p>
      </li>
      <li class="day-step">
        <span class="day-img"><?= picture('places/national-park.jpg', 'Morning safari') ?></span>
        <span class="day-mark"><svg class="pug" aria-hidden="true"><use href="#pugmark"/></svg></span>
        <span class="day-time">6:30 am</span>
        <h3>Morning safari</h3>
        <p>Into the reserve as the gates open, when tigers are most active.</p>
      </li>
      <li class="day-step">
        <span class="day-img"><?= picture('camp/restaurant.jpg', 'Breakfast') ?></span>
        <span class="day-mark"><svg class="pug" aria-hidden="true"><use href="#pugmark"/></svg></span>
        <span class="day-time">10:00 am</span>
        <h3>Breakfast</h3>
        <p>A full breakfast after the drive, in the restaurant or on the lawn.</p>
      </li>
      <li class="day-step">
        <span class="day-img"><?= picture('camp/pool-sunset.jpg', 'Pool or the fort') ?></span>
        <span class="day-mark"><svg class="pug" aria-hidden="true"><use href="#pugmark"/></svg></span>
        <span class="day-time">Noon</span>
        <h3>Pool or the fort</h3>
        <p>Swim, rest in the shade of the guava trees, or climb Ranthambore Fort.</p>
      </li>
      <li class="day-step">
        <span class="day-img"><?= picture('places/jogi-mahal.jpg', 'Afternoon safari') ?></span>
        <span class="day-mark"><svg class="pug" aria-hidden="true"><use href="#pugmark"/></svg></span>
        <span class="day-time">2:30 pm</span>
        <h3>Afternoon safari</h3>
        <p>A second drive into the forest, back around sunset.</p>
      </li>
      <li class="day-step">
        <span class="day-img"><?= picture('camp/bonfire.jpg', 'Bonfire and dinner') ?></span>
        <span class="day-mark"><svg class="pug" aria-hidden="true"><use href="#pugmark"/></svg></span>
        <span class="day-time">7:30 pm</span>
        <h3>Bonfire and dinner</h3>
        <p>Dinner under the stars, and stories of the day around the fire.</p>
      </li>
  </ol>
  <div class="wrap fac-nav"><button type="button" data-car-prev="day" aria-label="Earlier in the day">‹ Earlier</button><span aria-hidden="true">/</span><button type="button" data-car-next="day" aria-label="Later in the day">Later ›</button></div>
</section>

<section class="section dining band-sand">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Tables under the open sky', 'Our Dining') ?>
      <p>Tea before the dawn drive, a generous breakfast when you return, and candlelit dinners by the pool or on the lawn. Stay on breakfast only, or add lunch and dinner.</p>
    </div>
    <div class="dine-grid">
      <figure class="framed"><?= picture('camp/pool-dinner.jpg', 'Candlelit tables beside the pool at night') ?><figcaption>Poolside dinners</figcaption></figure>
      <figure class="framed"><?= picture('camp/restaurant-2.jpg', 'The restaurant dining room') ?><figcaption>The restaurant</figcaption></figure>
    </div>
    <ul class="plan-inline">
      <?php foreach ($MEAL_PLANS as $mp): ?><li><b><?= e($mp['code']) ?></b> <?= e($mp['plan']) ?></li><?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section band-dark experiences has-leaf">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Where every day becomes a story', 'Experiences') ?>
      <p>We arrange permits, vehicles and guides, and time your meals around the drives. <a class="text-link" href="/jungle-safari/">Plan a safari</a></p>
    </div>
    <div class="exp-grid">
      <?php foreach ($experiences as [$slug, $name, $image, $text]): ?>
      <a class="exp-card" href="/<?= e($slug) ?>/">
        <span class="exp-img"><?= picture($image, $name) ?></span>
        <h3><?= e($name) ?></h3>
        <p><?= e($text) ?></p>
        <span class="text-link">Read more</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php wildlife_section('band-sand'); ?>

<section class="section facilities">
  <div class="wrap fac-grid">
    <div class="fac-text">
      <?= title_block('Everything between drives', 'Our Facilities') ?>
      <p>A swimming pool for the hot afternoons, a restaurant that works around your safari times, Wi-Fi, air-conditioning in every room and tent, bonfires on winter nights, and a team that books your drives.</p>
      <div class="fac-nav">
        <button type="button" data-car-prev aria-label="Previous photos">‹ Prev</button>
        <span aria-hidden="true">/</span>
        <button type="button" data-car-next aria-label="Next photos">Next ›</button>
      </div>
    </div>
    <div class="fac-track" data-carousel tabindex="0" aria-label="Photos of the resort facilities">
      <?php foreach ($facilities as $i => [$src, $label]): ?>
      <figure class="fac-item<?= $i % 2 ? ' fac-low' : '' ?>"><?= picture($src, $label) ?><figcaption><?= e($label) ?></figcaption></figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php reviews_section('band-sand'); ?>

<section class="photo-band">
  <?= picture('camp/aerial-night.jpg', 'The resort lit up at night, seen from above') ?>
  <div class="photo-band-text">
    <?= title_block('Frames of wilderness and warmth', 'Our Gallery', 'light') ?>
    <p>Lantern-lit lawns, dusk over the pool, and the quiet of the orchard.</p>
    <a class="btn btn-ghost-light" href="/gallery/">View the gallery</a>
  </div>
</section>

<section class="section location band-sand">
  <div class="wrap loc-grid">
    <div>
      <?= title_block('Finding your way', 'Getting Here') ?>
      <p class="lede"><?= e(ADDRESS) ?></p>
      <dl class="travel">
        <div><dt><?= icon('train') ?> By train</dt><dd>Sawai Madhopur station, about 10 km, on the Delhi–Mumbai line</dd></div>
        <div><dt><?= icon('plane') ?> By air</dt><dd>Jaipur airport, about 3.5 hours by road</dd></div>
        <div><dt><?= icon('car') ?> By road</dt><dd>About 180 km from Jaipur and 380 km from Delhi</dd></div>
      </dl>
      <a class="text-link" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= rawurlencode(MAP_QUERY) ?>" target="_blank" rel="noopener">Get directions</a>
    </div>
    <?php include __DIR__ . '/includes/map.php'; ?>
  </div>
</section>

<?php if ($latest): ?>
<section class="section journal">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Plan your time in Ranthambore', 'Our Journal') ?>
      <p>Guides on seasons, safaris, birds and the fort. <a class="text-link" href="/blog/">All stories</a></p>
    </div>
    <div class="posts">
      <?php foreach ($latest as $p): ?>
      <a class="post-card" href="/<?= e($p['slug']) ?>/">
        <?= picture($p['image'], $p['image_alt'] ?? $p['title']) ?>
        <p class="post-meta"><?= reading_time($p['body']) ?> min read</p>
        <h3><?= e($p['title']) ?></h3>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section reserve-plain">
  <div class="wrap reserve-inner">
    <?= title_block('Reserve your stay', 'Come Stay With Us', 'center') ?>
    <p>Tell us your dates. We'll reply with availability and a quote, usually within a few hours.</p>
    <div class="reserve-actions">
      <a class="btn btn-gold" href="/contact-us/#enquire">Send an enquiry</a>
      <a class="btn btn-forest" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">WhatsApp us</a>
      <a class="reserve-phone" href="<?= e(tel(PHONE_1)) ?>"><?= e(PHONE_1) ?></a>
    </div>
  </div>
</section>
<?php
$today = date('Y-m-d');
foreach ($PACKAGES as $slug => $p) {
    if (!empty($p['popup']) && $today >= ($p['popup_from'] ?? '0000') && $today <= ($p['popup_to'] ?? '9999')): ?>
<div class="offer-pop" data-offer="<?= e($slug) ?>" role="dialog" aria-modal="true" aria-labelledby="offer-title" hidden>
  <div class="offer-box">
    <button class="offer-close" type="button" aria-label="Close offer">×</button>
    <div class="offer-img"><?= picture($p['image'], $p['name']) ?></div>
    <div class="offer-text">
      <span class="script">Special Offer</span>
      <h2 id="offer-title"><?= e($p['name']) ?></h2>
      <p class="stay-meta"><?= e($p['length']) ?>, <?= e($p['dates']) ?></p>
      <p><?= e($p['summary']) ?></p>
      <div class="pkg-actions"><a class="btn btn-gold" href="/offers/#<?= e($slug) ?>">View package</a><a class="btn btn-line" href="/contact-us/?package=<?= e($slug) ?>#enquire">Enquire</a></div>
    </div>
  </div>
</div>
<?php break; endif; } ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
