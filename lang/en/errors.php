<?php

return [
    'app_name' => 'Academic Portfolio',
    'actions' => [
        'back_home' => 'Back to Home',
        'search_portfolio' => 'Search Portfolio',
        'retry' => 'Reload Page',
    ],
    '404' => [
        'code' => '404',
        'label' => 'Page Not Found',
        'title' => 'The page you requested is unavailable',
        'description' => 'The link may have changed, been moved, or is not published. You can return to the home page or browse the academic archive via search.',
    ],
    '500' => [
        'code' => '500',
        'label' => 'Server Error',
        'title' => 'Something went wrong on our end',
        'description' => 'Your request could not be completed right now. Please reload the page in a moment or return to the home page.',
    ],
    '503' => [
        'code' => '503',
        'label' => 'Scheduled Maintenance',
        'title' => 'The site is currently under maintenance',
        'description' => 'We are performing system updates to keep the service reliable. Please check back shortly.',
    ],
];
