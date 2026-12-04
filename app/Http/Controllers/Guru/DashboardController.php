<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\SiswaProfile;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\Kelas;
use Carbon\Carbon;

/**
 * Controller untuk mengelola tampilan Dashboard Utama Guru
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard guru dengan statistik mengajar, jadwal hari ini, dan riwayat aktivitas terbaru
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $guruId = auth()->id();
        
        // --- REKAP STATISTIK ---
        // Mencari nama-nama kelas unik yang diajar oleh guru berdasarkan Jadwal Pelajaran
        $classNames = JadwalPelajaran::where('guru_id', $guruId)->pluck('kelas')->unique();
        $totalKelas = $classNames->count();
        $totalJadwal = JadwalPelajaran::where('guru_id', $guruId)->count();
        $totalSiswa = SiswaProfile::whereIn('kelas', $classNames)->count(); // Jumlah total siswa yang diajar
        $totalMateri = Materi::where('guru_id', $guruId)->count();
        $totalTugasAktif = Tugas::where('guru_id', $guruId)->where('status', 'Aktif')->count();
        
        // Pemetaan nama hari dari bahasa Inggris ke bahasa Indonesia
        $daysMap = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        
        // Mengidentifikasi hari ini dan jam sekarang berdasarkan Zona Waktu Asia/Jakarta
        $todayDay = $daysMap[Carbon::now('Asia/Jakarta')->format('l')] ?? 'Senin';
        $nowTime = Carbon::now('Asia/Jakarta')->format('H:i:s');
        
        // Mengambil seluruh jadwal mengajar guru pada hari ini saja
        $todaySchedules = JadwalPelajaran::where('guru_id', $guruId)
            ->where('hari', $todayDay)
            ->with('mataPelajaran')
            ->get();

        // Menyaring jadwal mendatang hari ini untuk mencari jadwal mengajar terdekat berikutnya
        $upcomingSchedules = $todaySchedules->filter(fn($s) => $s->jam_mulai > $nowTime)->sortBy('jam_mulai');
        $closestUpcoming = $upcomingSchedules->first();

        // Melakukan penentuan status waktu (Sedang Berlangsung / Berikutnya / Hari Ini) untuk setiap jadwal hari ini
        $todaySchedules = $todaySchedules->map(function($sched) use ($nowTime, $closestUpcoming) {
            $kelasRecord = Kelas::where('nama_kelas', $sched->kelas)->first();
            $sched->kelas_id = $kelasRecord?->id;
            $sched->countdown = null;
            
            // Status 1: Jika jam sekarang berada di rentang waktu jam mulai dan jam selesai (Sedang Berlangsung)
            if ($nowTime >= $sched->jam_mulai && $nowTime <= $sched->jam_selesai) {
                $sched->time_status = 'aktif';
                $sched->priority = 1; 
                $sched->badge_label = 'Sedang Berlangsung';
                $sched->badge_color = 'green';
            // Status 2: Jika jadwal ini merupakan jadwal terdekat berikutnya yang akan datang
            } elseif ($closestUpcoming && $sched->id === $closestUpcoming->id) {
                $sched->time_status = 'terjadwal';
                $sched->priority = 2; 
                $sched->badge_label = 'Berikutnya';
                $sched->badge_color = 'orange';
                
                // Menghitung sisa waktu mundur (countdown) menuju jam mulai kelas
                $startTime = Carbon::createFromFormat('H:i:s', $sched->jam_mulai, 'Asia/Jakarta');
                $currentTime = Carbon::now('Asia/Jakarta');
                $startTime->setDate($currentTime->year, $currentTime->month, $currentTime->day);
                
                $diffInMinutes = (int) $currentTime->diffInMinutes($startTime, false);
                if ($diffInMinutes > 0) {
                    if ($diffInMinutes < 60) {
                        $sched->countdown = "Mulai dalam {$diffInMinutes} menit";
                    } else {
                        $hours = floor($diffInMinutes / 60);
                        $mins = $diffInMinutes % 60;
                        if ($mins > 0) {
                            $sched->countdown = "Mulai dalam {$hours} jam {$mins} menit";
                        } else {
                            $sched->countdown = "Mulai dalam {$hours} jam";
                        }
                    }
                }
            // Status 3: Jadwal biasa hari ini (baik yang sudah terlewati atau masih nanti)
            } else {
                $sched->time_status = $nowTime > $sched->jam_selesai ? 'selesai' : 'terjadwal';
                $sched->priority = 3; 
                $sched->badge_label = 'Hari Ini';
                $sched->badge_color = 'blue';
            }
            return $sched;
        });

        // Mengurutkan jadwal mengajar hari ini: 1. Status prioritas, 2. Jam mulai, 3. Urutan nama kelas
        $todaySchedules = $todaySchedules->sort(function($a, $b) {
            if ($a->priority !== $b->priority) {
                return $a->priority <=> $b->priority;
            }
            if ($a->jam_mulai !== $b->jam_mulai) {
                return strcmp($a->jam_mulai, $b->jam_mulai);
            }
            return strcmp($a->kelas, $b->kelas);
        })->values();
            
        // Mengambil semua jadwal mengajar lengkap guru dari hari Senin s.d Sabtu
        $allSchedules = JadwalPelajaran::where('guru_id', $guruId)
            ->with('mataPelajaran')
            ->get();
            
        $dayOrder = [
            'Senin' => 1,
            'Selasa' => 2,
            'Rabu' => 3,
            'Kamis' => 4,
            'Jumat' => 5,
            'Sabtu' => 6,
            'Minggu' => 7,
        ];
        
        // Mengurutkan seluruh jadwal berdasarkan urutan nama hari, lalu jam mulai kelas
        $allSchedules = $allSchedules->sort(function($a, $b) use ($dayOrder) {
            $orderA = $dayOrder[$a->hari] ?? 99;
            $orderB = $dayOrder[$b->hari] ?? 99;
            if ($orderA !== $orderB) {
                return $orderA <=> $orderB;
            }
            return strcmp($a->jam_mulai, $b->jam_mulai);
        })->values();
        
        // --- AKTIVITAS TERBARU (FEED) ---
        Carbon::setLocale('id');
        
        // Mengambil 5 materi pelajaran terakhir yang diunggah oleh guru
        $recentMateri = Materi::where('guru_id', $guruId)
            ->with(['kelas'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function($m) {
                return [
                    'type' => 'materi',
                    'title' => $m->judul,
                    'desc' => 'Diunggah ke Kelas ' . ($m->kelas->nama_kelas ?? '-'),
                    'icon' => 'fa-solid fa-cloud-arrow-up text-blue',
                    'bg_icon' => 'bg-light-blue',
                    'time' => $m->created_at,
                ];
            });
            
        // Mengambil 5 tugas terakhir yang dibuat oleh guru
        $recentTugas = Tugas::where('guru_id', $guruId)
            ->with(['kelas'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function($t) {
                return [
                    'type' => 'tugas',
                    'title' => $t->judul,
                    'desc' => 'Untuk Kelas ' . ($t->kelas->nama_kelas ?? '-'),
                    'icon' => 'fa-solid fa-clipboard-check text-green',
                    'bg_icon' => 'bg-light-green',
                    'time' => $t->created_at,
                ];
            });
            
        // Menggabungkan materi dan tugas terbaru, lalu mengurutkannya untuk mendapatkan 5 aktivitas teranyar
        $activities = $recentMateri->concat($recentTugas)
            ->sortByDesc('time')
            ->take(5)
            ->values();
            
        return view('guru.dashboard', compact(
            'totalKelas', 
            'totalJadwal',
            'totalSiswa', 
            'totalMateri', 
            'totalTugasAktif', 
            'todaySchedules', 
            'allSchedules',
            'activities'
        ));
    }
}
