<?php
require_once __DIR__ . '/includes/functions.php';
$sent = $_SESSION['enquiry_sent'] ?? null;
unset($_SESSION['enquiry_sent']);
$page = ['title' => 'Enquiry received', 'noindex' => true];
include __DIR__ . '/includes/header.php';
?>
<section class="section center-page has-leaf">
  <div class="wrap measure center-text">
    <?php if ($sent && !$sent['ok']): ?>
      <?= title_block("We couldn't send that by email", 'Almost There', 'center', 'h1') ?>
      <p class="lede">Your details are saved, but the email didn't go through. Send the same enquiry on WhatsApp and we'll reply there.</p>
      <p class="hero-actions"><a class="btn btn-wa" href="<?= e($sent['wa']) ?>" target="_blank" rel="noopener">Send on WhatsApp</a>
      <a class="btn btn-line" href="<?= e(tel(PHONE_1)) ?>">Call <?= e(PHONE_1) ?></a></p>
    <?php else: ?>
      <?= title_block('Thank you' . ($sent ? ', ' . strtok($sent['name'], ' ') : ''), 'With Gratitude', 'center', 'h1') ?>
      <p class="lede">We've received your enquiry and will reply with availability and a quote, usually within a few hours. For a faster answer, message us on WhatsApp.</p>
      <p class="hero-actions">
        <?php if ($sent): ?><a class="btn btn-wa" href="<?= e($sent['wa']) ?>" target="_blank" rel="noopener">Also send on WhatsApp</a><?php endif; ?>
        <a class="btn btn-line" href="/">Back to the home page</a>
      </p>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
