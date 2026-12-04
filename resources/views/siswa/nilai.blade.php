@extends('layouts.siswa')

{{--
    Halaman Rekapitulasi Laporan Nilai Akademik Siswa
    Menyajikan widget statistik belajar (Rerata nilai, tertinggi/terendah, peringkat kelas),
    dan tabel rekapitulasi nilai tugas, UTS, UAS, nilai akhir, serta grade kelulusan (A-D) per mata pelajaran.
--}}

@section('title', 'Nilai Siswa')
@section('page_title', 'Rekapitulasi Nilai')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/nilai.css') }}?v=1.1">
<style>
    /* Prevent styling conflict for table container in nilai.css */
    .nilai-container {
        background: transparent;
        padding: 0;
        box-shadow: none;
        margin-top: 0;
    }
    .mapel-icon-small {
        width: 32px;
        height: 32px;
        border-radius: 6px;
    }
</style>
@endpush

@section('content')
<!-- TITLE CARD -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-body">
        <h3 style="color: var(--text-dark); margin-bottom: 8px;">Daftar Nilai Kelas {{ auth()->user()->siswaProfile?->kelas ?? '-' }}</h3>
        <p style="color: var(--text-gray); margin-bottom: 0;">Berikut adalah rekapitulasi nilai tugas, ujian tengah semester (UTS), dan ujian akhir semester (UAS) Anda.</p>
    </div>
</div>

<!-- STATS CARDS -->
<section class="stats-grid" style="margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-icon bg-blue">
            <i class="fa-solid fa-award"></i>
        </div>
        <div class="stat-details">
            <h3>Rata-rata Nilai</h3>
            <div class="stat-value">{{ $averageNilai }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon bg-green">
            <i class="fa-solid fa-circle-up"></i>
        </div>
        <div class="stat-details">
            <h3>Nilai Tertinggi</h3>
            <div class="stat-value">{{ $maxNilai }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon bg-orange">
            <i class="fa-solid fa-circle-down"></i>
        </div>
        <div class="stat-details">
            <h3>Nilai Terendah</h3>
            <div class="stat-value">{{ $minNilai }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon bg-purple">
            <i class="fa-solid fa-trophy"></i>
        </div>
        <div class="stat-details">
            <h3>Peringkat Kelas</h3>
            <div class="stat-value">Ke-{{ $rankingKelas }}</div>
        </div>
    </div>
</section>

<!-- CATEGORY FILTER TABS -->
<div style="margin-bottom: 16px; display: flex; gap: 8px;">
    <a href="{{ route('siswa.nilai') }}" class="btn" style="padding: 8px 16px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.9rem; {{ !$selectedKategori ? 'background-color: #2563eb; color: white;' : 'background-color: #f1f5f9; color: #475569;' }}">Semua</a>
    <a href="{{ route('siswa.nilai', ['kategori' => 'tugas']) }}" class="btn" style="padding: 8px 16px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.9rem; {{ $selectedKategori == 'tugas' ? 'background-color: #2563eb; color: white;' : 'background-color: #f1f5f9; color: #475569;' }}">Tugas</a>
    <a href="{{ route('siswa.nilai', ['kategori' => 'uts']) }}" class="btn" style="padding: 8px 16px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.9rem; {{ $selectedKategori == 'uts' ? 'background-color: #2563eb; color: white;' : 'background-color: #f1f5f9; color: #475569;' }}">UTS</a>
    <a href="{{ route('siswa.nilai', ['kategori' => 'uas']) }}" class="btn" style="padding: 8px 16px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.9rem; {{ $selectedKategori == 'uas' ? 'background-color: #2563eb; color: white;' : 'background-color: #f1f5f9; color: #475569;' }}">UAS</a>
</div>

<!-- TABLE CONTAINER CARD -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th style="text-align: center;">Kategori</th>
                        <th>Judul Ujian</th>
                        <th style="text-align: center;">Nilai</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilais as $item)
                        @php
                            // Determine subject icon and background based on subject name
                            $icon = 'fa-book';
                            $bg = '#eff6ff';
                            $color = '#3b82f6';
                            $mapelLower = strtolower($item->mataPelajaran?->nama_mapel ?? '');
                            
                            if (str_contains($mapelLower, 'matematika')) {
                                $icon = 'fa-calculator';
                                $bg = '#eff6ff'; $color = '#3b82f6';
                            } elseif (str_contains($mapelLower, 'indonesia')) {
                                $icon = 'fa-book-open';
                                $bg = '#fef2f2'; $color = '#ef4444';
                            } elseif (str_contains($mapelLower, 'ipa') || str_contains($mapelLower, 'alam')) {
                                $icon = 'fa-flask';
                                $bg = '#f0fdf4'; $color = '#22c55e';
                            } elseif (str_contains($mapelLower, 'ips') || str_contains($mapelLower, 'sosial')) {
                                $icon = 'fa-globe';
                                $bg = '#fffbeb'; $color = '#f59e0b';
                            }
                        @endphp
                        <tr>
                            <td style="font-weight: 600; color: var(--text-dark);">
                                <div class="mapel-icon-small" style="background: {{ $bg }}; color: {{ $color }}; display: inline-flex; align-items: center; justify-content: center; margin-right: 12px;">
                                    <i class="fa-solid {{ $icon }}"></i>
                                </div>
                                {{ $item->mataPelajaran?->nama_mapel ?? '-' }}
                            </td>
                            <td style="text-align: center;">
                                <span class="badge" style="background-color: #f1f5f9; color: #1e293b; font-weight: 600; text-transform: uppercase; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem;">{{ $item->kategori }}</span>
                            </td>
                            <td>
                                @if($item->ujian_id)
                                    <span style="font-weight: 500; color: #2563eb;">{{ $item->ujian?->judul }}</span>
                                @else
                                    <span style="color: #64748b; font-style: italic;">Input Manual</span>
                                @endif
                            </td>
                            <td style="text-align: center; font-weight: 800; color: {{ $item->nilai >= 70 ? '#22c55e' : '#ef4444' }}; font-size: 1.1rem;">
                                {{ $item->nilai }}
                            </td>
                            <td>{{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }} WIB</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-gray); padding: 32px;">Belum ada nilai untuk kategori ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
