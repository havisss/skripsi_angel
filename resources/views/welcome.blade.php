<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Koperasi Sarasehan') }} - Solusi Finansial Terpercaya</title>
        <meta name="description" content="Koperasi Simpan Pinjam terpercaya dengan bunga kompetitif, proses cepat, dan pelayanan profesional untuk kesejahteraan anggota.">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Pure CSS Stylesheet -->
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    </head>
    <body class="landing-body">

        <!-- Promo Ticker Bar -->
        <div class="promo-ticker">
            <div class="ticker-track">
                <span class="ticker-item">
                    <svg class="ticker-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"></path></svg>
                    PROMO: Bunga Pinjaman Mulai 0.5%/bulan — Daftar Sekarang!
                </span>
                <span class="ticker-item">
                    <svg class="ticker-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    SHU Tahun 2025 Sudah Dibagikan — Terima Kasih Anggota Setia!
                </span>
                <span class="ticker-item">
                    <svg class="ticker-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"></path></svg>
                    Terpilih Sebagai Koperasi Berprestasi Tingkat Provinsi 2025
                </span>
                <span class="ticker-item">
                    <svg class="ticker-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"></path></svg>
                    Fitur Baru: Cek Saldo &amp; Angsuran Online di Member Area
                </span>
                <span class="ticker-item">
                    <svg class="ticker-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"></path></svg>
                    PROMO: Bunga Pinjaman Mulai 0.5%/bulan — Daftar Sekarang!
                </span>
                <span class="ticker-item">
                    <svg class="ticker-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    SHU Tahun 2025 Sudah Dibagikan — Terima Kasih Anggota Setia!
                </span>
                <span class="ticker-item">
                    <svg class="ticker-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"></path></svg>
                    Terpilih Sebagai Koperasi Berprestasi Tingkat Provinsi 2025
                </span>
                <span class="ticker-item">
                    <svg class="ticker-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"></path></svg>
                    Fitur Baru: Cek Saldo &amp; Angsuran Online di Member Area
                </span>
            </div>
        </div>

        <!-- Navbar (Transparent -> Solid on scroll) -->
        <nav id="mainNav" class="landing-nav nav-transparent">
            <div class="landing-container">
                <div class="landing-nav-inner">
                    <!-- Logo -->
                    <a href="{{ url('/') }}" class="landing-brand" aria-label="Koperasi Sarasehan">
                        <img src="{{ asset('images/logo/sarasehan-logo-white.png') }}" alt="Koperasi Sarasehan" class="landing-logo-full landing-logo-white">
                        <img src="{{ asset('images/logo/sarasehan-logo.png') }}" alt="Koperasi Sarasehan" class="landing-logo-full landing-logo-dark">
                    </a>

                    <!-- Desktop Menu -->
                    <div class="landing-menu">
                        <a href="#tentang" class="nav-link">Tentang</a>
                        <a href="#keunggulan" class="nav-link">Keunggulan</a>
                        <a href="#layanan" class="nav-link">Produk</a>
                        <a href="#promo" class="nav-link">Promo</a>
                        <a href="#kalkulator" class="nav-link">Simulasi</a>
                        <a href="#faq" class="nav-link">FAQ</a>

                        <div class="landing-auth-group">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="nav-cta-btn">
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" id="navLogin" class="nav-login">
                                        Masuk
                                    </a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="nav-cta-btn">
                                            Daftar Anggota
                                        </a>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- ============================================ -->
        <!-- HERO SECTION - Full Screen -->
        <!-- ============================================ -->
        <header class="landing-hero">
            <!-- Background Image -->
            <div class="hero-bg">
                <img src="{{ asset('images/landing/hero-bg.jpg') }}" alt="Hero" class="hero-bg-img" />
                <div class="hero-overlay-r"></div>
                <div class="hero-overlay-t"></div>
            </div>

            <div class="landing-container hero-inner">
                <div class="hero-grid">
                    <!-- Left: Text -->
                    <div>
                        <div class="hero-badge">
                            <span class="hero-badge-dot-wrap">
                                <span class="hero-badge-ping"></span>
                                <span class="hero-badge-dot"></span>
                            </span>
                            <span class="hero-badge-text">Resmi Berbadan Hukum</span>
                        </div>

                        <h2 class="hero-heading">
                            Wujudkan Impian<br>
                            <span class="hero-heading-accent">Finansial Anda</span><br>
                            Bersama Kami.
                        </h2>

                        <p class="hero-desc">
                            Solusi simpan pinjam terpercaya dengan bunga kompetitif, proses cepat tanpa ribet, dan transparansi penuh untuk setiap rupiah yang Anda percayakan.
                        </p>

                        <div class="hero-ctas">
                            <a href="{{ route('register') }}" class="hero-btn-primary">
                                Mulai Bergabung →
                            </a>
                            <a href="#kalkulator" class="hero-btn-outline">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                Simulasi Pinjaman
                            </a>
                        </div>

                        <!-- Stats Row -->
                        <div class="hero-stats">
                            <div>
                                <p class="hero-stat-val">10,000+</p>
                                <p class="hero-stat-label">Anggota Aktif</p>
                            </div>
                            <div class="hero-stat-divider"></div>
                            <div>
                                <p class="hero-stat-val">Rp 50M+</p>
                                <p class="hero-stat-label">Aset Dikelola</p>
                            </div>
                            <div class="hero-stat-divider"></div>
                            <div>
                                <p class="hero-stat-val">15+ Thn</p>
                                <p class="hero-stat-label">Berpengalaman</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Floating Cards -->
                    <div class="hero-cards-col">
                        <div class="hero-cards-stage">
                            <!-- Card 1 -->
                            <div class="hero-float-card hero-float-card--1">
                                <div class="float-card-head">
                                    <div class="float-card-icon float-card-icon--green">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <div>
                                        <p class="float-card-title">Pinjaman Disetujui</p>
                                        <p class="float-card-sub float-card-sub--green">2 menit yang lalu</p>
                                    </div>
                                </div>
                                <p class="float-card-copy">Pengajuan pinjaman senilai <span>Rp 25.000.000</span> telah disetujui.</p>
                            </div>

                            <!-- Card 2 -->
                            <div class="hero-float-card hero-float-card--2">
                                <div class="float-card-head float-card-head--sm">
                                    <div class="float-card-icon float-card-icon--accent">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v1"></path></svg>
                                    </div>
                                    <div>
                                        <p class="float-card-title">SHU Terbagi</p>
                                        <p class="float-card-sub float-card-sub--accent">Desember 2025</p>
                                    </div>
                                </div>
                                <p class="float-card-big">Rp 2.4M</p>
                                <p class="float-card-foot">Total SHU dibagikan</p>
                            </div>

                            <!-- Card 3 -->
                            <div class="hero-float-card hero-float-card--3">
                                <p class="float-card-kicker">Tingkat Kepuasan</p>
                                <div class="float-card-metric">
                                    <p class="float-card-metric-val">98.7%</p>
                                    <span class="float-card-trend">↑ 2.1%</span>
                                </div>
                                <div class="float-card-track">
                                    <div class="float-card-bar"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="hero-scroll-btn-wrap">
                <a href="#tentang" class="hero-scroll-btn" aria-label="Scroll ke bawah">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                </a>
            </div>

            <!-- Modern Wave separator -->
            <div class="custom-shape-divider-bottom">
                <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="divider-fill-white"></path>
                </svg>
            </div>
        </header>

        <!-- ============================================ -->
        <!-- PARTNER LOGOS -->
        <!-- ============================================ -->
        <section class="partner-section">
            <div class="partner-container">
                <p class="partner-label">Terdaftar &amp; Diawasi Oleh</p>
                <div class="partner-logos">
                    <img src="{{ asset('images/logo/koperasi.png') }}" alt="Logo Koperasi" class="partner-logo">
                    <img src="{{ asset('images/logo/kemenkop.png') }}" alt="Logo Kemenkop" class="partner-logo">
                    <img src="{{ asset('images/logo/diskopukm.png') }}" alt="Logo Diskopukm" class="partner-logo">
                </div>
            </div>
        </section>

        <!-- ============================================ -->
        <!-- TENTANG KAMI -->
        <!-- ============================================ -->
        <section id="tentang" class="about-section">
            <div class="about-orb"></div>

            <div class="landing-container">
                <div class="about-grid">
                    <div>
                        <div class="section-eyebrow-row section-eyebrow-row--left">
                            <div class="eyebrow-bar eyebrow-bar--lg eyebrow-bar--accent"></div>
                            <span class="eyebrow-text">Tentang Kami</span>
                        </div>
                        <h2 class="about-heading">
                            Pilar Ekonomi Kerakyatan yang <span>Solid &amp; Terpercaya</span>
                        </h2>
                        <p class="about-lead">
                            Berdiri sejak 2010, Koperasi Sarasehan telah melayani lebih dari 10.000 anggota dengan prinsip kekeluargaan dan gotong royong. Kami berkomitmen membangun kemandirian ekonomi masyarakat melalui layanan simpan pinjam yang transparan dan profesional.
                        </p>

                        <div class="about-features">
                            <div class="about-feature">
                                <div class="about-feature-icon about-feature-icon--blue">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div class="about-feature-body">
                                    <h4 class="about-feature-title">Pelayanan Cepat &amp; Transparan</h4>
                                    <p class="about-feature-text">Proses pengajuan dan pencairan dana cepat dengan dukungan sistem digital modern.</p>
                                </div>
                            </div>
                            <div class="about-feature">
                                <div class="about-feature-icon about-feature-icon--green">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                </div>
                                <div class="about-feature-body">
                                    <h4 class="about-feature-title">Kemandirian Finansial</h4>
                                    <p class="about-feature-text">Edukasi literasi keuangan dan pendampingan usaha untuk anggota.</p>
                                </div>
                            </div>
                            <div class="about-feature">
                                <div class="about-feature-icon about-feature-icon--amber">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div class="about-feature-body">
                                    <h4 class="about-feature-title">Asas Kekeluargaan</h4>
                                    <p class="about-feature-text">Setiap anggota adalah keluarga. Keputusan diambil secara musyawarah demi kepentingan bersama.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Image side -->
                    <div class="about-visual">
                        <div class="about-visual-glow"></div>
                        <img src="{{ asset('images/landing/about-team.jpg') }}" alt="Tim Koperasi" class="about-photo">

                        <!-- Floating badge -->
                        <div class="about-badge">
                            <div class="about-badge-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <div>
                                <p class="about-badge-title">Legal &amp; Aman</p>
                                <p class="about-badge-sub">Diawasi Kemenkop UKM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================ -->
        <!-- MENGAPA MEMILIH KAMI (6 reasons) -->
        <!-- ============================================ -->
        <section id="keunggulan" class="why-section">
            <div class="custom-shape-divider-top">
                <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="divider-fill-white"></path>
                </svg>
            </div>
            <div class="why-pattern"></div>

            <div class="landing-container">
                <div class="section-head-center">
                    <div class="section-eyebrow-row">
                        <div class="eyebrow-bar eyebrow-bar--accent"></div>
                        <span class="eyebrow-text">Keunggulan</span>
                        <div class="eyebrow-bar eyebrow-bar--accent"></div>
                    </div>
                    <h2 class="section-title">Mengapa Memilih Kami?</h2>
                    <p class="section-subtitle">Kami hadir dengan keunggulan yang dirancang untuk memberikan rasa aman dan kemudahan bagi setiap anggota.</p>
                </div>

                <div class="why-grid">
                    <!-- Reason 1 -->
                    <div class="why-card">
                        <div class="why-icon why-icon--blue">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h4 class="why-title">Aman &amp; Legal</h4>
                        <p class="why-text">Terdaftar resmi di Kementerian Koperasi dan UKM RI dengan badan hukum yang sah. Dana Anda terlindungi sepenuhnya.</p>
                    </div>

                    <!-- Reason 2 -->
                    <div class="why-card">
                        <div class="why-icon why-icon--green">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                        <h4 class="why-title">Bunga Rendah &amp; Kompetitif</h4>
                        <p class="why-text">Bunga pinjaman dengan sistem menurun (efektif) mulai dari 0.5% per bulan. Lebih hemat dibanding lembaga keuangan lain.</p>
                    </div>

                    <!-- Reason 3 -->
                    <div class="why-card">
                        <div class="why-icon why-icon--amber">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="why-title">Proses Cepat 1x24 Jam</h4>
                        <p class="why-text">Pengajuan pinjaman hingga pencairan dana diproses dalam waktu maksimal 1 hari kerja. Tanpa prosedur berbelit.</p>
                    </div>

                    <!-- Reason 4 -->
                    <div class="why-card">
                        <div class="why-icon why-icon--indigo">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <h4 class="why-title">Akses Digital 24/7</h4>
                        <p class="why-text">Pantau saldo simpanan, status pinjaman, dan riwayat angsuran kapan saja melalui Member Area online kami.</p>
                    </div>

                    <!-- Reason 5 -->
                    <div class="why-card">
                        <div class="why-icon why-icon--rose">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </div>
                        <h4 class="why-title">Bagi Hasil SHU Tahunan</h4>
                        <p class="why-text">Setiap akhir tahun, anggota berhak menerima Sisa Hasil Usaha (SHU) secara proporsional dan transparan.</p>
                    </div>

                    <!-- Reason 6 -->
                    <div class="why-card">
                        <div class="why-icon why-icon--teal">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <h4 class="why-title">Customer Service Responsif</h4>
                        <p class="why-text">Tim profesional kami siap membantu Anda melalui telepon, WhatsApp, atau kunjungan langsung ke kantor.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================ -->
        <!-- PRODUK & LAYANAN (6 products) -->
        <!-- ============================================ -->
        <section id="layanan" class="products-section">
            <div class="custom-shape-divider-top">
                <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="divider-fill-warm"></path>
                </svg>
            </div>
            <div class="landing-container">
                <div class="section-head-center">
                    <div class="section-eyebrow-row">
                        <div class="eyebrow-bar eyebrow-bar--green"></div>
                        <span class="eyebrow-text">Produk Koperasi</span>
                        <div class="eyebrow-bar eyebrow-bar--green"></div>
                    </div>
                    <h2 class="section-title">Layanan Lengkap untuk Anda</h2>
                    <p class="section-subtitle">Beragam produk simpanan dan pinjaman yang dirancang khusus untuk memenuhi kebutuhan finansial Anda.</p>
                </div>

                <div class="products-grid">
                    <!-- Product 1 -->
                    <div class="product-card">
                        <div class="product-bar product-bar--blue"></div>
                        <div class="product-body">
                            <div class="product-icon product-icon--blue">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h4 class="product-title">Simpanan Pokok &amp; Wajib</h4>
                            <p class="product-desc">Simpanan dasar keanggotaan yang menjadi fondasi partisipasi Anda di koperasi. Dibayarkan saat mendaftar dan setiap bulan.</p>
                            <div class="product-link">
                                Pelajari Selengkapnya
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Product 2 - Highlighted -->
                    <div class="product-card product-card--featured">
                        <div class="product-popular-pill">POPULER</div>
                        <div class="product-bar product-bar--accent"></div>
                        <div class="product-body">
                            <div class="product-icon product-icon--white">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            </div>
                            <h4 class="product-title">Pinjaman Usaha</h4>
                            <p class="product-desc">Pinjaman untuk modal kerja dan investasi usaha dengan bunga menurun yang kompetitif. Tenor fleksibel hingga 60 bulan.</p>
                            <div class="product-link">
                                Ajukan Sekarang
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="product-card">
                        <div class="product-bar product-bar--green"></div>
                        <div class="product-body">
                            <div class="product-icon product-icon--green">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <h4 class="product-title">Simpanan Berjangka</h4>
                            <p class="product-desc">Investasikan dana Anda dengan jangka waktu tetap dan dapatkan imbal hasil yang lebih tinggi. Pilihan tenor 3, 6, atau 12 bulan.</p>
                            <div class="product-link">
                                Pelajari Selengkapnya
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="product-card">
                        <div class="product-bar product-bar--orange"></div>
                        <div class="product-body">
                            <div class="product-icon product-icon--amber">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            </div>
                            <h4 class="product-title">Pinjaman Konsumtif</h4>
                            <p class="product-desc">Pinjaman untuk kebutuhan pribadi seperti renovasi rumah, biaya pendidikan, atau keperluan mendesak lainnya.</p>
                            <div class="product-link">
                                Pelajari Selengkapnya
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Product 5 -->
                    <div class="product-card">
                        <div class="product-bar product-bar--indigo"></div>
                        <div class="product-body">
                            <div class="product-icon product-icon--indigo">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <h4 class="product-title">Simpanan Pendidikan</h4>
                            <p class="product-desc">Persiapkan masa depan pendidikan anak dengan tabungan khusus yang memberi imbal hasil menarik setiap tahun.</p>
                            <div class="product-link">
                                Pelajari Selengkapnya
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Product 6 -->
                    <div class="product-card">
                        <div class="product-bar product-bar--rose"></div>
                        <div class="product-body">
                            <div class="product-icon product-icon--rose">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v1m9-9a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h4 class="product-title">Simpanan Sukarela</h4>
                            <p class="product-desc">Fleksibel setor dan tarik kapan saja tanpa denda. Cocok untuk dana darurat dengan akses mudah dan cepat.</p>
                            <div class="product-link">
                                Pelajari Selengkapnya
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================ -->
        <!-- PROMO / PENAWARAN MENARIK -->
        <!-- ============================================ -->
        <section id="promo" class="promo-section">
            <div class="custom-shape-divider-top">
                <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="divider-fill-white"></path>
                </svg>
            </div>
            <div class="promo-pattern"></div>

            <div class="landing-container">
                <div class="section-head-center">
                    <span class="eyebrow-text eyebrow-text--accent">Penawaran Spesial</span>
                    <h2 class="section-title section-title--spaced section-title--white">Promo Menarik Untuk Anda</h2>
                    <p class="section-subtitle section-subtitle--blue">Manfaatkan penawaran terbaik kami yang tersedia dalam waktu terbatas.</p>
                </div>

                <div class="promo-grid">
                    <!-- Promo 1 -->
                    <div class="promo-card">
                        <div class="promo-pill promo-pill--accent">TERBATAS</div>
                        <h4 class="promo-title">Bunga Spesial 0.5%</h4>
                        <p class="promo-desc">Khusus anggota baru, nikmati bunga pinjaman mulai dari 0.5%/bulan untuk pinjaman pertama Anda hingga Rp 50 Juta.</p>
                        <div class="promo-meta promo-meta--accent">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Berlaku s/d 31 Desember 2026
                        </div>
                    </div>

                    <!-- Promo 2 -->
                    <div class="promo-card">
                        <div class="promo-pill promo-pill--green">GRATIS</div>
                        <h4 class="promo-title">Bebas Biaya Admin</h4>
                        <p class="promo-desc">Daftar menjadi anggota baru sekarang dan nikmati pembebasan biaya administrasi untuk pembukaan simpanan pertama.</p>
                        <div class="promo-meta promo-meta--green">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Berlaku untuk pendaftaran online
                        </div>
                    </div>

                    <!-- Promo 3 -->
                    <div class="promo-card">
                        <div class="promo-pill promo-pill--rose">BONUS</div>
                        <h4 class="promo-title">Referral Reward</h4>
                        <p class="promo-desc">Ajak teman atau keluarga menjadi anggota dan dapatkan bonus simpanan senilai Rp 100.000 untuk setiap referral yang berhasil.</p>
                        <div class="promo-meta promo-meta--rose">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path></svg>
                            Tanpa batas jumlah referral
                        </div>
                    </div>
                </div>
            </div>
            <div class="custom-shape-divider-bottom">
                <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="divider-fill-white"></path>
                </svg>
            </div>
        </section>

        <!-- ============================================ -->
        <!-- CARA BERGABUNG (Steps) -->
        <!-- ============================================ -->
        <section class="steps-section">
            <div class="landing-container">
                <div class="section-head-center">
                    <span class="eyebrow-text">Mudah &amp; Cepat</span>
                    <h2 class="section-title section-title--spaced">Cara Bergabung</h2>
                    <p class="section-subtitle">Hanya 4 langkah sederhana untuk menjadi bagian dari keluarga besar Koperasi Sarasehan.</p>
                </div>

                <div class="steps-grid">
                    <!-- Step 1 -->
                    <div class="step-card">
                        <div class="step-icon-box step-icon-box--blue">
                            <span class="step-num">1</span>
                            <div class="step-check">
                                <svg fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                            </div>
                        </div>
                        <h4 class="step-title">Daftar Online</h4>
                        <p class="step-desc">Isi formulir pendaftaran anggota secara online di website kami.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="step-card">
                        <div class="step-icon-box step-icon-box--green">
                            <span class="step-num">2</span>
                        </div>
                        <h4 class="step-title">Verifikasi Data</h4>
                        <p class="step-desc">Tim kami akan memverifikasi data Anda dalam waktu 1x24 jam kerja.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="step-card">
                        <div class="step-icon-box step-icon-box--amber">
                            <span class="step-num">3</span>
                        </div>
                        <h4 class="step-title">Simpanan Awal</h4>
                        <p class="step-desc">Bayar simpanan pokok &amp; wajib pertama melalui transfer bank atau tunai.</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="step-card">
                        <div class="step-icon-box step-icon-box--indigo">
                            <span class="step-num">4</span>
                        </div>
                        <h4 class="step-title">Akses Member Area</h4>
                        <p class="step-desc">Login ke dashboard dan mulai kelola simpanan serta ajukan pinjaman.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================ -->
        <!-- TESTIMONIALS -->
        <!-- ============================================ -->
        <section class="testimonials-section">
            <div class="landing-container">
                <div class="section-head-center">
                    <span class="eyebrow-text">Testimoni</span>
                    <h2 class="section-title section-title--spaced">Apa Kata Anggota Kami</h2>
                </div>

                <div class="testimonials-grid">
                    <!-- Testimonial 1 -->
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        </div>
                        <p class="testimonial-quote">"Prosesnya sangat cepat dan mudah. Pinjaman untuk modal usaha saya cair dalam waktu kurang dari sehari. Bunga pinjaman juga sangat ringan dibanding tempat lain."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar testimonial-avatar--blue">BW</div>
                            <div>
                                <p class="testimonial-name">Budi Wijaya</p>
                                <p class="testimonial-role">Pengusaha UMKM, Denpasar</p>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        </div>
                        <p class="testimonial-quote">"Sudah 5 tahun menjadi anggota dan selalu puas. SHU yang dibagikan setiap tahun benar-benar transparan. Saya bisa melihat laporan keuangan secara detail di dashboard."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar testimonial-avatar--green">SP</div>
                            <div>
                                <p class="testimonial-name">Sari Pertiwi</p>
                                <p class="testimonial-role">Guru SD, Badung</p>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        </div>
                        <p class="testimonial-quote">"Simpanan berjangka di sini memberikan imbal hasil yang jauh lebih baik daripada deposito bank. Ditambah SHU tahunan yang lumayan besar. Sangat direkomendasikan!"</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar testimonial-avatar--accent">MH</div>
                            <div>
                                <p class="testimonial-name">Made Hartawan</p>
                                <p class="testimonial-role">Pensiunan PNS, Gianyar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================ -->
        <!-- KALKULATOR PINJAMAN -->
        <!-- ============================================ -->
        <section id="kalkulator" class="calculator-section">
            <div class="calc-bg-tint"></div>

            <div class="landing-container">
                <div class="section-head-center">
                    <span class="eyebrow-text eyebrow-text--accent">Alat Finansial</span>
                    <h2 class="section-title section-title--spaced">Kalkulator Simulasi Pinjaman</h2>
                    <div class="calc-accent-bar"></div>
                    <p class="section-subtitle">Hitung estimasi cicilan pinjaman Anda berdasarkan sistem bunga menurun (efektif). Transparan dan tanpa biaya tersembunyi.</p>
                </div>

                <div class="calc-card">
                    <div class="calc-form-area">
                        <form id="simulasiForm" class="calc-form">
                            <div class="calc-row">
                                <label class="calc-label">Besar Pinjaman</label>
                                <div class="calc-field calc-group">
                                    <span class="calc-addon calc-addon--left">Rp</span>
                                    <input type="number" id="loanAmount" class="calc-input calc-input--group-right" placeholder="Contoh: 20000000" required>
                                </div>
                            </div>

                            <div class="calc-row">
                                <label class="calc-label">Bunga / Tahun (%)</label>
                                <div class="calc-field">
                                    <input type="number" id="loanRate" step="0.1" class="calc-input" placeholder="Contoh: 6" required>
                                    <p class="calc-hint">*Sektor Riil (5%), Simpan Pinjam (7%), atau sesuai kebijakan.</p>
                                </div>
                            </div>

                            <div class="calc-row">
                                <label class="calc-label">Lama Pinjaman</label>
                                <div class="calc-field calc-group">
                                    <input type="number" id="loanTenor" class="calc-input calc-input--group-left" placeholder="Contoh: 12" required>
                                    <span class="calc-addon calc-addon--right">Bulan</span>
                                </div>
                            </div>

                            <div class="calc-row calc-submit-row">
                                <div class="calc-label"></div>
                                <div class="calc-field">
                                    <button type="submit" class="calc-submit-btn">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        Simulasikan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div id="resultSection" class="calc-result is-hidden">
                        <div class="calc-result-head">
                            <h4 class="calc-result-title">Tabel Simulasi Angsuran</h4>
                            <button type="button" id="closeResult" class="calc-close-btn" aria-label="Tutup hasil">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        <div class="calc-table-wrap">
                            <div id="simulationResult"></div>
                        </div>
                        <div class="calc-notes">
                            <p class="calc-notes-title">Catatan Penting:</p>
                            <ol>
                                <li>Perhitungan menggunakan metode bunga <span>menurun (efektif)</span>.</li>
                                <li>Tabel ini hanya <span>simulasi estimasi</span>, dapat berubah sesuai kebijakan.</li>
                                <li>Untuk pengajuan resmi, silakan hubungi kantor Koperasi Sarasehan.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================ -->
        <!-- FAQ SECTION -->
        <!-- ============================================ -->
        <section id="faq" class="faq-section">
            <div class="faq-container">
                <div class="section-head-center">
                    <span class="eyebrow-text">Bantuan</span>
                    <h2 class="section-title section-title--spaced">Pertanyaan yang Sering Diajukan</h2>
                </div>

                <div class="faq-list">
                    <!-- FAQ 1 -->
                    <div class="faq-item">
                        <button onclick="toggleFaq(this)" class="faq-trigger" type="button">
                            <span class="faq-question">Apa syarat untuk menjadi anggota koperasi?</span>
                            <svg class="faq-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="faq-answer">
                            Syaratnya sangat mudah: WNI berusia minimal 17 tahun, memiliki KTP yang masih berlaku, mengisi formulir pendaftaran, dan membayar simpanan pokok sebesar Rp 100.000 serta simpanan wajib pertama Rp 50.000.
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="faq-item">
                        <button onclick="toggleFaq(this)" class="faq-trigger" type="button">
                            <span class="faq-question">Berapa lama proses pencairan pinjaman?</span>
                            <svg class="faq-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="faq-answer">
                            Setelah dokumen lengkap dan diverifikasi, pencairan pinjaman dilakukan maksimal 1x24 jam kerja. Untuk pinjaman di bawah Rp 10 Juta, prosesnya bisa lebih cepat (same-day).
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="faq-item">
                        <button onclick="toggleFaq(this)" class="faq-trigger" type="button">
                            <span class="faq-question">Bagaimana cara membayar angsuran?</span>
                            <svg class="faq-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="faq-answer">
                            Anda dapat membayar angsuran melalui transfer bank (BCA, BNI, BRI, Mandiri), datang langsung ke kantor, atau melalui fitur upload bukti pembayaran di Member Area website kami.
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="faq-item">
                        <button onclick="toggleFaq(this)" class="faq-trigger" type="button">
                            <span class="faq-question">Apakah simpanan saya aman?</span>
                            <svg class="faq-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="faq-answer">
                            Ya, 100% aman. Koperasi kami berbadan hukum dan diawasi langsung oleh Kementerian Koperasi dan UKM RI. Laporan keuangan disusun secara transparan dan diaudit setiap tahun melalui Rapat Anggota Tahunan (RAT).
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="faq-item">
                        <button onclick="toggleFaq(this)" class="faq-trigger" type="button">
                            <span class="faq-question">Apa itu SHU dan bagaimana cara mendapatkannya?</span>
                            <svg class="faq-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="faq-answer">
                            SHU (Sisa Hasil Usaha) adalah pembagian laba koperasi yang diberikan kepada seluruh anggota secara proporsional berdasarkan kontribusi simpanan dan transaksi selama satu tahun buku. SHU dibagikan setiap akhir tahun setelah RAT.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================ -->
        <!-- FOOTER -->
        <!-- ============================================ -->
        <footer class="landing-footer">
            <div class="landing-container">
                <div class="footer-grid">
                    <div class="footer-brand-col">
                        <div class="footer-brand">
                            <img src="{{ asset('images/logo/sarasehan-logo-white.png') }}" alt="Koperasi Sarasehan" class="footer-logo-full">
                        </div>
                        <p class="footer-desc">
                            Koperasi Simpan Pinjam yang berkomitmen memajukan kesejahteraan anggota dengan prinsip kekeluargaan, gotong royong, dan transparansi keuangan secara digital.
                        </p>
                        <div class="footer-socials">
                            <a href="#" class="footer-social-link" aria-label="Facebook">
                                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="#" class="footer-social-link" aria-label="Pinterest">
                                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12.017 24c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001 12.017.001z"/></svg>
                            </a>
                        </div>
                    </div>
                    <div>
                        <h4 class="footer-col-title">Informasi</h4>
                        <ul class="footer-links">
                            <li><a href="#tentang">Profil Koperasi</a></li>
                            <li><a href="#">Struktur Organisasi</a></li>
                            <li><a href="#">Laporan SHU Tahunan</a></li>
                            <li><a href="#faq">FAQ</a></li>
                            <li><a href="#">Syarat &amp; Ketentuan</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="footer-col-title">Hubungi Kami</h4>
                        <ul class="footer-contacts">
                            <li class="is-top">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Jl. Nusa Kambangan No. 123, Denpasar Barat, Bali
                            </li>
                            <li>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                (021) 1234-5678
                            </li>
                            <li>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                info@koperasisarasehan.com
                            </li>
                            <li>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Senin - Jumat, 08.00 - 16.00 WITA
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; {{ date('Y') }} Koperasi Sarasehan. Hak Cipta Dilindungi Undang-Undang.</p>
                    <p>Diawasi oleh Kementerian Koperasi dan UKM Republik Indonesia</p>
                </div>
            </div>
        </footer>

        <!-- Floating WhatsApp -->
        <a href="https://wa.me/6281234567890" target="_blank" class="whatsapp-fab" aria-label="Chat WhatsApp">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            Butuh Bantuan?
        </a>

        <!-- ============================================ -->
        <!-- SCRIPTS -->
        <!-- ============================================ -->
        <script>
            // Navbar scroll effect
            const mainNav = document.getElementById('mainNav');

            window.addEventListener('scroll', () => {
                if (window.scrollY > 80) {
                    mainNav.classList.remove('nav-transparent');
                    mainNav.classList.add('nav-solid');
                } else {
                    mainNav.classList.add('nav-transparent');
                    mainNav.classList.remove('nav-solid');
                }
            });

            // FAQ accordion
            function toggleFaq(btn) {
                const answer = btn.nextElementSibling;
                const chevron = btn.querySelector('.faq-chevron');

                // Close others
                document.querySelectorAll('.faq-answer.open').forEach(a => {
                    if (a !== answer) {
                        a.classList.remove('open');
                        a.previousElementSibling.querySelector('.faq-chevron').classList.remove('rotated');
                    }
                });

                answer.classList.toggle('open');
                chevron.classList.toggle('rotated');
            }

            // Calculator
            document.getElementById('simulasiForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const amount = parseFloat(document.getElementById('loanAmount').value);
                const rate = parseFloat(document.getElementById('loanRate').value);
                const tenor = parseInt(document.getElementById('loanTenor').value);

                if (isNaN(amount) || isNaN(rate) || isNaN(tenor) || amount <= 0 || tenor <= 0) return;

                let sisaHutang = amount;
                let tableHTML = `
                    <table class="sim-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Angsuran Pokok</th>
                                <th>Angsuran Bunga</th>
                                <th>Total Angsuran</th>
                                <th>Sisa Hutang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="sim-row-initial">
                                <td class="sim-dash-center">-</td>
                                <td class="sim-dash">-</td>
                                <td class="sim-dash">-</td>
                                <td class="sim-dash">-</td>
                                <td class="sim-remain-initial">Rp ${sisaHutang.toLocaleString('id-ID')}</td>
                            </tr>
                `;

                const pokokBase = Math.ceil(amount / tenor / 1000) * 1000;

                for (let i = 1; i <= tenor; i++) {
                    let pokok = (i === tenor) ? sisaHutang : Math.min(pokokBase, sisaHutang);
                    let bunga = Math.round(sisaHutang * (rate / 100) / 12);
                    let total = pokok + bunga;

                    sisaHutang -= pokok;
                    if (sisaHutang < 0) sisaHutang = 0;

                    tableHTML += `
                        <tr>
                            <td class="sim-no">${i}</td>
                            <td>Rp ${pokok.toLocaleString('id-ID')}</td>
                            <td>Rp ${bunga.toLocaleString('id-ID')}</td>
                            <td class="sim-total">Rp ${total.toLocaleString('id-ID')}</td>
                            <td class="sim-remain">Rp ${sisaHutang.toLocaleString('id-ID')}</td>
                        </tr>
                    `;
                }

                tableHTML += `</tbody></table>`;
                document.getElementById('simulationResult').innerHTML = tableHTML;
                document.getElementById('resultSection').classList.remove('is-hidden');

                setTimeout(() => {
                    document.getElementById('resultSection').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }, 100);
            });

            document.getElementById('closeResult').addEventListener('click', function() {
                document.getElementById('resultSection').classList.add('is-hidden');
            });
        </script>

    </body>
</html>
