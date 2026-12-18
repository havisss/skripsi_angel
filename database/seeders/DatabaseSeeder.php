<?php

namespace Database\Seeders;

use App\Models\Installment;
use App\Models\Loan;
use App\Models\LoanRule;
use App\Models\SavingsTransaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with realistic cooperative cases.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // ============================================================
        // 1. AKUN ADMIN / PEGAWAI
        // ============================================================
        User::create([
            'name' => 'Administrator Koperasi',
            'email' => 'admin@koperasi.com',
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
        ]);

        // ============================================================
        // 2. ATURAN PINJAMAN (LOAN RULES)
        // ============================================================
        $ruleTier1 = LoanRule::create([
            'min_plafon' => 1000000,
            'max_plafon' => 9999999,
            'tenor_months' => 12,
            'interest_rate_monthly' => 1.00, // 1% flat / bulan
            'admin_fee_percent' => 2.00,     // 2%
            'insurance_fee_percent' => 1.00, // 1%
            'mandatory_savings_flat' => 300000,
            'is_active' => true,
        ]);

        $ruleTier2 = LoanRule::create([
            'min_plafon' => 10000000,
            'max_plafon' => 25000000,
            'tenor_months' => 24,
            'interest_rate_monthly' => 0.50, // 0.5% flat / bulan
            'admin_fee_percent' => 2.00,     // 2%
            'insurance_fee_percent' => 1.00, // 1%
            'mandatory_savings_flat' => 300000,
            'is_active' => true,
        ]);

        // Helper pencatat riwayat simpanan yang konsisten dengan saldo user
        $seedSavings = function (User $user, float $pokok, float $wajib, float $sukarela, int $monthsAgo = 6): void {
            $baseTime = Carbon::now()->subMonths($monthsAgo);

            if ($pokok > 0) {
                SavingsTransaction::create([
                    'user_id' => $user->id,
                    'type' => 'pokok',
                    'amount' => $pokok,
                    'type_trx' => 'credit',
                    'status' => 'approved',
                    'note' => 'Simpanan pendaftaran awal',
                    'created_at' => $baseTime,
                    'updated_at' => $baseTime,
                ]);
            }

            if ($wajib > 0) {
                SavingsTransaction::create([
                    'user_id' => $user->id,
                    'type' => 'wajib',
                    'amount' => $wajib,
                    'type_trx' => 'credit',
                    'status' => 'approved',
                    'note' => 'Akumulasi simpanan wajib anggota',
                    'created_at' => $baseTime->copy()->addDays(2),
                    'updated_at' => $baseTime->copy()->addDays(2),
                ]);
            }

            if ($sukarela > 0) {
                SavingsTransaction::create([
                    'user_id' => $user->id,
                    'type' => 'sukarela',
                    'amount' => $sukarela,
                    'type_trx' => 'credit',
                    'status' => 'approved',
                    'note' => 'Setoran simpanan sukarela',
                    'created_at' => $baseTime->copy()->addMonths(1),
                    'updated_at' => $baseTime->copy()->addMonths(1),
                ]);
            }
        };

        // Helper pembuat pinjaman & jadwal cicilan
        $seedLoan = function (
            User $user,
            LoanRule $rule,
            float $principal,
            string $status,
            int $paidCount = 0,
            bool $hasPendingProofOnNext = false,
            ?string $rejectionNote = null,
            int $startMonthsAgo = 6
        ): Loan {
            $adminFee = $principal * ($rule->admin_fee_percent / 100);
            $insuranceFee = $principal * ($rule->insurance_fee_percent / 100);
            $totalDeduction = $adminFee + $insuranceFee + $rule->mandatory_savings_flat;
            $netDisbursement = $principal - $totalDeduction;

            $createdAt = Carbon::now()->subMonths($startMonthsAgo);

            $loan = Loan::create([
                'user_id' => $user->id,
                'rule_id' => $rule->id,
                'principal_amount' => $principal,
                'net_disbursement' => $netDisbursement,
                'total_deduction' => $totalDeduction,
                'status' => $status,
                'rejection_note' => $rejectionNote,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            if (in_array($status, ['approved', 'active', 'paid_off'], true)) {
                $tenor = $rule->tenor_months;
                $pokokPerBulan = round($principal / $tenor, 2);
                $bungaFlat = round($principal * ($rule->interest_rate_monthly / 100), 2);

                for ($i = 1; $i <= $tenor; $i++) {
                    $dueDate = $createdAt->copy()->addMonths($i);
                    $isPaid = $i <= $paidCount;
                    $isPendingProof = ! $isPaid && $hasPendingProofOnNext && $i === ($paidCount + 1);

                    Installment::create([
                        'loan_id' => $loan->id,
                        'due_date' => $dueDate->format('Y-m-d'),
                        'amount_principal' => $pokokPerBulan,
                        'amount_interest' => $bungaFlat,
                        'status' => $isPaid ? 'paid' : 'unpaid',
                        'proof_of_payment' => ($isPaid || $isPendingProof) ? 'documents/installments/dummy_proof.jpg' : null,
                        'paid_at' => $isPaid ? $dueDate->copy()->subDays(2) : null,
                        'created_at' => $createdAt,
                        'updated_at' => $isPaid ? $dueDate->copy()->subDays(2) : $createdAt,
                    ]);
                }
            }

            return $loan;
        };

        // ============================================================
        // 3. CASE 1: TABUNGAN BESAR + KREDIT LUNAS (SHU TERTINGGI)
        // ============================================================
        $andi = User::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@koperasi.com',
            'password' => $password,
            'role' => 'member',
            'balance_pokok' => 500000,
            'balance_wajib' => 1500000,
            'balance_sukarela' => 8000000, // Total tabungan: Rp 10.000.000
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'is_active' => true,
        ]);
        $seedSavings($andi, 500000, 1500000, 8000000, 25);
        // Pinjaman 15 Juta (Tier 2, 24 bln) — Lunas seluruh 24 cicilan
        // Kontribusi kredit: Admin Rp 300.000 + Bunga (24 x Rp 75.000 = Rp 1.800.000) = Rp 2.100.000
        $seedLoan($andi, $ruleTier2, 15000000, 'paid_off', 24, false, null, 25);

        // ============================================================
        // 4. CASE 2: TABUNGAN SEDANG + KREDIT AKTIF (+ PENDING VERIFIKASI)
        // ============================================================
        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@koperasi.com',
            'password' => $password,
            'role' => 'member',
            'balance_pokok' => 500000,
            'balance_wajib' => 1000000,
            'balance_sukarela' => 3500000, // Total tabungan: Rp 5.000.000
            'bank_name' => 'BRI',
            'bank_account_number' => '009876543210',
            'is_active' => true,
        ]);
        $seedSavings($budi, 500000, 1000000, 3500000, 8);
        // Pinjaman 8 Juta (Tier 1, 12 bln) — 6 cicilan lunas, cicilan ke-7 menunggu verifikasi admin
        // Kontribusi kredit: Admin Rp 160.000 + Bunga (6 x Rp 80.000 = Rp 480.000) = Rp 640.000
        $seedLoan($budi, $ruleTier1, 8000000, 'approved', 6, true, null, 7);
        // Tambahan 1 transaksi setoran sukarela pending (untuk demo approval simpanan)
        SavingsTransaction::create([
            'user_id' => $budi->id,
            'type' => 'sukarela',
            'amount' => 500000,
            'type_trx' => 'credit',
            'status' => 'pending',
            'proof_of_payment' => 'documents/savings/dummy_proof.jpg',
            'note' => 'Setoran sukarela bulan ini (menunggu verifikasi)',
        ]);

        // ============================================================
        // 5. CASE 3: TABUNGAN KECIL + KREDIT AKTIF
        // ============================================================
        $citra = User::create([
            'name' => 'Citra Dewi',
            'email' => 'citra@koperasi.com',
            'password' => $password,
            'role' => 'member',
            'balance_pokok' => 500000,
            'balance_wajib' => 800000,
            'balance_sukarela' => 700000, // Total tabungan: Rp 2.000.000
            'bank_name' => 'Mandiri',
            'bank_account_number' => '137000998877',
            'is_active' => true,
        ]);
        $seedSavings($citra, 500000, 800000, 700000, 6);
        // Pinjaman 5 Juta (Tier 1, 12 bln) — 4 cicilan lunas
        // Kontribusi kredit: Admin Rp 100.000 + Bunga (4 x Rp 50.000 = Rp 200.000) = Rp 300.000
        $seedLoan($citra, $ruleTier1, 5000000, 'approved', 4, false, null, 5);

        // ============================================================
        // 6. CASE 4: TABUNGAN BESAR + TANPA KREDIT (PEMBANDING CASE 1)
        // ============================================================
        $dewi = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@koperasi.com',
            'password' => $password,
            'role' => 'member',
            'balance_pokok' => 500000,
            'balance_wajib' => 1500000,
            'balance_sukarela' => 8000000, // Total tabungan: Rp 10.000.000 (sama seperti Andi, tapi tanpa kredit)
            'bank_name' => 'BNI',
            'bank_account_number' => '0455667788',
            'is_active' => true,
        ]);
        $seedSavings($dewi, 500000, 1500000, 8000000, 12);

        // ============================================================
        // 7. CASE 5: TABUNGAN KECIL + TANPA KREDIT
        // ============================================================
        $eko = User::create([
            'name' => 'Eko Wijaya',
            'email' => 'eko@koperasi.com',
            'password' => $password,
            'role' => 'member',
            'balance_pokok' => 500000,
            'balance_wajib' => 500000,
            'balance_sukarela' => 500000, // Total tabungan: Rp 1.500.000
            'bank_name' => 'BCA',
            'bank_account_number' => '8877665544',
            'is_active' => true,
        ]);
        $seedSavings($eko, 500000, 500000, 500000, 5);

        // ============================================================
        // 8. CASE 6: PENGAJUAN PINJAMAN PENDING (MENUNGGU PERSETUJUAN)
        // ============================================================
        $fajar = User::create([
            'name' => 'Fajar Nugroho',
            'email' => 'fajar@koperasi.com',
            'password' => $password,
            'role' => 'member',
            'balance_pokok' => 500000,
            'balance_wajib' => 500000,
            'balance_sukarela' => 1000000, // Total tabungan: Rp 2.000.000
            'bank_name' => 'BRI',
            'bank_account_number' => '012233445566',
            'is_active' => true,
        ]);
        $seedSavings($fajar, 500000, 500000, 1000000, 4);
        // Pinjaman 6 Juta masih pending — 0 cicilan, belum dihitung Jasa Pinjaman
        $seedLoan($fajar, $ruleTier1, 6000000, 'pending', 0, false, null, 0);

        // ============================================================
        // 9. CASE 7: PENGAJUAN PINJAMAN DITOLAK (REJECTED)
        // ============================================================
        $gita = User::create([
            'name' => 'Gita Maharani',
            'email' => 'gita@koperasi.com',
            'password' => $password,
            'role' => 'member',
            'balance_pokok' => 500000,
            'balance_wajib' => 500000,
            'balance_sukarela' => 1500000, // Total tabungan: Rp 2.500.000
            'bank_name' => 'Mandiri',
            'bank_account_number' => '144001122334',
            'is_active' => true,
        ]);
        $seedSavings($gita, 500000, 500000, 1500000, 6);
        // Pinjaman 20 Juta ditolak — tidak dapat Jasa Pinjaman
        $seedLoan(
            $gita,
            $ruleTier2,
            20000000,
            'rejected',
            0,
            false,
            'Dokumen jaminan BPKB belum jelas dan rasio angsuran melebihi batas kemampuan.',
            2
        );

        // ============================================================
        // 10. CASE 8: NASABAH BARU DAFTAR (BELUM AKTIF / PENDING VERIFIKASI)
        // ============================================================
        User::create([
            'name' => 'Hendra Kusuma',
            'email' => 'hendra@koperasi.com',
            'password' => $password,
            'role' => 'member',
            'balance_pokok' => 0,
            'balance_wajib' => 0,
            'balance_sukarela' => 0,
            'bank_name' => 'BNI',
            'bank_account_number' => '0998877665',
            'ktp_photo' => 'documents/ktp/dummy_ktp.jpg',
            'payment_proof' => 'documents/registration_payment_proof/dummy_payment.jpg',
            'is_active' => false, // Belum diverifikasi admin, tidak masuk perhitungan SHU
        ]);
    }
}
