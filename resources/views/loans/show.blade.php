<x-app-layout>
    <x-slot name="header">
        Detail pinjaman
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

        @if ($errors->any())
            <div class="alert alert--error" role="alert">
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card card--padded">
            <h3 class="card-title card-title--lg mb-4">Informasi pinjaman</h3>
            <div class="loan-summary-grid">
                <div>
                    <p class="loan-summary-label">Plafon</p>
                    <p class="loan-summary-val">Rp{{ number_format($loan->principal_amount, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="loan-summary-label">Tenor</p>
                    <p class="loan-summary-val">{{ $loan->rule->tenor_months }} bulan</p>
                </div>
                <div>
                    <p class="loan-summary-label">Status</p>
                    @if($loan->status === 'active')
                        <span class="badge badge--green">Aktif</span>
                    @elseif($loan->status === 'paid_off')
                        <span class="badge badge--blue">Lunas</span>
                    @else
                        <span class="badge badge--gray">{{ ucfirst($loan->status) }}</span>
                    @endif
                </div>
                <div>
                    <p class="loan-summary-label">Sisa utang pokok</p>
                    @php
                        $paidPrincipal = $loan->installments->where('status', 'paid')->sum('amount_principal');
                        $remainingPrincipal = $loan->principal_amount - $paidPrincipal;
                    @endphp
                    <p class="loan-summary-val loan-summary-val--red">Rp{{ number_format($remainingPrincipal, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="mt-6">
                <div class="progress-bar">
                    @php
                        $progress = $loan->principal_amount > 0 ? ($paidPrincipal / $loan->principal_amount) * 100 : 0;
                    @endphp
                    <div class="progress-bar-fill progress-bar-fill--blue" style="width: {{ $progress }}%"></div>
                </div>
                <p class="text-xs text-muted font-mono-num mt-2 text-right">{{ number_format($progress, 1) }}% lunas</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title card-title--lg">Jadwal angsuran</h3>
            </div>

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Cicilan ke</th>
                            <th>Jatuh tempo</th>
                            <th>Pokok + bunga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($loan->installments as $index => $inst)
                            @php
                                $isOverdue = $inst->status === 'unpaid' && \Carbon\Carbon::parse($inst->due_date)->isPast();
                            @endphp
                            <tr>
                                <td>
                                    <div class="table-cell-title font-mono-num">{{ $index + 1 }}</div>
                                </td>
                                <td>
                                    <div class="text-sm font-mono-num {{ $isOverdue ? 'text-red font-medium' : 'text-muted' }}">
                                        {{ \Carbon\Carbon::parse($inst->due_date)->format('d M Y') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="table-cell-title font-mono-num">Rp{{ number_format($inst->amount_principal + $inst->amount_interest, 0, ',', '.') }}</div>
                                    <div class="table-cell-sub">Pokok Rp{{ number_format($inst->amount_principal, 0, ',', '.') }} · Bunga Rp{{ number_format($inst->amount_interest, 0, ',', '.') }}</div>
                                </td>
                                <td>
                                    @if($inst->status === 'paid')
                                        <span class="badge badge--green">Lunas</span>
                                    @elseif($inst->proof_of_payment)
                                        <span class="badge badge--yellow">Menunggu validasi</span>
                                    @else
                                        <span class="badge badge--red">Belum dibayar</span>
                                    @endif
                                </td>
                                <td>
                                    @if($inst->status === 'paid')
                                        <span class="text-xs text-muted font-mono-num">Dibayar {{ \Carbon\Carbon::parse($inst->paid_at)->format('d/m/Y') }}</span>
                                    @elseif($inst->proof_of_payment)
                                        <a href="{{ asset('storage/' . $inst->proof_of_payment) }}" target="_blank" class="text-xs font-medium link-blue">Lihat bukti</a>
                                    @else
                                        <form action="{{ route('installments.pay', $inst->id) }}" method="POST" enctype="multipart/form-data" class="inline-pay-form">
                                            @csrf
                                            <input type="file" name="proof_of_payment" required accept="image/*" class="form-file form-file--blue" />
                                            <button type="submit" class="btn btn-kop btn-xs">
                                                Bayar
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
