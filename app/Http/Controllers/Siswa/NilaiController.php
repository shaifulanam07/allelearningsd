<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk mengelola data Nilai Rapor / Akademik dari sudut pandang Siswa.
 * Menampilkan rekap nilai per mata pelajaran, statistik performa (rata-rata, min, max), serta ranking kelas.
 */
class NilaiController extends Controller
{
    /**
     * Menampilkan halaman rapor nilai milik siswa yang sedang masuk (logged-in)
     * Mengkalkulasi rata-rata nilai akademik keseluruhan, nilai tertinggi, nilai terendah, dan ranking kelas
     * 
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        $siswaId = auth()->id();
        $selectedKategori = $request->query('kategori');

        // Mengambil semua data nilai rapor terbit milik siswa bersangkutan beserta relasinya
        $query = Nilai::where('siswa_id', $siswaId)
            ->with(['guru.guruProfile', 'mataPelajaran', 'kelas', 'ujian']);

        if ($selectedKategori && in_array($selectedKategori, ['tugas', 'uts', 'uas'])) {
            $query->where('kategori', $selectedKategori);
        }

        $nilais = $query->orderBy('created_at', 'desc')->get();

        // Mengolah ringkasan performa nilai siswa
        $statsQuery = Nilai::where('siswa_id', $siswaId);
        $averageNilai = (clone $statsQuery)->avg('nilai') ?? 0;
        $maxNilai = (clone $statsQuery)->max('nilai') ?? 0;
        $minNilai = (clone $statsQuery)->min('nilai') ?? 0;

        // Perhitungan Ranking Kelas
        $siswaProfile = auth()->user()->siswaProfile;
        $rankingKelas = 1;
        if ($siswaProfile && $siswaProfile->kelas) {
            $namaKelas = $siswaProfile->kelas;
            // Dapatkan seluruh daftar ID siswa di kelas yang sama
            $studentsInClass = \App\Models\User::where('role', 'siswa')
                ->whereHas('siswaProfile', function ($query) use ($namaKelas) {
                    $query->where('kelas', $namaKelas);
                })
                ->pluck('id');

            // Hitung rata-rata nilai akhir per siswa di kelas tersebut lalu urutkan descending (menurun)
            $averages = Nilai::whereIn('siswa_id', $studentsInClass)
                ->groupBy('siswa_id')
                ->selectRaw('siswa_id, avg(nilai) as avg_score')
                ->orderBy('avg_score', 'desc')
                ->get();

            // Telusuri peringkat siswa saat ini di dalam array averages
            $rank = 1;
            foreach ($averages as $avg) {
                if ($avg->siswa_id == $siswaId) {
                    $rankingKelas = $rank;
                    break;
                }
                $rank++;
            }
        }

        return view('siswa.nilai', [
            'nilais' => $nilais,
            'averageNilai' => round($averageNilai, 2),
            'maxNilai' => round($maxNilai, 2),
            'minNilai' => round($minNilai, 2),
            'rankingKelas' => $rankingKelas,
            'selectedKategori' => $selectedKategori,
        ]);
    }
}
