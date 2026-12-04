<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Nilai
 * Menyimpan data nilai akademik rapor siswa (UTS, UAS, Tugas, Nilai Akhir, Grade Huruf, Catatan).
 */
class Nilai extends Model
{
    use HasFactory;

    // Nama tabel nilai di database
    protected $table = 'nilai';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'siswa_id',          // ID User siswa (foreign key)
        'guru_id',           // ID User guru pemberi nilai (foreign key)
        'mata_pelajaran_id', // ID Mata Pelajaran terelasi (foreign key)
        'kelas_id',          // ID Kelas terelasi (foreign key)
        'ujian_id',          // ID Ujian terkait jika dari ujian online (foreign key)
        'kategori',          // Kategori: tugas, uts, uas
        'nilai',             // Nilai ujian
        'tugas',             // Nilai akumulasi tugas (0 - 100)
        'uts',               // Nilai Ujian Tengah Semester (0 - 100)
        'uas',               // Nilai Ujian Akhir Semester (0 - 100)
        'nilai_akhir',       // Nilai rata-rata/akhir kalkulasi (float)
        'grade',             // Grade mutu huruf: A, B, C, D
        'catatan',           // Catatan feedback guru untuk rapor siswa
    ];

    // Konversi tipe data otomatis saat diakses
    protected $casts = [
        'nilai_akhir' => 'float',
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
     * Relasi ke model Mata Pelajaran
     */
    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    /**
     * Relasi ke model Kelas
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi ke model Ujian
     */
    public function ujian(): BelongsTo
    {
        return $this->belongsTo(Ujian::class, 'ujian_id');
    }
}
