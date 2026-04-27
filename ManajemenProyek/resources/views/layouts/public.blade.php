<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masjid Al Hijrah') — RW 052 Bekasi</title>
    <meta name="description" content="@yield('meta-desc', 'Pusat informasi, kegiatan, dan dakwah digital Masjid Al Hijrah RW 052 Bekasi')">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @yield('links')
    <link rel="stylesheet" href="{{ asset('css/loader.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/public.css') }}">
    @stack('styles')
</head>

<body class="page-loading">
    @include('components.page-loader')
    @php($siteSettings = $settings ?? \App\Models\SiteSetting::current())

    {{-- Navbar --}}
    <nav class="navbar" data-mobile-nav>
        <div class="navbar-inner">
            <a href="{{ route('welcome') }}" class="nav-brand">
                <div class="nav-brand-icon">
                    <img src="{{ asset('img/WhatsApp Image 2026-04-24 at 9.01.02 PM.jpeg') }}"
                        alt="Logo Masjid Al Hijrah" class="rounded-pill">
                </div>
                Masjid Al Hijrah
            </a>
            <button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false"
                aria-controls="publicNavLinks" data-nav-toggle>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <line x1="4" y1="7" x2="20" y2="7" />
                    <line x1="4" y1="12" x2="20" y2="12" />
                    <line x1="4" y1="17" x2="20" y2="17" />
                </svg>
            </button>
            <div class="nav-links" id="publicNavLinks" data-nav-menu>
                <a href="{{ route('welcome') }}" class="{{ request()->routeIs('welcome') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('kegiatan') }}"
                    class="{{ request()->routeIs('kegiatan*') ? 'active' : '' }}">Kegiatan</a>
                <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>
                <a href="{{ route('faq') }}" class="{{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a>
                <a href="{{ route('donasi') }}"
                    class="nav-donate {{ request()->routeIs('donasi*') ? 'active' : '' }}">Donasi</a>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="logo">
                    <div class="logo-icon">
                        <img src="{{ asset('img/WhatsApp Image 2026-04-24 at 9.01.02 PM.jpeg') }}" alt="Logo Masjid Al Hijrah" class="rounded-pill">
                    </div>
                    <span class="logo-name">Masjid Al Hijrah</span>
                </div>
                <p>Pusat kegiatan keagamaan dan sosial masyarakat RW 052 Bekasi. Bersama membangun komunitas yang
                    religius dan harmonis.</p>
            </div>
            <div class="footer-col">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('welcome') }}">Beranda</a></li>
                    <li><a href="{{ route('kegiatan') }}">Kegiatan</a></li>
                    <li><a href="{{ route('tentang') }}">Tentang Masjid</a></li>
                    <li><a href="{{ route('donasi') }}">Donasi</a></li>
                    <li><a href="{{ route('contact') }}">Hubungi Kami</a></li>
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                </ul>
            </div>
        <div class="footer-col">
            <h4>Kegiatan Rutin</h4>
            <ul>
                <li><a href="{{ route('kegiatan') }}">Sholat Jumat Berjamaah</a></li>
                <li><a href="{{ route('kegiatan') }}">Sholat 5 Waktu Berjamaah</a></li>
                <li><a href="{{ route('kegiatan') }}">Tadarrus Al Qur'an Pagi (Bapak2)</a></li>
                <li><a href="{{ route('kegiatan') }}">Tahsin Al Qur'an Ibu2</a></li>
                <li><a href="{{ route('kegiatan') }}">Shubuh Berjamaah & Silaturahim</a></li>
                <li><a href="{{ route('kegiatan') }}">Pembacaan Surat Yasin & Tahlil</a></li>
                <li><a href="{{ route('kegiatan') }}">Kajian Muslimat</a></li>
            </ul>
        </div>
            <div class="footer-col">
                <h4>Kontak</h4>
                <div class="contact-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                    <span>Jl. Marakash Square, Bahagia, Kec. Babelan, Kabupaten Bekasi, Jawa Barat 17610</span>
                </div>
                <div class="contact-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5 19.79 19.79 0 0 1 1.58 4.92 2 2 0 0 1 3.55 2.7h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 10a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21.5 17.3z" />
                    </svg>
                    <span>
                        {{ $siteSettings->whatsapp_number ?: config('masjid.whatsapp_number') }}
                        @if ($siteSettings->contact_person_name)
                            • {{ $siteSettings->contact_person_name }}
                        @endif
                    </span>
                </div>
                <div class="contact-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                        <polyline points="22,6 12,13 2,6" />
                    </svg>
                    <span>{{ $siteSettings->contact_email ?: config('masjid.contact_email') }}</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} Masjid Al Hijrah RW 052 Bekasi</span>
            <span>Dibuat dengan ❤️ untuk umat</span>
        </div>
    </footer>

    <script src="{{ asset('js/loader.js') }}" defer></script>
    <script src="{{ asset('js/layouts/public.js') }}" defer></script>
    @stack('scripts')
</body>

</html>
