<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin E-Learning',
                'email' => 'admin@elearning.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Guru E-Learning',
                'email' => 'guru@elearning.com',
                'role' => 'guru',
            ],
            [
                'name' => 'Siswa E-Learning',
                'email' => 'siswa@elearning.com',
                'role' => 'siswa',
            ],
            [
                'name' => 'Kepala Sekolah E-Learning',
                'email' => 'kepalasekolah@elearning.com',
                'role' => 'kepala_sekolah',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                ]
            );
        }
    }
}
