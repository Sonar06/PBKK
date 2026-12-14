<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->seedUsers();
        $this->seedCategoriesAndProducts();
    }

    private function seedUsers(): void
    {
        $users = [
            [
                'name'       => 'Admin ShopEase',
                'email'      => 'admin@shopease.id',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'phone'      => '081234567890',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Operator Toko',
                'email'      => 'operator@shopease.id',
                'password'   => password_hash('operator123', PASSWORD_DEFAULT),
                'role'       => 'operator',
                'phone'      => '081298765432',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Customer Demo',
                'email'      => 'customer@shopease.id',
                'password'   => password_hash('customer123', PASSWORD_DEFAULT),
                'role'       => 'customer',
                'phone'      => '085611223344',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $builder = $this->db->table('users');
        foreach ($users as $user) {
            $exists = $builder->where('email', $user['email'])->countAllResults();
            if ($exists === 0) {
                $builder->insert($user);
            }
        }
    }

    private function seedCategoriesAndProducts(): void
    {
        $categories = [
            [
                'name'        => 'Elektronik',
                'slug'        => 'elektronik',
                'description' => 'Perangkat elektronik, audio, dan aksesoris gadget',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Fashion',
                'slug'        => 'fashion',
                'description' => 'Pakaian, sepatu, dan perlengkapan gaya hidup',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Olahraga',
                'slug'        => 'olahraga',
                'description' => 'Perlengkapan kebugaran dan olahraga harian',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        $catBuilder = $this->db->table('categories');
        foreach ($categories as $cat) {
            $exists = $catBuilder->where('slug', $cat['slug'])->countAllResults();
            if ($exists === 0) {
                $catBuilder->insert($cat);
            }
        }

        $elektronik = $catBuilder->where('slug', 'elektronik')->get()->getRowArray();
        $fashion    = $catBuilder->where('slug', 'fashion')->get()->getRowArray();
        $olahraga   = $catBuilder->where('slug', 'olahraga')->get()->getRowArray();

        $products = [
            [
                'id_category' => $elektronik['id_category'] ?? 1,
                'name'        => 'Headphone Bluetooth Wireless',
                'slug'        => 'headphone-bluetooth-wireless',
                'description' => 'Headphone nirkabel dengan kualitas suara jernih dan baterai tahan lama.',
                'price'       => 350000.00,
                'stock'       => 15,
                'status'      => 'tersedia',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'id_category' => $elektronik['id_category'] ?? 1,
                'name'        => 'Mechanical Keyboard RGB 75%',
                'slug'        => 'mechanical-keyboard-rgb-75',
                'description' => 'Keyboard mekanikal kompak dengan switch responsif dan lampu latar RGB.',
                'price'       => 750000.00,
                'stock'       => 8,
                'status'      => 'tersedia',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'id_category' => $fashion['id_category'] ?? 2,
                'name'        => 'Sepatu Sneakers Casual',
                'slug'        => 'sepatu-sneakers-casual',
                'description' => 'Sneakers nyaman untuk aktivitas harian dan jalan santai.',
                'price'       => 299000.00,
                'stock'       => 20,
                'status'      => 'tersedia',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'id_category' => $olahraga['id_category'] ?? 3,
                'name'        => 'Tumbler Stainless Vacuum 750ml',
                'slug'        => 'tumbler-stainless-vacuum-750ml',
                'description' => 'Botol minum insulasi vakum untuk menjaga suhu minuman saat olahraga.',
                'price'       => 135000.00,
                'stock'       => 30,
                'status'      => 'tersedia',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        $prodBuilder = $this->db->table('products');
        $imgBuilder  = $this->db->table('product_images');

        foreach ($products as $prod) {
            $existing = $prodBuilder->where('slug', $prod['slug'])->get()->getRowArray();
            if (!$existing) {
                $prodBuilder->insert($prod);
                $productId = $this->db->insertID();

                $imgBuilder->insert([
                    'id_product' => $productId,
                    'image'      => 'default-product.png',
                    'is_primary' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}