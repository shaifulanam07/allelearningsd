@extends('layouts.admin')

{{--
    Halaman Pratinjau Impor Siswa (Admin)
    Menampilkan data hasil parsing Excel sementara yang divalidasi sebelum disimpan ke database.
    Mencegah import jika ada kolom baris yang berstatus Error.
--}}

@section('title', 'Preview Import Data Siswa')
@section('page_title', 'Preview Import Data Siswa')

@push('styles')
    <style>
        /* CSS styling khusus untuk ringkasan validasi & status baris data */
        .preview-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .preview-summary-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
            padding: 20px;
        }

        .preview-summary-card span {
            color: #64748b;
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .preview-summary-card strong {
            color: #2563eb;
            display: block;
            font-size: 28px;
            line-height: 1;
        }

        .preview-message {
            border-radius: 10px;
            line-height: 1.6;
            margin-bottom: 20px;
            padding: 14px 16px;
        }

        .preview-message.success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .preview-message.warning {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
        }

        .status-list {
            margin: 0;
            padding-left: 18px;
        }

        .status-badge {
            border-radius: 999px;
            display: inline-flex;
            font-size: 12px;
            font-weight: 800;
            padding: 6px 10px;
        }

        .status-valid {
            background: #dcfce7;
            color: #166534;
        }

        .status-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .preview-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 22px;
        }

        @media (max-width: 720px) {
            .preview-summary-grid {
                grid-template-columns: 1fr;
            }

            .preview-actions .btn-cancel,
            .preview-actions .btn-save {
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
            <h3 style="margin-top: 8px;">Preview Import Data Siswa</h3>
            <p>Periksa data yang dibaca dari Excel sebelum benar-benar dimasukkan ke database.</p>
        </div>
    </section>

    {{-- Kondisional Status Notifikasi Impor Siswa --}}
    @if ($confirmationFailed ?? false)
        <div class="preview-message warning">
            Data berubah setelah preview atau sudah dipakai oleh proses lain. Silakan perbaiki file dan upload ulang.
        </div>
    @elseif ($canImport)
        <div class="preview-message success">
            Semua baris valid. Klik <strong>Konfirmasi Import</strong> untuk membuat akun siswa dan profil siswa.
        </div>
    @else
        <div class="preview-message warning">
            Perbaiki data Excel terlebih dahulu sebelum import. Tombol konfirmasi tidak ditampilkan karena masih ada baris error.
        </div>
    @endif

    {{-- visualisasi Ringkasan Total Data --}}
    <div class="preview-summary-grid">
        <div class="preview-summary-card">
            <span>Total Baris Dibaca</span>
            <strong>{{ $totalRows }}</strong>
        </div>
        <div class="preview-summary-card">
            <span>Total Valid</span>
            <strong>{{ $validCount }}</strong>
        </div>
        <div class="preview-summary-card">
            <span>Total Error</span>
            <strong>{{ $errorCount }}</strong>
        </div>
    </div>

    {{-- Tabel Pratinjau Detail per Baris Excel --}}
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Baris Excel</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Password</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($previewRows as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $row['row_number'] }}</td>
                        <td class="profile-meta">{{ $row['nama'] ?: '-' }}</td>
                        <td>{{ $row['email'] ?: '-' }}</td>
                        <td class="profile-meta">{{ $row['nis'] ?: '-' }}</td>
                        <td class="profile-meta">{{ $row['kelas'] ?: '-' }}</td>
                        <td>{{ $row['password_status'] ?? 'Diisi' }}</td>
                        <td>
                            @if ($row['is_valid'])
                                <span class="status-badge status-valid">Valid</span>
                            @else
                                <span class="status-badge status-error">Error</span>
                                {{-- Jika baris memiliki error validasi, tampilkan daftar pesan errornya --}}
                                <ul class="status-list">
                                    @foreach ($row['errors'] as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pilihan Aksi di Kaki Halaman --}}
    <div class="preview-actions">
        @if ($canImport)
            {{-- Tombol Konfirmasi Tampil Hanya Jika status canImport = TRUE --}}
            <a href="{{ route('admin.users.siswa.import.cancel') }}" class="btn-cancel" style="text-decoration: none;">
                Batal
            </a>
            <form action="{{ route('admin.users.siswa.import.confirm') }}" method="POST" onsubmit="return confirm('Konfirmasi import {{ $validCount }} siswa ke database?')">
                @csrf
                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-check"></i> Konfirmasi Import
                </button>
            </form>
        @else
            <a href="{{ route('admin.users.siswa.import.cancel') }}" class="btn-cancel" style="text-decoration: none;">
                Kembali ke Data Siswa
            </a>
        @endif
    </div>
@endsection
