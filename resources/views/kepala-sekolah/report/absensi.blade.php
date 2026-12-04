@extends('layouts.kepala_sekolah')

@section('title', 'Laporan Absensi')
@section('page_title', 'Laporan Absensi Siswa')

@section('content')
    <div class="card p-4 border-0 shadow-sm mb-4">
        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-filter text-primary me-2"></i>Filter Laporan</h5>
        
        <form action="{{ route('kepala-sekolah.report.absensi') }}" method="GET">
            <div class="row g-3">
                <!-- Filter Tanggal -->
                <div class="col-md-3">
                    <label for="tanggal" class="form-label small text-muted">Tanggal Spesifik</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $tanggal }}">
                </div>
                
                <!-- Filter Bulan -->
                <div class="col-md-3">
                    <label for="bulan" class="form-label small text-muted">Bulan</label>
                    <input type="month" class="form-control" id="bulan" name="bulan" value="{{ $bulan }}">
                </div>

                <!-- Filter Kelas -->
                <div class="col-md-3">
                    <label for="kelas_id" class="form-label small text-muted">Kelas</label>
                    <select class="form-select" id="kelas_id" name="kelas_id">
                        <option value="">-- Semua Kelas --</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tombol Cari -->
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-magnifying-glass me-2"></i>Filter</button>
                    <a href="{{ route('kepala-sekolah.report.absensi') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-rotate-left"></i></a>
                </div>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="card p-4 border-0 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-table text-primary me-2"></i>Data Rekap Kehadiran Kelas</h5>
            
            <div class="d-flex gap-2">
                <a href="{{ route('kepala-sekolah.report.absensi.excel', request()->all()) }}" class="btn btn-success btn-sm d-flex align-items-center">
                    <i class="fa-solid fa-file-excel me-2"></i> Export Excel
                </a>
                <a href="{{ route('kepala-sekolah.report.absensi.pdf', request()->all()) }}" class="btn btn-danger btn-sm d-flex align-items-center">
                    <i class="fa-solid fa-file-pdf me-2"></i> Export PDF
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="absensiTable">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>Kelas</th>
                        <th>Jumlah Hadir</th>
                        <th>Jumlah Izin</th>
                        <th>Jumlah Sakit</th>
                        <th>Jumlah Alfa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reportData as $row)
                        <tr>
                            <td>{{ $row['no'] }}</td>
                            <td><strong class="text-dark">{{ $row['kelas'] }}</strong></td>
                            <td><span class="badge bg-success-subtle text-success px-2 py-1 fs-6">{{ $row['hadir'] }}</span></td>
                            <td><span class="badge bg-warning-subtle text-warning px-2 py-1 fs-6">{{ $row['izin'] }}</span></td>
                            <td><span class="badge bg-info-subtle text-info px-2 py-1 fs-6">{{ $row['sakit'] }}</span></td>
                            <td><span class="badge bg-danger-subtle text-danger px-2 py-1 fs-6">{{ $row['alpa'] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada data absensi yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            $('#absensiTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
                },
                "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                       "<'row'<'col-sm-12'tr>>" +
                       "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                "paging": true,
                "ordering": true,
                "info": true,
                "searching": true,
                "lengthChange": true
            });
        });
    </script>
@endpush
