<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use App\Models\Nilai;
use App\Models\JadwalPelajaran;
use App\Models\Ujian;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

/**
 * Controller untuk mengelola dashboard/beranda utama bagi Siswa.
 * Menampilkan ringkasan jumlah materi, sisa tugas, rata-rata nilai, jadwal pelajaran hari ini, dan tugas terbaru.
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman beranda utama siswa beserta data statistik belajarnya
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;
        
        // Memastikan profil siswa ada di database
        if (!$siswaProfile) {
            abort(403, 'Profil siswa Anda tidak ditemukan. Silakan hubungi admin.');
        }

        $siswaKelas = $siswaProfile->kelas;
        $kelasModel = Kelas::where('nama_kelas', $siswaKelas)->first();

        // Data default (fallback jika kelas belum diatur)
        $materiCount = 0;
        $tugasTertunda = 0;
        $averageScore = 0;
        $tugasSelesai = 0;
        $schedules = collect();
        $recentTugas = collect();
        $submissions = collect();

        if ($kelasModel) {
            // 1. Menghitung jumlah materi aktif yang dirilis untuk kelas siswa tersebut
            $materiCount = Materi::where('kelas_id', $kelasModel->id)
                ->where('status', 'aktif')
                ->count();

            // 2. Menghitung jumlah tugas aktif yang belum dikumpulkan/tertunda oleh siswa
            $totalTugas = Tugas::where('kelas_id', $kelasModel->id)
                ->where('status', '!=', 'Draft')
                ->count();

            $submittedTugas = PengumpulanTugas::where('siswa_id', $siswa->id)
                ->where('status', '!=', 'Belum Mengumpulkan')
                ->count();

            $tugasTertunda = max(0, $totalTugas - $submittedTugas);

            // 3. Menghitung rata-rata nilai akhir rapor yang diperoleh siswa
            $averageScore = round(Nilai::where('siswa_id', $siswa->id)->avg('nilai_akhir') ?? 0);

            // 4. Mengambil total tugas yang telah berhasil dikerjakan/dikumpulkan
            $tugasSelesai = $submittedTugas;

            // 5. Menampilkan jadwal pelajaran khusus hari ini untuk kelas siswa bersangkutan
            $daysMap = [
                'Sunday' => 'Minggu',
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
            ];
            $todayDay = $daysMap[Carbon::now('Asia/Jakarta')->format('l')] ?? 'Senin';

            $schedules = JadwalPelajaran::where('kelas', $siswaKelas)
                ->where('hari', $todayDay)
                ->with(['mataPelajaran', 'guru'])
                ->orderBy('jam_mulai')
                ->get();

            // 6. Mengambil maksimal 5 daftar tugas terbaru untuk di-widget-kan di dashboard
            $recentTugas = Tugas::where('kelas_id', $kelasModel->id)
                ->where('status', '!=', 'Draft')
                ->with('mataPelajaran')
                ->latest()
                ->take(5)
                ->get();

            // Mapping status pengerjaan siswa untuk list tugas terbaru di atas
            $submissions = PengumpulanTugas::where('siswa_id', $siswa->id)
                ->whereIn('tugas_id', $recentTugas->pluck('id'))
                ->get()
                ->keyBy('tugas_id');
        }

        return view('siswa.dashboard', [
            'siswaProfile' => $siswaProfile,
            'materiCount' => $materiCount,
            'tugasTertunda' => $tugasTertunda,
            'averageScore' => $averageScore,
            'tugasSelesai' => $tugasSelesai,
            'schedules' => $schedules,
            'recentTugas' => $recentTugas,
            'submissions' => $submissions,
            'siswaKelas' => $siswaKelas,
        ]);
    }
}
