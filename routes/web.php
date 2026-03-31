<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Data Dinamis
    $productName = 'Siwang (Terasi Bawang)';
    $description = 'Camilan dan lauk praktis yang terbuat dari paduan bawang merah segar dan terasi pilihan, digoreng renyah dengan bumbu rahasia. Sangat pas untuk disandingkan dengan nasi hangat atau dinikmati langsung!';
    $price = 'Rp. 25.000';
    
    // Data Keunggulan (Array)
    $features = [
        [
            'icon' => 'bi bi-shield-check',
            'title' => 'Tanpa Pengawet',
            'detail' => 'Dibuat dengan bahan alami berkualitas tanpa tambahan bahan pengawet berbahaya.'
        ],
        [
            'icon' => 'bi bi-lightning-charge',
            'title' => 'Sangat Praktis',
            'detail' => 'Kemasan jar yang mudah dibawa kemana-mana, cocok untuk bekal traveling atau anak kos.'
        ],
        [
            'icon' => 'bi bi-fire',
            'title' => 'Rasa Autentik',
            'detail' => 'Perpaduan pedas, gurih, dan krispi yang menciptakan sensasi meledak di lidah.'
        ]
    ];

    // Data Carousel/Banner
    $banners = [
        [
            'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',
            'title' => 'Lauk Praktis Siwang',
            'description' => 'Solusi makan enak dan cepat di tengah kesibukan Anda.'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',
            'title' => 'Gurih dan Renyah',
            'description' => 'Dibuat dari bahan pilihan untuk kualitas rasa terbaik siap temani hari.'
        ]
    ];

    return view('landing', compact('productName', 'description', 'price', 'features', 'banners'));
});
