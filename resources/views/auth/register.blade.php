<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Pendaftaran Anggota Baru - {{ config('app.name', 'Koperasi') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Tailwind CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            kop: {
                                green: '#047857',
                                greenDark: '#065f46',
                                light: '#ecfdf5',
                                blue: '#1e3a8a',
                                blueDark: '#172554',
                                accent: '#f59e0b',
                                accentDark: '#d97706',
                            }
                        }
                    }
                }
            }
        </script>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-[#f4f7f6] min-h-screen py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
        <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            
            <!-- Left Info Panel (Syarat & Ketentuan) -->
            <div class="lg:col-span-5 bg-gradient-to-br from-kop-blueDark to-kop-blue p-8 lg:p-12 text-white flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-3 mb-8">
                        <div class="w-12 h-12 rounded-2xl bg-kop-green flex items-center justify-center shadow-inner">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h1 class="text-lg font-extrabold tracking-wide">KOPERASI</h1>
                            <p class="text-xs text-blue-200 uppercase tracking-widest font-bold">Sejahtera</p>
                        </div>
                    </div>

                    <h2 class="text-2xl font-black mb-6 leading-tight">Syarat & Ketentuan Menjadi Anggota</h2>

                    <!-- Steps Timeline -->
                    <div class="space-y-6">
                        <!-- Step 1 -->
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full bg-kop-green flex items-center justify-center text-sm font-bold shadow-md">1</div>
                                <div class="w-0.5 h-full bg-white/20 my-1"></div>
                            </div>
                            <div class="pb-4">
                                <h4 class="font-bold text-sm">Dokumen & Persyaratan</h4>
                                <p class="text-xs text-blue-100/80 mt-1 leading-relaxed">Menyiapkan berkas scan/foto KTP untuk diunggah di form pendaftaran.</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full bg-kop-green flex items-center justify-center text-sm font-bold shadow-md">2</div>
                                <div class="w-0.5 h-full bg-white/20 my-1"></div>
                            </div>
                            <div class="pb-4">
                                <h4 class="font-bold text-sm">Biaya Pendaftaran Awal</h4>
                                <ul class="text-xs text-blue-100/80 mt-1.5 space-y-1 list-disc pl-4">
                                    <li>Simpanan Pokok: <strong>Rp 500.000</strong> (sekali bayar)</li>
                                    <li>Simpanan Wajib Awal: <strong>Rp 500.000</strong> (bulanan min. Rp 25.000)</li>
                                    <li>Administrasi Buku: <strong>Rp 10.000</strong></li>
                                    <li>Dana Solidaritas: <strong>Rp 25.000</strong></li>
                                </ul>
                                <div class="mt-2 text-xs font-extrabold text-kop-accent">Total Transfer: Rp 1.035.000</div>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full bg-kop-green flex items-center justify-center text-sm font-bold shadow-md">3</div>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm">Transfer Rekening Koperasi</h4>
                                <p class="text-xs text-blue-100/80 mt-1 leading-relaxed">Kirim pembayaran sebesar <strong>Rp 1.035.000</strong> ke rekening berikut:</p>
                                <div class="mt-2 bg-white/10 p-3 rounded-xl border border-white/10 text-xs">
                                    <div class="font-bold text-kop-accent">Bank Mandiri</div>
                                    <div class="text-sm font-mono font-bold tracking-wider mt-0.5">123-456-7890-00</div>
                                    <div class="text-[10px] text-gray-300 mt-0.5">a/n Koperasi Sejahtera</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-white/10 text-center lg:text-left">
                    <p class="text-xs text-blue-200">Sudah memiliki akun?</p>
                    <a href="{{ route('login') }}" class="inline-block mt-2 text-sm font-bold text-white hover:text-kop-accent underline transition">Masuk di sini</a>
                </div>
            </div>

            <!-- Right Panel (Registration Form) -->
            <div class="lg:col-span-7 p-8 lg:p-12 bg-white flex flex-col justify-center">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Formulir Pendaftaran</h3>

                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <!-- Name & Email Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Lengkap</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:bg-white focus:outline-none transition duration-150" placeholder="Nama Lengkap Anda" />
                            @error('name')
                                <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-gray-500 uppercase mb-1">Alamat Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:bg-white focus:outline-none transition duration-150" placeholder="nama@email.com" />
                            @error('email')
                                <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Password Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-bold text-gray-500 uppercase mb-1">Password</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:bg-white focus:outline-none transition duration-150" placeholder="••••••••" />
                            @error('password')
                                <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-gray-500 uppercase mb-1">Konfirmasi Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:bg-white focus:outline-none transition duration-150" placeholder="••••••••" />
                            @error('password_confirmation')
                                <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="border-t border-gray-100 my-4"></div>

                    <!-- Bank Information -->
                    <h4 class="text-xs font-extrabold text-kop-green uppercase tracking-wider mb-2">Informasi Rekening Bank Pencairan</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="bank_name" class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Bank</label>
                            <input id="bank_name" type="text" name="bank_name" value="{{ old('bank_name') }}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:bg-white focus:outline-none transition duration-150" placeholder="Contoh: BCA, Mandiri, BRI" />
                            @error('bank_name')
                                <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bank_account_number" class="block text-xs font-bold text-gray-500 uppercase mb-1">Nomor Rekening</label>
                            <input id="bank_account_number" type="text" name="bank_account_number" value="{{ old('bank_account_number') }}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:border-kop-green focus:bg-white focus:outline-none transition duration-150" placeholder="Nomor rekening bank Anda" />
                            @error('bank_account_number')
                                <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="border-t border-gray-100 my-4"></div>

                    <!-- Uploads -->
                    <h4 class="text-xs font-extrabold text-kop-green uppercase tracking-wider mb-2">Upload Berkas Pendukung</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="document_ktp" class="block text-xs font-bold text-gray-500 uppercase mb-1">Foto KTP (.jpg, .png)</label>
                            <input id="document_ktp" type="file" name="document_ktp" required accept="image/*" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:border-kop-green focus:bg-white focus:outline-none transition duration-150 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-kop-light file:text-kop-green" />
                            @error('document_ktp')
                                <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="payment_proof" class="block text-xs font-bold text-gray-500 uppercase mb-1">Bukti Transfer (Rp 1.035.000)</label>
                            <input id="payment_proof" type="file" name="payment_proof" required accept="image/*" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:border-kop-green focus:bg-white focus:outline-none transition duration-150 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-kop-light file:text-kop-green" />
                            @error('payment_proof')
                                <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Terms Accept -->
                    <div class="mt-6 flex items-start">
                        <input id="terms_accepted" type="checkbox" name="terms_accepted" required class="h-4.5 w-4.5 text-kop-green border-gray-300 rounded focus:ring-kop-green mt-0.5 cursor-pointer" />
                        <label for="terms_accepted" class="ml-2 text-xs text-gray-500 leading-relaxed cursor-pointer select-none">
                            Saya menyatakan bahwa saya telah mentransfer biaya pendaftaran sebesar Rp 1.035.000 ke rekening Koperasi Sejahtera dan menyetujui seluruh <span class="font-bold text-kop-green">Syarat & Ketentuan</span> di atas.
                        </label>
                    </div>

                    <!-- Submit -->
                    <div class="mt-6">
                        <button type="submit" class="w-full py-3 px-4 bg-kop-green hover:bg-kop-greenDark text-white font-extrabold text-sm rounded-xl transition duration-150 shadow-lg shadow-kop-green/20">
                            Kirim Pendaftaran & Berkas
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </body>
</html>
