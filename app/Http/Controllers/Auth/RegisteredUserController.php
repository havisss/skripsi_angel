<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'bank_name' => ['required', 'string', 'max:100'],
            'bank_account_number' => ['required', 'string', 'max:50'],
            'document_ktp' => ['required', 'image', 'max:10240'],
            'payment_proof' => ['required', 'image', 'max:10240'],
        ]);

        // Upload KTP & Bukti Pembayaran
        $ktpPath = $request->file('document_ktp')->store('documents/ktp', 'public');
        $paymentProofPath = $request->file('payment_proof')->store('documents/registration_payment_proof', 'public');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'ktp_photo' => $ktpPath,
            'payment_proof' => $paymentProofPath,
            'is_active' => false, // Nasabah pendaftaran baru tidak langsung aktif
        ]);

        event(new Registered($user));

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Akun Anda dinonaktifkan sementara menunggu verifikasi pembayaran pendaftaran awal oleh Admin. Silakan cek secara berkala.');
    }
}
