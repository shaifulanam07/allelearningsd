<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Game
 * Merepresentasikan data game edukasi yang terintegrasi untuk melatih pemahaman siswa.
 */
class Game extends Model
{
    use HasFactory;

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'judul',             // Judul game edukasi
        'deskripsi',         // Deskripsi singkat permainan
        'kelas_id',          // Kelas target game (foreign key)
        'mata_pelajaran_id', // Mata pelajaran terkait game (foreign key)
        'game_url',          // Link URL game (iframe / external)
        'thumbnail',         // Gambar thumbnail pratinjau game
        'status',            // Status game: aktif, nonaktif
    ];

    /**
     * Relasi ke model Kelas
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Relasi ke model Mata Pelajaran
     */
    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class);
    }
}
