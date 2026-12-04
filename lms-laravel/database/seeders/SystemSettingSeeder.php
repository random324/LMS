<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key_name' => 'site_name',
                'value_text' => 'LMS Laravel',
                'group_name' => 'general',
                'description' => 'Nama aplikasi Learning Management System',
            ],
            [
                'key_name' => 'institution_name',
                'value_text' => 'Fakultas Ilmu Komputer',
                'group_name' => 'general',
                'description' => 'Nama institusi atau fakultas',
            ],
            [
                'key_name' => 'default_password_note',
                'value_text' => 'Pengguna baru dianjurkan mengganti password pada login pertama',
                'group_name' => 'security',
                'description' => 'Catatan kebijakan password awal',
            ],
            [
                'key_name' => 'max_login_attempts',
                'value_text' => '5',
                'group_name' => 'security',
                'description' => 'Batas percobaan login gagal sebelum penguncian sementara',
            ],
            [
                'key_name' => 'max_upload_size_mb',
                'value_text' => '20',
                'group_name' => 'upload',
                'description' => 'Batas ukuran unggah berkas materi/tugas dalam MB',
            ],
        ];

        foreach ($settings as $item) {
            SystemSetting::updateOrCreate(
                ['key_name' => $item['key_name']],
                [
                    'value_text' => $item['value_text'],
                    'group_name' => $item['group_name'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}