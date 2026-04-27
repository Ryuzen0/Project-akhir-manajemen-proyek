@extends('layouts.public')
@section('title', 'Laporan Donasi')
@section('meta-desc', 'Ringkasan progres program donasi dan transaksi yang sudah diverifikasi admin.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/donasi-report.css') }}">
@endpush

@section('content')
    <div class="page-hero" data-aos>
        <div class="page-hero-content">
            <div class="page-hero-eyebrow">Transparansi Donasi</div>
            <h1>Laporan dan Progress Donasi</h1>
            <p>Lihat perkembangan tiap program, total donasi yang terkumpul, dan transaksi yang sudah diverifikasi admin.</p>
        </div>
    </div>

    <div class="section">
        <div class="report-stat-grid" data-aos>
            <div class="report-stat-card">
                <span>Total program</span>
                <strong>{{ $summary['program_count'] }}</strong>
                <p>Program yang ditampilkan ke jamaah secara publik.</p>
            </div>
            <div class="report-stat-card">
                <span>Total terkumpul</span>
                <strong>{{ $summary['collected_total_format'] }}</strong>
                <p>Akumulasi progress seluruh program donasi yang ada.</p>
            </div>
            <div class="report-stat-card">
                <span>Donasi terverifikasi</span>
                <strong>{{ \App\Models\DonasiSetting::formatRupiah($verifiedTotal) }}</strong>
                <p>Nilai transaksi yang sudah dikonfirmasi oleh admin.</p>
            </div>
            <div class="report-stat-card">
                <span>Masih menunggu verifikasi</span>
                <strong>{{ number_format($pendingCount, 0, ',', '.') }}</strong>
                <p>Konfirmasi donasi yang sedang diproses admin.</p>
            </div>
        </div>

        <div class="report-program-grid" data-aos>
            @foreach ($programs as $program)
                <div class="report-program-card">
                    <div class="report-program-top">
                        <div class="report-icon" style="background: {{ $program->card_color }}">{{ $program->icon }}</div>
                        <div>
                            <strong>{{ $program->program_nama }}</strong>
                            <span>{{ $program->status_label }}</span>
                        </div>
                    </div>
                    <p>{{ $program->program_deskripsi }}</p>
                    <div class="report-amount-row">
                        <div>
                            <small>Terkumpul</small>
                            <strong>{{ $program->collected_format }}</strong>
                        </div>
                        <div>
                            <small>Target</small>
                            <strong>{{ $program->target_format }}</strong>
                        </div>
                    </div>
                    <div class="report-bar">
                        <div class="report-bar-fill" style="width: {{ $program->persen }}%; background: {{ $program->accent_color }}"></div>
                    </div>
                    <div class="report-meta">
                        <span>{{ $program->persen }}%</span>
                        <span>{{ number_format($program->donatur_count, 0, ',', '.') }} donatur</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="report-table-card" data-aos>
            <div class="section-label">Terverifikasi</div>
            <h2>Transaksi yang Sudah Diverifikasi</h2>
            <p class="report-copy">Daftar berikut membantu jamaah melihat bahwa konfirmasi donasi benar-benar diproses admin dan masuk ke sistem.</p>

            <div class="report-table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Program</th>
                            <th>Donatur</th>
                            <th>Nominal</th>
                            <th>Waktu Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($verifiedTransactions as $transaction)
                            <tr>
                                <td data-label="Kode">{{ $transaction->transaction_code }}</td>
                                <td data-label="Program">{{ $transaction->program->program_nama ?? 'Program Donasi' }}</td>
                                <td data-label="Donatur">{{ $transaction->nama_donatur }}</td>
                                <td data-label="Nominal">{{ $transaction->amount_format }}</td>
                                <td data-label="Waktu Verifikasi">{{ optional($transaction->verified_at)->translatedFormat('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="5">Belum ada transaksi terverifikasi yang bisa ditampilkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($verifiedTransactions->hasPages())
                <div class="report-pagination">{{ $verifiedTransactions->links() }}</div>
            @endif
        </div>
    </div>
@endsection
