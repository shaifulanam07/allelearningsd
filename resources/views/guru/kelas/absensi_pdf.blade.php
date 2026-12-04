<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Siswa</title>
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
        <h2>Laporan Presensi Kehadiran Siswa</h2>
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
                <td><strong>Tanggal Presensi</strong></td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</td>
            </tr>
        </table>
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">NIS</th>
                <th>Nama Siswa</th>
                <th style="width: 15%; text-align: center;">Status</th>
                <th style="width: 35%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswaList as $index => $siswa)
                @php
                    $saved = $absensiBySiswa->get($siswa->id);
                    $status = $saved?->status ? strtoupper($saved->status) : 'HADIR';
                    $note = $saved?->keterangan ?: '-';
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $siswa->siswaProfile?->nis ?: '-' }}</td>
                    <td><strong>{{ $siswa->name }}</strong></td>
                    <td class="text-center"><strong>{{ $status }}</strong></td>
                    <td>{{ $note }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 15px;">Belum ada data absensi untuk hari ini.</td>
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
