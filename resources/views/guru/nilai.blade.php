@extends('layouts.guru')

{{--
    Halaman Kelola Nilai Rapor Siswa (Guru)
    Menyediakan interface filter kelas & mapel, statistik rata-rata nilai kelas,
    tabel rekapitulasi nilai tugas, UTS, UAS, grade akhir (A-D), kelulusan (KKM >= 70),
    tombol Cetak PDF print layout, Ekspor spreadsheet Excel, dan form modal popup untuk input/edit nilai.
--}}

@section('title', 'Kelola Nilai - SIPENA Guru')
@section('page_title', 'Kelola Nilai')

@push('styles')
<style>
    .badge-lulus {
        background-color: #dcfce7;
        color: #16a34a;
    }
    .badge-tidak-lulus {
        background-color: #fee2e2;
        color: #dc2626;
    }
    .grade-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: bold;
    }
    .grade-a { background-color: #eff6ff; color: #1d4ed8; }
    .grade-b { background-color: #f0fdf4; color: #15803d; }
    .grade-c { background-color: #fffbeb; color: #b45309; }
    .grade-d { background-color: #fef2f2; color: #b91c1c; }

    /* Modal styling matching SIPENA guidelines */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2000;
        opacity: 0;
        pointer-events: none;
        transition: all 0.3s ease;
    }
    .modal-overlay.show {
        opacity: 1;
        pointer-events: auto;
    }
    .modal-content {
        background-color: white;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        overflow: hidden;
    }
    .modal-header {
        padding: 16px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-header h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    .modal-header .close-btn {
        background: none;
        border: none;
        font-size: 1.25rem;
        color: #64748b;
        cursor: pointer;
    }
    .modal-footer {
        padding: 16px 24px;
        background-color: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    @media print {
        @page {
            size: landscape;
            margin: 12mm;
        }
        .sidebar, .topbar, .stats-grid, .card:not(.table-card), .card-header, .page-header, .filter-card, .btn, .action-buttons, .no-print, form {
            display: none !important;
        }
        .app-container, .main-content {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        .table-responsive {
            overflow: visible !important;
        }
        .table-responsive .modern-table {
            min-width: auto !important;
        }
        .table-card {
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
        }
        .modern-table {
            width: 100% !important;
            border-collapse: collapse !important;
        }
        .modern-table th, .modern-table td {
            border: 1px solid #aaa !important;
            padding: 8px !important;
            background: transparent !important;
        }
        .print-header {
            display: block !important;
            text-align: center;
            margin-bottom: 20px;
        }
        .print-header h2 {
            margin: 5px 0;
            font-size: 1.6rem;
            color: #000;
        }
        .print-header h3 {
            margin: 5px 0;
            font-size: 1.2rem;
            color: #000;
        }
        .print-footer {
            display: block !important;
            page-break-inside: avoid;
            break-inside: avoid;
        }
    }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="page-header">
    <h1>Kelola Nilai Siswa</h1>
    <p>Pilih kelas dan mata pelajaran untuk melihat daftar siswa, kemudian input atau edit nilai akademik siswa.</p>
</div>

<!-- Filter Card (Right under Title) -->
<div class="card mb-4 filter-card" style="margin-bottom: 24px;">
    <div class="card-body">
        <form action="{{ route('guru.nilai.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 16px; align-items: flex-end;">
            <div style="flex: 1; min-width: 200px;">
                <label for="kelas_id" style="font-size: 0.9rem; margin-bottom: 6px; display: block; font-weight: 600; color: #475569;">Pilih Kelas</label>
                <select name="kelas_id" id="kelas_id" class="form-control" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 40px; box-sizing: border-box;">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>Kelas {{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div style="flex: 1; min-width: 200px;">
                <label for="mata_pelajaran_id" style="font-size: 0.9rem; margin-bottom: 6px; display: block; font-weight: 600; color: #475569;">Mata Pelajaran</label>
                <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-control" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 40px; box-sizing: border-box;">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach($mataPelajaran as $mapel)
                        <option value="{{ $mapel->id }}" {{ request('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>{{ $mapel->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div style="flex: 1; min-width: 150px;">
                <label for="kategori" style="font-size: 0.9rem; margin-bottom: 6px; display: block; font-weight: 600; color: #475569;">Kategori Ujian</label>
                <select name="kategori" id="kategori" class="form-control" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 40px; box-sizing: border-box;">
                    <option value="">Semua</option>
                    <option value="tugas" {{ request('kategori') == 'tugas' ? 'selected' : '' }}>Tugas</option>
                    <option value="uts" {{ request('kategori') == 'uts' ? 'selected' : '' }}>UTS</option>
                    <option value="uas" {{ request('kategori') == 'uas' ? 'selected' : '' }}>UAS</option>
                </select>
            </div>

            <div>
                <button type="submit" class="btn btn-primary" style="height: 40px; display: inline-flex; align-items: center; gap: 8px; border-radius: 6px; border: none; cursor: pointer; background-color: #2563eb; color: #fff; padding: 0 20px; font-weight: 600;"><i class="fa-solid fa-filter"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

@if(request('kelas_id') && request('mata_pelajaran_id'))
    <!-- Stats Grid (Visual insights) -->
    <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-icon bg-blue">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="stat-details">
                <h3>Total Siswa</h3>
                <p class="stat-value">{{ $siswaList->count() }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="stat-details">
                <h3>Rata-rata Kelas</h3>
                <p class="stat-value">
                    {{ number_format($averageNilai, 1) }}
                </p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-purple">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div class="stat-details">
                <h3>Siswa Lulus (>=70)</h3>
                <p class="stat-value">
                    {{ $rekapNilai->filter(fn($r) => $r->avg_total >= 70)->count() }}
                </p>
            </div>
        </div>
    </div>

    <!-- print-header only visible when printing browser layout -->
    <div class="print-header" style="display: none;">
        <h2>LAPORAN HASIL EVALUASI AKADEMIK SISWA</h2>
        <h3>SIPENA E-LEARNING SD</h3>
        <p>Kelas: {{ $kelas->find(request('kelas_id'))?->nama_kelas }} | Mata Pelajaran: {{ $mataPelajaran->find(request('mata_pelajaran_id'))?->nama_mapel }}</p>
        <hr style="border: 1px solid #333; margin-top: 10px; margin-bottom: 20px;">
    </div>

    <!-- Table Card -->
    <div class="card table-card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <h3>
                <i class="fa-solid fa-graduation-cap text-primary"></i> 
                Rekap Nilai: Kelas {{ $kelas->find(request('kelas_id'))?->nama_kelas }} - {{ $mataPelajaran->find(request('mata_pelajaran_id'))?->nama_mapel }}
            </h3>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="button" class="btn btn-primary" onclick="openInputModal()" style="height: 36px; padding: 0 16px; font-size: 0.85rem; font-weight: 600; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; border: none; background-color: #2563eb; color: #fff;"><i class="fa-solid fa-plus"></i> Tambah Nilai Manual</button>
                <button type="button" class="btn btn-outline" onclick="openBobotModal()" style="height: 36px; padding: 0 16px; font-size: 0.85rem; font-weight: 600; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; border: 1px solid #2563eb; background-color: #eff6ff; color: #2563eb;"><i class="fa-solid fa-percent"></i> Atur Bobot Nilai</button>
                <button type="button" class="btn btn-outline" onclick="window.print()" style="height: 36px; padding: 0 16px; font-size: 0.85rem; font-weight: 600; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; border: 1px solid #cbd5e1; background-color: transparent;"><i class="fa-solid fa-print"></i> Cetak / Print</button>
                <a href="{{ route('guru.nilai.export-pdf', ['kelas_id' => request('kelas_id'), 'mata_pelajaran_id' => request('mata_pelajaran_id'), 'kategori' => request('kategori')]) }}" class="btn btn-outline" style="height: 36px; padding: 0 16px; font-size: 0.85rem; font-weight: 600; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; border: 1px solid #cbd5e1; background-color: transparent; text-decoration: none; color: inherit;"><i class="fa-solid fa-file-pdf text-danger"></i> Export PDF</a>
                <a href="{{ route('guru.nilai.export', ['kelas_id' => request('kelas_id'), 'mata_pelajaran_id' => request('mata_pelajaran_id'), 'kategori' => request('kategori')]) }}" class="btn btn-outline" style="height: 36px; padding: 0 16px; font-size: 0.85rem; font-weight: 600; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; border: 1px solid #cbd5e1; background-color: transparent; text-decoration: none; color: inherit;"><i class="fa-solid fa-file-excel text-success"></i> Export Excel</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 20%;">Nama Siswa</th>
                            <th style="text-align: center !important; width: 10%;">Tugas</th>
                            <th style="text-align: center !important; width: 10%;">UTS</th>
                            <th style="text-align: center !important; width: 10%;">UAS</th>
                            <th style="text-align: center !important; width: 10%;">Rata-rata</th>
                            <th style="width: 23%;">Catatan / Feedback</th>
                            <th class="no-print" style="text-align: center !important; width: 12%;">Aksi</th>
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
                                <td>{{ $index + 1 }}</td>
                                <td style="font-weight: 500;">{{ $siswa->name }}</td>
                                <td style="text-align: center; font-weight: 600;">{{ $tugasVal }}</td>
                                <td style="text-align: center; font-weight: 600;">{{ $utsVal }}</td>
                                <td style="text-align: center; font-weight: 600;">{{ $uasVal }}</td>
                                <td style="text-align: center; font-weight: bold; font-size: 1.05rem; color: {{ $totalVal != '-' && $totalVal >= 70 ? '#16a34a' : ($totalVal != '-' ? '#ef4444' : '#64748b') }};">
                                    {{ $totalVal }}
                                </td>
                                <td>
                                    @if($feedbacks->isNotEmpty())
                                        @if($feedbacks->count() == 1)
                                            <span style="font-size: 0.85rem; color: #475569; line-height: 1.3;">{{ $feedbacks->first() }}</span>
                                        @else
                                            <ul style="margin: 0; padding-left: 16px; font-size: 0.85rem; color: #475569; line-height: 1.3; list-style-type: disc;">
                                                @foreach($feedbacks as $fb)
                                                    <li>{{ $fb }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    @else
                                        <span style="color: #94a3b8; font-size: 0.85rem;">-</span>
                                    @endif
                                </td>
                                <td class="no-print" style="text-align: center !important; vertical-align: middle;">
                                    <button type="button" class="btn btn-outline btn-detail-nilai" 
                                        data-siswa-id="{{ $siswa->id }}"
                                        style="height: 30px; padding: 0 12px; font-size: 0.8rem; font-weight: 600; border-radius: 4px; border: 1px solid #2563eb; background-color: transparent; color: #2563eb; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; margin: 0 auto;">
                                        <i class="fa-solid fa-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; color: #64748b; padding: 20px;">Belum ada siswa di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- print-footer signatures -->
            <div class="print-footer" style="display: none; margin-top: 50px;">
                <div style="display: flex; justify-content: space-between; padding: 0 50px;">
                    <div>
                        <p>Mengetahui,</p>
                        <p style="margin-bottom: 60px;">Kepala Sekolah SD SIPENA</p>
                        <p>__________________________</p>
                    </div>
                    <div>
                        <p>Jakarta, {{ now()->translatedFormat('d F Y') }}</p>
                        <p style="margin-bottom: 60px;">Guru Mata Pelajaran</p>
                        <p><strong>{{ auth()->user()->name }}</strong></p>
                    </div>
                </div>
                <div style="margin-top: 30px; font-size: 0.8rem; color: #64748b; text-align: center;">
                    <p>Dicetak oleh: {{ auth()->user()->name }} | Tanggal Cetak: {{ now()->translatedFormat('d F Y') }}</p>
                </div>
            </div>

        </div>
    </div>
@else
    <div class="card" style="text-align: center; padding: 40px; border: 1px dashed #cbd5e1; background: #f8fafc;">
        <i class="fa-solid fa-graduation-cap" style="font-size: 3.5rem; color: #94a3b8; margin-bottom: 16px;"></i>
        <h3 style="color: #475569;">Pilih Filter Kelas & Mata Pelajaran Terlebih Dahulu</h3>
        <p style="color: #64748b; max-width: 400px; margin: 8px auto 0 auto;">Gunakan form filter di atas untuk memuat daftar nama siswa dan rekap nilai akademik mereka.</p>
    </div>
@endif

<!-- Modal Input & Edit Nilai -->
<div class="modal-overlay" id="nilaiModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modal-title">Input Nilai Siswa</h3>
            <button type="button" class="close-btn" onclick="closeModal()">&times;</button>
        </div>
        <form id="nilaiForm" action="" method="POST">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            
            <!-- Hidden inputs structure -->
            <input type="hidden" name="siswa_id" id="modal-siswa-id">
            <input type="hidden" name="kelas_id" id="modal-kelas-id">
            <input type="hidden" name="mata_pelajaran_id" id="modal-mapel-id">

            <div class="card-body" style="padding: 24px; display: flex; flex-direction: column; gap: 16px;">
                <!-- Siswa Selection (For new entry) -->
                <div class="form-group" id="siswa-select-container">
                    <label for="modal-siswa-select" style="font-weight: 500;">Pilih Siswa <span class="text-danger">*</span></label>
                    <select id="modal-siswa-select" class="form-control" required style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 40px; box-sizing: border-box;">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Siswa Readonly (For edit entry) -->
                <div class="form-group" id="siswa-text-container" style="display: none;">
                    <label style="font-weight: 500;">Nama Siswa</label>
                    <input type="text" id="modal-siswa-name" class="form-control" readonly style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 40px; box-sizing: border-box; background-color: #f8fafc; color: #64748b;">
                </div>

                <div class="form-row" style="display: flex; gap: 12px;">
                    <div class="form-group" style="flex: 1;">
                        <label for="modal-kategori" style="font-weight: 500;">Kategori Nilai <span class="text-danger">*</span></label>
                        <select name="kategori" id="modal-kategori" class="form-control" required style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 40px; box-sizing: border-box;">
                            <option value="tugas">Tugas</option>
                            <option value="uts">UTS</option>
                            <option value="uas">UAS</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="modal-nilai" style="font-weight: 500;">Nilai (0-100) <span class="text-danger">*</span></label>
                        <input type="number" name="nilai" id="modal-nilai" class="form-control" min="0" max="100" placeholder="0-100" required style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 40px; box-sizing: border-box;">
                    </div>
                </div>

                <div class="form-group">
                    <label for="modal-catatan" style="font-weight: 500;">Catatan / Feedback Guru</label>
                    <textarea name="catatan" id="modal-catatan" class="form-control" rows="3" placeholder="Contoh: Sangat baik di tugas, tingkatkan fokus saat ujian..." style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; box-sizing: border-box; resize: vertical; min-height: 80px;"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary" id="submit-btn"><i class="fa-solid fa-save"></i> Simpan Nilai</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Riwayat Nilai Siswa -->
<div class="modal-overlay" id="detailModal">
    <div class="modal-content" style="max-width: 800px; width: 90%;">
        <div class="modal-header">
            <h3 id="detail-modal-title" style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #1e293b;">Riwayat Nilai Siswa</h3>
            <button type="button" class="close-btn" onclick="closeDetailModal()">&times;</button>
        </div>
        <div class="card-body" style="padding: 24px;">
            <div class="table-responsive">
                <table class="modern-table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kategori</th>
                            <th>Ujian/Judul</th>
                            <th style="text-align: center;">Nilai</th>
                            <th>Tanggal</th>
                            <th>Catatan Guru</th>
                            <th class="no-print" style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="detail-modal-table-body">
                        <!-- Dynamic content filled via javascript -->
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
            <button type="button" class="btn btn-outline" onclick="closeDetailModal()" style="height: 36px; padding: 0 16px; border-radius: 6px; font-weight: 600; cursor: pointer; border: 1px solid #cbd5e1; background-color: transparent;">Tutup</button>
        </div>
    </div>
</div>

<!-- Modal Atur Bobot Nilai -->
<div class="modal-overlay" id="bobotModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Atur Persentase Bobot Nilai</h3>
            <button type="button" class="close-btn" onclick="closeBobotModal()">&times;</button>
        </div>
        <form id="bobotForm" action="{{ route('guru.nilai.bobot.store') }}" method="POST" onsubmit="return validateBobotSum()">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
            <input type="hidden" name="mata_pelajaran_id" value="{{ request('mata_pelajaran_id') }}">

            <div class="card-body" style="padding: 24px; display: flex; flex-direction: column; gap: 16px;">
                <p style="color: #64748b; margin: 0; font-size: 0.9rem;">
                    Tentukan persentase kontribusi masing-masing komponen penilaian terhadap Nilai Akhir (Rapor) siswa. 
                    <strong>Total persentase harus sama dengan 100%.</strong>
                </p>

                <div class="form-group">
                    <label for="bobot-tugas" style="font-weight: 500;">Bobot Nilai Tugas (%) <span class="text-danger">*</span></label>
                    <input type="number" name="persen_tugas" id="bobot-tugas" class="form-control" min="0" max="100" placeholder="Contoh: 30" value="{{ $persenTugas ?? 30 }}" required style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 40px; box-sizing: border-box;">
                </div>

                <div class="form-group">
                    <label for="bobot-uts" style="font-weight: 500;">Bobot Nilai UTS (%) <span class="text-danger">*</span></label>
                    <input type="number" name="persen_uts" id="bobot-uts" class="form-control" min="0" max="100" placeholder="Contoh: 30" value="{{ $persenUts ?? 30 }}" required style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 40px; box-sizing: border-box;">
                </div>

                <div class="form-group">
                    <label for="bobot-uas" style="font-weight: 500;">Bobot Nilai UAS (%) <span class="text-danger">*</span></label>
                    <input type="number" name="persen_uas" id="bobot-uas" class="form-control" min="0" max="100" placeholder="Contoh: 40" value="{{ $persenUas ?? 40 }}" required style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 40px; box-sizing: border-box;">
                </div>

                <div id="bobot-error-msg" style="color: #dc2626; font-size: 0.85rem; font-weight: 600; display: none;"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeBobotModal()">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan Bobot</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.siswaDataMap = {
        @foreach($siswaList as $siswa)
            "{{ $siswa->id }}": {
                name: "{{ addslashes($siswa->name) }}",
                riwayat: {!! json_encode($allNilais->get($siswa->id) ?? collect()) !!}
            },
        @endforeach
    };

    function openInputModal() {
        document.getElementById('modal-title').innerText = 'Tambah Nilai Manual';
        document.getElementById('nilaiForm').action = "{{ route('guru.nilai.store') }}";
        document.getElementById('form-method').value = 'POST';
        
        // Show student select dropdown, hide text info
        document.getElementById('siswa-select-container').style.display = 'block';
        document.getElementById('siswa-text-container').style.display = 'none';
        document.getElementById('modal-siswa-select').required = true;
        document.getElementById('modal-siswa-select').value = '';
        
        document.getElementById('modal-siswa-id').value = '';
        document.getElementById('modal-kelas-id').value = "{{ request('kelas_id') }}";
        document.getElementById('modal-mapel-id').value = "{{ request('mata_pelajaran_id') }}";
        
        document.getElementById('modal-kategori').value = 'tugas';
        document.getElementById('modal-nilai').value = '';
        document.getElementById('modal-catatan').value = '';
        
        document.getElementById('submit-btn').innerHTML = '<i class="fa-solid fa-save"></i> Simpan Nilai';
        document.getElementById('nilaiModal').classList.add('show');
    }

    function openEditModal(nilaiId, siswaId, siswaName, kelasId, mapelId, kategori, nilai, catatan) {
        document.getElementById('modal-title').innerText = 'Edit Nilai - ' + siswaName;
        
        let actionUrl = "{{ route('guru.nilai.update', ':id') }}";
        actionUrl = actionUrl.replace(':id', nilaiId);
        document.getElementById('nilaiForm').action = actionUrl;
        
        document.getElementById('form-method').value = 'PUT';
        
        // Hide student select dropdown, show text info
        document.getElementById('siswa-select-container').style.display = 'none';
        document.getElementById('siswa-text-container').style.display = 'block';
        document.getElementById('modal-siswa-select').required = false;
        
        document.getElementById('modal-siswa-name').value = siswaName;
        document.getElementById('modal-siswa-id').value = siswaId;
        document.getElementById('modal-kelas-id').value = kelasId;
        document.getElementById('modal-mapel-id').value = mapelId;
        
        document.getElementById('modal-kategori').value = kategori;
        document.getElementById('modal-nilai').value = nilai;
        document.getElementById('modal-catatan').value = catatan ? catatan : '';
        
        document.getElementById('submit-btn').innerHTML = '<i class="fa-solid fa-save"></i> Perbarui Nilai';
        document.getElementById('nilaiModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('nilaiModal').classList.remove('show');
    }

    function openDetailModal(siswaId, siswaName, grades) {
        document.getElementById('detail-modal-title').innerText = 'Riwayat Nilai - ' + siswaName;
        const tbody = document.getElementById('detail-modal-table-body');
        tbody.innerHTML = '';

        if (!grades || grades.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; color: #64748b; padding: 20px;">Belum ada riwayat nilai untuk siswa ini.</td></tr>';
        } else {
            grades.forEach((g, index) => {
                const tr = document.createElement('tr');
                
                const formatKategori = g.kategori.toUpperCase();
                const judulUjian = g.ujian ? g.ujian.judul : 'Input Manual';
                const scoreColor = g.nilai >= 70 ? '#16a34a' : '#ef4444';
                
                const dateVal = g.created_at ? new Date(g.created_at) : null;
                const dateStr = dateVal ? dateVal.toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'}) + ' ' + String(dateVal.getHours()).padStart(2, '0') + ':' + String(dateVal.getMinutes()).padStart(2, '0') : '-';
                
                // No
                const tdNo = document.createElement('td');
                tdNo.innerText = index + 1;
                tr.appendChild(tdNo);

                // Kategori
                const tdKategori = document.createElement('td');
                tdKategori.innerHTML = `<span class="badge" style="background-color: #f1f5f9; color: #1e293b; font-weight: 600; text-transform: uppercase; padding: 4px 8px; border-radius: 4px; font-size: 0.75rem;">${formatKategori}</span>`;
                tr.appendChild(tdKategori);

                // Judul
                const tdJudul = document.createElement('td');
                const spanJudul = document.createElement('span');
                spanJudul.style.fontWeight = '500';
                spanJudul.innerText = judulUjian;
                tdJudul.appendChild(spanJudul);
                tr.appendChild(tdJudul);

                // Nilai
                const tdNilai = document.createElement('td');
                tdNilai.style.cssText = `text-align: center; font-weight: bold; color: ${scoreColor}; font-size: 1.05rem;`;
                tdNilai.innerText = g.nilai;
                tr.appendChild(tdNilai);

                // Tanggal
                const tdTanggal = document.createElement('td');
                tdTanggal.innerText = dateStr + ' WIB';
                tr.appendChild(tdTanggal);

                // Catatan
                const tdCatatan = document.createElement('td');
                tdCatatan.innerText = g.catatan || '-';
                tdCatatan.style.fontSize = '0.9rem';
                tdCatatan.style.color = '#475569';
                tr.appendChild(tdCatatan);

                // Aksi
                const tdAksi = document.createElement('td');
                tdAksi.className = 'no-print';
                tdAksi.style.textAlign = 'center';

                if (g.ujian_id) {
                    tdAksi.innerHTML = `<span class="badge bg-light text-dark" style="font-size: 0.8rem; padding: 4px 8px; border-radius: 4px; border: 1px solid #e2e8f0;"><i class="fa-solid fa-laptop"></i> Online</span>`;
                } else {
                    const actionsWrapper = document.createElement('div');
                    actionsWrapper.style.cssText = 'display: inline-flex; gap: 8px; align-items: center;';

                    // Edit button
                    const editBtn = document.createElement('button');
                    editBtn.type = 'button';
                    editBtn.className = 'btn-icon btn-icon-edit';
                    editBtn.title = 'Edit Nilai';
                    editBtn.style.cssText = 'border: none; background: none; cursor: pointer; color: #2563eb; padding: 0;';
                    editBtn.innerHTML = '<i class="fa-solid fa-user-pen"></i>';
                    editBtn.addEventListener('click', function() {
                        closeDetailModal();
                        openEditModal(g.id, siswaId, siswaName, g.kelas_id, g.mata_pelajaran_id, g.kategori, g.nilai, g.catatan || '');
                    });
                    actionsWrapper.appendChild(editBtn);

                    // Delete form/button
                    const deleteUrl = "{{ route('guru.nilai.destroy', ':id') }}".replace(':id', g.id);
                    const deleteForm = document.createElement('form');
                    deleteForm.action = deleteUrl;
                    deleteForm.method = 'POST';
                    deleteForm.style.display = 'inline';
                    deleteForm.addEventListener('submit', function(e) {
                        if (!confirm('Apakah Anda yakin ingin menghapus nilai manual ini?')) {
                            e.preventDefault();
                        }
                    });

                    deleteForm.innerHTML = `
                        <input type="hidden" name="_token" value="${document.querySelector('input[name=\'_token\']').value}">
                        <input type="hidden" name="_method" value="DELETE">
                        <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
                        <input type="hidden" name="mata_pelajaran_id" value="{{ request('mata_pelajaran_id') }}">
                        <button type="submit" class="btn-icon btn-icon-delete" style="background: none; border: none; cursor: pointer; color: #ef4444; padding: 0;" title="Hapus Nilai">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    `;
                    actionsWrapper.appendChild(deleteForm);
                    tdAksi.appendChild(actionsWrapper);
                }
                tr.appendChild(tdAksi);
                tbody.appendChild(tr);
            });
        }

        document.getElementById('detailModal').classList.add('show');
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.remove('show');
    }

    function escapeHtml(text) {
        if (!text) return '';
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function openBobotModal() {
        document.getElementById('bobot-error-msg').style.display = 'none';
        document.getElementById('bobotModal').classList.add('show');
    }

    function closeBobotModal() {
        document.getElementById('bobotModal').classList.remove('show');
    }

    function validateBobotSum() {
        const tugas = parseInt(document.getElementById('bobot-tugas').value) || 0;
        const uts = parseInt(document.getElementById('bobot-uts').value) || 0;
        const uas = parseInt(document.getElementById('bobot-uas').value) || 0;

        const total = tugas + uts + uas;
        if (total !== 100) {
            const errorDiv = document.getElementById('bobot-error-msg');
            errorDiv.innerText = `Total persentase bobot harus tepat 100% (saat ini: ${total}%).`;
            errorDiv.style.display = 'block';
            return false;
        }
        return true;
    }
    function initSiswaSelectListener() {
        const selectEl = document.getElementById('modal-siswa-select');
        if (selectEl) {
            selectEl.addEventListener('change', function() {
                document.getElementById('modal-siswa-id').value = this.value;
            });
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSiswaSelectListener);
    } else {
        initSiswaSelectListener();
    }

    document.addEventListener('click', function(event) {
        const btn = event.target.closest('.btn-detail-nilai');
        if (btn) {
            const siswaId = btn.getAttribute('data-siswa-id');
            const data = window.siswaDataMap[siswaId];
            if (data) {
                openDetailModal(siswaId, data.name, data.riwayat || []);
            }
        }
    });
</script>
@endpush
