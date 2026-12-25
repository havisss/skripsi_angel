<nav x-data="{ open: false }" class="breeze-nav">
    <!-- Primary Navigation Menu -->
    <div class="breeze-nav-inner">
        <div class="breeze-nav-row">
            <div class="breeze-nav-brand-group">
                <!-- Logo -->
                <div class="breeze-nav-logo-wrap">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="breeze-nav-logo" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="breeze-nav-links">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="breeze-nav-settings">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="breeze-nav-trigger">
                            <div>{{ Auth::user()->name }}</div>

                            <div>
                                <svg class="breeze-nav-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="breeze-nav-hamburger-wrap">
                <button @click="open = ! open" class="breeze-nav-hamburger" type="button">
                    <svg class="icon-lg" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'is-hidden': open, 'is-inline-flex': ! open }" class="is-inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'is-hidden': ! open, 'is-inline-flex': open }" class="is-hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'is-open': open}" class="breeze-mobile-menu">
        <div class="breeze-mobile-links">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="breeze-mobile-user">
            <div class="breeze-mobile-user-info">
                <div class="breeze-mobile-user-name">{{ Auth::user()->name }}</div>
                <div class="breeze-mobile-user-email">{{ Auth::user()->email }}</div>
            </div>

            <div class="breeze-mobile-actions">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
