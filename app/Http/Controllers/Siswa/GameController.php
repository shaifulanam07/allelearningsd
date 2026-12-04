<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\View\View;

/**
 * Controller untuk mengelola Game Edukasi (Permainan Pembelajaran) bagi Siswa.
 * Mengambil daftar game aktif dari database dan merender iframe/halaman permainan.
 */
class GameController extends Controller
{
    /**
     * Menampilkan menu daftar seluruh permainan edukasi yang berstatus aktif
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        return view('siswa.game', [
            'games' => Game::where('status', 'aktif')
                ->orderBy('judul')
                ->get(),
        ]);
    }

    /**
     * Menampilkan/merender halaman layar permainan terpilih
     * 
     * @param \App\Models\Game $game
     * @return \Illuminate\View\View
     */
    public function main(Game $game): View
    {
        // Pengamanan: Pastikan game berstatus aktif, jika tidak, tampilkan error 404
        abort_unless($game->status === 'aktif', 404);

        return view('siswa.game-main', [
            'game' => $game,
        ]);
    }
}
