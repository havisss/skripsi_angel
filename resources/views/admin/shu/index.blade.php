<x-app-layout>
    <x-slot name="header">
        Sisa Hasil Usaha (SHU) & Tutup Buku
    </x-slot>

    <div class="space-y-6">
        <!-- Success/Error Alerts -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <!-- Grid atas: Pengaturan % dan Estimasi Pendapatan -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Pengaturan Persentase Alokasi -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-kop-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        </svg>
                        Persentase Alokasi Pendapatan
                    </h3>

                    <form action="{{ route('admin.shu.settings') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Gaji Karyawan (%)</label>
                            <div class="relative">
                                <input type="number" name="gaji_karyawan_percent" value="{{ $gajiKaryawanPercent }}" step="0.01" min="0" max="100" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:outline-none" />
                                <span class="absolute right-4 top-2 text-gray-400 text-sm">%</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Biaya Pendidikan (%)</label>
                            <div class="relative">
                                <input type="number" name="biaya_pendidikan_percent" value="{{ $biayaPendidikanPercent }}" step="0.01" min="0" max="100" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:outline-none" />
                                <span class="absolute right-4 top-2 text-gray-400 text-sm">%</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">SHU Nasabah (%)</label>
                            <div class="relative">
                                <input type="number" name="nasabah_percent" value="{{ $nasabahPercent }}" step="0.01" min="0" max="100" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:outline-none" />
                                <span class="absolute right-4 top-2 text-gray-400 text-sm">%</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-[11px] font-bold text-kop-green uppercase tracking-wider mb-3">
                                Komposisi Porsi SHU Nasabah (Total 100%)
                            </p>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Jasa Simpanan</label>
                                    <div class="relative">
                                        <input type="number" name="jasa_simpanan_percent" value="{{ $jasaSimpananPercent }}" step="0.01" min="0" max="100" required class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:outline-none" />
                                        <span class="absolute right-3 top-2 text-gray-400 text-sm">%</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Jasa Pinjaman</label>
                                    <div class="relative">
                                        <input type="number" name="jasa_pinjaman_percent" value="{{ $jasaPinjamanPercent }}" step="0.01" min="0" max="100" required class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:outline-none" />
                                        <span class="absolute right-3 top-2 text-gray-400 text-sm">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-2.5 px-4 bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold rounded-xl transition">
                                Simpan Persentase
                            </button>
                        </div>
                    </form>
                </div>
                <div class="mt-4 text-[10px] text-gray-400 leading-relaxed bg-gray-50 p-2.5 rounded-lg">
                    * Total alokasi utama wajib <strong>100%</strong>, dan total Jasa Simpanan + Jasa Pinjaman wajib <strong>100%</strong> dari porsi SHU Nasabah.
                </div>
            </div>

            <!-- Estimasi Pendapatan & Distribusi Periode Berjalan -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-2 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-kop-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3" />
                        </svg>
                        Pendapatan Periode Berjalan (Belum Dibagikan)
                    </h3>

                    <!-- Pendapatan Breakdown -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <span class="text-xs text-gray-400 font-bold uppercase block mb-1">Bunga Terbayar</span>
                            <span class="text-lg font-extrabold text-gray-800">Rp{{ number_format($unallocatedInterest, 0, ',', '.') }}</span>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <span class="text-xs text-gray-400 font-bold uppercase block mb-1">Administrasi Pinjaman</span>
                            <span class="text-lg font-extrabold text-gray-800">Rp{{ number_format($unallocatedAdminFees, 0, ',', '.') }}</span>
                        </div>
                        <div class="bg-kop-light p-4 rounded-xl border border-kop-green/20">
                            <span class="text-xs text-kop-green font-bold uppercase block mb-1">Total Pendapatan</span>
                            <span class="text-xl font-black text-kop-green">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Estimasi Alokasi Rupiah -->
                    <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Estimasi Distribusi Rupiah</h4>
                    <div class="space-y-2 border-t border-gray-100 pt-3">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500 font-medium">1. Gaji Karyawan ({{ $gajiKaryawanPercent }}%)</span>
                            <span class="font-bold text-gray-800">Rp{{ number_format($gajiKaryawanAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500 font-medium">2. Biaya Pendidikan ({{ $biayaPendidikanPercent }}%)</span>
                            <span class="font-bold text-gray-800">Rp{{ number_format($biayaPendidikanAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm pt-1">
                            <span class="text-gray-700 font-bold">3. SHU Anggota ({{ $nasabahPercent }}%)</span>
                            <span class="font-bold text-kop-green text-base">Rp{{ number_format($shuNasabahAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="ml-4 pl-3 border-l-2 border-kop-green/30 space-y-1.5 text-xs">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500">• Jasa Simpanan / Modal ({{ $jasaSimpananPercent }}% dari SHU Anggota)</span>
                                <span class="font-semibold text-gray-700">Rp{{ number_format($jasaSimpananPool, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500">• Jasa Pinjaman / Kredit ({{ $jasaPinjamanPercent }}% dari SHU Anggota)</span>
                                <span class="font-semibold text-gray-700">Rp{{ number_format($jasaPinjamanPool, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-100 pt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs text-gray-400 leading-relaxed max-w-md">
                        Porsi SHU Anggota dibagi otomatis berdasarkan <strong>Jasa Simpanan</strong> (proporsional total tabungan) dan <strong>Jasa Pinjaman</strong> (proporsional kontribusi bunga &amp; admin kredit).
                    </div>
                    
                    <form action="{{ route('admin.shu.distribute') }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="w-full sm:w-auto px-6 py-3 bg-kop-green hover:bg-kop-greenDark text-white font-extrabold text-sm rounded-xl transition shadow-lg shadow-kop-green/20 {{ $totalRevenue <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                {{ $totalRevenue <= 0 ? 'disabled' : '' }}
                                onclick="return confirm('Apakah Anda yakin ingin melakukan Tutup Buku & membagikan SHU sebesar Rp {{ number_format($shuNasabahAmount, 0, ',', '.') }} kepada seluruh anggota aktif berdasarkan Jasa Simpanan dan Jasa Pinjaman?')">
                            Tutup Buku &amp; Bagikan SHU
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Tabel Simulasi Rincian SHU Per Nasabah -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-50 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="font-bold text-gray-800">Simulasi Pembagian SHU Per Nasabah (Periode Berjalan)</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Hanya nasabah aktif yang dihitung. Nasabah dengan kredit menerima tambahan porsi Jasa Pinjaman.</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-kop-light text-kop-green">
                    {{ count($memberAllocations) }} Nasabah Aktif
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-100 bg-gray-50/20">
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Nasabah</th>
                            <th class="px-4 py-4 font-bold uppercase tracking-wider text-xs text-center">Status Kredit</th>
                            <th class="px-4 py-4 font-bold uppercase tracking-wider text-xs text-right">Total Tabungan</th>
                            <th class="px-4 py-4 font-bold uppercase tracking-wider text-xs text-right">Kontribusi Kredit</th>
                            <th class="px-4 py-4 font-bold uppercase tracking-wider text-xs text-right">Jasa Simpanan ({{ $jasaSimpananPercent }}%)</th>
                            <th class="px-4 py-4 font-bold uppercase tracking-wider text-xs text-right">Jasa Pinjaman ({{ $jasaPinjamanPercent }}%)</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs text-right">Total SHU Diterima</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($memberAllocations as $item)
                        <tr class="hover:bg-gray-50/30 transition">
                            <td class="px-6 py-4 align-middle">
                                <div class="font-semibold text-gray-800">{{ $item['user']->name }}</div>
                                <div class="text-xs text-gray-400">{{ $item['user']->email }}</div>
                            </td>
                            <td class="px-4 py-4 align-middle text-center">
                                @if($item['has_credit'])
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Kredit Aktif / Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-gray-100 text-gray-500">
                                        Tanpa Kredit
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 align-middle text-right">
                                <div class="font-medium text-gray-800">Rp{{ number_format($item['total_savings'], 0, ',', '.') }}</div>
                                <div class="text-[10px] text-gray-400">{{ number_format($item['savings_share_percent'], 1) }}% dari total</div>
                            </td>
                            <td class="px-4 py-4 align-middle text-right">
                                <div class="font-medium {{ $item['credit_contribution'] > 0 ? 'text-gray-800' : 'text-gray-400' }}">
                                    Rp{{ number_format($item['credit_contribution'], 0, ',', '.') }}
                                </div>
                                @if($item['credit_contribution'] > 0)
                                    <div class="text-[10px] text-gray-400">{{ number_format($item['credit_share_percent'], 1) }}% dari total</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 align-middle text-right text-gray-700 font-medium">
                                Rp{{ number_format($item['jasa_simpanan'], 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 align-middle text-right font-medium {{ $item['jasa_pinjaman'] > 0 ? 'text-emerald-700' : 'text-gray-400' }}">
                                Rp{{ number_format($item['jasa_pinjaman'], 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 align-middle text-right font-extrabold text-kop-green">
                                Rp{{ number_format($item['total_shu'], 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500 font-medium">Belum ada nasabah aktif.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if(count($memberAllocations) > 0)
                    <tfoot>
                        <tr class="bg-gray-50/70 border-t border-gray-200 font-bold text-gray-800">
                            <td colspan="2" class="px-6 py-4 text-xs uppercase tracking-wider">Total Keseluruhan</td>
                            <td class="px-4 py-4 text-right">Rp{{ number_format($totalSavings, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-right">Rp{{ number_format($totalCreditContribution, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-right">Rp{{ number_format($jasaSimpananPool, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-right text-emerald-700">Rp{{ number_format($jasaPinjamanPool, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right text-kop-green text-base">Rp{{ number_format($shuNasabahAmount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        <!-- Tabel Riwayat Distribusi SHU -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-50 bg-gray-50/50">
                <h3 class="font-bold text-gray-800">Riwayat Pembagian SHU &amp; Tutup Buku</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-100 bg-gray-50/20">
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Tanggal Eksekusi</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Total Pendapatan</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Gaji Karyawan</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Biaya Pendidikan</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">SHU Nasabah</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs text-center">Anggota Penerima</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($distributions as $dist)
                        <tr class="hover:bg-gray-50/30 transition">
                            <td class="px-6 py-4 text-gray-800 align-middle font-medium">
                                {{ $dist->distributed_at->translatedFormat('d F Y') }}
                                <div class="text-[10px] text-gray-400">{{ $dist->distributed_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="px-6 py-4 align-middle text-gray-800 font-semibold">
                                Rp{{ number_format($dist->total_revenue, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 align-middle text-gray-600">
                                Rp{{ number_format($dist->gaji_karyawan_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 align-middle text-gray-600">
                                Rp{{ number_format($dist->biaya_pendidikan_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 align-middle text-kop-green font-bold">
                                Rp{{ number_format($dist->shu_nasabah_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center align-middle text-gray-700 font-medium">
                                {{ $dist->members_count }} Anggota
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500 font-medium">Belum ada riwayat pembagian SHU.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($distributions->hasPages())
                <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/20">
                    {{ $distributions->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
