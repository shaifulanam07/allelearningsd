<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Ujian;
use App\Models\SoalUjian;
use App\Models\HasilUjian;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller untuk mengelola kegiatan Ujian Online dari sisi Siswa.
 * Menangani daftar ujian aktif, verifikasi token/waktu akses, render soal ujian, dan penilaian jawaban otomatis.
 */
class UjianController extends Controller
{
    /**
     * Menampilkan daftar seluruh ujian aktif yang terjadwal untuk kelas siswa tersebut
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;
        $kelas = $siswaProfile ? $siswaProfile->kelas : null;

        $ujianList = collect();
        $submissions = collect();

        if ($kelas) {
            $kelasModel = Kelas::where('nama_kelas', $kelas)->first();
            if ($kelasModel) {
                // Ambil paket ujian berstatus aktif yang ditujukan untuk kelas siswa ini
                $ujianList = Ujian::where('kelas_id', $kelasModel->id)
                    ->where('status', 'Aktif')
                    ->with(['mataPelajaran', 'guru'])
                    ->latest()
                    ->get();

                // Ambil hasil nilai ujian yang sudah dikerjakan siswa
                $submissions = HasilUjian::where('siswa_id', $siswa->id)
                    ->get()
                    ->keyBy('ujian_id');
            }
        }

        return view('siswa.ujian.index', [
            'ujianList' => $ujianList,
            'submissions' => $submissions,
            'kelas' => $kelas,
        ]);
    }

    /**
     * Menampilkan petunjuk pengerjaan (halaman instruksi) sebelum mulai ujian
     * 
     * @param \App\Models\Ujian $ujian
     * @return \Illuminate\View\View
     */
    public function show(Ujian $ujian): View
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;
        $kelas = $siswaProfile ? $siswaProfile->kelas : null;

        // Pengamanan: Validasi kelayakan akses kelas siswa ke ujian ini
        $this->ensureStudentCanAccessUjian($ujian, $kelas);

        $ujian->load(['mataPelajaran', 'guru', 'soalUjian']);

        $submission = HasilUjian::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        // Hitung status kesiapan pengerjaan (belum mulai, sedang aktif, atau sudah selesai)
        $availability = $this->examAvailability($ujian, $submission !== null);

        return view('siswa.ujian.show', [
            'ujian' => $ujian,
            'submission' => $submission,
            'kelas' => $kelas,
            'availability' => $availability,
            'waktuSelesai' => $this->endsAt($ujian),
        ]);
    }

    /**
     * Membuka halaman pengerjaan soal ujian bergambar, dengan acak soal/opsi jika diaktifkan
     * 
     * @param \App\Models\Ujian $ujian
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function kerjakan(Ujian $ujian): View|RedirectResponse
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;
        $kelas = $siswaProfile ? $siswaProfile->kelas : null;

        $this->ensureStudentCanAccessUjian($ujian, $kelas);

        // Cari record pengerjaan
        $submission = HasilUjian::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        $availability = $this->examAvailability($ujian, $submission !== null);
        if (! $availability['can_start']) {
            return redirect()
                ->route('siswa.ujian.show', $ujian)
                ->with('error', $availability['message']);
        }

        $ujian->load(['mataPelajaran', 'guru']);
        $soals = SoalUjian::where('ujian_id', $ujian->id)->get();

        if ($soals->isEmpty()) {
            return redirect()
                ->route('siswa.ujian.show', $ujian)
                ->with('error', 'Bank soal untuk ujian ini masih kosong. Silakan hubungi guru Anda.');
        }

        return view('siswa.ujian.kerjakan', [
            'ujian' => $ujian,
            'soals' => $soals,
            'kelas' => $kelas,
            // Sisa durasi ujian dalam satuan detik untuk dikontrol countdown JavaScript di UI
            'remainingSeconds' => (int) max(now('Asia/Jakarta')->diffInSeconds($this->endsAt($ujian), false), 1),
        ]);
    }

    /**
     * Mengoreksi pilihan jawaban siswa, mengkalkulasi skor, dan menyimpan lembar hasil ujian
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Ujian $ujian
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submit(Request $request, Ujian $ujian): RedirectResponse
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;
        $kelas = $siswaProfile ? $siswaProfile->kelas : null;

        $this->ensureStudentCanAccessUjian($ujian, $kelas);

        // Validasi duplikasi pengerjaan
        $existing = HasilUjian::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        if ($existing) {
            return redirect()
                ->route('siswa.ujian.show', $ujian)
                ->with('error', 'Anda sudah mengumpulkan ujian ini.');
        }

        $availability = $this->examAvailability($ujian, false);
        if (! $availability['can_start']) {
            return redirect()
                ->route('siswa.ujian.show', $ujian)
                ->with('error', $availability['message']);
        }

        $soals = SoalUjian::where('ujian_id', $ujian->id)->get();
        $totalSoal = $soals->count();
        $benar = 0;
        $salah = 0;

        // Ambil array jawaban dari form pengerjaan
        $userAnswers = $request->input('answers', []); // format: [soal_id => opsi_pilihan]

        // Evaluasi jawaban benar dan salah
        foreach ($soals as $soal) {
            $selected = $userAnswers[$soal->id] ?? null;
            if ($selected === $soal->jawaban_benar) {
                $benar++;
            } else {
                $salah++;
            }
        }

        // Kalkulasi skor dengan batas maksimum 100
        $nilai = $totalSoal > 0 ? round(($benar / $totalSoal) * 100, 2) : 0;

        \Illuminate\Support\Facades\DB::transaction(function () use ($ujian, $siswa, $benar, $salah, $nilai) {
            HasilUjian::create([
                'ujian_id' => $ujian->id,
                'siswa_id' => $siswa->id,
                'benar' => $benar,
                'salah' => $salah,
                'nilai' => $nilai,
            ]);

            \App\Models\Nilai::updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'ujian_id' => $ujian->id,
                ],
                [
                    'guru_id' => $ujian->guru_id,
                    'mata_pelajaran_id' => $ujian->mata_pelajaran_id,
                    'kelas_id' => $ujian->kelas_id,
                    'kategori' => $ujian->kategori,
                    'nilai' => (int) $nilai,
                ]
            );
        });

        return redirect()
            ->route('siswa.ujian.show', $ujian)
            ->with('success', 'Ujian berhasil diselesaikan dan dikumpulkan.');
    }

    /**
     * Pengamanan: Memastikan siswa berhak mengakses ujian berdasarkan parameter kelas & status publish
     * 
     * @param \App\Models\Ujian $ujian
     * @param string|null $kelas
     * @return void
     */
    private function ensureStudentCanAccessUjian(Ujian $ujian, ?string $kelas): void
    {
        if (
            ! $kelas
            || ! $ujian->kelas
            || $ujian->kelas->nama_kelas !== $kelas
            || $ujian->status !== 'Aktif'
        ) {
            abort(403, 'Anda tidak memiliki akses ke ujian ini.');
        }
    }

    /**
     * Mendapatkan waktu batas akhir ujian ditutup
     * 
     * @param \App\Models\Ujian $ujian
     * @return \Carbon\Carbon
     */
    private function endsAt(Ujian $ujian)
    {
        return $ujian->waktu_selesai_otomatis;
    }

    /**
     * Helper untuk menganalisis status ketersediaan ujian (sudah dikerjakan, belum mulai, atau sudah ditutup)
     * 
     * @param \App\Models\Ujian $ujian
     * @param bool $alreadySubmitted
     * @return array
     */
    private function examAvailability(Ujian $ujian, bool $alreadySubmitted): array
    {
        if ($alreadySubmitted) {
            return [
                'status' => 'Sudah Dikerjakan',
                'can_start' => false,
                'message' => 'Anda sudah mengerjakan ujian ini.',
                'badge' => 'badge-aktif',
            ];
        }

        $now = now('Asia/Jakarta');
        $startsAt = $ujian->waktu_mulai_ujian;
        $endsAt = $this->endsAt($ujian);

        if ($now->isBefore($startsAt)) {
            return [
                'status' => 'Ujian Belum Dimulai',
                'can_start' => false,
                'message' => 'Ujian belum dimulai. Ujian dapat dikerjakan mulai ' . $startsAt->translatedFormat('d M Y, H:i') . ' WIB.',
                'badge' => 'badge-draft',
            ];
        }

        if ($now->greaterThanOrEqualTo($endsAt)) {
            return [
                'status' => 'Ujian Ditutup',
                'can_start' => false,
                'message' => 'Ujian sudah ditutup.',
                'badge' => 'badge-libur',
            ];
        }

        return [
            'status' => 'Siap Dikerjakan',
            'can_start' => true,
            'message' => 'Ujian sedang berlangsung.',
            'badge' => 'badge-selesai',
        ];
    }
}
