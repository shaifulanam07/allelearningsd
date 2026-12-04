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

class NilaiReportExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $kelasId;
    protected $mapelId;
    protected $kategori;

    public function __construct($kelasId, $mapelId, $kategori = null)
    {
        $this->kelasId = $kelasId;
        $this->mapelId = $mapelId;
        $this->kategori = $kategori;
    }

    public function title(): string
    {
        return 'Laporan Nilai Siswa';
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Kelas',
            'Mata Pelajaran',
            'Kategori',
            'Judul Ujian',
            'Nilai',
            'Tanggal'
        ];
    }

    public function collection()
    {
        $query = Nilai::with(['siswa', 'kelas', 'mataPelajaran', 'ujian']);

        if ($this->kelasId) {
            $query->where('kelas_id', $this->kelasId);
        }

        if ($this->mapelId) {
            $query->where('mata_pelajaran_id', $this->mapelId);
        }

        if ($this->kategori && in_array($this->kategori, ['tugas', 'uts', 'uas'])) {
            $query->where('kategori', $this->kategori);
        }

        $nilais = $query->get();
        $data = [];
        $no = 1;

        foreach ($nilais as $n) {
            $data[] = [
                $no++,
                $n->siswa?->name ?? '-',
                $n->kelas?->nama_kelas ?? '-',
                $n->mataPelajaran?->nama_mapel ?? '-',
                strtoupper($n->kategori),
                $n->ujian?->judul ?? 'Input Manual',
                $n->nilai,
                $n->created_at ? $n->created_at->format('d M Y, H:i') : '-'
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
