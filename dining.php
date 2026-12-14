<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Dining at the Resort',
    'description' => 'Rajasthani home-style cooking, buffets, our signature Lal Maas, Jain meals on request, and candlelit dinners by the pool at Ranthambore Nature Camp.',
    'image' => 'camp/pool-dinner.jpg',
];
include __DIR__ . '/includes/header.php';
page_banner('camp/pool-dinner.jpg', 'Tables under the open sky', 'Our Dining', 'Home-style Rajasthani cooking, timed around your safaris and served by the pool, on the lawn or in the restaurant.', ['Dining' => '']);
?>
<section class="section has-leaf">
  <div class="wrap split">
    <div>
      <?= title_block('Food from our kitchen', 'The Restaurant') ?>
      <p class="lede">Our kitchen cooks the way Rajasthani homes do: generous, fresh and full of flavour, with Indian, Rajasthani and Chinese dishes and a varied buffet.</p>
      <p>The dish guests ask about most is our <strong>Lal Maas</strong>, the fiery Rajasthani mutton curry slow-cooked with red chillies. Vegetarian guests have plenty of choice, and we prepare <strong>Jain meals</strong> on request.</p>
      <p>Safaris set the timing. There's tea before the dawn drive, a full breakfast when you get back, and dinner after the evening drive.</p>
    </div>
    <div class="framed"><?= picture('camp/restaurant.jpg', 'The restaurant at Ranthambore Nature Camp') ?></div>
  </div>
</section>

<section class="section band-dark">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Where to dine', 'Settings') ?>
      <p>Choose your table to suit the evening.</p>
    </div>
    <div class="exp-grid">
      <div class="exp-card"><span class="exp-img"><?= picture('camp/restaurant-2.jpg', 'Restaurant dining room') ?></span><h3>The restaurant</h3><p>Breakfast, lunch and dinner, buffet or à la carte.</p></div>
      <div class="exp-card"><span class="exp-img"><?= picture('camp/pool-dinner-2.jpg', 'Candlelit table by the pool') ?></span><h3>By the pool</h3><p>Candlelit tables beside the lit pool on clear nights.</p></div>
      <div class="exp-card"><span class="exp-img"><?= picture('camp/lawn-dinner.jpg', 'Dinner tables on the lawn') ?></span><h3>On the lawn</h3><p>Dinner under the stars, and bonfires in the winter months.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap two-col">
    <div>
      <?= title_block('With your stay', 'Meal Plans') ?>
      <p>Every stay includes breakfast. Add meals when you book:</p>
      <ul class="plan-list">
        <?php foreach ($MEAL_PLANS as $mp): ?><li><b><?= e($mp['code']) ?></b><?= e($mp['plan']) ?></li><?php endforeach; ?>
      </ul>
    </div>
    <div>
      <?= title_block('Tell us in advance', 'Special Requests') ?>
      <ul class="ticks">
        <li>Jain and vegetarian meals</li>
        <li>Packed breakfast for early safaris</li>
        <li>Birthday and anniversary dinners</li>
        <li>Children's meals</li>
      </ul>
      <p class="muted" style="margin-top:1rem">Mention requests in your enquiry or on WhatsApp.</p>
    </div>
  </div>
</section>
<?php reviews_section('band-sand'); ?>
<?php cta_band(); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
