<?php

return [
    'path' => env('FILAMENT_PATH', '/admin'),
    'auth' => [
        'guard' => 'web',
        'pages' => [
            App\Filament\Pages\Dashboard::class,
        ],
    ],
    'resources' => [
        App\Filament\Resources\UserResource::class,
        App\Filament\Resources\StudentResource::class,
        App\Filament\Resources\KelasResource::class,
        App\Filament\Resources\MapelResource::class,
    ],
];
