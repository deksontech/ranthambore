<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Experiences in Ranthambore',
    'description' => 'Jungle safaris, Chambal river boat trips, Ranthambore Fort, village camel-cart rides and evenings by the bonfire, arranged by Ranthambore Nature Camp.',
    'image' => 'camp/jeep.jpg',
];
include __DIR__ . '/includes/header.php';
page_banner('camp/aerial-sunset.jpg', 'Where every day becomes a story', 'Experiences', 'From dawn drives into tiger country to quiet evenings by the fire, we arrange it all around your stay.', ['Experiences' => '']);
$items = [
    ['/jungle-safari/', 'Jungle safari', 'camp/jeep.jpg', 'Twice a day, open jeeps and canters leave for the tiger reserve. We book your permits and zones, and the vehicle collects you at the door.'],
    ['/chambal-safari/', 'Chambal river safari', 'places/chambal.jpg', 'A boat trip among gharials, mugger crocodiles, river dolphins and skimmers. A quieter, stranger world than the forest.'],
    ['/sightseeing/', 'Ranthambore Fort', 'places/fort.jpg', 'Climb the thousand-year-old hill fort, part of a UNESCO World Heritage listing, to Trinetra Ganesh Temple.'],
    ['/sightseeing/', 'Village by camel cart', 'places/camel-cart.jpg', 'A slow ride through the farms and villages around Khilchipur.'],
    ['/dining/', 'Evenings at the resort', 'camp/bonfire.jpg', 'Dinner on the lawn, folk music on some evenings, and bonfires through the winter.'],
    ['/weddings-and-groups/', 'Celebrations and groups', 'camp/lawn-dinner.jpg', 'Birthdays, anniversaries, family functions and group trips on our lawns.'],
];
?>
<section class="section has-leaf">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Things to do', 'Discover') ?>
      <p>Tell us what interests you when you enquire, and we'll plan it around your safari slots.</p>
    </div>
    <div class="places">
      <?php foreach ($items as [$href, $name, $img, $text]): ?>
      <article class="place">
        <div class="framed"><?= picture($img, $name) ?></div>
        <div>
          <h2 class="place-title"><?= e($name) ?></h2>
          <p><?= e($text) ?></p>
          <p><a class="text-link" href="<?= e($href) ?>">Read more</a></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php wildlife_section('band-sand'); ?>
<?php cta_band('Plan your days', 'Ask Us'); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
