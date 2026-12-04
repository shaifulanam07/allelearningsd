<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Class SoalTemplateExport
 * Mengatur format ekspor file template Excel (.xlsx) untuk impor massal bank soal ujian oleh Guru.
 */
class SoalTemplateExport implements FromArray, WithHeadings, WithStyles
{
    /**
     * Menentukan baris header kolom paling atas pada file template Excel bank soal
     */
    public function headings(): array
    {
        return [
            'Pertanyaan',
            'Opsi A',
            'Opsi B',
            'Opsi C',
            'Opsi D',
            'Jawaban Benar',
            'Bobot'
        ];
    }

    /**
     * Menyediakan contoh baris data soal (dummy data) pilihan ganda agar guru memahami format pengisian
     */
    public function array(): array
    {
        return [
            [
                'Siapakah presiden pertama Republik Indonesia?',
                'Soekarno',
                'Soeharto',
                'B.J. Habibie',
                'Gus Dur',
                'A',
                '1.0'
            ],
            [
                'Berapakah hasil dari 12 dikali 12?',
                '124',
                '144',
                '134',
                '154',
                'B',
                '1.5'
            ]
        ];
    }

    /**
     * Mengatur visualisasi stylesheet header tabel
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Baris ke-1 (header) dibuat cetak tebal dan rata kiri
            1 => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT]
            ],
        ];
    }
}
