<x-app-layout>
    <x-slot name="header">
        Detail nasabah · {{ $user->name }}
    </x-slot>

    <div class="page-stack">
        <!-- Top Action Bar -->
        <div class="user-detail-topbar">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-gray">
                <svg class="icon-sm text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali ke daftar
            </a>
            <div>
                @if($user->is_active)
                    <span class="badge badge--green">Akun aktif</span>
                @else
                    @if($user->payment_proof)
                        <span class="badge badge--yellow">Menunggu verifikasi pendaftaran</span>
                    @else
                        <span class="badge badge--red">Akun nonaktif</span>
                    @endif
                @endif
            </div>
        </div>

        <!-- Profile & Bank Info Grid -->
        <div class="split-grid-1-2">
            <div class="user-profile-card">
                @if($user->profile_photo)
                    <img class="avatar-xl" src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}">
                @else
                    <div class="avatar-xl-fallback" aria-hidden="true">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                @endif

                <h3 class="user-profile-name">{{ $user->name }}</h3>
                <p class="user-profile-email">{{ $user->email }}</p>

                <div class="user-divider"></div>

                <div class="user-meta-list">
                    <div class="user-meta-row">
                        <span class="user-meta-key">Peran</span>
                        <span class="user-meta-role">{{ $user->role === 'admin' ? 'Admin' : 'Nasabah' }}</span>
                    </div>
                    <div class="user-meta-row">
                        <span class="user-meta-key">Tanggal daftar</span>
                        <span class="user-meta-date">{{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="bank-info-card col-span-2-lg">
                <div>
                    <h3 class="card-title card-title--dark flex-gap-2 mb-4">
                        <svg class="icon-md text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-10.5h16.5M2.25 9h19.5M4.5 12v6m3-6v6m3-6v6m3-6v6m3-6v6m3-6v6M3 5.25h18" />
                        </svg>
                        Rekening bank pencairan
                    </h3>
                    <div class="bank-info-grid">
                        <div class="bank-info-tile">
                            <span class="bank-info-label">Nama bank</span>
                            <span class="bank-info-value">{{ $user->bank_name ?? 'Belum diatur' }}</span>
                        </div>
                        <div class="bank-info-tile">
                            <span class="bank-info-label">Nomor rekening</span>
                            <span class="bank-info-value bank-info-value--tracked">{{ $user->bank_account_number ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                <p class="mt-4 text-xs text-muted-light">Data rekening digunakan untuk pencairan dana pinjaman saat disetujui</p>
            </div>
        </div>

        @if($user->ktp_photo || $user->payment_proof)
        <div class="card card--2xl card--padded">
            <h3 class="card-title card-title--dark flex-gap-2 mb-4">
                <svg class="icon-md text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Berkas pendaftaran awal
            </h3>

            <div class="reg-docs-grid">
                <div class="reg-doc-card">
                    <div>
                        <span class="bank-info-label mb-4">Foto KTP</span>
                        @if($user->ktp_photo)
                            <a href="{{ asset('storage/' . $user->ktp_photo) }}" target="_blank" class="doc-preview-link">
                                <img src="{{ asset('storage/' . $user->ktp_photo) }}" class="doc-preview-img" alt="Foto KTP">
                                <div class="doc-preview-overlay">Buka gambar asli</div>
                            </a>
                        @else
                            <p class="text-sm text-muted">Belum diunggah</p>
                        @endif
                    </div>
                </div>

                <div class="reg-doc-card">
                    <div>
                        <span class="bank-info-label mb-4">Bukti pembayaran pendaftaran (Rp 1.035.000)</span>
                        @if($user->payment_proof)
                            <a href="{{ asset('storage/' . $user->payment_proof) }}" target="_blank" class="doc-preview-link">
                                <img src="{{ asset('storage/' . $user->payment_proof) }}" class="doc-preview-img" alt="Bukti transfer">
                                <div class="doc-preview-overlay">Buka gambar asli</div>
                            </a>
                        @else
                            <p class="text-sm text-muted">Belum diunggah</p>
                        @endif
                    </div>
                </div>
            </div>

            @if(!$user->is_active && $user->payment_proof)
                <div class="verify-banner">
                    <div class="verify-banner-text">
                        <strong>Verifikasi pembayaran pendaftaran</strong>
                        Pastikan bukti pembayaran bernilai Rp 1.035.000 dan foto KTP valid sebelum mengaktifkan akun dan mengisi saldo awal.
                    </div>
                    <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-kop btn-kop--lg whitespace-nowrap" onclick="return confirm('Apakah Anda yakin ingin memverifikasi dan mengaktifkan akun ini? Tindakan ini akan secara otomatis mengisi saldo awal Simpanan Pokok & Wajib nasabah.')">
                            Verifikasi dan aktifkan
                        </button>
                    </form>
                </div>
            @endif
        </div>
        @endif

        <!-- Savings Balances Grid -->
        <div class="user-balance-grid">
            <div class="user-balance-card">
                <div>
                    <p class="user-balance-label">Simpanan pokok</p>
                    <h4 class="user-balance-val">Rp{{ number_format($user->balance_pokok, 0, ',', '.') }}</h4>
                </div>
                <div class="user-balance-icon">
                    <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.33l-7.5-5-7.5 5V21m16.5 0H3"></path></svg>
                </div>
            </div>

            <div class="user-balance-card">
                <div>
                    <p class="user-balance-label">Simpanan wajib</p>
                    <h4 class="user-balance-val">Rp{{ number_format($user->balance_wajib, 0, ',', '.') }}</h4>
                </div>
                <div class="user-balance-icon">
                    <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>

            <div class="user-balance-card">
                <div>
                    <p class="user-balance-label">Simpanan sukarela</p>
                    <h4 class="user-balance-val">Rp{{ number_format($user->balance_sukarela, 0, ',', '.') }}</h4>
                </div>
                <div class="user-balance-icon">
                    <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"></path></svg>
                </div>
            </div>

            @php
                $totalSavings = $user->balance_pokok + $user->balance_wajib + $user->balance_sukarela;
            @endphp
            <div class="user-balance-card user-balance-card--total">
                <div>
                    <p class="user-balance-label user-balance-label--total">Total simpanan</p>
                    <h4 class="user-balance-val user-balance-val--total">Rp{{ number_format($totalSavings, 0, ',', '.') }}</h4>
                </div>
                <div class="user-balance-icon user-balance-icon--white">
                    <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Savings Transaction History Table -->
        <div class="card card--2xl">
            <div class="card-header card-header--tall">
                <h3 class="card-title">Riwayat transaksi simpanan</h3>
            </div>

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th class="text-center">Arus</th>
                            <th class="text-right">Nominal</th>
                            <th class="text-center">Bukti transfer</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($savingsTransactions as $trx)
                        <tr>
                            <td class="text-dark font-mono-num">
                                {{ \Carbon\Carbon::parse($trx->created_at)->translatedFormat('d M Y') }}
                                <div class="table-cell-micro">{{ \Carbon\Carbon::parse($trx->created_at)->format('H:i') }} WIB</div>
                            </td>
                            <td class="align-middle">
                                <span class="text-capitalize font-medium text-dark">{{ $trx->note ? $trx->note : 'Simpanan ' . $trx->type }}</span>
                            </td>
                            <td class="text-center align-middle">
                                @if($trx->type_trx === 'credit')
                                    <span class="badge badge--green" title="Saldo masuk ke koperasi">Kredit</span>
                                @else
                                    <span class="badge badge--red" title="Penarikan saldo dari koperasi">Debet</span>
                                @endif
                            </td>
                            <td class="font-medium font-mono-num text-right align-middle {{ $trx->type_trx === 'credit' ? 'text-green' : 'text-red-soft' }}">
                                {{ $trx->type_trx === 'credit' ? '+' : '-' }} Rp{{ number_format($trx->amount, 0, ',', '.') }}
                            </td>
                            <td class="text-center align-middle">
                                @if($trx->proof_of_payment)
                                    <a href="{{ asset('storage/' . $trx->proof_of_payment) }}" target="_blank" class="doc-pill-link">
                                        <svg class="icon-xs text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.43 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        </svg>
                                        Lihat bukti
                                    </a>
                                @else
                                    <span class="text-muted-light text-xs">-</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @if($trx->status === 'pending')
                                    <span class="badge badge--yellow">Menunggu</span>
                                @elseif($trx->status === 'approved')
                                    <span class="badge badge--green">Disetujui</span>
                                @else
                                    <span class="badge badge--red">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="table-empty--sm">Belum ada riwayat transaksi simpanan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Loan History Section -->
        <div class="card card--2xl">
            <div class="card-header card-header--tall">
                <h3 class="card-title">Riwayat pengajuan pinjaman</h3>
            </div>

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Plafon dan tenor</th>
                            <th>Potongan dan pencairan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loans as $loan)
                        <tr>
                            <td class="text-dark align-middle font-mono-num">{{ \Carbon\Carbon::parse($loan->created_at)->translatedFormat('d M Y') }}</td>
                            <td class="align-middle">
                                <div class="table-cell-title font-mono-num">Rp{{ number_format($loan->principal_amount, 0, ',', '.') }}</div>
                                <div class="table-cell-sub">{{ $loan->rule->tenor_months }} bulan · {{ $loan->rule->interest_rate_monthly }}%/bln</div>
                            </td>
                            <td class="align-middle">
                                <div class="text-xs text-red-soft font-mono-num">- Rp{{ number_format($loan->total_deduction, 0, ',', '.') }}</div>
                                <div class="text-sm font-medium text-green font-mono-num mt-1">Cair Rp{{ number_format($loan->net_disbursement, 0, ',', '.') }}</div>
                            </td>
                            <td class="text-center align-middle">
                                @if($loan->status === 'pending')
                                    <span class="badge badge--yellow">Menunggu</span>
                                @elseif($loan->status === 'approved')
                                    <span class="badge badge--green">Disetujui</span>
                                @elseif($loan->status === 'active')
                                    <span class="badge badge--emerald">Aktif</span>
                                @elseif($loan->status === 'paid_off')
                                    <span class="badge badge--blue">Lunas</span>
                                @else
                                    <span class="badge badge--red">Ditolak</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <div class="doc-links-row">
                                    @if($loan->document_ktp)
                                        <a href="{{ asset('storage/' . $loan->document_ktp) }}" target="_blank" class="doc-pill-link doc-pill-link--xs">KTP</a>
                                    @endif
                                    @if($loan->document_stnk)
                                        <a href="{{ asset('storage/' . $loan->document_stnk) }}" target="_blank" class="doc-pill-link doc-pill-link--xs">STNK</a>
                                    @endif
                                    @if($loan->document_bpkb)
                                        <a href="{{ asset('storage/' . $loan->document_bpkb) }}" target="_blank" class="doc-pill-link doc-pill-link--xs">BPKB</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="table-empty--sm">Belum ada riwayat pengajuan pinjaman</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
