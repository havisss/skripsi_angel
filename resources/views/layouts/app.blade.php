<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Koperasi Sarasehan') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=ibm-plex-mono:400,500&display=swap" rel="stylesheet" />

        <!-- Pure CSS Stylesheet -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        <!-- Scripts (Alpine.js & Axios via Vite) -->
        @vite(['resources/js/app.js'])
    </head>
    <body class="app-body">
        <div x-data="{ sidebarOpen: false }" class="app-shell">

            <!-- Mobile Sidebar Overlay -->
            <div x-cloak x-show="sidebarOpen" x-transition.opacity class="sidebar-overlay" @click="sidebarOpen = false"></div>

            <!-- Sidebar -->
            <aside :class="sidebarOpen ? 'is-open' : ''" class="app-sidebar">
                <!-- Sidebar Header / Logo -->
                <div class="sidebar-brand">
                    <img src="{{ asset('images/logo/sarasehan-logo-white.png') }}" alt="Koperasi Sarasehan" class="sidebar-brand-logo">
                </div>

                <!-- Sidebar Navigation -->
                <div class="sidebar-scroll">
                    <p class="sidebar-section-label">Menu utama</p>
                    <nav class="sidebar-nav">
                        @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            Ringkasan
                        </a>

                        <p class="sidebar-section-label sidebar-section-label--spaced">Manajemen koperasi</p>

                        <a href="{{ route('admin.pegawai.index') }}" class="sidebar-link {{ request()->routeIs('admin.pegawai.*') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path></svg>
                            Pegawai
                        </a>

                        <a href="{{ route('admin.savings.index') }}" class="sidebar-link {{ (request()->routeIs('admin.savings.index') || request()->routeIs('admin.installments.index')) ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Verifikasi pembayaran
                        </a>

                        <a href="{{ route('admin.loans.index') }}" class="sidebar-link {{ request()->routeIs('admin.loans.index') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            Kelola pinjaman
                        </a>

                        <p class="sidebar-section-label sidebar-section-label--spaced">Laporan dan master</p>

                        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Data anggota
                        </a>

                        <a href="{{ route('admin.rules.index') }}" class="sidebar-link {{ request()->routeIs('admin.rules.*') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Master paket
                        </a>

                        <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Laporan dan ekspor
                        </a>

                        <a href="{{ route('admin.shu.index') }}" class="sidebar-link {{ request()->routeIs('admin.shu.*') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Kelola SHU
                        </a>
                        @else
                        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            Ringkasan
                        </a>
                        @endif

                        @if(Auth::user()->role === 'member')
                        <p class="sidebar-section-label sidebar-section-label--spaced">Layanan nasabah</p>

                        <a href="{{ route('savings.index') }}" class="sidebar-link {{ request()->routeIs('savings.index') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Simpanan online
                        </a>

                        <a href="{{ route('loans.create') }}" class="sidebar-link {{ request()->routeIs('loans.create') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Pengajuan pinjaman
                        </a>

                        <a href="{{ route('loans.index') }}" class="sidebar-link {{ request()->routeIs('loans.index') || request()->routeIs('loans.show') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            Detail pinjaman
                        </a>

                        <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}">
                            <svg class="sidebar-link-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Kelola akun
                        </a>
                        @endif
                    </nav>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="app-main-wrap">

                <!-- Topbar -->
                <header class="app-topbar">

                    <!-- Mobile Menu Button & Page Title -->
                    <div class="topbar-left">
                        <button @click="sidebarOpen = true" class="mobile-menu-btn" type="button" aria-label="Buka menu">
                            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                        @isset($header)
                            <div class="topbar-title">{{ $header }}</div>
                        @endisset
                    </div>

                    <!-- User Profile & Actions -->
                    <div class="topbar-actions">

                        <!-- Notifications -->
                        <div class="notif-wrapper" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="notif-trigger" type="button" aria-label="Notifikasi">
                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                    <span class="notif-badge">
                                        {{ Auth::user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </button>

                            <!-- Dropdown -->
                            <div x-cloak x-show="open" style="display: none;" class="notif-dropdown">
                                <div class="notif-dropdown-header">
                                    <h3 class="notif-dropdown-title">Notifikasi</h3>
                                    @if(Auth::user()->unreadNotifications->count() > 0)
                                        <span class="notif-dropdown-count">{{ Auth::user()->unreadNotifications->count() }} baru</span>
                                    @endif
                                </div>
                                <div class="notif-dropdown-list">
                                    @forelse(Auth::user()->unreadNotifications as $notification)
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="notif-dropdown-item">
                                                <p class="notif-dropdown-item-title">{{ $notification->data['title'] ?? 'Notifikasi baru' }}</p>
                                                <p class="notif-dropdown-item-msg line-clamp-2">{{ $notification->data['message'] ?? '' }}</p>
                                                <p class="notif-dropdown-item-time">{{ $notification->created_at->diffForHumans() }}</p>
                                            </button>
                                        </form>
                                    @empty
                                        <div class="notif-dropdown-empty">
                                            <svg class="notif-dropdown-empty-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                            <p class="notif-dropdown-empty-text">Belum ada notifikasi baru</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="notif-dropdown-footer">
                                    <a href="{{ route('notifications.index') }}" class="notif-dropdown-footer-link">Lihat semua notifikasi</a>
                                </div>
                            </div>
                        </div>

                        <div class="topbar-divider"></div>

                        <!-- Profile -->
                        <div class="topbar-profile">
                            @if(Auth::user()->profile_photo)
                                <img class="avatar-md" src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="{{ Auth::user()->name }}">
                            @else
                                <div class="avatar-md-fallback" aria-hidden="true">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            @endif
                            <div class="topbar-user-meta">
                                <p class="topbar-user-name">{{ Auth::user()->name }}</p>
                                <p class="topbar-user-role">{{ Auth::user()->role === 'admin' ? 'Admin' : 'Nasabah' }}</p>
                            </div>

                            <!-- Logout Button -->
                            <form method="POST" action="{{ route('logout') }}" class="topbar-logout-form">
                                @csrf
                                <button type="submit" class="topbar-logout-btn" title="Keluar" aria-label="Keluar">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="app-content">
                    <div class="app-container">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
