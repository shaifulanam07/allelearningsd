<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Nilai Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #1e3a8a;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #64748b;
            font-size: 12px;
        }
        .info {
            margin-bottom: 15px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 2px 0;
        }
        .stats-box {
            margin-bottom: 20px;
            width: 100%;
        }
        .stats-box table {
            width: 100%;
            border-collapse: collapse;
        }
        .stats-box td {
            border: 1px solid #cbd5e1;
            padding: 10px;
            text-align: center;
            background-color: #f8fafc;
            width: 33.33%;
        }
        .stats-box td span {
            display: block;
            font-size: 10px;
            color: #64748b;
            margin-bottom: 5px;
        }
        .stats-box td strong {
            font-size: 16px;
            color: #1e3a8a;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .report-table th, .report-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
        }
        .report-table th {
            background-color: #eff6ff;
            color: #1e3a8a;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 40px;
            width: 100%;
        }
        .footer table {
            width: 100%;
        }
        .footer td {
            width: 50%;
            vertical-align: top;
        }
        .signature {
            margin-top: 50px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Rekapitulasi Nilai Akademik Siswa</h2>
        <p>SIPENA - Sistem Informasi Pembelajaran Sekolah Dasar</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td style="width: 18%;"><strong>Kelas</strong></td>
                <td style="width: 2%;">:</td>
                <td style="width: 30%;">Kelas {{ $kelas->nama_kelas }}</td>
                <td style="width: 18%;"><strong>Mata Pelajaran</strong></td>
                <td style="width: 2%;">:</td>
                <td>{{ $mapel->nama_mapel }}</td>
            </tr>
            <tr>
                <td><strong>Guru Pengampu</strong></td>
                <td>:</td>
                <td>{{ auth()->user()->name }}</td>
                <td><strong>Tanggal Cetak</strong></td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <div class="stats-box">
        <table>
            <tr>
                <td>
                    <span>Rata-rata Kelas</span>
                    <strong>{{ number_format($averageNilai, 2) }}</strong>
                </td>
                <td>
                    <span>Nilai Tertinggi</span>
                    <strong>{{ number_format($maxNilai, 2) }}</strong>
                </td>
                <td>
                    <span>Nilai Terendah</span>
                    <strong>{{ number_format($minNilai, 2) }}</strong>
                </td>
            </tr>
        </table>
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Nama Siswa</th>
                <th style="width: 12%; text-align: center;">Tugas</th>
                <th style="width: 12%; text-align: center;">UTS</th>
                <th style="width: 12%; text-align: center;">UAS</th>
                <th style="width: 12%; text-align: center;">Rata-rata</th>
                <th style="width: 27%;">Catatan / Feedback</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswaList as $index => $siswa)
                @php
                    $rekap = $rekapNilai->get($siswa->id);
                    $tugasVal = $rekap && $rekap->avg_tugas !== null ? round($rekap->avg_tugas, 1) : '-';
                    $utsVal = $rekap && $rekap->avg_uts !== null ? round($rekap->avg_uts, 1) : '-';
                    $uasVal = $rekap && $rekap->avg_uas !== null ? round($rekap->avg_uas, 1) : '-';
                    $totalVal = $rekap && $rekap->avg_total !== null ? round($rekap->avg_total, 1) : '-';
                    $riwayat = $allNilais->get($siswa->id) ?? collect();
                    $feedbacks = $riwayat->pluck('catatan')->filter(function($val) {
                        return !empty(trim($val));
                    })->unique();
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $siswa->name }}</strong></td>
                    <td class="text-center">{{ $tugasVal }}</td>
                    <td class="text-center">{{ $utsVal }}</td>
                    <td class="text-center">{{ $uasVal }}</td>
                    <td class="text-center" style="font-weight: bold; color: {{ $totalVal != '-' && $totalVal >= 70 ? '#16a34a' : ($totalVal != '-' ? '#ef4444' : '#64748b') }};">
                        {{ $totalVal }}
                    </td>
                    <td style="font-size: 11px; color: #4a5568;">
                        @if($feedbacks->isNotEmpty())
                            • {!! implode('<br>• ', $feedbacks->map(function($f){ return e($f); })->toArray()) !!}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 15px;">Belum ada data nilai untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <table>
            <tr>
                <td>
                    <p>Mengetahui,</p>
                    <p style="margin-bottom: 50px;">Kepala Sekolah SD SIPENA</p>
                    <p>__________________________</p>
                </td>
                <td style="text-align: right; padding-right: 40px;">
                    <p>Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p style="margin-bottom: 50px;">Guru Mata Pelajaran</p>
                    <p class="signature"><u>{{ auth()->user()->name }}</u></p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
