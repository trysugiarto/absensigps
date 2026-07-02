<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [

    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],

    'user' => [
        'driver' => 'session',
        'provider' => 'users',
    ],

    // TAMBAHKAN INI
    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],

    'karyawan' => [
        'driver' => 'session',
        'provider' => 'karyawans',
    ],

],

    'providers' => [

    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],

    // TAMBAHKAN INI
    'admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\Admin::class,
    ],

    'karyawans' => [
        'driver' => 'eloquent',
        'model' => App\Models\Karyawan::class,
    ],

],

];