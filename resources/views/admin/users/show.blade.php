<x-app-layout>
    <x-slot name="header">
        Detail Nasabah: {{ $user->name }}
    </x-slot>

    <div class="space-y-6">
        <!-- Top Action Bar -->
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 text-sm font-bold rounded-xl transition shadow-sm">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Daftar
            </a>
            <div>
                @if($user->is_active)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-200">
                        Akun Aktif
                    </span>
                @else
                    @if($user->payment_proof)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-50 text-yellow-700 border border-yellow-200">
                            Menunggu Verifikasi Pendaftaran
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                            Akun Nonaktif
                        </span>
                    @endif
                @endif
            </div>
        </div>

        <!-- Profile & Bank Info Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Profile Info Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center text-center">
                @if($user->profile_photo)
                    <img class="w-24 h-24 rounded-full object-cover shadow-md border-2 border-gray-100" src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}">
                @else
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-kop-green to-kop-greenDark flex items-center justify-center text-white text-3xl font-bold shadow-md border-2 border-white">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                @endif
                
                <h3 class="text-xl font-bold text-gray-900 mt-4">{{ $user->name }}</h3>
                <p class="text-sm text-gray-500 mt-0.5">{{ $user->email }}</p>
                
                <div class="w-full border-t border-gray-100 my-4"></div>
                
                <div class="w-full text-left space-y-3">
                    <div class="flex justify-between">
                        <span class="text-xs text-gray-400 font-bold uppercase">Role</span>
                        <span class="text-xs font-bold text-kop-accent uppercase tracking-wider">{{ $user->role }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-xs text-gray-400 font-bold uppercase">Tanggal Daftar</span>
                        <span class="text-xs font-semibold text-gray-700">{{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Bank Information Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-2 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-kop-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-10.5h16.5M2.25 9h19.5M4.5 12v6m3-6v6m3-6v6m3-6v6m3-6v6m3-6v6M3 5.25h18" />
                        </svg>
                        Informasi Rekening Bank Pencairan
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-2">
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <span class="text-xs text-gray-400 font-bold uppercase block mb-1">Nama Bank</span>
                            <span class="text-base font-bold text-gray-800">{{ $user->bank_name ?? 'Belum Diatur' }}</span>
                        </div>
                        <div class="bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                            <span class="text-xs text-gray-400 font-bold uppercase block mb-1">Nomor Rekening</span>
                            <span class="text-base font-bold text-gray-800 tracking-wider">{{ $user->bank_account_number ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 text-xs text-gray-400 italic">
                    * Data rekening ini digunakan untuk mengirimkan dana pinjaman saat disetujui.
                </div>
            </div>
        </div>

        @if($user->ktp_photo || $user->payment_proof)
        <!-- Registration Documents Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-kop-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Berkas Pendaftaran Awal Anggota
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- KTP Photo -->
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 flex flex-col justify-between">
                    <div>
                        <span class="text-xs text-gray-400 font-bold uppercase block mb-2">Foto / Scan KTP</span>
                        @if($user->ktp_photo)
                            <a href="{{ asset('storage/' . $user->ktp_photo) }}" target="_blank" class="block group relative overflow-hidden rounded-lg border border-gray-200 max-h-48">
                                <img src="{{ asset('storage/' . $user->ktp_photo) }}" class="w-full object-cover max-h-48 group-hover:scale-105 transition duration-300" alt="Foto KTP">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white text-xs font-bold transition duration-300">
                                    Buka Gambar Asli
                                </div>
                            </a>
                        @else
                            <p class="text-sm text-gray-500 italic">Belum diunggah</p>
                        @endif
                    </div>
                </div>

                <!-- Payment Proof -->
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 flex flex-col justify-between">
                    <div>
                        <span class="text-xs text-gray-400 font-bold uppercase block mb-2">Bukti Pembayaran Pendaftaran (Rp 1.035.000)</span>
                        @if($user->payment_proof)
                            <a href="{{ asset('storage/' . $user->payment_proof) }}" target="_blank" class="block group relative overflow-hidden rounded-lg border border-gray-200 max-h-48">
                                <img src="{{ asset('storage/' . $user->payment_proof) }}" class="w-full object-cover max-h-48 group-hover:scale-105 transition duration-300" alt="Bukti Transfer">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white text-xs font-bold transition duration-300">
                                    Buka Gambar Asli
                                </div>
                            </a>
                        @else
                            <p class="text-sm text-gray-500 italic">Belum diunggah</p>
                        @endif
                    </div>
                </div>
            </div>

            @if(!$user->is_active && $user->payment_proof)
                <div class="mt-6 p-4 bg-yellow-50 rounded-xl border border-yellow-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs text-yellow-700 leading-relaxed">
                        <strong class="block text-sm mb-1">Verifikasi Pembayaran Pendaftaran</strong>
                        Pastikan Bukti Pembayaran bernilai Rp 1.035.000 dan KTP valid. Klik tombol verifikasi di samping untuk mengaktifkan akun dan memberikan saldo awal.
                    </div>
                    <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="whitespace-nowrap px-6 py-2.5 bg-kop-green hover:bg-kop-greenDark text-white text-sm font-bold rounded-xl transition shadow-lg shadow-kop-green/20" onclick="return confirm('Apakah Anda yakin ingin memverifikasi dan mengaktifkan akun ini? Tindakan ini akan secara otomatis mengisi saldo awal Simpanan Pokok & Wajib nasabah.')">
                            Verifikasi & Aktifkan Anggota
                        </button>
                    </form>
                </div>
            @endif
        </div>
        @endif

        <!-- Savings Balances Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Simpanan Pokok -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Simpanan Pokok</p>
                    <h4 class="text-2xl font-black text-gray-800">Rp{{ number_format($user->balance_pokok, 0, ',', '.') }}</h4>
                </div>
                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.33l-7.5-5-7.5 5V21m16.5 0H3"></path></svg>
                </div>
            </div>

            <!-- Simpanan Wajib -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Simpanan Wajib</p>
                    <h4 class="text-2xl font-black text-gray-800">Rp{{ number_format($user->balance_wajib, 0, ',', '.') }}</h4>
                </div>
                <div class="w-10 h-10 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>

            <!-- Simpanan Sukarela -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Simpanan Sukarela</p>
                    <h4 class="text-2xl font-black text-gray-800">Rp{{ number_format($user->balance_sukarela, 0, ',', '.') }}</h4>
                </div>
                <div class="w-10 h-10 bg-green-50 text-green-600 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"></path></svg>
                </div>
            </div>

            <!-- Total Simpanan -->
            @php
                $totalSavings = $user->balance_pokok + $user->balance_wajib + $user->balance_sukarela;
            @endphp
            <div class="bg-kop-green rounded-2xl shadow-lg border border-kop-greenDark p-5 flex items-center justify-between text-white">
                <div>
                    <p class="text-xs font-bold text-blue-100 uppercase mb-1">Total Simpanan</p>
                    <h4 class="text-2xl font-black">Rp{{ number_format($totalSavings, 0, ',', '.') }}</h4>
                </div>
                <div class="w-10 h-10 bg-white/10 text-white rounded-xl flex items-center justify-center shadow-inner">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Savings Transaction History Table (Debet/Kredit) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Riwayat Transaksi Simpanan (Debet & Kredit)</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-100 bg-gray-50/20">
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Tanggal</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Jenis Simpanan</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs text-center">Jenis Trx</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Nominal</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs text-center">Bukti Transfer</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($savingsTransactions as $trx)
                        <tr class="hover:bg-gray-50/30 transition">
                            <td class="px-6 py-4 text-gray-800">
                                {{ \Carbon\Carbon::parse($trx->created_at)->translatedFormat('d M Y') }}
                                <div class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($trx->created_at)->format('H:i') }} WIB</div>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <span class="capitalize font-semibold text-gray-700">{{ $trx->note ? $trx->note : 'Simpanan ' . $trx->type }}</span>
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                @if($trx->type_trx === 'credit')
                                    <span class="inline-flex items-center px-2.5 py-1 bg-green-50 text-green-700 border border-green-200 text-xs font-bold rounded-lg" title="Saldo Masuk ke Koperasi">
                                        Kredit
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 bg-red-50 text-red-700 border border-red-200 text-xs font-bold rounded-lg" title="Penarikan Saldo dari Koperasi">
                                        Debet
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold align-middle {{ $trx->type_trx === 'credit' ? 'text-green-600' : 'text-red-500' }}">
                                {{ $trx->type_trx === 'credit' ? '+' : '-' }} Rp{{ number_format($trx->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                @if($trx->proof_of_payment)
                                    <a href="{{ asset('storage/' . $trx->proof_of_payment) }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 hover:text-blue-800 text-[11px] font-bold rounded-lg border border-blue-200 transition shadow-sm">
                                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.43 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        </svg>
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                @if($trx->status === 'pending')
                                    <span class="px-2 py-1 bg-yellow-50 text-yellow-600 text-xs rounded-lg font-bold border border-yellow-200">Pending</span>
                                @elseif($trx->status === 'approved')
                                    <span class="px-2 py-1 bg-green-50 text-green-600 text-xs rounded-lg font-bold border border-green-200">Disetujui</span>
                                @else
                                    <span class="px-2 py-1 bg-red-50 text-red-600 text-xs rounded-lg font-bold border border-red-200">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500 font-medium">Belum ada riwayat transaksi simpanan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Loan History Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-50 bg-gray-50/50">
                <h3 class="font-bold text-gray-800">Riwayat Pengajuan Pinjaman</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-100 bg-gray-50/20">
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Tanggal</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Plafon & Tenor</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Potongan & Pencairan</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs text-center">Status</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs text-center">Aksi / Dokumen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($loans as $loan)
                        <tr class="hover:bg-gray-50/30 transition">
                            <td class="px-6 py-4 text-gray-800 align-middle">{{ \Carbon\Carbon::parse($loan->created_at)->translatedFormat('d M Y') }}</td>
                            <td class="px-6 py-4 align-middle">
                                <div class="font-bold text-gray-800">Rp{{ number_format($loan->principal_amount, 0, ',', '.') }}</div>
                                <div class="text-xs text-gray-500">{{ $loan->rule->tenor_months }} Bulan ({{ $loan->rule->interest_rate_monthly }}%/bln)</div>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <div class="text-xs text-red-500 font-bold">- Rp{{ number_format($loan->total_deduction, 0, ',', '.') }}</div>
                                <div class="text-sm font-bold text-green-600 mt-0.5">Cair: Rp{{ number_format($loan->net_disbursement, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                @if($loan->status === 'pending')
                                    <span class="px-2 py-1 bg-yellow-50 text-yellow-600 text-xs rounded-lg font-bold border border-yellow-200">Pending</span>
                                @elseif($loan->status === 'approved')
                                    <span class="px-2 py-1 bg-green-50 text-green-600 text-xs rounded-lg font-bold border border-green-200">Disetujui</span>
                                @elseif($loan->status === 'active')
                                    <span class="px-2 py-1 bg-emerald-50 text-emerald-600 text-xs rounded-lg font-bold border border-emerald-200">Aktif</span>
                                @elseif($loan->status === 'paid_off')
                                    <span class="px-2 py-1 bg-blue-50 text-blue-600 text-xs rounded-lg font-bold border border-blue-200">Lunas</span>
                                @else
                                    <span class="px-2 py-1 bg-red-50 text-red-600 text-xs rounded-lg font-bold border border-red-200">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($loan->document_ktp)
                                        <a href="{{ asset('storage/' . $loan->document_ktp) }}" target="_blank" class="inline-flex items-center justify-center gap-1 px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 hover:text-blue-800 text-[10px] font-bold rounded-lg border border-blue-200 transition shadow-sm">
                                            KTP
                                        </a>
                                    @endif
                                    @if($loan->document_stnk)
                                        <a href="{{ asset('storage/' . $loan->document_stnk) }}" target="_blank" class="inline-flex items-center justify-center gap-1 px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 hover:text-blue-800 text-[10px] font-bold rounded-lg border border-blue-200 transition shadow-sm">
                                            STNK
                                        </a>
                                    @endif
                                    @if($loan->document_bpkb)
                                        <a href="{{ asset('storage/' . $loan->document_bpkb) }}" target="_blank" class="inline-flex items-center justify-center gap-1 px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 hover:text-blue-800 text-[10px] font-bold rounded-lg border border-blue-200 transition shadow-sm">
                                            BPKB
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 font-medium">Belum ada riwayat pengajuan pinjaman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
