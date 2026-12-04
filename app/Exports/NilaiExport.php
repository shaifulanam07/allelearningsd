<?php

namespace App\Exports;

use App\Models\Nilai;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Class NilaiExport
 * Mengatur format ekspor rekapitulasi nilai rapor kelas/mapel ke berkas Excel (.xlsx).
 */
class NilaiExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $kelasId;
    protected $mapelId;
    protected $kategori;

    /**
     * Konstruktor untuk menginisialisasi parameter kelas dan mata pelajaran yang akan diekspor
     */
    public function __construct($kelasId, $mapelId, $kategori = null)
    {
        $this->kelasId = $kelasId;
        $this->mapelId = $mapelId;
        $this->kategori = $kategori;
    }

    /**
     * Menentukan judul nama sheet di dalam file Excel
     */
    public function title(): string
    {
        return 'Rekap Nilai';
    }

    /**
     * Menentukan baris header kolom paling atas pada tabel Excel
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Tugas',
            'UTS',
            'UAS',
            'Rata-rata',
            'Catatan / Feedback'
        ];
    }

    /**
     * Mengambil kumpulan data nilai siswa yang akan dimasukkan ke baris-baris tabel Excel
     */
    public function collection()
    {
        $kelasModel = Kelas::find($this->kelasId);
        $mapelModel = MataPelajaran::find($this->mapelId);

        if (!$kelasModel || !$mapelModel) {
            return collect();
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
        $rekapNilai = Nilai::where('kelas_id', $this->kelasId)
            ->where('mata_pelajaran_id', $this->mapelId)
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

        $allNilais = Nilai::where('kelas_id', $this->kelasId)
            ->where('mata_pelajaran_id', $this->mapelId)
            ->where('guru_id', auth()->id())
            ->get()
            ->groupBy('siswa_id');

        $data = [];
        foreach ($siswaList as $index => $siswa) {
            $rekap = $rekapNilai->get($siswa->id);
            $tugasVal = $rekap && $rekap->avg_tugas !== null ? round($rekap->avg_tugas, 1) : '-';
            $utsVal = $rekap && $rekap->avg_uts !== null ? round($rekap->avg_uts, 1) : '-';
            $uasVal = $rekap && $rekap->avg_uas !== null ? round($rekap->avg_uas, 1) : '-';
            $totalVal = $rekap && $rekap->avg_total !== null ? round($rekap->avg_total, 1) : '-';

            $riwayat = $allNilais->get($siswa->id) ?? collect();
            $feedbacks = $riwayat->pluck('catatan')->filter(function($val) {
                return !empty(trim($val));
            })->unique();
            $feedbackStr = $feedbacks->isNotEmpty() ? implode('; ', $feedbacks->toArray()) : '-';

            $data[] = [
                $index + 1,
                $siswa->name,
                $tugasVal,
                $utsVal,
                $uasVal,
                $totalVal,
                $feedbackStr
            ];
        }

        return collect($data);
    }

    /**
     * Memberikan format styling tampilan tabel Excel (seperti menebalkan font header & menampilkan garis grid)
     */
    public function styles(Worksheet $sheet): array
    {
        $sheet->setShowGridlines(true);

        return [
            1 => [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ],
            ],
        ];
    }
}
