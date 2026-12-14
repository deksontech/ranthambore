<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Ranthambore Safari Packages and Offers',
    'description' => 'Ranthambore stay and safari packages at Ranthambore Nature Camp, a ' . STAR_RATING . '-star resort 2 km from the park gate: New Year, Safari Escape, Tiger Trail and Family Getaway.',
    'image' => 'camp/bonfire.jpg',
];
include __DIR__ . '/includes/header.php';
page_banner('camp/bonfire.jpg', 'Packages and offers', 'Special Stays', 'Stays with safaris, meals and the extras already arranged. Tell us your dates and we\'ll send a quote.', ['Offers' => '']);
?>
<section class="section has-leaf">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Choose your escape', 'Our Packages') ?>
      <p>Every package can be adjusted: more nights, a different room, jeep instead of canter. Ask us and we'll tailor it.</p>
    </div>
    <div class="pkg-list">
      <?php foreach ($PACKAGES as $slug => $p) echo package_card($slug, $p); ?>
    </div>
  </div>
</section>

<section class="section band-sand">
  <div class="wrap two-col">
    <div>
      <?= title_block('Good to know', 'Package Notes') ?>
      <ul class="ticks">
        <li>Packages are for 2 adults unless stated; extra guests can be added.</li>
        <li>Safari permits are issued by the forest department and are non-refundable once booked.</li>
        <li>Zones are allocated by the forest department; we request your preferred zones.</li>
        <li>GST is charged as applicable.</li>
      </ul>
    </div>
    <div>
      <?= title_block('Booking directly', 'Why Book With Us') ?>
      <ul class="ticks">
        <li>Talk to the team who will host you, not a call centre</li>
        <li>Safari permits booked together with your room</li>
        <li>Flexible packages for families and groups</li>
        <li>Quick replies on WhatsApp</li>
      </ul>
    </div>
  </div>
</section>
<?php cta_band('Make it yours', 'Plan Your Stay'); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
