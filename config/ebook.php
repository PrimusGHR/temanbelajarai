<?php

return [
    'title' => env('EBOOK_TITLE', 'Tidak Ada Kata Terlambat: Belajar AI di Usia 50+'),
    'price' => (int) env('EBOOK_PRICE', 49000),
    'on_sale' => (bool) env('EBOOK_ON_SALE', false),
    'download_limit' => (int) env('EBOOK_DOWNLOAD_LIMIT', 10),

    // Disimpan di storage/app/private/ebook/ebook.pdf (tidak bisa diakses langsung dari web)
    'file' => 'ebook/ebook.pdf',
    'download_name' => env('EBOOK_DOWNLOAD_NAME', 'Tidak-Ada-Kata-Terlambat.pdf'),

    'contact_email' => env('CONTACT_EMAIL'),
    'contact_whatsapp' => env('CONTACT_WHATSAPP'),

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    ],
];
