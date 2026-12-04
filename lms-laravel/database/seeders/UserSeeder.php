<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'identity_number' => 'ADM001',
                'name' => 'Administrator LMS',
                'email' => 'admin@lms.local',
                'password' => Hash::make('Admin@12345'),
                'role' => UserRole::ADMIN,
                'study_program' => 'Informatika',
                'batch_year' => null,
                'phone' => '081200000001',
                'must_change_password' => false,
                'is_active' => true,
            ],
            [
                'identity_number' => 'DSN1001',
                'name' => 'Dr. Hendra Wijaya, M.Kom.',
                'email' => 'hendra.dosen@lms.local',
                'password' => Hash::make('Dosen@12345'),
                'role' => UserRole::LECTURER,
                'study_program' => 'Informatika',
                'batch_year' => null,
                'phone' => '081200000002',
                'must_change_password' => false,
                'is_active' => true,
            ],
            [
                'identity_number' => '25101152630136',
                'name' => 'Muhamad Alfarid',
                'email' => 'alfarid.mhs@lms.local',
                'password' => Hash::make('Mahasiswa@123'),
                'role' => UserRole::STUDENT,
                'study_program' => 'Informatika',
                'batch_year' => 2025,
                'phone' => '081200000003',
                'must_change_password' => false,
                'is_active' => true,
            ],
            [
                'identity_number' => '25101152630137',
                'name' => 'Rizky Pratama',
                'email' => 'rizky.mhs@lms.local',
                'password' => Hash::make('Mahasiswa@123'),
                'role' => UserRole::STUDENT,
                'study_program' => 'Informatika',
                'batch_year' => 2025,
                'phone' => '081200000004',
                'must_change_password' => true,
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['identity_number' => $userData['identity_number']],
                $userData
            );
        }
    }
}