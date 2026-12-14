<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Ranthambore Jungle Safari: Jeep and Canter Booking',
    'description' => 'Book your Ranthambore jungle safari with your stay. Jeep or canter, morning or afternoon, permits and pickups arranged from our 3-star resort 2 km from the main gate.',
    'image' => 'camp/jeep.jpg',
];
include __DIR__ . '/includes/header.php';
page_banner(is_file(__DIR__ . '/assets/images/wildlife/06-a-sighting-on-safari.jpg') ? 'wildlife/06-a-sighting-on-safari.jpg' : 'camp/jeep.jpg', 'Jungle safari in Ranthambore', 'Into the Wild', 'Open jeeps and canters into the tiger reserve, twice a day. We book the permits, and the vehicle picks you up at the resort.', ['Experiences' => '', 'Jungle Safari' => '']);
?>
<section class="section has-leaf">
  <div class="wrap split" style="align-items:start">
    <div class="prose">
      <?= title_block('Tiger country', 'The Safari') ?>
      <p class="lede">Ranthambore is one of the best places in India to see a wild tiger in daylight. It is also home to leopards, sloth bears, striped hyenas, crocodiles in the lakes and more than 300 kinds of birds.</p>
      <p>Safaris run in two slots each day, early morning and afternoon, and last around three to three and a half hours. The reserve is divided into zones, and each permit is for one zone in one slot. Gate times move with the seasons, so we confirm your exact pickup time when the permit is issued.</p>
      <h3>Jeep or canter?</h3>
      <p>A <strong>jeep</strong> (open Gypsy) seats six. It is quieter, sits lower and can stop when you want, which matters for photography and birding. A <strong>canter</strong> is an open truck seating twenty. It costs roughly half per seat and is easier to get at short notice. Both use the same tracks and the same guides, so your chance of seeing a tiger is the same.</p>
      <p>If the budget sits in between, mix them: a canter for one drive and a jeep for another. <a href="/jeep-vs-canter-safari-in-ranthambore-which-should-you-actually-book/">Read our full jeep vs canter guide</a>.</p>
      <h3>How booking works with us</h3>
      <ul>
        <li>Send us your dates, the number of drives and your vehicle preference.</li>
        <li>We apply for permits on the official Rajasthan forest department system as soon as you confirm.</li>
        <li>Every guest needs the original photo ID used for the permit on each drive.</li>
        <li>The vehicle collects you from the resort. Being 2 km from the main gate, you are among the first in.</li>
      </ul>
      <p class="note">Book more than one drive. A single safari is a lottery in any month; two or three drives across different zones change the odds a great deal.</p>
    </div>
    <aside class="booking-card">
      <h2>Quick facts</h2>
      <dl class="facts-list">
        <div><dt>Season</dt><dd>1 October to 30 June. Core zones close for the monsoon, July to September.</dd></div>
        <div><dt>Slots</dt><dd>Morning and afternoon, about 3 to 3.5 hours each</dd></div>
        <div><dt>Vehicles</dt><dd>Jeep, 6 seats. Canter, 20 seats.</dd></div>
        <div><dt>You need</dt><dd>Original photo ID, warm layers in winter, water and a hat in summer</dd></div>
      </dl>
      <a class="btn btn-gold block" href="/contact-us/#enquire">Ask about safaris</a>
    </aside>
  </div>
</section>

<section class="section band-dark">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Respect the forest', 'Park Rules') ?>
      <p>These are the forest department's rules. Guides enforce them, and breaking them can end your drive.</p>
    </div>
    <div class="two-col">
      <div>
        <h3>Please do</h3>
        <ul class="ticks">
          <li>Carry a valid permit and the original photo ID used to book it</li>
          <li>Be ready on time; gate times are strict</li>
          <li>Keep quiet and keep a safe distance from animals</li>
          <li>Wear clothes in muted, forest colours</li>
          <li>Take photographs without disturbing wildlife</li>
          <li>Stay on the route and within the time allowed</li>
          <li>Respect temples and holy sites inside the reserve</li>
        </ul>
      </div>
      <div>
        <h3>Please don't</h3>
        <ul class="crosses">
          <li>Get out of the vehicle</li>
          <li>Feed, tease or call out to animals</li>
          <li>Litter or carry plastic bags</li>
          <li>Smoke, drink or light any fire</li>
          <li>Use the horn, spotlights or play music</li>
          <li>Take plants, seeds or cuttings</li>
          <li>Bring pets, weapons or explosives</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('When to come', 'The Seasons') ?>
      <p>The park is open from October to June. Each part of the season has its own character. <a class="text-link" href="/ranthambore-reopens-the-best-time-to-visit-season-by-season-2026-guide/">Season guide</a></p>
    </div>
    <div class="season" style="margin-top:0">
      <div class="season-months" role="img" aria-label="Park calendar: October to February mild, March and April good sightings, May and June hot with the best sightings, July to September closed for the monsoon.">
        <?php $cal = ['Jan' => 'peak', 'Feb' => 'peak', 'Mar' => 'mild', 'Apr' => 'mild', 'May' => 'hot', 'Jun' => 'hot', 'Jul' => 'closed', 'Aug' => 'closed', 'Sep' => 'closed', 'Oct' => 'mild', 'Nov' => 'mild', 'Dec' => 'peak'];
        foreach ($cal as $m => $c): ?><div class="m-<?= $c ?>"><?= $m ?></div><?php endforeach; ?>
      </div>
      <p class="season-key">
        <span class="k-mild">Green forest or good sightings</span>
        <span class="k-peak">Cold mornings, busiest season</span>
        <span class="k-hot">Very hot, best tiger sightings</span>
        <span class="k-closed">Core zones closed for monsoon</span>
      </p>
    </div>
  </div>
</section>

<?php wildlife_section(); ?>

<section class="section band-sand">
  <div class="wrap two-col">
    <div>
      <?= title_block('Life in the reserve', 'Flora & Fauna') ?>
      <p>Ranthambore is dry deciduous forest of around 300 plant species, dominated by dhok, with babul, tamarind, jamun, kadam, khair, mahua and neem. Lakes such as Padam Talao, Rajbagh and Malik Talao hold water through the dry months.</p>
      <p>Besides tigers you may see leopards, striped hyenas, sloth bears, jackals, jungle cats, sambar, chital, nilgai, chinkara, wild boar, langurs, mugger crocodiles and monitor lizards. For birds, see our <a href="/beyond-tigers-a-birdwatchers-guide-to-ranthambores-wildlife/">birdwatcher's guide</a>.</p>
    </div>
    <div>
      <?= title_block('Finding your way', 'Getting Here') ?>
      <dl class="travel">
        <div><dt><?= icon('train') ?> By train</dt><dd>Sawai Madhopur station is about 10 km from the park, with trains from Delhi, Jaipur and Mumbai.</dd></div>
        <div><dt><?= icon('plane') ?> By air</dt><dd>Jaipur is the nearest airport, about 3.5 hours by road.</dd></div>
        <div><dt><?= icon('car') ?> By road</dt><dd>Jaipur about 180 km, Delhi about 380 km, Udaipur about 390 km.</dd></div>
      </dl>
      <p>Ask us about transfers from the station or airport when you book.</p>
    </div>
  </div>
</section>
<?php cta_band('Plan your drives with us', 'Book a Safari'); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
