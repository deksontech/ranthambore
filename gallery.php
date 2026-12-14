<?php
require_once __DIR__ . '/includes/functions.php';
$page = [
    'title' => 'Photo Gallery',
    'description' => 'Photos of Ranthambore Nature Camp: cottage rooms, Swiss tents, the pool, restaurant, lawns at dusk and the places around Ranthambore.',
    'image' => 'camp/aerial-lights.jpg',
];
include __DIR__ . '/includes/header.php';

$photos = [
    ['camp/aerial-pool-dusk.jpg', 'The camp from above at dusk', 'camp'],
    ['rooms/deluxe-1.jpg', 'Deluxe Room', 'rooms'],
    ['camp/pool-sunset.jpg', 'The pool at sunset', 'camp'],
    ['camp/cottages-dusk.jpg', 'Cottages in the evening', 'camp'],
    ['rooms/family-1.jpg', 'Family Room', 'rooms'],
    ['camp/lawn-dinner.jpg', 'Dinner on the lawn', 'dining'],
    ['camp/garden-path.jpg', 'Garden path between the cottages', 'camp'],
    ['rooms/tent-interior.jpg', 'Inside an AC Swiss tent', 'rooms'],
    ['camp/pool-dinner.jpg', 'Candlelit dinner by the pool', 'dining'],
    ['camp/aerial-night.jpg', 'The camp at night', 'camp'],
    ['rooms/deluxe-2.jpg', 'Deluxe Room', 'rooms'],
    ['camp/restaurant.jpg', 'Restaurant', 'dining'],
    ['camp/bonfire.jpg', 'Evening bonfire', 'camp'],
    ['rooms/super-deluxe-1.jpg', 'Guest room', 'rooms'],
    ['camp/aerial-sunset.jpg', 'Sunset over the camp', 'camp'],
    ['camp/poolside-table.jpg', 'Table set by the pool', 'dining'],
    ['rooms/family-4.jpg', 'Family Room', 'rooms'],
    ['camp/verandah.jpg', 'Cottage verandah', 'camp'],
    ['camp/cottages-dusk-2.jpg', 'Cottages and palms at dusk', 'camp'],
    ['rooms/bathroom-1.jpg', 'Bathroom', 'rooms'],
    ['camp/restaurant-2.jpg', 'Restaurant dining room', 'dining'],
    ['camp/garden-path-2.jpg', 'Garden walkway', 'camp'],
    ['rooms/deluxe-3.jpg', 'Deluxe Room', 'rooms'],
    ['camp/aerial-lights.jpg', 'Lights across the camp', 'camp'],
    ['camp/pool-dinner-2.jpg', 'Poolside dinner setting', 'dining'],
    ['rooms/super-deluxe-2.jpg', 'Guest room', 'rooms'],
    ['camp/lawn.jpg', 'Lawn and seating', 'camp'],
    ['camp/reception.jpg', 'Reception', 'camp'],
    ['rooms/deluxe-verandah.jpg', 'View from a Deluxe Room', 'rooms'],
    ['camp/restaurant-3.jpg', 'Restaurant', 'dining'],
    ['camp/villa-dusk.jpg', 'The camp at dusk', 'camp'],
    ['rooms/stone-wall-room.jpg', 'Room with stone feature wall', 'rooms'],
    ['camp/lawn-sunset.jpg', 'The lawn at sunset', 'camp'],
    ['camp/house-dusk.jpg', 'Evening light', 'camp'],
    ['rooms/family-bathroom-1.jpg', 'Family Room bathroom', 'rooms'],
    ['rooms/family-3.jpg', 'Family Room', 'rooms'],
    ['camp/palms-dusk.jpg', 'Palms at dusk', 'camp'],
    ['camp/aerial-day.jpg', 'The camp from above by day', 'camp'],
    ['camp/jeep.jpg', 'Safari jeep at the camp', 'around'],
    ['places/fort.jpg', 'Ranthambore Fort', 'around'],
    ['places/jogi-mahal.jpg', 'Jogi Mahal and Padam Talao', 'around'],
    ['places/chambal.jpg', 'The Chambal river', 'around'],
    ['places/surwal-lake.jpg', 'Surwal Lake', 'around'],
    ['places/national-park.jpg', 'Ruins inside the national park', 'around'],
];
foreach (wildlife_photos() as $w) $photos[] = [$w['src'], $w['caption'] . ($w['credit'] ? ' (photo: ' . $w['credit'] . ')' : ''), 'wildlife'];
$cats = ['all' => 'All', 'camp' => 'The resort', 'rooms' => 'Rooms and tents', 'dining' => 'Dining', 'around' => 'Around Ranthambore'];
if (wildlife_photos()) $cats['wildlife'] = 'Wildlife';
?>
<?php page_banner('camp/aerial-lights.jpg', 'Frames of wilderness and warmth', 'Our Gallery', 'The resort, the rooms and the country around it.', ['Gallery' => '']); ?>

<section class="section">
  <div class="wrap">
    <div class="filters" data-filters role="group" aria-label="Filter photos">
      <?php foreach ($cats as $k => $label): ?>
      <button type="button" data-filter="<?= e($k) ?>" aria-pressed="<?= $k === 'all' ? 'true' : 'false' ?>"><?= e($label) ?></button>
      <?php endforeach; ?>
    </div>
    <div class="mosaic">
      <?php foreach ($photos as [$src, $alt, $cat]): ?>
      <a href="<?= e(img($src)) ?>" data-lightbox data-cat="<?= e($cat) ?>"><?= picture($src, $alt) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php cta_band(); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
