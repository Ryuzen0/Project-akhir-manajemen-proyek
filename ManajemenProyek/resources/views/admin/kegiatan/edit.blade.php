@extends('admin.layouts.app')
@section('title', 'Edit Kegiatan')
@section('page-title', 'Edit Kegiatan')

@php($formWaktu = old('waktu', $kegiatan->form_waktu))
@php($fotoTersimpan = $kegiatan->fotos->count())
@php($showCatatan = in_array(old('status', $kegiatan->status), ['done', 'cancelled']))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/admin-kegiatan-edit.css') }}">
@endpush

@section('content')
<div id="adminKegiatanEditConfig" hidden data-initial-foto-count="{{ $fotoTersimpan }}"></div>
<div class="breadcrumb">
    <a href="{{ route('admin.kegiatan.index') }}">Kelola Kegiatan</a>
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="9 18 15 12 9 6" />
    </svg>
    <span>Edit: {{ $kegiatan->nama }}</span>
</div>

<form method="POST" action="{{ route('admin.kegiatan.update', $kegiatan) }}" enctype="multipart/form-data" id="editForm">
    @csrf
    @method('PUT')

    <div class="edit-layout">
        <div class="edit-card">
            <div class="edit-head">
                <div class="edit-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                    </svg>
                </div>
                <div>
                    <h3>Edit Kegiatan</h3>
                    <p>{{ $kegiatan->tanggal->translatedFormat('d F Y') }}</p>
                </div>
            </div>

            <div class="edit-body">
                <div class="section-block">
                    <div class="section-kicker">Informasi Utama</div>

                    <div class="form-group">
                        <label class="form-label">Nama Kegiatan <span class="required-mark">*</span></label>
                        <input type="text" name="nama" class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                            value="{{ old('nama', $kegiatan->nama) }}" placeholder="Contoh: Pengajian Ibu-Ibu">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Tanggal <span class="required-mark">*</span></label>
                            <input type="date" name="tanggal" class="form-control {{ $errors->has('tanggal') ? 'is-invalid' : '' }}"
                                value="{{ old('tanggal', $kegiatan->tanggal->format('Y-m-d')) }}">
                            @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Waktu</label>
                            <input type="time" name="waktu" class="form-control {{ $errors->has('waktu') ? 'is-invalid' : '' }}"
                                value="{{ $formWaktu }}">
                            @error('waktu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tipe Kegiatan <span class="required-mark">*</span></label>
                        <div class="tipe-grid">
                            @foreach (['sholat' => 'Sholat & Ibadah', 'pengajian' => 'Pengajian & Kajian', 'sosial' => 'Sosial & Kemasyarakatan', 'khusus' => 'Kegiatan Khusus'] as $value => $label)
                                <div class="tipe-opt">
                                    <input type="radio" name="tipe" id="tipe_{{ $value }}" value="{{ $value }}"
                                        {{ old('tipe', $kegiatan->tipe) === $value ? 'checked' : '' }}>
                                    <label for="tipe_{{ $value }}">
                                        <span class="dot dot-{{ $value }}"></span>{{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="section-block">
                    <div class="section-kicker">Pelaksanaan</div>

                    <div class="form-group">
                        <label class="form-label">Status Pelaksanaan <span class="required-mark">*</span></label>
                        <div class="status-grid">
                            <div class="status-opt">
                                <input type="radio" name="status" id="status_scheduled" value="scheduled"
                                    {{ old('status', $kegiatan->status) === 'scheduled' ? 'checked' : '' }}>
                                <label for="status_scheduled" class="scheduled">
                                    <span class="status-mark">J</span>
                                    <span>Terjadwal</span>
                                </label>
                            </div>
                            <div class="status-opt">
                                <input type="radio" name="status" id="status_done" value="done"
                                    {{ old('status', $kegiatan->status) === 'done' ? 'checked' : '' }}>
                                <label for="status_done" class="done">
                                    <span class="status-mark">OK</span>
                                    <span>Terlaksana</span>
                                </label>
                            </div>
                            <div class="status-opt">
                                <input type="radio" name="status" id="status_cancelled" value="cancelled"
                                    {{ old('status', $kegiatan->status) === 'cancelled' ? 'checked' : '' }}>
                                <label for="status_cancelled" class="cancelled">
                                    <span class="status-mark">X</span>
                                    <span>Tidak Terlaksana</span>
                                </label>
                            </div>
                        </div>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4"
                            placeholder="Tambahkan ringkasan kegiatan untuk jamaah...">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                    </div>

                    <div class="form-group {{ $showCatatan ? '' : 'is-hidden' }}" id="catatanWrap">
                        <label class="form-label">Catatan Pelaksanaan</label>
                        <textarea name="catatan_pelaksanaan" class="form-control" rows="3"
                            placeholder="Isi catatan singkat setelah kegiatan selesai atau dibatalkan...">{{ old('catatan_pelaksanaan', $kegiatan->catatan_pelaksanaan) }}</textarea>
                        @error('catatan_pelaksanaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="section-block">
                    <div class="section-kicker">Dokumentasi</div>
                    <div class="foto-title">
                        <span>Foto Kegiatan</span>
                        <span class="foto-count" id="fotoCount">{{ $fotoTersimpan }} foto</span>
                    </div>

                    @if ($fotoTersimpan)
                        <div class="foto-existing-grid">
                            @foreach ($kegiatan->fotos as $foto)
                                <div class="foto-item" id="fitem-{{ $foto->id }}">
                                    <img src="{{ Storage::url($foto->path) }}" alt="{{ $foto->caption ?: $kegiatan->nama }}">
                                    @if ($foto->caption)
                                        <div class="foto-caption">{{ $foto->caption }}</div>
                                    @endif
                                    <button type="button" class="foto-del"
                                        data-delete-foto="{{ $foto->id }}" title="Hapus foto ini">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18" />
                                            <line x1="6" y1="6" x2="18" y2="18" />
                                        </svg>
                                    </button>
                                    <input type="checkbox" name="hapus_foto[]" value="{{ $foto->id }}"
                                        id="del-{{ $foto->id }}" hidden>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="upload-zone" id="uploadZone">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <polyline points="21 15 16 10 5 21" />
                        </svg>
                        <p>Klik atau seret foto ke sini</p>
                        <span>JPG, PNG, atau WebP. Maksimal 3 MB per foto dan total 10 foto per kegiatan.</span>
                    </div>

                    <input type="file" id="fotoInput" name="fotos[]" multiple accept="image/*">
                    <div class="new-fotos-preview" id="newFotosPreview"></div>

                    @error('fotos.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @error('fotos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @error('captions.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="edit-foot">
                <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-outline">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12" />
                        <polyline points="12 19 5 12 12 5" />
                    </svg>
                    Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </div>

        <div class="side-panel">
            <div class="side-card">
                <h4>Ringkasan Kegiatan</h4>
                <div class="info-row">
                    <span class="label">Status saat ini</span>
                    <span class="status-badge {{ $kegiatan->status }}">{{ $kegiatan->status_label }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Tipe</span>
                    <span class="val"><span class="badge badge-{{ $kegiatan->tipe }}">{{ $kegiatan->tipe_label }}</span></span>
                </div>
                <div class="info-row">
                    <span class="label">Tanggal</span>
                    <span class="val">{{ $kegiatan->tanggal->translatedFormat('d M Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Waktu</span>
                    <span class="val">{{ $kegiatan->formatted_waktu ?: 'Belum ditentukan' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Foto tersimpan</span>
                    <span class="val">{{ $fotoTersimpan }} foto</span>
                </div>
            </div>

            <a href="{{ route('kegiatan.show', $kegiatan) }}" target="_blank" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
                Lihat Halaman Publik
            </a>

            <div class="side-card info-note">
                Status dan foto dokumentasi yang Anda simpan di halaman ini akan langsung memengaruhi tampilan publik
                pada halaman kegiatan.
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/admin-kegiatan-edit.js') }}" defer></script>
@endpush
