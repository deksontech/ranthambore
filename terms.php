<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Booking Terms and Cancellation Policy',
    'description' => 'Booking terms, payment, cancellation and safari permit policy at Ranthambore Nature Camp Resort.',
];
include __DIR__ . '/includes/header.php';
page_banner('camp/cottages-dusk.jpg', 'Booking terms and cancellation', 'Terms', 'Please read these before confirming your stay.', ['Terms' => '']);
?>
<section class="section">
  <div class="wrap two-col" style="align-items:start">
    <div class="prose">
      <?= title_block('Your stay', 'Policies') ?>
      <dl>
        <?php foreach ($POLICIES as $k => $v): ?>
        <div class="policy"><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>
    <div class="prose">
      <?= title_block('Bookings', 'Good to Know') ?>
      <h3>Confirming a booking</h3>
      <p>A booking is confirmed once we receive the advance and send you a written confirmation by WhatsApp or email. Quotes are valid for the dates they are given for and may change until the booking is confirmed.</p>
      <h3>Safari permits</h3>
      <p>Jungle safari permits are issued by the Rajasthan forest department in the names and ID numbers you give us. Zones and vehicles are allocated by the department. Permits are non-refundable once issued, and the department's rules apply to changes and cancellations.</p>
      <h3>Park closures</h3>
      <p>The core zones close from July to September, and the department may close zones at short notice. If a safari is cancelled by the department, we will pass on any refund the department gives.</p>
      <h3>At the resort</h3>
      <p>Please look after the resort's property and respect other guests and the natural surroundings. Guests are responsible for any damage they cause.</p>
      <p class="note">Questions about these terms? Write to <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a> or WhatsApp us before you book.</p>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
