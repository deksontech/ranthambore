</main>
<?php include __DIR__ . '/skyline.php'; ?>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-about">
      <p class="footer-brand">Ranthambore Nature Camp</p>
      <p><?= stars() ?></p>
      <p>A <?= STAR_RATING ?>-star resort with cottage rooms and AC Swiss tents in a guava orchard, 2 km from the main gate of Ranthambore National Park.</p>
      <p class="footer-social">
        <?php if (FACEBOOK): ?><a href="<?= e(FACEBOOK) ?>" rel="noopener" target="_blank">Facebook</a><?php endif; ?>
        <?php if (INSTAGRAM): ?><a href="<?= e(INSTAGRAM) ?>" rel="noopener" target="_blank">Instagram</a><?php endif; ?>
        <a href="<?= e(wa_link()) ?>" rel="noopener" target="_blank">WhatsApp</a>
      </p>
    </div>
    <div>
      <p class="footer-head">Find us</p>
      <address><?= e(ADDRESS) ?></address>
      <p><a href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode(MAP_QUERY) ?>" rel="noopener" target="_blank">Open in Google Maps</a></p>
    </div>
    <div>
      <p class="footer-head">Talk to us</p>
      <p><a href="<?= e(tel(PHONE_1)) ?>"><?= e(PHONE_1) ?></a><br><a href="<?= e(tel(PHONE_2)) ?>"><?= e(PHONE_2) ?></a></p>
      <p><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
    </div>
    <div>
      <p class="footer-head">Explore</p>
      <ul class="footer-links">
        <li><a href="/ac-swiss-camp/">AC Swiss Camp</a></li>
        <li><a href="/deluxe-room/">Deluxe Room</a></li>
        <li><a href="/family-room/">Family Room</a></li>
        <li><a href="/jungle-safari/">Jungle Safari</a></li>
        <li><a href="/chambal-safari/">Chambal Safari</a></li>
        <li><a href="/offers/">Packages and offers</a></li>
        <li><a href="/dining/">Dining</a></li>
        <li><a href="/weddings-and-groups/">Weddings and groups</a></li>
        <li><a href="/faq/">FAQ &amp; policies</a></li>
      </ul>
    </div>
  </div>
  <div class="wrap footer-base">
    <p>© <?= date('Y') ?> Ranthambore Nature Camp Resort. All rights reserved.</p>
    <p class="footer-legal"><a href="/privacy-policy/">Privacy policy</a><a href="/terms/">Booking terms</a><a href="/sitemap.xml">Sitemap</a></p>
  </div>
</footer>
<a class="wa-float" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
  <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3C8.8 3 3 8.7 3 15.8c0 2.5.7 4.9 2 7L3 29l6.4-2c2 1.1 4.3 1.7 6.6 1.7 7.2 0 13-5.7 13-12.8C29 8.7 23.2 3 16 3zm0 23.4c-2.1 0-4.1-.6-5.9-1.7l-.4-.3-3.8 1.2 1.2-3.7-.3-.4a10.5 10.5 0 0 1-1.7-5.7C5.1 10 10 5.2 16 5.2S26.9 10 26.9 15.8 22 26.4 16 26.4zm6-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1a8.9 8.9 0 0 1-4.4-3.8c-.3-.6.3-.5 1-1.8.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4s-1.2 1.1-1.2 2.8 1.2 3.2 1.4 3.5 2.4 3.6 5.8 5c2.2.9 3 1 4.1.8.7-.1 1.9-.8 2.2-1.5s.3-1.3.2-1.5c-.1-.2-.3-.3-.6-.4z"/></svg>
</a>
<nav class="mobile-bar" aria-label="Quick contact">
  <a href="<?= e(tel(PHONE_1)) ?>"><?= icon('phone') ?><span>Call</span></a>
  <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><svg class="icon" viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3C8.8 3 3 8.7 3 15.8c0 2.5.7 4.9 2 7L3 29l6.4-2c2 1.1 4.3 1.7 6.6 1.7 7.2 0 13-5.7 13-12.8C29 8.7 23.2 3 16 3zm0 23.4c-2.1 0-4.1-.6-5.9-1.7l-.4-.3-3.8 1.2 1.2-3.7-.3-.4a10.5 10.5 0 0 1-1.7-5.7C5.1 10 10 5.2 16 5.2S26.9 10 26.9 15.8 22 26.4 16 26.4z"/></svg><span>WhatsApp</span></a>
  <a class="mb-book" href="/contact-us/#enquire"><?= icon('calendar') ?><span>Book now</span></a>
</nav>
<script src="/assets/js/main.js?v=10" defer></script>
</body>
</html>
