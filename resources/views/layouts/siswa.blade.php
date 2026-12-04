<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Siswa') - SIPENA</title>
    <link rel="icon" type="image/png" href="/img/logo.png">
    <!-- Custom CSS for Guru Dashboard (reused for Siswa for consistency) -->
    <link rel="stylesheet" href="{{ asset('css/guru.css') }}?v=1.1">
    <!-- Load FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body>

    <div class="app-container">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo SIPENA">
                    <span class="logo-text">SIPENA</span>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('siswa.dashboard') }}">
                        <i class="fa-solid fa-house"></i>
                        <span class="menu-text">Beranda</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('siswa.mapel*') ? 'active' : '' }}">
                    <a href="{{ route('siswa.mapel') }}">
                        <i class="fa-solid fa-book-open"></i>
                        <span class="menu-text">Mata Pelajaran</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('siswa.presensi') ? 'active' : '' }}">
                    <a href="{{ route('siswa.presensi') }}">
                        <i class="fa-solid fa-clipboard-user"></i>
                        <span class="menu-text">Presensi</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('siswa.nilai') ? 'active' : '' }}">
                    <a href="{{ route('siswa.nilai') }}">
                        <i class="fa-solid fa-star"></i>
                        <span class="menu-text">Nilai</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('siswa.tugas*') ? 'active' : '' }}">
                    <a href="{{ route('siswa.tugas.index') }}">
                        <i class="fa-solid fa-file-invoice"></i>
                        <span class="menu-text">Tugas</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('siswa.ujian*') ? 'active' : '' }}">
                    <a href="{{ route('siswa.ujian.index') }}">
                        <i class="fa-solid fa-file-signature"></i>
                        <span class="menu-text">Ujian</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('siswa.game*') ? 'active' : '' }}">
                    <a href="{{ route('siswa.game.index') }}">
                        <i class="fa-solid fa-gamepad"></i>
                        <span class="menu-text">Game Edukasi</span>
                    </a>
                </li>
                <li class="logout">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa-solid fa-sign-out-alt"></i>
                        <span class="menu-text">Logout</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content" id="main-content">
            <!-- TOPBAR -->
            <header class="topbar">
                <div class="topbar-left">
                    <button class="toggle-btn" id="toggle-sidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h2 class="page-title">@yield('page_title', 'Dashboard Siswa')</h2>
                </div>

                <div class="topbar-right">
                    <div class="profile-dropdown">
                        <div class="profile-info">
                            <span class="profile-name">{{ auth()->user()->name }}</span>
                            <span class="profile-role">Siswa - Kelas {{ auth()->user()->siswaProfile?->kelas ?? '-' }}</span>
                        </div>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=2563eb&color=fff" alt="Profile" class="profile-avatar">
                    </div>
                </div>
            </header>

            <!-- CONTENT BODY -->
            <div class="content-body">
                @if (session('success'))
                    <div class="alert alert-success" style="display: flex; align-items: center; gap: 10px; background-color: #d1e7dd; color: #0f5132; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #badbcc;">
                        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger" style="display: flex; align-items: center; gap: 10px; background-color: #f8d7da; color: #842029; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c2c7;">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                    </div>
                @endif

                @if (isset($errors) && $errors->any())
                    <div class="alert alert-danger" style="background-color: #f8d7da; color: #842029; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c2c7;">
                        <strong>Periksa kembali input:</strong>
                        <ul style="margin-left: 18px; margin-top: 8px; margin-bottom: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Sidebar Backdrop for Mobile -->
    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>

    <!-- Script for interactive Sidebar -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const toggleBtn = document.getElementById('toggle-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            // Load state from localStorage
            const isCollapsed = localStorage.getItem('siswa-sidebar-collapsed') === 'true';
            
            // Apply initial state for desktop
            if (window.innerWidth > 768) {
                if (isCollapsed) {
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('expanded');
                } else {
                    sidebar.classList.remove('collapsed');
                    mainContent.classList.remove('expanded');
                }
            } else {
                // On mobile, start hidden (meaning it shouldn't have collapsed class since collapsed=visible in mobile css)
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
            }

            // Function to toggle sidebar
            function toggleSidebar() {
                const willCollapse = sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
                
                // Save state only on desktop
                if (window.innerWidth > 768) {
                    localStorage.setItem('siswa-sidebar-collapsed', willCollapse);
                } else {
                    // On mobile, show backdrop if sidebar is now visible (has collapsed class)
                    if (sidebar.classList.contains('collapsed')) {
                        backdrop.classList.add('show');
                    } else {
                        backdrop.classList.remove('show');
                    }
                }
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    toggleSidebar();
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function() {
                    sidebar.classList.remove('collapsed');
                    mainContent.classList.remove('expanded');
                    backdrop.classList.remove('show');
                });
            }

            // Close sidebar when clicking menu links on mobile
            const menuLinks = sidebar.querySelectorAll('.sidebar-menu a');
            menuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('collapsed');
                        mainContent.classList.remove('expanded');
                        backdrop.classList.remove('show');
                    }
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('collapsed');
                    mainContent.classList.remove('expanded');
                    backdrop.classList.remove('show');
                } else {
                    backdrop.classList.remove('show');
                    const isCollapsed = localStorage.getItem('siswa-sidebar-collapsed') === 'true';
                    if (isCollapsed) {
                        sidebar.classList.add('collapsed');
                        mainContent.classList.add('expanded');
                    } else {
                        sidebar.classList.remove('collapsed');
                        mainContent.classList.remove('expanded');
                    }
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
