<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Nilai Siswa</title>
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
            border-bottom: 2px solid #0284c7;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #0369a1;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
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
            border: 1px solid #0369a1;
            padding: 10px;
            text-align: center;
            background-color: #f0f9ff;
            width: 25%;
        }
        .stats-box td span {
            display: block;
            font-size: 10px;
            color: #555;
            margin-bottom: 5px;
        }
        .stats-box td strong {
            font-size: 16px;
            color: #0369a1;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .report-table th, .report-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        .report-table th {
            background-color: #f0f9ff;
            color: #0369a1;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
            padding-right: 20px;
        }
        .footer .signature {
            margin-top: 60px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Nilai Siswa</h2>
        <p>SIPENA - Sistem Informasi Pembelajaran Sekolah Dasar</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td style="width: 18%;"><strong>Kelas</strong></td>
                <td style="width: 2%;">:</td>
                <td>{{ $className }}</td>
                <td style="width: 18%;"><strong>Mata Pelajaran</strong></td>
                <td style="width: 2%;">:</td>
                <td>{{ $subjectName }}</td>
            </tr>
            <tr>
                <td><strong>Kategori Filter</strong></td>
                <td>:</td>
                <td>{{ $kategori ? strtoupper($kategori) : 'Semua Kategori' }}</td>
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
                    <span>Rata-rata Nilai</span>
                    <strong>{{ round($stats['avg_kelas'], 2) }}</strong>
                </td>
                <td>
                    <span>Nilai Tertinggi</span>
                    <strong>{{ round($stats['max_kelas'], 2) }}</strong>
                </td>
                <td>
                    <span>Nilai Terendah</span>
                    <strong>{{ round($stats['min_kelas'], 2) }}</strong>
                </td>
                <td>
                    <span>Rata-rata Sekolah</span>
                    <strong>{{ round($stats['avg_sekolah'], 2) }}</strong>
                </td>
            </tr>
        </table>
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Mata Pelajaran</th>
                <th style="text-align: center; width: 12%;">Kategori</th>
                <th>Judul Ujian</th>
                <th style="text-align: center; width: 10%;">Nilai</th>
                <th style="text-align: center; width: 18%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($nilaiList as $index => $nilai)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $nilai->siswa?->name ?? 'Siswa' }}</strong></td>
                    <td>{{ $nilai->kelas?->nama_kelas ?? '-' }}</td>
                    <td>{{ $nilai->mataPelajaran?->nama_mapel ?? '-' }}</td>
                    <td style="text-align: center; text-transform: uppercase;">{{ $nilai->kategori }}</td>
                    <td>{{ $nilai->ujian?->judul ?? 'Input Manual' }}</td>
                    <td style="text-align: center; font-weight: bold; color: {{ $nilai->nilai >= 70 ? '#16a34a' : '#ef4444' }};">{{ $nilai->nilai }}</td>
                    <td style="text-align: center;">{{ $nilai->created_at ? $nilai->created_at->format('d M Y, H:i') : '-' }} WIB</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 15px;">Belum ada data nilai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p>Kepala Sekolah,</p>
        <div class="signature">
            <u>{{ auth()->user()->name }}</u>
        </div>
    </div>
</body>
</html>
