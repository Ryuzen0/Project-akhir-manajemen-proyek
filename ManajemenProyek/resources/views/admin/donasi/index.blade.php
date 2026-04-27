@extends('admin.layouts.app')
@section('title', 'Kelola Donasi')
@section('page-title', 'Kelola Donasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/admin-donasi.css') }}">
@endpush

@section('content')

    <div class="summary-row">
        <div class="sum-card">
            <div class="sum-icon green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23" />
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                </svg></div>
            <div>
                <div class="sum-val">{{ $summary['collected_total_format'] }}</div>
                <div class="sum-label">Total Terkumpul</div>
            </div>
        </div>
        <div class="sum-card">
            <div class="sum-icon orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                </svg></div>
            <div>
                <div class="sum-val">{{ $summary['target_total_format'] }}</div>
                <div class="sum-label">Total Target</div>
            </div>
        </div>
        <div class="sum-card">
            <div class="sum-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg></div>
            <div>
                <div class="sum-val">{{ $summary['donatur_total'] }}</div>
                <div class="sum-label">Total Donatur</div>
            </div>
        </div>
        <div class="sum-card">
            <div class="sum-icon red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg></div>
            <div>
                <div class="sum-val">{{ $summary['pending_transactions'] }}</div>
                <div class="sum-label">Menunggu Verifikasi</div>
            </div>
        </div>
    </div>

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
        <h3 style="font-size:15px;font-weight:700;font-family:'Plus Jakarta Sans',sans-serif">
            Program Donasi
            <span style="font-size:12px;font-weight:500;color:var(--muted);margin-left:6px">{{ $summary['active_count'] }}
                aktif dari {{ $summary['program_count'] }}</span>
        </h3>
    </div>

    <div class="programs-grid">
        @foreach ($programs as $prog)
            <div class="prog-admin-card {{ !$prog->is_active ? 'inactive' : '' }}">
                <div class="pac-top">
                    <div class="pac-icon" style="background:{{ $prog->card_color ?? '#e8f5f0' }}">{{ $prog->icon ?? '💚' }}
                    </div>
                    <div class="pac-info">
                        <div class="pac-nama">{{ $prog->program_nama }}</div>
                        <div class="pac-desc">{{ $prog->program_deskripsi ?: '-' }}</div>
                    </div>
                    <div class="toggle-wrap">
                        <span class="toggle-label">{{ $prog->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        <form method="POST" action="{{ route('admin.donasi.toggle', $prog) }}" style="display:inline">
                            @csrf @method('PATCH')
                            <label class="toggle" title="{{ $prog->is_active ? 'Nonaktifkan' : 'Aktifkan' }} program ini">
                                <input type="checkbox" {{ $prog->is_active ? 'checked' : '' }} data-auto-submit-form>
                                <span class="toggle-slider"></span>
                            </label>
                        </form>
                    </div>
                </div>

                <div class="pac-progress">
                    <div class="pac-prog-nums">
                        <div>
                            <div class="pac-collected">{{ $prog->collected_format }}</div>
                            <div class="pac-target">dari {{ $prog->target_format }}</div>
                        </div>
                        <div class="pac-pct">{{ $prog->persen }}%</div>
                    </div>
                    <div class="pac-bar-track">
                        <div class="pac-bar-fill" style="width:{{ $prog->persen }}%"></div>
                    </div>
                    <div class="pac-meta">
                        <span>{{ number_format($prog->donatur_count, 0, ',', '.') }} donatur</span>
                        <span>Sisa {{ $prog->sisa_format }}</span>
                    </div>
                </div>

                <div class="pac-footer">
                    @if (!$prog->is_active)
                        <span style="font-size:11px;color:var(--muted);margin-right:auto;align-self:center">
                            Terkunci untuk donatur
                        </span>
                    @endif
                    <button class="btn btn-sm btn-outline" type="button" data-open-edit-modal="{{ $prog->id }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                        Edit
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    @if ($pendingTransactions->count())
        <div class="pending-section">
            <div class="pending-title">
                Transaksi Menunggu Verifikasi
                <span class="pending-badge">{{ $pendingTransactions->count() }}</span>
            </div>
            <div class="trans-table-wrap">
                <table class="trans-table">
                    <thead>
                        <tr>
                            <th>Donatur</th>
                            <th>Program</th>
                            <th>Kode</th>
                            <th>Nominal</th>
                            <th>Bukti Transfer</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingTransactions as $tx)
                            <tr>
                                <td data-label="Donatur">
                                    <div class="tx-donatur-name">{{ $tx->nama_donatur }}</div>
                                    <div class="tx-donatur-sub">{{ $tx->email }}</div>
                                    <div class="tx-donatur-sub">{{ $tx->whatsapp }}</div>
                                </td>
                                <td data-label="Program"><span class="tx-program-name">{{ $tx->program->program_nama ?? '-' }}</span></td>
                                <td data-label="Kode"><span class="tx-code">{{ $tx->transaction_code }}</span></td>
                                <td data-label="Nominal"><strong>{{ $tx->amount_format }}</strong></td>
                                <td data-label="Bukti Transfer">
                                    @if ($tx->proof_url)
                                        <a href="{{ $tx->proof_url }}" class="proof-thumb-link" target="_blank"
                                            rel="noopener" title="Buka bukti transfer">
                                            <img src="{{ $tx->proof_url }}"
                                                alt="Bukti transfer {{ $tx->nama_donatur }}"
                                                class="proof-thumb-image">
                                            <span class="proof-thumb-label">Lihat gambar</span>
                                        </a>
                                    @else
                                        <div class="proof-thumb-empty">
                                            <span>Belum ada</span>
                                            <small>Donatur tidak mengunggah bukti</small>
                                        </div>
                                    @endif
                                </td>
                                <td data-label="Waktu"><span
                                        style="font-size:12px;color:var(--muted)">{{ $tx->created_at->diffForHumans() }}</span>
                                </td>
                                <td data-label="Aksi">
                                    <div class="tx-action-row">
                                        <form method="POST" action="{{ route('admin.donasi.verify', $tx) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="action-btn verify">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                                Verifikasi
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.donasi.reject', $tx) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="action-btn reject">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <line x1="18" y1="6" x2="6" y2="18" />
                                                    <line x1="6" y1="6" x2="18" y2="18" />
                                                </svg>
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($recentTransactions->count())
        <div>
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px;font-family:'Plus Jakarta Sans',sans-serif">
                Transaksi Terbaru</h3>
            <div class="trans-table-wrap">
                <table class="trans-table">
                    <thead>
                        <tr>
                            <th>Donatur</th>
                            <th>Program</th>
                            <th>Kode</th>
                            <th>Nominal</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentTransactions as $tx)
                            <tr>
                                <td data-label="Donatur">
                                    <div class="tx-donatur-name">{{ $tx->nama_donatur }}</div>
                                    <div class="tx-donatur-sub">{{ $tx->whatsapp }}</div>
                                </td>
                                <td data-label="Program"><span class="tx-program-name">{{ $tx->program->program_nama ?? '-' }}</span></td>
                                <td data-label="Kode"><span class="tx-code">{{ $tx->transaction_code }}</span></td>
                                <td data-label="Nominal"><strong>{{ $tx->amount_format }}</strong></td>
                                <td data-label="Bukti">
                                    @if ($tx->proof_url)
                                        <a href="{{ $tx->proof_url }}" class="proof-inline-link" target="_blank"
                                            rel="noopener">
                                            Buka bukti
                                        </a>
                                    @else
                                        <span class="proof-inline-empty">Tidak ada</span>
                                    @endif
                                </td>
                                <td data-label="Status"><span class="trans-status ts-{{ $tx->status }}">{{ $tx->status_label }}</span></td>
                                <td data-label="Waktu"><span
                                        style="font-size:12px;color:var(--muted)">{{ $tx->created_at->diffForHumans() }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @foreach ($programs as $prog)
        <div class="modal-backdrop" id="modal-prog-{{ $prog->id }}">
            <div class="modal">
                <div class="modal-header">
                    <div style="font-size:20px">{{ $prog->icon }}</div>
                    <h3>Edit: {{ $prog->program_nama }}</h3>
                    <button class="modal-close" type="button" data-close-modal="modal-prog-{{ $prog->id }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.donasi.update', $prog) }}"
                    id="form-prog-{{ $prog->id }}">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="modal-preview" id="prev-{{ $prog->id }}">
                            <div class="mp-inner">
                                <div class="mp-label" id="mpLabel-{{ $prog->id }}">{{ $prog->program_nama }}</div>
                                <div class="mp-nums">
                                    <div>
                                        <div class="mp-col" id="mpColl-{{ $prog->id }}">
                                            {{ $prog->collected_format }}</div>
                                        <div class="mp-sub">dari <span
                                                id="mpTarget-{{ $prog->id }}">{{ $prog->target_format }}</span></div>
                                    </div>
                                    <div class="mp-pct" id="mpPct-{{ $prog->id }}">{{ $prog->persen }}%</div>
                                </div>
                                <div class="mp-track">
                                    <div class="mp-fill" id="mpBar-{{ $prog->id }}"
                                        style="width:{{ $prog->persen }}%"></div>
                                </div>
                                <div class="mp-meta">
                                    <span
                                        id="mpDon-{{ $prog->id }}">{{ number_format($prog->donatur_count, 0, ',', '.') }}
                                        donatur</span>
                                    <span>Sisa <span
                                            id="mpSisa-{{ $prog->id }}">{{ $prog->sisa_format }}</span></span>
                                </div>
                            </div>
                        </div>

                        <div class="persen-live">
                            <div>
                                <div class="pl-num" id="plNum-{{ $prog->id }}">{{ $prog->persen }}%</div>
                                <div class="pl-label">Tercapai</div>
                            </div>
                            <div class="pl-track">
                                <div class="pl-sub">Persentase dihitung otomatis</div>
                                <div class="pl-bar">
                                    <div class="pl-fill" id="plFill-{{ $prog->id }}"
                                        style="width:{{ $prog->persen }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nama Program</label>
                            <input type="text" name="program_nama" class="form-control"
                                value="{{ $prog->program_nama }}" data-sync-label="{{ $prog->id }}">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Ikon (emoji)</label>
                                <input type="text" name="icon" class="form-control" value="{{ $prog->icon }}"
                                    maxlength="8" placeholder="💚">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Urutan Tampil</label>
                                <input type="number" name="sort_order" class="form-control"
                                    value="{{ $prog->sort_order }}" min="1" max="99">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="program_deskripsi" class="form-control" rows="2">{{ $prog->program_deskripsi }}</textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Target (Rp)</label>
                                <input type="number" name="target_amount" class="form-control"
                                    value="{{ $prog->target_amount }}" min="1000" step="1000"
                                    data-update-prog="{{ $prog->id }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Terkumpul (Rp)</label>
                                <input type="number" name="collected_amount" class="form-control"
                                    value="{{ $prog->collected_amount }}" min="0" step="1000"
                                    data-update-prog="{{ $prog->id }}">
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Jumlah Donatur</label>
                            <input type="number" name="donatur_count" class="form-control"
                                value="{{ $prog->donatur_count }}" min="0" data-sync-donatur="{{ $prog->id }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline"
                            data-close-modal="modal-prog-{{ $prog->id }}">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

@endsection

@push('scripts')
    <script src="{{ asset('js/pages/admin-donasi.js') }}" defer></script>
@endpush
