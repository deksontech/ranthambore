<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Things to Do in Ranthambore Besides Safari',
    'description' => 'Ranthambore Fort and Trinetra Ganesh Temple, Jogi Mahal, Surwal Lake, the Chambal river, village camel-cart rides and more near Sawai Madhopur.',
    'image' => 'places/fort.jpg',
];
include __DIR__ . '/includes/header.php';

$places = [
    ['Ranthambore Fort and Trinetra Ganesh Temple', 'places/fort.jpg', 'Inside the reserve, on the hill above the forest',
     'A thousand-year-old hill fort founded under the Chauhans, now a UNESCO World Heritage Site as one of the Hill Forts of Rajasthan. The climb through a series of old gateways takes 20 to 40 minutes, and the views over the forest and lakes are the reward. Trinetra Ganesh Temple inside the walls is an active place of pilgrimage, busiest on Wednesdays. Allow two to three hours.',
     ['Read our fort guide', '/ranthambore-fort-history-timings-and-why-it-deserves-more-than-a-glance/']],
    ['Ranthambore National Park', 'places/national-park.jpg', 'The reason you came',
     'A national park of about 392 sq km at the heart of a much larger tiger reserve, with ruins, lakes and dry forest. It is seen on jeep or canter safaris from 1 October to 30 June.',
     ['Jungle safari details', '/jungle-safari/']],
    ['Jogi Mahal and Padam Talao', 'places/jogi-mahal.jpg', 'At the foot of the fort',
     'An old lodge on the edge of Padam Talao, the largest lake in the park, with a huge old banyan tree beside it. It is passed on safari routes in the zones near the fort.',
     null],
    ['Surwal Lake', 'places/surwal-lake.jpg', 'A short drive from the camp',
     'A seasonal lake outside the park that fills after the monsoon and draws storks, kingfishers and eagles in winter. Go early in the morning or late afternoon.',
     null],
    ['Kachida Valley', 'places/kachida-valley.jpg', 'Inside the park',
     'Rocky outcrops and low hills along the park\'s outer edge, home to leopards and sloth bears as well as tigers. It is reached on safari routes rather than on foot.',
     null],
    ['Chambal river', 'places/chambal.jpg', 'Half a day by road and boat',
     'A boat trip for gharial, mugger crocodiles, river dolphins and river birds. The best way to add something different to a safari trip.',
     ['Chambal safari details', '/chambal-safari/']],
    ['Village tour by camel cart', 'places/camel-cart.jpg', 'From the camp',
     'A slow ride through the farms and villages around Khilchipur, with a chance to meet the families who live alongside the reserve.',
     null],
    ['Rajiv Gandhi Regional Museum of Natural History', 'places/museum.jpg', 'In Sawai Madhopur',
     'Galleries on the wildlife, plants and conservation of the region. A useful stop for children before or after a safari.',
     null],
    ['Amreshwar Mahadeo Temple', 'places/amreshwar-temple.jpg', 'On the road to the park',
     'A Shiva temple set among rocks and greenery. A quiet stop on the way to or from the fort.',
     null],
    ['Mansarovar Lake', 'places/mansarovar-lake.jpg', 'Near Sawai Madhopur',
     'A lake with hills behind it, good for a picnic and an evening walk.',
     null],
    ['Chamatkar Jain Temple', 'places/jain-temple.jpg', 'Alanpur, Sawai Madhopur',
     'A Jain temple known for its carved arches and calm courtyards, visited by pilgrims and travellers alike.',
     null],
];
?>
<?php page_banner('places/fort.jpg', 'Things to do between safaris', 'Explore', 'Safaris take the early morning and late afternoon. The middle of the day is free for the fort, the lakes and the villages around Sawai Madhopur.', ['Experiences' => '', 'Sightseeing' => '']); ?>
<section class="section has-leaf">
  <div class="wrap">
    <div class="head-row">
      <?= title_block('Around Ranthambore', 'Places to Visit') ?>
      <p>Tick sightseeing on the enquiry form and tell us what interests you. We'll arrange a car and fit it around your safari slots.</p>
    </div>
  </div>
  <div class="wrap places">
    <?php foreach ($places as [$name, $image, $where, $text, $link]): ?>
    <article class="place">
      <div class="framed"><?= picture($image, $name) ?></div>
      <div>
        <h2 class="place-title"><?= e($name) ?></h2>
        <p class="tagline"><?= e($where) ?></p>
        <p><?= e($text) ?></p>
        <?php if ($link): ?><p><a class="link-more" href="<?= e($link[1]) ?>"><?= e($link[0]) ?></a></p><?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<?php cta_band('Let us plan the gaps', 'Sightseeing'); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
