<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Demo Credentials (Local & Testing Only)
    |--------------------------------------------------------------------------
    | Single source of truth shared between DatabaseSeeder and the login view
    | when running in `local` or `testing` environments.
    */
    'password' => env('DEMO_USER_PASSWORD', 'password'),

    'accounts' => [
        'admin_gudang' => [
            'label' => 'Admin Gudang',
            'subtitle' => 'Ringkasan gudang',
            'name' => 'Budi Santoso',
            'email' => 'admin@eventlogix.com',
            'phone' => '0812-1000-0001',
        ],
        'koordinator_event' => [
            'label' => 'Koordinator Event',
            'subtitle' => 'Perencanaan logistik',
            'name' => 'Sarah Jenkins',
            'email' => 'koordinator@eventlogix.com',
            'phone' => '0812-1000-0002',
        ],
        'petugas_lapangan' => [
            'label' => 'Petugas Lapangan',
            'subtitle' => 'Operasional lapangan',
            'name' => 'Andi Pratama',
            'email' => 'petugas@eventlogix.com',
            'phone' => '0812-1000-0003',
        ],
        'manajer' => [
            'label' => 'Manajer',
            'subtitle' => 'Analitik eksekutif',
            'name' => 'Arthur Pendragon',
            'email' => 'manajer@eventlogix.com',
            'phone' => '0812-1000-0004',
        ],
    ],
];
