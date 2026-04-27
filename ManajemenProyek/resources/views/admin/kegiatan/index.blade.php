@extends('admin.layouts.app')
@section('title', 'Kelola Kegiatan')
@section('page-title', 'Kelola Kegiatan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/admin-kegiatan-index.css') }}">
@endpush

@section('content')
<div id="adminKegiatanIndexConfig" hidden data-open-add-modal="{{ $errors->any() ? '1' : '0' }}"></div>

{{-- Stats --}}
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div><div class="stat-val">{{ $total }}</div><div class="stat-label">Total Kegiatan</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div><div class="stat-val">{{ $bulanIni }}</div><div class="stat-label">Bulan Ini</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div><div class="stat-val">{{ $terlaksana }}</div><div class="stat-label">Terlaksana</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <div>
            <div class="stat-val">{{ \App\Models\Kegiatans::where('status','cancelled')->count() }}</div>
            <div class="stat-label">Tidak Terlaksana</div>
        </div>
    </div>
</div>

{{-- Toolbar --}}
<form method="GET" action="{{ route('admin.kegiatan.index') }}">
<div class="toolbar">
    <div class="search-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kegiatan..." class="js-auto-submit">
    </div>
    <select name="tipe" class="filter-select js-auto-submit">
        <option value="">Semua Tipe</option>
        <option value="sholat"    {{ request('tipe')==='sholat'    ?'selected':'' }}>Sholat & Ibadah</option>
        <option value="pengajian" {{ request('tipe')==='pengajian' ?'selected':'' }}>Pengajian & Kajian</option>
        <option value="sosial"    {{ request('tipe')==='sosial'    ?'selected':'' }}>Sosial</option>
        <option value="khusus"    {{ request('tipe')==='khusus'    ?'selected':'' }}>Kegiatan Khusus</option>
    </select>
    <select name="status" class="filter-select js-auto-submit">
        <option value="">Semua Status</option>
        <option value="scheduled" {{ request('status')==='scheduled' ?'selected':'' }}>📅 Terjadwal</option>
        <option value="done"      {{ request('status')==='done'      ?'selected':'' }}>✅ Terlaksana</option>
        <option value="cancelled" {{ request('status')==='cancelled' ?'selected':'' }}>❌ Tidak Terlaksana</option>
    </select>
    <select name="bulan" class="filter-select js-auto-submit">
        <option value="">Semua Bulan</option>
        @foreach(range(1,12) as $m)
        <option value="{{ $m }}" {{ request('bulan')==$m ?'selected':'' }}>
            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
        </option>
        @endforeach
    </select>
    <div class="spacer"></div>
    @if(request()->hasAny(['cari','tipe','bulan','status']))
        <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-outline btn-sm">Reset</a>
    @endif
    <button type="button" class="btn btn-primary" data-open-modal="modalTambah">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Kegiatan
    </button>
</div>
</form>

{{-- Table --}}
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nama Kegiatan</th>
                <th>Tanggal</th>
                <th>Tipe</th>
                <th>Status</th>
                <th>Foto</th>
                <th class="col-aksi">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $item)
            <tr>
                <td data-label="Nama Kegiatan">
                    <div class="td-nama">{{ $item->nama }}</div>
                    @if($item->deskripsi)<div class="td-desc">{{ Str::limit($item->deskripsi, 55) }}</div>@endif
                </td>
                <td data-label="Tanggal">
                    <div>{{ $item->tanggal->translatedFormat('d M Y') }}</div>
                    <div style="font-size:11px;color:var(--muted)">
                        {{ $item->waktu ? \Carbon\Carbon::parse($item->waktu)->format('H:i') : '—' }}
                    </div>
                </td>
                <td data-label="Tipe"><span class="badge badge-{{ $item->tipe }}">{{ $item->tipe_label }}</span></td>
                <td data-label="Status">
                    <span class="status-pill sp-{{ $item->status }}">
                        <span class="dot"></span>{{ $item->status_label }}
                    </span>
                </td>
                <td data-label="Foto">
                    <div class="foto-count">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        {{ $item->fotos_count }}
                    </div>
                </td>
                <td data-label="Aksi">
                    <div class="td-actions">
                        <a href="{{ route('admin.kegiatan.edit', $item) }}" class="icon-btn edit" title="Edit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                        <button class="icon-btn del" title="Hapus"
                            data-delete-id="{{ $item->id }}" data-delete-name="{{ e($item->nama) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr class="empty-row"><td colspan="6">
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <h3>Belum ada kegiatan</h3>
                    <p>Klik "Tambah Kegiatan" untuk mulai menambahkan jadwal.</p>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
    @if($data->hasPages())
    <div class="pagination-wrap">
        <span>Menampilkan {{ $data->firstItem() }}–{{ $data->lastItem() }} dari {{ $data->total() }}</span>
        <div>{{ $data->links() }}</div>
    </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div class="modal-backdrop" id="modalTambah">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </div>
            <h3>Tambah Kegiatan Baru</h3>
            <button class="modal-close" data-close-modal="modalTambah">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.kegiatan.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Kegiatan <span class="required-mark">*</span></label>
                    <input type="text" name="nama" class="form-control {{ $errors->has('nama')?'is-invalid':'' }}"
                        value="{{ old('nama') }}" placeholder="contoh: Pengajian Ibu-Ibu">
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal <span class="required-mark">*</span></label>
                        <input type="date" name="tanggal" class="form-control {{ $errors->has('tanggal')?'is-invalid':'' }}"
                            value="{{ old('tanggal') }}">
                        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Waktu</label>
                        <input type="time" name="waktu" class="form-control" value="{{ old('waktu') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Tipe <span class="required-mark">*</span></label>
                    <div class="tipe-grid">
                        @foreach(['sholat'=>'Sholat & Ibadah','pengajian'=>'Pengajian & Kajian','sosial'=>'Sosial & Kemasyarakatan','khusus'=>'Kegiatan Khusus'] as $v=>$l)
                        <div class="tipe-opt">
                            <input type="radio" name="tipe" id="nt_{{ $v }}" value="{{ $v }}" {{ old('tipe')===$v?'checked':'' }}>
                            <label for="nt_{{ $v }}"><span class="dot dot-{{ $v }}"></span>{{ $l }}</label>
                        </div>
                        @endforeach
                    </div>
                    @error('tipe')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group form-group-last">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" placeholder="Informasi tambahan...">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-close-modal="modalTambah">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Hapus --}}
<div class="modal-backdrop" id="modalHapus">
    <div class="modal modal-sm">
        <div class="modal-header">
            <div class="modal-icon red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
            </div>
            <h3>Hapus Kegiatan?</h3>
            <button class="modal-close" data-close-modal="modalHapus">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <p class="delete-hint">
                Kegiatan <strong id="hapusNama" class="delete-name"></strong> beserta semua foto dokumentasinya akan dihapus permanen.
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" data-close-modal="modalHapus">Batal</button>
            <form id="hapusForm" method="POST">@csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/pages/admin-kegiatan-index.js') }}" defer></script>
@endpush
