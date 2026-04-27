<!-- Navbar -->

<nav class="navbar" data-mobile-nav>
    <div class="navbar-inner">
        <a href="{{ route('welcome') }}" class="nav-brand">
            <div class="nav-brand-icon">
                <img src="{{ asset('img/WhatsApp Image 2026-04-24 at 9.01.02 PM.jpeg') }}" alt="Logo Masjid Al Hijrah">
            </div>
            Masjid Al Hijrah
        </a>
        <button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false"
            aria-controls="homeNavLinks" data-nav-toggle>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                stroke-linejoin="round">
                <line x1="4" y1="7" x2="20" y2="7" />
                <line x1="4" y1="12" x2="20" y2="12" />
                <line x1="4" y1="17" x2="20" y2="17" />
            </svg>
        </button>
        <div class="nav-links" id="homeNavLinks" data-nav-menu>
            <a href="{{ route('welcome') }}"    class="{{ request()->routeIs('welcome') ? 'active':'' }}">Beranda</a>
            <a href="{{ route('kegiatan') }}"   class="{{ request()->routeIs('kegiatan*') ? 'active':'' }}">Kegiatan</a>
            <a href="{{ route('tentang') }}"    class="{{ request()->routeIs('tentang') ? 'active':'' }}">Tentang</a>
            <a href="{{ route('contact') }}"    class="{{ request()->routeIs('contact') ? 'active':'' }}">Kontak</a>
            <a href="{{ route('faq') }}" class="{{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a>
            <a href="{{ route('donasi') }}" class="nav-donate {{ request()->routeIs('donasi*') ? 'active' : '' }}">Donasi</a>
        </div>
    </div>
</nav>

<script src="{{ asset('js/components/navbar.js') }}" defer></script>
