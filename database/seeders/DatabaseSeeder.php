<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@evoting.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 2. Data Kandidat Contoh
        $candidates = [
            [
                'number' => 1,
                'name' => 'Paslon 01 - Budi & Siti',
                'vision_mission' => 'Mewujudkan kampus digital yang transparan, inklusif, dan inovatif.',
            ],
            [
                'number' => 2,
                'name' => 'Paslon 02 - Andi & Rina',
                'vision_mission' => 'Meningkatkan prestasi akademik, riset mahasiswa, dan kolaborasi industri.',
            ],
            [
                'number' => 3,
                'name' => 'Paslon 03 - Reza & Dewi',
                'vision_mission' => 'Membangun ekosistem kewirausahaan mahasiswa dan kesejahteraan organisasi.',
            ],
        ];

        foreach ($candidates as $candidate) {
            Candidate::updateOrCreate(
                ['number' => $candidate['number']],
                $candidate
            );
        }
    }
}
