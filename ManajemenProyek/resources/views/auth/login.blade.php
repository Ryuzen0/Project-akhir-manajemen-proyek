<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Masjid Al Hijrah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/loader.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/auth-login.css') }}">
</head>
<body class="page-loading">
    @include('components.page-loader')
    <div class="auth-shell">
        <div class="auth-frame">
            <section class="brand-panel">
                <div class="brand-inner">
                    <span class="brand-pill">Portal Admin Masjid</span>

                    <div class="brand-logo" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 2L2 7v2h20V7L12 2zM4 11v7H2v2h20v-2h-2v-7h-2v7h-4v-7h-2v7H8v-7H4z" />
                        </svg>
                    </div>

                    <h2 class="brand-title">Kelola kegiatan masjid dengan tampilan yang lebih mudah.</h2>
                    <p class="brand-copy">
                        Satu panel untuk memperbarui agenda, memantau dokumentasi kegiatan, dan menjaga informasi publik
                        Masjid Al Hijrah tetap terstruktur.
                    </p>

                    <div class="brand-highlights">
                        <div class="brand-card">
                            <strong>Kelola agenda lebih cepat</strong>
                            <p>Tambah, ubah, dan atur status kegiatan tanpa perlu berpindah halaman terlalu jauh.</p>
                        </div>
                        <div class="brand-card">
                            <strong>Dokumentasi lebih tertata</strong>
                            <p>Foto kegiatan dan catatan pelaksanaan bisa dipublikasikan dari panel admin.</p>
                        </div>
                    </div>

                    <div class="brand-chip-row">
                        <span class="brand-chip">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            Kelola jadwal kegiatan
                        </span>
                        <span class="brand-chip">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            </svg>
                            Akses khusus pengurus
                        </span>
                        <span class="brand-chip">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12h18" />
                                <path d="M12 3v18" />
                            </svg>
                            Sinkron dengan website publik
                        </span>
                    </div>
                </div>
            </section>

            <section class="form-panel">
                <div class="form-wrap">
                    <span class="panel-badge">Masuk ke Panel Admin</span>

                    <div class="heading">
                        <h1>Selamat datang kembali</h1>
                        <p>Masukkan email dan password admin untuk mengakses panel pengelolaan Masjid Al Hijrah.</p>
                    </div>

                    <div class="form-card">
                        @if (session('error'))
                            <div class="alert alert-note">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        @if ($errors->has('login'))
                            <div class="alert alert-error">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                <span>{{ $errors->first('login') }}</span>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.post') }}">
                            @csrf

                            <div class="form-group">
                                <label class="form-label" for="email">Alamat Email</label>
                                <div class="input-shell {{ $errors->has('email') ? 'is-invalid' : '' }}">
                                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                        <polyline points="22,6 12,13 2,6" />
                                    </svg>
                                    <input type="email" id="email" name="email" class="form-control"
                                        value="{{ old('email') }}" placeholder="admin@masjid.id"
                                        autocomplete="email" autofocus required>
                                </div>
                                @error('email')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-shell {{ $errors->has('password') ? 'is-invalid' : '' }}">
                                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                    </svg>
                                    <input type="password" id="password" name="password" class="form-control"
                                        placeholder="Masukkan password admin" autocomplete="current-password" required>
                                    <button type="button" class="toggle-pw" id="togglePw"
                                        aria-label="Tampilkan atau sembunyikan password">
                                        <svg id="eyeOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        <svg id="eyeClosed" style="display:none" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                                            <line x1="1" y1="1" x2="23" y2="23" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="remember-row">
                                <label class="remember-wrap" for="remember">
                                    <input type="checkbox" id="remember" name="remember"
                                        {{ old('remember') ? 'checked' : '' }}>
                                    <span class="check-ui">
                                        <svg viewBox="0 0 12 12" fill="none" stroke="white" stroke-width="2.5"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="1.5 6 5 9.5 10.5 2.5" />
                                        </svg>
                                    </span>
                                    <span class="remember-label">Ingat saya di perangkat ini</span>
                                </label>
                                <span class="security-text">Hanya akun admin yang diizinkan masuk.</span>
                            </div>

                            <button type="submit" class="btn-login">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                                    <polyline points="10 17 15 12 10 7" />
                                    <line x1="15" y1="12" x2="3" y2="12" />
                                </svg>
                                Masuk ke Panel Admin
                            </button>
                        </form>

                        <div class="helper-row">
                            <a href="{{ route('welcome') }}" class="back-link">
                                <span>&larr;</span>
                                <span>Kembali ke website masjid</span>
                            </a>
                        </div>

                        <div class="trust-note">
                            <strong>Akses admin lebih aman</strong>
                            <p>Gunakan email admin yang terdaftar untuk mengelola kegiatan, dokumentasi, dan informasi
                                yang tampil di website publik.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script src="{{ asset('js/loader.js') }}" defer></script>
    <script src="{{ asset('js/pages/auth-login.js') }}" defer></script>
</body>
</html>
