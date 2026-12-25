<section>
    <header>
        <h2 class="profile-header-title">Informasi profil</h2>

        <p class="profile-header-desc">
            Perbarui data akun, foto profil, alamat email, dan rekening pencairan Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="form-stack form-stack--lg mt-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="profile_photo" value="Foto profil" />

            <div class="profile-photo-row">
                @if($user->profile_photo)
                    <img class="avatar-lg" src="{{ asset('storage/' . $user->profile_photo) }}" alt="Foto profil">
                @else
                    <div class="avatar-lg-fallback" aria-hidden="true">
                        <svg class="icon-xl" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                @endif
                <div class="profile-photo-input">
                    <input id="profile_photo" name="profile_photo" type="file" class="form-file" accept="image/*" />
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
        </div>

        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1 is-block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 is-block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-dark">
                        Alamat email Anda belum diverifikasi.

                        <button form="send-verification" class="auth-text-link">
                            Kirim ulang tautan verifikasi
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="auth-session-status mt-2">
                            Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="bank_name" value="Nama bank" />
            <select id="bank_name" name="bank_name" class="form-select mt-1 is-block w-full">
                <option value="">Pilih bank</option>
                <option value="BCA" {{ old('bank_name', $user->bank_name) == 'BCA' ? 'selected' : '' }}>BCA (Bank Central Asia)</option>
                <option value="Mandiri" {{ old('bank_name', $user->bank_name) == 'Mandiri' ? 'selected' : '' }}>Bank Mandiri</option>
                <option value="BNI" {{ old('bank_name', $user->bank_name) == 'BNI' ? 'selected' : '' }}>BNI (Bank Negara Indonesia)</option>
                <option value="BRI" {{ old('bank_name', $user->bank_name) == 'BRI' ? 'selected' : '' }}>BRI (Bank Rakyat Indonesia)</option>
                <option value="BSI" {{ old('bank_name', $user->bank_name) == 'BSI' ? 'selected' : '' }}>BSI (Bank Syariah Indonesia)</option>
                <option value="BTN" {{ old('bank_name', $user->bank_name) == 'BTN' ? 'selected' : '' }}>BTN (Bank Tabungan Negara)</option>
                <option value="CIMB Niaga" {{ old('bank_name', $user->bank_name) == 'CIMB Niaga' ? 'selected' : '' }}>CIMB Niaga</option>
                <option value="Danamon" {{ old('bank_name', $user->bank_name) == 'Danamon' ? 'selected' : '' }}>Bank Danamon</option>
                <option value="Permata" {{ old('bank_name', $user->bank_name) == 'Permata' ? 'selected' : '' }}>Permata Bank</option>
                <option value="Lainnya" {{ old('bank_name', $user->bank_name) == 'Lainnya' ? 'selected' : '' }}>Bank lainnya</option>
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('bank_name')" />
        </div>

        <div>
            <x-input-label for="bank_account_number" value="Nomor rekening" />
            <x-text-input id="bank_account_number" name="bank_account_number" type="text" class="mt-1 is-block w-full font-mono-num" inputmode="numeric" :value="old('bank_account_number', $user->bank_account_number)" placeholder="1234567890" />
            <x-input-error class="mt-2" :messages="$errors->get('bank_account_number')" />
        </div>

        <div class="flex-gap-4">
            <x-primary-button>Simpan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-muted"
                >Tersimpan</p>
            @endif
        </div>
    </form>
</section>
