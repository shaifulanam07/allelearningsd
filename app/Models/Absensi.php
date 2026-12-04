<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Absensi
 * Merepresentasikan pencatatan kehadiran siswa per mata pelajaran dan kelas pada hari KBM.
 */
class Absensi extends Model
{
    use HasFactory;

    // Nama tabel absensi di database
    protected $table = 'absensis';

    // Kolom-kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'siswa_id',             // ID User siswa (foreign key)
        'kelas_id',             // ID Kelas (foreign key)
        'mata_pelajaran_id',    // ID Mata Pelajaran (foreign key)
        'guru_id',              // ID User guru yang mengabsen (foreign key)
        'jadwal_pelajaran_id',  // ID Jadwal Pelajaran acuan (foreign key)
        'tanggal',              // Tanggal pelaksanaan absensi
        'status',               // Status: hadir, izin, sakit, alpa
        'keterangan',           // Catatan keterangan tambahan
    ];

    // Konversi tipe data otomatis saat diakses
    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Relasi ke model User (sebagai Siswa)
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    /**
     * Relasi ke model User (sebagai Guru)
     */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * Relasi ke model Kelas
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi ke model Mata Pelajaran
     */
    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    /**
     * Relasi ke model Jadwal Pelajaran
     */
    public function jadwalPelajaran(): BelongsTo
    {
        return $this->belongsTo(JadwalPelajaran::class, 'jadwal_pelajaran_id');
    }
}
