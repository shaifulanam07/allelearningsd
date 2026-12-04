<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model SiswaProfile
 * Menyimpan data profil lengkap pribadi Siswa (NIS, kelas penempatan, jenis kelamin, alamat, dll).
 */
class SiswaProfile extends Model
{
    use HasFactory;

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'user_id',       // ID User terelasi di tabel users (foreign key)
        'nis',           // Nomor Induk Siswa
        'nama',          // Nama lengkap siswa
        'kelas',         // Nama rombel kelas aktif siswa (misal: '5A', '6B')
        'jenis_kelamin', // Jenis kelamin: Laki-laki, Perempuan
        'alamat',        // Alamat tempat tinggal siswa
    ];

    /**
     * Relasi ke model User (Tabel Akun Pengguna Utama)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
