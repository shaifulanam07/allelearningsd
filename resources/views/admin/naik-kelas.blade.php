@extends('layouts.admin')

{{--
    Halaman Kenaikan Kelas Massal (Admin)
    Menyediakan formulir pemindahan rombongan kelas siswa massal secara dinamis menggunakan AJAX Fetch API.
--}}

@section('title', 'Naik Kelas Massal')
@section('page_title', 'Naik Kelas Massal')

@push('styles')
    <style>
        /* CSS styling khusus form naik kelas massal */
        .promotion-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
            padding: 24px;
        }

        .promotion-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .promotion-note {
            align-items: flex-start;
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            border-radius: 8px;
            color: #334155;
            display: flex;
            gap: 12px;
            line-height: 1.6;
            margin: 20px 0;
            padding: 14px 16px;
        }

        .promotion-note i {
            color: #2563eb;
            margin-top: 4px;
        }

        .student-toolbar {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between;
            margin: 22px 0 14px;
        }

        .student-toolbar-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn-soft {
            align-items: center;
            background: #f1f5f9;
            border: none;
            border-radius: 8px;
            color: #475569;
            cursor: pointer;
            display: inline-flex;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            gap: 8px;
            min-height: 38px;
            padding: 9px 12px;
            transition: all 0.2s ease;
        }

        .btn-soft:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .student-count {
            color: #64748b;
            font-size: 14px;
            font-weight: 700;
        }

        .loading-state,
        .inline-empty-state {
            color: #64748b;
            padding: 28px;
            text-align: center;
        }

        .check-cell {
            width: 80px;
            padding-left: 16px !important;
            padding-right: 16px !important;
            white-space: nowrap;
        }

        .check-cell input {
            accent-color: #2563eb;
            height: 16px;
            width: 16px;
            cursor: pointer;
        }

        .form-actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 22px;
        }

        @media (max-width: 720px) {
            .promotion-grid {
                grid-template-columns: 1fr;
            }

            .student-toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .student-toolbar-actions,
            .form-actions .btn-cancel,
            .form-actions .btn-save {
                width: 100%;
            }

            .student-toolbar-actions .btn-soft,
            .form-actions .btn-cancel,
            .form-actions .btn-save {
                justify-content: center;
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <section class="admin-page-header">
        <div>
            <a class="btn-back-link" href="{{ route('admin.users.siswa') }}" style="color: #64748b; font-size: 14px; text-decoration: none;">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Data Siswa
            </a>
            <h3 style="margin-top: 8px;">Naik Kelas Massal</h3>
            <p>Pilih siswa dari kelas asal, lalu pindahkan ke kelas tujuan tanpa mengubah akun dan data akademik lain.</p>
        </div>
    </section>

    <form id="promotionForm" class="promotion-card" action="{{ route('admin.users.siswa.naik-kelas.store') }}" method="POST">
        @csrf

        <div class="promotion-grid">
            {{-- Pemilihan Kelas Asal --}}
            <div class="form-group">
                <label for="kelas_asal_id">Kelas Asal</label>
                <select id="kelas_asal_id" name="kelas_asal_id" required>
                    <option value="">-- Pilih Kelas Asal --</option>
                    @foreach ($kelas as $itemKelas)
                        <option value="{{ $itemKelas->id }}" @selected((string) old('kelas_asal_id') === (string) $itemKelas->id)>
                            {{ $itemKelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
                @error('kelas_asal_id') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            {{-- Pemilihan Kelas Tujuan --}}
            <div class="form-group">
                <label for="kelas_tujuan_id">Kelas Tujuan</label>
                <select id="kelas_tujuan_id" name="kelas_tujuan_id" required>
                    <option value="">-- Pilih Kelas Tujuan --</option>
                    @foreach ($kelas as $itemKelas)
                        <option value="{{ $itemKelas->id }}" @selected((string) old('kelas_tujuan_id') === (string) $itemKelas->id)>
                            {{ $itemKelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
                @error('kelas_tujuan_id') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="promotion-note">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                Proses ini hanya mengubah kelas siswa terpilih. Akun user, nilai, tugas, presensi, ujian, dan file pembelajaran tidak ikut diubah.
            </div>
        </div>

        @error('siswa_ids') <div class="alert alert-danger">{{ $message }}</div> @enderror

        {{-- Toolbar pilihan Checklist massal --}}
        <div class="student-toolbar">
            <span id="studentCount" class="student-count">Pilih kelas asal untuk menampilkan daftar siswa.</span>
            <div class="student-toolbar-actions">
                <button id="selectAllBtn" class="btn-soft" type="button" disabled>
                    <i class="fa-solid fa-check-double"></i> Pilih Semua
                </button>
                <button id="clearSelectionBtn" class="btn-soft" type="button" disabled>
                    <i class="fa-solid fa-rotate-left"></i> Kosongkan
                </button>
            </div>
        </div>

        {{-- Tabel Daftar Nama Siswa dari kelas asal (akan di-load via AJAX) --}}
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th class="check-cell">Pilih</th>
                        <th>Nama Siswa</th>
                        <th>Email</th>
                        <th>NIS</th>
                        <th>Kelas Sekarang</th>
                    </tr>
                </thead>
                <tbody id="studentTableBody">
                    <tr>
                        <td colspan="5" class="inline-empty-state">Pilih kelas asal terlebih dahulu.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.users.siswa') }}" class="btn-cancel" style="text-decoration: none;">Batal</a>
            <button class="btn-save" type="submit">
                <i class="fa-solid fa-arrow-up"></i> Proses Naik Kelas
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        // DOM Elements
        const kelasAsalSelect = document.getElementById('kelas_asal_id');
        const kelasTujuanSelect = document.getElementById('kelas_tujuan_id');
        const studentTableBody = document.getElementById('studentTableBody');
        const studentCount = document.getElementById('studentCount');
        const selectAllBtn = document.getElementById('selectAllBtn');
        const clearSelectionBtn = document.getElementById('clearSelectionBtn');
        const promotionForm = document.getElementById('promotionForm');
        
        // Membaca array old submit agar checklist bertahan saat error validation reload
        const oldSelectedIds = @json(array_map('intval', old('siswa_ids', [])));
        const siswaByKelasUrl = @json(route('admin.users.siswa.naik-kelas.siswa-by-kelas'));

        // Sanitasi karakter XSS html string
        function escapeHtml(value) {
            return String(value ?? '-')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function selectedStudentCheckboxes() {
            return Array.from(document.querySelectorAll('.student-checkbox:checked'));
        }

        function allStudentCheckboxes() {
            return Array.from(document.querySelectorAll('.student-checkbox'));
        }

        function setToolbarState(enabled) {
            selectAllBtn.disabled = !enabled;
            clearSelectionBtn.disabled = !enabled;
        }

        function renderEmptyState(message) {
            studentTableBody.innerHTML = `<tr><td colspan="5" class="inline-empty-state">${escapeHtml(message)}</td></tr>`;
            setToolbarState(false);
        }

        // AJAX: Memuat daftar siswa kelas asal saat dropdown diubah
        async function loadStudentsByClass() {
            const kelasId = kelasAsalSelect.value;

            if (!kelasId) {
                studentCount.textContent = 'Pilih kelas asal untuk menampilkan daftar siswa.';
                renderEmptyState('Pilih kelas asal terlebih dahulu.');
                return;
            }

            studentCount.textContent = 'Memuat daftar siswa...';
            studentTableBody.innerHTML = '<tr><td colspan="5" class="loading-state">Memuat daftar siswa...</td></tr>';
            setToolbarState(false);

            try {
                const response = await fetch(`${siswaByKelasUrl}?kelas_id=${encodeURIComponent(kelasId)}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data siswa.');
                }

                const data = await response.json();

                if (!data.siswa.length) {
                    studentCount.textContent = `0 siswa di kelas ${data.kelas}.`;
                    renderEmptyState(`Belum ada siswa di kelas ${data.kelas}.`);
                    return;
                }

                studentCount.textContent = `${data.siswa.length} siswa ditemukan di kelas ${data.kelas}.`;
                setToolbarState(true);
                
                // Renders baris-baris checkbox nama siswa
                studentTableBody.innerHTML = data.siswa.map((siswa) => {
                    const checked = oldSelectedIds.includes(Number(siswa.id)) ? 'checked' : '';

                    return `
                        <tr>
                            <td class="check-cell">
                                <input class="student-checkbox" type="checkbox" name="siswa_ids[]" value="${escapeHtml(siswa.id)}" ${checked}>
                            </td>
                            <td>
                                <div class="user-details">
                                    <span class="user-name">${escapeHtml(siswa.name)}</span>
                                </div>
                            </td>
                            <td>${escapeHtml(siswa.email)}</td>
                            <td class="profile-meta">${escapeHtml(siswa.nis)}</td>
                            <td class="profile-meta">${escapeHtml(siswa.kelas)}</td>
                        </tr>
                    `;
                }).join('');
            } catch (error) {
                studentCount.textContent = 'Gagal memuat daftar siswa.';
                renderEmptyState('Gagal memuat daftar siswa. Silakan pilih kelas asal lagi.');
            }
        }

        // Listener events
        kelasAsalSelect.addEventListener('change', loadStudentsByClass);

        selectAllBtn.addEventListener('click', function () {
            allStudentCheckboxes().forEach((checkbox) => {
                checkbox.checked = true;
            });
        });

        clearSelectionBtn.addEventListener('click', function () {
            allStudentCheckboxes().forEach((checkbox) => {
                checkbox.checked = false;
            });
        });

        // Validasi client-side sebelum form disubmit
        promotionForm.addEventListener('submit', function (event) {
            if (!selectedStudentCheckboxes().length) {
                event.preventDefault();
                alert('Pilih minimal satu siswa untuk dipindahkan.');
                return;
            }

            if (kelasAsalSelect.value && kelasAsalSelect.value === kelasTujuanSelect.value) {
                event.preventDefault();
                alert('Kelas asal dan kelas tujuan tidak boleh sama.');
                return;
            }

            const kelasAsal = kelasAsalSelect.options[kelasAsalSelect.selectedIndex]?.text?.trim();
            const kelasTujuan = kelasTujuanSelect.options[kelasTujuanSelect.selectedIndex]?.text?.trim();
            const jumlahSiswa = selectedStudentCheckboxes().length;
            const message = `Proses naik kelas ${jumlahSiswa} siswa dari ${kelasAsal} ke ${kelasTujuan}?`;

            if (!confirm(message)) {
                event.preventDefault();
            }
        });

        if (kelasAsalSelect.value) {
            loadStudentsByClass();
        }
    </script>
@endpush
