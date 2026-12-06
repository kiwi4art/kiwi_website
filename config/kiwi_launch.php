<?php

return [
    'telephone' => env('KIWI_PUBLIC_PHONE', '+971525256140'),
    'locations' => [
        ['city' => env('KIWI_CITY_PRIMARY', 'دبي'), 'code' => env('KIWI_COUNTRY_PRIMARY', 'AE'), 'country' => env('KIWI_COUNTRY_NAME_PRIMARY', 'الإمارات العربية المتحدة')],
        ['city' => env('KIWI_CITY_SECONDARY', 'دمشق'), 'code' => env('KIWI_COUNTRY_SECONDARY', 'SY'), 'country' => env('KIWI_COUNTRY_NAME_SECONDARY', 'سوريا')],
    ],
    'enabled' => (bool) env('KIWI_LAUNCH_FRONTEND', false),
    'indexable' => (bool) env('KIWI_LAUNCH_INDEXABLE', false),
    'canonical' => rtrim((string) env('KIWI_PUBLIC_URL', 'https://kiwi4art.com'), '/'),
];
