<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use ZipArchive;

class GameController extends Controller
{
    public function index(): View
    {
        return view('admin.game', [
            'games' => Game::with(['kelas', 'mataPelajaran'])->latest()->get(),
            'kelas' => Kelas::orderBy('nama_kelas')->get(),
            'mataPelajaran' => MataPelajaran::orderBy('nama_mapel')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGame($request);

        if ($request->hasFile('game_zip')) {
            $validated['game_url'] = $this->storeLocalGameZip($request, $validated['judul']);
        }

        unset($validated['game_zip']);

        Game::create($validated);

        return redirect()
            ->route('admin.game.index')
            ->with('success', 'Game edukasi berhasil ditambahkan.');
    }

    public function update(Request $request, Game $game): RedirectResponse
    {
        $validated = $this->validateGame($request, $game);

        if ($request->hasFile('game_zip')) {
            $validated['game_url'] = $this->storeLocalGameZip($request, $validated['judul']);
        }

        unset($validated['game_zip']);

        $game->update($validated);

        return redirect()
            ->route('admin.game.index')
            ->with('success', 'Game edukasi berhasil diperbarui.');
    }

    public function destroy(Game $game): RedirectResponse
    {
        $game->delete();

        return redirect()
            ->route('admin.game.index')
            ->with('success', 'Game edukasi berhasil dihapus.');
    }

    public function preview(Game $game): View
    {
        return view('admin.game-preview', [
            'game' => $game,
        ]);
    }

    private function validateGame(Request $request, ?Game $game = null): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'mata_pelajaran_id' => ['nullable', 'exists:mata_pelajaran,id'],
            'game_url' => [
                $game ? 'nullable' : 'required_without:game_zip',
                'nullable',
                'string',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! $value) {
                        return;
                    }

                    if (Str::startsWith($value, ['/games/', 'http://', 'https://'])) {
                        return;
                    }

                    $fail('Link / Path Game harus berupa URL http(s) atau path lokal yang diawali /games/.');
                },
            ],
            'game_zip' => ['nullable', 'file', 'mimes:zip', 'max:20480'],
            'thumbnail' => ['nullable', 'url', 'max:500'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);
    }

    private function storeLocalGameZip(Request $request, string $title): string
    {
        $file = $request->file('game_zip');
        $zip = new ZipArchive();
        $opened = $zip->open($file->getRealPath());

        if ($opened !== true) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'game_zip' => 'File ZIP tidak dapat dibuka.',
            ]);
        }

        try {
            $indexPath = $this->validateGameZip($zip);
            $slug = Str::slug($title) ?: 'game-edukasi';
            $folderName = $slug . '-' . now()->format('YmdHis');
            $targetPath = public_path('games/' . $folderName);

            File::ensureDirectoryExists($targetPath);

            if (! $zip->extractTo($targetPath)) {
                File::deleteDirectory($targetPath);

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'game_zip' => 'Gagal mengekstrak file ZIP.',
                ]);
            }

            return '/games/' . $folderName . '/' . $indexPath;
        } finally {
            $zip->close();
        }
    }

    private function validateGameZip(ZipArchive $zip): string
    {
        $allowedExtensions = [
            'html', 'css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'webp',
            'mp3', 'wav', 'ogg', 'json',
        ];
        $blockedExtensions = ['php', 'exe', 'bat', 'cmd', 'sh', 'ps1', 'htaccess'];
        $indexPath = null;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->getNameIndex($i);
            $normalizedEntry = str_replace('\\', '/', $entry);

            if ($this->isDangerousZipPath($normalizedEntry)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'game_zip' => 'ZIP berisi path berbahaya: ' . $entry,
                ]);
            }

            if (str_ends_with($normalizedEntry, '/')) {
                continue;
            }

            $extension = strtolower(pathinfo($normalizedEntry, PATHINFO_EXTENSION));
            $filename = strtolower(basename($normalizedEntry));

            if (in_array($extension, $blockedExtensions, true) || in_array($filename, ['.htaccess'], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'game_zip' => 'ZIP berisi file yang tidak diizinkan: ' . $entry,
                ]);
            }

            if (! in_array($extension, $allowedExtensions, true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'game_zip' => 'Ekstensi file tidak diizinkan: ' . $entry,
                ]);
            }

            if ($filename === 'index.html') {
                $indexPath ??= $normalizedEntry;
            }
        }

        if (! $indexPath) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'game_zip' => 'ZIP wajib memiliki file index.html.',
            ]);
        }

        return $indexPath;
    }

    private function isDangerousZipPath(string $path): bool
    {
        if (str_starts_with($path, '/') || preg_match('/^[A-Za-z]:/', $path)) {
            return true;
        }

        foreach (explode('/', $path) as $segment) {
            if ($segment === '..') {
                return true;
            }
        }

        return false;
    }
}
