<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\SavingsTransaction;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AdminReportController extends Controller
{
    public function index()
    {
        // Metrik Ringkasan untuk Dashboard Laporan
        $totalLoansDisbursed = Loan::whereIn('status', ['active', 'paid_off'])->sum('net_disbursement');
        $totalSavings = User::sum('balance_wajib') + User::sum('balance_sukarela') + User::sum('balance_pokok');

        $activeLoansCount = Loan::where('status', 'active')->count();
        $totalMembers = User::where('role', 'member')->count();

        return view('admin.reports.index', compact(
            'totalLoansDisbursed',
            'totalSavings',
            'activeLoansCount',
            'totalMembers'
        ));
    }

    public function exportLoans()
    {
        $loans = Loan::with(['user', 'rule'])->orderBy('created_at', 'desc')->get();

        $totalPrincipal = $loans->sum('principal_amount');
        $totalDeduction = $loans->sum('total_deduction');
        $totalDisbursement = $loans->sum('net_disbursement');
        $activeCount = $loans->where('status', 'active')->count();

        $pdf = Pdf::loadView('admin.reports.pdf.loans', [
            'loans' => $loans,
            'totalPrincipal' => $totalPrincipal,
            'totalDeduction' => $totalDeduction,
            'totalDisbursement' => $totalDisbursement,
            'activeCount' => $activeCount,
            'printedAt' => Carbon::now()->translatedFormat('d F Y, H:i') . ' WIB',
            'printedBy' => Auth::user()->name ?? 'Administrator',
            'logoDataUri' => $this->getLogoDataUri(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan_pinjaman_' . date('Y-m-d') . '.pdf');
    }

    public function exportSavings()
    {
        $transactions = SavingsTransaction::with('user')->orderBy('created_at', 'desc')->get();

        $approved = $transactions->where('status', 'approved');
        $totalCredit = $approved->where('type_trx', 'credit')->sum('amount');
        $totalDebit = $approved->where('type_trx', 'debit')->sum('amount');
        $netAmount = $totalCredit - $totalDebit;
        $approvedCount = $approved->count();

        $pdf = Pdf::loadView('admin.reports.pdf.savings', [
            'transactions' => $transactions,
            'totalCredit' => $totalCredit,
            'totalDebit' => $totalDebit,
            'netAmount' => $netAmount,
            'approvedCount' => $approvedCount,
            'printedAt' => Carbon::now()->translatedFormat('d F Y, H:i') . ' WIB',
            'printedBy' => Auth::user()->name ?? 'Administrator',
            'logoDataUri' => $this->getLogoDataUri(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan_simpanan_' . date('Y-m-d') . '.pdf');
    }

    private function getLogoDataUri(): ?string
    {
        $logoPath = public_path('images/logo/sarasehan-logo.png');
        if (! is_file($logoPath)) {
            return null;
        }

        $data = file_get_contents($logoPath);
        if ($data === false) {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode($data);
    }
}
