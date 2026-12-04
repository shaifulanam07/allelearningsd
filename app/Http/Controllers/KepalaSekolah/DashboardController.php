<?php

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\Ujian;
use App\Models\Absensi;
use App\Models\Nilai;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama Kepala Sekolah beserta statistiknya.
     */
    public function index(): View
    {
        $today = Carbon::today()->toDateString();
        $todayAbsensi = Absensi::whereDate('tanggal', $today)->get();
        $totalToday = $todayAbsensi->count();
        $hadirToday = $todayAbsensi->where('status', 'hadir')->count();

        // Statistik Utama
        $stats = [
            'totalGuru' => 25,
            'totalSiswa' => 533,
            'totalKelas' => Kelas::count(),
            'totalMapel' => MataPelajaran::count(),
            'totalMateri' => Materi::count(),
            'totalUjian' => Ujian::count(),
            'kehadiranHariIni' => $totalToday > 0 ? round(($hadirToday / $totalToday) * 100, 1) : 0,
        ];

        // 1. Data Grafik Kehadiran Siswa (Kumulatif)
        $chartAbsensi = [
            'hadir' => Absensi::where('status', 'hadir')->count(),
            'izin' => Absensi::where('status', 'izin')->count(),
            'sakit' => Absensi::where('status', 'sakit')->count(),
            'alpa' => Absensi::where('status', 'alpa')->count(),
        ];

        // 2. Data Grafik Nilai Rata-rata per Kelas
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $chartNilaiKelas = [
            'labels' => [],
            'values' => []
        ];

        foreach ($kelas as $k) {
            $avg = Nilai::where('kelas_id', $k->id)->avg('nilai_akhir') ?? 0;
            $chartNilaiKelas['labels'][] = $k->nama_kelas;
            $chartNilaiKelas['values'][] = round($avg, 2);
        }

        return view('kepala-sekolah.dashboard', compact('stats', 'chartAbsensi', 'chartNilaiKelas'));
    }
}
