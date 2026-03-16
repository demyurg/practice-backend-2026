<?php

return [
    'default' => 'default',
    'documentations' => [
        'default' => [
            'api' => [
                'title' => 'Survey API',
            ],
            'routes' => [
                'api' => 'api/documentation',
            ],
            'paths' => [
                'use_absolute_path' => env('L5_SWAGGER_USE_ABSOLUTE_PATH', true),
                'swagger_ui_assets_path' => env('L5_SWAGGER_UI_ASSETS_PATH', 'vendor/swagger-api/swagger-ui/dist/'),
                'docs' => storage_path('api-docs'),
                'docs_json' => 'api-docs.json',
                'annotations' => base_path('app'),
                'base' => env('L5_SWAGGER_BASE_PATH', null),
            ],
        ],
    ],
];