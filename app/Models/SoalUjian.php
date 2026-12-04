<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model SoalUjian
 * Menyimpan data butir-butir pertanyaan soal pilihan ganda bergambar beserta kunci jawaban dan bobot poin.
 */
class SoalUjian extends Model
{
    use HasFactory;

    // Nama tabel butir soal ujian di database
    protected $table = 'soal_ujian';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'ujian_id',      // ID Ujian paket induk (foreign key)
        'tipe_soal',     // Jenis soal (Pilihan Ganda, Essay, dll)
        'pertanyaan',    // Narasi/teks pertanyaan soal
        'opsi_a',        // Pilihan jawaban opsi A
        'opsi_b',        // Pilihan jawaban opsi B
        'opsi_c',        // Pilihan jawaban opsi C
        'opsi_d',        // Pilihan jawaban opsi D
        'jawaban_benar', // Kunci jawaban benar (A, B, C, atau D)
        'bobot',         // Skor bobot poin jika dijawab benar (float)
        'gambar',        // Path berkas gambar penunjang soal di server
    ];

    /**
     * Relasi ke model Ujian
     */
    public function ujian(): BelongsTo
    {
        return $this->belongsTo(Ujian::class, 'ujian_id');
    }
}
