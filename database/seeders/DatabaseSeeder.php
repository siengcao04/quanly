<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123456'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Tạo user thường
        User::create([
            'name' => 'User Demo',
            'email' => 'user@gmail.com',
            'password' => bcrypt('123456'),
            'role' => 'user',
            'is_active' => true,
        ]);

        // Tạo categories
        $categories = [
            ['name' => 'Điện thoại', 'slug' => 'dien-thoai', 'description' => 'Các loại điện thoại di động'],
            ['name' => 'Laptop', 'slug' => 'laptop', 'description' => 'Máy tính xách tay các loại'],
            ['name' => 'Phụ kiện', 'slug' => 'phu-kien', 'description' => 'Phụ kiện điện tử'],
            ['name' => 'Tablet', 'slug' => 'tablet', 'description' => 'Máy tính bảng'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }

        // Tạo units
        $units = [
            ['name' => 'Cái', 'symbol' => 'cái'],
            ['name' => 'Hộp', 'symbol' => 'hộp'],
            ['name' => 'Bộ', 'symbol' => 'bộ'],
        ];

        foreach ($units as $unit) {
            \App\Models\Unit::create($unit);
        }

        // Tạo products
        $products = [
            [
                'name' => 'iPhone 15 Pro Max',
                'slug' => 'iphone-15-pro-max',
                'description' => 'Điện thoại cao cấp từ Apple',
                'price' => 29990000,
                'quantity' => 10,
                'category_id' => 1,
                'unit_id' => 1,
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'slug' => 'samsung-galaxy-s24-ultra',
                'description' => 'Flagship phone từ Samsung',
                'price' => 26990000,
                'quantity' => 15,
                'category_id' => 1,
                'unit_id' => 1,
            ],
            [
                'name' => 'MacBook Pro M3',
                'slug' => 'macbook-pro-m3',
                'description' => 'Laptop cao cấp cho dân chuyên nghiệp',
                'price' => 45000000,
                'quantity' => 3,
                'category_id' => 2,
                'unit_id' => 1,
            ],
            [
                'name' => 'Dell XPS 15',
                'slug' => 'dell-xps-15',
                'description' => 'Laptop cao cấp từ Dell',
                'price' => 35000000,
                'quantity' => 8,
                'category_id' => 2,
                'unit_id' => 1,
            ],
            [
                'name' => 'AirPods Pro 2',
                'slug' => 'airpods-pro-2',
                'description' => 'Tai nghe không dây chống ồn',
                'price' => 5990000,
                'quantity' => 2,
                'category_id' => 3,
                'unit_id' => 1,
            ],
            [
                'name' => 'iPad Air M2',
                'slug' => 'ipad-air-m2',
                'description' => 'Máy tính bảng cao cấp',
                'price' => 18990000,
                'quantity' => 12,
                'category_id' => 4,
                'unit_id' => 1,
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
