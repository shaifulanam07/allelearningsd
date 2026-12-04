<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model HasilUjian
 * Menyimpan data riwayat lembar hasil pengerjaan ujian online oleh siswa (skor, benar, salah).
 */
class HasilUjian extends Model
{
    use HasFactory;

    // Nama tabel hasil pengerjaan ujian di database
    protected $table = 'hasil_ujian';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'ujian_id', // ID Ujian acuan (foreign key)
        'siswa_id', // ID User siswa pengerja (foreign key)
        'benar',    // Jumlah butir jawaban yang dijawab benar
        'salah',    // Jumlah butir jawaban yang dijawab salah
        'nilai',    // Skor nilai akhir pengerjaan (skala 0 - 100)
    ];

    /**
     * Relasi ke model Ujian
     */
    public function ujian(): BelongsTo
    {
        return $this->belongsTo(Ujian::class, 'ujian_id');
    }

    /**
     * Relasi ke model User (sebagai Siswa)
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
