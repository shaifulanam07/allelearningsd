<?php

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Absensi;
use App\Models\Nilai;
use App\Exports\AbsensiExport;
use App\Exports\NilaiReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Tampilkan Laporan Absensi Siswa.
     */
    public function absensi(Request $request)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $tanggal = $request->input('tanggal');
        $bulan = $request->input('bulan');
        $kelasId = $request->input('kelas_id');

        $reportData = [];
        $no = 1;

        foreach ($kelas as $k) {
            if ($kelasId && $kelasId != $k->id) {
                continue;
            }

            $q = Absensi::where('kelas_id', $k->id);

            if ($tanggal) {
                $q->whereDate('tanggal', $tanggal);
            }

            if ($bulan) {
                $parts = explode('-', $bulan);
                if (count($parts) === 2) {
                    $q->whereYear('tanggal', $parts[0])
                      ->whereMonth('tanggal', $parts[1]);
                }
            }

            $absensiList = $q->get();

            $reportData[] = [
                'no' => $no++,
                'kelas' => $k->nama_kelas,
                'hadir' => $absensiList->where('status', 'hadir')->count(),
                'izin' => $absensiList->where('status', 'izin')->count(),
                'sakit' => $absensiList->where('status', 'sakit')->count(),
                'alpa' => $absensiList->where('status', 'alpa')->count(),
            ];
        }

        return view('kepala-sekolah.report.absensi', compact('kelas', 'reportData', 'tanggal', 'bulan', 'kelasId'));
    }

    /**
     * Ekspor Laporan Absensi ke Excel.
     */
    public function exportAbsensiExcel(Request $request)
    {
        $tanggal = $request->input('tanggal');
        $bulan = $request->input('bulan');
        $kelasId = $request->input('kelas_id');

        $filename = 'Laporan_Absensi_' . ($tanggal ?: ($bulan ?: 'Semua_Periode')) . '_' . date('d-m-Y') . '.xlsx';

        return Excel::download(new AbsensiExport($tanggal, $bulan, $kelasId), $filename);
    }

    /**
     * Ekspor Laporan Absensi ke PDF.
     */
    public function exportAbsensiPdf(Request $request)
    {
        $tanggal = $request->input('tanggal');
        $bulan = $request->input('bulan');
        $kelasId = $request->input('kelas_id');

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $reportData = [];
        $no = 1;

        foreach ($kelas as $k) {
            if ($kelasId && $kelasId != $k->id) {
                continue;
            }

            $q = Absensi::where('kelas_id', $k->id);

            if ($tanggal) {
                $q->whereDate('tanggal', $tanggal);
            }

            if ($bulan) {
                $parts = explode('-', $bulan);
                if (count($parts) === 2) {
                    $q->whereYear('tanggal', $parts[0])
                      ->whereMonth('tanggal', $parts[1]);
                }
            }

            $absensiList = $q->get();

            $reportData[] = [
                'no' => $no++,
                'kelas' => $k->nama_kelas,
                'hadir' => $absensiList->where('status', 'hadir')->count(),
                'izin' => $absensiList->where('status', 'izin')->count(),
                'sakit' => $absensiList->where('status', 'sakit')->count(),
                'alpa' => $absensiList->where('status', 'alpa')->count(),
            ];
        }

        $pdf = Pdf::loadView('kepala-sekolah.report.absensi_pdf', compact('reportData', 'tanggal', 'bulan', 'kelasId'));
        
        return $pdf->download('Laporan_Absensi_' . ($tanggal ?: ($bulan ?: 'Semua_Periode')) . '_' . date('d-m-Y') . '.pdf');
    }

    /**
     * Tampilkan Laporan Nilai.
     */
    public function nilai(Request $request)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mapels = MataPelajaran::orderBy('nama_mapel')->get();

        $kelasId = $request->input('kelas_id');
        $mapelId = $request->input('mata_pelajaran_id');
        $kategori = $request->input('kategori');

        $nilaiList = collect();
        $stats = [
            'avg_kelas' => 0,
            'max_kelas' => 0,
            'min_kelas' => 0,
            'avg_sekolah' => Nilai::avg('nilai') ?? 0,
        ];
        
        $chartData = [
            'labels' => [],
            'values' => []
        ];

        if ($kelasId && $mapelId) {
            $query = Nilai::where('kelas_id', $kelasId)
                ->where('mata_pelajaran_id', $mapelId);

            if ($kategori && in_array($kategori, ['tugas', 'uts', 'uas'])) {
                $query->where('kategori', $kategori);
            }

            $nilaiList = $query->with(['siswa', 'ujian'])->get();

            if ($nilaiList->count() > 0) {
                $stats['avg_kelas'] = $nilaiList->avg('nilai');
                $stats['max_kelas'] = $nilaiList->max('nilai');
                $stats['min_kelas'] = $nilaiList->min('nilai');

                foreach ($nilaiList as $n) {
                    $chartData['labels'][] = ($n->siswa?->name ?? 'Siswa') . ' (' . strtoupper($n->kategori) . ')';
                    $chartData['values'][] = round($n->nilai, 2);
                }
            }
        }

        return view('kepala-sekolah.report.nilai', compact('kelas', 'mapels', 'nilaiList', 'stats', 'chartData', 'kelasId', 'mapelId', 'kategori'));
    }

    /**
     * Ekspor Laporan Nilai ke Excel.
     */
    public function exportNilaiExcel(Request $request)
    {
        $kelasId = $request->input('kelas_id');
        $mapelId = $request->input('mata_pelajaran_id');
        $kategori = $request->input('kategori');

        $kelasModel = Kelas::find($kelasId);
        $mapelModel = MataPelajaran::find($mapelId);

        $className = $kelasModel ? $kelasModel->nama_kelas : 'Semua_Kelas';
        $subjectName = $mapelModel ? $mapelModel->nama_mapel : 'Semua_Mapel';

        $filename = 'Laporan_Nilai_' . str_replace(' ', '_', $className) . '_' . str_replace(' ', '_', $subjectName) . '_' . date('d-m-Y') . '.xlsx';

        return Excel::download(new NilaiReportExport($kelasId, $mapelId, $kategori), $filename);
    }

    /**
     * Ekspor Laporan Nilai ke PDF.
     */
    public function exportNilaiPdf(Request $request)
    {
        $kelasId = $request->input('kelas_id');
        $mapelId = $request->input('mata_pelajaran_id');
        $kategori = $request->input('kategori');

        $kelasModel = Kelas::find($kelasId);
        $mapelModel = MataPelajaran::find($mapelId);

        $query = Nilai::with(['siswa', 'ujian']);
        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }
        if ($mapelId) {
            $query->where('mata_pelajaran_id', $mapelId);
        }
        if ($kategori && in_array($kategori, ['tugas', 'uts', 'uas'])) {
            $query->where('kategori', $kategori);
        }
        $nilaiList = $query->get();

        $stats = [
            'avg_kelas' => 0,
            'max_kelas' => 0,
            'min_kelas' => 0,
            'avg_sekolah' => Nilai::avg('nilai') ?? 0,
        ];

        if ($nilaiList->count() > 0) {
            $stats['avg_kelas'] = $nilaiList->avg('nilai');
            $stats['max_kelas'] = $nilaiList->max('nilai');
            $stats['min_kelas'] = $nilaiList->min('nilai');
        }

        $className = $kelasModel ? $kelasModel->nama_kelas : 'Semua Kelas';
        $subjectName = $mapelModel ? $mapelModel->nama_mapel : 'Semua Mapel';

        $pdf = Pdf::loadView('kepala-sekolah.report.nilai_pdf', compact('nilaiList', 'stats', 'className', 'subjectName', 'kategori'));
        
        return $pdf->download('Laporan_Nilai_' . str_replace(' ', '_', $className) . '_' . str_replace(' ', '_', $subjectName) . '_' . date('d-m-Y') . '.pdf');
    }

    /**
     * Tampilkan Monitoring Guru.
     */
    public function guru(Request $request)
    {
        $gurus = User::where('role', 'guru')
            ->withCount([
                'materi',
                'tugas',
                'ujian as uts_count' => function ($query) {
                    $query->where('kategori', 'uts');
                },
                'ujian as uas_count' => function ($query) {
                    $query->where('kategori', 'uas');
                }
            ])
            ->orderBy('name')
            ->get();

        return view('kepala-sekolah.report.guru', compact('gurus'));
    }
}
