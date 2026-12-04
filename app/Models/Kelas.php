<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Kelas
 * Merepresentasikan data kelas yang terdaftar dalam sistem (contoh: '1A', '5B').
 */
class Kelas extends Model
{
    use HasFactory;

    // Nama tabel kelas di database
    protected $table = 'kelas';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'nama_kelas', // Nama/Kode rombongan belajar kelas
    ];
}
