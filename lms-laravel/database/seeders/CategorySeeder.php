<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Rekayasa Perangkat Lunak & Web',
                'description' => 'Pengembangan aplikasi web modern, arsitektur sistem, dan pengujian perangkat lunak.',
            ],
            [
                'name' => 'Basis Data & Sistem Informasi',
                'description' => 'Pemodelan relasional, optimasi query SQL, dan manajemen sistem informasi.',
            ],
            [
                'name' => 'Algoritma & Teori Komputasi',
                'description' => 'Analisis kompleksitas algoritma, strategi pemecahan masalah, dan bahasa formal.',
            ],
            [
                'name' => 'Interaksi Manusia & Komputer',
                'description' => 'Perancangan antarmuka, analisis tugas pengguna, dan evaluasi kegunaan (usability).',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}