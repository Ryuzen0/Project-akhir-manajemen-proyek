@extends('layouts.public')
@section('title', 'Tentang Masjid')
@section('meta-desc', 'Sejarah, visi misi, dan profil lengkap Masjid Al Hijrah RW 052 Bekasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/tentang.css') }}">
@endpush

@section('content')

    {{-- Hero --}}
    <div class="page-hero" data-aos>
        <div class="page-hero-content">
            <div class="page-hero-eyebrow">🕌 Profil Masjid</div>
            <h1>Tentang Masjid Al Hijrah</h1>
            <p>Mengenal lebih dekat masjid kami — sejarah, visi, misi, dan orang-orang di baliknya.</p>
        </div>
    </div>

    {{-- Profil ── --}}
    <div class="section">
        <div class="profil-grid">
            <div class="profil-img-wrap" data-aos>
                <div class="profil-img-frame">
                    <img src="{{ asset('img/WhatsApp Image 2026-04-20 at 9.02.25 PM (1).jpeg') }}" alt="Masjid Al Hijrah"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="profil-img-placeholder" style="display:none">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 2L2 7v2h20V7L12 2zM4 11v7H2v2h20v-2h-2v-7h-2v7h-4v-7h-2v7H8v-7H4z" />
                        </svg>
                        <span>Foto Masjid Al Hijrah</span>
                    </div>
                </div>
                <div class="profil-badge">
                    <div class="pb-unit">
                        <span class="pb-num accent" id="cTahun">00</span>
                        <span class="pb-label">Tahun</span>
                    </div>
                    <span class="pb-sep">:</span>
                    <div class="pb-unit">
                        <span class="pb-num" id="cBulan">00</span>
                        <span class="pb-label">Bulan</span>
                    </div>
                    <span class="pb-sep">:</span>
                    <div class="pb-unit">
                        <span class="pb-num" id="cHari">00</span>
                        <span class="pb-label">Hari</span>
                    </div>
                    <span class="pb-sep">:</span>
                    <div class="pb-unit">
                        <span class="pb-num" id="cJam">00</span>
                        <span class="pb-label">Jam</span>
                    </div>
                    <span class="pb-sep">:</span>
                    <div class="pb-unit">
                        <span class="pb-num" id="cMenit">00</span>
                        <span class="pb-label">Menit</span>
                    </div>
                    <span class="pb-sep">:</span>
                    <div class="pb-unit">
                        <span class="pb-num" id="cDetik">00</span>
                        <span class="pb-label">Detik</span>
                    </div>
                </div>
            </div>

            <div class="profil-text" data-aos data-aos-delay="200">
                <div class="section-label">Profil Kami</div>
                <h2 class="section-title">Masjid yang Tumbuh Bersama Komunitas</h2>
                <p>
                    Masjid Al Hijrah RW 052 Bekasi didirikan pada tahun 2025 sebagai wujud nyata dari semangat kebersamaan
                    dan keimanan warga RW 052. Berawal dari sebuah tanah wakaf yang sederhana, masjid ini tumbuh dan
                    berkembang seiring dengan kebutuhan spiritual dan sosial masyarakat sekitar.
                </p>
                <p>
                    Saat ini, Masjid Al Hijrah tidak hanya menjadi tempat ibadah, tetapi juga pusat kegiatan keagamaan,
                    pendidikan, dan sosial yang melibatkan lebih dari 50 jamaah aktif. Dengan dukungan pengurus yang
                    berdedikasi dan partisipasi warga yang tinggi, masjid ini terus berupaya memberikan manfaat maksimal
                    bagi komunitas RW 052 Bekasi.
                </p>
                <div class="profil-stats">
                    <div class="ps-item">
                        <div class="ps-num">50+</div>
                        <div class="ps-label">Jamaah Aktif</div>
                    </div>
                    <div class="ps-item">
                        <div class="ps-num">6+</div>
                        <div class="ps-label">Program Rutin</div>
                    </div>
                    <div class="ps-item">
                        <div class="ps-num">3+</div>
                        <div class="ps-label">Pengurus Aktif</div>
                    </div>
                    <div class="ps-item">
                        <div class="ps-num year">00</div>
                        <div class="ps-label ">Tahun Pengabdian</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Visi & Misi ── --}}
    <div class="section-shell">
        <div class="visi-misi-wrap" data-aos>
            <div class="vm-block">
                <div class="vm-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
                <h3>Visi</h3>
                <p>
                    Menjadi pusat ibadah dan kegiatan keagamaan yang inklusif, harmonis, dan berdaya guna bagi seluruh
                    warga RW 052 Bekasi, serta menjadi teladan dalam pengelolaan masjid yang profesional dan transparan.
                </p>
            </div>
            <div class="visi-misi-divider"></div>
            <div class="vm-block">
                <div class="vm-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <polyline points="9 11 12 14 22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                </div>
                <h3>Misi</h3>
                <ul>
                    <li>
                        Menyelenggarakan ibadah yang khusyuk dan teratur sesuai dengan tuntunan Islam
                    </li>
                    <li>
                        Menyediakan program pendidikan dan pengajian untuk meningkatkan pemahaman agama bagi semua
                        kalangan usia
                    </li>
                    <li>
                        Melaksanakan kegiatan sosial dan pemberdayaan masyarakat untuk membantu yang membutuhkan
                    </li>
                    <li>
                        Membangun dan memelihara hubungan yang harmonis dengan seluruh warga RW 052 Bekasi dan
                        stakeholder terkait
                    </li>
                    <li>
                        Mengelola masjid dengan prinsip transparansi, akuntabilitas, dan profesionalisme untuk
                        memastikan keberlanjutan dan manfaat maksimal bagi komunitas
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Nilai-nilai ── --}}
    <div style="background:var(--white); padding:80px 0;">
        <div class="section-sm">
            <div style="text-align:center; margin-bottom:48px;" data-aos>
                <div class="section-label" style="margin:0 auto 16px;">Nilai Kami</div>
                <h2 class="section-title">Pilar yang Kami Junjung</h2>
            </div>
            <div class="nilai-grid">
                @foreach ([['🕌', '#e6f4f0', 'Ibadah', 'Menjaga kualitas ibadah dan ketaqwaan sebagai pondasi utama seluruh kegiatan masjid.'], ['🤝', '#fff7e6', 'Kebersamaan', 'Membangun ikatan persaudaraan yang kuat di antara seluruh warga dan jamaah masjid.'], ['📚', '#eff6ff', 'Ilmu', 'Terus menghadirkan kajian dan pendidikan Islam yang berkualitas untuk semua kalangan usia.'], ['💚', '#f0faf6', 'Kepedulian', 'Aktif dalam kegiatan sosial dan pemberdayaan masyarakat yang membutuhkan.'], ['✨', '#f5f3ff', 'Amanah', 'Mengelola seluruh sumber daya masjid dengan transparan, jujur, dan bertanggung jawab.'], ['🌿', '#fdf3e3', 'Keberlanjutan', 'Merencanakan dan menjalankan program jangka panjang untuk kemakmuran masjid.']] as $i => [$icon, $bg, $title, $desc])
                    <div class="nilai-card" data-aos data-aos-delay="{{ ($i % 3) * 100 }}">
                        <div class="nilai-icon" style="background:{{ $bg }}">{{ $icon }}</div>
                        <h4>{{ $title }}</h4>
                        <p>{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Pengurus ── --}}
    <div class="section team-section">
        <div style="text-align:center; margin-bottom:48px;" data-aos>
            <div class="section-label" style="margin:0 auto 16px;">Tim Kami</div>
            <h2 class="section-title">Pengurus Masjid Al Hijrah</h2>
            <p class="section-desc" style="margin:0 auto">Orang-orang berdedikasi yang mengelola masjid dengan penuh
                amanah.
            </p>
        </div>
        <div class="pengurus-grid">
            @foreach ([['Abdul Hasyim', 'PLT Ketua DKM', 'AH', '#1F7A63'], ['Faizal Rohman', 'Sekretaris', 'FR', '#145A4A'], ['Samsuli Mawardi', 'Bendahara', 'SM', '#3b82f6']] as $i => [$name, $jabatan, $inisial, $color])
                <div class="pengurus-card" data-aos data-aos-delay="{{ ($i % 4) * 100 }}">
                    <div class="pg-avatar" style="background:{{ $color }}">{{ $inisial }}</div>
                    <div class="pg-name">{{ $name }}</div>
                    <div class="pg-jabatan">{{ $jabatan }}</div>
                    <div class="pg-jabatan-badge">Pengurus Aktif</div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Sejarah ── --}}
    <div style="background:var(--white); padding:80px 0;">
        <div class="section-sm">
            <div class="sejarah-layout">
                <div data-aos>
                    <div class="section-label">Perjalanan Kami</div>
                    <h2 class="section-title">Sejarah Singkat Masjid</h2>
                    <p
                        style="font-size:15px;color:var(--muted);line-height:1.8;font-family:'Plus Jakarta Sans',sans-serif;margin-top:16px">
                        Dari sebuah musola kecil hingga menjadi masjid yang megah dan aktif — perjalanan panjang yang penuh
                        berkah dan kebersamaan warga RW 052 Bekasi.
                    </p>
                </div>
                <div data-aos data-aos-delay="200">
                    <div class="timeline">
                        @foreach ([
            [
                '2022',
                'Kepengurusan DKM',
                '
                                Masjid Al Hijrah berdiri di lahan fasos-fasum di lingkungan RW 052 Kelurahan Bahagia. Jl. Danau Marakash RT 03/052. . Sebelum berdiri Masjid, masyarakat melaksanakan Ibadah harian di Musholla Al Hijrah yang letakkanya di RT 01 RW 052  Kelurahan Bahagia. Status Musholla adalah meminjam dari Developer dan Pengelola Pasar, karena Musholla tersebut berdiri di zona komersil. Tahun 2022 dibentuk kepengurusan DKM guna memberikan lebih banyak kebermanfaatan dari sisi pelayanan ibadah umat muslim.
    Seiring berjalannya waktu, jamaah sholat semakin banyak sehingga daya tampung musholla sudah tidak memadai, sehingga di awal tahun 2025, pengurus DKM, Warga RW 052, dan Perangkat RT RW menyepakati untuk mengajukan perizinan penggunaan tanah fasos-fasum yang ada untuk didirikan Masjid Al Hijrah.',
            ],
            ['2025', 'Peletakan batu', "Peletakan batu pertama pembangungan Masjid Al Hijrah dilaksanakan pada Hari Jum'at, 18 April 2025 pukul 08.25 WIB, Acara ini dihadiri oleh seluruh warga RW 052, perangkat RT RW, dan tokoh masyarakat setempat, menandai awal dari perjalanan baru bagi komunitas kami."],
            ['2025', 'Pembangunan Pertama', 'mulai pembangunan fisik Masjid 13 November 2025 dan diperkirakan selesai dalam waktu 3 bulan atau tepatnya pada bulan Februari 2026.'],
            ['2026', 'Selesai Pembangunan', "Masjid dapat digunakan untuk Ibadah mulai tanggal 2 Februari 2026 / 15 Sya'ban 1447 H."]] as $tl)
                            <div class="tl-item">
                                <div class="tl-dot"></div>
                                <div class="tl-year">{{ $tl[0] }}</div>
                                <div class="tl-title">{{ $tl[1] }}</div>
                                <div class="tl-desc">{{ $tl[2] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/tentang.js') }}" defer></script>
@endpush
