<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\JadwalPelajaran;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk mengelola materi dan tugas Mata Pelajaran dari sudut pandang Siswa.
 * Menyediakan tampilan daftar mapel, detail materi per mapel, status tugas siswa, dan pemetaan ikon.
 */
class MataPelajaranController extends Controller
{
    /**
     * Helper untuk memetakan nama mata pelajaran ke ikon FontAwesome dan kelas CSS warna
     * 
     * @param string $name
     * @return array
     */
    private function getMapelIcon(string $name): array
    {
        $nameLower = strtolower($name);
        
        $maps = [
            'matematika' => ['icon' => 'fa-calculator', 'class' => 'icon-math'],
            'indonesia' => ['icon' => 'fa-book-open', 'class' => 'icon-indo'],
            'alam' => ['icon' => 'fa-flask', 'class' => 'icon-ipa'],
            'ipa' => ['icon' => 'fa-flask', 'class' => 'icon-ipa'],
            'sosial' => ['icon' => 'fa-globe', 'class' => 'icon-ips'],
            'ips' => ['icon' => 'fa-globe', 'class' => 'icon-ips'],
            'pancasila' => ['icon' => 'fa-landmark-flag', 'class' => 'icon-pkn'],
            'pkn' => ['icon' => 'fa-landmark-flag', 'class' => 'icon-pkn'],
            'inggris' => ['icon' => 'fa-language', 'class' => 'icon-eng'],
            'seni' => ['icon' => 'fa-palette', 'class' => 'icon-seni'],
            'budaya' => ['icon' => 'fa-palette', 'class' => 'icon-seni'],
            'jasmani' => ['icon' => 'fa-person-running', 'class' => 'icon-pjok'],
            'pjok' => ['icon' => 'fa-person-running', 'class' => 'icon-pjok'],
            'informatika' => ['icon' => 'fa-laptop-code', 'class' => 'icon-it'],
        ];

        foreach ($maps as $keyword => $config) {
            if (str_contains($nameLower, $keyword)) {
                return $config;
            }
        }

        return ['icon' => 'fa-book', 'class' => 'icon-default'];
    }

    /**
     * Menampilkan menu daftar seluruh mata pelajaran yang terjadwal untuk kelas siswa tersebut
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;

        if (!$siswaProfile) {
            abort(403, 'Profil siswa Anda tidak ditemukan. Silakan hubungi admin.');
        }

        $siswaKelas = $siswaProfile->kelas;
        $kelasModel = Kelas::where('nama_kelas', $siswaKelas)->first();

        $mapelList = collect();

        if ($kelasModel) {
            // Mengambil semua mata pelajaran unik berdasarkan jadwal pelajaran kelas tersebut
            $mapelList = JadwalPelajaran::where('kelas', $siswaKelas)
                ->with('mataPelajaran')
                ->get()
                ->pluck('mataPelajaran')
                ->filter()
                ->unique('id')
                ->sortBy('nama_mapel')
                ->values();

            // Hitung sisa materi dan tugas aktif untuk masing-masing mapel
            foreach ($mapelList as $mapel) {
                $mapel->materi_count = Materi::where('mata_pelajaran_id', $mapel->id)
                    ->where('kelas_id', $kelasModel->id)
                    ->where('status', 'aktif')
                    ->count();

                $mapel->tugas_count = Tugas::where('mata_pelajaran_id', $mapel->id)
                    ->where('kelas_id', $kelasModel->id)
                    ->where('status', '!=', 'Draft')
                    ->count();

                // Dapatkan representasi ikon grafis mapel
                $style = $this->getMapelIcon($mapel->nama_mapel);
                $mapel->icon_class = $style['icon'];
                $mapel->color_class = $style['class'];
                $mapel->slug = strtolower(str_replace(' ', '-', $mapel->nama_mapel));
            }
        }

        return view('siswa.mata-pelajaran', [
            'mapelList' => $mapelList,
            'siswaKelas' => $siswaKelas,
        ]);
    }

    /**
     * Menampilkan detail modul ajar dan list tugas untuk satu mata pelajaran terpilih
     * 
     * @param string $mapel
     * @return \Illuminate\View\View
     */
    public function show(string $mapel): View
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;

        if (!$siswaProfile) {
            abort(403, 'Profil siswa Anda tidak ditemukan.');
        }

        $siswaKelas = $siswaProfile->kelas;
        $kelasModel = Kelas::where('nama_kelas', $siswaKelas)->first();

        if (!$kelasModel) {
            abort(404, 'Kelas siswa tidak ditemukan.');
        }

        // Cari mata pelajaran baik melalui parameter ID numerik maupun string slug nama mapel
        $mapelModel = null;
        if (is_numeric($mapel)) {
            $mapelModel = MataPelajaran::find($mapel);
        } else {
            $mapelModel = MataPelajaran::all()->first(function ($item) use ($mapel) {
                return strtolower(str_replace(' ', '-', $item->nama_mapel)) === strtolower($mapel);
            });
        }

        if (!$mapelModel) {
            abort(404, 'Mata pelajaran tidak ditemukan.');
        }

        // Pengamanan: Cek apakah mapel ini terdaftar di jadwal kelas siswa bersangkutan
        $isScheduled = JadwalPelajaran::where('kelas', $siswaKelas)
            ->where('mata_pelajaran_id', $mapelModel->id)
            ->exists();

        if (!$isScheduled) {
            abort(403, 'Mata pelajaran ini tidak tersedia untuk kelas Anda.');
        }

        // Ambil modul/materi ajar aktif
        $materiList = Materi::with('guru:id,name')
            ->where('mata_pelajaran_id', $mapelModel->id)
            ->where('kelas_id', $kelasModel->id)
            ->where('status', 'aktif')
            ->latest()
            ->get();

        // Ambil penugasan aktif
        $tugasList = Tugas::where('mata_pelajaran_id', $mapelModel->id)
            ->where('kelas_id', $kelasModel->id)
            ->where('status', '!=', 'Draft')
            ->latest()
            ->get();

        // Ambil status pengerjaan siswa untuk semua tugas di atas
        $submissions = PengumpulanTugas::where('siswa_id', $siswa->id)
            ->whereIn('tugas_id', $tugasList->pluck('id'))
            ->get()
            ->keyBy('tugas_id');

        return view('siswa.mapel-detail', [
            'mapel' => $mapelModel,
            'materiList' => $materiList,
            'tugasList' => $tugasList,
            'submissions' => $submissions,
            'siswaKelas' => $siswaKelas,
        ]);
    }
}
