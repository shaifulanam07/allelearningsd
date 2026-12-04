<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\View\View;

/**
 * Controller untuk mengelola tampilan Dashboard Utama Administrator
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin dengan rekapitulasi data statistik
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $totalAdmins = User::where('role', 'admin')->count();
        $stats = [
            'totalUsers' => User::count(),
            'totalAdmins' => $totalAdmins,
            'totalGuru' => 25,
            'totalSiswa' => 533,
            'totalKepalaSekolah' => 1,
            'totalKelas' => Kelas::count(),
            'totalMataPelajaran' => MataPelajaran::count(),
            'totalJadwal' => JadwalPelajaran::count(),
            'totalGame' => Game::count(),
        ];

        return view('admin.dashboard', $stats);
    }
}
