<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model GuruProfile
 * Menyimpan data profil lengkap pribadi Guru (NIP, jenis kelamin, alamat, dll).
 */
class GuruProfile extends Model
{
    use HasFactory;

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'user_id',       // ID User terelasi di tabel users (foreign key)
        'nip',           // Nomor Induk Pegawai guru
        'nama',          // Nama lengkap guru
        'jenis_kelamin', // Jenis kelamin: Laki-laki, Perempuan
        'alamat',        // Alamat rumah tinggal guru
        'no_hp',         // Nomor handphone/kontak aktif
    ];

    /**
     * Relasi ke model User (Tabel Akun Pengguna Utama)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
