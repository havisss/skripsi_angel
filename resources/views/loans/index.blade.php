<x-app-layout>
    <x-slot name="header">
        Detail pinjaman
    </x-slot>

    <div class="page-stack page-stack--lg">

        @if(session('success'))
            <div class="alert alert--bar-success alert--bar-compact" role="status">
                <div class="alert-row">
                    <div class="alert-icon alert-icon--green">
                        <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="alert-body">
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert--bar-error alert--bar-compact" role="alert">
                <div class="alert-row">
                    <div class="alert-icon alert-icon--red">
                        <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path></svg>
                    </div>
                    <div class="alert-body">
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="card card--2xl card--flex">
            <div class="card-header card-header--tall">
                <div class="card-title-group">
                    <div class="card-header-icon">
                        <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <h3 class="card-title">Daftar pinjaman Anda</h3>
                </div>
                <a href="{{ route('loans.create') }}" class="btn btn-kop btn-sm">
                    <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                    Ajukan baru
                </a>
            </div>

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal pengajuan</th>
                            <th>Plafon (pokok)</th>
                            <th>Tenor</th>
                            <th class="text-center">Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loans as $loan)
                        <tr>
                            <td class="whitespace-nowrap">
                                <div class="table-cell-title font-mono-num">{{ $loan->created_at->format('d M Y') }}</div>
                                <div class="table-cell-sub">{{ $loan->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="table-cell-title font-mono-num whitespace-nowrap">
                                Rp {{ number_format($loan->principal_amount, 0, ',', '.') }}
                            </td>
                            <td class="text-muted font-mono-num whitespace-nowrap">
                                {{ $loan->rule->tenor_months }} bulan
                            </td>
                            <td class="text-center whitespace-nowrap">
                                @if($loan->status === 'pending')
                                    <span class="badge badge--yellow">
                                        <span class="badge-dot" aria-hidden="true"></span>
                                        Menunggu persetujuan
                                    </span>
                                @elseif($loan->status === 'approved')
                                    <span class="badge badge--blue">
                                        Aktif berjalan
                                    </span>
                                @elseif($loan->status === 'paid_off')
                                    <span class="badge badge--green">
                                        <svg class="icon-xs" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                                        Lunas
                                    </span>
                                @else
                                    <span class="badge badge--red">
                                        <svg class="icon-xs" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Ditolak
                                    </span>
                                    @if($loan->rejection_note)
                                        <div class="rejection-note truncate" title="{{ $loan->rejection_note }}">{{ $loan->rejection_note }}</div>
                                    @endif
                                @endif
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('loans.show', $loan->id) }}" class="btn-icon" title="Lihat detail dan cicilan" aria-label="Lihat detail dan cicilan">
                                    <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="table-empty">
                                <div class="table-empty-icon">
                                    <svg class="icon-xl" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <p class="table-cell-title">Belum ada riwayat pinjaman</p>
                                <p class="table-cell-sub mt-1">Ajukan pinjaman pertama sesuai kebutuhan Anda</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
