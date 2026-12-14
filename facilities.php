<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Resort Facilities',
    'description' => 'Facilities at Ranthambore Nature Camp, a ' . STAR_RATING . '-star resort: swimming pool, restaurant, air-conditioned rooms and Swiss tents, Wi-Fi, parking, lawns, bonfires and safari booking.',
    'image' => 'camp/pool-sunset.jpg',
];
include __DIR__ . '/includes/header.php';
page_banner('camp/pool-sunset.jpg', 'Comfort in rhythm with the land', 'Our Facilities', 'Everything you need between drives, without the formality of a city hotel.', ['About' => '/about/', 'Facilities' => '']);
$facilities = [
    ['pool', 'Swimming pool', 'camp/pool-sunset.jpg', 'A clean, well-kept pool for the hot afternoons between safaris, lit up in the evenings.'],
    ['dining', 'Restaurant', 'camp/restaurant.jpg', 'Rajasthani and Indian home-style cooking, buffets and our signature Lal Maas.'],
    ['leaf', 'Lawns and gardens', 'camp/garden-path.jpg', 'Green lawns and garden paths among the guava trees, for slow mornings and dinners outdoors.'],
    ['fire', 'Bonfire evenings', 'camp/bonfire.jpg', 'Winter nights around the fire, sometimes with local folk musicians.'],
    ['jeep', 'Safari desk', 'camp/jeep.jpg', 'We book jungle safari permits, jeeps and canters, and the Chambal boat trip.'],
    ['door', 'Reception and lounge', 'camp/reception.jpg', 'A team on hand to help with drives, transfers and local advice.'],
];
?>
<section class="section has-leaf">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('At the resort', 'Facilities') ?>
      <p>A small, green resort with the comforts of a <?= STAR_RATING ?>-star stay.</p>
    </div>
    <div class="fac-cards">
      <?php foreach ($facilities as [$ic, $name, $img, $text]): ?>
      <article class="fac-card">
        <div class="framed"><?= picture($img, $name) ?></div>
        <h3><?= icon($ic) ?> <?= e($name) ?></h3>
        <p><?= e($text) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section band-dark">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Also included', 'Amenities') ?>
      <p>Available to every guest.</p>
    </div>
    <ul class="amen-list amen-list-dark">
      <li><?= icon('ac') ?>Air-conditioning in every room and tent</li>
      <li><?= icon('wifi') ?>Wi-Fi</li>
      <li><?= icon('bath') ?>Attached bathrooms with hot water</li>
      <li><?= icon('car') ?>Parking on site</li>
      <li><?= icon('boat') ?>Chambal trips and sightseeing arranged</li>
      <li><?= icon('train') ?>Help with trains and transfers</li>
    </ul>
  </div>
</section>
<?php reviews_section(); ?>
<?php cta_band(); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
