<x-app-layout>
    <x-slot name="header">
        <h2 class="page-header-title">Ringkasan akun</h2>
    </x-slot>

    <div class="page-section">
        <div class="page-inner">

            @if (session('error'))
                <div class="alert alert--bar-error" role="alert">
                    <div class="alert-row">
                        <div class="alert-icon alert-icon--red">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div class="alert-body">
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert--bar-success" role="status">
                    <div class="alert-row">
                        <div class="alert-icon alert-icon--green">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="alert-body">
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Overview Header -->
            <div class="overview-banner">
                <div>
                    <h3 class="overview-title">Ringkasan akun · {{ explode(' ', $user->name)[0] }}</h3>
                    <p class="overview-subtitle">Ringkasan saldo simpanan dan status pinjaman aktif</p>
                </div>
                <div class="overview-actions">
                    <p class="overview-date overview-date--desktop">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                    <a href="{{ route('loans.create') }}" class="btn btn-kop">
                        <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                        Ajukan pinjaman
                    </a>
                </div>
            </div>

            <!-- Financial Summary Grid -->
            <div class="stats-grid-4">

                <!-- Simpanan Pokok -->
                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon stat-icon--blue">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="badge badge--square badge--blue">Wajib 1x</span>
                    </div>
                    <div>
                        <p class="stat-label">Simpanan pokok</p>
                        <h4 class="stat-value">Rp{{ number_format($user->balance_pokok, 0, ',', '.') }}</h4>
                    </div>
                </div>

                <!-- Simpanan Wajib -->
                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon stat-icon--green">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="badge badge--square badge--green">Rutin bulanan</span>
                    </div>
                    <div>
                        <p class="stat-label">Simpanan wajib</p>
                        <h4 class="stat-value">Rp{{ number_format($user->balance_wajib, 0, ',', '.') }}</h4>
                    </div>
                </div>

                <!-- Simpanan Sukarela -->
                <div class="stat-card">
                    <div class="stat-card-top">
                        <div class="stat-icon stat-icon--kop">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </div>
                        <span class="badge badge--square badge--kop">Bebas tarik</span>
                    </div>
                    <div>
                        <p class="stat-label">Simpanan sukarela</p>
                        <h4 class="stat-value">Rp{{ number_format($user->balance_sukarela, 0, ',', '.') }}</h4>
                    </div>
                </div>

                <!-- Pinjaman Aktif -->
                <div class="stat-card {{ $activeLoan ? 'stat-card--alert' : '' }}">
                    <div class="stat-card-top">
                        <div class="stat-icon {{ $activeLoan ? 'stat-icon--red' : 'stat-icon--gray' }}">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        @if($activeLoan)
                            @if($activeLoan->status === 'pending')
                                <span class="badge badge--square badge--orange-stat">Menunggu</span>
                            @elseif($activeLoan->status === 'approved')
                                <span class="badge badge--square badge--blue-stat">Disetujui</span>
                            @else
                                <span class="badge badge--square badge--red-stat">Berjalan</span>
                            @endif
                        @else
                            <span class="badge badge--square badge--gray">Nihil</span>
                        @endif
                    </div>
                    <div>
                        <p class="stat-label">Pinjaman aktif</p>
                        <h4 class="stat-value">
                            @if($activeLoan) Rp{{ number_format($activeLoan->principal_amount, 0, ',', '.') }} @else Rp0 @endif
                        </h4>
                    </div>
                </div>

            </div>

            <!-- Additional Info Grid -->
            <div class="dashboard-info-grid">

                <!-- Tagihan Terdekat -->
                <div class="card card--2xl card--flex">
                    <div class="card-header card-header--bordered">
                        <div class="card-title-group--sm">
                            <svg class="icon-md text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <h3 class="card-title card-title--dark">Tagihan terdekat</h3>
                        </div>
                        @if($nextInstallment)
                            <span class="badge badge--red">Jatuh tempo</span>
                        @endif
                    </div>

                    <div class="dashboard-card-body">
                        @if($nextInstallment)
                            <div class="due-card-box">
                                <p class="due-label">Jatuh tempo</p>
                                <p class="due-date">{{ \Carbon\Carbon::parse($nextInstallment->due_date)->format('d F Y') }}</p>

                                <p class="due-label">Total tagihan</p>
                                <p class="due-amount">Rp{{ number_format($nextInstallment->amount_principal + $nextInstallment->amount_interest, 0, ',', '.') }}</p>

                                <a href="{{ route('loans.show', $nextInstallment->loan_id) }}" class="btn btn-red-solid btn-full">
                                    Bayar sekarang
                                </a>
                            </div>
                        @else
                            <div class="empty-state-box">
                                <div class="empty-state-icon">
                                    <svg class="icon-xl" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h4 class="empty-state-title">Tidak ada tagihan berjalan</h4>
                                <p class="empty-state-text">Anda tidak memiliki tagihan dalam waktu dekat</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Status Pinjaman -->
                <div class="card card--2xl card--flex">
                    <div class="card-header card-header--bordered">
                        <div class="card-title-group--sm">
                            <svg class="icon-md text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <h3 class="card-title card-title--dark">Status pinjaman</h3>
                        </div>
                    </div>

                    <div class="dashboard-card-body">
                        @if($activeLoan)
                            <div class="loan-status-box">
                                <div class="loan-status-head">
                                    <div>
                                        <p class="loan-status-label">Total pinjaman</p>
                                        <p class="loan-status-amount">Rp{{ number_format($activeLoan->principal_amount, 0, ',', '.') }}</p>
                                    </div>
                                </div>

                                <div class="loan-meta-grid">
                                    <div class="loan-meta-tile">
                                        <p class="loan-meta-label">Tenor</p>
                                        <p class="loan-meta-value">{{ $activeLoan->rule->tenor_months }} bulan</p>
                                    </div>
                                    <div class="loan-meta-tile">
                                        <p class="loan-meta-label">Tanggal pengajuan</p>
                                        <p class="loan-meta-value">{{ \Carbon\Carbon::parse($activeLoan->created_at)->format('d M Y') }}</p>
                                    </div>
                                </div>

                                @if($activeLoan->status == 'active')
                                    @php
                                        $totalInst = $activeLoan->installments->count();
                                        $paidInst = $activeLoan->installments->where('status', 'paid')->count();
                                        $prog = $totalInst > 0 ? ($paidInst / $totalInst) * 100 : 0;
                                    @endphp
                                    <div class="mb-4">
                                        <div class="progress-meta">
                                            <span>Progres pembayaran</span>
                                            <span>{{ $paidInst }} / {{ $totalInst }} bulan</span>
                                        </div>
                                        <div class="progress-bar progress-bar--sm">
                                            <div class="progress-bar-fill progress-bar-fill--teal" style="width: {{ $prog }}%"></div>
                                        </div>
                                    </div>
                                @endif

                                <a href="{{ route('loans.show', $activeLoan->id) }}" class="btn btn-outline-gray btn-outline-gray--lg btn-full">
                                    Lihat detail pinjaman
                                </a>
                            </div>
                        @else
                            <div class="empty-state-box">
                                <div class="empty-state-icon">
                                    <svg class="icon-xl" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </div>
                                <h4 class="empty-state-title">Belum ada pinjaman</h4>
                                <p class="empty-state-text mb-4">Ajukan pinjaman pertama sesuai plafon yang tersedia</p>
                                <a href="{{ route('loans.create') }}" class="btn btn-kop btn-kop--simple">
                                    Mulai pengajuan
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
