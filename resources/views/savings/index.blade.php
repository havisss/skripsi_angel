<x-app-layout>
    <x-slot name="header">
        Simpanan
    </x-slot>

    <div class="page-stack page-stack--lg">

        @if(session('success'))
            <div class="alert alert--success alert--success-rect" role="status">
                {{ session('success') }}
            </div>
        @endif

        <!-- Layout 2 Kolom: Ringkasan Saldo & Buku Besar -->
        <div class="split-grid-1-2">

            <!-- Ringkasan Saldo -->
            <div class="col-span-1-lg page-stack">
                <div class="balance-hero-card">
                    <div class="balance-hero-inner">
                        <p class="balance-hero-label">Total saldo simpanan</p>
                        <h2 class="balance-hero-amount">Rp {{ number_format($user->balance_pokok + $user->balance_wajib + $user->balance_sukarela, 0, ',', '.') }}</h2>

                        <div class="balance-breakdown">
                            <div class="balance-row">
                                <div class="balance-row-label">
                                    <span class="balance-dot balance-dot--blue" aria-hidden="true"></span>
                                    <span>Simpanan pokok</span>
                                </div>
                                <span class="balance-row-val">Rp {{ number_format($user->balance_pokok, 0, ',', '.') }}</span>
                            </div>
                            <div class="balance-row">
                                <div class="balance-row-label">
                                    <span class="balance-dot balance-dot--orange" aria-hidden="true"></span>
                                    <span>Simpanan wajib</span>
                                </div>
                                <span class="balance-row-val">Rp {{ number_format($user->balance_wajib, 0, ',', '.') }}</span>
                            </div>
                            <div class="balance-row">
                                <div class="balance-row-label">
                                    <span class="balance-dot balance-dot--green" aria-hidden="true"></span>
                                    <span>Simpanan sukarela</span>
                                </div>
                                <span class="balance-row-val">Rp {{ number_format($user->balance_sukarela, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Setoran -->
                <div class="card card--2xl">
                    <div class="card-header card-header--tall">
                        <div class="card-title-group">
                            <div class="card-header-icon">
                                <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                            <h3 class="card-title">Setor simpanan</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert--bar-error alert--bar-compact mb-4" role="alert">
                                <div class="alert-row">
                                    <div class="alert-icon alert-icon--red">
                                        <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path></svg>
                                    </div>
                                    <div class="alert-body">
                                        <ul class="alert-list">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('savings.store') }}" method="POST" enctype="multipart/form-data" class="form-stack form-stack--md">
                            @csrf
                            <div>
                                <label for="saving_type" class="form-label">Jenis simpanan</label>
                                <select id="saving_type" name="type" class="form-select" required>
                                    <option value="wajib">Simpanan wajib</option>
                                    <option value="sukarela">Simpanan sukarela</option>
                                </select>
                            </div>

                            <div>
                                <label for="saving_amount" class="form-label">Nominal setoran (min. Rp 10.000)</label>
                                <div class="input-affix">
                                    <span class="input-prefix">Rp</span>
                                    <input id="saving_amount" type="number" name="amount" min="10000" class="form-input form-input--with-prefix" placeholder="0" required>
                                </div>
                            </div>

                            <div>
                                <label for="saving_proof" class="form-label">Bukti transfer</label>
                                <input id="saving_proof" type="file" name="proof_of_payment" accept="image/*" class="form-file" required>
                            </div>

                            <button type="submit" class="btn btn-kop btn-full mt-2">
                                <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Kirim pengajuan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Riwayat / Buku Besar -->
            <div class="col-span-2-lg">
                <div class="card card--2xl card--fill">
                    <div class="card-header card-header--tall">
                        <div class="card-title-group">
                            <div class="card-header-icon">
                                <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            </div>
                            <h3 class="card-title">Buku besar simpanan</h3>
                        </div>
                    </div>

                    <div class="table-scroll">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Transaksi</th>
                                    <th class="text-right">Nominal</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $trx)
                                <tr>
                                    <td class="whitespace-nowrap">
                                        <div class="table-cell-title font-mono-num">{{ $trx->created_at->format('d M Y') }}</div>
                                        <div class="table-cell-sub">{{ $trx->created_at->format('H:i') }} WIB</div>
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <div class="table-cell-title text-capitalize">
                                            {{ $trx->note ? $trx->note : 'Simpanan ' . $trx->type }}
                                        </div>
                                        <div class="mt-1">
                                            @if($trx->type_trx === 'credit')
                                                @if(str_contains(strtolower($trx->note), 'shu'))
                                                    <span class="trx-type-tag trx-type-tag--blue">SHU ditransfer</span>
                                                @else
                                                    <span class="trx-type-tag trx-type-tag--green">Setoran masuk</span>
                                                @endif
                                            @else
                                                <span class="trx-type-tag trx-type-tag--red">Penarikan</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="font-medium font-mono-num text-right whitespace-nowrap">
                                        @if($trx->type_trx === 'credit')
                                            <span class="text-green">+ Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-red">- Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center whitespace-nowrap">
                                        @if($trx->status === 'pending')
                                            <span class="badge badge--yellow">
                                                <span class="badge-dot" aria-hidden="true"></span>
                                                Menunggu
                                            </span>
                                        @elseif($trx->status === 'approved')
                                            <span class="badge badge--green">
                                                <svg class="icon-xs" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                                                Berhasil
                                            </span>
                                        @else
                                            <span class="badge badge--red">
                                                <svg class="icon-xs" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="table-empty">
                                        <div class="table-empty-icon">
                                            <svg class="icon-xl" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <p class="table-cell-title">Belum ada riwayat transaksi</p>
                                        <p class="table-cell-sub mt-1">Ajukan setoran simpanan untuk mulai mencatat buku besar</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
