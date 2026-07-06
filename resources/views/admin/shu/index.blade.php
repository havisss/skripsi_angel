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

                        <div class="pt-2">
                            <button type="submit" class="w-full py-2.5 px-4 bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold rounded-xl transition">
                                Simpan Persentase
                            </button>
                        </div>
                    </form>
                </div>
                <div class="mt-4 text-[10px] text-gray-400 leading-relaxed bg-gray-50 p-2.5 rounded-lg">
                    * Total jumlah dari ketiga persentase di atas **wajib bernilai tepat 100%**.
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
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500 font-medium">3. SHU Anggota ({{ $nasabahPercent }}%)</span>
                            <span class="font-bold text-kop-green text-base">Rp{{ number_format($shuNasabahAmount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-100 pt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs text-gray-400 leading-relaxed max-w-md">
                        Klik tombol di samping untuk membagikan porsi SHU Anggota secara otomatis ke saldo <strong>Simpanan Sukarela</strong> masing-masing nasabah secara proporsional.
                    </div>
                    
                    <form action="{{ route('admin.shu.distribute') }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="w-full sm:w-auto px-6 py-3 bg-kop-green hover:bg-kop-greenDark text-white font-extrabold text-sm rounded-xl transition shadow-lg shadow-kop-green/20 {{ $totalRevenue <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                {{ $totalRevenue <= 0 ? 'disabled' : '' }}
                                onclick="return confirm('Apakah Anda yakin ingin melakukan Tutup Buku & membagikan SHU sebesar Rp {{ number_format($shuNasabahAmount, 0, ',', '.') }} kepada seluruh anggota yang aktif secara proporsional?')">
                            Tutup Buku & Bagikan SHU
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Tabel Riwayat Distribusi SHU -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-50 bg-gray-50/50">
                <h3 class="font-bold text-gray-800">Riwayat Pembagian SHU & Tutup Buku</h3>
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
