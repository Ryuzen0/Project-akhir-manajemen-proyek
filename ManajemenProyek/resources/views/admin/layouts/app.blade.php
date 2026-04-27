<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | Masjid Al Hijrah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/loader.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/admin.css') }}">
    @stack('styles')
</head>

<body class="page-loading">
    @include('components.page-loader')
    <div class="admin-shell" data-admin-shell>
        <aside class="sidebar" data-admin-sidebar>
            <div class="sidebar-panel">
                <div class="sidebar-mobile-head">
                    <strong>Menu Admin</strong>
                    <button type="button" class="sidebar-close" data-sidebar-close aria-label="Tutup menu admin">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round"
                            stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
                <div class="sidebar-brand">
                    <div class="brand-mark">
                        <img src="{{ asset('img/WhatsApp Image 2026-04-24 at 9.01.02 PM.jpeg') }}" alt="Logo Masjid Al Hijrah">
                    </div>
                    <h1>Masjid Al Hijrah</h1>
                    <p>Kelola kegiatan, dokumentasi, dan program donasi dari satu panel admin.</p>
                </div>

                <div class="sidebar-nav">
                    <div>
                        <div class="nav-section-title">Menu Utama</div>
                        <div class="nav-list">
                            <a href="{{ route('admin.kegiatan.index') }}"
                                class="nav-link {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" />
                                    <line x1="16" y1="2" x2="16" y2="6" />
                                    <line x1="8" y1="2" x2="8" y2="6" />
                                    <line x1="3" y1="10" x2="21" y2="10" />
                                </svg>
                                Kelola Kegiatan
                            </a>
                            <a href="{{ route('admin.donasi.index') }}"
                                class="nav-link {{ request()->routeIs('admin.donasi.*') ? 'active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <line x1="12" y1="2" x2="12" y2="22" />
                                    <path d="M17 6H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6" />
                                </svg>
                                Kelola Donasi
                            </a>
                            <a href="{{ route('admin.settings.index') }}"
                                class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="3" />
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06A2 2 0 1 1 7.04 3.3l.06.06A1.65 1.65 0 0 0 8.92 3a1.65 1.65 0 0 0 1-1.51V1a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06A2 2 0 1 1 20.63 5.04l-.06.06A1.65 1.65 0 0 0 20.24 6.9a1.65 1.65 0 0 0 1.51 1H22a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
                                </svg>
                                Pengaturan Website
                            </a>
                            <a href="{{ route('welcome') }}" target="_blank" class="nav-link">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                    <polyline points="15 3 21 3 21 9" />
                                    <line x1="10" y1="14" x2="21" y2="3" />
                                </svg>
                                Lihat Website
                            </a>
                        </div>
                    </div>
                </div>

                <div class="sidebar-foot">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-button">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                            Keluar dari Admin
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        <button type="button" class="sidebar-overlay" data-sidebar-overlay aria-label="Tutup menu"></button>

        <div class="main">
            <header class="topbar">
                <div class="topbar-main">
                    <button type="button" class="sidebar-toggle" data-sidebar-open aria-label="Buka menu admin">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <line x1="4" y1="7" x2="20" y2="7" />
                            <line x1="4" y1="12" x2="20" y2="12" />
                            <line x1="4" y1="17" x2="20" y2="17" />
                        </svg>
                    </button>
                    <div>
                        <h2>@yield('page-title', 'Dashboard')</h2>
                        <p>Panel administrasi Masjid Al Hijrah</p>
                    </div>
                </div>

                <div class="user-chip">
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                    <div class="user-meta">
                        <strong>{{ Auth::user()->name }}</strong>
                        <span>Admin Masjid</span>
                    </div>
                </div>
            </header>

            <main class="content">
                @if (session('success'))
                    <div class="alert alert-success" id="mainAlert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger" id="mainAlert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/loader.js') }}" defer></script>
    <script src="{{ asset('js/layouts/admin.js') }}" defer></script>
    @stack('scripts')
</body>

</html>
