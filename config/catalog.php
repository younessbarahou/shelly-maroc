<?php

/*
|--------------------------------------------------------------------------
| Product catalog structure
|--------------------------------------------------------------------------
|
| Product rows live in the database (see the Product model). This file only
| keeps the shared category structure and the icon used to illustrate each
| category across the site.
|
*/

return [
    'categories' => [
        'relays' => ['icon' => 'relay'],
        'lighting' => ['icon' => 'bulb'],
        'energy' => ['icon' => 'plug'],
        'security' => ['icon' => 'shield'],
        'climate' => ['icon' => 'climate'],
        'control' => ['icon' => 'control'],
        'accessories' => ['icon' => 'accessory'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Product tags
    |--------------------------------------------------------------------------
    |
    | Every tag must exist under `site.products.tags` in each locale file.
    |
    */
    'tags' => [
        'wifi', 'zigbee', 'matter', 'bluetooth', 'metering', '16a', '8a',
        '1ch', '2ch', '4ch', 'din', 'dimmable', 'no_neutral', 'rgbw', 'e27',
        '3phase', 'clamp', 'battery', 'smoke', 'motion', 'contact', 'water',
        'temperature', 'humidity', 'heating', 'scenes', 'display',
    ],
];
