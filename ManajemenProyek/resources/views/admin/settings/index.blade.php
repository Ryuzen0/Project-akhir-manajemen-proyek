@extends('admin.layouts.app')
@section('title', 'Pengaturan Website')
@section('page-title', 'Pengaturan Website')

@php
    $faqRaw = collect($settings->faq_items_resolved)
        ->map(fn($item) => ($item['question'] ?? '') . ' || ' . ($item['answer'] ?? ''))
        ->implode(PHP_EOL);

    $routineRaw = collect($settings->routine_schedules_resolved)
        ->map(fn($item) => ($item['title'] ?? '') . ' || ' . ($item['schedule'] ?? '') . ' || ' . ($item['color'] ?? '#1F7A63') . ' || ' . ($item['description'] ?? ''))
        ->implode(PHP_EOL);
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/admin-settings.css') }}">
@endpush

@section('content')
    <div class="settings-hero">
        <span class="settings-chip">Pengaturan Global</span>
        <h3>Kelola pengumuman, QRIS, FAQ, dan jadwal rutin dari satu halaman.</h3>
        <p>Perubahan yang Anda simpan di sini akan langsung memengaruhi halaman beranda, donasi, FAQ, dan jadwal rutin publik.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="settings-form">
        @csrf
        @method('PATCH')

        <section class="settings-card">
            <div class="settings-head">
                <div>
                    <h4>Pengumuman Beranda</h4>
                    <p>Pengumuman ini akan tampil sebagai banner dinamis pada halaman welcome.</p>
                </div>
                <label class="toggle-wrap-inline">
                    <input type="checkbox" name="announcement_is_active" value="1" {{ old('announcement_is_active', $settings->announcement_is_active) ? 'checked' : '' }}>
                    <span>Aktifkan pengumuman</span>
                </label>
            </div>

            <div class="settings-grid">
                <div class="form-group">
                    <label class="form-label">Badge pengumuman</label>
                    <input type="text" name="announcement_badge" class="form-control"
                        value="{{ old('announcement_badge', $settings->announcement_badge) }}"
                        placeholder="Contoh: Info Jamaah">
                </div>
                <div class="form-group">
                    <label class="form-label">Judul pengumuman</label>
                    <input type="text" name="announcement_title" class="form-control"
                        value="{{ old('announcement_title', $settings->announcement_title) }}"
                        placeholder="Contoh: Kajian spesial akhir pekan dibuka">
                </div>
                <div class="form-group full">
                    <label class="form-label">Isi pengumuman</label>
                    <textarea name="announcement_text" class="form-control" rows="4"
                        placeholder="Isi pengumuman untuk jamaah...">{{ old('announcement_text', $settings->announcement_text) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Label tombol</label>
                    <input type="text" name="announcement_link_label" class="form-control"
                        value="{{ old('announcement_link_label', $settings->announcement_link_label) }}"
                        placeholder="Contoh: Lihat donasi">
                </div>
                <div class="form-group">
                    <label class="form-label">Link tombol</label>
                    <input type="text" name="announcement_link_url" class="form-control"
                        value="{{ old('announcement_link_url', $settings->announcement_link_url) }}"
                        placeholder="/donasi atau https://...">
                </div>
            </div>
        </section>

        <section class="settings-card">
            <div class="settings-head">
                <div>
                    <h4>Kontak Publik, WhatsApp, dan QRIS</h4>
                    <p>Dipakai untuk info kontak di website, tombol WhatsApp, email tujuan form kontak, dan pembayaran cepat via QRIS.</p>
                </div>
            </div>

            <div class="settings-grid">
                <div class="form-group">
                    <label class="form-label">Nama kontak / PIC</label>
                    <input type="text" name="contact_person_name" class="form-control"
                        value="{{ old('contact_person_name', $settings->contact_person_name ?: config('masjid.contact_person_name')) }}"
                        placeholder="Contoh: Rizky Kurniawan">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor WhatsApp admin</label>
                    <input type="text" name="whatsapp_number" class="form-control"
                        value="{{ old('whatsapp_number', $settings->whatsapp_number ?: config('masjid.whatsapp_number')) }}"
                        placeholder="0815-8232-202">
                </div>
                <div class="form-group">
                    <label class="form-label">Email kontak admin</label>
                    <input type="email" name="contact_email" class="form-control"
                        value="{{ old('contact_email', $settings->contact_email ?: config('masjid.contact_email')) }}"
                        placeholder="email@masjid.id">
                </div>
                <div class="form-group">
                    <label class="form-label">Judul QRIS</label>
                    <input type="text" name="qris_title" class="form-control"
                        value="{{ old('qris_title', $settings->qris_title) }}"
                        placeholder="Contoh: Donasi cepat via QRIS">
                </div>
                <div class="form-group full">
                    <label class="form-label">Catatan QRIS</label>
                    <textarea name="qris_note" class="form-control" rows="3"
                        placeholder="Catatan singkat untuk jamaah...">{{ old('qris_note', $settings->qris_note) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Upload gambar QRIS</label>
                    <input type="file" name="qris_image" class="form-control" accept="image/*">
                    @error('qris_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Aksi gambar saat ini</label>
                    <label class="checkbox-row">
                        <input type="checkbox" name="remove_qris_image" value="1">
                        <span>Hapus gambar QRIS yang sedang aktif</span>
                    </label>
                </div>
            </div>

            @if ($settings->qris_url)
                <div class="qris-preview">
                    <img src="{{ $settings->qris_url }}" alt="QRIS Masjid Al Hijrah">
                    <div>
                        <strong>Preview QRIS saat ini</strong>
                        <p>Gambar ini akan tampil di halaman donasi publik sebagai metode pembayaran cepat.</p>
                    </div>
                </div>
            @endif
        </section>

        <section class="settings-card">
            <div class="settings-head">
                <div>
                    <h4>FAQ Publik</h4>
                    <p>Tulis satu FAQ per baris dengan format: <code>Pertanyaan || Jawaban</code></p>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Daftar FAQ</label>
                <textarea name="faq_raw" class="form-control mono-area" rows="10"
                    placeholder="Bagaimana cara donasi? || Pilih program, transfer, lalu kirim konfirmasi.">{{ old('faq_raw', $faqRaw) }}</textarea>
            </div>
        </section>

        <section class="settings-card">
            <div class="settings-head">
                <div>
                    <h4>Jadwal Rutin Publik</h4>
                    <p>Tulis satu jadwal per baris dengan format: <code>Judul || Waktu || #Warna || Deskripsi</code></p>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Daftar jadwal rutin</label>
                <textarea name="routine_raw" class="form-control mono-area" rows="10"
                    placeholder="Sholat Jumat Berjamaah || Setiap Jumat • 12.00 - 13.00 || #1F7A63 || Kegiatan rutin Jumat.">{{ old('routine_raw', $routineRaw) }}</textarea>
            </div>
        </section>

        <div class="settings-actions">
            <button type="submit" class="btn btn-primary">Simpan Pengaturan Website</button>
        </div>
    </form>
@endsection
