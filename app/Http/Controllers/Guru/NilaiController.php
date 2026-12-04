<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use App\Models\BobotNilai;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use App\Exports\NilaiExport;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/**
 * Controller untuk mengelola Nilai Rapor/Akhir Siswa oleh Guru.
 * Menangani rekap UTS, UAS, Tugas, perhitungan rata-rata otomatis, grade huruf (A-D), dan export Excel.
 */
class NilaiController extends Controller
{
    /**
     * Menampilkan daftar nilai siswa berdasarkan pilihan kelas dan mata pelajaran
     * Menyediakan visualisasi statistik performa kelas (Rata-rata, Nilai Tertinggi, Nilai Terendah)
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        $selectedKelas = $request->query('kelas_id');
        $selectedMapel = $request->query('mata_pelajaran_id');
        $selectedKategori = $request->query('kategori'); // all or empty, tugas, uts, uas

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();

        $siswaList = collect();
        $rekapNilai = collect();
        $allNilais = collect();
        $totalSiswa = 0;
        $averageNilai = 0;
        $maxNilai = 0;
        $minNilai = 0;

        $persenTugas = 30;
        $persenUts = 30;
        $persenUas = 40;

        // Hanya hitung statistik jika kelas dan mapel sudah dipilih oleh guru
        if ($selectedKelas && $selectedMapel) {
            $kelasModel = Kelas::find($selectedKelas);
            $mapelModel = MataPelajaran::find($selectedMapel);

            if ($kelasModel && $mapelModel) {
                $namaKelas = $kelasModel->nama_kelas;

                // Load custom weights
                $bobot = BobotNilai::where('kelas_id', $selectedKelas)
                    ->where('mata_pelajaran_id', $selectedMapel)
                    ->first();

                if ($bobot) {
                    $persenTugas = $bobot->persen_tugas;
                    $persenUts = $bobot->persen_uts;
                    $persenUas = $bobot->persen_uas;
                }

                // Mendapatkan daftar siswa terdaftar pada kelas bersangkutan (untuk dropdown manual input)
                $siswaList = User::where('role', 'siswa')
                    ->whereHas('siswaProfile', function ($query) use ($namaKelas) {
                        $query->where('kelas', $namaKelas);
                    })
                    ->with('siswaProfile')
                    ->orderBy('name')
                    ->get();

                // Mengambil rekaman nilai secara langsung dari tabel nilai dengan pengelompokan per siswa
                $rekapNilai = Nilai::where('kelas_id', $selectedKelas)
                    ->where('mata_pelajaran_id', $selectedMapel)
                    ->where('guru_id', auth()->id())
                    ->selectRaw('
                        siswa_id,
                        AVG(CASE WHEN kategori = "tugas" THEN nilai END) as avg_tugas,
                        AVG(CASE WHEN kategori = "uts" THEN nilai END) as avg_uts,
                        AVG(CASE WHEN kategori = "uas" THEN nilai END) as avg_uas,
                        AVG(nilai) as avg_total
                    ')
                    ->groupBy('siswa_id')
                    ->get()
                    ->keyBy('siswa_id');

                $allNilais = Nilai::where('kelas_id', $selectedKelas)
                    ->where('mata_pelajaran_id', $selectedMapel)
                    ->where('guru_id', auth()->id())
                    ->with('ujian')
                    ->get()
                    ->groupBy('siswa_id');

                // Mengolah ringkasan performa nilai kelas
                $totalSiswa = $siswaList->count();
                $averageNilai = $rekapNilai->avg('avg_total') ?? 0;
                $maxNilai = $rekapNilai->max('avg_total') ?? 0;
                $minNilai = $rekapNilai->min('avg_total') ?? 0;
            }
        }

        return view('guru.nilai', [
            'kelas' => $kelas,
            'mataPelajaran' => $mataPelajaran,
            'siswaList' => $siswaList,
            'rekapNilai' => $rekapNilai,
            'allNilais' => $allNilais,
            'totalSiswa' => $totalSiswa,
            'averageNilai' => round($averageNilai, 2),
            'maxNilai' => round($maxNilai, 2),
            'minNilai' => round($minNilai, 2),
            'selectedKelas' => $selectedKelas,
            'selectedMapel' => $selectedMapel,
            'selectedKategori' => $selectedKategori,
            'persenTugas' => $persenTugas,
            'persenUts' => $persenUts,
            'persenUas' => $persenUas,
        ]);
    }

    /**
     * Menyimpan data nilai UTS, UAS, dan tugas siswa baru ke database
     * Secara otomatis menghitung nilai akhir rata-rata dan grade hurufnya
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'siswa_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'siswa'),
            ],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'kategori' => ['required', 'in:tugas,uts,uas'],
            'nilai' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string'],
        ]);

        $validated['guru_id'] = auth()->id();
        $validated['ujian_id'] = null; // manual input

        Nilai::updateOrCreate(
            [
                'siswa_id' => $validated['siswa_id'],
                'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                'kelas_id' => $validated['kelas_id'],
                'kategori' => $validated['kategori'],
                'ujian_id' => null,
            ],
            [
                'guru_id' => $validated['guru_id'],
                'nilai' => $validated['nilai'],
                'catatan' => $validated['catatan'] ?? null,
            ]
        );

        return redirect()
            ->route('guru.nilai.index', [
                'kelas_id' => $request->input('kelas_id'),
                'mata_pelajaran_id' => $request->input('mata_pelajaran_id')
            ])
            ->with('success', 'Nilai siswa berhasil disimpan.');
    }

    /**
     * Memperbarui detail nilai UTS, UAS, dan tugas siswa yang sudah di-input
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Nilai $nilai
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Nilai $nilai): RedirectResponse
    {
        if ($nilai->guru_id !== auth()->id()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'siswa_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'siswa'),
            ],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'kategori' => ['required', 'in:tugas,uts,uas'],
            'nilai' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string'],
        ]);

        $nilai->update([
            'kategori' => $validated['kategori'],
            'nilai' => $validated['nilai'],
            'catatan' => $validated['catatan'],
        ]);

        return redirect()
            ->route('guru.nilai.index', [
                'kelas_id' => $request->input('kelas_id'),
                'mata_pelajaran_id' => $request->input('mata_pelajaran_id')
            ])
            ->with('success', 'Nilai siswa berhasil diperbarui.');
    }

    /**
     * Menghapus rekaman nilai siswa dari database
     * 
     * @param \App\Models\Nilai $nilai
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Nilai $nilai): RedirectResponse
    {
        $kelasId = $nilai->kelas_id;
        $mapelId = $nilai->mata_pelajaran_id;
        
        $nilai->delete();

        return redirect()
            ->route('guru.nilai.index', [
                'kelas_id' => $kelasId,
                'mata_pelajaran_id' => $mapelId
            ])
            ->with('success', 'Nilai siswa berhasil dihapus.');
    }

    /**
     * Melakukan export rekapitulasi nilai rapor kelas/mapel ke dalam berkas Excel (.xlsx)
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export(Request $request): BinaryFileResponse
    {
        $kelasId = $request->query('kelas_id');
        $mapelId = $request->query('mata_pelajaran_id');
        $kategori = $request->query('kategori');

        $kelasModel = Kelas::find($kelasId);
        $mapelModel = MataPelajaran::find($mapelId);

        $className = $kelasModel ? $kelasModel->nama_kelas : 'Kelas';
        $subjectName = $mapelModel ? $mapelModel->nama_mapel : 'Mapel';
        
        $filename = 'Rekap_Nilai_' . str_replace(' ', '_', $className) . '_' . str_replace(' ', '_', $subjectName) . '_' . date('d-m-Y') . '.xlsx';

        return Excel::download(new NilaiExport($kelasId, $mapelId, $kategori), $filename);
    }

    /**
     * Melakukan export rekapitulasi nilai rapor kelas/mapel ke dalam berkas PDF
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function exportPdf(Request $request): Response
    {
        $kelasId = $request->query('kelas_id');
        $mapelId = $request->query('mata_pelajaran_id');
        $kategori = $request->query('kategori');

        $kelasModel = Kelas::find($kelasId);
        $mapelModel = MataPelajaran::find($mapelId);

        if (!$kelasModel || !$mapelModel) {
            abort(404, 'Kelas atau Mata Pelajaran tidak ditemukan.');
        }

        $namaKelas = $kelasModel->nama_kelas;

        // Mendapatkan daftar siswa terdaftar pada kelas bersangkutan
        $siswaList = User::where('role', 'siswa')
            ->whereHas('siswaProfile', function ($query) use ($namaKelas) {
                $query->where('kelas', $namaKelas);
            })
            ->with('siswaProfile')
            ->orderBy('name')
            ->get();

        // Mengambil rekaman nilai secara langsung dari tabel nilai dengan pengelompokan per siswa
        $rekapNilai = Nilai::where('kelas_id', $kelasId)
            ->where('mata_pelajaran_id', $mapelId)
            ->where('guru_id', auth()->id())
            ->selectRaw('
                siswa_id,
                AVG(CASE WHEN kategori = "tugas" THEN nilai END) as avg_tugas,
                AVG(CASE WHEN kategori = "uts" THEN nilai END) as avg_uts,
                AVG(CASE WHEN kategori = "uas" THEN nilai END) as avg_uas,
                AVG(nilai) as avg_total
            ')
            ->groupBy('siswa_id')
            ->get()
            ->keyBy('siswa_id');

        $allNilais = Nilai::where('kelas_id', $kelasId)
            ->where('mata_pelajaran_id', $mapelId)
            ->where('guru_id', auth()->id())
            ->with('ujian')
            ->get()
            ->groupBy('siswa_id');

        // Mengolah ringkasan performa nilai kelas
        $averageNilai = $rekapNilai->avg('avg_total') ?? 0;
        $maxNilai = $rekapNilai->max('avg_total') ?? 0;
        $minNilai = $rekapNilai->min('avg_total') ?? 0;

        $pdf = Pdf::loadView('guru.report.nilai_pdf', [
            'kelas' => $kelasModel,
            'mapel' => $mapelModel,
            'siswaList' => $siswaList,
            'rekapNilai' => $rekapNilai,
            'allNilais' => $allNilais,
            'averageNilai' => round($averageNilai, 2),
            'maxNilai' => round($maxNilai, 2),
            'minNilai' => round($minNilai, 2),
            'kategori' => $kategori,
        ]);

        $pdf->setPaper('a4', 'landscape');

        $filename = 'Rekap_Nilai_' . str_replace(' ', '_', $kelasModel->nama_kelas) . '_' . str_replace(' ', '_', $mapelModel->nama_mapel) . '_' . date('d-m-Y') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Konversi nilai akhir berupa desimal/angka menjadi huruf mutu / grade predikat
     * 
     * @param float $score
     * @return string
     */
    private function calculateGrade(float $score): string
    {
        if ($score >= 90.0) {
            return 'A';
        } elseif ($score >= 80.0) {
            return 'B';
        } elseif ($score >= 70.0) {
            return 'C';
        } else {
            return 'D';
        }
    }

    /**
     * Menyimpan atau memperbarui konfigurasi bobot nilai (persentase) kelas/mapel
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeBobot(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'persen_tugas' => ['required', 'integer', 'min:0', 'max:100'],
            'persen_uts' => ['required', 'integer', 'min:0', 'max:100'],
            'persen_uas' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $total = $validated['persen_tugas'] + $validated['persen_uts'] + $validated['persen_uas'];
        if ($total !== 100) {
            return back()->withErrors([
                'persen_tugas' => 'Total persentase bobot harus tepat 100% (saat ini: ' . $total . '%).',
            ]);
        }

        $validated['guru_id'] = auth()->id();

        BobotNilai::updateOrCreate(
            [
                'kelas_id' => $validated['kelas_id'],
                'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            ],
            $validated
        );

        // Rekalkulasi semua nilai tersimpan untuk kelas dan mapel ini
        $existingNilaiList = Nilai::where('kelas_id', $validated['kelas_id'])
            ->where('mata_pelajaran_id', $validated['mata_pelajaran_id'])
            ->get();

        foreach ($existingNilaiList as $nilai) {
            $nilaiAkhir = ($nilai->tugas * $validated['persen_tugas'] + $nilai->uts * $validated['persen_uts'] + $nilai->uas * $validated['persen_uas']) / 100;
            $nilai->nilai_akhir = $nilaiAkhir;
            $nilai->grade = $this->calculateGrade($nilaiAkhir);
            $nilai->save();
        }

        return redirect()
            ->route('guru.nilai.index', [
                'kelas_id' => $validated['kelas_id'],
                'mata_pelajaran_id' => $validated['mata_pelajaran_id']
            ])
            ->with('success', 'Persentase bobot nilai berhasil diperbarui.');
    }
}
