<x-app-layout>
    <x-slot name="header">
        Master paket
    </x-slot>

    <div class="page-stack">
        @if (session('success'))
            <div class="alert alert--success" role="status">
                {{ session('success') }}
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

        <div class="split-grid-1-2">
            <!-- Tambah Aturan Baru (Form) -->
            <div class="col-span-1-lg">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Tambah paket pinjaman</h3>
                    </div>
                    <form action="{{ route('admin.rules.store') }}" method="POST" class="card-body form-stack">
                        @csrf
                        <div>
                            <label for="min_plafon" class="form-label">Plafon minimal (Rp)</label>
                            <input id="min_plafon" type="number" name="min_plafon" required min="0" class="form-input font-mono-num" placeholder="1000000">
                        </div>
                        <div>
                            <label for="max_plafon" class="form-label">Plafon maksimal (Rp)</label>
                            <input id="max_plafon" type="number" name="max_plafon" required min="0" class="form-input font-mono-num" placeholder="10000000">
                        </div>
                        <div>
                            <label for="tenor_months" class="form-label">Tenor (bulan)</label>
                            <input id="tenor_months" type="number" name="tenor_months" required min="1" class="form-input font-mono-num">
                        </div>
                        <div>
                            <label for="interest_rate_monthly" class="form-label">Bunga per bulan (%)</label>
                            <input id="interest_rate_monthly" type="number" step="0.01" name="interest_rate_monthly" required min="0" class="form-input font-mono-num">
                        </div>
                        <div>
                            <label for="admin_fee_percent" class="form-label">Potongan admin (%)</label>
                            <input id="admin_fee_percent" type="number" step="0.01" name="admin_fee_percent" required min="0" class="form-input font-mono-num">
                        </div>
                        <div>
                            <label for="insurance_fee_percent" class="form-label">Potongan asuransi (%)</label>
                            <input id="insurance_fee_percent" type="number" step="0.01" name="insurance_fee_percent" required min="0" class="form-input font-mono-num">
                        </div>
                        <div>
                            <label for="mandatory_savings_flat" class="form-label">Potongan simpanan wajib (Rp)</label>
                            <input id="mandatory_savings_flat" type="number" name="mandatory_savings_flat" required min="0" class="form-input font-mono-num" placeholder="300000">
                        </div>
                        <div class="flex-gap-2 mt-2">
                            <input type="checkbox" name="is_active" id="is_active" value="1" checked class="form-checkbox">
                            <label for="is_active" class="text-sm font-medium text-dark">Jadikan paket aktif</label>
                        </div>
                        <button type="submit" class="btn btn-dark btn-full mt-2">
                            Simpan paket baru
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Aturan -->
            <div class="col-span-2-lg">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar paket pinjaman</h3>
                    </div>

                    <div class="card-body">
                        <div class="rule-list">
                            @foreach($rules as $rule)
                                <div class="rule-card {{ $rule->is_active ? 'rule-card--active' : 'rule-card--inactive' }}">
                                    <div>
                                        <div class="rule-card-head">
                                            <h4 class="rule-card-title">Tenor {{ $rule->tenor_months }} bulan</h4>
                                            @if($rule->is_active)
                                                <span class="badge badge--green">Aktif</span>
                                            @else
                                                <span class="badge badge--gray">Nonaktif</span>
                                            @endif
                                        </div>
                                        <div class="rule-card-plafon">
                                            Plafon Rp{{ number_format($rule->min_plafon, 0, ',', '.') }} – Rp{{ number_format($rule->max_plafon, 0, ',', '.') }}
                                        </div>
                                        <div class="rule-specs-row">
                                            <p><span>Bunga</span> {{ $rule->interest_rate_monthly }}%/bln</p>
                                            <p><span>Admin</span> {{ $rule->admin_fee_percent }}%</p>
                                            <p><span>Asuransi</span> {{ $rule->insurance_fee_percent }}%</p>
                                            <p><span>Simpanan wajib</span> Rp{{ number_format($rule->mandatory_savings_flat, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    <div>
                                        <form action="{{ route('admin.rules.toggle', $rule->id) }}" method="POST">
                                            @csrf
                                            @if($rule->is_active)
                                                <button type="submit" class="btn btn-outline-gray">
                                                    Nonaktifkan
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-soft-orange">
                                                    Aktifkan
                                                </button>
                                            @endif
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
