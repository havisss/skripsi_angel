<x-app-layout>
    <x-slot name="header">
        <h2 class="page-header-title">Dashboard administrator</h2>
    </x-slot>

    <div class="page-section">
        <div class="page-inner">

            <!-- Header Section -->
            <div class="overview-banner">
                <div>
                    <h3 class="overview-title">Ringkasan operasional</h3>
                    <p class="overview-subtitle">Pantau aktivitas koperasi dan antrean verifikasi nasabah</p>
                </div>
                <div class="overview-actions">
                    <p class="overview-date">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>

            <!-- Metrics Grid -->
            <div class="admin-metrics-grid">
                <!-- Total Nasabah -->
                <div class="metric-card">
                    <div>
                        <p class="metric-label">Total nasabah aktif</p>
                        <h4 class="metric-value">{{ $totalMembers }}</h4>
                    </div>
                    <div class="metric-icon metric-icon--blue-soft">
                        <svg class="icon-lg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>

                <!-- Pengajuan Pinjaman -->
                <a href="{{ route('admin.loans.index') }}" class="metric-card {{ $pendingLoans > 0 ? 'metric-card--orange' : '' }}">
                    <div>
                        <p class="metric-label">Pengajuan pinjaman</p>
                        <div class="metric-val-row">
                            <h4 class="metric-value">{{ $pendingLoans }}</h4>
                            @if($pendingLoans > 0)
                                <span class="metric-note metric-note--orange">Menunggu tinjauan</span>
                            @endif
                        </div>
                    </div>
                    <div class="metric-icon {{ $pendingLoans > 0 ? 'metric-icon--orange' : 'metric-icon--gray' }}">
                        <svg class="icon-lg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                </a>

                <!-- Verifikasi Pembayaran -->
                @php
                    $totalPendingPayments = $pendingSavings + $pendingInstallments;
                @endphp
                <a href="{{ route('admin.savings.index') }}" class="metric-card {{ $totalPendingPayments > 0 ? 'metric-card--blue' : '' }}">
                    <div>
                        <p class="metric-label">Verifikasi pembayaran</p>
                        <div class="metric-val-row">
                            <h4 class="metric-value">{{ $totalPendingPayments }}</h4>
                            @if($totalPendingPayments > 0)
                                <span class="metric-note metric-note--blue" title="Setoran: {{ $pendingSavings }} | Cicilan: {{ $pendingInstallments }}">Perlu validasi</span>
                            @endif
                        </div>
                    </div>
                    <div class="metric-icon {{ $totalPendingPayments > 0 ? 'metric-icon--blue' : 'metric-icon--gray' }}">
                        <svg class="icon-lg" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </a>
            </div>

            <!-- Aksi cepat -->
            <div class="card card--2xl">
                <div class="card-header card-header--bordered card-header--tall">
                    <h3 class="card-title card-title--dark">Aksi cepat</h3>
                </div>
                <div class="quick-actions-grid">
                    <a href="{{ route('admin.users.index') }}" class="quick-action-tile">
                        <div class="quick-action-icon">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        </div>
                        <div>
                            <p class="quick-action-title">Kelola anggota</p>
                            <p class="quick-action-sub">Verifikasi dan data akun</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.rules.index') }}" class="quick-action-tile">
                        <div class="quick-action-icon">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="quick-action-title">Master paket</p>
                            <p class="quick-action-sub">Atur bunga dan tenor</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.reports.index') }}" class="quick-action-tile">
                        <div class="quick-action-icon">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div>
                            <p class="quick-action-title">Laporan</p>
                            <p class="quick-action-sub">Ekspor laporan PDF</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.shu.index') }}" class="quick-action-tile">
                        <div class="quick-action-icon">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="quick-action-title">Kelola SHU</p>
                            <p class="quick-action-sub">Tutup buku dan bagi hasil</p>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
