<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model PengumpulanTugas
 * Menyimpan data berkas jawaban tugas yang dikumpulkan siswa serta nilai/koreksi feedback dari guru.
 */
class PengumpulanTugas extends Model
{
    use HasFactory;

    // Nama tabel pengumpulan tugas di database
    protected $table = 'pengumpulan_tugas';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'tugas_id',            // ID Tugas terkait (foreign key)
        'siswa_id',            // ID User siswa pengumpul (foreign key)
        'file_jawaban',        // Nama berkas file jawaban siswa
        'catatan_siswa',       // Catatan/pesan tambahan dari siswa
        'nilai',               // Nilai yang diberikan guru (0 - 100)
        'feedback_guru',       // Komentar/koreksi evaluasi dari guru
        'tanggal_pengumpulan', // Tanggal & waktu pengumpulan (datetime)
        'status',              // Status pengerjaan: Belum Mengumpulkan, Sudah Mengumpulkan, Dinilai
    ];

    // Konversi tipe data otomatis saat diakses
    protected $casts = [
        'tanggal_pengumpulan' => 'datetime',
    ];

    /**
     * Relasi ke model Tugas
     */
    public function tugas(): BelongsTo
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    /**
     * Relasi ke model User (sebagai Siswa)
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
