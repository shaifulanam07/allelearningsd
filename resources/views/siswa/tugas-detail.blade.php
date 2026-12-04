@extends('layouts.siswa')

{{--
    Halaman Detail Tugas & Form Pengumpulan (Siswa)
    Menyediakan interface untuk mengunduh lampiran soal tugas, panduan instruksi detail,
    form unggah berkas jawaban tugas (autosubmit file, input catatan tambahan siswa),
    dan alert visual status kelulusan/nilai + feedback yang dikirimkan oleh guru.
--}}

@section('title', 'Detail Tugas')
@section('page_title', 'Detail Tugas')

@section('content')
<!-- Back Link -->
<div style="margin-bottom: 20px;">
    <a href="{{ route('siswa.tugas.index') }}" class="btn btn-outline" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Tugas
    </a>
</div>

<!-- Nilai & Feedback Card (If Graded) -->
@if($submission && $submission->status === 'Dinilai')
    <div class="card" style="background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); border: 1px solid #86efac; margin-bottom: 24px;">
        <div class="card-body" style="display: flex; align-items: center; gap: 20px;">
            <div style="width: 70px; height: 70px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 800; color: #15803d; box-shadow: 0 4px 10px rgba(21, 128, 61, 0.1);">
                {{ $submission->nilai }}
            </div>
            <div>
                <h3 style="color: #14532d; font-size: 18px; margin-bottom: 4px; font-weight: 700;">Tugas Telah Dinilai!</h3>
                <p style="color: #166534; font-size: 14px; font-weight: 600; margin: 0;">
                    <strong>Komentar Guru:</strong> "{{ $submission->feedback_guru ?: 'Tidak ada komentar.' }}"
                </p>
            </div>
        </div>
    </div>
@endif

<div class="main-grid">
    <!-- Left Column: Informasi Tugas -->
    <div class="column-left">
        <div class="card">
            <div class="card-header">
                <h3><i class="fa-solid fa-book text-primary" style="margin-right: 8px; color: var(--primary-color);"></i> Panduan Tugas</h3>
            </div>
            <div class="card-body">
                <div style="margin-bottom: 20px;">
                    <h2 style="color: var(--text-dark); font-size: 1.5rem; margin-bottom: 8px; font-weight: 700;">{{ $tugas->judul }}</h2>
                    <span class="badge badge-selesai" style="font-size: 0.8rem;">
                        {{ $tugas->mataPelajaran?->nama_mapel ?? '-' }}
                    </span>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                    <div>
                        <label style="display: block; font-size: 11px; text-transform: uppercase; color: var(--text-gray); font-weight: 700; margin-bottom: 4px;">Batas Akhir (Deadline)</label>
                        <p style="color: var(--danger); font-weight: 700; margin: 0;"><i class="fa-solid fa-calendar-times"></i> {{ $tugas->deadline->translatedFormat('d M Y, H:i') }} WIB</p>
                    </div>

                    <div>
                        <label style="display: block; font-size: 11px; text-transform: uppercase; color: var(--text-gray); font-weight: 700; margin-bottom: 4px;">Guru Pengampu</label>
                        <p style="color: var(--text-dark); font-weight: 600; margin: 0;"><i class="fa-solid fa-chalkboard-user"></i> {{ $tugas->guru?->name ?? '-' }}</p>
                    </div>
                </div>

                <div style="border-top: 1px solid #f1f5f9; padding-top: 20px; margin-top: 20px;">
                    <label style="display: block; font-size: 11px; text-transform: uppercase; color: var(--text-gray); font-weight: 700; margin-bottom: 8px;">Instruksi / Detail Tugas:</label>
                    <p style="font-weight: 500; line-height: 1.6; color: var(--text-dark); white-space: pre-line; margin: 0;">{{ $tugas->deskripsi }}</p>
                </div>

                @if($tugas->file_lampiran)
                    <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
                        <label style="display: block; font-size: 11px; text-transform: uppercase; color: var(--text-gray); font-weight: 700; margin-bottom: 8px;">File Lampiran Soal:</label>
                        <a href="{{ asset('storage/tugas/' . $tugas->file_lampiran) }}" class="btn btn-outline btn-sm" target="_blank" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-file-pdf" style="color: #ef4444;"></i> Unduh Lampiran Soal
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Form Pengumpulan -->
    <div class="column-right">
        <div class="card">
            <div class="card-header">
                <h3><i class="fa-solid fa-paper-plane text-primary" style="margin-right: 8px; color: var(--primary-color);"></i> Pengumpulan Jawaban</h3>
            </div>
            <div class="card-body">
                @if($submission)
                    <div style="margin-bottom: 24px; padding: 16px; background-color: var(--bg-color); border-radius: 8px; border: 1px solid #e2e8f0;">
                        <h4 style="color: var(--text-dark); font-size: 14px; margin-top: 0; margin-bottom: 8px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-circle-check" style="color: #10b981;"></i> Jawaban Terkirim
                        </h4>
                        <p style="font-size: 13px; color: var(--text-gray); margin-bottom: 12px; margin-top: 0;">
                            Dikumpulkan pada:<br><strong>{{ $submission->tanggal_pengumpulan->translatedFormat('d M Y, H:i') }} WIB</strong>
                        </p>
                        <div style="margin-bottom: 8px;">
                            <a href="{{ asset('storage/jawaban/' . $submission->file_jawaban) }}" class="btn btn-outline btn-sm" style="text-decoration: none;" target="_blank">
                                <i class="fa-solid fa-file-arrow-down"></i> Lihat Jawaban Anda
                            </a>
                        </div>
                        @if($submission->catatan_siswa)
                            <p style="font-size: 13px; color: var(--text-dark); font-style: italic; border-top: 1px dashed #e2e8f0; padding-top: 8px; margin-top: 8px; margin-bottom: 0;">
                                <strong>Catatan Anda:</strong> "{{ $submission->catatan_siswa }}"
                            </p>
                        @endif
                    </div>
                @endif

                @if($submission && $submission->status === 'Dinilai')
                    <div class="alert alert-success" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; color: #166534; font-weight: 600; text-align: center; padding: 12px;">
                        Tugas Anda sudah dinilai. Pengumpulan dikunci.
                    </div>
                @elseif($tugas->status === 'Ditutup' || $tugas->deadline->isPast())
                    <div class="alert alert-danger" style="background-color: #fee2e2; border: 1px solid #fca5a5; border-radius: 8px; color: #991b1b; font-weight: 600; text-align: center; padding: 12px;">
                        Tugas telah ditutup / melewati deadline. Pengumpulan dinonaktifkan.
                    </div>
                @else
                    <form action="{{ route('siswa.tugas.submit', $tugas) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label style="font-weight: 600;">Upload Jawaban (PDF, DOC, DOCX - Maks 10MB)</label>
                            <div class="file-upload-wrapper">
                                <i class="fa-solid fa-file-arrow-up"></i>
                                <p id="file-label" style="font-weight: 600; margin: 0 0 4px 0;">Pilih file jawaban Anda</p>
                                <span style="font-size: 12px; color: var(--text-gray);">Klik atau seret file ke sini</span>
                                <input type="file" id="file_jawaban" name="file_jawaban" accept=".pdf,.doc,.docx" required style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="catatan_siswa" style="font-weight: 600;">Catatan Tambahan (Optional)</label>
                            <textarea id="catatan_siswa" name="catatan_siswa" class="form-control" placeholder="Tulis catatan jika ada..." style="min-height: 80px;">{{ old('catatan_siswa', $submission?->catatan_siswa) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; font-weight: 700; height: 44px;">
                            <i class="fa-solid fa-paper-plane"></i> {{ $submission ? 'Kirim Ulang Jawaban' : 'Kumpulkan Tugas' }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('file_jawaban');
        const fileLabel = document.getElementById('file-label');
        if (fileInput) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    fileLabel.innerHTML = `<strong>${this.files[0].name}</strong>`;
                    fileLabel.style.color = 'var(--primary-color)';
                }
            });
        }
    });
</script>
@endpush
