@extends('layouts.public')
@section('title', 'Hubungi Kami')
@section('meta-desc', 'Hubungi Masjid Al Hijrah RW 052 Bekasi — alamat, nomor telepon, dan formulir pesan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/contact.css') }}">
@endpush

@section('content')

    {{-- Hero --}}
    <div class="page-hero" data-aos>
        <div class="page-hero-content">
            <div class="page-hero-eyebrow">📬 Hubungi Kami</div>
            <h1>Kami Siap Membantu Anda</h1>
            <p>Ada pertanyaan, masukan, atau ingin berpartisipasi dalam kegiatan masjid? Jangan ragu untuk menghubungi kami.
            </p>
        </div>
    </div>

    <div class="section">
        <div class="kontak-layout">

            {{-- Kolom kiri: info + jam ── --}}
            <div>
                <div data-aos>
                    <div class="section-label">Informasi Kontak</div>
                    <h2 class="section-title" style="margin-bottom:24px">Temukan Kami</h2>
                </div>

                <div class="info-cards">
                    <div class="info-card" data-aos>
                        <div class="info-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Alamat</div>
                            <div class="info-val">Jl. Masjid Al Hijrah RW 052</div>
                            <div class="info-sub">Jl. Marakash Square, Bahagia, Kec. Babelan, Kabupaten Bekasi, Jawa Barat
                                17610</div>
                        </div>
                    </div>
                    <div class="info-card" data-aos data-aos-delay="100">
                        <div class="info-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5" />
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5 19.79 19.79 0 0 1 1.58 4.92 2 2 0 0 1 3.55 2.7h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 10a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.5 17.3z" />
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Telepon / WhatsApp</div>
                            <div class="info-val">{{ $settings->whatsapp_number ?: config('masjid.whatsapp_number') }}</div>
                            <div class="info-sub">{{ $settings->contact_person_name ?: config('masjid.contact_person_name') }}</div>
                        </div>
                    </div>
                    <div class="info-card" data-aos data-aos-delay="200">
                        <div class="info-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Email</div>
                            <div class="info-val">{{ $settings->contact_email ?: config('masjid.contact_email') }}</div>
                            <div class="info-sub">Kami merespons dalam 1×24 jam</div>
                        </div>
                    </div>
                </div>

                {{-- Jam buka ── --}}
                <div class="jam-card" data-aos data-aos-delay="300">
                    <h4>🕐 Jam Operasional Sekretariat</h4>
                    <div class="jam-list">
                        @php $today = now()->dayOfWeek; @endphp
                        @foreach ([[1, 'Senin', '08.00 – 21.00'], [2, 'Selasa', '08.00 – 21.00'], [3, 'Rabu', '08.00 – 21.00'], [4, 'Kamis', '08.00 – 21.00'], [5, 'Jumat', '08.00 – 20.00'], [6, 'Sabtu', '08.00 – 18.00'], [0, 'Minggu', 'Tutup']] as [$dow, $hari, $jam])
                            @if ($dow == 5)
                                <hr class="jam-divider">
                            @endif
                            <div class="jam-item {{ $today == $dow ? 'aktif' : '' }}">
                                <span class="hari">{{ $hari }}{{ $today == $dow ? ' (Hari ini)' : '' }}</span>
                                <span class="waktu">{{ $jam }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Kolom kanan: form ── --}}
            <div data-aos data-aos-delay="100">
                <div class="form-card">
                    <div class="form-card-head">
                        <div class="fch-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                        </div>
                        <div>
                            <div class="fch-title">Kirim Pesan</div>
                            <div class="fch-sub">Kami akan membalas secepatnya</div>
                        </div>
                    </div>
                    <div class="form-card-body">
                        @if (session('success'))
                            <div class="success-banner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                                {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="error-banner">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                {{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.send') }}">
                            @csrf
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Nama Lengkap <span>*</span></label>
                                    <input type="text" name="nama"
                                        class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                                        value="{{ old('nama') }}" placeholder="Ahmad Fauzi">
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">No. WhatsApp</label>
                                    <input type="text" name="whatsapp" class="form-control"
                                        value="{{ old('whatsapp') }}" placeholder="08xx-xxxx-xxxx">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email <span>*</span></label>
                                <input type="email" name="email"
                                    class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                    value="{{ old('email') }}" placeholder="email@contoh.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Topik Pesan <span>*</span></label>
                                <select name="topik"
                                    class="form-control {{ $errors->has('topik') ? 'is-invalid' : '' }}">
                                    <option value="">— Pilih topik —</option>
                                    <option value="kegiatan" {{ old('topik') == 'kegiatan' ? 'selected' : '' }}>Informasi
                                        Kegiatan</option>
                                    <option value="donasi" {{ old('topik') == 'donasi' ? 'selected' : '' }}>Donasi & Infaq
                                    </option>
                                    <option value="fasilitas" {{ old('topik') == 'fasilitas' ? 'selected' : '' }}>
                                        Fasilitas
                                        Masjid</option>
                                    <option value="kerjasama" {{ old('topik') == 'kerjasama' ? 'selected' : '' }}>
                                        Kerjasama &
                                        Kemitraan</option>
                                    <option value="pengaduan" {{ old('topik') == 'pengaduan' ? 'selected' : '' }}>Saran &
                                        Pengaduan</option>
                                    <option value="lainnya" {{ old('topik') == 'lainnya' ? 'selected' : '' }}>Lainnya
                                    </option>
                                </select>
                                @error('topik')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Pesan <span>*</span></label>
                                <textarea name="pesan" class="form-control {{ $errors->has('pesan') ? 'is-invalid' : '' }}"
                                    placeholder="Tulis pesan Anda di sini...">{{ old('pesan') }}</textarea>
                                @error('pesan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn-submit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="22" y1="2" x2="11" y2="13" />
                                    <polygon points="22 2 15 22 11 13 2 9 22 2" />
                                </svg>
                                Kirim Pesan
                            </button>
                        </form>
                        <p style="font-size:12px;color:var(--muted);margin-top:14px;line-height:1.7">
                            Pesan dari form ini akan dikirim ke email <strong
                                style="color:var(--text)">{{ $settings->contact_email ?: config('masjid.contact_email') }}</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Peta ── --}}
    <div class="map-wrap" data-aos>
        <iframe class="map-frame"
            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d495.82683293737404!2d107.01438629946861!3d-6.182298778241782!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6989004dd5f159%3A0x3a32340f8f29d767!2sMasjid%20Al%20Hijrah!5e0!3m2!1sid!2sid!4v1776713061958!5m2!1sid!2sid"
            loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi Masjid Al Hijrah"></iframe>
        <div class="map-overlay">
            <span class="eyebrow">Lokasi Masjid</span>
            <strong>Masjid Al Hijrah RW 052</strong>
            <p>Jl. Bahagia, Kec. Babelan, Kabupaten Bekasi, Jawa Barat 17610</p>
            <a href="https://maps.app.goo.gl/ayZHqiyofek54bW66" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" style="width:14px;height:14px">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
                Buka di Google Maps
            </a>
        </div>
    </div>

    {{-- WhatsApp float ── --}}
    @if ($settings->whatsapp_link)
        <a href="{{ $settings->whatsapp_link }}?text={{ rawurlencode('Assalamualaikum, saya ingin bertanya tentang Masjid Al Hijrah') }}"
            target="_blank" class="wa-float" title="Chat WhatsApp">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                <path
                    d="M12 0C5.373 0 0 5.373 0 12c0 2.127.558 4.126 1.532 5.858L.073 23.486a.5.5 0 0 0 .617.617l5.608-1.476A11.953 11.953 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.792 9.792 0 0 1-5.068-1.408l-.363-.217-3.326.875.876-3.258-.237-.375A9.777 9.777 0 0 1 2.182 12C2.182 6.566 6.566 2.182 12 2.182S21.818 6.566 21.818 12 17.434 21.818 12 21.818z" />
            </svg>
        </a>
    @endif

@endsection
