<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Pendaftaran Anggota - {{ config('app.name', 'Koperasi Sarasehan') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=ibm-plex-mono:400,500&display=swap" rel="stylesheet" />

        <!-- Pure CSS Stylesheet -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body class="register-body">
        <main class="register-column">
            <!-- Top Row: Flat Brand Mark & Back Link -->
            <div class="register-topbar">
                <a href="{{ url('/') }}" class="register-brand" aria-label="Koperasi Sarasehan">
                    <img src="{{ asset('images/logo/sarasehan-logo.png') }}" alt="Koperasi Sarasehan" class="register-brand-logo">
                </a>

                <a href="{{ url('/') }}" class="register-back-link">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"></path>
                    </svg>
                    Beranda
                </a>
            </div>

            <!-- Single-Column Registration Card -->
            <section class="register-card" aria-labelledby="register-title">
                <!-- Ledger Meta Signature -->
                <div class="register-ledger-bar">
                    <span class="register-ledger-code">Pendaftaran anggota</span>
                    <span class="register-ledger-code">KSP · {{ date('Y') }}</span>
                </div>

                <!-- Heading -->
                <header class="register-header">
                    <h1 id="register-title" class="register-heading">Daftar anggota baru</h1>
                    <p class="register-subheading">Lengkapi data diri, rekening pencairan, foto KTP, dan bukti transfer</p>
                </header>

                <!-- Fee Breakdown & Transfer Summary -->
                <aside class="register-summary" aria-labelledby="register-summary-title">
                    <h2 id="register-summary-title" class="register-summary-title">Rincian biaya pendaftaran awal</h2>

                    <dl class="register-fee-rows">
                        <div class="register-fee-row">
                            <dt class="register-fee-label">Simpanan pokok <span class="register-fee-note">(sekali bayar)</span></dt>
                            <dd class="register-fee-amount">Rp 500.000</dd>
                        </div>
                        <div class="register-fee-row">
                            <dt class="register-fee-label">Simpanan wajib awal <span class="register-fee-note">(bulanan min. Rp 25.000)</span></dt>
                            <dd class="register-fee-amount">Rp 500.000</dd>
                        </div>
                        <div class="register-fee-row">
                            <dt class="register-fee-label">Administrasi buku</dt>
                            <dd class="register-fee-amount">Rp 10.000</dd>
                        </div>
                        <div class="register-fee-row">
                            <dt class="register-fee-label">Dana solidaritas</dt>
                            <dd class="register-fee-amount">Rp 25.000</dd>
                        </div>
                    </dl>

                    <div class="register-fee-total">
                        <span>Total transfer</span>
                        <span class="register-fee-total-amount">Rp 1.035.000</span>
                    </div>

                    <div class="register-bank-row">
                        <span class="register-bank-meta">Bank Mandiri · a/n Koperasi Sarasehan</span>
                        <span class="register-bank-number">123-456-7890-00</span>
                    </div>
                </aside>

                @if ($errors->any())
                    <div class="register-alert register-alert--error" role="alert">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Registration Form -->
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" aria-labelledby="register-title">
                    @csrf

                    <!-- Section 01: Data akun -->
                    <section class="register-section" aria-labelledby="section-account">
                        <div class="register-section-head">
                            <span class="register-section-index">01</span>
                            <h2 id="section-account" class="register-section-title">Data akun</h2>
                        </div>

                        <div class="register-field-rows">
                            <div class="register-grid-2">
                                <div class="register-field">
                                    <label for="name" class="register-label">Nama lengkap</label>
                                    <input
                                        id="name"
                                        type="text"
                                        name="name"
                                        value="{{ old('name') }}"
                                        class="register-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                        placeholder="Nama lengkap sesuai KTP"
                                        required
                                        autofocus
                                        autocomplete="name"
                                        enterkeyhint="next"
                                        @if ($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif
                                    />
                                    @error('name')
                                        <p id="name-error" class="register-field-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="register-field">
                                    <label for="email" class="register-label">Alamat email</label>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        class="register-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                        placeholder="nama@email.com"
                                        required
                                        autocomplete="username"
                                        spellcheck="false"
                                        autocorrect="off"
                                        autocapitalize="none"
                                        enterkeyhint="next"
                                        @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                                    />
                                    @error('email')
                                        <p id="email-error" class="register-field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="register-grid-2">
                                <div class="register-field">
                                    <label for="password" class="register-label">Kata sandi</label>
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        class="register-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                        placeholder="Minimal 8 karakter"
                                        required
                                        autocomplete="new-password"
                                        enterkeyhint="next"
                                        @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                                    />
                                    @error('password')
                                        <p id="password-error" class="register-field-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="register-field">
                                    <label for="password_confirmation" class="register-label">Konfirmasi kata sandi</label>
                                    <input
                                        id="password_confirmation"
                                        type="password"
                                        name="password_confirmation"
                                        class="register-input {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}"
                                        placeholder="Ulangi kata sandi"
                                        required
                                        autocomplete="new-password"
                                        enterkeyhint="next"
                                        @if ($errors->has('password_confirmation')) aria-invalid="true" aria-describedby="password-confirmation-error" @endif
                                    />
                                    @error('password_confirmation')
                                        <p id="password-confirmation-error" class="register-field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Section 02: Rekening pencairan -->
                    <section class="register-section" aria-labelledby="section-bank">
                        <div class="register-section-head">
                            <span class="register-section-index">02</span>
                            <h2 id="section-bank" class="register-section-title">Rekening bank pencairan</h2>
                        </div>

                        <div class="register-grid-2">
                            <div class="register-field">
                                <label for="bank_name" class="register-label">Nama bank</label>
                                <input
                                    id="bank_name"
                                    type="text"
                                    name="bank_name"
                                    value="{{ old('bank_name') }}"
                                    class="register-input {{ $errors->has('bank_name') ? 'is-invalid' : '' }}"
                                    placeholder="BCA, Mandiri, BRI"
                                    required
                                    enterkeyhint="next"
                                    @if ($errors->has('bank_name')) aria-invalid="true" aria-describedby="bank-name-error" @endif
                                />
                                @error('bank_name')
                                    <p id="bank-name-error" class="register-field-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="register-field">
                                <label for="bank_account_number" class="register-label">Nomor rekening</label>
                                <input
                                    id="bank_account_number"
                                    type="text"
                                    name="bank_account_number"
                                    value="{{ old('bank_account_number') }}"
                                    class="register-input {{ $errors->has('bank_account_number') ? 'is-invalid' : '' }}"
                                    placeholder="Nomor rekening bank Anda"
                                    required
                                    inputmode="numeric"
                                    enterkeyhint="next"
                                    @if ($errors->has('bank_account_number')) aria-invalid="true" aria-describedby="bank-account-error" @endif
                                />
                                @error('bank_account_number')
                                    <p id="bank-account-error" class="register-field-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <!-- Section 03: Berkas pendukung -->
                    <section class="register-section" aria-labelledby="section-documents">
                        <div class="register-section-head">
                            <span class="register-section-index">03</span>
                            <h2 id="section-documents" class="register-section-title">Berkas pendukung</h2>
                        </div>

                        <div class="register-grid-2">
                            <div class="register-field">
                                <label for="document_ktp" class="register-label">Foto KTP</label>
                                <input
                                    id="document_ktp"
                                    type="file"
                                    name="document_ktp"
                                    required
                                    accept="image/*"
                                    class="register-file {{ $errors->has('document_ktp') ? 'is-invalid' : '' }}"
                                    @if ($errors->has('document_ktp')) aria-invalid="true" aria-describedby="document-ktp-error" @endif
                                />
                                @error('document_ktp')
                                    <p id="document-ktp-error" class="register-field-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="register-field">
                                <label for="payment_proof" class="register-label">Bukti transfer (Rp 1.035.000)</label>
                                <input
                                    id="payment_proof"
                                    type="file"
                                    name="payment_proof"
                                    required
                                    accept="image/*"
                                    class="register-file {{ $errors->has('payment_proof') ? 'is-invalid' : '' }}"
                                    @if ($errors->has('payment_proof')) aria-invalid="true" aria-describedby="payment-proof-error" @endif
                                />
                                @error('payment_proof')
                                    <p id="payment-proof-error" class="register-field-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <!-- Terms Accept -->
                    <div class="register-terms">
                        <input id="terms_accepted" type="checkbox" name="terms_accepted" required class="form-checkbox register-checkbox" />
                        <label for="terms_accepted" class="register-terms-label">
                            Saya menyatakan telah mentransfer biaya pendaftaran sebesar <span class="register-terms-emphasis">Rp 1.035.000</span> ke rekening Koperasi Sarasehan dan menyetujui seluruh syarat dan ketentuan di atas.
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="register-submit-btn">
                        Kirim pendaftaran dan berkas
                    </button>
                </form>

                <!-- Login Prompt -->
                @if (Route::has('login'))
                    <footer class="register-footer">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="register-login-link">Masuk</a>
                    </footer>
                @endif
            </section>

            <!-- Quiet Colophon -->
            <p class="register-colophon">Koperasi Sarasehan · Berbadan Hukum</p>
        </main>
    </body>
</html>
