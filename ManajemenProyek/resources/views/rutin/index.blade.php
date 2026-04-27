@extends('layouts.public')
@section('title', 'Jadwal Rutin')
@section('meta-desc', 'Daftar jadwal rutin Masjid Al Hijrah yang berlangsung setiap minggu.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/routine.css') }}">
@endpush

@section('content')
    <div class="page-hero" data-aos>
        <div class="page-hero-content">
            <div class="page-hero-eyebrow">Kegiatan Tetap</div>
            <h1>Jadwal Rutin Masjid</h1>
            <p>Halaman ini merangkum kegiatan tetap yang berlangsung secara berkala agar jamaah bisa lebih mudah mengingat agenda mingguan masjid.</p>
        </div>
    </div>

    <div class="section">
        <div class="routine-layout">
            <div class="routine-grid">
                @foreach ($routineSchedules as $routine)
                    <article class="routine-card" data-aos>
                        <div class="routine-card-top">
                            <span class="routine-dot" style="background: {{ $routine['color'] }}"></span>
                            <div>
                                <h3>{{ $routine['title'] }}</h3>
                                <span>{{ $routine['schedule'] }}</span>
                            </div>
                        </div>
                        <p>{{ $routine['description'] ?: 'Agenda rutin masjid yang diumumkan untuk jamaah secara terbuka.' }}</p>

                        @if ($settings->whatsapp_link)
                            <a href="{{ $settings->whatsapp_link }}?text={{ rawurlencode('Assalamualaikum admin, saya ingin diingatkan untuk kegiatan rutin: ' . $routine['title'] . '.') }}"
                                target="_blank" rel="noopener" class="routine-action">
                                Ingatkan saya via WhatsApp
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>

            <aside class="routine-side" data-aos data-aos-delay="100">
                <div class="routine-side-card">
                    <div class="section-label">Agenda Mendatang</div>
                    <h3>Kegiatan terdekat</h3>
                    <p>Selain jadwal rutin, Anda juga bisa membuka kegiatan mendatang yang sudah diinput admin ke sistem.</p>

                    <div class="routine-side-list">
                        @forelse ($upcomingKegiatan as $kegiatan)
                            <a href="{{ route('kegiatan.show', $kegiatan) }}" class="routine-side-item">
                                <strong>{{ $kegiatan->nama }}</strong>
                                <span>{{ $kegiatan->tanggal->translatedFormat('d M Y') }} • {{ $kegiatan->formatted_waktu ?: 'Waktu menyusul' }}</span>
                            </a>
                        @empty
                            <div class="routine-side-item">
                                <strong>Belum ada kegiatan mendatang</strong>
                                <span>Agenda baru akan muncul setelah admin menambahkannya.</span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
