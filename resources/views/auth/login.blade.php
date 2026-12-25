<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk - {{ config('app.name', 'Koperasi Sarasehan') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=ibm-plex-mono:400,500&display=swap" rel="stylesheet" />

        <!-- Pure CSS Stylesheet -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        <!-- Scripts (Alpine.js & Axios via Vite) -->
        @vite(['resources/js/app.js'])
    </head>
    <body class="login-body">
        <main
            class="login-column"
            x-data="{
                role: '{{ old('role', 'member') }}',
                showPassword: false,
                submitting: false
            }"
        >
            <!-- Top Row: Flat Brand Mark & Back Link -->
            <div class="login-topbar">
                <a href="{{ url('/') }}" class="login-brand" aria-label="Koperasi Sarasehan">
                    <img src="{{ asset('images/logo/sarasehan-logo.png') }}" alt="Koperasi Sarasehan" class="login-brand-logo">
                </a>

                <a href="{{ url('/') }}" class="login-back-link">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"></path>
                    </svg>
                    Beranda
                </a>
            </div>

            <!-- Single-Column Sign-In Card -->
            <section class="login-card" aria-labelledby="login-title">
                <!-- Ledger Meta Signature -->
                <div class="login-ledger-bar">
                    <span class="login-ledger-code" x-text="role === 'admin' ? 'Panel pengelola' : 'Buku anggota'">Buku anggota</span>
                    <span class="login-ledger-code">KSP · {{ date('Y') }}</span>
                </div>

                <!-- Heading -->
                <header class="login-header">
                    <h1 id="login-title" class="login-heading" x-text="role === 'admin' ? 'Masuk ke panel pengelola' : 'Masuk ke akun anggota'">
                        Masuk ke akun anggota
                    </h1>
                    <p class="login-subheading" x-text="role === 'admin' ? 'Verifikasi transaksi, pinjaman, dan tutup buku SHU' : 'Akses buku simpanan, pinjaman, dan SHU'">
                        Akses buku simpanan, pinjaman, dan SHU
                    </p>
                </header>

                <!-- Session & Validation Notices -->
                @if (session('success'))
                    <div class="login-alert login-alert--success" role="status">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('status'))
                    <div class="login-alert login-alert--success" role="status">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"></path>
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="login-alert login-alert--error" role="alert">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Role Switcher -->
                <div class="login-role-switch" role="group" aria-label="Pilih jenis akun">
                    <button
                        type="button"
                        @click="role = 'member'"
                        :aria-pressed="(role === 'member').toString()"
                        :class="role === 'member' ? 'is-active' : ''"
                        class="login-role-btn {{ old('role', 'member') === 'member' ? 'is-active' : '' }}"
                    >
                        Nasabah
                    </button>
                    <button
                        type="button"
                        @click="role = 'admin'"
                        :aria-pressed="(role === 'admin').toString()"
                        :class="role === 'admin' ? 'is-active' : ''"
                        class="login-role-btn {{ old('role', 'member') === 'admin' ? 'is-active' : '' }}"
                    >
                        Admin
                    </button>
                </div>

                <!-- Sign-In Form -->
                <form
                    method="POST"
                    action="{{ route('login') }}"
                    aria-labelledby="login-title"
                    @submit="submitting = true"
                >
                    @csrf
                    <input type="hidden" name="role" x-model="role">

                    <!-- Email -->
                    <div class="login-field">
                        <label for="email" class="login-label">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="login-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            placeholder="nama@email.com"
                            required
                            autofocus
                            autocomplete="username"
                            spellcheck="false"
                            autocorrect="off"
                            autocapitalize="none"
                            enterkeyhint="next"
                            @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                        />
                        @error('email')
                            <p id="email-error" class="login-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="login-field">
                        <div class="login-label-row">
                            <label for="password" class="login-label">Kata sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="login-forgot-link">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>
                        <div class="login-input-wrap">
                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                type="password"
                                name="password"
                                class="login-input login-input--password {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                placeholder="Kata sandi"
                                required
                                autocomplete="current-password"
                                enterkeyhint="done"
                                @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                            />
                            <button
                                type="button"
                                class="login-password-toggle"
                                @click="showPassword = !showPassword"
                                :aria-pressed="showPassword.toString()"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            >
                                <svg x-show="!showPassword" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.43 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <svg x-cloak x-show="showPassword" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="login-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="login-remember-row">
                        <label for="remember_me" class="login-remember-label">
                            <input id="remember_me" type="checkbox" class="form-checkbox login-checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="login-submit-btn"
                        :disabled="submitting"
                        x-text="submitting ? 'Memverifikasi...' : (role === 'admin' ? 'Masuk sebagai admin' : 'Masuk sebagai nasabah')"
                    >
                        Masuk sebagai nasabah
                    </button>
                </form>

                <!-- Register Prompt -->
                @if (Route::has('register'))
                    <footer class="login-footer" x-show="role === 'member'">
                        Belum menjadi anggota?
                        <a href="{{ route('register') }}" class="login-register-link">Daftar anggota</a>
                    </footer>
                @endif
            </section>

            <!-- Quiet Colophon -->
            <p class="login-colophon">Koperasi Sarasehan · Berbadan Hukum</p>
        </main>
    </body>
</html>
