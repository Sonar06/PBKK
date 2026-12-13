<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'ShopEase - Belanja Online Mudah & Terpercaya',
            'categories' => [
                ['name' => 'Elektronik', 'slug' => 'elektronik', 'icon' => 'bi-laptop', 'count' => 24],
                ['name' => 'Fashion Pria', 'slug' => 'fashion-pria', 'icon' => 'bi-bag', 'count' => 42],
                ['name' => 'Fashion Wanita', 'slug' => 'fashion-wanita', 'icon' => 'bi-handbag', 'count' => 56],
                ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'icon' => 'bi-watch', 'count' => 18],
                ['name' => 'Rumah Tangga', 'slug' => 'rumah-tangga', 'icon' => 'bi-house-heart', 'count' => 31],
                ['name' => 'Olahraga', 'slug' => 'olahraga', 'icon' => 'bi-bicycle', 'count' => 15],
            ],
            'latest_products' => [
                [
                    'name'     => 'Wireless Noise Cancelling Headphone',
                    'slug'     => 'wireless-nc-headphone',
                    'category' => 'Elektronik',
                    'price'    => 1250000,
                    'stock'    => 12,
                    'image'    => 'https://placehold.co/400x300/e9ecef/495057?text=Headphone'
                ],
                [
                    'name'     => 'Smartwatch Fitness Tracker Pro',
                    'slug'     => 'smartwatch-fitness-pro',
                    'category' => 'Aksesoris',
                    'price'    => 899000,
                    'stock'    => 8,
                    'image'    => 'https://placehold.co/400x300/e9ecef/495057?text=Smartwatch'
                ],
                [
                    'name'     => 'Kemeja Casual Linen Premium',
                    'slug'     => 'kemeja-casual-linen',
                    'category' => 'Fashion Pria',
                    'price'    => 245000,
                    'stock'    => 25,
                    'image'    => 'https://placehold.co/400x300/e9ecef/495057?text=Kemeja+Linen'
                ],
                [
                    'name'     => 'Mechanical Keyboard RGB 75%',
                    'slug'     => 'mechanical-keyboard-rgb',
                    'category' => 'Elektronik',
                    'price'    => 750000,
                    'stock'    => 5,
                    'image'    => 'https://placehold.co/400x300/e9ecef/495057?text=Keyboard+RGB'
                ],
            ],
            'best_sellers' => [
                [
                    'name'     => 'TWS Earbuds Ultra Bass',
                    'slug'     => 'tws-earbuds-ultra',
                    'category' => 'Elektronik',
                    'price'    => 350000,
                    'sold'     => 142,
                    'image'    => 'https://placehold.co/400x300/e9ecef/495057?text=TWS+Earbuds'
                ],
                [
                    'name'     => 'Tas Ransel Laptop Anti Air',
                    'slug'     => 'tas-ransel-laptop',
                    'category' => 'Aksesoris',
                    'price'    => 315000,
                    'sold'     => 98,
                    'image'    => 'https://placehold.co/400x300/e9ecef/495057?text=Tas+Ransel'
                ],
                [
                    'name'     => 'Tumbler Stainless Vacuum 750ml',
                    'slug'     => 'tumbler-stainless-750ml',
                    'category' => 'Rumah Tangga',
                    'price'    => 135000,
                    'sold'     => 210,
                    'image'    => 'https://placehold.co/400x300/e9ecef/495057?text=Tumbler'
                ],
                [
                    'name'     => 'Sneakers Running Lightweight',
                    'slug'     => 'sneakers-running',
                    'category' => 'Olahraga',
                    'price'    => 540000,
                    'sold'     => 87,
                    'image'    => 'https://placehold.co/400x300/e9ecef/495057?text=Sneakers'
                ],
            ]
        ];

        return view('frontend/home', $data);
    }
}