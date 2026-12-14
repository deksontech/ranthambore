<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Privacy Policy',
    'description' => 'How Ranthambore Nature Camp Resort collects, uses and protects the personal information you share through this website.',
];
include __DIR__ . '/includes/header.php';
$updated = '8 December 2026';
page_banner('camp/garden-path.jpg', 'Privacy policy', 'Your Privacy', 'Last updated ' . $updated, ['Privacy Policy' => '']);
?>
<section class="section">
  <div class="wrap">
    <div class="prose">
      <p class="lede">This policy explains what information Ranthambore Nature Camp Resort ("we", "us") collects through ranthamborenaturecamp.com, why, and how you can control it.</p>

      <h2>What we collect</h2>
      <ul>
        <li><strong>Enquiry details you send us:</strong> your name, phone or WhatsApp number, email address (optional), travel dates, number of guests, room preference, and anything you write in the message box.</li>
        <li><strong>Messages and calls:</strong> if you contact us on WhatsApp, by phone or by email, we keep that conversation to handle your booking.</li>
        <li><strong>Website usage:</strong> if analytics is switched on, basic information such as pages visited, device type and approximate location, collected through cookies by Google Analytics and Meta (Facebook).</li>
      </ul>

      <h2>How we use it</h2>
      <ul>
        <li>To reply to your enquiry with availability and a quote.</li>
        <li>To arrange your stay, safari permits and transfers.</li>
        <li>To understand how visitors use the website and improve it.</li>
      </ul>
      <p>We do not sell your information. We do not send marketing messages unless you ask us to.</p>

      <h2>Who we share it with</h2>
      <ul>
        <li><strong>Forest department:</strong> safari permits require the name and photo ID details of each guest, as set by the Rajasthan forest department.</li>
        <li><strong>Service providers:</strong> our email and website hosting providers, and WhatsApp when you choose to message us there.</li>
        <li><strong>Analytics providers:</strong> Google and Meta, if analytics is switched on.</li>
        <li><strong>Authorities:</strong> where the law requires it, for example guest registration rules for hotels in India.</li>
      </ul>

      <h2>How long we keep it</h2>
      <p>We keep enquiry and booking details for as long as we need them to handle your stay and meet our legal and accounting obligations, and then delete them.</p>

      <h2>Your rights</h2>
      <p>You can ask us to show, correct or delete the personal information we hold about you, or withdraw your consent, under India's Digital Personal Data Protection Act, 2023. Write to <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a> or call <a href="<?= e(tel(PHONE_1)) ?>"><?= e(PHONE_1) ?></a>.</p>

      <h2>Cookies</h2>
      <p>The website uses a session cookie so the enquiry form works securely. If analytics is switched on, Google Analytics and Meta Pixel set cookies to measure visits. You can block or delete cookies in your browser settings.</p>

      <h2>Contact</h2>
      <p>Ranthambore Nature Camp Resort, <?= e(ADDRESS) ?>.<br>Email <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>, phone <a href="<?= e(tel(PHONE_1)) ?>"><?= e(PHONE_1) ?></a>.</p>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
