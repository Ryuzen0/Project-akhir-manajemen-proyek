@php($siteSettings = $settings ?? \App\Models\SiteSetting::current())

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <div class="logo">
                <div class="logo-icon">
                    <img src="{{ asset('img/WhatsApp Image 2026-04-24 at 9.01.02 PM.jpeg') }}" alt="Logo Masjid Al Hijrah">
                </div>
                <span class="logo-name">Masjid Al Hijrah</span>
            </div>
            <p>Pusat kegiatan keagamaan dan sosial masyarakat RW 052 Bekasi. Bersama membangun komunitas yang religius dan harmonis.</p>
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
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Jl. Marakash Square, Bahagia, Kec. Babelan, Kabupaten Bekasi, Jawa Barat 17610</span>
            </div>
            <div class="contact-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5 19.79 19.79 0 0 1 1.58 4.92 2 2 0 0 1 3.55 2.7h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 10a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21.5 17.3z"/></svg>
                <span>
                    {{ $siteSettings->whatsapp_number ?: config('masjid.whatsapp_number') }}
                    @if ($siteSettings->contact_person_name)
                        • {{ $siteSettings->contact_person_name }}
                    @endif
                </span>
            </div>
            <div class="contact-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span>{{ $siteSettings->contact_email ?: config('masjid.contact_email') }}</span>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© {{ date('Y') }} Masjid Al Hijrah RW 052 Bekasi</span>
        <span>Dibuat dengan ❤️ untuk umat</span>
    </div>
</footer>
