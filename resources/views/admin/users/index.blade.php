<x-app-layout>
    <x-slot name="header">
        Data anggota
    </x-slot>

    <div class="page-stack">
        @if (session('success'))
            <div class="alert alert--success" role="status">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar nasabah terdaftar</h3>
            </div>

            <div class="table-scroll">
                @if($users->count() > 0)
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tanggal daftar</th>
                                <th>Nasabah</th>
                                <th>Rekening bank</th>
                                <th class="text-right">Total simpanan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td class="align-top text-sm text-muted font-mono-num whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}
                                    </td>
                                    <td class="align-top">
                                        <div class="table-cell-title">{{ $user->name }}</div>
                                        <div class="table-cell-sub">{{ $user->email }}</div>
                                    </td>
                                    <td class="align-top">
                                        <div class="table-cell-title">{{ $user->bank_name ?? 'Belum diatur' }}</div>
                                        <div class="table-cell-sub font-mono-num">{{ $user->bank_account_number ?? '-' }}</div>
                                    </td>
                                    <td class="align-top text-right whitespace-nowrap">
                                        @php
                                            $total = $user->balance_wajib + $user->balance_pokok + $user->balance_sukarela;
                                        @endphp
                                        <div class="font-medium font-mono-num text-green">Rp{{ number_format($total, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="align-top">
                                        @if($user->is_active)
                                            <span class="badge badge--green">Aktif</span>
                                        @else
                                            @if($user->payment_proof)
                                                <span class="badge badge--yellow">Menunggu verifikasi</span>
                                            @else
                                                <span class="badge badge--red">Nonaktif</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="align-top">
                                        <div class="inline-actions">
                                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-soft-blue">
                                                Lihat detail
                                            </a>
                                            <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="is-inline">
                                                @csrf
                                                @if($user->is_active)
                                                    <button type="submit" class="btn btn-soft-red" onclick="return confirm('Apakah Anda yakin ingin menonaktifkan akun ini? Nasabah tidak akan bisa login.')">Nonaktifkan</button>
                                                @else
                                                    <button type="submit" class="btn btn-soft-green" onclick="return confirm('Apakah Anda yakin ingin memverifikasi dan mengaktifkan akun ini? Tindakan ini akan secara otomatis mengisi saldo awal Simpanan Pokok & Wajib nasabah.')">{{ $user->payment_proof ? 'Verifikasi dan aktifkan' : 'Aktifkan' }}</button>
                                                @endif
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if($users->hasPages())
                        <div class="card-pagination">
                            {{ $users->links() }}
                        </div>
                    @endif
                @else
                    <div class="table-empty--sm">Belum ada nasabah terdaftar</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
