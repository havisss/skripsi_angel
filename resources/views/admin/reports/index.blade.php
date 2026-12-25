<x-app-layout>
    <x-slot name="header">
        Laporan dan ekspor
    </x-slot>

    <div class="page-stack">
        <!-- Summary Cards -->
        <div class="report-kpi-grid">
            <div class="report-kpi-card">
                <div class="report-kpi-icon">
                    <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div>
                    <p class="report-kpi-label">Total nasabah</p>
                    <h3 class="report-kpi-val">{{ $totalMembers }}</h3>
                </div>
            </div>

            <div class="report-kpi-card">
                <div class="report-kpi-icon">
                    <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="report-kpi-label">Total simpanan</p>
                    <h3 class="report-kpi-val">Rp{{ number_format($totalSavings, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="report-kpi-card">
                <div class="report-kpi-icon">
                    <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <div>
                    <p class="report-kpi-label">Pinjaman beredar</p>
                    <h3 class="report-kpi-val">Rp{{ number_format($totalLoansDisbursed, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="report-kpi-card">
                <div class="report-kpi-icon">
                    <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <div>
                    <p class="report-kpi-label">Pinjaman aktif</p>
                    <h3 class="report-kpi-val">{{ $activeLoansCount }}</h3>
                </div>
            </div>
        </div>

        <!-- Export Actions -->
        <div class="card card--padded">
            <h3 class="card-title card-title--lg mb-4">Ekspor laporan CSV</h3>

            <div class="export-grid">
                <div class="export-card export-card--orange">
                    <div class="export-card-inner">
                        <div class="export-icon">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h4 class="export-title">Laporan pinjaman</h4>
                        <p class="export-desc">Data pengajuan pinjaman, tenor, potongan administrasi, asuransi, dan status terkini seluruh pinjaman nasabah.</p>
                        <a href="{{ route('admin.reports.loans') }}" class="btn btn-dark--export">
                            <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Unduh CSV
                        </a>
                    </div>
                </div>

                <div class="export-card export-card--green">
                    <div class="export-card-inner">
                        <div class="export-icon">
                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h4 class="export-title">Laporan simpanan</h4>
                        <p class="export-desc">Rekapitulasi transaksi simpanan pokok, simpanan wajib, dan simpanan sukarela dari seluruh nasabah koperasi.</p>
                        <a href="{{ route('admin.reports.savings') }}" class="btn btn-dark--export">
                            <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Unduh CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
