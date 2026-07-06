<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Loan;
use App\Models\Installment;
use App\Models\SavingsTransaction;
use App\Models\ShuSetting;
use App\Models\ShuDistribution;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminShuController extends Controller
{
    public function index()
    {
        // 1. Get current SHU percentages
        $gajiKaryawanPercent = ShuSetting::where('key', 'gaji_karyawan_percent')->first()->value ?? 30;
        $biayaPendidikanPercent = ShuSetting::where('key', 'biaya_pendidikan_percent')->first()->value ?? 20;
        $nasabahPercent = ShuSetting::where('key', 'nasabah_percent')->first()->value ?? 50;

        // 2. Calculate current period revenues
        // Interest paid (unallocated)
        $unallocatedInterest = Installment::where('status', 'paid')
            ->whereNull('shu_distributed_at')
            ->sum('amount_interest');

        // Admin fee from loans approved (unallocated)
        $unallocatedLoans = Loan::with('rule')
            ->whereIn('status', ['approved', 'active', 'paid_off'])
            ->whereNull('shu_distributed_at')
            ->get();

        $unallocatedAdminFees = $unallocatedLoans->sum(function ($loan) {
            $adminPercent = $loan->rule->admin_fee_percent ?? 0;
            return $loan->principal_amount * ($adminPercent / 100);
        });

        $totalRevenue = $unallocatedInterest + $unallocatedAdminFees;

        // Calculation estimates
        $gajiKaryawanAmount = $totalRevenue * ($gajiKaryawanPercent / 100);
        $biayaPendidikanAmount = $totalRevenue * ($biayaPendidikanPercent / 100);
        $shuNasabahAmount = $totalRevenue * ($nasabahPercent / 100);

        // 3. Get history of distributions
        $distributions = ShuDistribution::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.shu.index', compact(
            'gajiKaryawanPercent',
            'biayaPendidikanPercent',
            'nasabahPercent',
            'unallocatedInterest',
            'unallocatedAdminFees',
            'totalRevenue',
            'gajiKaryawanAmount',
            'biayaPendidikanAmount',
            'shuNasabahAmount',
            'distributions'
        ));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'gaji_karyawan_percent' => 'required|numeric|min:0|max:100',
            'biaya_pendidikan_percent' => 'required|numeric|min:0|max:100',
            'nasabah_percent' => 'required|numeric|min:0|max:100',
        ]);

        $total = $request->gaji_karyawan_percent + $request->biaya_pendidikan_percent + $request->nasabah_percent;

        if (abs($total - 100) > 0.01) {
            return back()->with('error', 'Total persentase alokasi harus genap 100% (saat ini: ' . $total . '%).');
        }

        ShuSetting::updateOrCreate(['key' => 'gaji_karyawan_percent'], ['value' => $request->gaji_karyawan_percent]);
        ShuSetting::updateOrCreate(['key' => 'biaya_pendidikan_percent'], ['value' => $request->biaya_pendidikan_percent]);
        ShuSetting::updateOrCreate(['key' => 'nasabah_percent'], ['value' => $request->nasabah_percent]);

        return back()->with('success', 'Pengaturan persentase alokasi SHU berhasil diperbarui.');
    }

    public function distribute(Request $request)
    {
        try {
            DB::beginTransaction();

            // 1. Get settings
            $gajiKaryawanPercent = ShuSetting::where('key', 'gaji_karyawan_percent')->first()->value ?? 30;
            $biayaPendidikanPercent = ShuSetting::where('key', 'biaya_pendidikan_percent')->first()->value ?? 20;
            $nasabahPercent = ShuSetting::where('key', 'nasabah_percent')->first()->value ?? 50;

            // 2. Fetch unallocated interests and loans
            $installments = Installment::where('status', 'paid')
                ->whereNull('shu_distributed_at')
                ->get();
            $unallocatedInterest = $installments->sum('amount_interest');

            $loans = Loan::with('rule')
                ->whereIn('status', ['approved', 'active', 'paid_off'])
                ->whereNull('shu_distributed_at')
                ->get();
            $unallocatedAdminFees = $loans->sum(function ($loan) {
                $adminPercent = $loan->rule->admin_fee_percent ?? 0;
                return $loan->principal_amount * ($adminPercent / 100);
            });

            $totalRevenue = $unallocatedInterest + $unallocatedAdminFees;

            if ($totalRevenue <= 0) {
                return back()->with('error', 'Tidak ada pendapatan (bunga & admin) yang tersedia untuk dibagikan pada periode ini.');
            }

            $gajiKaryawanAmount = $totalRevenue * ($gajiKaryawanPercent / 100);
            $biayaPendidikanAmount = $totalRevenue * ($biayaPendidikanPercent / 100);
            $shuNasabahAmount = $totalRevenue * ($nasabahPercent / 100);

            // 3. Find active members
            $members = User::where('role', 'member')
                ->where('is_active', true)
                ->get();

            if ($members->isEmpty()) {
                return back()->with('error', 'Tidak ada nasabah aktif yang berhak menerima pembagian SHU.');
            }

            // 4. Calculate total savings of all members
            $totalSavings = $members->sum(function ($user) {
                return $user->balance_pokok + $user->balance_wajib + $user->balance_sukarela;
            });

            if ($totalSavings <= 0) {
                return back()->with('error', 'Total saldo simpanan seluruh nasabah adalah Rp 0. SHU tidak dapat dibagikan.');
            }

            $distributedCount = 0;
            $currentPeriodStr = Carbon::now()->translatedFormat('F Y');

            // 5. Distribute proportionally
            foreach ($members as $member) {
                $memberSavings = $member->balance_pokok + $member->balance_wajib + $member->balance_sukarela;
                if ($memberSavings > 0) {
                    $shareOfSHU = ($memberSavings / $totalSavings) * $shuNasabahAmount;

                    if ($shareOfSHU > 0) {
                        // Record transaction (but do NOT add to cooperative savings balance, as it goes directly to bank account)
                        SavingsTransaction::create([
                            'user_id' => $member->id,
                            'type' => 'sukarela',
                            'amount' => $shareOfSHU,
                            'type_trx' => 'credit',
                            'status' => 'approved',
                            'note' => 'Pembagian SHU Periode ' . $currentPeriodStr . ' (Transfer Rekening)',
                        ]);

                        $distributedCount++;
                    }
                }
            }

            // 6. Mark loans and installments as distributed
            foreach ($installments as $inst) {
                $inst->shu_distributed_at = Carbon::now();
                $inst->save();
            }

            foreach ($loans as $loan) {
                $loan->shu_distributed_at = Carbon::now();
                $loan->save();
            }

            // 7. Record log
            ShuDistribution::create([
                'distributed_at' => Carbon::now(),
                'total_revenue' => $totalRevenue,
                'gaji_karyawan_amount' => $gajiKaryawanAmount,
                'biaya_pendidikan_amount' => $biayaPendidikanAmount,
                'shu_nasabah_amount' => $shuNasabahAmount,
                'members_count' => $distributedCount,
            ]);

            DB::commit();

            return back()->with('success', 'Tutup Buku & Pembagian SHU berhasil diselesaikan! Rp ' . number_format($shuNasabahAmount, 0, ',', '.') . ' telah didistribusikan secara proporsional kepada ' . $distributedCount . ' nasabah.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pembagian SHU: ' . $e->getMessage());
        }
    }
}
