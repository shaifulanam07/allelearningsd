<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model User
 * Model autentikasi utama Laravel. Menampung data akun login (nama, email, password, role)
 * dan memetakan hak akses ke model/profil khusus (Admin, Guru, Siswa).
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'name',     // Nama lengkap pengguna
        'email',    // Alamat email unik login
        'password', // Sandi login (hashed)
        'role',     // Hak akses role: admin, guru, siswa, kepala_sekolah
        'last_login_at', // Waktu login terakhir
    ];

    // Kolom-kolom yang disembunyikan dalam representasi array/JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Pemetaan casting tipe data kolom
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Memeriksa apakah user memiliki role 'admin'
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Memeriksa apakah user memiliki role 'guru'
     */
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    /**
     * Memeriksa apakah user memiliki role 'siswa'
     */
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    /**
     * Memeriksa apakah user memiliki role 'kepala_sekolah'
     */
    public function isKepalaSekolah(): bool
    {
        return $this->role === 'kepala_sekolah';
    }

    /**
     * Relasi satu-ke-satu ke data profil Guru
     */
    public function guruProfile(): HasOne
    {
        return $this->hasOne(GuruProfile::class);
    }

    /**
     * Relasi satu-ke-satu ke data profil Siswa
     */
    public function siswaProfile(): HasOne
    {
        return $this->hasOne(SiswaProfile::class);
    }

    /**
     * Relasi satu-ke-banyak ke Jadwal Pelajaran (untuk guru)
     */
    public function jadwalMengajar(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'guru_id');
    }

    /**
     * Relasi satu-ke-banyak ke Tugas (untuk guru)
     */
    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'guru_id');
    }

    /**
     * Relasi satu-ke-banyak ke PengumpulanTugas (untuk siswa)
     */
    public function pengumpulanTugas(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'siswa_id');
    }

    /**
     * Relasi satu-ke-banyak ke Nilai yang diberikan (oleh guru)
     */
    public function nilaiGuru(): HasMany
    {
        return $this->hasMany(Nilai::class, 'guru_id');
    }

    /**
     * Relasi satu-ke-banyak ke Nilai yang diperoleh (oleh siswa)
     */
    public function nilaiSiswa(): HasMany
    {
        return $this->hasMany(Nilai::class, 'siswa_id');
    }

    /**
     * Relasi satu-ke-banyak ke Materi yang diunggah (oleh guru)
     */
    public function materi(): HasMany
    {
        return $this->hasMany(Materi::class, 'guru_id');
    }

    /**
     * Relasi satu-ke-banyak ke Ujian yang dibuat (oleh guru)
     */
    public function ujian(): HasMany
    {
        return $this->hasMany(Ujian::class, 'guru_id');
    }
}
