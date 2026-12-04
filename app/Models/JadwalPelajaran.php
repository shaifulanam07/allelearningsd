<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model JadwalPelajaran
 * Menyimpan data pembagian jadwal mengajar (hari, jam mulai, jam selesai, kelas target, guru pengampu) per mapel.
 */
class JadwalPelajaran extends Model
{
    use HasFactory;

    // Nama tabel jadwal mengajar di database
    protected $table = 'jadwal_pelajaran';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'mata_pelajaran_id', // ID Mata Pelajaran (foreign key)
        'guru_id',           // ID User guru pengampu (foreign key)
        'hari',              // Nama hari mengajar (Senin - Sabtu)
        'jam_mulai',         // Waktu jam masuk mengajar (H:i:s)
        'jam_selesai',       // Waktu jam keluar mengajar (H:i:s)
        'kelas',             // Nama kelas target (misal: '5A', '6B')
    ];

    /**
     * Relasi ke model Mata Pelajaran
     */
    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    /**
     * Relasi ke model User (sebagai Guru)
     */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
}
