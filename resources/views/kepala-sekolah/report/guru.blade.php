@extends('layouts.kepala_sekolah')

@section('title', 'Monitoring Guru')
@section('page_title', 'Monitoring Aktivitas Guru')

@section('content')
    <div class="card p-4 border-0 shadow-sm">
        <div class="mb-4">
            <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-chalkboard-user text-primary me-2"></i>Daftar Guru & Status Aktivitas</h5>
            <p class="text-muted small mb-0">Halaman ini digunakan untuk memantau intensitas pembuatan materi dan ujian, serta status masuk harian para Guru.</p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="guruMonitoringTable">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>Nama Guru</th>
                        <th style="text-align: center;">Jumlah Materi</th>
                        <th style="text-align: center;">Jumlah Tugas</th>
                        <th style="text-align: center;">Jumlah UTS</th>
                        <th style="text-align: center;">Jumlah UAS</th>
                        <th>Login Terakhir</th>
                        <th>Status Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gurus as $index => $guru)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div>
                                    <strong class="text-dark">{{ $guru->name }}</strong>
                                    <div class="text-muted small">{{ $guru->email }}</div>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge bg-primary-subtle text-primary px-3 py-1 fs-6">
                                    {{ $guru->materi_count }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge bg-info-subtle text-info px-3 py-1 fs-6">
                                    {{ $guru->tugas_count }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge bg-warning-subtle text-warning px-3 py-1 fs-6">
                                    {{ $guru->uts_count }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge bg-danger-subtle text-danger px-3 py-1 fs-6">
                                    {{ $guru->uas_count }}
                                </span>
                            </td>
                            <td>
                                @if ($guru->last_login_at)
                                    <span class="text-dark">{{ \Carbon\Carbon::parse($guru->last_login_at)->translatedFormat('d F Y, H:i') }}</span>
                                @else
                                    <span class="text-muted italic small">Belum pernah login</span>
                                @endif
                            </td>
                            <td>
                                @if ($guru->last_login_at && \Carbon\Carbon::parse($guru->last_login_at)->isToday())
                                    <span class="badge bg-success px-3 py-2 fs-7 rounded-pill">
                                        <i class="fa-solid fa-circle me-1"></i> Aktif Hari Ini
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2 fs-7 rounded-pill">
                                        <i class="fa-solid fa-circle me-1 text-secondary"></i> Belum Login Hari Ini
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Tidak ada data guru terdaftar.</td>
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
            $('#guruMonitoringTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
                },
                "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                       "<'row'<'col-sm-12'tr>>" +
                       "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
            });
        });
    </script>
@endpush
