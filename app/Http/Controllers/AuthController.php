<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GuruProfile;
use App\Models\SiswaProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Controller untuk menangani Autentikasi Pengguna (Login & Logout)
 * Mendukung login menggunakan Email (Admin), NIP (Guru), atau NIS (Siswa)
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman login
     * 
     * @return \Illuminate\View\View
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses permintaan masuk (login) pengguna
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request): RedirectResponse
    {
        // Validasi: pastikan form login tidak kosong
        if (empty($request->login) && empty($request->password)) {
            return back()
                ->withErrors([
                    'login' => 'Harap isi username dan password.',
                ])
                ->onlyInput('login');
        }

        if (empty($request->login)) {
            return back()
                ->withErrors([
                    'login' => 'Harap isi username.',
                ])
                ->onlyInput('login');
        }

        if (empty($request->password)) {
            return back()
                ->withErrors([
                    'password' => 'Harap isi password.',
                ])
                ->onlyInput('login');
        }

        $login = $request->login;

        // 1. Coba cari user berdasarkan email (biasanya Admin atau akun umum)
        $user = User::where('email', $login)->first();

        // 2. Jika tidak ditemukan, coba cari di profil Guru berdasarkan NIP
        if (!$user) {
            $guru = GuruProfile::where('nip', $login)->first();
            $user = $guru?->user;
        }

        // 3. Jika tidak ditemukan juga, coba cari di profil Siswa berdasarkan NIS
        if (!$user) {
            $siswa = SiswaProfile::where('nis', $login)->first();
            $user = $siswa?->user;
        }

        // Jika user tetap tidak ditemukan di ketiga tabel di atas
        if (!$user) {
            return back()
                ->withErrors([
                    'login' => 'Login Gagal. Username salah.',
                ])
                ->onlyInput('login');
        }

        // Cek kecocokan password yang diinput dengan password terenkripsi di database
        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors([
                    'password' => 'Login Gagal. Password salah.',
                ])
                ->onlyInput('login');
        }

        // Melakukan login pengguna ke sistem dan mengaktifkan fitur remember jika dipilih
        Auth::login($user, $request->boolean('remember'));

        // Perbarui waktu login terakhir
        $user->update(['last_login_at' => now()]);
        
        // Meregenerasi ID session untuk menghindari serangan Session Fixation
        $request->session()->regenerate();
        
        // Alihkan halaman pengguna ke rute dashboard sesuai role mereka
        return redirect()->intended($this->redirectPathByRole());
    }

    /**
     * Memproses permintaan keluar (logout) pengguna
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        // Menghapus data autentikasi pengguna
        Auth::logout();
 
        // Mengosongkan data session di browser
        $request->session()->invalidate();
        // Membuat token CSRF baru demi keamanan session baru
        $request->session()->regenerateToken();
 
        return redirect()->route('login');
    }

    /**
     * Menentukan rute dashboard tujuan berdasarkan peran (role) pengguna
     * 
     * @return string
     */
    private function redirectPathByRole(): string
    {
        $user = Auth::user();
 
        if ($user->isAdmin()) {
            return route('admin.dashboard');
        }
 
        if ($user->isGuru()) {
            return route('guru.dashboard');
        }

        if ($user->isKepalaSekolah()) {
            return route('kepala-sekolah.dashboard');
        }
 
        return route('siswa.dashboard');
    }
}
