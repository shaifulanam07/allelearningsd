<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Ujian
 * Menyimpan data pembuatan paket ujian online (waktu mulai, durasi, status acak soal/opsi).
 */
class Ujian extends Model
{
    use HasFactory;

    // Nama tabel ujian di database
    protected $table = 'ujian';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'guru_id',           // ID User guru pembuat ujian (foreign key)
        'mata_pelajaran_id', // ID Mata Pelajaran terelasi (foreign key)
        'kelas_id',          // ID Kelas sasaran ujian (foreign key)
        'judul',             // Judul/Nama ujian
        'durasi',            // Durasi pengerjaan dalam satuan menit
        'tanggal_mulai',     // Waktu ujian mulai dibuka (datetime)
        'tanggal_selesai',   // Waktu ujian otomatis ditutup (datetime)
        'status',            // Status ujian: Draft, Aktif, Ditutup
        'acak_soal',         // Acak urutan butir soal ujian (boolean)
        'acak_jawaban',      // Acak urutan opsi jawaban (boolean)
        'kategori',          // Kategori ujian: tugas, uts, uas
    ];

    // Konversi tipe data otomatis saat diakses
    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'acak_soal' => 'boolean',
        'acak_jawaban' => 'boolean',
    ];

    /**
     * Accessor: Mendapatkan waktu selesai otomatis pengerjaan ujian (waktu_mulai + durasi)
     */
    public function getWaktuSelesaiOtomatisAttribute()
    {
        if (! $this->waktu_mulai_ujian || ! $this->durasi) {
            return $this->tanggal_selesai;
        }

        return $this->waktu_mulai_ujian->copy()->addMinutes((int) $this->durasi);
    }

    /**
     * Accessor: Mendapatkan waktu mulai ujian dengan konversi Zona Waktu Asia/Jakarta
     */
    public function getWaktuMulaiUjianAttribute()
    {
        $rawValue = $this->getRawOriginal('tanggal_mulai');

        if (! $rawValue) {
            return $this->tanggal_mulai;
        }

        return Carbon::parse($rawValue, 'Asia/Jakarta');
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
     * Relasi ke model SoalUjian (Satu ujian memiliki banyak butir soal)
     */
    public function soalUjian(): HasMany
    {
        return $this->hasMany(SoalUjian::class, 'ujian_id');
    }

    /**
     * Relasi ke model HasilUjian (Satu ujian memiliki banyak hasil pengerjaan siswa)
     */
    public function hasilUjian(): HasMany
    {
        return $this->hasMany(HasilUjian::class, 'ujian_id');
    }
}
