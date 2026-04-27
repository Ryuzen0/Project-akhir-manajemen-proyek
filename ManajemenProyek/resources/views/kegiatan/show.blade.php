@extends('layouts.public')
@section('title', $kegiatan->nama)
@section('meta-desc', \Illuminate\Support\Str::limit($kegiatan->deskripsi ?: 'Detail kegiatan dan dokumentasi Masjid Al Hijrah.', 155))

@php($heroPhoto = $kegiatan->fotos->first())
@php($statusDescriptions = [
    'scheduled' => 'Kegiatan ini sudah dijadwalkan dan masih menunggu pelaksanaan. Dokumentasi akan ditambahkan admin setelah kegiatan berlangsung.',
    'done' => 'Kegiatan ini sudah terlaksana. Dokumentasi foto dan catatan pelaksanaan dapat dilihat di bawah.',
    'cancelled' => 'Kegiatan ini dinyatakan tidak terlaksana. Status ini ditampilkan agar jamaah tetap mendapat informasi terbaru.',
])

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/kegiatan-show.css') }}">
@endpush

@section('content')
    <div class="page-hero detail-hero {{ $heroPhoto ? 'has-photo' : '' }}" data-aos
        @if ($heroPhoto) style="background-image: linear-gradient(135deg, rgba(8, 33, 28, .82), rgba(31, 122, 99, .7)), url('{{ $heroPhoto->url }}');" @endif>
        <div class="page-hero-content">
            <div class="page-hero-eyebrow">Detail Kegiatan</div>
            <h1>{{ $kegiatan->nama }}</h1>
            <p>{{ $kegiatan->deskripsi ?: 'Lihat informasi lengkap, status pelaksanaan, dan dokumentasi kegiatan masjid pada halaman ini.' }}</p>

            <div class="detail-meta">
                <span class="detail-chip">{{ $kegiatan->tanggal->translatedFormat('l, d F Y') }}</span>
                @if ($kegiatan->formatted_waktu)
                    <span class="detail-chip">{{ $kegiatan->formatted_waktu }} WIB</span>
                @endif
                <span class="detail-chip">{{ $kegiatan->tipe_label }}</span>
                <span class="detail-chip status-{{ $kegiatan->status }}">{{ $kegiatan->status_label }}</span>
            </div>
        </div>
    </div>

    <div class="section">
        <a href="{{ route('kegiatan') }}" class="back-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12" />
                <polyline points="12 19 5 12 12 5" />
            </svg>
            Kembali ke daftar kegiatan
        </a>

        <div class="detail-layout">
            <div class="detail-stack">
                <article class="detail-card" data-aos>
                    <div class="status-panel">
                        <span class="status-pill {{ $kegiatan->status }}">
                            {{ $kegiatan->status_icon }} {{ $kegiatan->status_label }}
                        </span>
                        <div>
                            <strong>Status Pelaksanaan</strong>
                            <p>{{ $statusDescriptions[$kegiatan->status] ?? 'Status kegiatan tersedia pada panel ini.' }}</p>
                        </div>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-stat">
                            <span>Tipe kegiatan</span>
                            <strong>{{ $kegiatan->tipe_label }}</strong>
                        </div>
                        <div class="detail-stat">
                            <span>Jumlah foto dokumentasi</span>
                            <strong>{{ $kegiatan->fotos->count() }} foto</strong>
                        </div>
                    </div>
                </article>

                <article class="detail-card" data-aos>
                    <div class="section-label">Informasi</div>
                    <h2>Deskripsi Kegiatan</h2>
                    <p class="body-copy">{{ $kegiatan->deskripsi ?: 'Belum ada deskripsi tambahan untuk kegiatan ini.' }}</p>
                </article>

                @if ($kegiatan->catatan_pelaksanaan)
                    <article class="detail-card" data-aos>
                        <div class="section-label">Catatan</div>
                        <h2>Catatan Pelaksanaan</h2>
                        <p class="body-copy">{{ $kegiatan->catatan_pelaksanaan }}</p>
                    </article>
                @endif

                <article class="detail-card" data-aos>
                    <div class="section-label">Dokumentasi</div>
                    <h2>Foto Kegiatan</h2>
                    <p class="body-copy">Galeri berikut dikelola admin sebagai dokumentasi resmi kegiatan yang
                        ditampilkan untuk jamaah dan pengunjung website.</p>

                    @if ($kegiatan->fotos->count())
                        <div class="gallery-grid">
                            @foreach ($kegiatan->fotos as $foto)
                                <a href="{{ $foto->url }}" class="gallery-item" target="_blank" rel="noopener">
                                    <img src="{{ $foto->url }}"
                                        alt="{{ $foto->caption ?: 'Dokumentasi ' . $kegiatan->nama }}">
                                    <span class="gallery-caption">
                                        {{ $foto->caption ?: 'Dokumentasi kegiatan ' . $kegiatan->nama }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-gallery">
                            <strong>Dokumentasi belum tersedia</strong>
                            <p>
                                @if ($kegiatan->is_scheduled)
                                    Foto kegiatan akan ditambahkan admin setelah kegiatan ini terlaksana.
                                @else
                                    Belum ada foto yang diunggah admin untuk kegiatan ini.
                                @endif
                            </p>
                        </div>
                    @endif
                </article>
            </div>

            <aside class="detail-stack">
                <section class="detail-aside" data-aos data-aos-delay="100">
                    <h3>Info Singkat</h3>
                    <div class="aside-list">
                        <div class="aside-row">
                            <span>Tanggal</span>
                            <strong>{{ $kegiatan->tanggal->translatedFormat('d F Y') }}</strong>
                        </div>
                        <div class="aside-row">
                            <span>Hari</span>
                            <strong>{{ $kegiatan->tanggal->translatedFormat('l') }}</strong>
                        </div>
                        <div class="aside-row">
                            <span>Waktu</span>
                            <strong>{{ $kegiatan->formatted_waktu ? $kegiatan->formatted_waktu . ' WIB' : 'Belum ditentukan' }}</strong>
                        </div>
                        <div class="aside-row">
                            <span>Status</span>
                            <strong>{{ $kegiatan->status_label }}</strong>
                        </div>
                        <div class="aside-row">
                            <span>Dokumentasi</span>
                            <strong>{{ $kegiatan->fotos->count() }} foto</strong>
                        </div>
                    </div>

                    <div class="aside-note">
                        Hanya admin yang dapat menambahkan atau mengubah foto dokumentasi kegiatan. Pengunjung website
                        dapat melihat hasil dokumentasinya langsung dari halaman ini.
                    </div>

                    @if ($settings->whatsapp_link)
                        <a href="{{ $settings->whatsapp_link }}?text={{ rawurlencode('Assalamualaikum admin, saya ingin diingatkan untuk kegiatan ' . $kegiatan->nama . ' pada ' . $kegiatan->tanggal->translatedFormat('d F Y') . '.') }}"
                            target="_blank" rel="noopener" class="reminder-link">
                            Ingatkan saya via WhatsApp
                        </a>
                    @endif
                </section>
            </aside>
        </div>
    </div>
@endsection
