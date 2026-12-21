<?php

return [
    // Single source of truth for public contact details shown across the site.
    'phone' => env('RAWASI_PHONE', '+972567469606'),
    'phone_display' => env('RAWASI_PHONE_DISPLAY', '+972 56-746-9606'),
    'email' => env('RAWASI_EMAIL', 'rawasi.gaza@gmail.com'),

    // Extra inbox that receives an email for every new contact message / donation pledge.
    'notify_email' => env('RAWASI_NOTIFY_EMAIL'),
];
