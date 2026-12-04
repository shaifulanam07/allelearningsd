@extends('layouts.siswa')

{{--
    Halaman Iframe Player Game Edukasi (Siswa)
    Menyediakan interface pemutar game edukasi di dalam iframe web,
    beserta tombol Javascript pengendali ukuran rasio (Mode Ringkas, Mode Lebar, Layar Penuh/Fullscreen).
--}}

@section('title', $game->judul)
@section('page_title', $game->judul)

@push('styles')
<style>
    .game-play-card {
        background: var(--card-bg);
        border-radius: var(--border-radius);
        padding: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: var(--shadow-sm);
    }

    .game-play-card iframe {
        width: 100%;
        height: 65vh;
        min-height: 500px;
        border: 0;
        border-radius: var(--border-radius);
        background: #000;
        transition: height 0.3s ease;
    }

    .game-play-card.is-expanded iframe {
        height: 88vh;
        min-height: 700px;
    }

    .game-bottom-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-top: 14px;
    }

    .game-fallback-text {
        margin: 0;
        color: var(--text-gray);
        font-size: 14px;
        max-width: 60%;
    }

    .game-bottom-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
</style>
@endpush

@section('content')
<!-- Back Link -->
<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; width: 100%;">
    <a href="{{ route('siswa.game.index') }}" class="btn btn-outline" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Game
    </a>
</div>

<!-- GAME iframe PLAYER -->
@php
    $gameSource = \Illuminate\Support\Str::startsWith($game->game_url, ['http://', 'https://'])
        ? $game->game_url
        : asset(ltrim($game->game_url, '/'));
@endphp
<section class="game-play-card is-expanded" style="margin-bottom: 40px;">
    <iframe
        src="{{ $gameSource }}"
        allowfullscreen
        loading="lazy"
        allow="fullscreen; autoplay; gamepad; clipboard-read; clipboard-write; accelerometer; gyroscope; pointer-lock"
        sandbox="allow-scripts allow-same-origin allow-forms allow-pointer-lock allow-orientation-lock allow-presentation"
        title="Game {{ $game->judul }}">
    </iframe>

    <div class="game-bottom-bar">
        <p class="game-fallback-text">
            Game dimainkan langsung di dalam SIPENA melalui tampilan aman berbasis iframe.<br>
            <small style="opacity: 0.8; font-size: 0.85em; display: block; margin-top: 4px; color: var(--text-light);">
                Jika game tidak tampil, hubungi guru atau admin agar file game lokal dapat diperiksa kembali.
            </small>
        </p>

        <div class="game-bottom-actions">
            <button type="button" class="btn btn-outline btn-sm" data-game-normal>
                <i class="fa-solid fa-compress"></i> Mode Ringkas
            </button>
            <button type="button" class="btn btn-outline btn-sm" data-game-expand>
                <i class="fa-solid fa-up-right-and-down-left-from-center"></i> Mode Lebar
            </button>
            <button type="button" class="btn btn-primary btn-sm" data-game-fullscreen>
                <i class="fa-solid fa-expand"></i> Layar Penuh
            </button>
            <button type="button" class="btn btn-outline btn-sm" style="color: var(--danger-color); border-color: var(--danger-color);" data-game-exit>
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar Mode Lebar
            </button>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const gameCard = document.querySelector('.game-play-card');
        const expandBtn = document.querySelector('[data-game-expand]');
        const normalBtn = document.querySelector('[data-game-normal]');
        const fullscreenBtn = document.querySelector('[data-game-fullscreen]');
        const exitBtn = document.querySelector('[data-game-exit]');

        if (expandBtn && gameCard) {
            expandBtn.addEventListener('click', function () {
                gameCard.classList.add('is-expanded');
            });
        }

        if (normalBtn && gameCard) {
            normalBtn.addEventListener('click', function () {
                gameCard.classList.remove('is-expanded');
            });
        }

        if (fullscreenBtn && gameCard) {
            fullscreenBtn.addEventListener('click', function () {
                gameCard.classList.add('is-expanded');
                if (gameCard.requestFullscreen) {
                    gameCard.requestFullscreen();
                }
            });
        }

        if (exitBtn && gameCard) {
            exitBtn.addEventListener('click', function () {
                gameCard.classList.remove('is-expanded');
                if (document.fullscreenElement && document.exitFullscreen) {
                    document.exitFullscreen();
                }
            });
        }
    });
</script>
@endpush
