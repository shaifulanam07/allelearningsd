@extends('layouts.siswa')

{{--
    Halaman Daftar Mata Pelajaran Aktif (Siswa)
    Menyajikan grid card mapel terjadwal untuk kelas siswa aktif
    beserta rekap jumlah modul materi di masing-masing mata pelajaran.
--}}

@section('title', 'Mata Pelajaran')
@section('page_title', 'Mata Pelajaran')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/matapelajaran.css') }}">
@endpush

@section('content')
<!-- TITLE CARD -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-body">
        <h3 style="color: var(--text-dark); margin-bottom: 8px;">Mata Pelajaran Kelas {{ auth()->user()->siswaProfile?->kelas ?? '-' }}</h3>
        <p style="color: var(--text-gray); margin-bottom: 0;">Pilih mata pelajaran di bawah ini untuk melihat modul, materi, dan tugas yang tersedia.</p>
    </div>
</div>

<!-- MAPEL GRID -->
<div class="mapel-grid">
    @forelse($mapelList as $mapel)
        <div class="mapel-card">
            <div class="mapel-icon {{ $mapel->color_class }}">
                <i class="fa-solid {{ $mapel->icon_class }}"></i>
            </div>
            <div class="mapel-info">
                <h3>{{ $mapel->nama_mapel }}</h3>
                <p><i class="fa-solid fa-file-lines"></i> {{ $mapel->materi_count }} Modul Materi</p>
            </div>
            <a href="{{ route('siswa.mapel.detail', $mapel->id) }}" style="text-decoration: none;">
                <button class="btn-pelajari">Pelajari <i class="fa-solid fa-arrow-right"></i></button>
            </a>
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 48px; color: var(--text-gray); width: 100%;">
            <div class="card-body">
                <i class="fa-solid fa-folder-open" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 16px; display: block;"></i>
                <p style="margin-bottom: 0; font-weight: 500;">Tidak ada mata pelajaran yang terjadwal untuk kelas Anda saat ini.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
