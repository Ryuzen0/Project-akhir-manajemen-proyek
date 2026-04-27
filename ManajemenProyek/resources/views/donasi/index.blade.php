@extends('layouts.public')
@section('title', 'Donasi')
@section('meta-desc', 'Pilih program donasi masjid yang ingin didukung, kirim konfirmasi transaksi, dan pantau
    progresnya secara live.')

    @php($selectedProgram = $selectedProgram ?? $programs->first())
    @php($requestedProgramId = (int) old('program_id', $selectedProgram['id'] ?? 0))
    @php($requestedProgram = $programs->firstWhere('id', $requestedProgramId))
    @php($formProgram = $requestedProgram && ($requestedProgram['is_active'] ?? false) ? $requestedProgram : $selectedProgram)
    @php($selectedProgram = $formProgram ?? $selectedProgram)
    @php($hasActivePrograms = $programs->contains(fn($program) => $program['is_active']))
    @php($donationHasError = $errors->has('program_id') || $errors->has('nama_donatur') || $errors->has('email') || $errors->has('whatsapp') || $errors->has('amount') || $errors->has('catatan'))
    @php($successDonation = session('success_donation'))

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/donasi.css') }}">
    @endpush

@section('content')
    <div id="donasiPageData" hidden data-live-url="{{ route('donasi.live') }}" data-programs='@json($programs->values())'
        data-selected-program-id="{{ $formProgram['id'] ?? ($selectedProgram['id'] ?? '') }}"
        data-selected-nominal="{{ old('amount', '') }}" data-scroll-to-form="{{ $donationHasError ? '1' : '0' }}">
    </div>

    <div class="donasi-hero-wrap" data-aos>
        <div class="dh-text">
            <div class="eyebrow">Donasi Program Terarah</div>
            <h1>Pilih 1 dari 6 program yang paling ingin Anda dukung.</h1>
            <p>Setiap program punya target, nominal terkumpul, dan jumlah donatur sendiri. Setelah transfer, Anda juga bisa
                langsung mengirim konfirmasi transaksi dari halaman ini agar admin mudah memverifikasi dan progress program
                otomatis bertambah.</p>

            <div class="hero-stats">
                <div class="hero-stat">
                    <strong id="summaryPrograms">{{ $summary['program_count'] }}</strong>
                    <span>Total program tersedia</span>
                </div>
                <div class="hero-stat">
                    <strong id="summaryActive">{{ $summary['active_count'] }}</strong>
                    <span>Program berstatus aktif</span>
                </div>
                <div class="hero-stat">
                    <strong id="summaryCollected">{{ $summary['collected_total_format'] }}</strong>
                    <span>Akumulasi donasi terkumpul</span>
                </div>
            </div>

            <div class="live-note">Progress di-refresh otomatis setiap 10 detik dari data admin.</div>
        </div>

        <div class="selected-program-card" id="selectedProgramCard"
            style="--selected-accent: {{ $selectedProgram['accent_color'] ?? '#1F7A63' }}; --selected-bg: {{ $selectedProgram['card_color'] ?? '#e8f5f0' }};">
            <div class="selected-head">
                <span class="selected-chip">Program Terpilih</span>
                <span id="selectedStatus"
                    class="selected-status {{ $selectedProgram['is_active'] ?? true ? 'is-active' : 'is-paused' }}">
                    {{ $selectedProgram['status_label'] ?? 'Target aktif' }}
                </span>
            </div>

            <div class="selected-icon" id="selectedIcon">{{ $selectedProgram['icon'] ?? '💚' }}</div>
            <h2 id="selectedName">{{ $selectedProgram['name'] ?? 'Program Donasi' }}</h2>
            <p id="selectedDescription">{{ $selectedProgram['description'] ?? '-' }}</p>

            <div class="selected-amounts">
                <div>
                    <strong id="selectedCollected">{{ $selectedProgram['collected_format'] ?? 'Rp 0' }}</strong>
                    <span>terkumpul dari target <strong
                            id="selectedTarget">{{ $selectedProgram['target_format'] ?? 'Rp 0' }}</strong></span>
                </div>
                <div class="selected-percent" id="selectedPercent">{{ $selectedProgram['persen'] ?? 0 }}%</div>
            </div>

            <div class="selected-bar-track">
                <div class="selected-bar-fill" id="selectedBar" style="width: {{ $selectedProgram['persen'] ?? 0 }}%">
                </div>
            </div>

            <div class="selected-meta">
                <span id="selectedDonatur">{{ number_format($selectedProgram['donatur_count'] ?? 0, 0, ',', '.') }}
                    donatur</span>
                <span id="selectedSisa">Sisa {{ $selectedProgram['sisa_format'] ?? 'Rp 0' }}</span>
            </div>

            <div class="selected-helper">
                <strong>Keterangan transfer otomatis</strong>
                <span id="selectedTransferHint">
                    @if ($selectedProgram['is_active'] ?? false)
                        Gunakan keterangan: Donasi - {{ $selectedProgram['name'] ?? 'Program Donasi' }}
                    @elseif ($hasActivePrograms)
                        Program ini sedang ditutup admin dan tidak bisa dipilih untuk donasi baru.
                    @else
                        Saat ini semua program donasi sedang ditutup sementara oleh admin.
                    @endif
                </span>
            </div>
        </div>
    </div>

    <div class="section">
        @if (session('success_donation'))
            <div class="banner-success" data-aos id="donasi-form">
                <svg class="banner-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
                <div class="banner-success-copy">
                    @if (is_array($successDonation))
                        <p>{{ $successDonation['message'] ?? 'Konfirmasi donasi berhasil dikirim.' }}</p>
                        @if (!empty($successDonation['code']))
                            <div class="banner-success-code-wrap">
                                <span>Kode transaksi Anda</span>
                                <div class="banner-success-code-row">
                                    <strong class="banner-success-code">{{ $successDonation['code'] }}</strong>
                                    <button type="button" class="banner-success-copy-button"
                                        data-copy-transaction-code="{{ $successDonation['code'] }}">
                                        Salin kode
                                    </button>
                                </div>
                            </div>
                        @endif
                        <p>{{ $successDonation['note'] ?? 'Simpan kode ini untuk keperluan pengecekan status donasi.' }}</p>
                        <a href="{{ route('donasi.status', ['kode' => $successDonation['code'] ?? null]) }}"
                            class="banner-success-link">
                            Cek status donasi
                        </a>
                    @else
                        <p>{{ $successDonation }}</p>
                    @endif
                </div>
            </div>
        @endif

        @if ($donationHasError)
            <div class="banner-error" data-aos id="donasi-form">
                <svg class="banner-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <div>Form konfirmasi donasi belum lengkap. Silakan cek kolom yang ditandai lalu kirim ulang.</div>
            </div>
        @endif

        <div class="donasi-block" data-aos>
            <div class="section-label">Pilih Program</div>
            <h2 class="section-title section-title-tight">Pilih Program yang Ingin Didukung</h2>
            <p class="section-desc section-desc-spaced">Klik salah satu kartu di bawah untuk menjadikan program
                tersebut sebagai tujuan donasi Anda. Detail ringkasan di atas dan form konfirmasi di bawah akan langsung
                menyesuaikan program yang dipilih. Program yang ditutup admin tetap ditampilkan untuk transparansi, tetapi
                tidak bisa dipilih sampai dibuka kembali.</p>

            <div class="program-grid" id="programGrid">
                @foreach ($programs as $program)
                    <button type="button"
                        class="prog-card {{ ($selectedProgram['id'] ?? null) === $program['id'] ? 'selected' : '' }} {{ $program['is_active'] ? '' : 'inactive' }}"
                        data-program-card data-program-id="{{ $program['id'] }}"
                        title="{{ $program['is_active'] ? 'Pilih program ini' : 'Program ini sedang ditutup oleh admin' }}"
                        {{ $program['is_active'] ? '' : 'disabled aria-disabled=true' }}>
                        <div class="prog-card-top">
                            <div class="prog-top-row">
                                <div class="prog-icon" data-field="icon" style="background: {{ $program['card_color'] }}">
                                    {{ $program['icon'] }}
                                </div>
                                <span class="prog-status" data-field="status">{{ $program['status_label'] }}</span>
                            </div>
                            <h4 data-field="name">{{ $program['name'] }}</h4>
                            <p data-field="description">{{ $program['description'] }}</p>
                        </div>
                        <div class="prog-card-bot">
                            <div class="prog-bar-sm">
                                <div class="prog-bar-sm-fill" data-field="bar"
                                    style="width: {{ $program['persen'] }}%; background: {{ $program['accent_color'] }}">
                                </div>
                            </div>
                            <div class="prog-pct">
                                <span data-field="percent">Terkumpul {{ $program['persen'] }}%</span>
                                <span data-field="meta">{{ $program['collected_format'] }} /
                                    {{ $program['target_format'] }}</span>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="donasi-block-lg" data-aos>
            <div class="section-label">Transfer Donasi</div>
            <h2 class="section-title section-title-tight">Rekening Resmi Masjid</h2>
            <p class="section-desc section-desc-deep">Setelah menentukan program, silakan pilih rekening yang
                paling nyaman untuk Anda gunakan. Jangan lupa gunakan keterangan transfer sesuai program yang dipilih.</p>

            <div class="rekening-grid">
                @foreach ([['BSI', '7309800251', 'Masjid Al Hijrah', '#e8f5f0', '#1F7A63', 'Bank Syariah Indonesia - Rekening utama donasi']] as [$bank, $norek, $atasnama, $bg, $color, $note])
                    <div class="rek-card" data-aos>
                        <div class="rek-bank-logo" style="background: {{ $bg }}; color: {{ $color }}">
                            {{ $bank }}
                        </div>
                        <div class="rek-bank-name">{{ $note }}</div>
                        <div class="rek-account-name">{{ $atasnama }}</div>
                        <div class="rek-number-wrap">
                            <span class="rek-number">{{ chunk_split($norek, 4, ' ') }}</span>
                            <button class="copy-btn" type="button" data-copy-rek="{{ $norek }}">
                                Salin
                            </button>
                        </div>
                        <div class="rek-note">Atas nama {{ $atasnama }}</div>
                    </div>
                @endforeach
            </div>

            <div class="payment-support-grid">
                <div class="payment-support-card">
                    <div class="payment-support-head">
                        <div>
                            <span class="section-label">Lacak Donasi</span>
                            <h3>Cek status donasi Anda</h3>
                        </div>
                        <a href="{{ route('donasi.status') }}" class="mini-action-link">Buka halaman status</a>
                    </div>
                    <p>Setelah mengirim form, simpan kode transaksi Anda. Kode itu bisa dipakai untuk melihat apakah donasi
                        masih menunggu verifikasi, sudah diverifikasi, atau ditolak admin.</p>
                </div>

                <div class="payment-support-card">
                    <div class="payment-support-head">
                        <div>
                            <span class="section-label">Transparansi</span>
                            <h3>Lihat laporan donasi</h3>
                        </div>
                        <a href="{{ route('donasi.report') }}" class="mini-action-link">Buka laporan publik</a>
                    </div>
                    <p>Website juga menampilkan ringkasan progress tiap program dan transaksi donasi terverifikasi terbaru
                        agar jamaah bisa melihat perkembangan dengan lebih terbuka.</p>
                </div>
            </div>

            @if ($settings->qris_url)
                <div class="qris-card" data-aos>
                    <div class="qris-copy">
                        <div class="section-label">QRIS Resmi</div>
                        <h3>{{ $settings->qris_title ?: 'Donasi cepat via QRIS' }}</h3>
                        <p>{{ $settings->qris_note ?: 'Scan QRIS resmi masjid dari aplikasi e-wallet atau mobile banking Anda, lalu lanjutkan konfirmasi donasi agar admin mudah memverifikasinya.' }}
                        </p>
                        <div class="qris-note">
                            Gunakan QRIS ini hanya untuk kebutuhan donasi resmi Masjid Al Hijrah.
                        </div>
                    </div>
                    <a href="{{ $settings->qris_url }}" class="qris-preview" target="_blank" rel="noopener">
                        <img src="{{ $settings->qris_url }}"
                            alt="{{ $settings->qris_title ?: 'QRIS Masjid Al Hijrah' }}">
                    </a>
                </div>
            @endif
        </div>

        <div class="info-grid" data-aos>
            <div class="nominal-section">
                <div class="nominal-title">Atur Nominal Donasi</div>
                <div class="nominal-sub">Pilih nominal cepat atau masukkan jumlah donasi Anda sendiri. Nilai ini akan
                    otomatis mengisi form konfirmasi transaksi.</div>

                <div class="nominal-grid">
                    @foreach ([10000, 25000, 50000, 100000, 250000, 500000, 1000000] as $nominal)
                        <button type="button" class="nominal-chip" data-nominal-chip data-value="{{ $nominal }}">
                            Rp {{ number_format($nominal, 0, ',', '.') }}
                        </button>
                    @endforeach
                </div>

                <div class="nominal-custom">
                    <input type="text" id="nominalCustom" placeholder="Atau masukkan nominal lain (Rp)">
                    <button type="button" class="btn-copy-all" id="copyNominalButton">
                        Salin Nominal
                    </button>
                </div>
            </div>

            <aside class="confirmation-panel">
                <h3>Format Konfirmasi Donasi</h3>
                <p>Bagian ini otomatis menyesuaikan program yang Anda pilih. Setelah transfer, Anda tinggal salin pesannya
                    lalu kirim ke admin masjid melalui WhatsApp, atau langsung isi form konfirmasi di bawah.</p>

                <div class="confirm-meta">
                    <div class="confirm-meta-item">
                        <strong>Program dipilih</strong>
                        <span id="confirmProgram">{{ $formProgram['name'] ?? 'Program Donasi' }}</span>
                    </div>
                    <div class="confirm-meta-item">
                        <strong>Nominal</strong>
                        <span
                            id="confirmNominal">{{ old('amount') ? \App\Models\DonasiSetting::formatRupiah((int) old('amount')) : 'Belum dipilih' }}</span>
                    </div>
                </div>

                <div class="confirm-message" id="confirmationMessage">
                    @if ($formProgram['is_active'] ?? false)
                        Assalamualaikum, saya telah berdonasi untuk program {{ $formProgram['name'] ?? 'Program Donasi' }}.
                        Nominal transfer akan saya konfirmasi setelah dipilih. Mohon dicatat, terima kasih.
                    @elseif ($hasActivePrograms)
                        Program {{ $formProgram['name'] ?? 'yang dipilih' }} sedang ditutup admin. Pilih program aktif lain
                        untuk membuat konfirmasi donasi baru.
                    @else
                        Saat ini belum ada program donasi yang aktif. Silakan tunggu sampai admin membuka kembali program
                        donasi.
                    @endif
                </div>

                <div class="confirm-actions">
                    <button type="button" class="btn-confirm" id="copyConfirmationButton"
                        {{ $formProgram['is_active'] ?? false ? '' : 'disabled' }}>
                        Salin Format Konfirmasi
                    </button>
                    <button type="button" class="btn-confirm secondary" id="copyTransferButton"
                        {{ $formProgram['is_active'] ?? false ? '' : 'disabled' }}>
                        Salin Keterangan Transfer
                    </button>
                </div>
            </aside>
        </div>

        <div class="transaction-grid" data-aos id="donasi-form">
            <div class="transaction-card">
                <h3>Kirim Konfirmasi Donasi</h3>
                <p>Form ini menyimpan transaksi ke sistem. Admin akan memverifikasi transfer Anda, lalu nominal
                    donasi otomatis ditambahkan ke progress program yang dipilih.</p>

                <div class="program-lock-note" id="programLockedNote"
                    {{ $formProgram['is_active'] ?? false ? 'hidden' : '' }}>
                    <svg class="banner-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M9 11V9a3 3 0 1 1 6 0v2" />
                        <rect x="8" y="11" width="8" height="6" rx="1.5" />
                    </svg>
                    <div>
                        {{ $hasActivePrograms
                            ? 'Program ini sedang ditutup admin. Silakan pilih program lain yang masih aktif untuk mengirim konfirmasi donasi.'
                            : 'Saat ini belum ada program donasi yang aktif. Silakan tunggu sampai admin membuka kembali program donasi.' }}
                    </div>
                </div>

                <div class="readonly-field">
                    <div>
                        <span>Program yang akan dikonfirmasi</span>
                        <strong id="transactionProgramLabel">{{ $formProgram['name'] ?? 'Program Donasi' }}</strong>
                    </div>
                    <div>
                        <span>Keterangan transfer</span>
                        <strong id="transactionTransferLabel">
                            {{ $formProgram['is_active'] ?? false ? 'Donasi - ' . ($formProgram['name'] ?? 'Program Donasi') : 'Program sedang ditutup' }}
                        </strong>
                    </div>
                </div>

                <form method="POST" action="{{ route('donasi.store') }}" id="donationForm"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="program_id" id="donationProgramId"
                        value="{{ $formProgram['is_active'] ?? false ? $formProgram['id'] ?? '' : '' }}">

                    <div class="transaction-form-grid">
                        <div class="transaction-form-group">
                            <label for="nama_donatur">Nama Donatur</label>
                            <input type="text" id="nama_donatur" name="nama_donatur"
                                value="{{ old('nama_donatur') }}" placeholder="Nama lengkap Anda">
                            @error('nama_donatur')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="transaction-form-group">
                            <label for="whatsapp">WhatsApp</label>
                            <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                                placeholder="08xx-xxxx-xxxx">
                            @error('whatsapp')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="transaction-form-group">
                            <label for="donation_email">Email</label>
                            <input type="email" id="donation_email" name="email" value="{{ old('email') }}"
                                placeholder="email@contoh.com">
                            @error('email')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="transaction-form-group">
                            <label for="donationAmount">Nominal Transfer</label>
                            <input type="number" id="donationAmount" name="amount" min="10000"
                                value="{{ old('amount') }}" placeholder="Contoh: 100000">
                            <small>Minimal Rp 10.000. Anda juga bisa memilih nominal cepat di bagian atas.</small>
                            @error('amount')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="transaction-form-group full">
                            <label for="catatan">Catatan Tambahan</label>
                            <textarea id="catatan" name="catatan" placeholder="Contoh: transfer via BSI atas nama Ahmad">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="transaction-form-group full">
                            <label for="bukti_transfer">Bukti Transfer</label>
                            <input type="file" id="bukti_transfer" name="bukti_transfer" accept="image/*">
                            <small>Opsional, tetapi sangat membantu admin saat verifikasi. Format JPG, PNG, atau WebP dengan
                                ukuran maksimal 3 MB.</small>
                            @error('bukti_transfer')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @error('program_id')
                        <div class="field-error field-error-block">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="btn-submit-transaction" id="submitDonationButton"
                        {{ $formProgram['is_active'] ?? false ? '' : 'disabled' }}>
                        Kirim Konfirmasi Transaksi
                    </button>
                </form>
            </div>

            <aside class="helper-card">
                <h3>Bagaimana Alurnya?</h3>
                <p>Setelah form dikirim, admin akan melihat transaksi Anda di panel donasi. Saat diverifikasi, progress
                    program langsung naik tanpa perlu update manual lagi.</p>

                <div class="helper-list">
                    <div class="helper-item">
                        <strong>1. Transfer sesuai program</strong>
                        <span>Pilih program lebih dulu, lalu gunakan keterangan transfer yang sudah disediakan agar admin
                            mudah mencocokkan transaksi.</span>
                    </div>
                    <div class="helper-item">
                        <strong>2. Kirim form sekali saja</strong>
                        <span>Setiap kiriman form akan tercatat sebagai 1 transaksi donasi yang menunggu verifikasi.</span>
                    </div>
                    <div class="helper-item">
                        <strong>3. Progress bertambah setelah verifikasi</strong>
                        <span>Nominal baru akan masuk ke progres publik setelah admin menekan tombol verifikasi di panel
                            admin.</span>
                    </div>
                </div>

                <div class="helper-highlight">
                    Tips: simpan bukti transfer dan kode transaksi Anda. Jika suatu saat admin perlu klarifikasi, data yang
                    Anda isi di form ini
                    akan jadi referensi untuk mencocokkan transaksi, dan kode transaksi bisa dipakai untuk mengecek status
                    donasi.
                </div>
            </aside>
        </div>

        @if ($recentVerifiedTransactions->count())
            <div class="recent-verified-panel" data-aos>
                <div class="section-label">Terverifikasi</div>
                <h2 class="section-title section-title-tight">Donasi yang Sudah Diverifikasi Terbaru</h2>
                <p class="section-desc section-desc-deep">Bagian ini membantu jamaah melihat bahwa konfirmasi donasi memang
                    diproses admin dan dicatat ke program yang sesuai.</p>

                <div class="recent-verified-grid">
                    @foreach ($recentVerifiedTransactions as $transaction)
                        <div class="verified-card">
                            <div class="verified-card-top">
                                <strong>{{ $transaction->program->program_nama ?? 'Program Donasi' }}</strong>
                                <span>{{ $transaction->status_label }}</span>
                            </div>
                            <div class="verified-amount">{{ $transaction->amount_format }}</div>
                            <p>{{ $transaction->nama_donatur }}</p>
                            <div class="verified-meta">
                                <span>{{ $transaction->transaction_code }}</span>
                                <span>{{ optional($transaction->verified_at)->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="donasi-steps-section" data-aos>
            <div class="donasi-steps-head">
                <div class="section-label centered-label">Alur Donasi</div>
                <h2 class="section-title">Mudah Hanya 4 Langkah</h2>
            </div>

            <div class="panduan-steps">
                @foreach ([['1', 'Pilih Program', 'Tentukan program donasi yang paling ingin Anda dukung.'], ['2', 'Tentukan Nominal', 'Pilih nominal cepat atau isi nominal sesuai kemampuan Anda.'], ['3', 'Transfer', 'Transfer ke rekening resmi masjid dengan keterangan program yang dipilih.'], ['4', 'Kirim Konfirmasi', 'Isi form konfirmasi di halaman ini atau kirim format pesan ke admin agar cepat diverifikasi.']] as $step)
                    <div class="ps-card" data-aos data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="ps-num">{{ $step[0] }}</div>
                        <h4>{{ $step[1] }}</h4>
                        <p>{{ $step[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="toast" id="toast"></div>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/donasi.js') }}" defer></script>
@endpush
