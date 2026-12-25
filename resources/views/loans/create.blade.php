<x-app-layout>
    <x-slot name="header">
        Pengajuan pinjaman
    </x-slot>

    <div class="page-stack page-stack--lg">
        <div class="loan-form-wrap">

            @if(session('error'))
                <div class="alert alert--soft-error-loan mb-4" role="alert">
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert--soft-error-loan mb-4" role="alert">
                    <ul class="alert-list">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <div class="card-title-group">
                        <div class="card-header-icon">
                            <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="card-title card-title--lg">Formulir pengajuan dan simulasi</h3>
                    </div>
                </div>

                <div class="card-body card-body--lg">
                    <form action="{{ route('loans.store') }}" method="POST" enctype="multipart/form-data" class="form-stack form-stack--xl">
                        @csrf

                        <!-- Input Plafon -->
                        <div class="loan-plafon-box">
                            <label for="principal_amount" class="form-label">Plafon pinjaman yang diajukan</label>
                            <div class="input-affix">
                                <div class="input-prefix-center">
                                    <span>Rp</span>
                                </div>
                                <input type="number" name="principal_amount" id="principal_amount" min="1000000" max="25000000" class="form-input form-input--plafon" placeholder="15000000" required>
                            </div>
                            <p class="form-hint">Minimal Rp 1.000.000, maksimal Rp 25.000.000. Tenor dan bunga menyesuaikan otomatis sesuai aturan paket aktif.</p>
                        </div>

                        <div class="loan-bank-box">
                            <h4 class="card-title mb-4">Rekening tujuan pencairan</h4>
                            <div class="loan-bank-grid">
                                <div>
                                    <label for="bank_name" class="form-label">Nama bank</label>
                                    <select id="bank_name" name="bank_name" required class="form-select">
                                        <option value="" disabled {{ Auth::user()->bank_name ? '' : 'selected' }}>Pilih bank</option>
                                        <option value="BCA" {{ Auth::user()->bank_name == 'BCA' ? 'selected' : '' }}>Bank BCA</option>
                                        <option value="Mandiri" {{ Auth::user()->bank_name == 'Mandiri' ? 'selected' : '' }}>Bank Mandiri</option>
                                        <option value="BNI" {{ Auth::user()->bank_name == 'BNI' ? 'selected' : '' }}>Bank BNI</option>
                                        <option value="BRI" {{ Auth::user()->bank_name == 'BRI' ? 'selected' : '' }}>Bank BRI</option>
                                        <option value="BSI" {{ Auth::user()->bank_name == 'BSI' ? 'selected' : '' }}>Bank Syariah Indonesia (BSI)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="bank_account_number" class="form-label">Nomor rekening</label>
                                    <input id="bank_account_number" type="text" name="bank_account_number" required value="{{ Auth::user()->bank_account_number }}" class="form-input font-mono-num" inputmode="numeric" placeholder="1234567890">
                                </div>
                            </div>
                            <p class="form-hint">Dana pinjaman yang disetujui ditransfer ke rekening di atas</p>
                        </div>

                        <!-- Simulasi Kalkulasi (JavaScript) -->
                        <div id="simulationBox" class="sim-box is-hidden">
                            <div class="sim-box-head">
                                <span class="sim-box-icon" aria-hidden="true">
                                    <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                </span>
                                <h3 class="card-title card-title--lg">Rincian simulasi otomatis</h3>
                            </div>

                            <div class="sim-grid">
                                <div class="sim-tile">
                                    <p class="sim-tile-label">Jangka waktu (tenor)</p>
                                    <p class="sim-tile-val" id="sim_tenor">-</p>
                                </div>
                                <div class="sim-tile">
                                    <p class="sim-tile-label">Suku bunga (flat)</p>
                                    <p class="sim-tile-val" id="sim_bunga">-</p>
                                </div>
                                <div class="sim-tile sim-tile--red">
                                    <p class="sim-tile-label sim-tile-label--red">Total potongan (admin, asuransi, simpanan wajib)</p>
                                    <p class="sim-tile-val sim-tile-val--red" id="sim_potongan">-</p>
                                </div>
                                <div class="sim-tile sim-tile--green">
                                    <p class="sim-tile-label sim-tile-label--green">Pencairan bersih diterima</p>
                                    <p class="sim-tile-val sim-tile-val--green" id="sim_bersih">-</p>
                                </div>
                                <div class="sim-tile sim-tile--installment">
                                    <p class="sim-tile-label sim-tile-label--blue">Estimasi angsuran per bulan</p>
                                    <p class="sim-tile-val sim-tile-val--blue" id="sim_cicilan">-</p>
                                    <p class="text-xs text-muted mt-2">Sudah termasuk angsuran pokok dan bunga flat bulanan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Dokumen -->
                        <div>
                            <h3 class="card-title flex-center mb-4">
                                <span class="doc-section-icon" aria-hidden="true">
                                    <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                </span>
                                Dokumen persyaratan
                            </h3>

                            <div class="doc-upload-grid">
                                <div class="doc-upload-card">
                                    <label for="document_ktp" class="form-label">Foto KTP <span class="text-red-soft">*</span></label>
                                    <input id="document_ktp" type="file" name="document_ktp" accept="image/*" required class="form-file">
                                </div>
                                <div class="doc-upload-card">
                                    <label for="document_stnk" class="form-label">Foto STNK <span class="text-muted-light">(opsional)</span></label>
                                    <input id="document_stnk" type="file" name="document_stnk" accept="image/*" class="form-file">
                                </div>
                                <div class="doc-upload-card">
                                    <label for="document_bpkb" class="form-label">Foto BPKB <span class="text-muted-light">(opsional)</span></label>
                                    <input id="document_bpkb" type="file" name="document_bpkb" accept="image/*" class="form-file">
                                </div>
                            </div>
                        </div>

                        <!-- S&K -->
                        <div class="terms-box">
                            <div class="terms-box-check">
                                <input id="terms" name="terms_accepted" type="checkbox" required class="form-checkbox">
                            </div>
                            <div class="terms-box-copy">
                                <label for="terms" class="font-medium text-dark">Saya menyetujui syarat dan ketentuan koperasi</label>
                                <p class="text-muted mt-1">Dengan mencentang pilihan ini, saya menyatakan data yang diberikan benar dan menyetujui pencairan dana dipotong biaya admin, asuransi, dan simpanan wajib sesuai rincian simulasi di atas.</p>
                            </div>
                        </div>

                        <div class="flex-end">
                            <button type="submit" class="btn btn-kop btn-lg">
                                Kirim pengajuan pinjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Kalkulasi Dinamis -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rules = @json($rules);
            const inputPrincipal = document.getElementById('principal_amount');
            const simBox = document.getElementById('simulationBox');

            const formatRupiah = (number) => {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
            };

            inputPrincipal.addEventListener('input', function() {
                const p = parseFloat(this.value);

                if (p && p >= 1000000 && p <= 25000000) {
                    simBox.classList.remove('is-hidden');

                    // Cari rule yang cocok
                    let matchedRule = rules.find(r => p >= r.min_plafon && p <= r.max_plafon);

                    if (matchedRule) {
                        const tenor = matchedRule.tenor_months;
                        const bungaRate = matchedRule.interest_rate_monthly / 100;
                        const adminRate = matchedRule.admin_fee_percent / 100;
                        const asuransiRate = matchedRule.insurance_fee_percent / 100;
                        const simpananWajib = parseFloat(matchedRule.mandatory_savings_flat);

                        const potongan = (p * adminRate) + (p * asuransiRate) + simpananWajib;
                        const terimaBersih = p - potongan;

                        const cicilanPokok = p / tenor;
                        const bebanBunga = p * bungaRate;
                        const angsuranBulan = cicilanPokok + bebanBunga;

                        document.getElementById('sim_tenor').innerText = tenor + ' Bulan';
                        document.getElementById('sim_bunga').innerText = matchedRule.interest_rate_monthly + '% / Bulan';
                        document.getElementById('sim_potongan').innerText = formatRupiah(potongan);
                        document.getElementById('sim_bersih').innerText = formatRupiah(terimaBersih);
                        document.getElementById('sim_cicilan').innerText = formatRupiah(angsuranBulan);
                    } else {
                        simBox.classList.add('is-hidden');
                    }
                } else {
                    simBox.classList.add('is-hidden');
                }
            });
        });
    </script>
</x-app-layout>
