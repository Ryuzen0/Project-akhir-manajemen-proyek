@extends('layouts.public')
@section('title', 'FAQ')
@section('meta-desc', 'Pertanyaan yang sering ditanyakan jamaah tentang donasi, kegiatan, dan penggunaan website masjid.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/faq.css') }}">
@endpush

@section('content')
    <div class="page-hero" data-aos>
        <div class="page-hero-content">
            <div class="page-hero-eyebrow">FAQ</div>
            <h1>Pertanyaan yang Sering Ditanyakan</h1>
            <p>Berikut beberapa jawaban cepat untuk membantu jamaah memahami alur donasi, dokumentasi kegiatan, dan penggunaan website masjid.</p>
        </div>
    </div>

    <div class="section">
        <div class="faq-layout">
            <div class="faq-list">
                @foreach ($faqItems as $item)
                    <details class="faq-item" data-aos>
                        <summary>{{ $item['question'] }}</summary>
                        <div class="faq-answer">{{ $item['answer'] }}</div>
                    </details>
                @endforeach
            </div>

            <aside class="faq-side" data-aos data-aos-delay="100">
                <div class="faq-side-card">
                    <div class="section-label">Butuh bantuan</div>
                    <h3>Masih punya pertanyaan lain?</h3>
                    <p>Kalau belum menemukan jawaban yang dicari, Anda bisa menghubungi pengurus melalui halaman kontak atau WhatsApp admin.</p>
                    <div class="faq-side-actions">
                        <a href="{{ route('contact') }}" class="faq-action">Kirim pesan</a>
                        @if ($settings->whatsapp_link)
                            <a href="{{ $settings->whatsapp_link }}?text={{ rawurlencode('Assalamualaikum admin, saya ingin bertanya tentang website masjid.') }}"
                                target="_blank" rel="noopener" class="faq-action secondary">WhatsApp admin</a>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
