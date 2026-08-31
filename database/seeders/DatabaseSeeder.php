<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Essential Categories
        $categories = [
            [
                'name' => 'Kost Putri',
                'slug' => 'kost-putri',
                'description' => 'Hunian nyaman, bersih, dan aman khusus wanita / mahasiswi & karyawati.',
                'icon' => '👧',
            ],
            [
                'name' => 'Kost Putra',
                'slug' => 'kost-putra',
                'description' => 'Hunian strategis dan bebas repot khusus pria / mahasiswa & pekerja.',
                'icon' => '👦',
            ],
            [
                'name' => 'Kost Campur',
                'slug' => 'kost-campur',
                'description' => 'Hunian modern terbuka untuk putra, putri, maupun profesional.',
                'icon' => '👥',
            ],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 2. Seed Super Admin Account
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin KostiN',
                'phone' => '081234567890',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // All other tables (kosts, bookings, payments, reviews, chats, normal users)
        // are completely fresh and empty (0 data).
    }
}