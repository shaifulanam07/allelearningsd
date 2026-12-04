<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

/**
 * Controller untuk mengelola data Materi Pelajaran oleh Guru.
 * Menangani CRUD materi, pengunggahan file (PDF/PPT/Gambar) dengan pembatasan ukuran, preview, dan salin materi.
 */
class MateriController extends Controller
{
    /**
     * Menampilkan daftar seluruh materi yang diunggah oleh guru
     * Dilengkapi fitur pencarian dan penyaringan berdasarkan mapel, kelas, dan status
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        $guruId = auth()->id();

        // Rekapitulasi statistik materi yang diunggah guru
        $totalMateri = Materi::where('guru_id', $guruId)->count();
        $materiAktif = Materi::where('guru_id', $guruId)->where('status', 'aktif')->count();
        $materiDraft = Materi::where('guru_id', $guruId)->where('status', 'draft')->count();
        $totalUpload = Materi::where('guru_id', $guruId)->count();

        // Query dasar materi milik guru aktif
        $query = Materi::where('guru_id', $guruId)->with(['kelas', 'mataPelajaran']);

        // Filter: Pencarian berdasarkan judul materi, nama mapel, atau nama kelas
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhereHas('mataPelajaran', function ($qm) use ($search) {
                      $qm->where('nama_mapel', 'like', "%{$search}%");
                  })
                  ->orWhereHas('kelas', function ($qk) use ($search) {
                      $qk->where('nama_kelas', 'like', "%{$search}%");
                  });
            });
        }

        // Filter: Dropdown pilihan mata pelajaran
        if ($request->has('filter_mapel') && $request->filter_mapel != '') {
            $query->where('mata_pelajaran_id', $request->filter_mapel);
        }
        // Filter: Dropdown pilihan kelas
        if ($request->has('filter_kelas') && $request->filter_kelas != '') {
            $query->where('kelas_id', $request->filter_kelas);
        }
        // Filter: Dropdown pilihan status publish/draft
        if ($request->has('filter_status') && $request->filter_status != '') {
            $query->where('status', $request->filter_status);
        }

        $materiList = $query->latest()->paginate(10)->withQueryString();

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();

        return view('guru.materi', [
            'materiList' => $materiList,
            'kelas' => $kelas,
            'mataPelajaran' => $mataPelajaran,
            'totalMateri' => $totalMateri,
            'materiAktif' => $materiAktif,
            'materiDraft' => $materiDraft,
            'totalUpload' => $totalUpload,
        ]);
    }

    /**
     * Menyimpan berkas materi baru dan menyalinnya ke beberapa kelas terpilih sekaligus
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Normalisasi kelas_id tunggal menjadi array jika dikirim satu
        if ($request->has('kelas_id') && !$request->has('kelas_ids')) {
            $request->merge(['kelas_ids' => [$request->kelas_id]]);
        }

        if ($request->has('kelas_ids')) {
            $kelasIds = array_values(array_filter(array_unique($request->kelas_ids)));
            $request->merge(['kelas_ids' => $kelasIds]);
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kelas_ids' => 'required|array',
            'kelas_ids.*' => 'required|exists:kelas,id|distinct',
            'status' => 'required|in:aktif,draft',
            'deskripsi' => 'nullable|string',
            'file' => 'required|file',
            'redirect_kelas_id' => 'nullable|exists:kelas,id',
            'redirect_mapel_id' => 'nullable|exists:mata_pelajaran,id',
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $size = $file->getSize(); // Ukuran file dalam satuan byte
        $sizeKb = $size / 1024;

        $maxSize = 0;
        $tipeFile = '';

        // Pembatasan jenis ekstensi file dan ukuran maksimumnya
        if ($extension === 'pdf') {
            $maxSize = 10 * 1024; // Maksimum 10MB
            $tipeFile = 'pdf';
        } elseif (in_array($extension, ['ppt', 'pptx'])) {
            $maxSize = 20 * 1024; // Maksimum 20MB
            $tipeFile = $extension;
        } elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            $maxSize = 5 * 1024; // Maksimum 5MB
            $tipeFile = 'image';
        } else {
            return back()->withErrors(['file' => 'Format file tidak didukung. Harap upload file PDF, PPT, PPTX, atau Gambar (JPG, JPEG, PNG, WEBP).']);
        }

        // Validasi ukuran berkas
        if ($sizeKb > $maxSize) {
            $maxMb = $maxSize / 1024;
            return back()->withErrors(['file' => "Ukuran file untuk tipe ini tidak boleh melebihi {$maxMb}MB."]);
        }

        // Menyimpan file fisik ke storage lokal folder 'materi' di bawah public disk
        $path = $file->store('materi', 'public');

        // Melakukan penyalinan baris record untuk setiap ID Kelas yang dipilih
        foreach ($request->kelas_ids as $clsId) {
            Materi::create([
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'mata_pelajaran_id' => $request->mata_pelajaran_id,
                'kelas_id' => $clsId,
                'guru_id' => auth()->id(),
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
                'tipe_file' => $tipeFile,
                'ukuran_file' => $size,
                'status' => $request->status,
            ]);
        }

        $firstClassId = $request->kelas_ids[0];
        $redirectClassId = $request->input('redirect_kelas_id', $firstClassId);
        $redirectMapelId = $request->input('redirect_mapel_id', $request->mata_pelajaran_id);

        return $this->redirectToClassMateri($redirectClassId, $redirectMapelId)
            ->with('success', 'Materi berhasil diupload.');
    }

    /**
     * Mengembalikan data materi spesifik untuk request API AJAX (tampilan JSON)
     * 
     * @param \App\Models\Materi $materi
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Materi $materi): JsonResponse
    {
        if ($materi->guru_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($materi->load(['kelas', 'mataPelajaran']));
    }

    /**
     * Membuka form edit materi dan mengambil datanya
     * 
     * @param \App\Models\Materi $materi
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit(Materi $materi): JsonResponse
    {
        if ($materi->guru_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($materi->load(['kelas', 'mataPelajaran']));
    }

    /**
     * Memperbarui materi. Mendukung edit global (ke seluruh kelas) atau edit local (kelas ini saja)
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Materi $materi
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Materi $materi): RedirectResponse
    {
        if ($materi->guru_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'status' => 'required|in:aktif,draft',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|file',
            'edit_type' => 'required|in:global,local',
            'redirect_mapel_id' => 'nullable|exists:mata_pelajaran,id',
        ]);

        $originalPathFile = $materi->path_file;
        $originalNamaFile = $materi->nama_file;
        $originalTipeFile = $materi->tipe_file;
        $originalUkuranFile = $materi->ukuran_file;

        $newFileUploaded = false;
        // Jika ada unggahan file pengganti baru
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalExtension());
            $size = $file->getSize();
            $sizeKb = $size / 1024;

            $maxSize = 0;
            $tipeFile = '';

            if ($extension === 'pdf') {
                $maxSize = 10 * 1024;
                $tipeFile = 'pdf';
            } elseif (in_array($extension, ['ppt', 'pptx'])) {
                $maxSize = 20 * 1024;
                $tipeFile = $extension;
            } elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                $maxSize = 5 * 1024;
                $tipeFile = 'image';
            } else {
                return back()->withErrors(['file' => 'Format file tidak didukung. Harap upload file PDF, PPT, PPTX, atau Gambar (JPG, JPEG, PNG, WEBP).']);
            }

            if ($sizeKb > $maxSize) {
                $maxMb = $maxSize / 1024;
                return back()->withErrors(['file' => "Ukuran file untuk tipe ini tidak boleh melebihi {$maxMb}MB."]);
            }

            // Simpan file baru
            $path = $file->store('materi', 'public');
            $originalPathFile = $path;
            $originalNamaFile = $file->getClientOriginalName();
            $originalTipeFile = $tipeFile;
            $originalUkuranFile = $size;
            $newFileUploaded = true;
        }

        // Tipe Edit 1: GLOBAL (Ubah detail di semua kelas paralel yang menggunakan file materi yang sama)
        if ($request->edit_type === 'global') {
            $sharedMateriIds = Materi::where('guru_id', auth()->id())
                ->where('path_file', $materi->path_file)
                ->pluck('id')
                ->toArray();

            $updateData = [
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'mata_pelajaran_id' => $request->mata_pelajaran_id,
                'status' => $request->status,
                'nama_file' => $originalNamaFile,
                'path_file' => $originalPathFile,
                'tipe_file' => $originalTipeFile,
                'ukuran_file' => $originalUkuranFile,
            ];

            Materi::whereIn('id', $sharedMateriIds)->update($updateData);

            // Bersihkan/Hapus file lama dari storage jika tidak ada materi lain yang merujuk file tersebut
            if ($newFileUploaded && $materi->path_file) {
                $otherCount = Materi::where('path_file', $materi->path_file)->count();
                if ($otherCount === 0) {
                    Storage::disk('public')->delete($materi->path_file);
                }
            }
        // Tipe Edit 2: LOCAL (Ubah materi di kelas ini saja, memecah keterkaitan global)
        } else {
            $judul = $request->judul;
            $kelasName = $materi->kelas->nama_kelas;
            if (!str_contains($judul, $kelasName)) {
                $judul .= " - " . $kelasName;
            }

            $updateData = [
                'judul' => $judul,
                'deskripsi' => $request->deskripsi,
                'mata_pelajaran_id' => $request->mata_pelajaran_id,
                'status' => $request->status,
                'nama_file' => $originalNamaFile,
                'path_file' => $originalPathFile,
                'tipe_file' => $originalTipeFile,
                'ukuran_file' => $originalUkuranFile,
            ];

            // Hapus file lama jika file tersebut sudah tidak digunakan oleh materi mana pun di database
            if ($newFileUploaded && $materi->path_file) {
                $otherCount = Materi::where('path_file', $materi->path_file)
                    ->where('id', '!=', $materi->id)
                    ->count();
                if ($otherCount === 0) {
                    Storage::disk('public')->delete($materi->path_file);
                }
            }

            $materi->update($updateData);
        }

        return $this->redirectToClassMateri($materi->kelas_id, $request->input('redirect_mapel_id', $request->mata_pelajaran_id))
            ->with('success', 'Materi berhasil diperbarui.');
    }

    /**
     * Menghapus records materi dari database (dan menghapus file fisik di storage jika tidak dipakai lagi)
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Materi $materi
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, Materi $materi): RedirectResponse
    {
        if ($materi->guru_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $kelasId = $materi->kelas_id;
        $mapelId = $request->input('redirect_mapel_id', $materi->mata_pelajaran_id);
        $pathFile = $materi->path_file;

        $materi->delete();

        // Hanya hapus file di storage disk jika tidak ada materi lain yang menggunakan file ini
        if ($pathFile) {
            $otherCount = Materi::where('path_file', $pathFile)->count();
            if ($otherCount === 0) {
                Storage::disk('public')->delete($pathFile);
            }
        }

        return $this->redirectToClassMateri($kelasId, $mapelId)
            ->with('success', 'Materi berhasil dihapus.');
    }

    /**
     * Helper untuk menangani pengalihan rute kembali ke menu materi kelas
     * 
     * @param int $kelasId
     * @param int|null $mapelId
     * @return \Illuminate\Http\RedirectResponse
     */
    private function redirectToClassMateri($kelasId, $mapelId = null): RedirectResponse
    {
        if ($mapelId) {
            return redirect()->route('guru.kelas.mapel.materi', [$kelasId, $mapelId]);
        }

        return redirect()->route('guru.kelas.materi', $kelasId);
    }

    /**
     * Mengunduh file materi ajar sesuai nama berkas aslinya
     * 
     * @param \App\Models\Materi $materi
     */
    public function download(Materi $materi)
    {
        if ($materi->guru_id !== auth()->id()) {
            abort(403);
        }

        if (!Storage::disk('public')->exists($materi->path_file)) {
            return back()->with('error', 'File tidak ditemukan');
        }

        $path = storage_path('app/public/' . $materi->path_file);
        
        return response()->download($path, $materi->nama_file);
    }

    /**
     * Menampilkan isi berkas materi secara langsung di halaman web (inline preview)
     * 
     * @param \App\Models\Materi $materi
     */
    public function preview(Materi $materi)
    {
        if (!Storage::disk('public')->exists($materi->path_file)) {
            abort(404, 'File tidak ditemukan');
        }

        $path = Storage::disk('public')->path($materi->path_file);
        $mimeType = Storage::disk('public')->mimeType($materi->path_file);

        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $materi->nama_file . '"'
        ]);
    }
}
