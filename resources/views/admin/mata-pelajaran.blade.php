@extends('layouts.admin')

{{--
    Halaman Manajemen Master Data Mata Pelajaran (Admin)
    Menyediakan tabel daftar mapel serta modal popup Tambah & Edit Mata Pelajaran.
--}}

@section('title', 'Mata Pelajaran')
@section('page_title', 'Mata Pelajaran')

@section('content')
    <section class="admin-page-header">
        <div>
            <h3>Mata Pelajaran</h3>
            <p>Kelola daftar mata pelajaran yang digunakan pada jadwal pelajaran.</p>
        </div>

        <a href="#tambah-mata-pelajaran" class="btn-add" style="text-decoration: none;">
            <i class="fa-solid fa-plus"></i> Tambah Mata Pelajaran
        </a>
    </section>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">No</th>
                    <th>Mata Pelajaran</th>
                    <th>Deskripsi</th>
                    <th>Dibuat</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mataPelajaran as $mapel)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <span class="table-title">{{ $mapel->nama_mapel }}</span>
                        </td>
                        <td>
                            <span class="table-muted">{{ $mapel->deskripsi ?: '-' }}</span>
                        </td>
                        <td>{{ $mapel->created_at?->format('d M Y') }}</td>
                        <td>
                            <div class="table-actions">
                                <a class="btn-small btn-small-edit" href="#edit-mata-pelajaran-{{ $mapel->id }}">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>

                                <form class="delete-form" action="{{ route('admin.mata-pelajaran.destroy', $mapel) }}" method="POST" onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-small btn-small-danger" type="submit">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">Belum ada data mata pelajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal popup: Tambah Mata Pelajaran --}}
    <div class="modal-overlay" id="tambah-mata-pelajaran">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Tambah Mata Pelajaran</h3>
                <a class="close-btn" href="{{ route('admin.mata-pelajaran.index') }}"><i class="fa-solid fa-xmark"></i></a>
            </div>

            <form action="{{ route('admin.mata-pelajaran.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama_mapel">Nama Mata Pelajaran</label>
                    <input id="nama_mapel" type="text" name="nama_mapel" value="{{ old('nama_mapel') }}" placeholder="Contoh: Matematika" required>
                    @error('nama_mapel') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Opsional">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="modal-footer">
                    <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn-cancel" style="text-decoration: none;">Batal</a>
                    <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modals popup: Edit Mata Pelajaran (Looping overlay) --}}
    @foreach ($mataPelajaran as $mapel)
        <div class="modal-overlay" id="edit-mata-pelajaran-{{ $mapel->id }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Edit Mata Pelajaran</h3>
                    <a class="close-btn" href="{{ route('admin.mata-pelajaran.index') }}"><i class="fa-solid fa-xmark"></i></a>
                </div>

                <form action="{{ route('admin.mata-pelajaran.update', $mapel) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="nama_mapel_{{ $mapel->id }}">Nama Mata Pelajaran</label>
                        <input id="nama_mapel_{{ $mapel->id }}" type="text" name="nama_mapel" value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi_{{ $mapel->id }}">Deskripsi</label>
                        <textarea id="deskripsi_{{ $mapel->id }}" name="deskripsi" rows="3" placeholder="Opsional">{{ old('deskripsi', $mapel->deskripsi) }}</textarea>
                    </div>

                    <div class="modal-footer">
                        <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn-cancel" style="text-decoration: none;">Batal</a>
                        <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
