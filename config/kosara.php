<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas Mahasiswa (syarat wajib tampil di footer)
    |--------------------------------------------------------------------------
    */
    'students' => [
        [
            'nim' => '10123022',
            'name' => 'Muhamad Nauval Pamungkas',
            'class' => 'IF-9',
        ],
        [
            'nim' => '10123041',
            'name' => 'Muhammad Rizki Aliansyah',
            'class' => 'IF-9',
        ],
    ],

    // Backward compat (single)
    'student' => [
        'nim' => env('STUDENT_NIM', '10123022'),
        'name' => env('STUDENT_NAME', 'Muhamad Nauval Pamungkas'),
        'class' => env('STUDENT_CLASS', 'IF-9'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Branding KOSARA
    |--------------------------------------------------------------------------
    */
    'app_name' => env('APP_NAME', 'KOSARA'),
    'brand' => 'KOSARA',
    'brand_full' => 'Kos Sahabat Rakyat',
    'tagline' => 'Temukan Kos, Temukan Kenyamanan.',

    /*
    |--------------------------------------------------------------------------
    | Tipe kos yang tersedia
    |--------------------------------------------------------------------------
    */
    'kos_types' => [
        'putra' => 'Putra',
        'putri' => 'Putri',
        'campur' => 'Campur',
    ],

    /*
    |--------------------------------------------------------------------------
    | Status kontrak & pembayaran
    |--------------------------------------------------------------------------
    */
    'contract_statuses' => [
        'pending' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'completed' => 'Selesai',
    ],

    'payment_statuses' => [
        'pending' => 'Menunggu Verifikasi',
        'verified' => 'Terverifikasi',
        'rejected' => 'Ditolak',
    ],

    'payment_methods' => [
        'tunai' => 'Tunai',
        'transfer' => 'Transfer Bank',
        'qris' => 'QRIS',
        'e_wallet' => 'E-Wallet',
    ],

];
