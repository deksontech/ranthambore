<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Chambal River Safari from Ranthambore',
    'description' => 'A boat safari on the Chambal river for gharial, mugger crocodiles, Gangetic river dolphins and river birds, arranged from Ranthambore Nature Camp.',
    'image' => 'places/chambal.jpg',
];
include __DIR__ . '/includes/header.php';
page_banner('places/chambal.jpg', 'Chambal river safari', 'On the River', 'Trade the jeep for a boat for half a day, and meet the gharial in one of its last strongholds.', ['Experiences' => '', 'Chambal Safari' => '']);
?>
<section class="section has-leaf">
  <div class="wrap split">
    <div class="framed"><?= picture('places/chambal-2.jpg', 'Riverbank along the Chambal') ?></div>
    <div>
      <?= title_block('A different wilderness', 'The River') ?>
      <p class="lede">The Chambal runs through deep ravines carved between the Vindhya and Aravalli hills. Its long stretch through the National Chambal Sanctuary is protected for the animals that need clean, fast-flowing water.</p>
      <p>Boats are small, holding up to six people, and a trip lasts around two to three hours with a guide who points out wildlife and explains the river. Visitors stay in the boat, keep noise down and leave nothing behind.</p>
      <p>We arrange the boat and the transfer from the resort, and fit the trip around your park drives. Many guests use it in place of a third jungle safari.</p>
    </div>
  </div>
</section>

<section class="section band-dark">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('What you can see', 'River Life') ?>
      <p>Best from October to March, when the weather is mild and the winter birds are on the river.</p>
    </div>
    <ul class="feature-cols">
      <li><h3>Gharial</h3><p>The slender-snouted crocodile found almost nowhere else. It is critically endangered, and the Chambal holds most of the wild population.</p></li>
      <li><h3>Mugger crocodiles</h3><p>Broad-snouted crocodiles basking on the sandbanks in the morning sun.</p></li>
      <li><h3>River dolphins</h3><p>The endangered Gangetic river dolphin surfaces in the deeper pools, if you're lucky.</p></li>
      <li><h3>River birds</h3><p>Indian skimmers, terns, great thick-knees and river lapwings, especially from November to March.</p></li>
    </ul>
  </div>
</section>

<section class="section">
  <div class="wrap split">
    <div>
      <?= title_block('Add it to your stay', 'Plan a Visit') ?>
      <p class="lede">The river is a drive from the resort, so the Chambal takes up most of a morning or afternoon.</p>
      <p>Tell us your dates and we'll confirm timings and the current price, and suggest the best day around your jungle drives.</p>
      <div class="hero-actions">
        <a class="btn btn-gold" href="/contact-us/#enquire">Ask about Chambal</a>
        <a class="btn btn-wa" href="<?= e(wa_link('Hello, I would like to add a Chambal safari to my stay at ' . SITE_NAME . '.')) ?>" target="_blank" rel="noopener">WhatsApp us</a>
      </div>
    </div>
    <div class="framed"><?= picture('places/chambal.jpg', 'The Chambal river between sandbanks') ?></div>
  </div>
</section>
<?php cta_band(); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
