<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller untuk mengelola Tugas dari sudut pandang Siswa.
 * Menangani daftar penugasan kelas, pengunggahan file jawaban (PDF/Word), dan detail feedback guru.
 */
class TugasController extends Controller
{
    /**
     * Menampilkan daftar seluruh tugas yang ditujukan untuk kelas siswa bersangkutan
     * Lengkap dengan indikator status pengumpulan
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;
        $kelas = $siswaProfile ? $siswaProfile->kelas : null;

        $tugasList = collect();
        $submissions = collect();

        if ($kelas) {
            $kelasModel = Kelas::where('nama_kelas', $kelas)->first();
            if ($kelasModel) {
                // Ambil tugas yang statusnya sudah dirilis (bukan draft)
                $tugasList = Tugas::where('kelas_id', $kelasModel->id)
                    ->where('status', '!=', 'Draft')
                    ->with(['mataPelajaran', 'guru'])
                    ->latest()
                    ->get();

                // Ambil riwayat pengerjaan tugas oleh siswa bersangkutan
                $submissions = PengumpulanTugas::where('siswa_id', $siswa->id)
                    ->get()
                    ->keyBy('tugas_id');
            }
        }

        return view('siswa.tugas', [
            'tugasList' => $tugasList,
            'submissions' => $submissions,
            'kelas' => $kelas,
        ]);
    }

    /**
     * Menampilkan deskripsi soal tugas beserta kolom unggah jawaban siswa
     * 
     * @param \App\Models\Tugas $tugas
     * @return \Illuminate\View\View
     */
    public function show(Tugas $tugas): View
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;
        $kelas = $siswaProfile ? $siswaProfile->kelas : null;

        // Pengamanan: Siswa dilarang keras membuka tugas dari kelas paralel lain
        if (!$kelas || !$tugas->kelas || $tugas->kelas->nama_kelas !== $kelas) {
            abort(403, 'Anda tidak memiliki akses ke tugas kelas lain.');
        }

        $tugas->load(['mataPelajaran', 'guru']);

        // Cari data pengerjaan tugas jika siswa sudah mengumpulkan sebelumnya
        $submission = PengumpulanTugas::where('tugas_id', $tugas->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        return view('siswa.tugas-detail', [
            'tugas' => $tugas,
            'submission' => $submission,
            'kelas' => $kelas,
        ]);
    }

    /**
     * Mengunggah dokumen file jawaban tugas ke storage disk public
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Tugas $tugas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submit(Request $request, Tugas $tugas): RedirectResponse
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;
        $kelas = $siswaProfile ? $siswaProfile->kelas : null;

        if (!$kelas || !$tugas->kelas || $tugas->kelas->nama_kelas !== $kelas) {
            abort(403, 'Anda tidak memiliki akses ke tugas kelas lain.');
        }

        // Tolak pengerjaan jika batas waktu/status tugas sudah ditutup oleh guru
        if ($tugas->status === 'Ditutup') {
            return back()->withErrors(['tugas' => 'Tugas ini sudah ditutup dan tidak menerima pengumpulan jawaban.']);
        }

        $request->validate([
            'file_jawaban' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'catatan_siswa' => ['nullable', 'string'],
        ]);

        $submission = PengumpulanTugas::where('tugas_id', $tugas->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        // Tolak pengumpulan ulang jika tugas tersebut sudah dikoreksi/dinilai oleh guru
        if ($submission && $submission->status === 'Dinilai') {
            return back()->withErrors(['tugas' => 'Tugas ini sudah dinilai dan tidak dapat dikumpulkan kembali.']);
        }

        if ($request->hasFile('file_jawaban')) {
            // Berkas disimpan ke folder 'jawaban' di bawah public disk storage
            $path = $request->file('file_jawaban')->store('jawaban', 'public');
            $fileName = basename($path);

            if ($submission) {
                // Hapus berkas jawaban lama agar storage server tidak penuh
                if ($submission->file_jawaban) {
                    Storage::disk('public')->delete('jawaban/' . $submission->file_jawaban);
                    Storage::delete('public/jawaban/' . $submission->file_jawaban);
                }
                $submission->update([
                    'file_jawaban' => $fileName,
                    'catatan_siswa' => $request->catatan_siswa,
                    'tanggal_pengumpulan' => now(),
                    'status' => 'Sudah Mengumpulkan',
                ]);
            } else {
                PengumpulanTugas::create([
                    'tugas_id' => $tugas->id,
                    'siswa_id' => $siswa->id,
                    'file_jawaban' => $fileName,
                    'catatan_siswa' => $request->catatan_siswa,
                    'tanggal_pengumpulan' => now(),
                    'status' => 'Sudah Mengumpulkan',
                ]);
            }
        }

        return redirect()
            ->route('siswa.tugas.show', $tugas)
            ->with('success', 'Tugas berhasil dikumpulkan.');
    }
}
