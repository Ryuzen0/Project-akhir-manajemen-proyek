@extends('layouts.public')
@section('title', 'Kegiatan')
@section('meta-desc', 'Jadwal lengkap kegiatan Masjid Al Hijrah RW 052 Bekasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/kegiatan-index.css') }}">
@endpush

@section('content')

    {{-- Hero --}}
    <div class="page-hero" data-aos>
        <div class="page-hero-content">
            <div class="page-hero-eyebrow">Agenda Publik</div>
            <h1>Kegiatan Masjid Al Hijrah</h1>
            <p>Temukan jadwal lengkap kegiatan rutin dan acara khusus masjid kami. Bergabunglah dan jadilah bagian dari
                komunitas kami.</p>
        </div>
    </div>

    <div class="section">
        <div class="kegiatan-layout">
            {{-- Kolom kiri: list kegiatan --}}
            <div>
                {{-- Filter --}}
                <form method="GET" action="{{ route('kegiatan') }}" id="filterForm">
                    <div class="filter-bar" data-aos>
                        <span class="filter-label">Filter:</span>
                        <input type="text" name="cari" value="{{ request('cari') }}" class="filter-search"
                            placeholder="Cari nama atau deskripsi kegiatan...">
                        <div class="filter-chips">
                            <a href="{{ route('kegiatan') }}"
                                class="chip all {{ !request('tipe') ? 'active' : '' }}">Semua</a>
                            @foreach (['sholat' => 'Sholat & Ibadah', 'pengajian' => 'Pengajian', 'sosial' => 'Sosial', 'khusus' => 'Khusus'] as $t => $l)
                                <a href="{{ route('kegiatan', ['tipe' => $t, 'bulan' => request('bulan'), 'tahun' => request('tahun'), 'cari' => request('cari')]) }}"
                                    class="chip {{ $t }} {{ request('tipe') === $t ? 'active' : '' }}">{{ $l }}</a>
                            @endforeach
                        </div>
                        <select name="bulan" class="filter-select js-auto-submit">
                            <option value="">Semua Bulan</option>
                            @foreach (range(1, 12) as $m)
                                <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                </option>
                            @endforeach
                        </select>
                        <select name="tahun" class="filter-select js-auto-submit">
                            @foreach (range(now()->year, now()->year + 1) as $y)
                                <option value="{{ $y }}" {{ request('tahun', $y) == $y ? 'selected' : '' }}>
                                    {{ $y }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="filter-submit">Cari</button>
                        @if (request()->hasAny(['tipe', 'bulan', 'cari']))
                            <a href="{{ route('kegiatan') }}" class="filter-reset-link">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="insight-grid" data-aos>
                    <div class="insight-card">
                        <span>Total kegiatan sesuai filter</span>
                        <strong>{{ $insights['total'] ?? 0 }}</strong>
                        <p>Jumlah agenda yang sedang tampil pada daftar kegiatan publik.</p>
                    </div>
                    <div class="insight-card">
                        <span>Masih terjadwal</span>
                        <strong>{{ $insights['scheduled'] ?? 0 }}</strong>
                        <p>Kegiatan yang sudah diumumkan dan menunggu pelaksanaan.</p>
                    </div>
                    <div class="insight-card">
                        <span>Sudah terlaksana</span>
                        <strong>{{ $insights['done'] ?? 0 }}</strong>
                        <p>Status ini membantu jamaah membedakan agenda yang sudah selesai.</p>
                    </div>
                    <div class="insight-card">
                        <span>Foto dokumentasi</span>
                        <strong>{{ $insights['photos'] ?? 0 }}</strong>
                        <p>Dokumentasi yang telah diunggah admin pada kegiatan-kegiatan terkait.</p>
                    </div>
                </div>

                @if (($featuredKegiatan ?? collect())->count())
                    <div class="agenda-strip" data-aos>
                        <div class="agenda-strip-head">
                            <span>Sorotan agenda</span>
                            <h2>Agenda yang Paling Dekat</h2>
                            <p>Bagian ini membantu halaman kegiatan terasa lebih hidup sekaligus memudahkan jamaah
                                membuka acara yang paling dekat waktunya.</p>
                        </div>

                        <div class="agenda-strip-grid">
                            @foreach ($featuredKegiatan as $featured)
                                <a href="{{ route('kegiatan.show', $featured) }}" class="agenda-tile">
                                    <strong>{{ $featured->nama }}</strong>
                                    <div class="meta">
                                        <span>{{ $featured->tanggal->translatedFormat('d M Y') }}</span>
                                        <span>{{ $featured->formatted_waktu ?: 'Waktu menyusul' }}</span>
                                        <span>{{ $featured->status_label }}</span>
                                    </div>
                                    <p>{{ Str::limit($featured->deskripsi ?: 'Buka detail kegiatan untuk melihat status, catatan, dan dokumentasi foto dari admin.', 95) }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="kegiatan-shortcut-grid" data-aos>
                    <a href="{{ route('jadwal.rutin') }}" class="kegiatan-shortcut-card">
                        <span class="shortcut-label">Jadwal Tetap</span>
                        <strong>Buka halaman jadwal rutin</strong>
                        <p>Lihat daftar kegiatan mingguan masjid secara terpisah dan lebih ringkas.</p>
                    </a>
                    <a href="{{ route('galeri') }}" class="kegiatan-shortcut-card">
                        <span class="shortcut-label">Dokumentasi</span>
                        <strong>Lihat galeri kegiatan</strong>
                        <p>Buka kumpulan foto kegiatan resmi yang sudah diunggah admin.</p>
                    </a>
                </div>

                {{-- Grid kegiatan --}}
                @php
                    $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
                @endphp

                @if ($kegiatan->count())
                    <div class="kegiatan-grid">
                        @foreach ($kegiatan as $i => $item)
                            <div class="kegiatan-card" data-aos data-aos-delay="{{ ($i % 3) * 100 }}">
                                <div class="kc-top">
                                    <div class="kc-date-box">
                                        <span class="kd-day">{{ $item->tanggal->format('d') }}</span>
                                        <span class="kd-month">{{ $months[$item->tanggal->month] }}</span>
                                    </div>
                                    <div class="kc-info">
                                        <h3>{{ $item->nama }}</h3>
                                        <div class="kc-meta">
                                            <span class="badge badge-{{ $item->tipe }}">{{ $item->tipe_label }}</span>
                                            {{-- STATUS INDIKATOR --}}
                                            <span class="kc-status kc-status-{{ $item->status }}">
                                                <span class="s-dot"></span>
                                                {{ $item->status_label }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                @if ($item->deskripsi)
                                    <div class="kc-body">
                                        <p>{{ Str::limit($item->deskripsi, 100) }}</p>
                                    </div>
                                @endif
                                <div class="kc-footer">
                                    @if ($item->formatted_waktu)
                                        <div class="time-chip">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <polyline points="12 6 12 12 16 14" />
                                            </svg>
                                            {{ $item->formatted_waktu }} WIB
                                        </div>
                                    @endif
                                    {{-- TOMBOL LIHAT DETAIL --}}
                                    <a href="{{ route('kegiatan.show', $item) }}" class="detail-link">
                                        Lihat Detail
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="9 18 15 12 9 6" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if ($kegiatan->hasPages())
                        <div class="pagi">{{ $kegiatan->links() }}</div>
                    @endif
                @else
                    <div class="empty-state">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        <h3>Belum Ada Kegiatan</h3>
                        <p>Tidak ada kegiatan yang sesuai dengan filter yang dipilih.</p>
                    </div>
                @endif
            </div>

            {{-- Sidebar: jadwal rutin --}}
            <div data-aos data-aos-delay="200">
                <div class="rutin-card">
                    <div class="rutin-head">
                        <h3>Jadwal Rutin</h3>
                        <p>Kegiatan tetap setiap minggu</p>
                    </div>
                    <div class="rutin-list">
                        @foreach ($routineSchedules as $r)
                            <div class="rutin-item">
                                <div class="rutin-dot" style="background:{{ $r['color'] }}"></div>
                                <div class="rutin-info">
                                    <div class="rutin-name">{{ $r['title'] }}</div>
                                    <div class="rutin-time">{{ $r['schedule'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('jadwal.rutin') }}" class="rutin-more-link">Lihat halaman jadwal rutin lengkap</a>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/pages/kegiatan-index.js') }}" defer></script>
@endpush
