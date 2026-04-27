@extends('layouts.public')
@section('title', 'Status Donasi')
@section('meta-desc', 'Cek status verifikasi donasi menggunakan kode transaksi dan email donatur.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/donasi-status.css') }}">
@endpush

@section('content')
    <div class="page-hero" data-aos>
        <div class="page-hero-content">
            <div class="page-hero-eyebrow">Lacak Donasi</div>
            <h1>Cek Status Donasi Anda</h1>
            <p>Masukkan kode transaksi donasi untuk melihat apakah konfirmasi masih menunggu verifikasi, sudah diverifikasi, atau ditolak oleh admin.</p>
        </div>
    </div>

    <div class="section">
        <div class="status-layout">
            <div class="status-card" data-aos>
                <div class="section-label">Cek transaksi</div>
                <h2>Masukkan Kode Donasi</h2>
                <p class="status-copy">Kode transaksi didapat setelah Anda mengirim form konfirmasi donasi. Email bersifat opsional, tetapi dapat membantu pencocokan data.</p>

                <form method="GET" action="{{ route('donasi.status') }}" class="status-form">
                    <div class="form-group">
                        <label for="kode">Kode transaksi</label>
                        <input type="text" id="kode" name="kode" value="{{ request('kode') }}" placeholder="Contoh: DON-260427-ABC123">
                    </div>
                    <div class="form-group">
                        <label for="email">Email donatur</label>
                        <input type="email" id="email" name="email" value="{{ request('email') }}" placeholder="email@contoh.com">
                    </div>
                    <button type="submit" class="status-button">Cek Status Donasi</button>
                </form>

                @if ($statusLookupError)
                    <div class="status-alert danger">{{ $statusLookupError }}</div>
                @endif

                @if ($transaction)
                    <div class="status-result">
                        <div class="status-result-head">
                            <div>
                                <span class="result-label">Kode transaksi</span>
                                <strong>{{ $transaction->transaction_code }}</strong>
                            </div>
                            <span class="status-pill status-{{ $transaction->status }}">{{ $transaction->status_label }}</span>
                        </div>

                        <div class="result-grid">
                            <div class="result-item">
                                <span>Program</span>
                                <strong>{{ $transaction->program->program_nama ?? 'Program Donasi' }}</strong>
                            </div>
                            <div class="result-item">
                                <span>Nominal</span>
                                <strong>{{ $transaction->amount_format }}</strong>
                            </div>
                            <div class="result-item">
                                <span>Nama donatur</span>
                                <strong>{{ $transaction->nama_donatur }}</strong>
                            </div>
                            <div class="result-item">
                                <span>Dikirim pada</span>
                                <strong>{{ $transaction->created_at->translatedFormat('d F Y H:i') }}</strong>
                            </div>
                        </div>

                        @if ($transaction->proof_url)
                            <a href="{{ $transaction->proof_url }}" target="_blank" rel="noopener" class="proof-link">Lihat bukti transfer yang diunggah</a>
                        @endif
                    </div>
                @endif
            </div>

            <aside class="status-card soft" data-aos data-aos-delay="100">
                <div class="section-label">Bantuan cepat</div>
                <h3>Jika status belum berubah</h3>
                <p class="status-copy">Admin akan memproses konfirmasi satu per satu. Simpan kode transaksi Anda dan sertakan bukti transfer agar verifikasi bisa berlangsung lebih cepat.</p>

                <div class="status-tip-list">
                    <div class="status-tip">
                        <strong>Menunggu verifikasi</strong>
                        <span>Transaksi sudah masuk ke sistem dan sedang dicek admin.</span>
                    </div>
                    <div class="status-tip">
                        <strong>Terverifikasi</strong>
                        <span>Nominal sudah dimasukkan ke progress program donasi yang sesuai.</span>
                    </div>
                    <div class="status-tip">
                        <strong>Ditolak</strong>
                        <span>Data transaksi belum cocok. Anda bisa menghubungi admin untuk klarifikasi.</span>
                    </div>
                </div>

                @if ($settings->whatsapp_link)
                    <a href="{{ $settings->whatsapp_link }}?text={{ rawurlencode('Assalamualaikum admin, saya ingin menanyakan status donasi saya.') }}"
                        target="_blank" rel="noopener" class="whatsapp-action">
                        Hubungi admin via WhatsApp
                    </a>
                @endif
            </aside>
        </div>
    </div>
@endsection
