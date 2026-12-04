<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller untuk mengelola data Mata Pelajaran oleh Administrator
 */
class MataPelajaranController extends Controller
{
    /**
     * Menampilkan daftar semua mata pelajaran
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        return view('admin.mata-pelajaran', [
            'mataPelajaran' => MataPelajaran::orderBy('nama_mapel')->get(),
        ]);
    }

    /**
     * Menyimpan mata pelajaran baru ke database
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        MataPelajaran::create($this->validateMataPelajaran($request));

        return redirect()
            ->route('admin.mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Memperbarui data mata pelajaran di database
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\MataPelajaran $mataPelajaran
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, MataPelajaran $mataPelajaran): RedirectResponse
    {
        $mataPelajaran->update($this->validateMataPelajaran($request, $mataPelajaran));

        return redirect()
            ->route('admin.mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Menghapus data mata pelajaran dari database (dengan validasi ketergantungan)
     * 
     * @param \App\Models\MataPelajaran $mataPelajaran
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(MataPelajaran $mataPelajaran): RedirectResponse
    {
        // Proteksi: Mencegah penghapusan jika mapel sedang digunakan dalam jadwal pelajaran
        if ($mataPelajaran->jadwalPelajaran()->exists()) {
            return back()->withErrors([
                'delete' => 'Mata pelajaran tidak bisa dihapus karena masih dipakai pada jadwal pelajaran.',
            ]);
        }

        $mataPelajaran->delete();

        return redirect()
            ->route('admin.mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    /**
     * Melakukan validasi input form data mata pelajaran (nama mapel unik)
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\MataPelajaran|null $mataPelajaran
     * @return array
     */
    private function validateMataPelajaran(Request $request, ?MataPelajaran $mataPelajaran = null): array
    {
        return $request->validate([
            'nama_mapel' => [
                'required',
                'string',
                'max:255',
                Rule::unique('mata_pelajaran', 'nama_mapel')->ignore($mataPelajaran),
            ],
            'deskripsi' => ['nullable', 'string'],
        ]);
    }
}
