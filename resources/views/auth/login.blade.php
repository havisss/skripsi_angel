<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div x-data="{ role: '{{ old('role', 'member') }}' }">
        <!-- Role Tabs -->
        <div class="flex mb-6 bg-gray-100 rounded-lg p-1">
            <button 
                type="button"
                @click="role = 'member'"
                :class="{ 'bg-white shadow-sm text-indigo-700 font-semibold': role === 'member', 'text-gray-500 hover:text-gray-700': role !== 'member' }"
                class="flex-1 py-2 px-4 rounded-md text-sm transition-all duration-200"
            >
                Masuk sebagai Nasabah
            </button>
            <button 
                type="button"
                @click="role = 'admin'"
                :class="{ 'bg-white shadow-sm text-indigo-700 font-semibold': role === 'admin', 'text-gray-500 hover:text-gray-700': role !== 'admin' }"
                class="flex-1 py-2 px-4 rounded-md text-sm transition-all duration-200"
            >
                Masuk sebagai Admin
            </button>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="hidden" name="role" x-model="role">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
    </div>
</x-guest-layout>
