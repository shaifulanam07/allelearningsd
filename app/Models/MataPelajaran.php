<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model MataPelajaran
 * Merepresentasikan data mata pelajaran yang ada di sekolah (contoh: 'Matematika', 'Bahasa Indonesia').
 */
class MataPelajaran extends Model
{
    use HasFactory;

    // Nama tabel mata pelajaran di database
    protected $table = 'mata_pelajaran';

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'nama_mapel', // Nama mata pelajaran
        'deskripsi',  // Keterangan singkat mengenai kurikulum mapel
    ];

    /**
     * Relasi ke model Jadwal Pelajaran (Satu mapel memiliki banyak baris jadwal)
     */
    public function jadwalPelajaran(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class);
    }
}
