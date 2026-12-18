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
    /**
     * Hitung seluruh komponen pendapatan & simulasi SHU per nasabah untuk periode berjalan.
     */
    private function calculateCurrentPeriodShu(): array
    {
        // 1. Ambil persentase alokasi utama (total 100%)
        $gajiKaryawanPercent = (float) (ShuSetting::where('key', 'gaji_karyawan_percent')->value('value') ?? 30);
        $biayaPendidikanPercent = (float) (ShuSetting::where('key', 'biaya_pendidikan_percent')->value('value') ?? 20);
        $nasabahPercent = (float) (ShuSetting::where('key', 'nasabah_percent')->value('value') ?? 50);

        // 2. Ambil rasio pecahan porsi SHU Nasabah (Jasa Simpanan vs Jasa Pinjaman, total 100%)
        $jasaSimpananPercent = (float) (ShuSetting::where('key', 'jasa_simpanan_percent')->value('value') ?? 60);
        $jasaPinjamanPercent = (float) (ShuSetting::where('key', 'jasa_pinjaman_percent')->value('value') ?? 40);

        // 3. Ambil pendapatan periode berjalan yang belum tutup buku
        $installments = Installment::with('loan')
            ->where('status', 'paid')
            ->whereNull('shu_distributed_at')
            ->get();
        $unallocatedInterest = (float) $installments->sum('amount_interest');

        $loans = Loan::with('rule')
            ->whereIn('status', ['approved', 'active', 'paid_off'])
            ->whereNull('shu_distributed_at')
            ->get();

        $unallocatedAdminFees = (float) $loans->sum(function ($loan) {
            $adminPercent = (float) ($loan->rule->admin_fee_percent ?? 0);
            return (float) $loan->principal_amount * ($adminPercent / 100);
        });

        $totalRevenue = $unallocatedInterest + $unallocatedAdminFees;

        // 4. Alokasi nominal rupiah tingkat utama
        $gajiKaryawanAmount = $totalRevenue * ($gajiKaryawanPercent / 100);
        $biayaPendidikanAmount = $totalRevenue * ($biayaPendidikanPercent / 100);
        $shuNasabahAmount = $totalRevenue * ($nasabahPercent / 100);

        // 5. Ambil seluruh nasabah aktif & hitung variabel tabungan + kredit per nasabah
        $members = User::where('role', 'member')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Hitung kontribusi kredit (bunga cicilan terbayar + biaya admin pinjaman) per user_id
        $interestByUser = [];
        foreach ($installments as $inst) {
            if ($inst->loan) {
                $uid = $inst->loan->user_id;
                $interestByUser[$uid] = ($interestByUser[$uid] ?? 0) + (float) $inst->amount_interest;
            }
        }

        $adminFeeByUser = [];
        $hasLoanInPeriodByUser = [];
        foreach ($loans as $loan) {
            $uid = $loan->user_id;
            $adminPercent = (float) ($loan->rule->admin_fee_percent ?? 0);
            $adminFeeByUser[$uid] = ($adminFeeByUser[$uid] ?? 0) + ((float) $loan->principal_amount * ($adminPercent / 100));
            $hasLoanInPeriodByUser[$uid] = true;
        }

        $totalSavings = 0.0;
        $totalCreditContribution = 0.0;
        $rawMembers = [];

        foreach ($members as $member) {
            $memberSavings = (float) $member->balance_pokok + (float) $member->balance_wajib + (float) $member->balance_sukarela;
            $memberInterest = (float) ($interestByUser[$member->id] ?? 0);
            $memberAdminFee = (float) ($adminFeeByUser[$member->id] ?? 0);
            $creditContribution = $memberInterest + $memberAdminFee;
            $hasCredit = ($hasLoanInPeriodByUser[$member->id] ?? false) || $creditContribution > 0;

            $totalSavings += $memberSavings;
            $totalCreditContribution += $creditContribution;

            $rawMembers[] = [
                'user' => $member,
                'total_savings' => $memberSavings,
                'interest_paid' => $memberInterest,
                'admin_fee_paid' => $memberAdminFee,
                'credit_contribution' => $creditContribution,
                'has_credit' => $hasCredit,
            ];
        }

        // 6. Tentukan pool Jasa Simpanan & Jasa Pinjaman dari porsi SHU Nasabah
        if ($totalSavings > 0 && $totalCreditContribution > 0) {
            $jasaSimpananPool = $shuNasabahAmount * ($jasaSimpananPercent / 100);
            $jasaPinjamanPool = $shuNasabahAmount * ($jasaPinjamanPercent / 100);
        } elseif ($totalSavings > 0) {
            // Jika tidak ada nasabah yang berkontribusi kredit di periode ini, 100% masuk Jasa Simpanan
            $jasaSimpananPool = $shuNasabahAmount;
            $jasaPinjamanPool = 0.0;
        } elseif ($totalCreditContribution > 0) {
            $jasaSimpananPool = 0.0;
            $jasaPinjamanPool = $shuNasabahAmount;
        } else {
            $jasaSimpananPool = 0.0;
            $jasaPinjamanPool = 0.0;
        }

        // 7. Hitung rincian SHU per nasabah
        $memberAllocations = [];
        foreach ($rawMembers as $row) {
            $jasaSimpanan = $totalSavings > 0
                ? ($row['total_savings'] / $totalSavings) * $jasaSimpananPool
                : 0.0;

            $jasaPinjaman = $totalCreditContribution > 0
                ? ($row['credit_contribution'] / $totalCreditContribution) * $jasaPinjamanPool
                : 0.0;

            $totalShu = $jasaSimpanan + $jasaPinjaman;

            $memberAllocations[] = [
                'user' => $row['user'],
                'total_savings' => $row['total_savings'],
                'interest_paid' => $row['interest_paid'],
                'admin_fee_paid' => $row['admin_fee_paid'],
                'credit_contribution' => $row['credit_contribution'],
                'has_credit' => $row['has_credit'],
                'savings_share_percent' => $totalSavings > 0 ? ($row['total_savings'] / $totalSavings) * 100 : 0.0,
                'credit_share_percent' => $totalCreditContribution > 0 ? ($row['credit_contribution'] / $totalCreditContribution) * 100 : 0.0,
                'jasa_simpanan' => $jasaSimpanan,
                'jasa_pinjaman' => $jasaPinjaman,
                'total_shu' => $totalShu,
            ];
        }

        // Urutkan simulasi dari SHU tertinggi agar perbandingan antar case langsung terlihat
        usort($memberAllocations, fn ($a, $b) => $b['total_shu'] <=> $a['total_shu']);

        return compact(
            'gajiKaryawanPercent',
            'biayaPendidikanPercent',
            'nasabahPercent',
            'jasaSimpananPercent',
            'jasaPinjamanPercent',
            'installments',
            'loans',
            'unallocatedInterest',
            'unallocatedAdminFees',
            'totalRevenue',
            'gajiKaryawanAmount',
            'biayaPendidikanAmount',
            'shuNasabahAmount',
            'jasaSimpananPool',
            'jasaPinjamanPool',
            'members',
            'totalSavings',
            'totalCreditContribution',
            'memberAllocations'
        );
    }

    public function index()
    {
        $calc = $this->calculateCurrentPeriodShu();
        $distributions = ShuDistribution::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.shu.index', array_merge($calc, [
            'distributions' => $distributions,
        ]));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'gaji_karyawan_percent' => 'required|numeric|min:0|max:100',
            'biaya_pendidikan_percent' => 'required|numeric|min:0|max:100',
            'nasabah_percent' => 'required|numeric|min:0|max:100',
            'jasa_simpanan_percent' => 'required|numeric|min:0|max:100',
            'jasa_pinjaman_percent' => 'required|numeric|min:0|max:100',
        ]);

        $totalMain = $request->gaji_karyawan_percent + $request->biaya_pendidikan_percent + $request->nasabah_percent;
        if (abs($totalMain - 100) > 0.01) {
            return back()->with('error', 'Total persentase alokasi utama harus genap 100% (saat ini: ' . $totalMain . '%).');
        }

        $totalMemberSplit = $request->jasa_simpanan_percent + $request->jasa_pinjaman_percent;
        if (abs($totalMemberSplit - 100) > 0.01) {
            return back()->with('error', 'Total persentase Jasa Simpanan + Jasa Pinjaman harus genap 100% (saat ini: ' . $totalMemberSplit . '%).');
        }

        ShuSetting::updateOrCreate(['key' => 'gaji_karyawan_percent'], ['value' => $request->gaji_karyawan_percent]);
        ShuSetting::updateOrCreate(['key' => 'biaya_pendidikan_percent'], ['value' => $request->biaya_pendidikan_percent]);
        ShuSetting::updateOrCreate(['key' => 'nasabah_percent'], ['value' => $request->nasabah_percent]);
        ShuSetting::updateOrCreate(['key' => 'jasa_simpanan_percent'], ['value' => $request->jasa_simpanan_percent]);
        ShuSetting::updateOrCreate(['key' => 'jasa_pinjaman_percent'], ['value' => $request->jasa_pinjaman_percent]);

        return back()->with('success', 'Pengaturan persentase alokasi SHU (termasuk Jasa Simpanan & Jasa Pinjaman) berhasil diperbarui.');
    }

    public function distribute(Request $request)
    {
        try {
            DB::beginTransaction();

            $calc = $this->calculateCurrentPeriodShu();

            if ($calc['totalRevenue'] <= 0) {
                DB::rollBack();
                return back()->with('error', 'Tidak ada pendapatan (bunga & admin) yang tersedia untuk dibagikan pada periode ini.');
            }

            if ($calc['members']->isEmpty()) {
                DB::rollBack();
                return back()->with('error', 'Tidak ada nasabah aktif yang berhak menerima pembagian SHU.');
            }

            if ($calc['totalSavings'] <= 0 && $calc['totalCreditContribution'] <= 0) {
                DB::rollBack();
                return back()->with('error', 'Total saldo simpanan dan kontribusi kredit seluruh nasabah adalah Rp 0. SHU tidak dapat dibagikan.');
            }

            $distributedCount = 0;
            $currentPeriodStr = Carbon::now()->translatedFormat('F Y');
            $now = Carbon::now();

            // Distribusikan berdasarkan Jasa Simpanan + Jasa Pinjaman per nasabah
            foreach ($calc['memberAllocations'] as $item) {
                if ($item['total_shu'] > 0) {
                    $note = sprintf(
                        'Pembagian SHU %s (Jasa Simpanan: Rp %s + Jasa Pinjaman: Rp %s)',
                        $currentPeriodStr,
                        number_format($item['jasa_simpanan'], 0, ',', '.'),
                        number_format($item['jasa_pinjaman'], 0, ',', '.')
                    );

                    // Record transaction (tidak menambah saldo simpanan koperasi, karena ditransfer ke rekening nasabah)
                    SavingsTransaction::create([
                        'user_id' => $item['user']->id,
                        'type' => 'sukarela',
                        'amount' => round($item['total_shu'], 2),
                        'type_trx' => 'credit',
                        'status' => 'approved',
                        'note' => $note,
                    ]);

                    $distributedCount++;
                }
            }

            // Tandai cicilan & pinjaman sudah masuk tutup buku SHU
            foreach ($calc['installments'] as $inst) {
                $inst->shu_distributed_at = $now;
                $inst->save();
            }

            foreach ($calc['loans'] as $loan) {
                $loan->shu_distributed_at = $now;
                $loan->save();
            }

            // Catat log distribusi SHU
            ShuDistribution::create([
                'distributed_at' => $now,
                'total_revenue' => round($calc['totalRevenue'], 2),
                'gaji_karyawan_amount' => round($calc['gajiKaryawanAmount'], 2),
                'biaya_pendidikan_amount' => round($calc['biayaPendidikanAmount'], 2),
                'shu_nasabah_amount' => round($calc['shuNasabahAmount'], 2),
                'members_count' => $distributedCount,
            ]);

            DB::commit();

            return back()->with(
                'success',
                'Tutup Buku & Pembagian SHU berhasil diselesaikan! Rp ' .
                number_format($calc['shuNasabahAmount'], 0, ',', '.') .
                ' telah didistribusikan (Jasa Simpanan & Jasa Pinjaman) kepada ' .
                $distributedCount . ' nasabah aktif.'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pembagian SHU: ' . $e->getMessage());
        }
    }
}
