<?php

return [
    // 'driver' => 'bcrypt', // Por defecto
    'driver' => env('HASH_DRIVER', 'bcrypt'),

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12), // 12 es seguro
    ],

    'argon' => [
        'memory'  => 1024,
        'threads' => 2,
        'time'    => 2,
    ],

    'argon2id' => [
        'memory'  => 65536, // 64MB para realientizar ataques por hardware
        'threads' => 4,
        'time'    => 3,
    ],
];