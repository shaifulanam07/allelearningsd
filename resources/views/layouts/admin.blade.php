<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - SIPENA Admin</title>
    <link rel="icon" type="image/png" href="/img/logo.png">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body>
    <div class="container">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="logo">
                <img src="{{ asset('img/logo.png') }}" alt="Logo SIPENA" style="height:36px;width:auto;object-fit:contain;vertical-align:middle;">
                <span class="logo-text">SIPENA</span>
            </div>

            <ul class="menu">
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fa-solid fa-house"></i>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.users.index') }}">
                        <i class="fa-solid fa-users-gear"></i>
                        <span class="menu-text">Kelola User</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.kelas.index') }}">
                        <i class="fa-solid fa-school"></i>
                        <span class="menu-text">Data Kelas</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.mata-pelajaran.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.mata-pelajaran.index') }}">
                        <i class="fa-solid fa-book"></i>
                        <span class="menu-text">Mata Pelajaran</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.jadwal.index') }}">
                        <i class="fa-solid fa-calendar-alt"></i>
                        <span class="menu-text">Jadwal Pelajaran</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.game.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.game.index') }}">
                        <i class="fa-solid fa-gamepad"></i>
                        <span class="menu-text">Game Edukasi</span>
                    </a>
                </li>
                <li style="margin-top: auto;">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="sidebar-logout">
                            <span>
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                <span class="menu-text">Logout</span>
                            </span>
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main" id="main-content">
            <!-- TOPBAR -->
            <header class="topbar">
                <div class="topbar-left">
                    <button class="toggle-btn" id="toggle-sidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h2 class="page-title">@yield('page_title', 'Dashboard Admin')</h2>
                </div>

                <div class="profile">
                    <div class="profile-info">
                        <p class="name">{{ auth()->user()->name }}</p>
                        <p class="role">Administrator</p>
                    </div>
                    <img class="avatar" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=2563eb&color=fff" alt="Admin Avatar">
                </div>
            </header>

            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali input:</strong>
                    <ul style="margin-left: 18px; margin-top: 8px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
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
            const isCollapsed = localStorage.getItem('admin-sidebar-collapsed') === 'true';
            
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
                    localStorage.setItem('admin-sidebar-collapsed', willCollapse);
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
            const menuLinks = sidebar.querySelectorAll('.menu a');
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
                    const isCollapsed = localStorage.getItem('admin-sidebar-collapsed') === 'true';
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
