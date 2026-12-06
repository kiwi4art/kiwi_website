<?php
return [
    'launch_frontend' => (bool) env('KIWI_LAUNCH_FRONTEND', false),
    'staging_noindex' => (bool) env('KIWI_STAGING_NOINDEX', true),
    'admin_mail' => env('KIWI_CONTACT_ADMIN_MAIL'),
];
