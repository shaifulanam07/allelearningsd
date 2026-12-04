<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Class SiswaTemplateExport
 * Mengatur format ekspor file template Excel (.xlsx) untuk kebutuhan impor data siswa secara massal.
 */
class SiswaTemplateExport implements FromArray, WithHeadings, WithStyles
{
    /**
     * Menentukan baris header kolom paling atas pada file template Excel
     */
    public function headings(): array
    {
        return [
            'Nama',
            'Email',
            'Password',
            'NIS',
            'Kelas',
        ];
    }

    /**
     * Memberikan beberapa contoh baris data (dummy data) agar admin mengerti contoh pengisian format data
     */
    public function array(): array
    {
        return [
            [
                'Farhan Akbar',
                'farhan@sipena.com',
                'password',
                '25017',
                '5B',
            ],
            [
                'Alya Safitri',
                'alya@sipena.com',
                'password',
                '25018',
                '5B',
            ],
        ];
    }

    /**
     * Mengatur visualisasi stylesheet header tabel
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            // Baris ke-1 (header) dibuat cetak tebal dan rata kiri
            1 => [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ],
            ],
        ];
    }
}
