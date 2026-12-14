<?php
require_once __DIR__ . '/includes/functions.php';
http_response_code(404);
$page = ['title' => 'Page not found', 'noindex' => true];
include __DIR__ . '/includes/header.php';
?>
<section class="section center-page has-leaf">
  <div class="wrap measure center-text">
    <?= title_block("This page isn't here", 'Lost in the Wild', 'center', 'h1') ?>
    <p class="lede">The page may have moved when we rebuilt the site. These are the pages most people look for:</p>
    <ul class="ticks" style="max-width:26rem;margin:0 auto;text-align:left">
      <li><a href="/#rooms">Rooms/a></li>
      <li><a href="/jungle-safari/">Jungle safari</a></li>
      <li><a href="/blog/">Travel guides</a></li>
      <li><a href="/contact-us/">Contact and booking</a></li>
    </ul>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
