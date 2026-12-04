<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller untuk mengelola Tugas belajar siswa oleh Guru.
 * Menangani pembuatan tugas untuk beberapa kelas, penilaian/grade jawaban siswa, dan download berkas tugas.
 */
class TugasController extends Controller
{
    /**
     * Menampilkan halaman daftar seluruh tugas yang dibuat oleh guru bersangkutan
     * Dilengkapi rekap statistik tugas aktif, selesai, dan menunggu penilaian
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        $guruId = auth()->id();

        // Rekapitulasi statistik tugas
        $totalTugas = Tugas::where('guru_id', $guruId)->count();
        $tugasAktif = Tugas::where('guru_id', $guruId)->where('status', 'Aktif')->count();
        $menungguPenilaian = PengumpulanTugas::whereHas('tugas', function ($query) use ($guruId) {
            $query->where('guru_id', $guruId);
        })->where('status', 'Sudah Mengumpulkan')->count();
        $tugasSelesai = Tugas::where('guru_id', $guruId)->where('status', 'Ditutup')->count();

        // Mengambil semua tugas dengan jumlah pengumpulan dari siswa
        $tugasList = Tugas::where('guru_id', $guruId)
            ->with(['kelas', 'mataPelajaran'])
            ->withCount([
                'pengumpulanTugas as jumlah_pengumpulan' => function ($query) {
                    $query->where('status', '!=', 'Belum Mengumpulkan');
                }
            ])
            ->latest()
            ->get();

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();

        return view('guru.tugas', [
            'tugasList' => $tugasList,
            'kelas' => $kelas,
            'mataPelajaran' => $mataPelajaran,
            'totalTugas' => $totalTugas,
            'tugasAktif' => $tugasAktif,
            'menungguPenilaian' => $menungguPenilaian,
            'tugasSelesai' => $tugasSelesai,
            'formMode' => 'create',
            'selectedTugas' => null,
        ]);
    }

    /**
     * Menyimpan data tugas baru dan membagikannya ke beberapa kelas sekaligus
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Normalisasi kelas_id tunggal menjadi format array
        if ($request->has('kelas_id') && ! $request->has('kelas_ids')) {
            $request->merge(['kelas_ids' => [$request->kelas_id]]);
        }

        if ($request->has('kelas_ids')) {
            $kelasIds = array_values(array_filter(array_unique($request->kelas_ids)));
            $request->merge(['kelas_ids' => $kelasIds]);
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'kelas_ids' => ['required', 'array'],
            'kelas_ids.*' => ['required', 'exists:kelas,id', 'distinct'],
            'deskripsi' => ['required', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'deadline' => ['required', 'date', 'after:tanggal_mulai'],
            'file_lampiran' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'status' => ['required', 'in:Draft,Aktif,Ditutup'],
            'redirect_kelas_id' => ['nullable', 'exists:kelas,id'],
            'redirect_mapel_id' => ['nullable', 'exists:mata_pelajaran,id'],
        ]);

        $validated['guru_id'] = auth()->id();
        $validated['tanggal_mulai'] = Carbon::parse($validated['tanggal_mulai']);
        $validated['deadline'] = Carbon::parse($validated['deadline']);
        $redirectClassId = $request->input('redirect_kelas_id', $validated['kelas_ids'][0]);
        $redirectMapelId = $request->input('redirect_mapel_id', $validated['mata_pelajaran_id']);
        unset($validated['redirect_kelas_id'], $validated['redirect_mapel_id']);

        // Mengunggah file lampiran tugas jika disematkan
        if ($request->hasFile('file_lampiran')) {
            $path = $request->file('file_lampiran')->store('tugas', 'public');
            $validated['file_lampiran'] = basename($path);
        }

        $createdCount = 0;
        // Salin tugas ke setiap kelas paralel yang dicentang
        foreach ($validated['kelas_ids'] as $clsId) {
            $exists = Tugas::where('guru_id', $validated['guru_id'])
                ->where('kelas_id', $clsId)
                ->where('mata_pelajaran_id', $validated['mata_pelajaran_id'])
                ->where('judul', $validated['judul'])
                ->where('deadline', $validated['deadline'])
                ->exists();

            if ($exists) {
                continue;
            }

            $data = $validated;
            unset($data['kelas_ids']);
            $data['kelas_id'] = $clsId;
            Tugas::create($data);
            $createdCount++;
        }

        // Hapus file fisik jika semua penyimpanan tugas gagal (misal duplikat)
        if ($createdCount === 0 && isset($validated['file_lampiran'])) {
            Storage::disk('public')->delete('tugas/' . $validated['file_lampiran']);
            Storage::delete('public/tugas/' . $validated['file_lampiran']);
        }

        return $this->redirectToClassTugas($redirectClassId, $redirectMapelId)
            ->with('success', $createdCount > 0 ? 'Tugas berhasil ditambahkan.' : 'Tugas dengan judul dan deadline yang sama sudah ada.');
    }

    /**
     * Menampilkan detail tugas beserta rekap jawaban/pengumpulan dari seluruh siswa di kelas tersebut
     * 
     * @param \App\Models\Tugas $tugas
     * @return \Illuminate\View\View
     */
    public function show(Tugas $tugas): View
    {
        if (! $this->canAccessTugas($tugas)) {
            abort(403, 'Anda tidak memiliki akses ke tugas ini.');
        }

        $tugas->load(['kelas', 'mataPelajaran']);
        $namaKelas = $tugas->kelas->nama_kelas;

        // Ambil daftar seluruh siswa di kelas ini untuk dicek status pengumpulannya
        $siswaList = User::where('role', 'siswa')
            ->whereHas('siswaProfile', function ($query) use ($namaKelas) {
                $query->where('kelas', $namaKelas);
            })
            ->with(['siswaProfile'])
            ->get();

        // Ambil semua pengumpulan jawaban siswa
        $submissions = PengumpulanTugas::where('tugas_id', $tugas->id)
            ->with('siswa')
            ->get()
            ->keyBy('siswa_id');

        return view('guru.tugas-detail', [
            'tugas' => $tugas,
            'siswaList' => $siswaList,
            'submissions' => $submissions,
        ]);
    }

    /**
     * Membuka halaman manajemen tugas dengan form edit untuk tugas tertentu terisi
     * 
     * @param \App\Models\Tugas $tugas
     * @return \Illuminate\View\View
     */
    public function edit(Tugas $tugas): View
    {
        $guruId = auth()->id();

        $totalTugas = Tugas::where('guru_id', $guruId)->count();
        $tugasAktif = Tugas::where('guru_id', $guruId)->where('status', 'Aktif')->count();
        $menungguPenilaian = PengumpulanTugas::whereHas('tugas', function ($query) use ($guruId) {
            $query->where('guru_id', $guruId);
        })->where('status', 'Sudah Mengumpulkan')->count();
        $tugasSelesai = Tugas::where('guru_id', $guruId)->where('status', 'Ditutup')->count();

        $tugasList = Tugas::where('guru_id', $guruId)
            ->with(['kelas', 'mataPelajaran'])
            ->withCount([
                'pengumpulanTugas as jumlah_pengumpulan' => function ($query) {
                    $query->where('status', '!=', 'Belum Mengumpulkan');
                }
            ])
            ->latest()
            ->get();

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();

        return view('guru.tugas', [
            'tugasList' => $tugasList,
            'kelas' => $kelas,
            'mataPelajaran' => $mataPelajaran,
            'totalTugas' => $totalTugas,
            'tugasAktif' => $tugasAktif,
            'menungguPenilaian' => $menungguPenilaian,
            'tugasSelesai' => $tugasSelesai,
            'formMode' => 'edit',
            'selectedTugas' => $tugas,
        ]);
    }

    /**
     * Memperbarui data tugas. Mendukung ubah secara global (ke semua kelas) atau local (kelas ini saja)
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Tugas $tugas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Tugas $tugas): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'deskripsi' => ['required', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'deadline' => ['required', 'date', 'after:tanggal_mulai'],
            'file_lampiran' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'status' => ['required', 'in:Draft,Aktif,Ditutup'],
            'edit_type' => ['required', 'in:global,local'],
            'redirect_mapel_id' => ['nullable', 'exists:mata_pelajaran,id'],
        ]);

        $originalFileLampiran = $tugas->file_lampiran;
        $newFileUploaded = false;
        if ($request->hasFile('file_lampiran')) {
            $path = $request->file('file_lampiran')->store('tugas', 'public');
            $originalFileLampiran = basename($path);
            $newFileUploaded = true;
        }

        // Tipe Edit 1: GLOBAL (Ubah detail tugas di seluruh kelas paralel yang memiliki file/judul tugas sama)
        if ($request->edit_type === 'global') {
            $query = Tugas::where('guru_id', auth()->id());
            if ($tugas->file_lampiran) {
                $query->where('file_lampiran', $tugas->file_lampiran);
            } else {
                $query->where('judul', $tugas->judul);
            }
            $sharedTugasIds = $query->pluck('id')->toArray();

            $updateData = [
                'judul' => $validated['judul'],
                'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                'deskripsi' => $validated['deskripsi'],
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'deadline' => $validated['deadline'],
                'status' => $validated['status'],
                'file_lampiran' => $originalFileLampiran,
            ];

            Tugas::whereIn('id', $sharedTugasIds)->update($updateData);

            // Bersihkan file lama jika file baru diupload dan file lama tidak dipakai record lain
            if ($newFileUploaded && $tugas->file_lampiran) {
                $otherCount = Tugas::where('file_lampiran', $tugas->file_lampiran)->count();
                if ($otherCount === 0) {
                    Storage::disk('public')->delete('tugas/' . $tugas->file_lampiran);
                    Storage::delete('public/tugas/' . $tugas->file_lampiran);
                }
            }
        // Tipe Edit 2: LOCAL (Ubah tugas di kelas ini saja, memisahkan dari keterkaitan global)
        } else {
            $judul = $validated['judul'];
            $kelasName = $tugas->kelas->nama_kelas;
            if (!str_contains($judul, $kelasName)) {
                $judul .= " - " . $kelasName;
            }

            $updateData = [
                'judul' => $judul,
                'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                'deskripsi' => $validated['deskripsi'],
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'deadline' => $validated['deadline'],
                'status' => $validated['status'],
                'file_lampiran' => $originalFileLampiran,
            ];

            if ($newFileUploaded && $tugas->file_lampiran) {
                $otherCount = Tugas::where('file_lampiran', $tugas->file_lampiran)
                    ->where('id', '!=', $tugas->id)
                    ->count();
                if ($otherCount === 0) {
                    Storage::disk('public')->delete('tugas/' . $tugas->file_lampiran);
                    Storage::delete('public/tugas/' . $tugas->file_lampiran);
                }
            }

            $tugas->update($updateData);
        }

        return $this->redirectToClassTugas($tugas->kelas_id, $request->input('redirect_mapel_id', $validated['mata_pelajaran_id']))
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    /**
     * Menghapus tugas beserta file lampirannya dari database dan disk storage
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Tugas $tugas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, Tugas $tugas): RedirectResponse
    {
        $kelasId = $tugas->kelas_id;
        $mapelId = $request->input('redirect_mapel_id', $tugas->mata_pelajaran_id);
        $fileLampiran = $tugas->file_lampiran;

        $tugas->delete();

        // Bersihkan file fisik di storage jika file ini tidak digunakan oleh tugas lain
        if ($fileLampiran) {
            $otherCount = Tugas::where('file_lampiran', $fileLampiran)->count();
            if ($otherCount === 0) {
                Storage::disk('public')->delete('tugas/' . $fileLampiran);
                Storage::delete('public/tugas/' . $fileLampiran);
            }
        }

        return $this->redirectToClassTugas($kelasId, $mapelId)
            ->with('success', 'Tugas berhasil dihapus.');
    }

    /**
     * Helper untuk menangani pengalihan rute kembali ke menu tugas kelas
     * 
     * @param int $kelasId
     * @param int|null $mapelId
     * @return \Illuminate\Http\RedirectResponse
     */
    private function redirectToClassTugas($kelasId, $mapelId = null): RedirectResponse
    {
        if ($mapelId) {
            return redirect()->route('guru.kelas.mapel.tugas', [$kelasId, $mapelId]);
        }

        return redirect()->route('guru.kelas.tugas', $kelasId);
    }

    /**
     * Memberi nilai (grade) dan komentar feedback pada file jawaban pengumpulan tugas siswa
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Tugas $tugas
     * @param \App\Models\PengumpulanTugas $pengumpulan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function grade(Request $request, Tugas $tugas, PengumpulanTugas $pengumpulan): RedirectResponse
    {
        if (! $this->canAccessTugas($tugas) || $pengumpulan->tugas_id !== $tugas->id) {
            abort(403, 'Anda tidak memiliki akses ke pengumpulan ini.');
        }

        $validated = $request->validate([
            'nilai' => ['required', 'integer', 'min:0', 'max:100'],
            'feedback_guru' => ['nullable', 'string'],
        ]);

        $pengumpulan->update([
            'nilai' => $validated['nilai'],
            'feedback_guru' => $validated['feedback_guru'],
            'status' => 'Dinilai',
        ]);

        return redirect()
            ->route('guru.tugas.show', $tugas)
            ->with('success', 'Nilai dan feedback berhasil disimpan.');
    }

    /**
     * Membuka dokumen pengerjaan tugas milik siswa secara langsung/inline (biasanya PDF/Gambar)
     * 
     * @param \App\Models\Tugas $tugas
     * @param \App\Models\PengumpulanTugas $pengumpulan
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function previewPengumpulan(Tugas $tugas, PengumpulanTugas $pengumpulan): StreamedResponse
    {
        if (! $this->canAccessTugas($tugas) || $pengumpulan->tugas_id !== $tugas->id) {
            abort(403, 'Anda tidak memiliki akses ke pengumpulan ini.');
        }

        return $this->respondPengumpulanFile($pengumpulan);
    }

    /**
     * Mengunduh file dokumen jawaban tugas milik siswa
     * 
     * @param \App\Models\Tugas $tugas
     * @param \App\Models\PengumpulanTugas $pengumpulan
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function downloadPengumpulan(Tugas $tugas, PengumpulanTugas $pengumpulan): StreamedResponse
    {
        if (! $this->canAccessTugas($tugas) || $pengumpulan->tugas_id !== $tugas->id) {
            abort(403, 'Anda tidak memiliki akses ke pengumpulan ini.');
        }

        return $this->respondPengumpulanFile($pengumpulan, true);
    }

    /**
     * Pengamanan: Memvalidasi apakah guru memiliki hak akses untuk melihat tugas ini (berdasarkan jadwal)
     * 
     * @param \App\Models\Tugas $tugas
     * @return bool
     */
    private function canAccessTugas(Tugas $tugas): bool
    {
        $guruId = auth()->id();

        if ((int) $tugas->guru_id === (int) $guruId) {
            return true;
        }

        $tugas->loadMissing('kelas');

        if (! $tugas->kelas) {
            return false;
        }

        return JadwalPelajaran::where('guru_id', $guruId)
            ->where('kelas', $tugas->kelas->nama_kelas)
            ->where('mata_pelajaran_id', $tugas->mata_pelajaran_id)
            ->exists();
    }

    /**
     * Helper untuk mengambil data file jawaban siswa dan meresponsnya sebagai download atau inline preview
     * 
     * @param \App\Models\PengumpulanTugas $pengumpulan
     * @param bool $forceDownload
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    private function respondPengumpulanFile(PengumpulanTugas $pengumpulan, bool $forceDownload = false): StreamedResponse
    {
        if (! $pengumpulan->file_jawaban) {
            abort(404, 'File jawaban tidak tersedia.');
        }

        $path = 'jawaban/' . $pengumpulan->file_jawaban;

        if (! Storage::disk('public')->exists($path)) {
            abort(404, 'File jawaban tidak ditemukan.');
        }

        $mimeType = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
        $previewableTypes = [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        // Preview langsung jika tipe file adalah PDF atau gambar dan tidak di-force download
        if (! $forceDownload && in_array($mimeType, $previewableTypes, true)) {
            return Storage::disk('public')->response($path, $pengumpulan->file_jawaban, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . addslashes($pengumpulan->file_jawaban) . '"',
            ]);
        }

        return Storage::disk('public')->download($path, $pengumpulan->file_jawaban);
    }
}
