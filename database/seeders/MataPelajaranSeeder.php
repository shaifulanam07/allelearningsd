<?php

namespace Database\Seeders;

use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;

class MataPelajaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mapel = [
            'Matematika',
            'Bahasa Indonesia',
            'IPA',
            'IPS',
            'Bahasa Inggris',
            'Informatika',
            'Pendidikan Pancasila',
            'Seni Budaya',
            'PJOK',
        ];

        foreach ($mapel as $namaMapel) {
            MataPelajaran::updateOrCreate(
                ['nama_mapel' => $namaMapel],
                ['deskripsi' => null]
            );
        }
    }
}
