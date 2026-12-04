<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Materi
 * Menyimpan data berkas materi/modul pembelajaran yang diunggah oleh guru (PDF, PPT, Word, Gambar).
 */
class Materi extends Model
{
    use HasFactory;

    // Nama tabel materi di database
    protected $table = 'materis';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'judul',             // Judul modul materi
        'deskripsi',         // Deskripsi atau ringkasan materi
        'mata_pelajaran_id', // ID Mata Pelajaran terelasi (foreign key)
        'kelas_id',          // ID Kelas penerima materi (foreign key)
        'guru_id',           // ID User guru pengunggah (foreign key)
        'nama_file',         // Nama asli file berkas
        'path_file',         // Lokasi penyimpanan file di server (public path)
        'tipe_file',         // Ekstensi/tipe file (pdf, ppt, image, dll)
        'ukuran_file',       // Ukuran file dalam satuan byte
        'status',            // Status rilis materi: aktif, draft
    ];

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
}
