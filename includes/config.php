<?php
/**
 * Ranthambore Nature Camp Resort — site settings.
 * Everything the client is likely to change lives in this file:
 * contact details, rooms, meal plans and policies.
 */

date_default_timezone_set('Asia/Kolkata');

const STAR_RATING = 3; // official hotel class, used in text and structured data

const SITE_NAME   = 'Ranthambore Nature Camp Resort';
const SITE_URL    = 'https://ranthamborenaturecamp.com'; // no trailing slash
const SITE_EMAIL  = 'info@ranthamborenaturecamp.com';     // enquiries are sent here
const MAIL_FROM   = 'info@ranthamborenaturecamp.com';     // must be a mailbox on this domain (Hostinger)
const PHONE_1     = '+91 96642 97561';
const PHONE_2     = '+91 78784 76906';
const WHATSAPP    = '919664297561';                       // country code + number, digits only
const ADDRESS     = 'Ranthambhore Road, near Sherpur Helipad, Village Khilchipur, Sawai Madhopur, Rajasthan 322001'; // matches the Google Business Profile
const MAP_QUERY   = 'Ranthambore Nature Camp Resort, Khilchipur, Sawai Madhopur';
const FACEBOOK    = 'https://www.facebook.com/Ranthambore-Nature-Camp-Resort-104223668699092';
const INSTAGRAM   = ''; // the resort has an Instagram account (Ranthambore Naturecamp Resort): paste its URL here

/* Analytics. Leave empty to switch off. */
const GA4_ID      = ''; // e.g. G-XXXXXXXXXX
const META_PIXEL  = ''; // e.g. 123456789012345

/* Google rating shown in the reviews section. Update now and then. */
const GOOGLE_RATING  = '4.7';
const GOOGLE_REVIEWS = 566;
const GOOGLE_REVIEWS_URL = 'https://share.google/kBuGmrmr4D49xrU0w';

/*
 * Guest reviews: excerpts copied word for word from 5-star Google reviews (December 2026).
 * Only add real reviews. Keep the guest's wording.
 */
$REVIEWS = [
    ['name' => 'Fran G.', 'trip' => 'Couple', 'text' => 'From the arrival moment to the very last minute of our stay, the personnel attention was outstanding.'],
    ['name' => 'Shweta M.', 'trip' => 'Family', 'text' => 'Our 2days stay included breakfast and dinner. Both of them were very good with good variety. In Dinner one night they served us with their signature dish -Lal Maas and it was worth praising.'],
    ['name' => 'Jan Z.', 'trip' => 'Holiday', 'text' => 'We had a wonderful stay here, and a big thank you goes to our waiter Dilkhush! He was friendly, attentive and always ready to help us with the menu and our requests.'],
    ['name' => 'Yogesh D.', 'trip' => 'Family', 'text' => 'The food was delicious, and the Deluxe rooms were neat, clean, and very comfortable.'],
    ['name' => 'Mehul G.', 'trip' => 'Family', 'text' => 'We had a wonderful 5-day, 4-night stay at Ranthambore Natural Camp Resort. The hospitality, amenities, and overall service were excellent.'],
    ['name' => 'Shail T.', 'trip' => 'Holiday', 'text' => 'Rooms were spacious, clean with big bathrooms. Food was homemade, especially their buffet.'],
    ['name' => 'Shilpin S.', 'trip' => 'Holiday', 'text' => 'Excellent Resort in ranthambhore. Near to zones 1-5 where max tiger sightings. Ample parking available.'],
];

/*
 * Packages for the Offers page. Prices are not shown; guests enquire.
 * CHECK WITH CLIENT: these inclusions are a proposal. Edit, remove or add freely.
 * 'popup' => true shows the package in a one-time popup on the home page between the dates given.
 */
$PACKAGES = [
    'new-year-2027' => [
        'name' => 'New Year in the Wild',
        'tag' => 'Seasonal',
        'length' => '2 nights, 3 days',
        'dates' => '30 December 2026 to 2 January 2027',
        'image' => 'camp/bonfire.jpg',
        'summary' => 'Ring in 2027 around the bonfire, with a festive dinner on the lawn and a morning safari into the reserve.',
        'includes' => ['2 nights in your choice of room or tent', 'Breakfast and dinner daily', 'New Year\'s Eve gala dinner and bonfire', '1 jungle safari (canter) with permit', 'Welcome drink on arrival'],
        'popup' => true, 'popup_from' => '2026-11-15', 'popup_to' => '2027-01-01',
    ],
    'safari-escape' => [
        'name' => 'Safari Escape',
        'tag' => 'Most popular',
        'length' => '2 nights, 3 days',
        'dates' => 'October to June',
        'image' => 'camp/jeep.jpg',
        'summary' => 'Our classic Ranthambore weekend: two drives into the tiger reserve, a visit to the fort, and slow afternoons by the pool.',
        'includes' => ['2 nights in an AC Swiss tent or Deluxe Room', 'Breakfast and dinner daily', '2 jungle safaris (canter, or jeep on request) with permits', 'Ranthambore Fort and Trinetra Ganesh Temple visit', 'Pickup from Sawai Madhopur station'],
    ],
    'tiger-trail' => [
        'name' => 'Tiger Trail',
        'tag' => 'For wildlife lovers',
        'length' => '3 nights, 4 days',
        'dates' => 'Best March to June',
        'image' => 'places/national-park.jpg',
        'summary' => 'Four drives across different zones, plus a morning on the Chambal: the best chance of a tiger and a much fuller picture of the park.',
        'includes' => ['3 nights in your choice of room or tent', 'All meals', '4 jungle safaris across different zones', 'Chambal river boat safari', 'Help choosing zones and naturalist guides'],
    ],
    'family-getaway' => [
        'name' => 'Family Getaway',
        'tag' => 'Families',
        'length' => '2 nights, 3 days',
        'dates' => 'October to March',
        'image' => 'rooms/family-1.jpg',
        'summary' => 'A Family Room for up to four, one morning safari in a canter, a camel-cart village ride and plenty of pool time.',
        'includes' => ['2 nights in a Family Room (up to 4 guests)', 'Breakfast and dinner daily', '1 morning jungle safari (canter)', 'Village tour by camel cart', 'Children under 5 stay free'],
    ],
];

/*
 * Meal plans offered with every room. Prices are deliberately not shown on the
 * site; guests get a quote on enquiry.
 */
$MEAL_PLANS = [
    ['code' => 'CP',  'plan' => 'Room with breakfast'],
    ['code' => 'MAP', 'plan' => 'Breakfast and dinner (or lunch)'],
    ['code' => 'AP',  'plan' => 'All meals'],
];

/* Rooms. 'features' are [icon, label]; icon names are in includes/icons.php. */
$ROOMS = [
    'ac-swiss-camp' => [
        'name'    => 'AC Swiss Camp',
        'short'   => 'Air-conditioned canvas tent among the guava trees.',
        'intro'   => 'Our AC Swiss Camp tents put you closest to the orchard: canvas walls, birdsong at first light, and the comfort of air-conditioning, a real bed and an attached bathroom. In the hot months from April to June the air-conditioning is not a luxury, it is what lets you sleep between safaris.',
        'sleeps'  => '2 adults',
        'max'     => 2,
        'type'    => 'Air-conditioned tent',
        'features'=> [['ac', 'Air-conditioning'], ['bath', 'Attached bathroom with hot water'], ['bed', 'Real bed and linen'], ['wifi', 'Wi-Fi'], ['pool', 'Pool access'], ['dining', 'In-house restaurant']],
        'plans'   => $MEAL_PLANS,
        'images'  => ['rooms/tent-interior.jpg', 'camp/cottages-night.jpg', 'camp/lawn.jpg', 'camp/garden-path.jpg'],
    ],
    'deluxe-room' => [
        'name'    => 'Deluxe Room',
        'short'   => 'Cottage room with a private verandah onto the orchard.',
        'intro'   => 'Our Deluxe Rooms are cottage-style rooms set along the garden paths, a short walk from the pool and restaurant. They are cool and quiet after a dusty dawn drive, with a proper bed, an attached bathroom with hot water, and a verandah that opens onto the guava orchard.',
        'sleeps'  => '2 adults',
        'max'     => 2,
        'type'    => 'Cottage room',
        'features'=> [['ac', 'Air-conditioning'], ['bath', 'Attached bathroom with hot water'], ['door', 'Private verandah'], ['wifi', 'Wi-Fi'], ['pool', 'Pool access'], ['dining', 'In-house restaurant']],
        'plans'   => $MEAL_PLANS,
        'images'  => ['rooms/deluxe-1.jpg', 'rooms/deluxe-2.jpg', 'rooms/deluxe-3.jpg', 'rooms/deluxe-verandah.jpg', 'rooms/bathroom-1.jpg'],
    ],
    'family-room' => [
        'name'    => 'Family Room',
        'short'   => 'A large room with a double bed and two singles, for families and small groups.',
        'intro'   => 'Our Family Rooms are the largest rooms at the camp, with a double bed and two single beds, a seating corner and plenty of floor space. Solid sheesham furniture, a wood-panelled ceiling and a spacious marble-finish bathroom with a walk-in shower make them comfortable for families or friends travelling together.',
        'sleeps'  => 'Up to 4 guests',
        'max'     => 4,
        'type'    => 'Double bed and two single beds',
        'features'=> [['ac', 'Air-conditioning and ceiling fans'], ['bed', 'One double bed and two single beds'], ['sofa', 'Seating corner with tea and coffee kettle'], ['tv', 'Flat-screen TV'], ['bath', 'Large bathroom with walk-in shower'], ['wifi', 'Wi-Fi'], ['pool', 'Pool access'], ['dining', 'In-house restaurant']],
        'plans'   => $MEAL_PLANS,
        'images'  => ['rooms/family-1.jpg', 'rooms/family-2.jpg', 'rooms/family-bathroom-1.jpg', 'rooms/family-3.jpg', 'rooms/family-4.jpg', 'rooms/family-bathroom-2.jpg'],
    ],
];

$SAFARIS = [
    'jungle-safari'  => ['name' => 'Jungle Safari', 'short' => 'Jeep or canter drives into the tiger reserve, morning and afternoon.', 'image' => 'camp/jeep.jpg'],
    'chambal-safari' => ['name' => 'Chambal Safari', 'short' => 'A boat trip on the Chambal for gharial, dolphins and river birds.', 'image' => 'places/chambal.jpg'],
    'sightseeing'    => ['name' => 'Sightseeing', 'short' => 'Ranthambore Fort, Trinetra Ganesh Temple, lakes and villages.', 'image' => 'places/fort.jpg'],
];

/*
 * Stay policies shown on the FAQ & Policies page.
 * CHECK WITH CLIENT: these are typical values, not taken from the live site.
 */
$POLICIES = [
    'Check-in'      => 'From 1:00 pm. Early check-in for morning arrivals is subject to availability.',
    'Check-out'     => 'By 11:00 am. If your afternoon safari ends late, ask us about holding your bags.',
    'Children'      => 'Children under 5 stay free using existing bedding. An extra bed for an older child or third adult is charged per night.',
    'Cancellation'  => 'Free cancellation up to 15 days before arrival. Within 15 days, the first night is charged. Safari permits are non-refundable once issued by the forest department.',
    'Payment'       => 'An advance confirms the booking; the balance is payable on arrival. We accept UPI, bank transfer and cards.',
    'Rates'         => 'Rates depend on dates, room and meal plan. Send an enquiry for a quote; GST is charged as applicable.',
    'Identity'      => 'Every guest needs a government photo ID at check-in, and the same ID used for safari permits must be carried on each drive.',
];

$NAV = [
    ['label' => 'Rooms', 'href' => '/#rooms', 'children' => [
        ['label' => 'AC Swiss Camp', 'href' => '/ac-swiss-camp/'],
        ['label' => 'Deluxe Room', 'href' => '/deluxe-room/'],
        ['label' => 'Family Room', 'href' => '/family-room/'],
    ]],
    ['label' => 'Experiences', 'href' => '/experiences/', 'children' => [
        ['label' => 'All experiences', 'href' => '/experiences/'],
        ['label' => 'Jungle Safari', 'href' => '/jungle-safari/'],
        ['label' => 'Chambal Safari', 'href' => '/chambal-safari/'],
        ['label' => 'Sightseeing', 'href' => '/sightseeing/'],
        ['label' => 'Weddings and Groups', 'href' => '/weddings-and-groups/'],
    ]],
    ['label' => 'Dining', 'href' => '/dining/'],
    ['label' => 'Offers', 'href' => '/offers/'],
    ['label' => 'Gallery', 'href' => '/gallery/'],
    ['label' => 'About', 'href' => '/about/', 'children' => [
        ['label' => 'Our story', 'href' => '/about/'],
        ['label' => 'Facilities', 'href' => '/facilities/'],
        ['label' => 'Journal', 'href' => '/blog/'],
        ['label' => 'FAQ and policies', 'href' => '/faq/'],
    ]],
    ['label' => 'Contact', 'href' => '/contact-us/'],
];
