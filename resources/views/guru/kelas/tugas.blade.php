@extends('guru.kelas.layout')

{{--
    Halaman Kelola Tugas/Assignment Khusus Kelas (Guru)
    Menampilkan data rekap statistik jumlah tugas aktif khusus kelas terpilih,
    form pembuatan/pengeditan tugas baru (instruksi, lampiran berkas soal, target mapel),
    fitur checkbox sebar tugas ke kelas mengajar lainnya,
    dan tabel daftar tugas yang terdaftar khusus kelas terkait.
--}}

@php
    $selectedTugas = $selectedTugas ?? null;
    $selectedMapel = $selectedMapel ?? null;
    $tugasRoute = $selectedMapel
        ? route('guru.kelas.mapel.tugas', [$kelas->id, $selectedMapel->id])
        : route('guru.kelas.tugas', $kelas->id);
@endphp

@push('styles')
<style>
    @media (max-width: 1100px) {
        .kelas-tugas-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush

@section('tab_content')
<!-- Stats Cards -->
<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 24px;">
    @php
        $mapelId = $selectedMapel?->id;
        $totalT = \App\Models\Tugas::where('guru_id', auth()->id())->where('kelas_id', $kelas->id)->when($mapelId, fn($q) => $q->where('mata_pelajaran_id', $mapelId))->count();
        $aktifT = \App\Models\Tugas::where('guru_id', auth()->id())->where('kelas_id', $kelas->id)->when($mapelId, fn($q) => $q->where('mata_pelajaran_id', $mapelId))->where('status', 'Aktif')->count();
        $menungguP = \App\Models\PengumpulanTugas::whereHas('tugas', function($q) use ($kelas, $mapelId) {
            $q->where('guru_id', auth()->id())->where('kelas_id', $kelas->id);
            if ($mapelId) {
                $q->where('mata_pelajaran_id', $mapelId);
            }
        })->where('status', 'Sudah Mengumpulkan')->count();
    @endphp
    <div class="stat-card" style="background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px; display: flex; align-items: center; gap: 14px;">
        <div class="stat-icon bg-blue" style="background: #eff6ff; color: #2563eb; width: 44px; height: 44px; border-radius: 8px; display: grid; place-items: center; font-size: 1.25rem;"><i class="fa-solid fa-tasks"></i></div>
        <div>
            <h3 style="margin: 0; font-size: 0.84rem; color: #64748b; font-weight: 500;">Total Tugas</h3>
            <p style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #0f172a;">{{ $totalT }}</p>
        </div>
    </div>
    <div class="stat-card" style="background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px; display: flex; align-items: center; gap: 14px;">
        <div class="stat-icon bg-green" style="background: #f0fdf4; color: #16a34a; width: 44px; height: 44px; border-radius: 8px; display: grid; place-items: center; font-size: 1.25rem;"><i class="fa-solid fa-circle-check"></i></div>
        <div>
            <h3 style="margin: 0; font-size: 0.84rem; color: #64748b; font-weight: 500;">Tugas Aktif</h3>
            <p style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #0f172a;">{{ $aktifT }}</p>
        </div>
    </div>
    <div class="stat-card" style="background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px; display: flex; align-items: center; gap: 14px;">
        <div class="stat-icon bg-orange" style="background: #fff7ed; color: #ea580c; width: 44px; height: 44px; border-radius: 8px; display: grid; place-items: center; font-size: 1.25rem;"><i class="fa-solid fa-hourglass-half"></i></div>
        <div>
            <h3 style="margin: 0; font-size: 0.84rem; color: #64748b; font-weight: 500;">Belum Dinilai</h3>
            <p style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #0f172a;">{{ $menungguP }}</p>
        </div>
    </div>
</div>

<div class="main-grid kelas-tugas-grid" style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 24px; align-items: start;">
    <!-- KIRI: Form Buat / Edit Tugas -->
    <div class="card" style="background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; overflow: hidden;">
        <div class="card-header" style="background: #f8fafc; padding: 16px 20px; border-bottom: 1px solid #e2e8f0;">
            <h3 style="margin: 0; font-size: 1.15rem; font-weight: 700; color: #1e293b;">
                <i class="fa-solid fa-{{ $selectedTugas ? 'pen' : 'plus' }} text-primary"></i> 
                {{ $selectedTugas ? 'Edit Tugas' : 'Buat Tugas Baru' }}
            </h3>
        </div>
        <div class="card-body" style="padding: 20px;">
            <form action="{{ $selectedTugas ? route('guru.tugas.update', $selectedTugas) : route('guru.tugas.store') }}" method="POST" enctype="multipart/form-data" class="js-submit-once" style="display: flex; flex-direction: column; gap: 14px;">
                @csrf
                @if($selectedTugas)
                    @method('PUT')
                    @if($selectedMapel)
                        <input type="hidden" name="redirect_mapel_id" value="{{ $selectedMapel->id }}">
                    @endif
                    
                    <div style="background: #eff6ff; border: 1px dashed #bfdbfe; border-radius: 6px; padding: 12px; margin-bottom: 4px;">
                        <label style="display: block; font-weight: 700; font-size: 0.86rem; color: #1e3a8a; margin-bottom: 6px;"><i class="fa-solid fa-circle-info"></i> Pilihan Update Tugas</label>
                        <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.84rem;">
                            <label style="display: inline-flex; align-items: center; gap: 6px; font-weight: 600; color: #1e293b; cursor: pointer;">
                                <input type="radio" name="edit_type" value="global" checked style="accent-color: #2563eb;">
                                <span>Edit Global (Terapkan ke semua kelas)</span>
                            </label>
                            <label style="display: inline-flex; align-items: center; gap: 6px; font-weight: 600; color: #1e293b; cursor: pointer;">
                                <input type="radio" name="edit_type" value="local" style="accent-color: #2563eb;">
                                <span>Duplikat Khusus Kelas Ini</span>
                            </label>
                        </div>
                    </div>
                @endif
                @if(!$selectedTugas && $selectedMapel)
                    <input type="hidden" name="redirect_kelas_id" value="{{ $kelas->id }}">
                    <input type="hidden" name="redirect_mapel_id" value="{{ $selectedMapel->id }}">
                @endif

                <div class="form-group">
                    <label style="display: block; font-weight: 700; font-size: 0.88rem; color: #334155; margin-bottom: 4px;">Judul Tugas <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="judul" required placeholder="Contoh: Latihan Soal Pecahan" value="{{ old('judul', $selectedTugas?->judul) }}" class="form-control" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; outline: none;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr; gap: 14px;">
                    <div class="form-group">
                        <label style="display: block; font-weight: 700; font-size: 0.88rem; color: #334155; margin-bottom: 4px;">Mata Pelajaran <span style="color: #dc2626;">*</span></label>
                        <select name="mata_pelajaran_id" required class="form-control" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; outline: none; height: 38px;">
                            <option value="">Pilih Mapel</option>
                            @foreach($mataPelajaran as $mapel)
                                <option value="{{ $mapel->id }}" @selected(old('mata_pelajaran_id', $selectedTugas?->mata_pelajaran_id ?? $selectedMapel?->id) == $mapel->id)>{{ $mapel->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @if(!$selectedTugas)
                    <!-- Share checkboxes -->
                    <div class="form-group">
                        <label style="display: block; font-weight: 700; font-size: 0.88rem; color: #334155; margin-bottom: 6px;">Bagikan Ke Kelas <span style="color: #dc2626;">*</span></label>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 8px; background: #f8fafc; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
                            @foreach($teacherClasses as $tc)
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-weight: 500; font-size: 0.84rem; color: #475569; cursor: pointer;">
                                    <input 
                                        type="checkbox" 
                                        name="kelas_ids[]" 
                                        value="{{ $tc->id }}" 
                                        {{ $tc->id === $kelas->id ? 'checked onclick="return false;"' : '' }}
                                        style="width: 16px; height: 16px; accent-color: #2563eb;"
                                    >
                                    <span>Kelas {{ $tc->nama_kelas }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group">
                        <label style="display: block; font-weight: 700; font-size: 0.88rem; color: #334155; margin-bottom: 4px;">Tanggal Mulai <span style="color: #dc2626;">*</span></label>
                        <input type="datetime-local" name="tanggal_mulai" required value="{{ old('tanggal_mulai', $selectedTugas?->tanggal_mulai ? $selectedTugas->tanggal_mulai->format('Y-m-d\TH:i') : '') }}" class="form-control" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; outline: none;">
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-weight: 700; font-size: 0.88rem; color: #334155; margin-bottom: 4px;">Deadline <span style="color: #dc2626;">*</span></label>
                        <input type="datetime-local" name="deadline" required value="{{ old('deadline', $selectedTugas?->deadline ? $selectedTugas->deadline->format('Y-m-d\TH:i') : '') }}" class="form-control" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; outline: none;">
                    </div>
                </div>

                <div class="form-group">
                    <label style="display: block; font-weight: 700; font-size: 0.88rem; color: #334155; margin-bottom: 4px;">Status <span style="color: #dc2626;">*</span></label>
                    <select name="status" required class="form-control" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; outline: none; height: 38px;">
                        <option value="Draft" @selected(old('status', $selectedTugas?->status) === 'Draft')>Draft (Sembunyikan)</option>
                        <option value="Aktif" @selected(old('status', $selectedTugas?->status) === 'Aktif')>Aktif (Tampil)</option>
                        <option value="Ditutup" @selected(old('status', $selectedTugas?->status) === 'Ditutup')>Ditutup (Selesai)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: block; font-weight: 700; font-size: 0.88rem; color: #334155; margin-bottom: 4px;">File Lampiran/Soal <span style="font-weight: normal; color: #64748b;">(Opsional, PDF/Doc)</span></label>
                    <div class="file-drop-area" style="position: relative; border: 2px dashed #cbd5e1; border-radius: 8px; padding: 14px; text-align: center; background-color: #f8fafc;">
                        <i class="fa-solid fa-paperclip" style="font-size: 1.5rem; color: #64748b; margin-bottom: 4px;"></i>
                        <p id="file-label" style="margin: 0; font-size: 0.82rem; color: #64748b;">
                            @if($selectedTugas?->file_lampiran)
                                <strong>{{ $selectedTugas?->file_lampiran }}</strong>
                            @else
                                Klik atau drag file soal ke sini
                            @endif
                        </p>
                        <input type="file" name="file_lampiran" id="file_lampiran" style="position: absolute; inset: 0; opacity: 0; cursor: pointer;">
                    </div>
                </div>

                <div class="form-group">
                    <label style="display: block; font-weight: 700; font-size: 0.88rem; color: #334155; margin-bottom: 4px;">Instruksi Tugas <span style="color: #dc2626;">*</span></label>
                    <textarea name="deskripsi" required rows="4" placeholder="Tuliskan instruksi tugas secara mendalam..." class="form-control" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; outline: none; min-height: 80px;">{{ old('deskripsi', $selectedTugas?->deskripsi) }}</textarea>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 6px;">
                    @if($selectedTugas)
                        <a href="{{ $tugasRoute }}" class="btn btn-outline" style="flex: 1; height: 42px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; font-weight: 600; color: #475569;">Batal</a>
                    @endif
                    <button type="submit" class="btn btn-primary js-submit-button" style="flex: 2; height: 42px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-weight: 600; border-radius: 8px; border: none; background-color: #2563eb; color: #fff; cursor: pointer;">
                        <i class="fa-solid fa-{{ $selectedTugas ? 'save' : 'paper-plane' }}"></i> 
                        <span>{{ $selectedTugas ? 'Simpan' : 'Publikasikan' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- KANAN: Daftar Tugas -->
    <div class="card" style="background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; overflow: hidden;">
        <div class="card-header" style="background: #f8fafc; padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <h3 style="margin: 0; font-size: 1.15rem; font-weight: 700; color: #1e293b;"><i class="fa-solid fa-list text-primary"></i> Daftar Tugas {{ $selectedMapel ? 'Kelas ' . $kelas->nama_kelas . ' - ' . $selectedMapel->nama_mapel : 'Kelas ' . $kelas->nama_kelas }}</h3>
        </div>
        <div class="card-body" style="padding: 20px;">
            <!-- Toolbar Pencarian -->
            <form action="{{ $tugasRoute }}" method="GET" style="display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap; width: 100%;">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    class="form-control" 
                    placeholder="Cari tugas..." 
                    style="flex: 1; min-width: 180px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; height: 38px;"
                >
                <button type="submit" class="btn btn-primary" style="height: 38px; padding: 0 14px; font-weight: 600; border-radius: 6px; border: none; background: #2563eb; color: #fff;">Cari</button>
            </form>

            <div class="table-responsive" style="overflow-x: auto; width: 100%;">
                <table class="modern-table" style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0; background-color: #f8fafc;">
                            <th style="padding: 12px 14px; font-weight: 700; color: #475569; font-size: 0.82rem; text-transform: uppercase;">No</th>
                            <th style="padding: 12px 14px; font-weight: 700; color: #475569; font-size: 0.82rem; text-transform: uppercase;">Tugas</th>
                            <th style="padding: 12px 14px; font-weight: 700; color: #475569; font-size: 0.82rem; text-transform: uppercase;">Deadline</th>
                            <th style="padding: 12px 14px; font-weight: 700; color: #475569; font-size: 0.82rem; text-transform: uppercase; text-align: center;">Kumpul</th>
                            <th style="padding: 12px 14px; font-weight: 700; color: #475569; font-size: 0.82rem; text-transform: uppercase;">Status</th>
                            <th style="padding: 12px 14px; font-weight: 700; color: #475569; font-size: 0.82rem; text-transform: uppercase;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tugasList as $t)
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px 14px; color: #475569;">{{ ($tugasList->currentPage() - 1) * $tugasList->perPage() + $loop->iteration }}</td>
                                <td style="padding: 12px 14px;">
                                    <div style="font-weight: 600; color: #0f172a;">{{ $t->judul }}</div>
                                    <div style="font-size: 0.78rem; color: #64748b;">{{ $t->mataPelajaran->nama_mapel }}</div>
                                </td>
                                <td style="padding: 12px 14px;">
                                    <span style="color: #dc2626; font-weight: 500; font-size: 0.86rem;">
                                        {{ $t->deadline->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                </td>
                                <td style="padding: 12px 14px; text-align: center;">
                                    <span style="font-weight: 700; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem; background-color: #eff6ff; color: #2563eb;">
                                        {{ $t->jumlah_pengumpulan ?? 0 }}
                                    </span>
                                </td>
                                <td style="padding: 12px 14px;">
                                    @if($t->status === 'Aktif')
                                        <span class="badge badge-aktif">Aktif</span>
                                    @elseif($t->status === 'Draft')
                                        <span class="badge badge-draft">Draft</span>
                                    @else
                                        <span class="badge bg-danger text-white">Ditutup</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 14px;">
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <a href="{{ route('guru.tugas.show', $t->id) }}" class="btn-sm btn-outline" title="Koreksi Jawaban" style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px; color: #475569; display: inline-flex; justify-content: center; align-items: center; background: #fff; width: 28px; height: 28px; text-decoration: none;"><i class="fa-solid fa-clipboard-check"></i></a>
                                        <a href="{{ $tugasRoute . '?' . http_build_query(['edit_id' => $t->id]) }}" class="btn-sm btn-outline" title="Edit" style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px; color: #475569; display: inline-flex; justify-content: center; align-items: center; background: #fff; width: 28px; height: 28px; text-decoration: none;"><i class="fa-solid fa-edit"></i></a>
                                        <button onclick="openSalinTugasModal('{{ $t->id }}', '{{ $t->judul }}')" class="btn-sm btn-outline" title="Bagikan ke Kelas Lain" style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px; color: #2563eb; display: inline-flex; justify-content: center; align-items: center; background: #fff; width: 28px; height: 28px; cursor: pointer;"><i class="fa-solid fa-share-nodes"></i></button>
                                        
                                        <form action="{{ route('guru.tugas.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini beserta semua data pengumpulan siswa?')" style="margin: 0; display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            @if($selectedMapel)
                                                <input type="hidden" name="redirect_mapel_id" value="{{ $selectedMapel->id }}">
                                            @endif
                                            <button type="submit" class="btn-sm btn-outline" title="Hapus" style="border: 1px solid #fca5a5; border-radius: 6px; padding: 6px; color: #dc2626; display: inline-flex; justify-content: center; align-items: center; background: #fff; width: 28px; height: 28px; cursor: pointer;"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 16px; text-align: center; color: #64748b;">Belum ada tugas di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 16px;">
                {{ $tugasList->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
</div>

<!-- SALIN TUGAS MODAL -->
<div class="modal-overlay" id="salinTugasModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: flex-start; overflow-y: auto; padding: 40px 24px;">
    <div class="modal-content" style="background: #fff; border-radius: 12px; width: min(100%, 500px); margin: auto; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #cbd5e1; overflow: hidden; animation: modalIn 0.2s ease-out;">
        <div style="background: #f8fafc; padding: 18px 24px; border-bottom: 1px solid #cbd5e1; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 1.15rem; font-weight: 700; color: #1e293b;"><i class="fa-solid fa-share-nodes text-primary"></i> Bagikan Tugas ke Kelas Lain</h3>
            <button onclick="closeSalinTugasModal()" style="border: none; background: transparent; font-size: 1.25rem; cursor: pointer; color: #64748b;"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="salinTugasForm" action="" method="POST" style="padding: 24px; display: flex; flex-direction: column; gap: 16px;">
            @csrf
            
            <p style="font-size: 0.9rem; color: #475569; margin: 0; line-height: 1.5;">Pilih kelas-kelas lain yang diajar untuk dibagikan tugas: <strong id="salin_tugas_judul">Tugas</strong></p>

            <div class="form-group">
                <label style="display: block; font-weight: 700; font-size: 0.9rem; color: #334155; margin-bottom: 8px;">Pilih Kelas Penerima</label>
                <div style="display: flex; flex-direction: column; gap: 10px; background: #f8fafc; padding: 14px; border: 1px solid #cbd5e1; border-radius: 6px;">
                    @php
                        $otherClasses = $teacherClasses->filter(fn($tc) => $tc->id !== $kelas->id);
                    @endphp
                    @forelse($otherClasses as $oc)
                        <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 500; font-size: 0.88rem; color: #475569; cursor: pointer;">
                            <input type="checkbox" name="target_kelas_ids[]" value="{{ $oc->id }}" style="width: 16px; height: 16px; accent-color: #2563eb;">
                            <span>Kelas {{ $oc->nama_kelas }}</span>
                        </label>
                    @empty
                        <div style="font-size: 0.84rem; color: #64748b;">Tidak ada kelas lain yang diajar.</div>
                    @endforelse
                </div>
            </div>

            <div style="margin-top: 10px; display: flex; justify-content: flex-end; gap: 12px;">
                <button type="button" onclick="closeSalinTugasModal()" class="btn btn-outline" style="height: 42px; padding: 0 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; cursor: pointer; font-weight: 600; color: #475569;">Batal</button>
                <button type="submit" class="btn btn-primary" style="height: 42px; padding: 0 24px; border-radius: 8px; border: none; background: #2563eb; color: #fff; cursor: pointer; font-weight: 600;" {{ $otherClasses->isEmpty() ? 'disabled' : '' }}>Bagikan Sekarang</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('file_lampiran');
        const fileLabel = document.getElementById('file-label');
        if (fileInput && fileLabel) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    fileLabel.innerHTML = `<strong>${this.files[0].name}</strong>`;
                    fileLabel.style.color = '#2563eb';
                }
            });
        }

        document.querySelectorAll('.js-submit-once').forEach(function(form) {
            form.addEventListener('submit', function() {
                const button = form.querySelector('.js-submit-button');
                if (!button) {
                    return;
                }

                button.disabled = true;
                button.style.opacity = '0.75';
                button.style.cursor = 'not-allowed';
                button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Menyimpan...</span>';
            });
        });
    });

    function openSalinTugasModal(id, judul) {
        document.getElementById('salinTugasForm').action = `/guru/kelas/salin-tugas/${id}`;
        document.getElementById('salin_tugas_judul').innerText = judul;
        document.getElementById('salinTugasModal').style.display = 'flex';
    }

    function closeSalinTugasModal() {
        document.getElementById('salinTugasModal').style.display = 'none';
    }
</script>
@endpush
