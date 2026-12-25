<x-app-layout>
    <x-slot name="header">
        <h2 class="page-header-title">Kelola akun</h2>
    </x-slot>

    <div class="page-section">
        <div class="profile-container">
            <div class="profile-card">
                <div class="profile-section-wrap">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="profile-card">
                <div class="profile-section-wrap">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="profile-card">
                <div class="profile-section-wrap">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
