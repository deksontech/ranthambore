<?php
/** Shared enquiry form. Variables: $room (preselected slug), $id (anchor id). */
$old = $_SESSION['form_old'] ?? [];
if (!$old) { // prefill from the availability bar
    foreach (['checkin', 'checkout', 'adults', 'stay'] as $k) {
        if (isset($_GET[$k]) && is_string($_GET[$k]) && preg_match('/^[a-z0-9-]{1,30}$/', $_GET[$k])) $old[$k] = $_GET[$k];
    }
    $pk = $_GET['package'] ?? '';
    if (is_string($pk) && isset($PACKAGES[$pk])) $old['message'] = "I'm interested in the " . $PACKAGES[$pk]['name'] . ' package.';
    $ev = $_GET['event'] ?? '';
    if ($ev === 'group') $old['message'] = "I'd like to plan a wedding, celebration or group stay. Event type, dates and number of guests: ";
}
$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_old'], $_SESSION['form_errors']);
$val = fn($k, $d = '') => e($old[$k] ?? $d);
$selRoom = $old['stay'] ?? $room;
$today = date('Y-m-d');
$safariOld = $old['safari'] ?? [];
?>
<form class="enquiry" id="<?= e($id) ?>" method="post" action="/book.php" novalidate data-enquiry>
  <?php if ($errors): ?>
  <div class="form-alert" role="alert">
    <p>Please fix the following and send again:</p>
    <ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
  </div>
  <?php endif; ?>
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="ts" value="<?= time() ?>">
  <input type="hidden" name="return" value="<?= e(current_path()) ?>">
  <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

  <div class="field-row">
    <label class="field">
      <span>Your name</span>
      <input type="text" name="name" required autocomplete="name" value="<?= $val('name') ?>">
    </label>
    <label class="field">
      <span>Phone or WhatsApp number</span>
      <input type="tel" name="phone" required autocomplete="tel" inputmode="tel" value="<?= $val('phone') ?>">
    </label>
  </div>
  <label class="field">
    <span>Email <small>(optional)</small></span>
    <input type="email" name="email" autocomplete="email" value="<?= $val('email') ?>">
  </label>
  <label class="field">
    <span>Stay</span>
    <select name="stay">
      <option value="">Not sure yet</option>
      <?php foreach ($ROOMS as $slug => $r): ?>
      <option value="<?= e($slug) ?>"<?= $selRoom === $slug ? ' selected' : '' ?>><?= e($r['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <div class="field-row">
    <label class="field">
      <span>Check-in</span>
      <input type="date" name="checkin" min="<?= $today ?>" value="<?= $val('checkin') ?>">
    </label>
    <label class="field">
      <span>Check-out</span>
      <input type="date" name="checkout" min="<?= $today ?>" value="<?= $val('checkout') ?>">
    </label>
  </div>
  <div class="field-row">
    <label class="field">
      <span>Adults</span>
      <input type="number" name="adults" min="1" max="30" value="<?= $val('adults', '2') ?>">
    </label>
    <label class="field">
      <span>Children</span>
      <input type="number" name="children" min="0" max="20" value="<?= $val('children', '0') ?>">
    </label>
  </div>
  <fieldset class="field checks">
    <legend>Would you like us to arrange</legend>
    <?php foreach (['Jungle safari', 'Chambal safari', 'Sightseeing'] as $s): ?>
    <label class="check"><input type="checkbox" name="safari[]" value="<?= e($s) ?>"<?= in_array($s, $safariOld, true) ? ' checked' : '' ?>> <?= e($s) ?></label>
    <?php endforeach; ?>
  </fieldset>
  <label class="field">
    <span>Anything else <small>(optional)</small></span>
    <textarea name="message" rows="3"><?= $val('message') ?></textarea>
  </label>
  <div class="form-actions">
    <button class="btn btn-amber" type="submit" name="via" value="email">Send enquiry</button>
    <button class="btn btn-wa" type="submit" name="via" value="whatsapp">Send on WhatsApp</button>
  </div>
  <p class="form-note">By sending, you agree to our <a href="/privacy-policy/">privacy policy</a>. We reply within a few hours, usually on WhatsApp. Prefer to talk? Call <a href="<?= e(tel(PHONE_1)) ?>"><?= e(PHONE_1) ?></a>.</p>
</form>
