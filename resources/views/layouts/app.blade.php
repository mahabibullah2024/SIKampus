<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SIKampus - Sistem Informasi Kegiatan Kampus</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts & Styles -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root {
            --primary-color: #6366f1; /* Indigo */
            --primary-hover: #4f46e5;
            --secondary-color: #0f172a; /* Slate 900 */
            --bg-light: #f8fafc; /* Slate 50 */
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
            --border-radius: 12px;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b; /* Slate 800 */
            min-height: 100vh;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--secondary-color) !important;
        }

        .navbar-brand span {
            color: var(--primary-color);
        }

        .card {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        /* Sidebar & Layout style */
        .wrapper {
            display: flex;
            align-items: stretch;
            width: 100%;
        }

        #sidebar {
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);
            background: var(--secondary-color);
            color: #94a3b8;
            transition: all 0.3s;
            min-height: 100vh;
            z-index: 1000;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        #sidebar .sidebar-header {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            background: #020617; /* Slate 950 */
        }

        #sidebar ul.components {
            padding: 1.5rem 0.75rem;
        }

        #sidebar ul li {
            margin-bottom: 0.25rem;
        }

        #sidebar ul li a {
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s;
            font-weight: 500;
        }

        #sidebar ul li a i {
            margin-right: 0.75rem;
            width: 1.25rem;
            font-size: 1.1rem;
            transition: all 0.2s;
        }

        #sidebar ul li a:hover, #sidebar ul li.active > a {
            color: #fff;
            background: rgba(99, 102, 241, 0.15);
        }

        #sidebar ul li a:hover i, #sidebar ul li.active > a i {
            color: var(--primary-color);
            transform: scale(1.1);
        }

        #content {
            width: 100%;
            padding: 2rem;
            min-height: 100vh;
            transition: all 0.3s;
        }

        .top-navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #d97706;
        }

        .badge-approved {
            background-color: #dcfce7;
            color: #15803d;
        }

        .badge-rejected {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .wrapper {
                flex-direction: column;
            }
            #sidebar {
                min-width: 100%;
                max-width: 100%;
                min-height: auto;
            }
            #content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        @auth
            <div class="wrapper">
                <!-- Sidebar -->
                <nav id="sidebar">
                    <div class="sidebar-header">
                        <a href="{{ route('home') }}" class="navbar-brand text-white text-decoration-none d-flex align-items-center">
                            <i class="fa-solid class-name fa-graduation-cap me-2 text-indigo"></i>
                            <span>SI</span>Kampus
                        </a>
                    </div>

                    <ul class="list-unstyled components">
                        @if(Auth::user()->hasRole('admin'))
                            <li class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
                                <a href="{{ route('admin.dashboard') }}">
                                    <i class="fa-solid fa-chart-line"></i> Dashboard
                                </a>
                            </li>
                            <li class="{{ Request::is('admin/users*') ? 'active' : '' }}">
                                <a href="{{ route('admin.users.index') }}">
                                    <i class="fa-solid fa-users"></i> Kelola User
                                </a>
                            </li>
                            <li class="{{ Request::is('admin/kegiatan*') ? 'active' : '' }}">
                                <a href="{{ route('admin.kegiatan.index') }}">
                                    <i class="fa-solid fa-calendar-check"></i> Approval Kegiatan
                                </a>
                            </li>
                            <li class="{{ Request::is('admin/laporan*') ? 'active' : '' }}">
                                <a href="{{ route('admin.laporan.index') }}">
                                    <i class="fa-solid fa-file-invoice"></i> Laporan
                                </a>
                            </li>
                        @elseif(Auth::user()->hasRole('panitia'))
                            <li class="{{ Request::is('panitia/dashboard') ? 'active' : '' }}">
                                <a href="{{ route('panitia.dashboard') }}">
                                    <i class="fa-solid fa-chart-line"></i> Dashboard
                                </a>
                            </li>
                            <li class="{{ Request::is('panitia/kegiatan*') ? 'active' : '' }}">
                                <a href="{{ route('panitia.kegiatan.index') }}">
                                    <i class="fa-solid fa-calendar-plus"></i> Kelola Event
                                </a>
                            </li>
                            <li class="{{ Request::is('panitia/presensi*') ? 'active' : '' }}">
                                <a href="{{ route('panitia.presensi.index') }}">
                                    <i class="fa-solid fa-qrcode"></i> Presensi QR
                                </a>
                            </li>
                        @elseif(Auth::user()->hasRole('mahasiswa'))
                            <li class="{{ Request::is('dashboard') || Request::is('mahasiswa/dashboard') ? 'active' : '' }}">
                                <a href="{{ route('mahasiswa.dashboard') }}">
                                    <i class="fa-solid fa-gauge"></i> Dashboard Saya
                                </a>
                            </li>
                            <li class="{{ Request::is('mahasiswa/events*') ? 'active' : '' }}">
                                <a href="{{ route('mahasiswa.events.index') }}">
                                    <i class="fa-solid fa-calendar-days"></i> Daftar Event
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>

                <!-- Page Content -->
                <div id="content">
                    <!-- Top Navbar -->
                    <nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar p-3 shadow-sm">
                        <div class="container-fluid">
                            <span class="navbar-text fw-semibold text-secondary">
                                Login sebagai: 
                                <span class="badge bg-dark text-uppercase ms-1 px-2 py-1 rounded" style="font-size: 0.75rem;">
                                    {{ Auth::user()->roles->first()?->name }}
                                </span>
                            </span>

                            <div class="ms-auto d-flex align-items-center">
                                <span class="me-3 fw-medium text-dark d-none d-md-inline">{{ Auth::user()->name }}</span>
                                <a class="btn btn-outline-danger btn-sm border-0" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                    <i class="fa-solid fa-right-from-bracket me-1"></i> Keluar
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </nav>

                    <!-- Alert Notifications -->
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert" style="border-radius: var(--border-radius);">
                            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert" style="border-radius: var(--border-radius);">
                            <i class="fa-solid fa-circle-xmark me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        @else
            <!-- Layout for Guest (landing page / welcome page without sidebar) -->
            <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm py-3 border-bottom">
                <div class="container">
                    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                        <i class="fa-solid fa-graduation-cap me-2 text-primary" style="font-size: 1.5rem;"></i>
                        <span>SI</span>Kampus
                    </a>
                    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto align-items-center">
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link fw-medium text-dark px-3" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item ms-md-2">
                                    <a class="btn btn-primary px-4 shadow-sm" href="{{ route('register') }}">{{ __('Daftar') }}</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </nav>

            <main class="py-4">
                <div class="container">
                    <!-- Alert Notifications -->
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert" style="border-radius: var(--border-radius);">
                            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert" style="border-radius: var(--border-radius);">
                            <i class="fa-solid fa-circle-xmark me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
                @yield('content')
            </main>
        @endauth
    </div>
</body>
</html>
