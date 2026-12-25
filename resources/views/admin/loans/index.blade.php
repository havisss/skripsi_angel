<x-app-layout>
    <x-slot name="header">
        Kelola pinjaman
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
        @if($errors->any())
            <div class="alert alert--soft-error" role="alert">
                <ul class="alert-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar pengajuan pinjaman</h3>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nasabah</th>
                            <th>Plafon dan tenor</th>
                            <th>Potongan dan pencairan</th>
                            <th class="text-center">Dokumen</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loans as $loan)
                        <tr class="{{ $loan->status === 'pending' ? 'row-pending-highlight' : '' }}">
                            <td class="text-dark align-top font-mono-num whitespace-nowrap">{{ $loan->created_at->format('d M Y') }}</td>
                            <td class="align-top">
                                <div class="table-cell-title">{{ $loan->user->name }}</div>
                                <div class="table-cell-sub">{{ $loan->user->email }}</div>
                            </td>
                            <td class="align-top">
                                <div class="table-cell-title font-mono-num">Rp{{ number_format($loan->principal_amount, 0, ',', '.') }}</div>
                                <div class="table-cell-sub">{{ $loan->rule->tenor_months }} bulan · {{ $loan->rule->interest_rate_monthly }}%/bln</div>
                            </td>
                            <td class="align-top">
                                <div class="text-xs text-red-soft font-mono-num">- Rp{{ number_format($loan->total_deduction, 0, ',', '.') }}</div>
                                <div class="text-sm font-medium text-green font-mono-num mt-1">Cair Rp{{ number_format($loan->net_disbursement, 0, ',', '.') }}</div>
                            </td>
                            <td class="align-top">
                                <div class="doc-links-stack">
                                    @if($loan->document_ktp)
                                        <a href="{{ asset('storage/' . $loan->document_ktp) }}" target="_blank" class="doc-pill-link">
                                            <svg class="icon-xs text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.43 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            </svg>
                                            KTP
                                        </a>
                                    @endif
                                    @if($loan->document_stnk)
                                        <a href="{{ asset('storage/' . $loan->document_stnk) }}" target="_blank" class="doc-pill-link">
                                            <svg class="icon-xs text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.43 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            </svg>
                                            STNK
                                        </a>
                                    @endif
                                    @if($loan->document_bpkb)
                                        <a href="{{ asset('storage/' . $loan->document_bpkb) }}" target="_blank" class="doc-pill-link">
                                            <svg class="icon-xs text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.43 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            </svg>
                                            BPKB
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center align-top">
                                @if($loan->status === 'pending')
                                    <span class="badge badge--yellow">Menunggu</span>
                                @elseif($loan->status === 'approved')
                                    <span class="badge badge--green">Disetujui</span>
                                @else
                                    <span class="badge badge--red">Ditolak</span>
                                    <div class="rejection-note rejection-note--admin truncate" title="{{ $loan->rejection_note }}">{{ $loan->rejection_note }}</div>
                                @endif
                            </td>
                            <td class="text-center align-top">
                                @if($loan->status === 'pending')
                                <div class="loan-actions-stack">
                                    <form action="{{ route('admin.loans.approve', $loan->id) }}" method="POST" onsubmit="return confirm('Setujui pinjaman ini? Sistem akan membuat jadwal cicilan secara otomatis.');">
                                        @csrf
                                        <button type="submit" class="btn btn-green btn-xs btn-full">
                                            Setujui
                                        </button>
                                    </form>

                                    <button type="button" onclick="rejectLoan({{ $loan->id }})" class="btn btn-red btn-xs btn-full">
                                        Tolak
                                    </button>
                                </div>
                                @else
                                    <span class="text-muted-light text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="table-empty--sm">Belum ada pengajuan pinjaman baru</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($loans->hasPages())
            <div class="card-pagination">
                {{ $loans->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Hidden form for rejection -->
    <form id="rejectForm" method="POST" class="is-hidden">
        @csrf
        <input type="hidden" name="rejection_note" id="rejection_note_input">
    </form>

    <script>
        function rejectLoan(id) {
            const reason = prompt("Masukkan alasan penolakan:");
            if (reason === null) return;

            if (reason.trim() === '') {
                alert("Alasan penolakan tidak boleh kosong.");
                return;
            }

            const form = document.getElementById('rejectForm');
            form.action = `/admin/loans/${id}/reject`;
            document.getElementById('rejection_note_input').value = reason;
            form.submit();
        }
    </script>
</x-app-layout>
