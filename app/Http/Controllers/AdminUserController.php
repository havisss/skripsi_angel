<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'member')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        $wasInactive = !$user->is_active;
        
        // Cek jika status 1 jadi 0 (nonaktif), 0 jadi 1 (aktif)
        $user->is_active = !$user->is_active;
        
        // Jika sedang diaktifkan dan belum memiliki saldo awal pendaftaran
        if ($wasInactive && $user->balance_pokok == 0 && $user->balance_wajib == 0) {
            $user->balance_pokok = 500000;
            $user->balance_wajib = 500000;
            
            // Catat transaksi simpanan pokok
            \App\Models\SavingsTransaction::create([
                'user_id' => $user->id,
                'type' => 'pokok',
                'amount' => 500000,
                'type_trx' => 'credit',
                'status' => 'approved',
                'note' => 'Simpanan pendaftaran awal',
            ]);
            
            // Catat transaksi simpanan wajib
            \App\Models\SavingsTransaction::create([
                'user_id' => $user->id,
                'type' => 'wajib',
                'amount' => 500000,
                'type_trx' => 'credit',
                'status' => 'approved',
                'note' => 'Simpanan pendaftaran awal',
            ]);
        }
        
        $user->save();

        $statusStr = $user->is_active ? 'diaktifkan dan saldo pendaftaran awal (Pokok & Wajib) dikreditkan' : 'dinonaktifkan';
        return back()->with('success', "Akun nasabah berhasil {$statusStr}.");
    }

    public function show($id)
    {
        $user = User::where('role', 'member')->findOrFail($id);
        
        $savingsTransactions = $user->savingsTransactions()
            ->orderBy('created_at', 'desc')
            ->get();
            
        $loans = $user->loans()
            ->with('rule')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.users.show', compact('user', 'savingsTransactions', 'loans'));
    }
}
