@extends('layouts.app')

@php($heroAgenda = $kegiatanTerdekat->first())

@section('content')
    @component('components.navbar')@endcomponent

    <section class="welcome-hero">
        <img src="{{ asset('img/WhatsApp Image 2026-04-20 at 9.02.25 PM (1).jpeg') }}" class="welcome-hero-bg"
            alt="Masjid Al Hijrah">
        <div class="welcome-hero-overlay"></div>

        <div class="container welcome-hero-inner">
            <div class="hero-copy" data-aos="fade-right">
                <span class="section-badge section-badge-light">Masjid Al Hijrah RW 052 Bekasi</span>
                <h1>
                    Masjid Al Hijrah hadir dengan wajah baru yang lebih informatif dan terstruktur
                </h1>
                <p>
                    Website resmi Masjid Al Hijrah kini menampilkan jadwal kegiatan yang lebih terstruktur, status
                    pelaksanaan yang lebih jelas, dan akses ke program donasi yang lebih mudah dijangkau. Halaman
                    beranda didesain ulang untuk memberikan informasi publik yang lebih lengkap sekaligus memudahkan
                    jamaah menemukan apa yang mereka butuhkan dengan cepat.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('kegiatan') }}" class="hero-button hero-button-primary">Lihat jadwal kegiatan</a>
                    <a href="{{ route('donasi') }}" class="hero-button hero-button-secondary">Program donasi aktif</a>
                </div>

                {{-- <div class="hero-stat-row">
                    <div class="hero-stat">
                        <strong>{{ $homeStats['upcoming_count'] }}</strong>
                        <span>agenda mendatang</span>
                    </div>
                    <div class="hero-stat">
                        <strong>{{ $homeStats['photo_count'] }}</strong>
                        <span>foto dokumentasi</span>
                    </div>
                    <div class="hero-stat">
                        <strong>{{ $homeStats['active_program_count'] }}</strong>
                        <span>program donasi aktif</span>
                    </div>
                </div> --}}
            </div>

            <div class="hero-side" data-aos="fade-left">
                <div class="agenda-highlight">
                    <span class="agenda-eyebrow">Agenda terdekat</span>

                    @if ($heroAgenda)
                        <div class="agenda-badge-row">
                            <span class="mini-chip mini-chip-type">{{ $heroAgenda->tipe_label }}</span>
                            <span class="mini-chip mini-chip-status status-{{ $heroAgenda->status }}">
                                {{ $heroAgenda->status_label }}
                            </span>
                        </div>

                        <h2>{{ $heroAgenda->nama }}</h2>
                        <p>
                            {{ \Illuminate\Support\Str::limit($heroAgenda->deskripsi ?: 'Agenda terdekat ini bisa dibuka ke halaman detail untuk melihat status dan dokumentasi kegiatannya.', 150) }}
                        </p>

                        <div class="agenda-meta-list">
                            <div class="agenda-meta-item">
                                <span>Tanggal</span>
                                <strong>{{ $heroAgenda->tanggal->translatedFormat('d F Y') }}</strong>
                            </div>
                            <div class="agenda-meta-item">
                                <span>Waktu</span>
                                <strong>{{ $heroAgenda->formatted_waktu ? $heroAgenda->formatted_waktu . ' WIB' : 'Waktu menyusul' }}</strong>
                            </div>
                            <div class="agenda-meta-item">
                                <span>Status</span>
                                <strong>{{ $heroAgenda->status_label }}</strong>
                            </div>
                        </div>

                        <a href="{{ route('kegiatan.show', $heroAgenda) }}" class="hero-link">
                            Buka detail kegiatan
                        </a>
                    @else
                        <h2>Belum ada agenda mendatang</h2>
                        <p>Kegiatan baru akan muncul di sini setelah admin menambahkan jadwal berikutnya ke sistem.</p>
                        <a href="{{ route('kegiatan') }}" class="hero-link">Lihat halaman kegiatan</a>
                    @endif
                </div>

                <div class="hero-note">
                    <strong>Informasi publik lebih mudah dipantau</strong>
                    <p>Status kegiatan, agenda terdekat, dan jalur ke donasi kini lebih menonjol agar halaman beranda
                        tidak terasa kosong.</p>
                </div>
            </div>
        </div>
    </section>

    @if ($settings->announcement_is_active && (filled($settings->announcement_title) || filled($settings->announcement_text)))
        <section class="section section-announcement">
            <div class="container">
                <div class="announcement-banner" data-aos="fade-up">
                    <div class="announcement-copy">
                        <span class="section-badge">{{ $settings->announcement_badge ?: 'Info Jamaah' }}</span>
                        @if (filled($settings->announcement_title))
                            <h2>{{ $settings->announcement_title }}</h2>
                        @endif
                        @if (filled($settings->announcement_text))
                            <p>{{ $settings->announcement_text }}</p>
                        @endif
                    </div>

                    <div class="announcement-actions">
                        @if (filled($settings->announcement_link_url))
                            <a href="{{ $settings->announcement_link_url }}" class="announcement-action">
                                {{ $settings->announcement_link_label ?: 'Lihat detail' }}
                            </a>
                        @endif
                        <a href="{{ route('contact') }}" class="announcement-action announcement-action-secondary">
                            Hubungi pengurus
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container">
            <div class="section-heading" data-aos="fade-up">
                <span class="section-badge">Tentang Masjid</span>
                <h2>Masjid yang tumbuh bersama komunitas RW 052</h2>
                <p>Masjid Al Hijrah menjadi pusat ibadah, pembinaan umat, kegiatan sosial, dan informasi publik yang
                    terus berkembang bersama kebutuhan jamaah.</p>
            </div>

            <div class="story-layout">
                <div class="story-copy" data-aos="fade-right">
                    <div class="story-panel">
                        <h3>Website ini dirancang untuk memudahkan jamaah mengakses informasi penting dengan cepat.</h3>
                        <p>
                            Dari jadwal kegiatan harian sampai dokumentasi pelaksanaan, semuanya ditata agar mudah dibuka
                            baik dari desktop maupun perangkat mobile. Halaman beranda sekarang berfungsi sebagai pintu
                            utama yang lebih hangat, informatif, dan terarah.
                        </p>
                    </div>

                    <div class="story-points">
                        <div class="story-point">
                            <strong>Agenda lebih terstruktur</strong>
                            <p>Kalender kegiatan dan kegiatan terdekat kini lebih menonjol untuk memudahkan jamaah
                                mengikuti aktivitas masjid.</p>
                        </div>
                        <div class="story-point">
                            <strong>Status pelaksanaan lebih jelas</strong>
                            <p>Setiap kegiatan menampilkan indikator terjadwal, terlaksana, atau tidak terlaksana agar
                                informasi publik tetap akurat.</p>
                        </div>
                        <div class="story-point">
                            <strong>Dukungan jamaah lebih dekat</strong>
                            <p>Akses ke halaman donasi, kontak, dan detail kegiatan dibuat lebih singkat dari halaman
                                beranda.</p>
                        </div>
                    </div>
                </div>

                <div class="story-grid">
                    <a href="{{ route('kegiatan') }}" class="feature-story feature-story-large" data-aos="fade-up"
                        style="background-image:url('{{ asset('img/AZ2fZ_wvnWiMTu47nnvIlw-AZ2fZ_wvo9uNWafPQRCvRg (1).jpg') }}')">
                        <span class="feature-story-label">Jadwal Publik</span>
                        <h3>Agenda masjid yang rapi dan mudah dipantau</h3>
                        <p>Lihat kegiatan rutin, acara khusus, dan status pelaksanaannya langsung dari halaman publik.</p>
                    </a>

                    <a href="{{ route('tentang') }}" class="feature-story" data-aos="fade-up" data-aos-delay="100"
                        style="background-image:url('{{ asset('img/AZ2fat21iKfOl2RpRgrp3w-AZ2fat21kIE4ZXsRs-P1ZA.jpg') }}')">
                        <span class="feature-story-label">Profil Masjid</span>
                        <h3>Cerita dan visi yang lebih dekat dengan jamaah</h3>
                        <p>Mengenal sejarah, pengurus, dan arah pengembangan Masjid Al Hijrah.</p>
                    </a>

                    <a href="{{ route('donasi') }}" class="feature-story" data-aos="fade-up" data-aos-delay="200"
                        style="background-image:url('{{ asset('img/AZ2fdExWAVyQgGkAtM7ZkA-AZ2fdExWNbGOXQEfGrVsxQ.jpg') }}')">
                        <span class="feature-story-label">Dukungan Jamaah</span>
                        <h3>Program donasi aktif yang lebih mudah dijangkau</h3>
                        <p>Pilih program yang sedang dibuka admin dan kirim konfirmasi donasi dari satu halaman.</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="calendar-shell">
                <div class="calendar-copy" data-aos="fade-right">
                    <span class="section-badge section-badge-light">Kalender Kegiatan</span>
                    <h2>Telusuri agenda masjid per tanggal</h2>
                    <p>Klik tanggal pada kalender untuk melihat kegiatan yang terjadwal pada hari tersebut lengkap dengan
                        tipe dan status pelaksanaannya.</p>

                    <div class="calendar-benefits">
                        <div class="calendar-benefit">
                            <strong>Warna kegiatan lebih jelas</strong>
                            <span>Setiap tipe agenda punya penanda warna berbeda agar lebih cepat dibaca.</span>
                        </div>
                        <div class="calendar-benefit">
                            <strong>Status tampil langsung</strong>
                            <span>User bisa melihat apakah kegiatan masih terjadwal, sudah terlaksana, atau tidak
                                terlaksana.</span>
                        </div>
                        <div class="calendar-benefit">
                            <strong>Ramah untuk mobile</strong>
                            <span>Kalender bisa tetap dibuka dengan nyaman di HP tanpa merusak layout halaman.</span>
                        </div>
                    </div>
                </div>

                <div class="calendar-stage" data-aos="fade-left">
                    <div class="calendar-wrapper">
                        <div class="calendar-header">
                            <h4 class="calendar-title">Jadwal Kegiatan Masjid</h4>
                            <div class="calendar-nav">
                                <button class="cal-btn" id="prevBtn">&#8592;</button>
                                <span class="cal-month-label" id="monthLabel"></span>
                                <button class="cal-btn" id="nextBtn">&#8594;</button>
                            </div>
                        </div>

                        <div class="calendar-grid-wrap">
                            <div class="calendar-grid" id="calGrid"></div>
                        </div>

                        <div class="calendar-legend">
                            <div class="legend-item"><span class="legend-dot dot-sholat"></span> Sholat & Ibadah</div>
                            <div class="legend-item"><span class="legend-dot dot-pengajian"></span> Pengajian & Kajian</div>
                            <div class="legend-item"><span class="legend-dot dot-sosial"></span> Sosial & Kemasyarakatan</div>
                            <div class="legend-item"><span class="legend-dot dot-khusus"></span> Kegiatan Khusus</div>
                        </div>

                        <div class="calendar-detail" id="detailPanel" style="display:none;">
                            <div class="detail-header">
                                <span id="detailDate"></span>
                            </div>
                            <div class="detail-body" id="detailBody"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading section-heading-inline" data-aos="fade-up">
                <div>
                    <span class="section-badge">Kegiatan Terdekat</span>
                    <h2>Agenda yang paling dekat dengan jamaah</h2>
                    <p>Setiap kartu bisa dibuka ke halaman detail dan sudah menampilkan status pelaksanaan terbaru.</p>
                </div>
                <a href="{{ route('kegiatan') }}" class="section-link">Lihat semua kegiatan</a>
            </div>

            <div class="kegiatan-grid">
                @forelse($kegiatanTerdekat as $item)
                    <a href="{{ route('kegiatan.show', $item) }}" class="card-kegiatan tipe-{{ $item->tipe }}"
                        data-aos="fade-up">
                        <div class="card-kegiatan-head">
                            <span class="home-badge home-badge-{{ $item->tipe }}">{{ $item->tipe_label }}</span>
                            <span class="status-pill-home status-{{ $item->status }}">{{ $item->status_label }}</span>
                        </div>

                        <h3>{{ $item->nama }}</h3>
                        <p class="card-kegiatan-desc">
                            {{ \Illuminate\Support\Str::limit($item->deskripsi ?: 'Buka detail kegiatan untuk melihat informasi waktu, pelaksanaan, dan dokumentasi resminya.', 135) }}
                        </p>

                        <div class="card-kegiatan-meta">
                            <span>{{ $item->tanggal->translatedFormat('d M Y') }}</span>
                            <span>{{ $item->formatted_waktu ? $item->formatted_waktu . ' WIB' : 'Waktu menyusul' }}</span>
                        </div>

                        <span class="card-kegiatan-link">Lihat detail kegiatan</span>
                    </a>
                @empty
                    <div class="empty-card" data-aos="fade-up">
                        <strong>Belum ada kegiatan terdekat</strong>
                        <p>Jadwal kegiatan baru akan muncul di sini setelah admin menambahkan agenda berikutnya.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section section-last">
        <div class="container">
            <div class="impact-shell" data-aos="fade-up">
                <div class="impact-copy">
                    <span class="section-badge section-badge-light">Ringkasan Aktivitas</span>
                    <h2>Website yang lebih aktif, lebih informatif, dan lebih membantu jamaah.</h2>
                    <p>Lihat gambaran cepat kegiatan, dokumentasi, dan jalur utama yang paling sering dibutuhkan
                        pengunjung saat membuka halaman beranda.</p>
                </div>

                <div class="home-summary-grid">
                    <div class="summary-card">
                        <span class="summary-label">Kegiatan mendatang</span>
                        <strong>{{ $homeStats['upcoming_count'] }}</strong>
                        <p>Agenda yang masih akan berlangsung dalam waktu dekat.</p>
                    </div>
                    <div class="summary-card">
                        <span class="summary-label">Sudah terlaksana</span>
                        <strong>{{ $homeStats['done_count'] }}</strong>
                        <p>Kegiatan yang telah selesai dan tercatat di sistem.</p>
                    </div>
                    <div class="summary-card">
                        <span class="summary-label">Foto dokumentasi</span>
                        <strong>{{ $homeStats['photo_count'] }}</strong>
                        <p>Dokumentasi resmi yang sudah diunggah admin kegiatan.</p>
                    </div>
                    <div class="summary-card">
                        <span class="summary-label">Program donasi aktif</span>
                        <strong>{{ $homeStats['active_program_count'] }}</strong>
                        <p>Program yang saat ini masih dibuka untuk menerima donasi.</p>
                    </div>
                </div>
            </div>

            <div class="quick-link-grid">
                <a href="{{ route('kegiatan') }}" class="quick-link-card" data-aos="fade-up">
                    <span class="quick-link-label">Jadwal Publik</span>
                    <strong>Buka halaman kegiatan</strong>
                    <p>Telusuri agenda lengkap masjid dan buka halaman detail tiap kegiatan dengan satu klik.</p>
                    <span class="quick-link-arrow">Jelajahi kegiatan</span>
                </a>
                <a href="{{ route('donasi') }}" class="quick-link-card" data-aos="fade-up" data-aos-delay="100">
                    <span class="quick-link-label">Dukungan Jamaah</span>
                    <strong>Lihat program donasi</strong>
                    <p>Pilih program aktif dan kirim konfirmasi transfer langsung dari website masjid.</p>
                    <span class="quick-link-arrow">Buka halaman donasi</span>
                </a>
                <a href="{{ route('contact') }}" class="quick-link-card" data-aos="fade-up" data-aos-delay="200">
                    <span class="quick-link-label">Butuh Bantuan</span>
                    <strong>Hubungi pengurus</strong>
                    <p>Kirim pertanyaan, masukan, atau kebutuhan informasi langsung ke admin masjid.</p>
                    <span class="quick-link-arrow">Kirim pesan</span>
                </a>
            </div>
        </div>
    </section>

    @component('components.footer')@endcomponent
@endsection
