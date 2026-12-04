<?php

namespace App\Exports;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Class AbsensiExport
 * Mengatur format ekspor rekapitulasi absensi kelas/mapel ke berkas Excel (.xlsx).
 */
class AbsensiExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $kelasId;
    protected $mapelId;
    protected $tanggal;

    public function __construct($kelasId, $mapelId, $tanggal)
    {
        $this->kelasId = $kelasId;
        $this->mapelId = $mapelId;
        $this->tanggal = $tanggal;
    }

    public function title(): string
    {
        return 'Rekap Absensi';
    }

    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama Siswa',
            'Tanggal',
            'Status Kehadiran',
            'Keterangan'
        ];
    }

    public function collection()
    {
        $kelasModel = Kelas::find($this->kelasId);
        $mapelModel = MataPelajaran::find($this->mapelId);

        if (!$kelasModel || !$mapelModel) {
            return collect();
        }

        $namaKelas = $kelasModel->nama_kelas;

        $siswaList = User::where('role', 'siswa')
            ->whereHas('siswaProfile', function ($q) use ($namaKelas) {
                $q->where('kelas', $namaKelas);
            })
            ->with('siswaProfile')
            ->orderBy('name')
            ->get();

        $absensiBySiswa = Absensi::where('guru_id', auth()->id())
            ->where('kelas_id', $this->kelasId)
            ->where('mata_pelajaran_id', $this->mapelId)
            ->whereDate('tanggal', $this->tanggal)
            ->get()
            ->keyBy('siswa_id');

        $data = [];
        foreach ($siswaList as $index => $siswa) {
            $saved = $absensiBySiswa->get($siswa->id);
            $status = $saved?->status ? strtoupper($saved->status) : 'HADIR';
            $note = $saved?->keterangan ?: '-';

            $data[] = [
                $index + 1,
                $siswa->siswaProfile?->nis ?: '-',
                $siswa->name,
                $this->tanggal,
                $status,
                $note
            ];
        }

        return collect($data);
    }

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
