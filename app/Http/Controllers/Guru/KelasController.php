<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\SiswaProfile;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\AbsensiExport;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Controller untuk mengelola Kegiatan Belajar Mengajar (KBM) guru per kelas.
 * Menangani tampilan kelas, materi ajar, pembuatan tugas, absensi siswa, dan salin modul.
 */
class KelasController extends Controller
{
    /**
     * Menampilkan daftar seluruh kelas yang diajar oleh guru bersangkutan
     * Lengkap dengan deteksi status mengajar hari ini (Sedang Berlangsung, Berikutnya, Selesai)
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $guruId = auth()->id();

        // Pemetaan nama hari ke bahasa Indonesia
        $daysMap = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        $todayDay = $daysMap[\Carbon\Carbon::now('Asia/Jakarta')->format('l')] ?? 'Senin';
        $nowTime = \Carbon\Carbon::now('Asia/Jakarta')->format('H:i:s');

        // Mendapatkan nama-nama kelas unik yang diajar oleh guru
        $classNames = JadwalPelajaran::where('guru_id', $guruId)
            ->pluck('kelas')
            ->filter()
            ->unique()
            ->values();

        // Mengambil semua jadwal mengajar hari ini untuk menghitung sisa waktu/countdown
        $todaySchedules = JadwalPelajaran::where('guru_id', $guruId)
            ->where('hari', $todayDay)
            ->get();
        $upcomingSchedules = $todaySchedules->filter(fn ($s) => $s->jam_mulai > $nowTime)->sortBy('jam_mulai');
        $closestUpcoming = $upcomingSchedules->first();

        // Melakukan mapping data kelas beserta status pelajaran terdekatnya
        $classes = Kelas::whereIn('nama_kelas', $classNames)->get()->map(function ($kelas) use ($guruId, $todayDay, $nowTime, $closestUpcoming) {
            $schedules = JadwalPelajaran::where('guru_id', $guruId)
                ->where('kelas', $kelas->nama_kelas)
                ->with('mataPelajaran')
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();

            $kelas->siswa_count = SiswaProfile::where('kelas', $kelas->nama_kelas)->count();
            $kelas->subject_list = $schedules
                ->pluck('mataPelajaran')
                ->filter()
                ->unique('id')
                ->sortBy('nama_mapel')
                ->values();
            $kelas->subjects = $kelas->subject_list->pluck('nama_mapel')->implode(', ');
            $kelas->hari_list = $schedules->pluck('hari')->filter()->unique()->values();
            $kelas->schedule_count = $schedules->count();
            $kelas->countdown = null;

            // Cari apakah ada jadwal mengajar di kelas ini pada hari ini
            $todaySched = $schedules->first(fn ($s) => $s->hari === $todayDay);

            if ($todaySched) {
                $kelas->is_today = true;
                $kelas->schedule_day = $todaySched->hari;
                $kelas->jam_mulai = $todaySched->jam_mulai;
                $kelas->jam_selesai = $todaySched->jam_selesai;
                $kelas->subject_name = $todaySched->mataPelajaran?->nama_mapel ?: '-';

                // Kasus 1: Pelajaran sedang berlangsung aktif saat ini
                if ($nowTime >= $todaySched->jam_mulai && $nowTime <= $todaySched->jam_selesai) {
                    $kelas->priority = 1;
                    $kelas->time_status = 'aktif';
                    $kelas->badge_label = 'Sedang Berlangsung';
                    $kelas->badge_color = 'green';
                // Kasus 2: Pelajaran berikutnya yang akan mulai hari ini
                } elseif ($closestUpcoming && $todaySched->id === $closestUpcoming->id) {
                    $kelas->priority = 2;
                    $kelas->time_status = 'terjadwal';
                    $kelas->badge_label = 'Berikutnya';
                    $kelas->badge_color = 'orange';

                    $startTime = \Carbon\Carbon::createFromFormat('H:i:s', $todaySched->jam_mulai, 'Asia/Jakarta');
                    $currentTime = \Carbon\Carbon::now('Asia/Jakarta');
                    $startTime->setDate($currentTime->year, $currentTime->month, $currentTime->day);

                    $diffInMinutes = (int) $currentTime->diffInMinutes($startTime, false);
                    if ($diffInMinutes > 0) {
                        if ($diffInMinutes < 60) {
                            $kelas->countdown = "Mulai dalam {$diffInMinutes} menit";
                        } else {
                            $hours = floor($diffInMinutes / 60);
                            $mins = $diffInMinutes % 60;
                            $kelas->countdown = $mins > 0
                                ? "Mulai dalam {$hours} jam {$mins} menit"
                                : "Mulai dalam {$hours} jam";
                        }
                    }
                // Kasus 3: Pelajaran hari ini tapi sudah selesai atau masih lama
                } else {
                    $kelas->priority = 3;
                    $kelas->time_status = $nowTime > $todaySched->jam_selesai ? 'selesai' : 'terjadwal';
                    $kelas->badge_label = 'Hari Ini';
                    $kelas->badge_color = 'blue';
                }
            } else {
                // Kasus 4: Tidak ada jadwal mengajar di kelas ini hari ini
                $kelas->is_today = false;
                $kelas->priority = 4;
                $kelas->time_status = 'other';
                $kelas->badge_label = 'Terjadwal';
                $kelas->badge_color = 'gray';

                $firstSched = $schedules->first();
                $kelas->schedule_day = $firstSched?->hari ?: '-';
                $kelas->jam_mulai = $firstSched?->jam_mulai ?: '23:59:59';
                $kelas->jam_selesai = $firstSched?->jam_selesai ?: '23:59:59';
                $kelas->subject_name = $firstSched?->mataPelajaran?->nama_mapel ?: '-';
            }

            return $kelas;
        });

        // Urutkan kelas berdasarkan prioritas aktifnya dan waktu mulai mengajar
        $classes = $classes->sort(function ($a, $b) {
            if ($a->priority !== $b->priority) {
                return $a->priority <=> $b->priority;
            }
            if ($a->jam_mulai !== $b->jam_mulai) {
                return strcmp($a->jam_mulai, $b->jam_mulai);
            }
            return strcmp($a->nama_kelas, $b->nama_kelas);
        })->values();

        return view('guru.kelas.index', compact('classes'));
    }

    /**
     * Menampilkan detail informasi dan jadwal mata pelajaran di suatu kelas
     * 
     * @param \App\Models\Kelas $kelas
     * @return \Illuminate\View\View
     */
    public function show(Kelas $kelas)
    {
        $this->ensureTeacherCanAccessClass($kelas);

        $context = $this->getClassContext($kelas);
        $subjectSchedules = $context['schedules']
            ->groupBy('mata_pelajaran_id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'mapel' => $first->mataPelajaran,
                    'hari' => $items->pluck('hari')->filter()->unique()->values(),
                    'times' => $items->map(fn ($item) => [
                        'hari' => $item->hari,
                        'jam_mulai' => $item->jam_mulai,
                        'jam_selesai' => $item->jam_selesai,
                    ])->values(),
                    'schedule_count' => $items->count(),
                ];
            })
            ->filter(fn ($item) => $item['mapel'])
            ->sortBy(fn ($item) => $item['mapel']->nama_mapel)
            ->values();

        return view('guru.kelas.show', array_merge([
            'kelas' => $kelas,
            'subjectSchedules' => $subjectSchedules,
        ], $context));
    }

    /**
     * Mengalihkan navigasi ke menu materi mata pelajaran yang dipilih
     * 
     * @param \App\Models\Kelas $kelas
     * @param \App\Models\MataPelajaran $mapel
     * @return \Illuminate\Http\RedirectResponse
     */
    public function mapel(Kelas $kelas, MataPelajaran $mapel)
    {
        $this->ensureTeacherCanAccessSubject($kelas, $mapel);

        return redirect()->route('guru.kelas.mapel.materi', [$kelas->id, $mapel->id]);
    }

    /**
     * Mengalihkan navigasi materi ke mata pelajaran pertama yang diajar di kelas tersebut
     * 
     * @param \App\Models\Kelas $kelas
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function materi(Kelas $kelas, Request $request)
    {
        $mapel = $this->firstSubjectForClass($kelas);

        return redirect()->route('guru.kelas.mapel.materi', [$kelas->id, $mapel->id]);
    }

    /**
     * Menampilkan daftar materi pelajaran untuk mata pelajaran dan kelas tertentu
     * Mendukung fitur pencarian judul materi dan filter status publish/draft
     * 
     * @param \App\Models\Kelas $kelas
     * @param \App\Models\MataPelajaran $mapel
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function materiMapel(Kelas $kelas, MataPelajaran $mapel, Request $request)
    {
        $guruId = auth()->id();
        $this->ensureTeacherCanAccessSubject($kelas, $mapel);
        $context = $this->getClassContext($kelas, $mapel);

        $query = Materi::where('guru_id', $guruId)
            ->where('kelas_id', $kelas->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->with(['mataPelajaran']);

        // Filter Pencarian judul materi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%");
        }
        // Filter status publish atau draft
        if ($request->filled('filter_status')) {
            $query->where('status', $request->filter_status);
        }

        $materiList = $query->latest()->paginate(10)->withQueryString();

        return view('guru.kelas.materi', array_merge([
            'kelas' => $kelas,
            'materiList' => $materiList,
        ], $context));
    }

    /**
     * Mengalihkan navigasi tugas ke mata pelajaran pertama yang diajar di kelas tersebut
     * 
     * @param \App\Models\Kelas $kelas
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function tugas(Kelas $kelas, Request $request)
    {
        $mapel = $this->firstSubjectForClass($kelas);

        return redirect()->route('guru.kelas.mapel.tugas', [$kelas->id, $mapel->id]);
    }

    /**
     * Menampilkan daftar tugas belajar siswa pada mata pelajaran dan kelas tertentu
     * 
     * @param \App\Models\Kelas $kelas
     * @param \App\Models\MataPelajaran $mapel
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function tugasMapel(Kelas $kelas, MataPelajaran $mapel, Request $request)
    {
        $guruId = auth()->id();
        $this->ensureTeacherCanAccessSubject($kelas, $mapel);
        $context = $this->getClassContext($kelas, $mapel);

        $query = Tugas::where('guru_id', $guruId)
            ->where('kelas_id', $kelas->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->with(['mataPelajaran'])
            ->withCount([
                'pengumpulanTugas as jumlah_pengumpulan' => function ($q) {
                    $q->where('status', '!=', 'Belum Mengumpulkan');
                }
            ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%");
        }
        if ($request->filled('filter_status')) {
            $query->where('status', $request->filter_status);
        }

        $tugasList = $query->latest()->paginate(10)->withQueryString();

        // Mengambil data satu tugas untuk dimuat ke form edit jika ada query parameter edit_id
        $selectedTugas = null;
        if ($request->filled('edit_id')) {
            $selectedTugas = Tugas::where('guru_id', $guruId)
                ->where('kelas_id', $kelas->id)
                ->where('mata_pelajaran_id', $mapel->id)
                ->find($request->edit_id);
        }

        return view('guru.kelas.tugas', array_merge([
            'kelas' => $kelas,
            'tugasList' => $tugasList,
            'selectedTugas' => $selectedTugas,
        ], $context));
    }

    /**
     * Mengalihkan ke halaman input nilai rapor untuk mapel dan kelas terpilih
     * 
     * @param \App\Models\Kelas $kelas
     * @param \App\Models\MataPelajaran $mapel
     * @return \Illuminate\Http\RedirectResponse
     */
    public function nilaiMapel(Kelas $kelas, MataPelajaran $mapel)
    {
        $this->ensureTeacherCanAccessSubject($kelas, $mapel);

        return redirect()->route('guru.nilai.index', [
            'kelas_id' => $kelas->id,
            'mata_pelajaran_id' => $mapel->id,
        ]);
    }

    /**
     * Mengalihkan navigasi absensi ke mata pelajaran pertama yang diajar di kelas tersebut
     * 
     * @param \App\Models\Kelas $kelas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function absensi(Kelas $kelas)
    {
        $mapel = $this->firstSubjectForClass($kelas);

        return redirect()->route('guru.kelas.mapel.absensi', [$kelas->id, $mapel->id]);
    }

    /**
     * Menampilkan lembar absensi/presensi siswa pada kelas, mapel, dan tanggal tertentu
     * 
     * @param \App\Models\Kelas $kelas
     * @param \App\Models\MataPelajaran $mapel
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function absensiMapel(Kelas $kelas, MataPelajaran $mapel, Request $request)
    {
        $this->ensureTeacherCanAccessSubject($kelas, $mapel);
        $context = $this->getClassContext($kelas, $mapel);
        // Mendapatkan tanggal presensi aktif (default hari ini)
        $selectedDate = $request->query('tanggal', now('Asia/Jakarta')->toDateString());

        // Ambil semua daftar siswa yang terdaftar di kelas bersangkutan
        $siswaList = User::where('role', 'siswa')
            ->whereHas('siswaProfile', function ($q) use ($kelas) {
                $q->where('kelas', $kelas->nama_kelas);
            })
            ->with('siswaProfile')
            ->get();

        // Ambil rekam presensi yang sudah di-input sebelumnya untuk tanggal ini
        $absensiBySiswa = Absensi::where('guru_id', auth()->id())
            ->where('kelas_id', $kelas->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->whereDate('tanggal', $selectedDate)
            ->get()
            ->keyBy('siswa_id');

        return view('guru.kelas.absensi', array_merge([
            'kelas' => $kelas,
            'mapel' => $mapel,
            'siswaList' => $siswaList,
            'absensiBySiswa' => $absensiBySiswa,
            'selectedDate' => $selectedDate,
            'absensiStorageSupported' => true,
        ], $context));
    }

    /**
     * Menyimpan/memperbarui rekapitulasi absensi harian siswa ke database
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Kelas $kelas
     * @param \App\Models\MataPelajaran $mapel
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeAbsensi(Request $request, Kelas $kelas, MataPelajaran $mapel)
    {
        $this->ensureTeacherCanAccessSubject($kelas, $mapel);

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'absensi' => ['required', 'array'],
            'absensi.*.status' => ['required', 'in:hadir,izin,sakit,alpa'],
            'absensi.*.keterangan' => ['nullable', 'string'],
        ]);

        $siswaIds = User::where('role', 'siswa')
            ->whereHas('siswaProfile', function ($q) use ($kelas) {
                $q->where('kelas', $kelas->nama_kelas);
            })
            ->pluck('id');

        // Mengambil detail jadwal mengajar aktif untuk relasi ID absensi
        $jadwal = JadwalPelajaran::where('guru_id', auth()->id())
            ->where('kelas', $kelas->nama_kelas)
            ->where('mata_pelajaran_id', $mapel->id)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->first();

        // Lakukan pengisian absensi massal per baris siswa
        foreach ($validated['absensi'] as $siswaId => $row) {
            if (! $siswaIds->contains((int) $siswaId)) {
                continue;
            }

            Absensi::updateOrCreate(
                [
                    'siswa_id' => (int) $siswaId,
                    'kelas_id' => $kelas->id,
                    'mata_pelajaran_id' => $mapel->id,
                    'guru_id' => auth()->id(),
                    'tanggal' => $validated['tanggal'],
                ],
                [
                    'jadwal_pelajaran_id' => $jadwal?->id,
                    'status' => $row['status'],
                    'keterangan' => $row['keterangan'] ?? null,
                ]
            );
        }

        return redirect()
            ->route('guru.kelas.mapel.absensi', [
                'kelas' => $kelas->id,
                'mapel' => $mapel->id,
                'tanggal' => $validated['tanggal'],
            ])
            ->with('success', 'Absensi berhasil disimpan.');
    }

    /**
     * Menampilkan daftar profil siswa (anggota kelas) yang diajar
     * 
     * @param \App\Models\Kelas $kelas
     * @return \Illuminate\View\View
     */
    public function anggota(Kelas $kelas)
    {
        $this->ensureTeacherCanAccessClass($kelas);
        $context = $this->getClassContext($kelas);

        $siswaList = User::where('role', 'siswa')
            ->whereHas('siswaProfile', function ($q) use ($kelas) {
                $q->where('kelas', $kelas->nama_kelas);
            })
            ->with('siswaProfile')
            ->get();

        return view('guru.kelas.anggota', array_merge([
            'kelas' => $kelas,
            'siswaList' => $siswaList,
        ], $context));
    }

    /**
     * Mengambil parameter pelengkap konteks kelas (daftar mapel, daftar hari, total siswa, dll.)
     * 
     * @param \App\Models\Kelas $kelas
     * @param \App\Models\MataPelajaran|null $selectedMapel
     * @return array
     */
    private function getClassContext(Kelas $kelas, ?MataPelajaran $selectedMapel = null): array
    {
        $guruId = auth()->id();
        $schedules = JadwalPelajaran::where('guru_id', $guruId)
            ->where('kelas', $kelas->nama_kelas)
            ->with('mataPelajaran')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $subjectList = $schedules
            ->pluck('mataPelajaran')
            ->filter()
            ->unique('id')
            ->sortBy('nama_mapel')
            ->values();
        $contextSchedules = $selectedMapel
            ? $schedules->where('mata_pelajaran_id', $selectedMapel->id)->values()
            : $schedules;
        $subjects = $subjectList->pluck('nama_mapel')->implode(', ');
        $hariList = $contextSchedules->pluck('hari')->filter()->unique()->values();
        $scheduleCount = $contextSchedules->count();
        $siswaCount = SiswaProfile::where('kelas', $kelas->nama_kelas)->count();

        $teacherClassQuery = JadwalPelajaran::where('guru_id', $guruId);
        if ($selectedMapel) {
            $teacherClassQuery->where('mata_pelajaran_id', $selectedMapel->id);
        }
        $teacherClassNames = $teacherClassQuery->pluck('kelas')->filter()->unique();
        $teacherClasses = Kelas::whereIn('nama_kelas', $teacherClassNames)->get();

        $mataPelajaran = $selectedMapel ? collect([$selectedMapel]) : $subjectList;

        return compact(
            'subjects',
            'subjectList',
            'hariList',
            'scheduleCount',
            'siswaCount',
            'teacherClasses',
            'mataPelajaran',
            'selectedMapel',
            'schedules'
        );
    }

    /**
     * Mendapatkan mata pelajaran pertama yang diajar oleh guru di kelas tertentu
     * 
     * @param \App\Models\Kelas $kelas
     * @return \App\Models\MataPelajaran
     */
    private function firstSubjectForClass(Kelas $kelas): MataPelajaran
    {
        $this->ensureTeacherCanAccessClass($kelas);

        $schedule = JadwalPelajaran::where('guru_id', auth()->id())
            ->where('kelas', $kelas->nama_kelas)
            ->with('mataPelajaran')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->first();

        if (! $schedule?->mataPelajaran) {
            abort(404, 'Mata pelajaran untuk kelas ini tidak ditemukan.');
        }

        return $schedule->mataPelajaran;
    }

    /**
     * Pengamanan: Memastikan guru memiliki jadwal mengajar di kelas ini
     * 
     * @param \App\Models\Kelas $kelas
     * @return void
     */
    private function ensureTeacherCanAccessClass(Kelas $kelas): void
    {
        $allowed = JadwalPelajaran::where('guru_id', auth()->id())
            ->where('kelas', $kelas->nama_kelas)
            ->exists();

        abort_unless($allowed, 403, 'Anda tidak memiliki akses ke kelas ini.');
    }

    /**
     * Pengamanan: Memastikan guru mengajar mapel ini di kelas ini
     * 
     * @param \App\Models\Kelas $kelas
     * @param \App\Models\MataPelajaran $mapel
     * @return void
     */
    private function ensureTeacherCanAccessSubject(Kelas $kelas, MataPelajaran $mapel): void
    {
        $allowed = JadwalPelajaran::where('guru_id', auth()->id())
            ->where('kelas', $kelas->nama_kelas)
            ->where('mata_pelajaran_id', $mapel->id)
            ->exists();

        abort_unless($allowed, 403, 'Anda tidak mengajar mata pelajaran ini di kelas tersebut.');
    }

    /**
     * Mendistribusikan/menyalin materi ajar yang sama ke kelas paralel/tujuan lain
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Materi $materi
     * @return \Illuminate\Http\RedirectResponse
     */
    public function salinMateri(Request $request, Materi $materi)
    {
        $request->validate([
            'target_kelas_ids' => 'required|array',
            'target_kelas_ids.*' => 'exists:kelas,id',
        ]);

        foreach ($request->target_kelas_ids as $clsId) {
            $exists = Materi::where('path_file', $materi->path_file)
                ->where('kelas_id', $clsId)
                ->exists();
            if (! $exists) {
                Materi::create([
                    'judul' => $materi->judul,
                    'deskripsi' => $materi->deskripsi,
                    'mata_pelajaran_id' => $materi->mata_pelajaran_id,
                    'kelas_id' => $clsId,
                    'guru_id' => auth()->id(),
                    'nama_file' => $materi->nama_file,
                    'path_file' => $materi->path_file,
                    'tipe_file' => $materi->tipe_file,
                    'ukuran_file' => $materi->ukuran_file,
                    'status' => $materi->status,
                ]);
            }
        }

        return back()->with('success', 'Materi berhasil disalin ke kelas terpilih.');
    }

    /**
     * Mendistribusikan/menyalin tugas belajar yang sama ke kelas paralel/tujuan lain
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Tugas $tugas
     * @return \Illuminate\Http\RedirectResponse
     */
    public function salinTugas(Request $request, Tugas $tugas)
    {
        if ($request->has('target_kelas_ids')) {
            $targetKelasIds = array_values(array_filter(array_unique($request->target_kelas_ids)));
            $request->merge(['target_kelas_ids' => $targetKelasIds]);
        }

        $request->validate([
            'target_kelas_ids' => 'required|array',
            'target_kelas_ids.*' => 'exists:kelas,id|distinct',
        ]);

        foreach ($request->target_kelas_ids as $clsId) {
            $exists = Tugas::where('guru_id', auth()->id())
                ->where('judul', $tugas->judul)
                ->where('kelas_id', $clsId)
                ->where('mata_pelajaran_id', $tugas->mata_pelajaran_id)
                ->where('deadline', $tugas->deadline)
                ->exists();
            if (! $exists) {
                Tugas::create([
                    'judul' => $tugas->judul,
                    'deskripsi' => $tugas->deskripsi,
                    'mata_pelajaran_id' => $tugas->mata_pelajaran_id,
                    'kelas_id' => $clsId,
                    'guru_id' => auth()->id(),
                    'tanggal_mulai' => $tugas->tanggal_mulai,
                    'deadline' => $tugas->deadline,
                    'file_lampiran' => $tugas->file_lampiran,
                    'status' => $tugas->status,
                ]);
            }
        }

        return back()->with('success', 'Tugas berhasil dibagikan ke kelas terpilih.');
    }

    /**
     * Melakukan export rekapitulasi absensi kelas/mapel ke PDF
     */
    public function exportAbsensiPdf(Kelas $kelas, MataPelajaran $mapel, Request $request)
    {
        $this->ensureTeacherCanAccessSubject($kelas, $mapel);
        $selectedDate = $request->query('tanggal', now('Asia/Jakarta')->toDateString());

        $siswaList = User::where('role', 'siswa')
            ->whereHas('siswaProfile', function ($q) use ($kelas) {
                $q->where('kelas', $kelas->nama_kelas);
            })
            ->with('siswaProfile')
            ->orderBy('name')
            ->get();

        $absensiBySiswa = Absensi::where('guru_id', auth()->id())
            ->where('kelas_id', $kelas->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->whereDate('tanggal', $selectedDate)
            ->get()
            ->keyBy('siswa_id');

        $pdf = Pdf::loadView('guru.kelas.absensi_pdf', [
            'kelas' => $kelas,
            'mapel' => $mapel,
            'siswaList' => $siswaList,
            'absensiBySiswa' => $absensiBySiswa,
            'selectedDate' => $selectedDate,
        ]);

        $pdf->setPaper('a4', 'portrait');

        $filename = 'Laporan_Presensi_' . str_replace(' ', '_', $kelas->nama_kelas) . '_' . str_replace(' ', '_', $mapel->nama_mapel) . '_' . $selectedDate . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Melakukan export rekapitulasi absensi kelas/mapel ke Excel
     */
    public function exportAbsensiExcel(Kelas $kelas, MataPelajaran $mapel, Request $request)
    {
        $this->ensureTeacherCanAccessSubject($kelas, $mapel);
        $selectedDate = $request->query('tanggal', now('Asia/Jakarta')->toDateString());

        $filename = 'Laporan_Presensi_' . str_replace(' ', '_', $kelas->nama_kelas) . '_' . str_replace(' ', '_', $mapel->nama_mapel) . '_' . $selectedDate . '.xlsx';

        return Excel::download(new AbsensiExport($kelas->id, $mapel->id, $selectedDate), $filename);
    }
}
