<?php

return [

    'defaults' => [
        // 👉 This is important!
        'guard' => 'admin',
        'passwords' => 'admins',
    ],

    'guards' => [

        // ✅ Admin session guard
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],

        // ✅ Public user session guard
        'public' => [
            'driver' => 'session',
            'provider' => 'public_users',
        ],

        // ✅ API guard (optional)
        'api' => [
            'driver' => 'token',
            'provider' => 'admins',
            'hash' => false,
        ],
    ],

    'providers' => [

        // ✅ Admin provider uses your AdminUser model
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\AdminUser::class,
        ],

        // ✅ Public user provider
        'public_users' => [
            'driver' => 'eloquent',
            'model' => App\Models\PublicUser::class,
        ],

    ],

    'passwords' => [

        'admins' => [
            'provider' => 'admins',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],

        'public_users' => [
            'provider' => 'public_users',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],

    ],

    'password_timeout' => 10800,

];
