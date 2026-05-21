<?php

return [

    'webp_quality' => (int) env('IMAGE_WEBP_QUALITY', 90),

    'logo' => [
        'max_width' => 512,
        'max_height' => 512,
        'directory' => 'platforms/logos',
    ],

    'attachment' => [
        'max_width' => 1920,
        'max_height' => 1920,
        'directory' => 'subscriptions/attachments',
    ],

];
