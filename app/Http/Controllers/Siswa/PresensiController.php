<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk mengelola data Presensi/Kehadiran Kelas bagi Siswa.
 * Mengambil rekap kehadiran harian dan memetakan statusnya ke bentuk tabel grid 16 pertemuan.
 */
class PresensiController extends Controller
{
    /**
     * Menampilkan riwayat kehadiran siswa yang dikelompokkan per mata pelajaran
     * Membagi ke dalam pemetaan 16 kolom (pertemuan 1-7, UTS, pertemuan 8-14, UAS)
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $siswa = auth()->user();
        $siswaProfile = $siswa->siswaProfile;

        if (!$siswaProfile) {
            abort(403, 'Profil siswa Anda tidak ditemukan.');
        }

        // Ambil data absensi siswa yang diurutkan dari tanggal paling awal
        $absensiList = Absensi::where('siswa_id', $siswa->id)
            ->with('mataPelajaran')
            ->orderBy('tanggal', 'asc')
            ->get();

        // Mengelompokkan kehadiran berdasarkan mata pelajaran
        $grouped = $absensiList->groupBy('mata_pelajaran_id');
        $presensiData = [];

        foreach ($grouped as $mapelId => $records) {
            $mapel = $records->first()->mataPelajaran;
            if (!$mapel) {
                continue;
            }

            // Menyediakan array berukuran 16 elemen kosong untuk grid tabel:
            // Indeks 0-6: Pertemuan 1 s/d 7 sebelum UTS
            // Indeks 7  : Kolom UTS
            // Indeks 8-14: Pertemuan 8 s/d 14 setelah UTS
            // Indeks 15 : Kolom UAS
            $mappedData = array_fill(0, 16, '');

            foreach ($records as $index => $rec) {
                // Membatasi maksimum hanya mengisi 16 baris kolom
                if ($index >= 16) {
                    break;
                }

                // Memetakan nilai enum status absensi database ke simbol grafis UI
                $symbol = '';
                if ($rec->status === 'hadir') {
                    $symbol = '✓'; // Hadir
                } elseif ($rec->status === 'izin') {
                    $symbol = 'i'; // Izin
                } elseif ($rec->status === 'sakit') {
                    $symbol = '+'; // Sakit
                } elseif ($rec->status === 'alpa') {
                    $symbol = '×'; // Alpa/Tanpa Keterangan
                }

                $mappedData[$index] = $symbol;
            }

            $presensiData[] = [
                'mapel' => $mapel->nama_mapel,
                'data' => $mappedData
            ];
        }

        return view('siswa.presensi', [
            'presensiData' => $presensiData,
            'siswaKelas' => $siswaProfile->kelas,
        ]);
    }
}
