<x-app-layout>
    <x-slot name="header">
        Verifikasi pembayaran
    </x-slot>

    <div class="page-stack">
        @if(session('success'))
            <div class="alert alert--soft-success" role="status">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert--soft-error" role="alert">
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
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nasabah</th>
                            <th>Jenis</th>
                            <th class="text-right">Nominal</th>
                            <th>Bukti transfer</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                        <tr class="{{ $trx->status === 'pending' ? 'row-pending-highlight' : '' }}">
                            <td class="text-dark font-mono-num whitespace-nowrap">{{ $trx->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <div class="table-cell-title">{{ $trx->user->name }}</div>
                                <div class="table-cell-sub">{{ $trx->user->email }}</div>
                            </td>
                            <td class="text-dark text-capitalize">Simpanan {{ $trx->type }}</td>
                            <td class="table-cell-title font-mono-num text-right whitespace-nowrap">Rp{{ number_format($trx->amount, 0, ',', '.') }}</td>
                            <td>
                                @if($trx->proof_of_payment)
                                    <a href="{{ asset('storage/' . $trx->proof_of_payment) }}" target="_blank" class="btn btn-soft-blue">
                                        <svg class="icon-sm text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-muted-light text-xs">Tidak ada</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($trx->status === 'pending')
                                    <span class="badge badge--yellow">Menunggu</span>
                                @elseif($trx->status === 'approved')
                                    <span class="badge badge--green">Disetujui</span>
                                @else
                                    <span class="badge badge--red">Ditolak</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($trx->status === 'pending')
                                <div class="inline-actions inline-actions--center">
                                    <form action="{{ route('admin.savings.approve', $trx->id) }}" method="POST" onsubmit="return confirm('Setujui dan masukkan ke saldo nasabah?');">
                                        @csrf
                                        <button type="submit" class="btn btn-green btn-xs">
                                            Validasi
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.savings.reject', $trx->id) }}" method="POST" onsubmit="return confirm('Tolak setoran ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-red btn-xs">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                                @else
                                    <span class="text-muted-light text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="table-empty--sm">Belum ada transaksi simpanan baru</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($transactions->hasPages())
            <div class="card-pagination">
                {{ $transactions->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
