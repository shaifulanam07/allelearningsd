@extends('layouts.admin')

@section('title', 'Kelola User')
@section('page_title', 'Manajemen User')

@push('styles')
    <style>
        .user-choice-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 18px;
        }

        .user-choice-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-height: 220px;
            padding: 24px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .user-choice-card:hover {
            border-color: #93c5fd;
            box-shadow: 0 16px 38px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }

        .choice-icon {
            align-items: center;
            border-radius: 14px;
            display: inline-flex;
            height: 48px;
            justify-content: center;
            width: 48px;
        }

        .choice-icon.guru {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .choice-icon.siswa {
            background: #dcfce7;
            color: #15803d;
        }

        .choice-title {
            color: #1e293b;
            display: block;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .choice-desc {
            color: #64748b;
            line-height: 1.55;
            margin: 0;
        }

        .choice-footer {
            align-items: center;
            color: #2563eb;
            display: flex;
            font-weight: 700;
            gap: 8px;
            justify-content: space-between;
            margin-top: auto;
        }

        .choice-count {
            color: #475569;
            font-size: 14px;
            font-weight: 700;
        }

        .filter-actions {
            align-items: center;
            display: flex;
            gap: 12px;
            min-width: 0;
        }

        .header-actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-secondary-action {
            align-items: center;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            color: #1d4ed8;
            display: inline-flex;
            font-size: 15px;
            font-weight: 700;
            gap: 8px;
            padding: 12px 18px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-secondary-action:hover {
            background: #dbeafe;
            color: #1e40af;
            transform: translateY(-1px);
        }

        .btn-success-action {
            align-items: center;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            color: #15803d;
            display: inline-flex;
            font-size: 15px;
            font-weight: 700;
            gap: 8px;
            padding: 12px 18px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-success-action:hover {
            background: #bbf7d0;
            color: #166534;
            transform: translateY(-1px);
        }

        .import-help {
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            border-radius: 8px;
            color: #334155;
            line-height: 1.6;
            margin-bottom: 20px;
            padding: 14px 16px;
        }

        .import-help code {
            background: #dbeafe;
            border-radius: 6px;
            color: #1e3a8a;
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-top: 8px;
            padding: 8px;
            white-space: normal;
        }

        .import-error-list {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            color: #991b1b;
            margin-bottom: 18px;
            max-height: 220px;
            overflow-y: auto;
            padding: 12px 16px;
        }

        .import-error-list ul {
            margin: 0;
            padding-left: 18px;
        }

        .filter-actions .search-box {
            min-width: min(420px, 100%);
        }

        .filter-select {
            min-width: 210px;
        }

        .filter-select select {
            width: 100%;
            min-height: 46px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            color: #334155;
            font: inherit;
            font-size: 14px;
            outline: none;
            padding: 12px 14px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .filter-select select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .empty-state {
            color: #64748b;
            padding: 32px;
            text-align: center;
        }

        .profile-fields {
            display: none;
        }

        .profile-fields.show {
            display: block;
        }

        .btn-link-reset,
        .btn-back-link {
            color: #64748b;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-link-reset:hover,
        .btn-back-link:hover {
            color: #1e293b;
        }

        .delete-form {
            display: inline-flex;
        }

        .action-btns {
            flex-wrap: wrap;
        }

        .profile-meta {
            color: #334155;
            font-weight: 600;
            line-height: 1.5;
        }

        .profile-meta span {
            color: #64748b;
            display: block;
            font-size: 12px;
            font-weight: 500;
            margin-top: 2px;
        }

        .pagination nav {
            align-items: center;
            display: flex;
            gap: 10px;
        }

        @media (max-width: 820px) {
            .user-choice-grid {
                grid-template-columns: 1fr;
            }

            .content-header,
            .filter-actions,
            .header-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .filter-actions .search-box,
            .filter-actions .filter-select,
            .filter-actions .btn-save,
            .header-actions .btn-add,
            .header-actions .btn-secondary-action,
            .header-actions .btn-success-action {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endpush

@section('content')
    {{-- TAMPILAN 1: Pilihan Utama (Landing Page) Manajemen User --}}
    @if (($pageMode ?? 'landing') === 'landing')
        <section class="admin-page-header">
            <div>
                <h3>Kelola User</h3>
                <p>Pilih data yang ingin dikelola agar akun guru dan siswa tidak bercampur.</p>
            </div>
        </section>

        <div class="user-choice-grid">
            {{-- Pintasan menuju manajemen data Guru --}}
            <a href="{{ route('admin.users.guru') }}" class="user-choice-card">
                <span class="choice-icon guru"><i class="fa-solid fa-chalkboard-user"></i></span>
                <div>
                    <span class="choice-title">Data Guru</span>
                    <p class="choice-desc">Kelola akun guru, email login, NIP, nomor HP, dan profil pengajar.</p>
                </div>
                <div class="choice-footer">
                    <span class="choice-count">{{ $guruCount ?? 0 }} guru</span>
                    <span>Masuk <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>

            {{-- Pintasan menuju manajemen data Siswa --}}
            <a href="{{ route('admin.users.siswa') }}" class="user-choice-card">
                <span class="choice-icon siswa"><i class="fa-solid fa-user-graduate"></i></span>
                <div>
                    <span class="choice-title">Data Siswa</span>
                    <p class="choice-desc">Kelola akun siswa, email login, NIS, kelas, dan profil peserta didik.</p>
                </div>
                <div class="choice-footer">
                    <span class="choice-count">{{ $siswaCount ?? 0 }} siswa</span>
                    <span>Masuk <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
        </div>
    @else
        {{-- TAMPILAN 2: Tabel Manajemen Guru atau Siswa Terpilih --}}
        @php
            $isEdit = ($formMode ?? 'create') === 'edit' && $selectedUser;
            $modalRole = old('role', $selectedUser?->role ?? ($defaultRole ?? $selectedRole ?? 'guru'));
            $guruProfile = $selectedUser?->guruProfile;
            $siswaProfile = $selectedUser?->siswaProfile;
            $isGuruPage = ($selectedRole ?? 'guru') === 'guru';
            $roleLabel = $isGuruPage ? 'Guru' : 'Siswa';
            $sectionRoute = $isGuruPage ? route('admin.users.guru') : route('admin.users.siswa');
            $createRoute = $isGuruPage ? route('admin.users.guru.create') : route('admin.users.siswa.create');
            $selectedKelas = $selectedKelas ?? '';
            $importErrors = $errors->getBag('import');
        @endphp

        <section class="admin-page-header">
            <div>
                <a class="btn-back-link" href="{{ route('admin.users.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke pilihan Kelola User
                </a>
                <h3 style="margin-top: 8px;">Data {{ $roleLabel }}</h3>
                <p>Menampilkan akun {{ strtolower($roleLabel) }} saja. Akun admin tidak ditampilkan di halaman ini.</p>
            </div>

            <div class="header-actions">
                {{-- Opsi Khusus Halaman Siswa: Naik Kelas massal, Impor Excel, dan Unduh Template Excel --}}
                @unless ($isGuruPage)
                    <a href="{{ route('admin.users.siswa.naik-kelas') }}" class="btn-secondary-action">
                        <i class="fa-solid fa-people-arrows"></i> Naik Kelas Massal
                    </a>

                    <a href="#importSiswaModal" class="btn-success-action">
                        <i class="fa-solid fa-file-excel"></i> Import Excel
                    </a>

                    <a href="{{ route('admin.users.siswa.template') }}" class="btn-secondary-action">
                        <i class="fa-solid fa-download"></i> Download Template
                    </a>
                @endunless

                <a href="{{ $createRoute }}" class="btn-add" style="text-decoration: none;">
                    <i class="fa-solid fa-plus"></i> Tambah {{ $roleLabel }}
                </a>
            </div>
        </section>

        {{-- Baris Filter Pencarian dan Filter Kelas (untuk Siswa) --}}
        <section class="content-header">
            <form class="filter-actions" action="{{ $sectionRoute }}" method="GET">
                <div class="search-box">
                    <span><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau email {{ strtolower($roleLabel) }}...">
                </div>

                @unless ($isGuruPage)
                    <div class="filter-select">
                        <select name="kelas" aria-label="Filter kelas siswa">
                            <option value="">Semua Kelas</option>
                            @foreach (($kelasOptions ?? collect()) as $kelasOption)
                                <option value="{{ $kelasOption }}" @selected($selectedKelas === $kelasOption)>
                                    {{ $kelasOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endunless

                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-filter"></i> Cari
                </button>

                @if ($search || $selectedKelas)
                    <a href="{{ $sectionRoute }}" class="btn-link-reset">Reset</a>
                @endif
            </form>
        </section>

        {{-- Tabel Utama Data Pengguna --}}
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        @if ($isGuruPage)
                            <th>NIP</th>
                            <th>No HP</th>
                        @else
                            <th>NIS</th>
                            <th>Kelas</th>
                        @endif
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="user-info">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" alt="User">
                                    <div class="user-details">
                                        <span class="user-name">{{ $user->name }}</span>
                                        <span class="user-email">{{ $user->email }}</span>
                                    </div>
                                </div>
                            </td>
                            {{-- Tampilkan Kolom Profil Sesuai Hak Akses (Guru: NIP/HP, Siswa: NIS/Kelas) --}}
                            @if ($isGuruPage)
                                <td class="profile-meta">{{ $user->guruProfile?->nip ?? '-' }}</td>
                                <td class="profile-meta">{{ $user->guruProfile?->no_hp ?? '-' }}</td>
                            @else
                                <td class="profile-meta">{{ $user->siswaProfile?->nis ?? '-' }}</td>
                                <td class="profile-meta">{{ $user->siswaProfile?->kelas ?? '-' }}</td>
                            @endif
                            <td><span class="badge {{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                            <td>{{ $user->created_at?->format('d M Y') }}</td>
                            <td>
                                <div class="action-btns">
                                    <a class="btn-action btn-edit" title="Edit" href="{{ route('admin.users.edit', $user) }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form class="delete-form" action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-action btn-delete" title="Hapus" type="submit">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Belum ada data {{ strtolower($roleLabel) }} yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Navigasi Paginasi --}}
            <div class="pagination">
                <span class="page-info">
                    Menampilkan {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} {{ strtolower($roleLabel) }}
                </span>
                <div class="page-numbers">
                    {{ $users->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>

        {{-- Modal Popup: Unggah File Excel Impor Siswa --}}
        @unless ($isGuruPage)
            <div class="modal-overlay {{ session('showImportModal') || $importErrors->any() ? 'show' : '' }}" id="importSiswaModal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>Import Data Siswa</h3>
                        <a class="close-btn" href="{{ $sectionRoute }}"><i class="fa-solid fa-xmark"></i></a>
                    </div>

                    <div class="import-help">
                        <strong>Format kolom Excel</strong>
                        <p style="margin: 6px 0 0;">Gunakan file .xlsx, .xls, atau .csv dengan header pada baris pertama. Password boleh kosong dan akan otomatis memakai default <strong>password</strong>.</p>
                        <code>Nama | Email | Password | NIS | Kelas</code>
                    </div>

                    {{-- Menampilkan daftar log error jika parsing unggahan Excel gagal sebelum preview --}}
                    @if ($importErrors->any())
                        <div class="import-error-list">
                            <strong>Import dibatalkan. Periksa error berikut:</strong>
                            <ul>
                                @foreach ($importErrors->all() as $error)
                                    @foreach ((array) $error as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.users.siswa.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="file_excel">File Excel</label>
                            <input id="file_excel" type="file" name="file_excel" accept=".xlsx,.xls,.csv" required>
                            @error('file_excel', 'import') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="modal-footer">
                            <a href="{{ $sectionRoute }}" class="btn-cancel" style="text-decoration: none;">Batal</a>
                            <a href="{{ route('admin.users.siswa.template') }}" class="btn-cancel" style="text-decoration: none;">
                                <i class="fa-solid fa-download"></i> Template
                            </a>
                            <button type="submit" class="btn-save">
                                <i class="fa-solid fa-eye"></i> Upload dan Preview
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endunless

        {{-- Modal Popup: Tambah / Edit Data User --}}
        <div class="modal-overlay {{ ($showModal ?? false) || $errors->any() ? 'show' : '' }}" id="userModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>{{ $isEdit ? 'Edit User' : 'Tambah ' . $roleLabel }}</h3>
                    <a class="close-btn" href="{{ $sectionRoute }}"><i class="fa-solid fa-xmark"></i></a>
                </div>

                <form action="{{ $isEdit ? route('admin.users.update', $selectedUser) : route('admin.users.store') }}" method="POST">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $selectedUser?->name) }}" placeholder="Masukkan nama lengkap" required>
                        @error('name') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $selectedUser?->email) }}" placeholder="Masukkan alamat email" required>
                        @error('email') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="role">Peran (Role)</label>
                        <select id="role" name="role" required>
                            <option value="guru" @selected($modalRole === 'guru')>Guru</option>
                            <option value="siswa" @selected($modalRole === 'siswa')>Siswa</option>
                        </select>
                        @error('role') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">{{ $isEdit ? 'Password Baru' : 'Password' }}</label>
                        <input id="password" type="password" name="password" placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengubah password' : 'Minimal 8 karakter' }}" {{ $isEdit ? '' : 'required' }}>
                        @error('password') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" @selected(old('jenis_kelamin', $guruProfile?->jenis_kelamin ?? $siswaProfile?->jenis_kelamin) === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $guruProfile?->jenis_kelamin ?? $siswaProfile?->jenis_kelamin) === 'P')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    {{-- Form Bidang Khusus Guru --}}
                    <div class="profile-fields {{ $modalRole === 'guru' ? 'show' : '' }}" id="guruFields">
                        <div class="form-group">
                            <label for="nip">NIP</label>
                            <input id="nip" type="text" name="nip" value="{{ old('nip', $guruProfile?->nip) }}" placeholder="Masukkan NIP guru">
                            @error('nip') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label for="no_hp">No HP</label>
                            <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $guruProfile?->no_hp) }}" placeholder="Masukkan nomor HP">
                            @error('no_hp') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Form Bidang Khusus Siswa --}}
                    <div class="profile-fields {{ $modalRole === 'siswa' ? 'show' : '' }}" id="siswaFields">
                        <div class="form-group">
                            <label for="nis">NIS</label>
                            <input id="nis" type="text" name="nis" value="{{ old('nis', $siswaProfile?->nis) }}" placeholder="Masukkan NIS siswa">
                            @error('nis') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label for="kelas">Kelas</label>
                            <input id="kelas" type="text" name="kelas" value="{{ old('kelas', $siswaProfile?->kelas) }}" placeholder="Contoh: 5A">
                            @error('kelas') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <input id="alamat" type="text" name="alamat" value="{{ old('alamat', $guruProfile?->alamat ?? $siswaProfile?->alamat) }}" placeholder="Masukkan alamat">
                        @error('alamat') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="modal-footer">
                        <a href="{{ $sectionRoute }}" class="btn-cancel" style="text-decoration: none;">Batal</a>
                        <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        // Logika Javascript untuk menyembunyikan/menampilkan bidang form (NIP/NIS) secara dinamis sesuai Role terpilih
        const roleSelect = document.getElementById('role');
        const guruFields = document.getElementById('guruFields');
        const siswaFields = document.getElementById('siswaFields');

        function toggleProfileFields() {
            if (!roleSelect || !guruFields || !siswaFields) {
                return;
            }

            guruFields.classList.toggle('show', roleSelect.value === 'guru');
            siswaFields.classList.toggle('show', roleSelect.value === 'siswa');
        }

        if (roleSelect) {
            roleSelect.addEventListener('change', toggleProfileFields);
            toggleProfileFields();
        }
    </script>
@endpush
