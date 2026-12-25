<x-app-layout>
    <x-slot name="header">
        Verifikasi pembayaran
    </x-slot>

    <div class="page-stack">
        @if (session('success'))
            <div class="alert alert--success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert--error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="payment-tabs-bar">
                @php
                    $pendingSavingsCount = \App\Models\SavingsTransaction::where('status', 'pending')->count();
                    $pendingInstallmentsCount = \App\Models\Installment::whereNotNull('proof_of_payment')->where('status', 'unpaid')->count();
                @endphp
                <nav class="payment-tabs">
                    <a href="{{ route('admin.savings.index') }}" class="payment-tab {{ request()->routeIs('admin.savings.index') ? 'is-active' : '' }}">
                        Setoran simpanan
                        @if($pendingSavingsCount > 0)
                            <span class="payment-tab-count">
                                {{ $pendingSavingsCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('admin.installments.index') }}" class="payment-tab {{ request()->routeIs('admin.installments.index') ? 'is-active' : '' }}">
                        Pembayaran cicilan
                        @if($pendingInstallmentsCount > 0)
                            <span class="payment-tab-count payment-tab-count--orange">
                                {{ $pendingInstallmentsCount }}
                            </span>
                        @endif
                    </a>
                </nav>
            </div>

            <div class="table-scroll">
                @if($installments->count() > 0)
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tanggal unggah</th>
                                <th>Nasabah dan pinjaman</th>
                                <th>Jatuh tempo</th>
                                <th class="text-right">Nominal</th>
                                <th>Bukti transfer</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($installments as $inst)
                                <tr>
                                    <td class="align-top text-sm text-muted font-mono-num whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($inst->updated_at)->format('d M Y H:i') }}
                                    </td>
                                    <td class="align-top">
                                        <div class="table-cell-title">{{ $inst->loan->user->name }}</div>
                                        <div class="table-cell-sub">{{ $inst->loan->user->email }}</div>
                                        <a href="{{ route('admin.users.show', $inst->loan->user_id) }}" class="text-xs font-medium mt-1 is-block link-blue">Lihat detail nasabah</a>
                                    </td>
                                    <td class="align-top text-sm text-muted font-mono-num whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($inst->due_date)->format('d M Y') }}
                                    </td>
                                    <td class="align-top text-right whitespace-nowrap">
                                        <div class="table-cell-title font-mono-num">Rp{{ number_format($inst->amount_principal + $inst->amount_interest, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="align-top">
                                        <a href="{{ asset('storage/' . $inst->proof_of_payment) }}" target="_blank" class="btn btn-soft-blue">
                                            <svg class="icon-sm text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            Lihat
                                        </a>
                                    </td>
                                    <td class="align-top">
                                        @if($inst->status === 'unpaid')
                                        <div class="inline-actions">
                                            <form action="{{ route('admin.installments.approve', $inst->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-green btn-xs">Setujui</button>
                                            </form>
                                            <form action="{{ route('admin.installments.reject', $inst->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-red btn-xs" onclick="return confirm('Tolak dan minta nasabah upload ulang?')">Tolak</button>
                                            </form>
                                        </div>
                                        @else
                                        <span class="badge badge--green">Sudah divalidasi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if($installments->hasPages())
                        <div class="card-pagination">
                            {{ $installments->links() }}
                        </div>
                    @endif
                @else
                    <div class="table-empty">
                        <div class="table-empty-icon">
                            <svg class="icon-xl" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        </div>
                        <p class="table-cell-title">Belum ada antrean validasi cicilan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
