<?php
require_once __DIR__ . '/includes/functions.php';

$faqs = [
    'Stay' => [
        ['Is Ranthambore Nature Camp a 3-star resort?', 'Yes. Ranthambore Nature Camp is a 3-star resort, with air-conditioned cottage rooms and Swiss tents, a swimming pool, a restaurant and Wi-Fi, 2 km from the main gate of Ranthambore National Park.'],
        ['How far is the camp from the national park?', 'About 2 km from the main gate on Ranthambore Road, and about 10 km from Sawai Madhopur railway station. Safari vehicles pick you up at the camp.'],
        ['What is the difference between the rooms and the Swiss tents?', 'Deluxe Rooms are cottage rooms for 2 adults. Family Rooms are our largest, with a double bed and two singles for up to 4 guests. AC Swiss Camp tents are canvas tents among the orchard trees, with air-conditioning, a real bed and an attached bathroom. <a href="/#rooms">Compare all three</a>.'],
        ['Are meals included?', 'Every stay includes breakfast. You can add lunch or dinner, or choose all meals. Send your dates for a quote.'],
        ['Why aren\'t prices shown on the website?', 'Rates change with the season, your dates and your meal plan. Send an enquiry or message us on WhatsApp and we\'ll reply with an exact quote.'],
        ['Is there Wi-Fi?', 'Yes, Wi-Fi is available for guests.'],
        ['Is the camp good for families?', 'Yes. There is a pool and lawns for the hours between safaris. For children we suggest fewer drives, morning slots and a canter or a private jeep.'],
    ],
    'Safaris' => [
        ['Can you book our safari?', 'Yes. Tell us your dates, number of drives and whether you want a jeep or canter. We apply for permits on the official forest department system and arrange pickup from the camp.'],
        ['When is Ranthambore National Park open?', 'From 1 October to 30 June. The core zones close for the monsoon from July to September.'],
        ['Jeep or canter: which should we book?', 'A jeep seats 6 and is better for photography and flexibility. A canter seats 20 and costs about half per seat. <a href="/jeep-vs-canter-safari-in-ranthambore-which-should-you-actually-book/">Read the full comparison</a>.'],
        ['How many safaris should we do?', 'At least two, ideally three across different zones and times of day. A single drive leaves too much to chance in any month.'],
        ['What do we need to carry on safari?', 'The original photo ID used for the permit, plus warm layers on winter mornings, or water, a hat and sunscreen in summer.'],
        ['When is the best time to see a tiger?', 'Sightings are highest from April to June, when animals gather at water. October to March is cooler and better for birds. <a href="/ranthambore-reopens-the-best-time-to-visit-season-by-season-2026-guide/">See the season guide</a>.'],
    ],
];

$faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($faqs as $group) {
    foreach ($group as [$q, $a]) {
        $faqSchema['mainEntity'][] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($a)]];
    }
}

$page = [
    'title' => 'FAQ and Stay Policies',
    'description' => 'Answers about rooms, meals, safaris and the park season, plus check-in, cancellation, children and payment policies at Ranthambore Nature Camp.',
    'schema' => $faqSchema,
];
include __DIR__ . '/includes/header.php';
?>
<?php page_banner('camp/lawn-sunset.jpg', 'Questions and policies', 'Good to Know', 'Can\'t find what you need? Ask us on WhatsApp and we\'ll reply quickly.', ['FAQ' => '']); ?>

<section class="section has-leaf">
  <div class="wrap split" style="align-items:start">
    <div class="faq">
      <?php foreach ($faqs as $heading => $items): ?>
      <div style="margin-top:<?= $heading === 'Stay' ? '0' : '3.5rem' ?>"><?= title_block($heading === 'Stay' ? 'Your stay' : 'Safaris', $heading === 'Stay' ? 'Questions' : 'In the Park') ?></div>
      <?php foreach ($items as [$q, $a]): ?>
      <details>
        <summary><?= e($q) ?></summary>
        <div><p><?= $a /* trusted, written above */ ?></p></div>
      </details>
      <?php endforeach; ?>
      <?php endforeach; ?>
    </div>
    <div>
      <?= title_block('Stay policies', 'Policies') ?>
      <dl>
        <?php foreach ($POLICIES as $k => $v): ?>
        <div class="policy" style="grid-template-columns:8rem 1fr"><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>
</section>

<?php cta_band(); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
