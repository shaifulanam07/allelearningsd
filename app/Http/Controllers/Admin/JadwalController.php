<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Controller untuk mengelola Jadwal Pelajaran sekolah oleh Administrator
 */
class JadwalController extends Controller
{
    /**
     * Menampilkan daftar Guru beserta jumlah jadwal mengajar masing-masing
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $guru = User::query()
            ->with('guruProfile')
            ->withCount('jadwalMengajar')
            ->where('role', 'guru')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.jadwal', [
            'pageMode' => 'teacher-list',
            'guru' => $guru,
        ]);
    }

    /**
     * Menampilkan halaman jadwal pelajaran khusus untuk satu Guru terpilih
     * 
     * @param \App\Models\User $guru
     * @return \Illuminate\View\View
     */
    public function guru(User $guru): View
    {
        return $this->guruScheduleView($guru);
    }

    /**
     * Membuka form tambah jadwal pelajaran untuk Guru tertentu
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function create(Request $request): RedirectResponse|View
    {
        $guruId = $request->query('guru_id');
        $guru = $guruId ? User::where('role', 'guru')->find($guruId) : null;

        if (! $guru) {
            return redirect()
                ->route('admin.jadwal.index')
                ->withErrors(['guru' => 'Pilih guru terlebih dahulu sebelum menambah jadwal.']);
        }

        return $this->createForGuru($guru);
    }

    /**
     * Menampilkan modal pembuatan jadwal yang terbuka
     * 
     * @param \App\Models\User $guru
     * @return \Illuminate\View\View
     */
    public function createForGuru(User $guru): View
    {
        return $this->guruScheduleView($guru)->with([
            'showModal' => true,
            'formMode' => 'create',
        ]);
    }

    /**
     * Menyimpan data jadwal pelajaran baru ke database
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateJadwal($request);

        JadwalPelajaran::create($validated);

        return redirect()
            ->route('admin.jadwal.guru', $validated['guru_id'])
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Membuka form edit untuk jadwal pelajaran tertentu
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\JadwalPelajaran $jadwal
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, JadwalPelajaran $jadwal): View
    {
        $guru = $jadwal->guru;
        abort_unless($guru instanceof User, 404);

        return $this->editForGuru($guru, $jadwal);
    }

    /**
     * Menampilkan modal edit jadwal untuk Guru terkait yang sedang aktif terbuka
     * 
     * @param \App\Models\User $guru
     * @param \App\Models\JadwalPelajaran $jadwal
     * @return \Illuminate\View\View
     */
    public function editForGuru(User $guru, JadwalPelajaran $jadwal): View
    {
        $this->ensureGuru($guru);
        abort_unless((int) $jadwal->guru_id === (int) $guru->id, 404);

        return $this->guruScheduleView($guru)->with([
            'showModal' => true,
            'formMode' => 'edit',
            'selectedJadwal' => $jadwal,
        ]);
    }

    /**
     * Memperbarui data jadwal pelajaran di database
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\JadwalPelajaran $jadwal
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, JadwalPelajaran $jadwal): RedirectResponse
    {
        $validated = $this->validateJadwal($request, $jadwal);

        $jadwal->update($validated);

        return redirect()
            ->route('admin.jadwal.guru', $jadwal->guru_id)
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal pelajaran tertentu
     * 
     * @param \App\Models\JadwalPelajaran $jadwal
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(JadwalPelajaran $jadwal): RedirectResponse
    {
        $guruId = $jadwal->guru_id;
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.guru', $guruId)
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    /**
     * Helper untuk mengambil data jadwal, daftar kelas, dan mata pelajaran guna merender view jadwal
     * 
     * @param \App\Models\User $guru
     * @return \Illuminate\View\View
     */
    private function guruScheduleView(User $guru): View
    {
        $this->ensureGuru($guru);

        $jadwal = JadwalPelajaran::query()
            ->with(['mataPelajaran', 'guru.guruProfile'])
            ->where('guru_id', $guru->id)
            // Mengurutkan jadwal berdasarkan urutan hari Senin - Sabtu, lalu jam mulai
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->paginate(10);

        return view('admin.jadwal', [
            'pageMode' => 'teacher-schedule',
            'jadwal' => $jadwal,
            'kelas' => Kelas::orderBy('nama_kelas')->get(),
            'mataPelajaran' => MataPelajaran::orderBy('nama_mapel')->get(),
            'selectedGuru' => $guru->load('guruProfile'),
            'formMode' => 'create',
            'selectedJadwal' => null,
        ]);
    }

    /**
     * Pengamanan: Memastikan user memiliki role 'guru'
     * 
     * @param \App\Models\User $guru
     * @return void
     */
    private function ensureGuru(User $guru): void
    {
        abort_unless($guru->role === 'guru', 404);
    }

    /**
     * Melakukan validasi input form jadwal dan pengecekan duplikasi jadwal identik
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\JadwalPelajaran|null $jadwal
     * @return array
     */
    private function validateJadwal(Request $request, ?JadwalPelajaran $jadwal = null): array
    {
        if ($jadwal) {
            $request->merge(['guru_id' => $jadwal->guru_id]);
        }

        $validated = $request->validate([
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'guru_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'guru'),
            ],
            'hari' => [
                'required',
                Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']),
            ],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kelas' => ['required', 'string', 'max:50', 'exists:kelas,nama_kelas'],
        ]);

        $hari = $validated['hari'];
        $jamMulai = $validated['jam_mulai'];
        $jamSelesai = $validated['jam_selesai'];
        $kelasName = $validated['kelas'];
        $guruId = $validated['guru_id'];

        // 1. Cek Bentrok Guru: Guru sudah mengajar di kelas lain pada hari dan jam yang beririsan
        $guruConflict = JadwalPelajaran::query()
            ->where('guru_id', $guruId)
            ->where('hari', $hari)
            ->where(function ($query) use ($jamMulai, $jamSelesai) {
                $query->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>', $jamMulai);
            })
            ->when($jadwal, fn ($query) => $query->whereKeyNot($jadwal->id))
            ->first();

        if ($guruConflict) {
            $mapelName = $guruConflict->mataPelajaran?->nama_mapel ?? 'Mapel';
            throw ValidationException::withMessages([
                'jam_mulai' => "Jadwal bentrok! Guru tersebut sudah dijadwalkan mengajar kelas {$guruConflict->kelas} untuk mata pelajaran {$mapelName} pada hari {$hari} pukul {$guruConflict->jam_mulai} - {$guruConflict->jam_selesai}.",
            ]);
        }

        // 2. Cek Bentrok Kelas: Kelas tersebut sudah memiliki mata pelajaran lain pada hari dan jam yang beririsan
        $kelasConflict = JadwalPelajaran::query()
            ->where('kelas', $kelasName)
            ->where('hari', $hari)
            ->where(function ($query) use ($jamMulai, $jamSelesai) {
                $query->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>', $jamMulai);
            })
            ->when($jadwal, fn ($query) => $query->whereKeyNot($jadwal->id))
            ->first();

        if ($kelasConflict) {
            $mapelName = $kelasConflict->mataPelajaran?->nama_mapel ?? 'Mapel';
            $teacherName = $kelasConflict->guru?->name ?? 'Guru';
            throw ValidationException::withMessages([
                'jam_mulai' => "Jadwal bentrok! Kelas {$kelasName} sudah memiliki jadwal pelajaran {$mapelName} bersama {$teacherName} pada hari {$hari} pukul {$kelasConflict->jam_mulai} - {$kelasConflict->jam_selesai}.",
            ]);
        }

        return $validated;
    }
}
