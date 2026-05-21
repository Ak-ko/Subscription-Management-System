<?php

return [

    'compression_enabled' => (bool) env('PDF_COMPRESSION_ENABLED', true),

    'ghostscript_binary' => env('PDF_GHOSTSCRIPT_BINARY', 'gs'),

    'settings_profile' => env('PDF_SETTINGS_PROFILE', '/prepress'),

    'directory' => 'subscriptions/attachments',

    'timeout_seconds' => (int) env('PDF_COMPRESSION_TIMEOUT', 120),

];
