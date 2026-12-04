<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller untuk mengelola data Kelas sekolah oleh Administrator
 */
class KelasController extends Controller
{
    /**
     * Menampilkan daftar semua kelas yang terdaftar
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        return view('admin.kelas', [
            'kelas' => Kelas::orderBy('nama_kelas')->get(),
        ]);
    }

    /**
     * Menyimpan data kelas baru ke database
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        Kelas::create($this->validateKelas($request));

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Memperbarui nama kelas dan menyinkronkan perubahan ke jadwal pelajaran terkait
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Kelas $kelas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $validated = $this->validateKelas($request, $kelas);
        $namaKelasLama = $kelas->nama_kelas;

        // Melakukan update kelas & jadwal pelajaran secara atomic menggunakan database transaction
        DB::transaction(function () use ($kelas, $validated, $namaKelasLama) {
            $kelas->update($validated);

            // Perbarui juga data nama kelas pada tabel jadwal pelajaran agar tetap sinkron
            JadwalPelajaran::where('kelas', $namaKelasLama)
                ->update(['kelas' => $validated['nama_kelas']]);
        });

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    /**
     * Menghapus data kelas dari database (dengan validasi ketergantungan)
     * 
     * @param \App\Models\Kelas $kelas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Kelas $kelas): RedirectResponse
    {
        // Proteksi: Mencegah penghapusan jika kelas masih dikaitkan dengan jadwal pelajaran
        if (JadwalPelajaran::where('kelas', $kelas->nama_kelas)->exists()) {
            return back()->withErrors([
                'delete' => 'Kelas tidak bisa dihapus karena masih dipakai pada jadwal pelajaran.',
            ]);
        }

        $kelas->delete();

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }

    /**
     * Melakukan validasi input form nama kelas (dan mengecek keunikan nama kelas)
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Kelas|null $kelas
     * @return array
     */
    private function validateKelas(Request $request, ?Kelas $kelas = null): array
    {
        return $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kelas', 'nama_kelas')->ignore($kelas),
            ],
        ]);
    }
}
