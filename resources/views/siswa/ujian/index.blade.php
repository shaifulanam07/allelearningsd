@extends('layouts.siswa')

{{--
    Halaman Daftar Ujian & Kuis Aktif (Siswa)
    Menampilkan daftar tabel kuis kelas yang sedang aktif,
    durasi waktu pelaksanaan, sisa waktu mulai s.d selesai otomatis,
    skor hasil kelulusan pasca pengerjaan ujian, dan tombol detail.
--}}

@section('title', 'Daftar Ujian')
@section('page_title', 'Ujian & Kuis')

@section('content')
<!-- TITLE CARD -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-body">
        <h3 style="color: var(--text-dark); margin-bottom: 8px;">Daftar Ujian Kelas {{ $kelas ?? '-' }}</h3>
        <p style="color: var(--text-gray); margin-bottom: 0;">Berikut adalah daftar ujian berstatus aktif untuk kelas Anda. Tombol mulai akan aktif ketika waktu ujian sudah dibuka.</p>
    </div>
</div>

<!-- TABLE CONTAINER CARD -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Judul Ujian</th>
                        <th>Mata Pelajaran</th>
                        <th>Durasi</th>
                        <th>Waktu Ujian</th>
                        <th>Status</th>
                        <th style="text-align: center;">Nilai</th>
                        <th style="width: 150px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ujianList as $ujian)
                        @php
                            $sub = $submissions->get($ujian->id);
                            $startsAt = $ujian->waktu_mulai_ujian;
                            $endsAt = $ujian->waktu_selesai_otomatis;
                            $statusText = 'Belum Dikerjakan';
                            $badgeClass = 'badge-selesai';
                            $scoreText = '-';

                            if ($sub) {
                                $statusText = 'Sudah Selesai';
                                $badgeClass = 'badge-aktif';
                                $scoreText = $sub->nilai;
                            } elseif (now('Asia/Jakarta')->greaterThanOrEqualTo($endsAt)) {
                                $statusText = 'Ujian Ditutup';
                                $badgeClass = 'badge-libur';
                            } elseif (now('Asia/Jakarta')->isBefore($startsAt)) {
                                $statusText = 'Ujian Belum Dimulai';
                                $badgeClass = 'badge-draft';
                            } else {
                                $statusText = 'Siap Dikerjakan';
                                $badgeClass = 'badge-selesai';
                            }
                        @endphp
                        <tr>
                            <td style="font-weight: 600; color: var(--text-dark);">{{ $ujian->judul }}</td>
                            <td>{{ $ujian->mataPelajaran?->nama_mapel ?? '-' }}</td>
                            <td>{{ $ujian->durasi }} Menit</td>
                            <td style="font-size: 14px; color: var(--text-gray);">
                                Mulai {{ $startsAt->translatedFormat('d M Y, H:i') }} WIB<br>
                                s.d {{ $endsAt->translatedFormat('d M Y, H:i') }} WIB
                            </td>
                            <td>
                                <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                            </td>
                            <td style="font-weight: 800; text-align: center; font-size: 1.1rem; color: {{ $scoreText !== '-' && $scoreText >= 70 ? 'var(--success-color)' : ($scoreText !== '-' ? 'var(--danger-color)' : 'var(--text-gray)') }}">
                                {{ $scoreText }}
                            </td>
                            <td style="text-align: center;">
                                <a href="{{ route('siswa.ujian.show', $ujian) }}" class="btn btn-primary btn-sm" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-file-signature"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-gray); padding: 32px;">Tidak ada ujian aktif saat ini. Hore! 🎉</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
