<?php

return [
    'project_id' => env('GOOGLE_CLOUD_PROJECT_ID'),
    'credentials' => [
        'keyFilePath' => storage_path('app/google-vision-key.json'),
    ],
    'vision_api' => [
        'features' => [
            'label_detection',
            'image_properties',
            'text_detection',
            'object_localization',
        ],
    ],
];
