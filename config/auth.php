<?php

return [

    'defaults' => [
        'guard'     => 'api',
        'passwords' => 'platform_users',
    ],

    'guards' => [
        'web' => [
            'driver'   => 'session',
            'provider' => 'platform_users',
        ],
        'api' => [
            'driver'   => 'sanctum',
            'provider' => 'platform_users',
        ],
    ],

    'providers' => [
        'platform_users' => [
            'driver' => 'eloquent',
            'model'  => App\Central\Models\PlatformUser::class,
        ],
    ],

    'passwords' => [
        'platform_users' => [
            'provider' => 'platform_users',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
