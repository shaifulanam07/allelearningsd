<?php

namespace App\Http\Controllers\Admin;

use App\Exports\SiswaTemplateExport;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\SiswaProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Controller untuk mengelola data Pengguna (User) oleh Administrator.
 * Menyediakan fungsi CRUD untuk Guru dan Siswa, kenaikan kelas, serta impor data siswa via Excel.
 */
class UserController extends Controller
{
    /**
     * Menampilkan halaman utama manajemen user dengan statistik ringkas.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        return view('admin.kelola-user', [
            'pageMode' => 'landing',
            'guruCount' => User::where('role', 'guru')->count(),
            'siswaCount' => User::where('role', 'siswa')->count(),
        ]);
    }

    /**
     * Menampilkan daftar pengguna dengan role Guru.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function guru(Request $request): View
    {
        return $this->roleIndex($request, 'guru');
    }

    /**
     * Menampilkan daftar pengguna dengan role Siswa.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function siswa(Request $request): View
    {
        return $this->roleIndex($request, 'siswa');
    }

    /**
     * Alias untuk halaman form pembuatan Guru.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request): View
    {
        return $this->createGuru($request);
    }

    /**
     * Menampilkan halaman daftar guru dengan modal pembuatan data guru terbuka.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function createGuru(Request $request): View
    {
        return $this->roleIndex($request, 'guru')->with([
            'showModal' => true,
            'formMode' => 'create',
            'defaultRole' => 'guru',
        ]);
    }

    /**
     * Menampilkan halaman daftar siswa dengan modal pembuatan data siswa terbuka.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function createSiswa(Request $request): View
    {
        return $this->roleIndex($request, 'siswa')->with([
            'showModal' => true,
            'formMode' => 'create',
            'defaultRole' => 'siswa',
        ]);
    }

    /**
     * Menampilkan form proses kenaikan kelas bagi siswa.
     * 
     * @return \Illuminate\View\View
     */
    public function naikKelasForm(): View
    {
        return view('admin.naik-kelas', [
            'kelas' => Kelas::orderBy('nama_kelas')->get(),
        ]);
    }

    /**
     * API JSON untuk mendapatkan daftar siswa berdasarkan ID Kelas (untuk kebutuhan form kenaikan kelas).
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSiswaByKelas(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
        ]);

        $kelas = Kelas::findOrFail($validated['kelas_id']);

        // Ambil data siswa yang terdaftar di kelas tersebut
        $siswa = User::query()
            ->with('siswaProfile')
            ->where('role', 'siswa')
            ->whereHas('siswaProfile', function ($query) use ($kelas) {
                $query->where('kelas', $kelas->nama_kelas);
            })
            ->orderBy('name')
            ->get()
            ->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'nis' => $user->siswaProfile?->nis,
                    'kelas' => $user->siswaProfile?->kelas,
                ];
            });

        return response()->json([
            'kelas' => $kelas->nama_kelas,
            'siswa' => $siswa,
        ]);
    }

    /**
     * Memproses kenaikan atau pemindahan kelas siswa terpilih secara massal.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function prosesNaikKelas(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kelas_asal_id' => ['required', 'exists:kelas,id'],
            'kelas_tujuan_id' => ['required', 'exists:kelas,id', 'different:kelas_asal_id'],
            'siswa_ids' => ['required', 'array', 'min:1'],
            'siswa_ids.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
        ], [
            'kelas_tujuan_id.different' => 'Kelas asal dan kelas tujuan tidak boleh sama.',
            'siswa_ids.required' => 'Pilih minimal satu siswa untuk dipindahkan.',
            'siswa_ids.min' => 'Pilih minimal satu siswa untuk dipindahkan.',
        ]);

        $kelasAsal = Kelas::findOrFail($validated['kelas_asal_id']);
        $kelasTujuan = Kelas::findOrFail($validated['kelas_tujuan_id']);
        $siswaIds = collect($validated['siswa_ids'])->map(fn ($id) => (int) $id)->unique()->values();

        // Validasi kesesuaian data siswa dengan kelas asalnya
        $validSiswa = User::query()
            ->where('role', 'siswa')
            ->whereIn('id', $siswaIds)
            ->whereHas('siswaProfile', function ($query) use ($kelasAsal) {
                $query->where('kelas', $kelasAsal->nama_kelas);
            })
            ->get(['id']);

        if ($validSiswa->count() !== $siswaIds->count()) {
            return back()
                ->withErrors([
                    'siswa_ids' => 'Ada siswa yang tidak valid atau bukan berasal dari kelas asal yang dipilih.',
                ])
                ->withInput();
        }

        // Lakukan pemindahan kelas secara aman menggunakan database transaction
        $updatedCount = DB::transaction(function () use ($validSiswa, $kelasAsal, $kelasTujuan) {
            return SiswaProfile::query()
                ->whereIn('user_id', $validSiswa->pluck('id'))
                ->where('kelas', $kelasAsal->nama_kelas)
                ->update(['kelas' => $kelasTujuan->nama_kelas]);
        });

        return redirect()
            ->route('admin.users.siswa')
            ->with('success', "Berhasil memindahkan {$updatedCount} siswa dari kelas {$kelasAsal->nama_kelas} ke kelas {$kelasTujuan->nama_kelas}.");
    }

    /**
     * Mengunduh template file Excel untuk mempermudah impor data siswa.
     * 
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadSiswaTemplate()
    {
        return Excel::download(new SiswaTemplateExport, 'template_import_siswa.xlsx');
    }

    /**
     * Membaca file Excel yang diunggah dan menampilkan halaman tinjauan (preview) data sebelum disimpan.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function importSiswa(Request $request): RedirectResponse|View
    {
        $request->validateWithBag('import', [
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ], [
            'file_excel.required' => 'Pilih file Excel terlebih dahulu.',
            'file_excel.mimes' => 'File harus berformat .xlsx, .xls, atau .csv.',
        ]);

        try {
            // Membaca isi file Excel menjadi array
            $data = Excel::toArray(new class implements \Maatwebsite\Excel\Concerns\ToArray {
                public function array(array $array)
                {
                    return $array;
                }
            }, $request->file('file_excel'));
        } catch (\Throwable $exception) {
            return $this->backWithImportErrors([
                'Gagal membaca file Excel: ' . $exception->getMessage(),
            ]);
        }

        $rows = $data[0] ?? [];

        if (count($rows) === 0) {
            session()->forget('preview_import_siswa');
            return $this->backWithImportErrors([
                'File Excel kosong atau tidak terbaca.',
            ]);
        }

        // Normalisasi header kolom untuk menghindari ketidakcocokan huruf kapital/spasi
        $headers = array_map(fn ($value) => $this->normalizeImportHeader($value), $rows[0]);
        $columns = [
            'nama' => array_search('nama', $headers, true),
            'email' => array_search('email', $headers, true),
            'password' => array_search('password', $headers, true),
            'nis' => array_search('nis', $headers, true),
            'kelas' => array_search('kelas', $headers, true),
        ];

        // Pastikan kolom wajib terdeteksi
        $missingColumns = collect($columns)
            ->filter(fn ($index) => $index === false)
            ->keys()
            ->map(fn ($column) => ucfirst($column))
            ->all();

        if ($missingColumns) {
            session()->forget('preview_import_siswa');
            return $this->backWithImportErrors([
                'Format kolom Excel tidak sesuai. Kolom wajib: Nama, Email, Password, NIS, Kelas. Kolom tidak ditemukan: ' . implode(', ', $missingColumns) . '.',
            ]);
        }

        // Olah data baris demi baris untuk persiapan tinjauan
        $previewRows = $this->buildSiswaImportPreview($rows, $columns);

        if (count($previewRows) === 0) {
            session()->forget('preview_import_siswa');
            return $this->backWithImportErrors([
                'Tidak ada data siswa yang dapat dipreview. Baris kosong akan dilewati.',
            ]);
        }

        // Pisahkan data yang valid dan hitung jumlah data yang salah (error)
        $validRows = collect($previewRows)
            ->where('is_valid', true)
            ->map(fn ($row) => $this->stripPreviewOnlyFields($row))
            ->values()
            ->all();
        $errorCount = collect($previewRows)->where('is_valid', false)->count();

        // Simpan sementara di session jika semua baris valid
        if ($errorCount === 0) {
            session(['preview_import_siswa' => $validRows]);
        } else {
            session()->forget('preview_import_siswa');
        }

        return view('admin.import-siswa-preview', [
            'previewRows' => $previewRows,
            'totalRows' => count($previewRows),
            'validCount' => count($validRows),
            'errorCount' => $errorCount,
            'canImport' => $errorCount === 0 && count($validRows) > 0,
        ]);
    }

    /**
     * Mengonfirmasi dan menyimpan seluruh data siswa dari tinjauan impor ke database.
     * 
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function confirmImportSiswa(): RedirectResponse|View
    {
        $previewRows = session('preview_import_siswa', []);

        if (empty($previewRows)) {
            return redirect()
                ->route('admin.users.siswa')
                ->withErrors(['import' => ['Tidak ada data preview yang bisa dikonfirmasi. Silakan upload file Excel lagi.']], 'import')
                ->with('showImportModal', true);
        }

        // Jalankan pengecekan akhir sebelum benar-benar di-insert ke database
        $errors = $this->validateSiswaRowsBeforeInsert($previewRows);

        if ($errors) {
            session()->forget('preview_import_siswa');
            $previewRows = $this->rowsWithConfirmationErrors($previewRows, $errors);
            $errorCount = collect($previewRows)->where('is_valid', false)->count();

            return view('admin.import-siswa-preview', [
                'previewRows' => $previewRows,
                'totalRows' => count($previewRows),
                'validCount' => count($previewRows) - $errorCount,
                'errorCount' => $errorCount,
                'canImport' => false,
                'confirmationFailed' => true,
            ]);
        }

        // Lakukan pengisian data ke tabel users dan siswa_profiles
        DB::transaction(function () use ($previewRows) {
            $this->createImportedSiswa($previewRows);
        });

        session()->forget('preview_import_siswa');

        return redirect()
            ->route('admin.users.siswa')
            ->with('success', 'Berhasil mengimport ' . count($previewRows) . ' siswa.');
    }

    /**
     * Membatalkan proses impor siswa dan menghapus data tinjauan dari session.
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancelImportSiswa(): RedirectResponse
    {
        session()->forget('preview_import_siswa');
        return redirect()
            ->route('admin.users.siswa')
            ->with('success', 'Preview import siswa dibatalkan.');
    }

    /**
     * Menyimpan data pengguna baru (Guru/Siswa/Admin) secara manual lewat form input.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        // Bungkus dalam transaksi database demi menjaga integritas data
        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            $this->syncProfile($user, $validated);
        });

        return redirect()
            ->route($this->roleRouteName($validated['role']))
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Menampilkan modal/form edit data pengguna.
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, User $user): View
    {
        if (! in_array($user->role, ['guru', 'siswa'], true)) {
            abort(404);
        }

        return $this->roleIndex($request, $user->role)->with([
            'showModal' => true,
            'formMode' => 'edit',
            'selectedUser' => $user->load(['guruProfile', 'siswaProfile']),
            'defaultRole' => $user->role,
        ]);
    }

    /**
     * Memperbarui data pengguna beserta profilnya di database.
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUser($request, $user);

        // Pengamanan: Mencegah penghapusan/perubahan role admin terakhir agar sistem tidak terkunci
        if ($user->isAdmin() && $validated['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()
                ->withErrors([
                    'role' => 'Admin terakhir tidak boleh diubah menjadi role lain.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($user, $validated) {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ]);

            if (! empty($validated['password'])) {
                $user->update(['password' => Hash::make($validated['password'])]);
            }

            $this->syncProfile($user, $validated);
        });

        return redirect()
            ->route($this->roleRouteName($validated['role']))
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna dari database.
     * 
     * @param \App\Models\User $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User $user): RedirectResponse
    {
        // Pengamanan: Mencegah penghapusan admin terakhir
        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors([
                'delete' => 'Admin terakhir tidak boleh dihapus.',
            ]);
        }

        $deletedRole = $user->role;
        $user->delete(); // Karena menggunakan Cascade On Delete, profil terkait akan ikut terhapus

        return redirect()
            ->route($this->roleRouteName($deletedRole))
            ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Mengambil daftar user berdasarkan role tertentu, mendukung pencarian dan filter kelas.
     * 
     * @param \Illuminate\Http\Request $request
     * @param string $role
     * @return \Illuminate\View\View
     */
    private function roleIndex(Request $request, string $role): View
    {
        abort_unless(in_array($role, ['guru', 'siswa'], true), 404);

        $search = $request->query('search');
        $selectedKelas = $role === 'siswa' ? $request->query('kelas') : null;
        $kelasOptions = collect();

        // Mengambil seluruh opsi nama kelas jika menampilkan halaman siswa
        if ($role === 'siswa') {
            $kelasOptions = Kelas::query()
                ->orderBy('nama_kelas')
                ->pluck('nama_kelas')
                ->merge(
                    SiswaProfile::query()
                        ->whereNotNull('kelas')
                        ->where('kelas', '!=', '')
                        ->distinct()
                        ->orderBy('kelas')
                        ->pluck('kelas')
                )
                ->unique()
                ->sortBy(fn ($kelas) => $kelas, SORT_NATURAL)
                ->values();
        }

        // Query daftar pengguna dengan relasi profilnya
        $users = User::query()
            ->with(['guruProfile', 'siswaProfile'])
            ->where('role', $role)
            ->when($role === 'siswa', function ($query) use ($selectedKelas) {
                $query->whereHas('siswaProfile', function ($query) use ($selectedKelas) {
                    if ($selectedKelas) {
                        $query->where('kelas', $selectedKelas);
                    }
                });
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kelola-user', [
            'pageMode' => 'role-list',
            'users' => $users,
            'selectedRole' => $role,
            'search' => $search,
            'selectedKelas' => $selectedKelas,
            'kelasOptions' => $kelasOptions,
            'formMode' => 'create',
            'selectedUser' => null,
            'defaultRole' => $role,
        ]);
    }

    /**
     * Mendapatkan nama rute URL berdasarkan role pengguna.
     * 
     * @param string $role
     * @return string
     */
    private function roleRouteName(string $role): string
    {
        return match ($role) {
            'guru' => 'admin.users.guru',
            'siswa' => 'admin.users.siswa',
            default => 'admin.users.index',
        };
    }

    /**
     * Melakukan validasi input form data pengguna (dan validasi unik NIP/NIS).
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User|null $user
     * @return array
     */
    private function validateUser(Request $request, ?User $user = null): array
    {
        $nipUniqueRule = Rule::unique('guru_profiles', 'nip');
        $nisUniqueRule = Rule::unique('siswa_profiles', 'nis');

        if ($user?->guruProfile) {
            $nipUniqueRule->ignore($user->guruProfile->id);
        }

        if ($user?->siswaProfile) {
            $nisUniqueRule->ignore($user->siswaProfile->id);
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'guru', 'siswa'])],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'alamat' => ['nullable', 'string'],
            'nip' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'nis' => ['nullable', 'string', 'max:50'],
            'kelas' => ['nullable', 'string', 'max:50'],
        ];

        // Validasi khusus untuk guru
        if ($request->input('role') === 'guru') {
            $rules['nip'] = [
                'required',
                'string',
                'max:50',
                $nipUniqueRule,
            ];
            $rules['no_hp'] = ['required', 'string', 'max:30'];
        }

        // Validasi khusus untuk siswa
        if ($request->input('role') === 'siswa') {
            $rules['nis'] = [
                'required',
                'string',
                'max:50',
                $nisUniqueRule,
            ];
            $rules['kelas'] = ['required', 'string', 'max:50'];
        }

        return $request->validate($rules);
    }

    /**
     * Menyinkronkan data profil tambahan sesuai peran (Guru/Siswa) dan menghapus profil peran lama jika berubah.
     * 
     * @param \App\Models\User $user
     * @param array $validated
     * @return void
     */
    private function syncProfile(User $user, array $validated): void
    {
        if ($user->role === 'guru') {
            $user->siswaProfile()->delete(); // Hapus profil siswa jika sebelumnya siswa
            $user->guruProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip' => $validated['nip'],
                    'nama' => $validated['name'],
                    'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'no_hp' => $validated['no_hp'],
                ]
            );
            return;
        }

        if ($user->role === 'siswa') {
            $user->guruProfile()->delete(); // Hapus profil guru jika sebelumnya guru
            $user->siswaProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nis' => $validated['nis'],
                    'nama' => $validated['name'],
                    'kelas' => $validated['kelas'],
                    'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                ]
            );
            return;
        }

        // Jika menjadi Admin, hapus kedua profil di atas
        $user->guruProfile()->delete();
        $user->siswaProfile()->delete();
    }

    /**
     * Memetakan baris-baris data dari file Excel dan melakukan validasi format serta duplikasi lokal/file.
     * 
     * @param array $rows
     * @param array $columns
     * @return array
     */
    private function buildSiswaImportPreview(array $rows, array $columns): array
    {
        $validKelasLookup = $this->validKelasLookup();
        $previewRows = [];
        $emailsInFile = [];
        $nisInFile = [];

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];

            if ($this->isEmptyImportRow($row)) {
                continue;
            }

            $rowNumber = $i + 1;
            $nama = $this->getImportCell($row, $columns['nama']);
            $email = strtolower($this->getImportCell($row, $columns['email']));
            $password = $this->getImportCell($row, $columns['password']);
            $nis = $this->getImportCell($row, $columns['nis']);
            $kelasInput = $this->getImportCell($row, $columns['kelas']);
            $kelasKey = strtolower($kelasInput);
            $rowErrors = [];

            if ($nama === '') {
                $rowErrors[] = 'Nama wajib diisi';
            }

            if ($email === '') {
                $rowErrors[] = 'Email wajib diisi';
            } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $rowErrors[] = 'Email tidak valid';
            }

            if ($nis === '') {
                $rowErrors[] = 'NIS wajib diisi';
            }

            if ($kelasInput === '') {
                $rowErrors[] = 'Kelas wajib diisi';
            } elseif (! $validKelasLookup->has($kelasKey)) {
                $rowErrors[] = "Kelas {$kelasInput} tidak ditemukan";
            }

            if ($email !== '') {
                if (isset($emailsInFile[$email])) {
                    $rowErrors[] = 'Email duplikat di file Excel';
                }
                $emailsInFile[$email] = true;
            }

            if ($nis !== '') {
                if (isset($nisInFile[$nis])) {
                    $rowErrors[] = 'NIS duplikat di file Excel';
                }
                $nisInFile[$nis] = true;
            }

            $previewRows[] = [
                'row_number' => $rowNumber,
                'nama' => $nama,
                'email' => $email,
                'password' => $password !== '' ? $password : 'password',
                'password_status' => $password !== '' ? 'Diisi' : 'Default: password',
                'nis' => $nis,
                'kelas' => $validKelasLookup[$kelasKey] ?? $kelasInput,
                'errors' => $rowErrors,
                'is_valid' => empty($rowErrors),
            ];
        }

        // Periksa duplikasi data terhadap data riil yang sudah ada di database
        $existingErrors = $this->existingSiswaImportErrors($previewRows);

        return collect($previewRows)
            ->map(function (array $row) use ($existingErrors) {
                $row['errors'] = array_merge($row['errors'], $existingErrors[$row['row_number']] ?? []);
                $row['is_valid'] = empty($row['errors']);
                return $row;
            })
            ->values()
            ->all();
    }

    /**
     * Memeriksa ketersediaan Email & NIS di database untuk data siswa yang akan diimpor.
     * 
     * @param array $previewRows
     * @return array
     */
    private function existingSiswaImportErrors(array $previewRows): array
    {
        $candidateRows = collect($previewRows)
            ->filter(fn ($row) => filter_var($row['email'], FILTER_VALIDATE_EMAIL) && $row['nis'] !== '');

        $existingEmails = User::query()
            ->whereIn('email', $candidateRows->pluck('email'))
            ->pluck('email')
            ->map(fn ($email) => strtolower($email))
            ->flip();

        $existingNis = SiswaProfile::query()
            ->whereIn('nis', $candidateRows->pluck('nis'))
            ->pluck('nis')
            ->flip();

        $errors = [];

        foreach ($candidateRows as $row) {
            if ($existingEmails->has($row['email'])) {
                $errors[$row['row_number']][] = 'Email sudah digunakan';
            }

            if ($existingNis->has($row['nis'])) {
                $errors[$row['row_number']][] = 'NIS sudah digunakan';
            }
        }

        return $errors;
    }

    /**
     * Memvalidasi ulang baris data siswa sesaat sebelum dilakukan penyimpanan massal.
     * 
     * @param array $rows
     * @return array
     */
    private function validateSiswaRowsBeforeInsert(array $rows): array
    {
        $validKelasLookup = $this->validKelasLookup();
        $errors = $this->existingSiswaImportErrors($rows);

        foreach ($rows as $row) {
            $kelasKey = strtolower(trim((string) $row['kelas']));

            if (! $validKelasLookup->has($kelasKey)) {
                $errors[$row['row_number']][] = 'Kelas tidak ditemukan saat konfirmasi';
            }
        }

        return $errors;
    }

    /**
     * Melampirkan pesan error konfirmasi pada baris tinjauan yang tidak valid.
     * 
     * @param array $rows
     * @param array $errors
     * @return array
     */
    private function rowsWithConfirmationErrors(array $rows, array $errors): array
    {
        return collect($rows)
            ->map(function (array $row) use ($errors) {
                $row['password_status'] = $row['password_status'] ?? 'Diisi';
                $row['errors'] = $errors[$row['row_number']] ?? [];
                $row['is_valid'] = empty($row['errors']);
                return $row;
            })
            ->values()
            ->all();
    }

    /**
     * Menghapus field pembantu preview agar data bersih sebelum dimasukkan ke session/database.
     * 
     * @param array $row
     * @return array
     */
    private function stripPreviewOnlyFields(array $row): array
    {
        unset($row['errors'], $row['is_valid']);
        return $row;
    }

    /**
     * Memasukkan data siswa hasil impor secara berurutan ke database.
     * 
     * @param array $rows
     * @return void
     */
    private function createImportedSiswa(array $rows): void
    {
        foreach ($rows as $row) {
            $user = User::create([
                'name' => $row['nama'],
                'email' => $row['email'],
                'password' => Hash::make($row['password']),
                'role' => 'siswa',
            ]);

            $user->siswaProfile()->create([
                'nis' => $row['nis'],
                'nama' => $row['nama'],
                'kelas' => $row['kelas'],
                'jenis_kelamin' => null,
                'alamat' => null,
            ]);
        }
    }

    /**
     * Membangun daftar lookup nama kelas yang valid dari database untuk mempercepat pencarian.
     * 
     * @return \Illuminate\Support\Collection
     */
    private function validKelasLookup(): \Illuminate\Support\Collection
    {
        return Kelas::query()
            ->pluck('nama_kelas')
            ->merge(
                SiswaProfile::query()
                    ->whereNotNull('kelas')
                    ->where('kelas', '!=', '')
                    ->distinct()
                    ->pluck('kelas')
            )
            ->map(fn ($kelas) => trim((string) $kelas))
            ->filter()
            ->unique()
            ->values()
            ->mapWithKeys(fn ($kelas) => [strtolower($kelas) => $kelas]);
    }

    /**
     * Menghapus spasi dan mengubah header excel menjadi huruf kecil.
     * 
     * @param mixed $value
     * @return string
     */
    private function normalizeImportHeader(mixed $value): string
    {
        return strtolower(trim((string) $value));
    }

    /**
     * Mengambil nilai sel excel secara aman.
     * 
     * @param array $row
     * @param int|false $index
     * @return string
     */
    private function getImportCell(array $row, int|false $index): string
    {
        if ($index === false || ! array_key_exists($index, $row)) {
            return '';
        }
        return trim((string) $row[$index]);
    }

    /**
     * Memeriksa apakah suatu baris di Excel kosong.
     * 
     * @param array $row
     * @return bool
     */
    private function isEmptyImportRow(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }
        return true;
    }

    /**
     * Mengembalikan respons ke halaman sebelumnya dengan melampirkan daftar pesan kesalahan impor.
     * 
     * @param array $errors
     * @return \Illuminate\Http\RedirectResponse
     */
    private function backWithImportErrors(array $errors): RedirectResponse
    {
        session()->forget('preview_import_siswa');

        return back()
            ->withErrors(['import' => $errors], 'import')
            ->with('showImportModal', true);
    }
}
