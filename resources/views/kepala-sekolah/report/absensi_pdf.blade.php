<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #0284c7;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
            color: #0369a1;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 13px;
        }
        .info {
            margin-bottom: 20px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 3px 0;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .report-table th, .report-table td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
        }
        .report-table th {
            background-color: #f0f9ff;
            color: #0369a1;
            font-weight: bold;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
            padding-right: 20px;
        }
        .footer .signature {
            margin-top: 70px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Kehadiran Siswa</h2>
        <p>SIPENA - Sistem Informasi Pembelajaran Sekolah Dasar</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td style="width: 20%;"><strong>Periode Laporan</strong></td>
                <td style="width: 2%;">:</td>
                <td>
                    @if($tanggal)
                        Tanggal {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                    @elseif($bulan)
                        Bulan {{ \Carbon\Carbon::parse($bulan . '-01')->translatedFormat('F Y') }}
                    @else
                        Semua Periode (Kumulatif)
                    @endif
                </td>
            </tr>
            <tr>
                <td><strong>Tanggal Cetak</strong></td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th>Kelas</th>
                <th style="text-align: center; width: 18%;">Hadir</th>
                <th style="text-align: center; width: 18%;">Izin</th>
                <th style="text-align: center; width: 18%;">Sakit</th>
                <th style="text-align: center; width: 18%;">Alfa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reportData as $row)
                <tr>
                    <td>{{ $row['no'] }}</td>
                    <td><strong>{{ $row['kelas'] }}</strong></td>
                    <td style="text-align: center;">{{ $row['hadir'] }}</td>
                    <td style="text-align: center;">{{ $row['izin'] }}</td>
                    <td style="text-align: center;">{{ $row['sakit'] }}</td>
                    <td style="text-align: center;">{{ $row['alpa'] }}</td>
                </tr>
            @endforeach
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
