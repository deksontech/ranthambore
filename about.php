<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'About the Resort',
    'description' => 'Ranthambore Nature Camp is a ' . STAR_RATING . '-star resort of cottage rooms and AC Swiss tents in a guava orchard in Khilchipur, 2 km from the Ranthambore National Park main gate.',
    'image' => 'camp/aerial-sunset.jpg',
];
include __DIR__ . '/includes/header.php';
page_banner('camp/aerial-sunset.jpg', 'A nature camp in a guava orchard', 'Our Story', 'Two kilometres from the main gate of Ranthambore National Park, in the village of Khilchipur.', ['About' => '']);
?>
<section class="section has-leaf">
  <div class="wrap split">
    <div class="prose">
      <?= title_block('Close to the forest', 'Who We Are') ?>
      <p class="lede">Ranthambore Nature Camp is a <?= STAR_RATING ?>-star resort of cottage rooms and air-conditioned Swiss tents, built among the guava trees on Ranthambore Road.</p>
      <p>We chose the spot for its closeness to the forest. Safari vehicles leave before sunrise, and from here the drive to the main gate takes minutes. When you come back dusty and hungry, breakfast and the pool are waiting.</p>
      <p>The orchard is a working one. It brings birds, butterflies and the odd mongoose right up to the verandahs, and it keeps the resort quiet and green even in the dry months.</p>
      <p>Most of our team are from the villages around the park. They know the forest, the guides and the roads, and they will help you plan drives, a day on the Chambal or a visit to the fort.</p>
    </div>
    <div class="framed"><?= picture('camp/verandah.jpg', 'A cottage verandah with plants and seating') ?></div>
  </div>
</section>

<section class="section band-dark">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Everything between drives', 'At the Resort') ?>
      <p>Comfort without the formality of a city hotel.</p>
    </div>
    <ul class="amen-list amen-list-dark">
      <li><?= icon('bed') ?>Swiss tents, Deluxe and Family Rooms</li>
      <li><?= icon('ac') ?>Air-conditioning in every room and tent</li>
      <li><?= icon('pool') ?>Swimming pool</li>
      <li><?= icon('dining') ?>Restaurant and lawn dining</li>
      <li><?= icon('wifi') ?>Wi-Fi</li>
      <li><?= icon('fire') ?>Winter bonfires</li>
      <li><?= icon('jeep') ?>Safari permits and vehicles booked for you</li>
      <li><?= icon('boat') ?>Chambal trips and sightseeing arranged</li>
    </ul>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Around the resort', 'Moments') ?>
      <p><a class="text-link" href="/gallery/">View the full gallery</a></p>
    </div>
    <div class="strip">
      <a href="<?= e(img('camp/aerial-night.jpg')) ?>" data-lightbox><?= picture('camp/aerial-night.jpg', 'The resort lit up at night, seen from above') ?></a>
      <a href="<?= e(img('camp/restaurant-2.jpg')) ?>" data-lightbox><?= picture('camp/restaurant-2.jpg', 'Restaurant dining room') ?></a>
      <a href="<?= e(img('camp/pool-sunset.jpg')) ?>" data-lightbox><?= picture('camp/pool-sunset.jpg', 'The pool at sunset') ?></a>
      <a href="<?= e(img('camp/reception.jpg')) ?>" data-lightbox><?= picture('camp/reception.jpg', 'Reception and lounge') ?></a>
      <a href="<?= e(img('camp/lawn-sunset.jpg')) ?>" data-lightbox><?= picture('camp/lawn-sunset.jpg', 'The lawn at sunset') ?></a>
    </div>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
