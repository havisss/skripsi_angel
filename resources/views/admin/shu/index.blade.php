<x-app-layout>
    <x-slot name="header">
        Kelola SHU dan tutup buku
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

        <!-- Grid atas: Pengaturan % dan Estimasi Pendapatan -->
        <div class="split-grid-1-2">

            <!-- Pengaturan Persentase Alokasi -->
            <div class="shu-panel col-span-1-lg">
                <div>
                    <h3 class="card-title card-title--dark flex-gap-2 mb-4">
                        <svg class="icon-md text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        </svg>
                        Persentase alokasi pendapatan
                    </h3>

                    <form action="{{ route('admin.shu.settings') }}" method="POST" class="form-stack">
                        @csrf
                        <div>
                            <label for="gaji_karyawan_percent" class="form-label">Gaji karyawan (%)</label>
                            <div class="input-affix">
                                <input id="gaji_karyawan_percent" type="number" name="gaji_karyawan_percent" value="{{ $gajiKaryawanPercent }}" step="0.01" min="0" max="100" required class="form-input font-mono-num" />
                                <span class="input-suffix">%</span>
                            </div>
                        </div>

                        <div>
                            <label for="biaya_pendidikan_percent" class="form-label">Biaya pendidikan (%)</label>
                            <div class="input-affix">
                                <input id="biaya_pendidikan_percent" type="number" name="biaya_pendidikan_percent" value="{{ $biayaPendidikanPercent }}" step="0.01" min="0" max="100" required class="form-input font-mono-num" />
                                <span class="input-suffix">%</span>
                            </div>
                        </div>

                        <div>
                            <label for="nasabah_percent" class="form-label">SHU nasabah (%)</label>
                            <div class="input-affix">
                                <input id="nasabah_percent" type="number" name="nasabah_percent" value="{{ $nasabahPercent }}" step="0.01" min="0" max="100" required class="form-input font-mono-num" />
                                <span class="input-suffix">%</span>
                            </div>
                        </div>

                        <div class="shu-percent-box">
                            <p class="shu-percent-heading">Komposisi porsi SHU nasabah (total 100%)</p>
                            <div class="shu-percent-grid">
                                <div>
                                    <label for="jasa_simpanan_percent" class="form-label">Jasa simpanan</label>
                                    <div class="input-affix">
                                        <input id="jasa_simpanan_percent" type="number" name="jasa_simpanan_percent" value="{{ $jasaSimpananPercent }}" step="0.01" min="0" max="100" required class="form-input font-mono-num" />
                                        <span class="input-suffix">%</span>
                                    </div>
                                </div>
                                <div>
                                    <label for="jasa_pinjaman_percent" class="form-label">Jasa pinjaman</label>
                                    <div class="input-affix">
                                        <input id="jasa_pinjaman_percent" type="number" name="jasa_pinjaman_percent" value="{{ $jasaPinjamanPercent }}" step="0.01" min="0" max="100" required class="form-input font-mono-num" />
                                        <span class="input-suffix">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-dark btn-dark--compact btn-full">
                                Simpan persentase
                            </button>
                        </div>
                    </form>
                </div>
                <div class="shu-footnote">
                    Total alokasi utama wajib <strong>100%</strong>, dan jumlah Jasa Simpanan + Jasa Pinjaman wajib <strong>100%</strong> dari porsi SHU Nasabah.
                </div>
            </div>

            <!-- Estimasi Pendapatan & Distribusi Periode Berjalan -->
            <div class="shu-panel col-span-2-lg">
                <div>
                    <h3 class="card-title card-title--dark flex-gap-2 mb-4">
                        <svg class="icon-md text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3" />
                        </svg>
                        Pendapatan periode berjalan
                    </h3>

                    <div class="shu-revenue-grid">
                        <div class="shu-revenue-box">
                            <span class="shu-revenue-label">Bunga terbayar</span>
                            <span class="shu-revenue-val">Rp{{ number_format($unallocatedInterest, 0, ',', '.') }}</span>
                        </div>
                        <div class="shu-revenue-box">
                            <span class="shu-revenue-label">Administrasi pinjaman</span>
                            <span class="shu-revenue-val">Rp{{ number_format($unallocatedAdminFees, 0, ',', '.') }}</span>
                        </div>
                        <div class="shu-revenue-box shu-revenue-box--total">
                            <span class="shu-revenue-label shu-revenue-label--total">Total pendapatan</span>
                            <span class="shu-revenue-val shu-revenue-val--total">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <h4 class="shu-alloc-heading">Estimasi distribusi rupiah</h4>
                    <div class="shu-alloc-list">
                        <div class="shu-alloc-row">
                            <span class="text-muted">1. Gaji karyawan ({{ $gajiKaryawanPercent }}%)</span>
                            <span class="font-medium font-mono-num text-dark">Rp{{ number_format($gajiKaryawanAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="shu-alloc-row">
                            <span class="text-muted">2. Biaya pendidikan ({{ $biayaPendidikanPercent }}%)</span>
                            <span class="font-medium font-mono-num text-dark">Rp{{ number_format($biayaPendidikanAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="shu-alloc-row mt-1">
                            <span class="font-medium text-dark">3. SHU anggota ({{ $nasabahPercent }}%)</span>
                            <span class="font-medium font-mono-num text-kop-green">Rp{{ number_format($shuNasabahAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="shu-alloc-sub">
                            <div class="flex-between">
                                <span class="text-muted">Jasa simpanan / modal ({{ $jasaSimpananPercent }}% dari SHU anggota)</span>
                                <span class="font-medium font-mono-num text-dark">Rp{{ number_format($jasaSimpananPool, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex-between">
                                <span class="text-muted">Jasa pinjaman / kredit ({{ $jasaPinjamanPercent }}% dari SHU anggota)</span>
                                <span class="font-medium font-mono-num text-dark">Rp{{ number_format($jasaPinjamanPool, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="shu-distribute-bar">
                    <div class="shu-distribute-note">
                        Porsi SHU anggota dibagi otomatis berdasarkan proporsi <strong>jasa simpanan</strong> (total tabungan) dan <strong>jasa pinjaman</strong> (kontribusi bunga dan admin kredit).
                    </div>

                    <form action="{{ route('admin.shu.distribute') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="btn btn-kop btn-kop--lg"
                                {{ $totalRevenue <= 0 ? 'disabled' : '' }}
                                onclick="return confirm('Apakah Anda yakin ingin melakukan Tutup Buku & membagikan SHU sebesar Rp {{ number_format($shuNasabahAmount, 0, ',', '.') }} kepada seluruh anggota aktif berdasarkan Jasa Simpanan dan Jasa Pinjaman?')">
                            Tutup buku dan bagikan SHU
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Tabel Simulasi Rincian SHU Per Nasabah -->
        <div class="card card--2xl">
            <div class="shu-sim-header">
                <div>
                    <h3 class="card-title">Simulasi pembagian SHU per nasabah</h3>
                    <p class="text-xs text-muted-light mt-1">Hanya nasabah aktif yang dihitung; nasabah dengan kredit menerima porsi jasa pinjaman</p>
                </div>
                <span class="badge badge--kop font-mono-num">
                    {{ count($memberAllocations) }} nasabah aktif
                </span>
            </div>

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nasabah</th>
                            <th class="text-center">Status kredit</th>
                            <th class="text-right">Total tabungan</th>
                            <th class="text-right">Kontribusi kredit</th>
                            <th class="text-right">Jasa simpanan ({{ $jasaSimpananPercent }}%)</th>
                            <th class="text-right">Jasa pinjaman ({{ $jasaPinjamanPercent }}%)</th>
                            <th class="text-right">Total SHU</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($memberAllocations as $item)
                        <tr>
                            <td class="align-middle">
                                <div class="table-cell-name">{{ $item['user']->name }}</div>
                                <div class="table-cell-sub">{{ $item['user']->email }}</div>
                            </td>
                            <td class="align-middle text-center">
                                @if($item['has_credit'])
                                    <span class="badge badge--emerald">Kredit aktif / lunas</span>
                                @else
                                    <span class="badge badge--gray-muted">Tanpa kredit</span>
                                @endif
                            </td>
                            <td class="align-middle text-right">
                                <div class="font-medium font-mono-num text-dark">Rp{{ number_format($item['total_savings'], 0, ',', '.') }}</div>
                                <div class="table-cell-micro">{{ number_format($item['savings_share_percent'], 1) }}% dari total</div>
                            </td>
                            <td class="align-middle text-right">
                                <div class="font-medium font-mono-num {{ $item['credit_contribution'] > 0 ? 'text-dark' : 'text-muted-light' }}">
                                    Rp{{ number_format($item['credit_contribution'], 0, ',', '.') }}
                                </div>
                                @if($item['credit_contribution'] > 0)
                                    <div class="table-cell-micro">{{ number_format($item['credit_share_percent'], 1) }}% dari total</div>
                                @endif
                            </td>
                            <td class="align-middle text-right font-mono-num text-muted">
                                Rp{{ number_format($item['jasa_simpanan'], 0, ',', '.') }}
                            </td>
                            <td class="align-middle text-right font-mono-num {{ $item['jasa_pinjaman'] > 0 ? 'text-emerald-dark font-medium' : 'text-muted-light' }}">
                                Rp{{ number_format($item['jasa_pinjaman'], 0, ',', '.') }}
                            </td>
                            <td class="align-middle text-right font-medium font-mono-num text-kop-green">
                                Rp{{ number_format($item['total_shu'], 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="table-empty--sm">Belum ada nasabah aktif</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if(count($memberAllocations) > 0)
                    <tfoot>
                        <tr class="shu-tfoot-row">
                            <td colspan="2" class="text-xs">Total keseluruhan</td>
                            <td class="text-right font-mono-num">Rp{{ number_format($totalSavings, 0, ',', '.') }}</td>
                            <td class="text-right font-mono-num">Rp{{ number_format($totalCreditContribution, 0, ',', '.') }}</td>
                            <td class="text-right font-mono-num">Rp{{ number_format($jasaSimpananPool, 0, ',', '.') }}</td>
                            <td class="text-right font-mono-num text-emerald-dark">Rp{{ number_format($jasaPinjamanPool, 0, ',', '.') }}</td>
                            <td class="text-right font-mono-num text-kop-green">Rp{{ number_format($shuNasabahAmount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        <!-- Tabel Riwayat Distribusi SHU -->
        <div class="card card--2xl">
            <div class="card-header card-header--tall">
                <h3 class="card-title">Riwayat pembagian SHU</h3>
            </div>

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal eksekusi</th>
                            <th class="text-right">Total pendapatan</th>
                            <th class="text-right">Gaji karyawan</th>
                            <th class="text-right">Biaya pendidikan</th>
                            <th class="text-right">SHU nasabah</th>
                            <th class="text-center">Anggota penerima</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($distributions as $dist)
                        <tr>
                            <td class="text-dark align-middle font-mono-num">
                                {{ $dist->distributed_at->translatedFormat('d F Y') }}
                                <div class="table-cell-micro">{{ $dist->distributed_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="align-middle text-right text-dark font-medium font-mono-num">
                                Rp{{ number_format($dist->total_revenue, 0, ',', '.') }}
                            </td>
                            <td class="align-middle text-right text-muted font-mono-num">
                                Rp{{ number_format($dist->gaji_karyawan_amount, 0, ',', '.') }}
                            </td>
                            <td class="align-middle text-right text-muted font-mono-num">
                                Rp{{ number_format($dist->biaya_pendidikan_amount, 0, ',', '.') }}
                            </td>
                            <td class="align-middle text-right text-kop-green font-medium font-mono-num">
                                Rp{{ number_format($dist->shu_nasabah_amount, 0, ',', '.') }}
                            </td>
                            <td class="text-center align-middle font-mono-num text-muted">
                                {{ $dist->members_count }} anggota
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="table-empty--sm">Belum ada riwayat pembagian SHU</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($distributions->hasPages())
                <div class="card-pagination">
                    {{ $distributions->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
