@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.kepala_sekolah')

@section('title', 'Laporan Nilai')
@section('page_title', 'Laporan Perkembangan Nilai Siswa')

@push('styles')
    @if(auth()->user()->role === 'admin')
        <!-- Load Bootstrap 5 & DataTables for Admin -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
        <style>
            /* Quick reset to avoid sidebar style conflict on Admin layout */
            .sidebar ul {
                padding-left: 0;
            }
            .sidebar a {
                text-decoration: none !important;
            }
            .main {
                background-color: #f8fafc;
            }
        </style>
    @endif
@endpush

@section('content')
    <!-- Filter Card -->
    <div class="card p-4 border-0 shadow-sm mb-4">
        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-filter text-primary me-2"></i>Filter Laporan</h5>
        
        <form action="{{ route('kepala-sekolah.report.nilai') }}" method="GET">
            <div class="row g-3">
                <!-- Filter Kelas -->
                <div class="col-md-3">
                    <label for="kelas_id" class="form-label small text-muted">Kelas</label>
                    <select class="form-select" id="kelas_id" name="kelas_id" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Mata Pelajaran -->
                <div class="col-md-3">
                    <label for="mata_pelajaran_id" class="form-label small text-muted">Mata Pelajaran</label>
                    <select class="form-select" id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach ($mapels as $m)
                            <option value="{{ $m->id }}" {{ $mapelId == $m->id ? 'selected' : '' }}>
                                {{ $m->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Kategori -->
                <div class="col-md-3">
                    <label for="kategori" class="form-label small text-muted">Kategori Ujian</label>
                    <select class="form-select" id="kategori" name="kategori">
                        <option value="">Semua</option>
                        <option value="tugas" {{ request('kategori') == 'tugas' ? 'selected' : '' }}>Tugas</option>
                        <option value="uts" {{ request('kategori') == 'uts' ? 'selected' : '' }}>UTS</option>
                        <option value="uas" {{ request('kategori') == 'uas' ? 'selected' : '' }}>UAS</option>
                    </select>
                </div>

                <!-- Tombol Cari -->
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-magnifying-glass me-2"></i>Filter Data</button>
                    <a href="{{ route('kepala-sekolah.report.nilai') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-rotate-left"></i></a>
                </div>
            </div>
        </form>
    </div>

    @if ($kelasId && $mapelId)
        <!-- Stats Summary -->
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="card p-3 border-0 shadow-sm text-center h-100">
                    <span class="text-muted small mb-1 d-block">Rata-rata Kelas</span>
                    <h3 class="fw-bold text-primary mb-0">{{ round($stats['avg_kelas'], 2) }}</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card p-3 border-0 shadow-sm text-center h-100">
                    <span class="text-muted small mb-1 d-block">Nilai Tertinggi</span>
                    <h3 class="fw-bold text-success mb-0">{{ round($stats['max_kelas'], 2) }}</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card p-3 border-0 shadow-sm text-center h-100">
                    <span class="text-muted small mb-1 d-block">Nilai Terendah</span>
                    <h3 class="fw-bold text-danger mb-0">{{ round($stats['min_kelas'], 2) }}</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card p-3 border-0 shadow-sm text-center h-100">
                    <span class="text-muted small mb-1 d-block">Rata-rata Sekolah</span>
                    <h3 class="fw-bold text-secondary mb-0">{{ round($stats['avg_sekolah'], 2) }}</h3>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="card p-4 border-0 shadow-sm mb-4">
            <h5 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-chart-bar text-primary me-2"></i>Grafik Nilai Siswa</h5>
            <div style="position: relative; height: 300px;">
                <canvas id="studentGradesChart"></canvas>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card p-4 border-0 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-table text-primary me-2"></i>Daftar Nilai Siswa</h5>
                
                <div class="d-flex gap-2">
                    <a href="{{ route('kepala-sekolah.report.nilai.excel', request()->all()) }}" class="btn btn-success btn-sm d-flex align-items-center">
                        <i class="fa-solid fa-file-excel me-2"></i> Export Excel
                    </a>
                    <a href="{{ route('kepala-sekolah.report.nilai.pdf', request()->all()) }}" class="btn btn-danger btn-sm d-flex align-items-center">
                        <i class="fa-solid fa-file-pdf me-2"></i> Export PDF
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="nilaiTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">No</th>
                            <th>Nama Siswa</th>
                            <th>Mata Pelajaran</th>
                            <th>Kategori</th>
                            <th>Judul Ujian</th>
                            <th style="text-align: center;">Nilai</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($nilaiList as $index => $nilai)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong class="text-dark">{{ $nilai->siswa?->name ?? 'Siswa' }}</strong></td>
                                <td>{{ $nilai->mataPelajaran?->nama_mapel ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-secondary px-2 py-1 text-uppercase" style="font-size: 0.8rem;">
                                        {{ $nilai->kategori }}
                                    </span>
                                </td>
                                <td>{{ $nilai->ujian?->judul ?? 'Input Manual' }}</td>
                                <td style="text-align: center;">
                                    <strong class="{{ $nilai->nilai >= 70 ? 'text-success' : 'text-danger' }}">
                                        {{ $nilai->nilai }}
                                    </strong>
                                </td>
                                <td>{{ $nilai->created_at ? $nilai->created_at->format('d M Y, H:i') : '-' }} WIB</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data nilai diinput untuk kelas dan mapel ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="card p-5 border-0 shadow-sm text-center">
            <div class="fs-1 text-muted mb-3"><i class="fa-solid fa-school-flag text-primary"></i></div>
            <h5 class="fw-bold text-dark">Silakan pilih Kelas dan Mata Pelajaran</h5>
            <p class="text-muted mb-0">Pilih kombinasi kelas dan mata pelajaran pada filter di atas untuk menganalisis statistik nilai.</p>
        </div>
    @endif
@endsection

@push('scripts')
    @if(auth()->user()->role === 'admin')
        <!-- Load JQuery, Bootstrap 5, DataTables & Chart.js for Admin -->
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endif
    @if ($kelasId && $mapelId && $nilaiList->count() > 0)
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                // Initialize DataTable
                $('#nilaiTable').DataTable({
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
                    },
                    "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                           "<'row'<'col-sm-12'tr>>" +
                           "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
                });

                // Initialize Bar Chart for Student Grades
                const ctx = document.getElementById('studentGradesChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($chartData['labels']) !!},
                        datasets: [{
                            label: 'Nilai',
                            data: {!! json_encode($chartData['values']) !!},
                            backgroundColor: '#0284c7',
                            borderRadius: 4,
                            maxBarThickness: 35
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                grid: {
                                    color: '#f1f5f9'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
@endpush
