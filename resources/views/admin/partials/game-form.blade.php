<div class="form-group">
    <label for="judul_{{ $game?->id ?? 'baru' }}">Judul Game</label>
    <input id="judul_{{ $game?->id ?? 'baru' }}" type="text" name="judul" value="{{ old('judul', $game?->judul) }}" placeholder="Contoh: Freaking Math" required>
    @error('judul') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="deskripsi_{{ $game?->id ?? 'baru' }}">Deskripsi</label>
    <textarea id="deskripsi_{{ $game?->id ?? 'baru' }}" name="deskripsi" rows="3" placeholder="Deskripsi singkat game">{{ old('deskripsi', $game?->deskripsi) }}</textarea>
    @error('deskripsi') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="game_zip_{{ $game?->id ?? 'baru' }}">Upload ZIP Game HTML {{ $game ? '(opsional)' : '' }}</label>
    <input id="game_zip_{{ $game?->id ?? 'baru' }}" type="file" name="game_zip" accept=".zip">
    <span style="display: block; margin-top: 4px; color: var(--text-gray, #64748b); font-size: 12px; line-height: 1.4;">
        Upload ZIP berisi index.html, script.js, style.css, dan folder asset jika ada. File berbahaya seperti .php, .exe, .bat, .cmd, .sh, .ps1, dan .htaccess akan ditolak.
    </span>
    @error('game_zip') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="game_url_{{ $game?->id ?? 'baru' }}">Link / Path Game</label>
    <input id="game_url_{{ $game?->id ?? 'baru' }}" type="text" name="game_url" value="{{ old('game_url', $game?->game_url) }}" placeholder="/games/game-penjumlahan/index.html atau https://...">
    <span style="display: block; margin-top: 4px; color: var(--text-gray, #64748b); font-size: 12px; line-height: 1.4;">
        Jika upload ZIP berhasil, field ini otomatis diisi path lokal seperti /games/nama-game/index.html. Link eksternal masih bisa disimpan untuk data lama, tetapi game lokal lebih disarankan.
    </span>
    @error('game_url') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-grid">
    <div class="form-group">
        <label for="status_{{ $game?->id ?? 'baru' }}">Status</label>
        <select id="status_{{ $game?->id ?? 'baru' }}" name="status" required>
            <option value="aktif" @selected(old('status', $game?->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $game?->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
        </select>
        @error('status') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="kelas_id_{{ $game?->id ?? 'baru' }}">Kelas</label>
        <select id="kelas_id_{{ $game?->id ?? 'baru' }}" name="kelas_id">
            <option value="">Semua kelas</option>
            @foreach ($kelas as $itemKelas)
                <option value="{{ $itemKelas->id }}" @selected((string) old('kelas_id', $game?->kelas_id) === (string) $itemKelas->id)>
                    {{ $itemKelas->nama_kelas }}
                </option>
            @endforeach
        </select>
        @error('kelas_id') <div class="field-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-group">
    <label for="mata_pelajaran_id_{{ $game?->id ?? 'baru' }}">Mata Pelajaran</label>
    <select id="mata_pelajaran_id_{{ $game?->id ?? 'baru' }}" name="mata_pelajaran_id">
        <option value="">Umum / Semua mata pelajaran</option>
        @foreach ($mataPelajaran as $mapel)
            <option value="{{ $mapel->id }}" @selected((string) old('mata_pelajaran_id', $game?->mata_pelajaran_id) === (string) $mapel->id)>
                {{ $mapel->nama_mapel }}
            </option>
        @endforeach
    </select>
    @error('mata_pelajaran_id') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="modal-footer">
    <a href="{{ route('admin.game.index') }}" class="btn-cancel" style="text-decoration: none;">Batal</a>
    <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> {{ $submitLabel }}</button>
</div>
