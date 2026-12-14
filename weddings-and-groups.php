<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Weddings, Celebrations and Group Stays in Ranthambore',
    'description' => 'Host a wedding function, birthday, anniversary, family reunion, corporate offsite or school group at Ranthambore Nature Camp, with lawns, a pool and safaris arranged.',
    'image' => 'camp/lawn-dinner.jpg',
];
include __DIR__ . '/includes/header.php';
page_banner('camp/aerial-night.jpg', 'Celebrations in the wild', 'Weddings & Groups', 'Lantern-lit lawns, dinners by the pool and safaris for the whole party.', ['Experiences' => '/experiences/', 'Weddings and Groups' => '']);
$types = [
    ['Wedding functions', 'Mehendi, sangeet, haldi or an intimate wedding dinner on the lawns, with the forest close by.'],
    ['Birthdays and anniversaries', 'A private dinner by the pool, a bonfire evening, or a weekend with family and friends.'],
    ['Family reunions', 'Family Rooms and Swiss tents together, shared meals and safaris for every generation.'],
    ['Corporate offsites', 'A change of scene for small teams: open lawns, Wi-Fi and safaris to bond over.'],
    ['School and college groups', 'Nature trips with canter safaris, the fort and the Chambal, planned with the teachers.'],
    ['Photographers and birders', 'Small groups on specialist trips, with private jeeps and early meals.'],
];
?>
<section class="section has-leaf">
  <div class="wrap split">
    <div class="framed"><?= picture('camp/lawn-dinner.jpg', 'Tables set for dinner on the lawn at dusk') ?></div>
    <div>
      <?= title_block('Gather here', 'Celebrations') ?>
      <p class="lede">Our lawns, poolside and restaurant can be set up for celebrations of every size that suits a small resort, with Rajasthani food, music and the jungle on the doorstep.</p>
      <p>We help with stays, menus, décor contacts, music and safaris for guests, so you can enjoy the occasion. Tell us the date, the type of event and how many guests, and we'll suggest what works.</p>
      <a class="btn btn-gold" href="/contact-us/?event=group#enquire">Plan your event</a>
    </div>
  </div>
</section>

<section class="section band-dark">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Occasions we host', 'For Every Group') ?>
      <p>Send us your plans and we'll put together stays and a programme.</p>
    </div>
    <ul class="feature-cols three">
      <?php foreach ($types as [$t, $d]): ?><li><h3><?= e($t) ?></h3><p><?= e($d) ?></p></li><?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('The setting', 'Spaces') ?>
      <p><a class="text-link" href="/gallery/">See the gallery</a></p>
    </div>
    <div class="strip">
      <a href="<?= e(img('camp/aerial-night.jpg')) ?>" data-lightbox><?= picture('camp/aerial-night.jpg', 'The resort lit up at night') ?></a>
      <a href="<?= e(img('camp/bonfire.jpg')) ?>" data-lightbox><?= picture('camp/bonfire.jpg', 'Bonfire with folk musicians on the lawn') ?></a>
      <a href="<?= e(img('camp/pool-dinner.jpg')) ?>" data-lightbox><?= picture('camp/pool-dinner.jpg', 'Candlelit tables by the pool') ?></a>
      <a href="<?= e(img('camp/lawn.jpg')) ?>" data-lightbox><?= picture('camp/lawn.jpg', 'The lawn') ?></a>
      <a href="<?= e(img('camp/restaurant-3.jpg')) ?>" data-lightbox><?= picture('camp/restaurant-3.jpg', 'The restaurant') ?></a>
    </div>
  </div>
</section>
<?php cta_band('Tell us about your event', 'Celebrate With Us'); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
