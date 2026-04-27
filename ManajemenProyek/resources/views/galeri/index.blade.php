@extends('layouts.public')
@section('title', 'Galeri Kegiatan')
@section('meta-desc', 'Galeri foto dokumentasi kegiatan Masjid Al Hijrah yang diunggah oleh admin.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/gallery.css') }}">
@endpush

@section('content')
    <div class="page-hero" data-aos>
        <div class="page-hero-content">
            <div class="page-hero-eyebrow">Dokumentasi Publik</div>
            <h1>Galeri Kegiatan Masjid</h1>
            <p>Lihat foto-foto kegiatan yang telah didokumentasikan dan diunggah admin sebagai arsip resmi kegiatan Masjid Al Hijrah.</p>
        </div>
    </div>

    <div class="section">
        <div class="gallery-stats" data-aos>
            <div class="gallery-stat-card">
                <span>Total foto</span>
                <strong>{{ $galleryStats['total_photos'] }}</strong>
            </div>
            <div class="gallery-stat-card">
                <span>Kegiatan terdokumentasi</span>
                <strong>{{ $galleryStats['published_events'] }}</strong>
            </div>
            <div class="gallery-stat-card">
                <span>Kegiatan terlaksana dengan foto</span>
                <strong>{{ $galleryStats['done_events'] }}</strong>
            </div>
        </div>

        <form method="GET" action="{{ route('galeri') }}" class="gallery-filter" data-aos>
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama kegiatan...">
            <select name="tipe">
                <option value="">Semua Tipe</option>
                <option value="sholat" {{ request('tipe') === 'sholat' ? 'selected' : '' }}>Sholat & Ibadah</option>
                <option value="pengajian" {{ request('tipe') === 'pengajian' ? 'selected' : '' }}>Pengajian & Kajian</option>
                <option value="sosial" {{ request('tipe') === 'sosial' ? 'selected' : '' }}>Sosial</option>
                <option value="khusus" {{ request('tipe') === 'khusus' ? 'selected' : '' }}>Kegiatan Khusus</option>
            </select>
            <button type="submit">Terapkan Filter</button>
        </form>

        <div class="gallery-page-grid">
            @forelse ($photos as $photo)
                <a href="{{ $photo->url }}" class="gallery-page-item" target="_blank" rel="noopener" data-aos>
                    <img src="{{ $photo->url }}" alt="{{ $photo->caption ?: 'Dokumentasi kegiatan' }}">
                    <div class="gallery-page-caption">
                        <strong>{{ $photo->kegiatan->nama ?? 'Kegiatan Masjid' }}</strong>
                        <span>{{ $photo->caption ?: ($photo->kegiatan->deskripsi ? \Illuminate\Support\Str::limit($photo->kegiatan->deskripsi, 110) : 'Dokumentasi resmi kegiatan yang diunggah admin.') }}</span>
                    </div>
                </a>
            @empty
                <div class="gallery-empty">
                    <strong>Belum ada dokumentasi yang cocok</strong>
                    <p>Coba ubah kata kunci pencarian atau filter tipe kegiatan yang dipakai.</p>
                </div>
            @endforelse
        </div>

        @if ($photos->hasPages())
            <div class="gallery-pagination">{{ $photos->links() }}</div>
        @endif
    </div>
@endsection
