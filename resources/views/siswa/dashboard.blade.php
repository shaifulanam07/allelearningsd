@extends('layouts.siswa')

{{--
    Halaman Dashboard Utama Siswa
    Menampilkan banner selamat datang personal, data rekap statistik belajar siswa (Materi dibaca, tugas selesai/tertunda, rerata nilai),
    jadwal pelajaran kelas aktif hari ini, banner jalan pintas bermain game edukasi matematika,
    dan feed feed notifikasi tugas/kuis terbaru beserta status penilaiannya.
--}}

@section('title', 'Beranda Siswa')
@section('page_title')
Halo, {{ explode(' ', auth()->user()->name)[0] }}! 👋
@endsection

@section('content')
<!-- WELCOME BANNER -->
<div class="welcome-section">
    <div class="welcome-text">
        <h1>Selamat Datang di SIPENA</h1>
        <p>Aplikasi E-Learning Sekolah Dasar. Tempat belajar yang menyenangkan, interaktif, dan penuh prestasi! Kelas {{ auth()->user()->siswaProfile?->kelas ?? '-' }} (NIS: {{ auth()->user()->siswaProfile?->nis ?? '-' }})</p>
    </div>
    <div class="welcome-image">
        <i class="fa-solid fa-face-smile-beam animate-bounce"></i>
    </div>
</div>

<!-- OVERVIEW STATS CARDS -->
<section class="stats-grid">
    @php
        // Statistics calculated in Controller
    @endphp
    
    <div class="stat-card">
        <div class="stat-icon bg-blue">
            <i class="fa-solid fa-book"></i>
        </div>
        <div class="stat-details">
            <h3>Materi Dibaca</h3>
            <div class="stat-value">{{ $materiCount }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon bg-purple">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="stat-details">
            <h3>Tugas Selesai</h3>
            <div class="stat-value">{{ $tugasSelesai }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon bg-orange">
            <i class="fa-solid fa-file-pen"></i>
        </div>
        <div class="stat-details">
            <h3>Tugas Tertunda</h3>
            <div class="stat-value">{{ $tugasTertunda }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon bg-green">
            <i class="fa-solid fa-award"></i>
        </div>
        <div class="stat-details">
            <h3>Rata-rata Nilai</h3>
            <div class="stat-value">{{ $averageScore > 0 ? $averageScore : '-' }}</div>
        </div>
    </div>
</section>

<!-- MAIN GRID -->
<section class="main-grid">
    <!-- LEFT COLUMN -->
    <div class="column-left">
        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
                <h3>Jadwal Kelas Hari Ini</h3>
                <a href="{{ route('siswa.mapel') }}" style="font-size: 0.85rem; color: var(--primary-color); text-decoration: none; font-weight: 600;">
                    Lihat Pelajaran <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="card-body">
                @php
                    // Schedules passed from Controller
                @endphp
                @forelse($schedules as $sched)
                    @php
                        $startTime = \Carbon\Carbon::parse($sched->jam_mulai);
                        $endTime = \Carbon\Carbon::parse($sched->jam_selesai);
                        $duration = $startTime->diffInMinutes($endTime);
                    @endphp
                    <div class="schedule-item">
                        <div class="schedule-time">
                            <span class="time">{{ $startTime->format('H:i') }}</span>
                            <span class="meridian">{{ $duration }} Mnt</span>
                        </div>
                        <div class="schedule-details" style="flex-grow: 1;">
                            <h4>{{ $sched->mataPelajaran?->nama_mapel }}</h4>
                            <p><i class="fa-solid fa-chalkboard-user"></i> {{ $sched->guru?->name ?? 'Belum ada guru' }} ({{ $sched->hari }})</p>
                        </div>
                        <div style="display: flex; align-items: center;">
                            <a href="{{ route('siswa.mapel.detail', $sched->mataPelajaran?->id ?: '1') }}" class="btn btn-primary btn-sm" style="text-decoration: none;">
                                Masuk Kelas
                            </a>
                        </div>
                    </div>
                @empty
                    <div style="padding: 20px; text-align: center; color: var(--text-gray); width: 100%;">
                        Tidak ada jadwal pelajaran untuk Kelas {{ $siswaKelas ?? '-' }} hari ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- GAME CARD BANNER -->
        <div class="game-card" style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%); border-radius: var(--border-radius); padding: 24px; color: white; position: relative; overflow: hidden; box-shadow: var(--shadow-md); display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div class="game-content" style="position: relative; z-index: 2; max-width: 75%;">
                <h3 style="color: white; font-size: 1.35rem; font-weight: 700; margin-bottom: 8px;">Bosan Belajar? Yuk Main! 🎮</h3>
                <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.5; margin-bottom: 16px;">Tingkatkan logikamu dengan game edukasi matematika yang seru dan dapatkan poin tambahan.</p>
                <a href="{{ route('siswa.game.index') }}" class="btn btn-primary" style="background-color: var(--warning); border-color: var(--warning); color: white; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-play"></i> Main Sekarang
                </a>
            </div>
            <div style="font-size: 5rem; opacity: 0.15; position: absolute; right: 24px; bottom: 0;">
                <i class="fa-solid fa-puzzle-piece"></i>
            </div>
        </div>
    </div>

    <!-- RIGHT COLUMN -->
    <div class="column-right">
        <div class="card">
            <div class="card-header">
                <h3>Tugas & Kuis Terbaru</h3>
                <a href="{{ route('siswa.tugas.index') }}" style="font-size: 0.85rem; color: var(--primary-color); text-decoration: none; font-weight: 600;">
                    Semua
                </a>
            </div>
            <div class="card-body">
                @php
                    // Recent tugas passed from Controller
                @endphp
                <ul class="activity-list">
                    @forelse($recentTugas as $t)
                        @php
                            $sub = $submissions->get($t->id);
                            $statusLabel = 'Belum';
                            $statusClass = 'badge-draft';
                            $iconClass = 'bg-light-blue text-blue';
                            $scoreText = '';
                            
                            if ($sub) {
                                if ($sub->status === 'Dinilai') {
                                    $statusLabel = 'Dinilai';
                                    $statusClass = 'badge-aktif';
                                    $iconClass = 'bg-light-green text-green';
                                    $scoreText = "Nilai: " . $sub->nilai . "/100";
                                } elseif ($sub->status === 'Sudah Mengumpulkan') {
                                    $statusLabel = 'Menunggu';
                                    $statusClass = 'badge-selesai';
                                    $iconClass = 'bg-light-purple text-purple';
                                    $scoreText = 'Sudah dikumpulkan';
                                }
                            }
                        @endphp
                        <li style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 12px;">
                            <div class="activity-icon {{ $iconClass }}">
                                <i class="fa-solid {{ $statusLabel === 'Dinilai' ? 'fa-check-double' : 'fa-file-arrow-up' }}"></i>
                            </div>
                            <div class="activity-info" style="flex-grow: 1;">
                                <h4 style="font-size: 0.95rem; font-weight: 600;"><a href="{{ route('siswa.tugas.show', $t->id) }}" style="color: var(--text-dark); text-decoration: none;">{{ $t->judul }}</a></h4>
                                <p style="font-size: 0.8rem; color: var(--text-gray); margin-bottom: 2px;">{{ $t->mataPelajaran?->nama_mapel }}</p>
                                <p class="time-ago" style="font-size: 0.75rem;">{{ $scoreText ?: 'Tenggat: ' . $t->deadline->translatedFormat('d M, H:i') }}</p>
                            </div>
                            <div style="display: flex; align-items: center;">
                                <span class="badge {{ $statusClass }}" style="font-size: 0.75rem;">{{ $statusLabel }}</span>
                            </div>
                        </li>
                    @empty
                        <div style="padding: 15px; text-align: center; color: var(--text-gray);">
                            Tidak ada tugas terbaru.
                        </div>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
