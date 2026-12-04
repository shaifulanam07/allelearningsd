@extends('layouts.admin')

@section('title', 'Kelola Jadwal')
@section('page_title', 'Kelola Jadwal')

@push('styles')
    <style>
        .teacher-summary {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
            display: grid;
            gap: 18px;
            grid-template-columns: minmax(0, 1fr) auto;
            margin-bottom: 20px;
            padding: 22px 24px;
        }

        .teacher-summary h3 {
            color: #1e293b;
            font-size: 20px;
            margin: 0 0 6px;
        }

        .teacher-meta {
            color: #64748b;
            display: flex;
            flex-wrap: wrap;
            font-size: 14px;
            gap: 10px 18px;
            line-height: 1.5;
        }

        .teacher-stat {
            align-items: center;
            background: #eff6ff;
            border-radius: 14px;
            color: #1d4ed8;
            display: flex;
            flex-direction: column;
            font-weight: 800;
            justify-content: center;
            min-width: 120px;
            padding: 14px 18px;
        }

        .teacher-stat span {
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            margin-top: 4px;
        }

        .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            color: #991b1b;
            margin-bottom: 16px;
            padding: 12px 14px;
        }

        .empty-state {
            color: #64748b;
            padding: 32px;
            text-align: center;
        }

        .delete-form {
            display: inline-flex;
        }

        .action-btns,
        .table-actions {
            flex-wrap: wrap;
        }

        .form-grid {
            display: grid;
            gap: 16px;
            grid-template-columns: 1fr 1fr;
        }

        .readonly-teacher {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            color: #334155;
            line-height: 1.45;
            padding: 12px 14px;
        }

        .readonly-teacher strong {
            color: #1e293b;
            display: block;
            margin-bottom: 4px;
        }

        .btn-back-link {
            color: #64748b;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-back-link:hover {
            color: #1e293b;
        }

        @media (max-width: 760px) {
            .teacher-summary {
                grid-template-columns: 1fr;
            }

            .teacher-stat {
                align-items: flex-start;
            }

            .content-header {
                align-items: stretch;
                flex-direction: column;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    {{-- TAMPILAN 1: Daftar Seluruh Guru (default view) --}}
    @if (($pageMode ?? 'teacher-list') === 'teacher-list')
        <section class="admin-page-header">
            <div>
                <h3>Kelola Jadwal Guru</h3>
                <p>Pilih guru untuk melihat dan mengatur jadwal mengajar masing-masing.</p>
            </div>
        </section>

        {{-- Menampilkan pesan error global seperti peringatan bentrok jadwal pelajaran --}}
        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Guru</th>
                        <th>Email</th>
                        <th>NIP</th>
                        <th>Jumlah Jadwal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($guru as $itemGuru)
                        <tr>
                            <td>
                                <div class="user-info">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($itemGuru->name) }}&background=random" alt="Guru">
                                    <div class="user-details">
                                        <span class="user-name">{{ $itemGuru->name }}</span>
                                        <span class="user-email">{{ $itemGuru->guruProfile?->nama ?? 'Guru' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $itemGuru->email }}</td>
                            <td>{{ $itemGuru->guruProfile?->nip ?? '-' }}</td>
                            <td><span class="badge admin">{{ $itemGuru->jadwal_mengajar_count }} jadwal</span></td>
                            <td>
                                <div class="table-actions">
                                    {{-- Mengarahkan ke halaman jadwal guru spesifik --}}
                                    <a class="btn-small btn-small-preview" href="{{ route('admin.jadwal.guru', $itemGuru) }}">
                                        <i class="fa-solid fa-calendar-days"></i> Kelola Jadwal
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Navigasi Paginasi Guru --}}
            <div class="pagination">
                <span class="page-info">
                    Menampilkan {{ $guru->firstItem() ?? 0 }}-{{ $guru->lastItem() ?? 0 }} dari {{ $guru->total() }} guru
                </span>
                <div class="page-numbers">
                    {{ $guru->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>
    @else
        {{-- TAMPILAN 2: Panel Kelola Jadwal untuk Satu Guru Terpilih --}}
        @php
            $isEdit = ($formMode ?? 'create') === 'edit' && $selectedJadwal;
            $detailRoute = route('admin.jadwal.guru', $selectedGuru);
        @endphp

        <section class="content-header">
            <div>
                <a class="btn-back-link" href="{{ route('admin.jadwal.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke daftar guru
                </a>
                <h3 style="color: #1e293b; font-size: 18px; margin-top: 8px;">Jadwal Guru</h3>
                <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Atur jadwal hanya untuk guru yang sedang dipilih.</p>
            </div>

            {{-- Membuka form tambah jadwal baru untuk guru terpilih --}}
            <a href="{{ route('admin.jadwal.guru.create', $selectedGuru) }}" class="btn-add" style="text-decoration: none;">
                <i class="fa-solid fa-plus"></i> Tambah Jadwal
            </a>
        </section>

        {{-- Kartu Ringkasan Informasi Guru Aktif --}}
        <div class="teacher-summary">
            <div>
                <h3>{{ $selectedGuru->name }}</h3>
                <div class="teacher-meta">
                    <span><i class="fa-solid fa-envelope"></i> {{ $selectedGuru->email }}</span>
                    <span><i class="fa-solid fa-id-card"></i> NIP: {{ $selectedGuru->guruProfile?->nip ?? '-' }}</span>
                    @if ($selectedGuru->guruProfile?->no_hp)
                        <span><i class="fa-solid fa-phone"></i> {{ $selectedGuru->guruProfile->no_hp }}</span>
                    @endif
                </div>
            </div>
            <div class="teacher-stat">
                {{ $jadwal->total() }}
                <span>Total jadwal</span>
            </div>
        </div>

        {{-- Tabel Daftar Jadwal Mengajar Guru Terpilih --}}
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal as $item)
                        <tr>
                            <td>{{ $item->mataPelajaran?->nama_mapel ?? '-' }}</td>
                            <td><span class="badge admin">{{ $item->hari }}</span></td>
                            <td>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</td>
                            <td>{{ $item->kelas }}</td>
                            <td>
                                <div class="action-btns">
                                    {{-- Mengarahkan form input ke mode Edit data jadwal terpilih --}}
                                    <a class="btn-action btn-edit" title="Edit" href="{{ route('admin.jadwal.guru.edit', [$selectedGuru, $item]) }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form class="delete-form" action="{{ route('admin.jadwal.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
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
                            <td colspan="5" class="empty-state">Belum ada jadwal untuk guru ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Paginasi Jadwal --}}
            <div class="pagination">
                <span class="page-info">
                    Menampilkan {{ $jadwal->firstItem() ?? 0 }}-{{ $jadwal->lastItem() ?? 0 }} dari {{ $jadwal->total() }} jadwal
                </span>
                <div class="page-numbers">
                    {{ $jadwal->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>

        {{-- Modal Overlay Popup Form Tambah/Edit Jadwal --}}
        <div class="modal-overlay {{ ($showModal ?? false) || $errors->any() ? 'show' : '' }}" id="jadwalModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>{{ $isEdit ? 'Edit Jadwal' : 'Tambah Jadwal' }}</h3>
                    <a class="close-btn" href="{{ $detailRoute }}"><i class="fa-solid fa-xmark"></i></a>
                </div>

                <form action="{{ $isEdit ? route('admin.jadwal.update', $selectedJadwal) : route('admin.jadwal.store') }}" method="POST">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="guru_id" value="{{ $selectedGuru->id }}">

                    <div class="form-group">
                        <label>Guru</label>
                        <div class="readonly-teacher">
                            <strong>{{ $selectedGuru->name }}</strong>
                            {{ $selectedGuru->email }}<br>
                            NIP: {{ $selectedGuru->guruProfile?->nip ?? '-' }}
                        </div>
                        @error('guru_id') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="mata_pelajaran_id">Mata Pelajaran</label>
                        <select id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach ($mataPelajaran as $mapel)
                                <option value="{{ $mapel->id }}" @selected((string) old('mata_pelajaran_id', $selectedJadwal?->mata_pelajaran_id) === (string) $mapel->id)>
                                    {{ $mapel->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                        @error('mata_pelajaran_id') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="hari">Hari</label>
                            <select id="hari" name="hari" required>
                                <option value="">-- Pilih Hari --</option>
                                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                    <option value="{{ $hari }}" @selected(old('hari', $selectedJadwal?->hari) === $hari)>{{ $hari }}</option>
                                @endforeach
                            </select>
                            @error('hari') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label for="kelas">Kelas</label>
                            <select id="kelas" name="kelas" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($kelas as $itemKelas)
                                    <option value="{{ $itemKelas->nama_kelas }}" @selected(old('kelas', $selectedJadwal?->kelas) === $itemKelas->nama_kelas)>
                                        {{ $itemKelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kelas') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="jam_mulai">Jam Mulai</label>
                            <input id="jam_mulai" type="time" name="jam_mulai" value="{{ old('jam_mulai', $selectedJadwal ? substr($selectedJadwal->jam_mulai, 0, 5) : '') }}" required>
                            @error('jam_mulai') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label for="jam_selesai">Jam Selesai</label>
                            <input id="jam_selesai" type="time" name="jam_selesai" value="{{ old('jam_selesai', $selectedJadwal ? substr($selectedJadwal->jam_selesai, 0, 5) : '') }}" required>
                            @error('jam_selesai') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a href="{{ $detailRoute }}" class="btn-cancel" style="text-decoration: none;">Batal</a>
                        <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Jadwal page loaded.');
            document.querySelectorAll('.btn-delete').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    console.log('Delete button clicked for action:', button.closest('form').action);
                });
            });
        });
    </script>
@endpush
