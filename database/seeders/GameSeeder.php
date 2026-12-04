<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = [
            [
                'judul' => 'Tower Crash 3D',
                'game_url' => 'https://play.famobi.com/tower-crash-3d',
                'deskripsi' => 'Game strategi menghancurkan menara dengan bidikan yang tepat.',
            ],
            [
                'judul' => 'Cut The Rope Experiments',
                'game_url' => 'https://play.famobi.com/cut-the-rope-experiments',
                'deskripsi' => 'Game puzzle logika untuk melatih pemecahan masalah.',
            ],
            [
                'judul' => 'Words of Wonders',
                'game_url' => 'https://play.famobi.com/words-of-wonders',
                'deskripsi' => 'Game menyusun kata untuk melatih kosakata dan bahasa.',
            ],
            [
                'judul' => 'Element Blocks',
                'game_url' => 'https://play.famobi.com/element-blocks',
                'deskripsi' => 'Game puzzle blok untuk melatih strategi dan ketelitian.',
            ],
            [
                'judul' => 'Maze',
                'game_url' => 'https://play.famobi.com/maze',
                'deskripsi' => 'Game labirin untuk melatih fokus dan pemecahan masalah.',
            ],
            [
                'judul' => 'Word Search Classic',
                'game_url' => 'https://play.famobi.com/word-search-classic',
                'deskripsi' => 'Game mencari kata untuk melatih konsentrasi dan kosakata.',
            ],
            [
                'judul' => 'Ultimate Sudoku',
                'game_url' => 'https://play.famobi.com/ultimate-sudoku',
                'deskripsi' => 'Game angka untuk melatih logika dan konsentrasi.',
            ],
            [
                'judul' => 'Freaking Math',
                'game_url' => 'https://play.famobi.com/freaking-math',
                'deskripsi' => 'Game matematika cepat untuk melatih kemampuan berhitung.',
            ],
        ];

        foreach ($games as $game) {
            Game::updateOrCreate(
                ['game_url' => $game['game_url']],
                [
                    'judul' => $game['judul'],
                    'deskripsi' => $game['deskripsi'],
                    'status' => 'aktif',
                ]
            );
        }
    }
}
