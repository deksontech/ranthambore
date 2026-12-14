<?php
/**
 * Handles the booking enquiry form.
 * via=email     → emails the enquiry to SITE_EMAIL and shows the thank-you page.
 * via=whatsapp  → sends the guest to WhatsApp with the enquiry pre-filled.
 * Every enquiry is also appended to data/enquiries.csv as a backup.
 */
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contact-us/');
    exit;
}

$in = fn($k) => trim((string)($_POST[$k] ?? ''));
$return = $in('return');
if ($return === '' || $return[0] !== '/' || str_starts_with($return, '//')) {
    $return = '/contact-us/';
}

// Spam checks: honeypot, minimum fill time, session token.
$tooFast = (time() - (int)$in('ts')) < 3;
if ($in('website') !== '' || $tooFast || !hash_equals($_SESSION['csrf'] ?? '', $in('csrf'))) {
    header('Location: /thank-you/');
    exit;
}

$data = [
    'name'     => mb_substr($in('name'), 0, 100),
    'phone'    => mb_substr($in('phone'), 0, 30),
    'email'    => mb_substr($in('email'), 0, 150),
    'stay'     => $in('stay'),
    'checkin'  => $in('checkin'),
    'checkout' => $in('checkout'),
    'adults'   => max(1, min(30, (int)$in('adults'))),
    'children' => max(0, min(20, (int)$in('children'))),
    'safari'   => array_values(array_intersect((array)($_POST['safari'] ?? []), ['Jungle safari', 'Chambal safari', 'Sightseeing'])),
    'message'  => mb_substr($in('message'), 0, 2000),
];
$via = $in('via') === 'whatsapp' ? 'whatsapp' : 'email';

$errors = [];
if ($data['name'] === '') $errors[] = 'Enter your name.';
if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $data['phone'])) $errors[] = 'Enter a phone number we can reach you on, including the country code if outside India.';
if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Check the email address, or leave it blank.';
if ($data['stay'] !== '' && !isset($ROOMS[$data['stay']])) $data['stay'] = '';
$validDate = fn($d) => $d === '' || (bool)DateTime::createFromFormat('Y-m-d', $d);
if (!$validDate($data['checkin']) || !$validDate($data['checkout'])) $errors[] = 'Check the dates.';
if ($data['checkin'] && $data['checkout'] && $data['checkout'] <= $data['checkin']) $errors[] = 'Check-out must be after check-in.';

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = $data;
    header('Location: ' . $return . '#enquire');
    exit;
}

$stayName = $data['stay'] ? $ROOMS[$data['stay']]['name'] : 'Not decided';
$fmt = fn($d) => $d ? date('D j M Y', strtotime($d)) : 'Not given';
$nights = ($data['checkin'] && $data['checkout'])
    ? (new DateTime($data['checkin']))->diff(new DateTime($data['checkout']))->days : null;

$lines = [
    'Name: ' . $data['name'],
    'Phone: ' . $data['phone'],
    'Email: ' . ($data['email'] ?: 'Not given'),
    'Stay: ' . $stayName,
    'Check-in: ' . $fmt($data['checkin']),
    'Check-out: ' . $fmt($data['checkout']) . ($nights ? " ($nights night" . ($nights > 1 ? 's' : '') . ')' : ''),
    'Guests: ' . $data['adults'] . ' adult(s), ' . $data['children'] . ' child(ren)',
    'Arrange: ' . ($data['safari'] ? implode(', ', $data['safari']) : 'Nothing extra'),
];
if ($data['message'] !== '') $lines[] = 'Message: ' . $data['message'];

// Backup log (data/ is blocked from the web by .htaccess).
$csv = __DIR__ . '/data/enquiries.csv';
$new = !is_file($csv);
$safe = fn($v) => preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v; // stop spreadsheet formulas
if ($fh = @fopen($csv, 'a')) {
    if ($new) fputcsv($fh, ['received', 'via', 'name', 'phone', 'email', 'stay', 'checkin', 'checkout', 'adults', 'children', 'arrange', 'message']);
    fputcsv($fh, array_map($safe, [date('Y-m-d H:i:s'), $via, $data['name'], $data['phone'], $data['email'], $stayName, $data['checkin'], $data['checkout'], $data['adults'], $data['children'], implode('; ', $data['safari']), $data['message']]));
    fclose($fh);
}

if ($via === 'whatsapp') {
    $text = "Hello, I'd like to check availability at " . SITE_NAME . ".\n\n" . implode("\n", $lines);
    header('Location: ' . wa_link($text));
    exit;
}

$subject = 'Booking enquiry: ' . $data['name'] . ' (' . $stayName . ', ' . $fmt($data['checkin']) . ')';
$body = "New booking enquiry from the website\n\n" . implode("\n", $lines) . "\n\nReply on WhatsApp: https://wa.me/" . preg_replace('/\D/', '', $data['phone']) . "\n";
$headers = [
    'From: ' . SITE_NAME . ' Website <' . MAIL_FROM . '>',
    'Content-Type: text/plain; charset=UTF-8',
];
if ($data['email'] !== '') $headers[] = 'Reply-To: ' . str_replace(["\r", "\n"], '', $data['name']) . ' <' . $data['email'] . '>';

$sent = @mail(SITE_EMAIL, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers), '-f' . MAIL_FROM);
$_SESSION['enquiry_sent'] = ['ok' => $sent, 'name' => $data['name'], 'wa' => wa_link("Hello, I'd like to check availability at " . SITE_NAME . ".\n\n" . implode("\n", $lines))];
header('Location: /thank-you/');
exit;
