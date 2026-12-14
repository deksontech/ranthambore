<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Contact and Booking Enquiries',
    'description' => 'Check availability at Ranthambore Nature Camp, a ' . STAR_RATING . '-star resort in Ranthambore. Call or WhatsApp ' . PHONE_1 . ', email ' . SITE_EMAIL . ', or send your dates through the enquiry form.',
];
include __DIR__ . '/includes/header.php';
?>
<?php page_banner('camp/cottages-dusk.jpg', 'Book your stay', 'Get in Touch', 'Send us your dates and we\'ll reply with availability, a quote for your room and meal plan, and safari options, usually within a few hours.', ['Contact' => '']); ?>

<section class="section has-leaf">
  <div class="wrap enquire-split">
    <div>
      <?= title_block('Talk to us', 'Reach Out') ?>
      <p>The quickest way to reach us is WhatsApp. We're happy to take calls too.</p>
      <ul class="contact-lines on-light">
        <li><span>Call or WhatsApp</span><a href="<?= e(tel(PHONE_1)) ?>"><?= e(PHONE_1) ?></a></li>
        <li><span>Also on</span><a href="<?= e(tel(PHONE_2)) ?>"><?= e(PHONE_2) ?></a></li>
        <li><span>Email</span><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></li>
        <li><span>Address</span><?= e(ADDRESS) ?></li>
      </ul>
      <p style="margin-top:1.5rem"><a class="btn btn-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></p>
    </div>
    <?php booking_form(); ?>
  </div>
</section>

<section class="section-tight" style="padding-top:0">
  <div class="wrap">
    <?= title_block('Finding us', 'Getting Here') ?>
    <p class="measure">We're on Ranthambore Road in Khilchipur, 2 km before the national park's main gate and about 10 km from Sawai Madhopur railway station.</p>
    <div class="framed"><iframe class="map" title="Map showing Ranthambore Nature Camp Resort" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
      src="https://www.google.com/maps?q=<?= rawurlencode(MAP_QUERY) ?>&amp;output=embed"></iframe></div>
    <p style="margin-top:1rem"><a href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= rawurlencode(MAP_QUERY) ?>" target="_blank" rel="noopener">Get directions in Google Maps</a></p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
