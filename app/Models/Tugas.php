<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Tugas
 * Menyimpan data pembuatan tugas belajar siswa oleh guru (judul, tenggat waktu, file lampiran).
 */
class Tugas extends Model
{
    use HasFactory;

    // Nama tabel tugas di database
    protected $table = 'tugas';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'judul',             // Judul tugas belajar
        'deskripsi',         // Petunjuk/deskripsi soal tugas
        'mata_pelajaran_id', // ID Mata Pelajaran terkait (foreign key)
        'guru_id',           // ID User guru pembuat tugas (foreign key)
        'kelas_id',          // ID Kelas penerima tugas (foreign key)
        'tanggal_mulai',     // Waktu tugas mulai dibuka (datetime)
        'deadline',          // Batas tenggat waktu pengumpulan (datetime)
        'file_lampiran',     // Nama berkas file materi/soal lampiran dari guru
        'status',            // Status tugas: Draft, Aktif, Ditutup
    ];

    // Konversi tipe data otomatis saat diakses
    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'deadline' => 'datetime',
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

    /**
     * Relasi ke model PengumpulanTugas (Satu tugas memiliki banyak pengerjaan siswa)
     */
    public function pengumpulanTugas(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'tugas_id');
    }
}
