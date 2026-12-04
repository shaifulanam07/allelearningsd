<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kepala Sekolah') - SIPENA</title>
    <link rel="icon" type="image/png" href="/img/logo.png">
    
    <!-- Load Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS for Admin (reused for consistency) -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    
    <!-- FontAwesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    
    <style>
        /* Custom adjustment to make Bootstrap play nicely with admin.css sidebar layout */
        body {
            background-color: #f0f2f5;
        }
        .container-custom {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        .main-custom {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background: #f0f2f5;
        }
        .sidebar {
            flex-shrink: 0;
            z-index: 1040;
        }
        /* Fix conflict: reset container padding or sidebar links */
        aside.sidebar ul.menu {
            padding-left: 0;
        }
        aside.sidebar a {
            text-decoration: none !important;
        }
        .sidebar-logout {
            width: 100%;
            text-align: left;
        }
        /* Topbar and standard components */
        header.topbar {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .toggle-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #64748b;
        }
        .page-title {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #0f172a;
        }
        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .profile-info {
            text-align: right;
        }
        .profile-info .name {
            font-weight: 600;
            color: #1e293b;
            margin: 0;
            font-size: 14px;
        }
        .profile-info .role {
            font-size: 12px;
            color: #64748b;
            margin: 0;
        }
        .profile .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .content-body {
            padding: 30px;
        }
        /* Style adjustments for forms and datatables in bootstrap */
        .card {
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 8px;
            background: white;
        }
        .table-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        /* Ensure DataTables fits the style */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            background: none !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container-custom">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="logo">
                <img src="{{ asset('img/logo.png') }}" alt="Logo SIPENA" style="height:36px;width:auto;object-fit:contain;vertical-align:middle;">
                <span class="logo-text">SIPENA</span>
            </div>

            <ul class="menu">
                <li class="{{ request()->routeIs('kepala-sekolah.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('kepala-sekolah.dashboard') }}">
                        <i class="fa-solid fa-house"></i>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('kepala-sekolah.report.absensi') ? 'active' : '' }}">
                    <a href="{{ route('kepala-sekolah.report.absensi') }}">
                        <i class="fa-solid fa-clipboard-user"></i>
                        <span class="menu-text">Laporan Absensi</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('kepala-sekolah.report.nilai') ? 'active' : '' }}">
                    <a href="{{ route('kepala-sekolah.report.nilai') }}">
                        <i class="fa-solid fa-star"></i>
                        <span class="menu-text">Laporan Nilai</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('kepala-sekolah.monitoring.guru') ? 'active' : '' }}">
                    <a href="{{ route('kepala-sekolah.monitoring.guru') }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        <span class="menu-text">Monitoring Guru</span>
                    </a>
                </li>
                <li style="margin-top: auto;">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="sidebar-logout" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #cbd5e1; border-radius: 8px; font-weight: 500;">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span class="menu-text">Logout</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-custom" id="main-content">
            <!-- TOPBAR -->
            <header class="topbar">
                <div class="topbar-left">
                    <button class="toggle-btn" id="toggle-sidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h2 class="page-title">@yield('page_title', 'Dashboard Kepala Sekolah')</h2>
                </div>

                <div class="profile">
                    <div class="profile-info">
                        <p class="name">{{ auth()->user()->name }}</p>
                        <p class="role">Kepala Sekolah</p>
                    </div>
                    <img class="avatar" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0284c7&color=fff" alt="Avatar">
                </div>
            </header>

            <!-- CONTENT BODY -->
            <div class="content-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <div class="d-flex align-items: center;">
                            <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (isset($errors) && $errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <div class="d-flex align-items: flex-start;">
                            <i class="fa-solid fa-triangle-exclamation me-2 fs-5 mt-1"></i>
                            <div>
                                <strong>Periksa kembali input:</strong>
                                <ul class="mb-0 mt-1 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Sidebar Backdrop for Mobile -->
    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Sidebar script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const toggleBtn = document.getElementById('toggle-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            const isCollapsed = localStorage.getItem('kepala-sekolah-sidebar-collapsed') === 'true';
            
            if (window.innerWidth > 768) {
                if (isCollapsed) {
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('expanded');
                } else {
                    sidebar.classList.remove('collapsed');
                    mainContent.classList.remove('expanded');
                }
            } else {
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
            }

            function toggleSidebar() {
                const willCollapse = sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
                
                if (window.innerWidth > 768) {
                    localStorage.setItem('kepala-sekolah-sidebar-collapsed', willCollapse);
                } else {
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

            window.addEventListener('resize', function() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('collapsed');
                    mainContent.classList.remove('expanded');
                    backdrop.classList.remove('show');
                } else {
                    backdrop.classList.remove('show');
                    const isCollapsed = localStorage.getItem('kepala-sekolah-sidebar-collapsed') === 'true';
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
