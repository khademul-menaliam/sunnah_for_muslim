<nav x-data="{ open: false }" class="bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 shadow-sm sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-[96%] mx-auto px-4 sm:px-6 lg:px-8 py-2">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center px-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <div class="w-9 h-9 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-lg shadow-md shadow-emerald-500/20 group-hover:scale-105 group-hover:rotate-3 transition-all duration-300">
                            🕌
                        </div>
                        <span class="text-lg font-black tracking-tight text-slate-900 dark:text-white group-hover:text-emerald-600 transition-colors duration-200">
                            Sunnah<span class="text-emerald-500 font-extrabold">Life</span>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden items-center gap-1 xl:gap-2 sm:ms-4 md:ms-6 lg:ms-8 xl:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-[10px] md:text-xs lg:text-sm font-extrabold uppercase tracking-wider">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('prayer-times.index')" :active="request()->routeIs('prayer-times.*')" class="text-[10px] md:text-xs lg:text-sm font-extrabold uppercase tracking-wider">
                        {{ __('Prayer Times') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('prayers.tracker')" :active="request()->routeIs('prayers.*') || request()->routeIs('qibla.*')" class="text-[10px] md:text-xs lg:text-sm font-extrabold uppercase tracking-wider">
                        {{ __('Prayers') }}
                    </x-nav-link>

                    <x-nav-link :href="route('eating.index')" :active="request()->routeIs('eating.*')" class="text-[10px] md:text-xs lg:text-sm font-extrabold uppercase tracking-wider">
                        {{ __('Halal Eating') }}
                    </x-nav-link>

                    <x-nav-link :href="route('sunnahs.index')" :active="request()->routeIs('sunnahs.*') || request()->routeIs('adhkar.*')" class="text-[10px] md:text-xs lg:text-sm font-extrabold uppercase tracking-wider">
                        {{ __('Sunnah Checklist') }}
                    </x-nav-link>

                    <x-nav-link :href="route('income.index')" :active="request()->routeIs('income.*')" class="text-[10px] md:text-xs lg:text-sm font-extrabold uppercase tracking-wider">
                        {{ __('Halal Rizq') }}
                    </x-nav-link>

                    <x-nav-link :href="route('hadiths.index')" :active="request()->routeIs('hadiths.*')" class="text-[10px] md:text-xs lg:text-sm font-extrabold uppercase tracking-wider">
                        {{ __('Hadith Library') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Right side: Live Clock, Theme Toggle, Settings, Hamburger -->
            <div class="flex items-center gap-1.5 sm:gap-3.5">
                <!-- Live local digital clock (Responsive: Full on laptop/tablet, compact on mobile) -->
                <div x-data="{ 
                    timeFull: '', 
                    date: '',
                    updateTime() {
                        const now = new Date();
                        this.timeFull = now.toLocaleTimeString(undefined, { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
                        this.date = now.toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: 'numeric' });
                    }
                }" x-init="updateTime(); setInterval(() => updateTime(), 1000)" class="flex items-center gap-2 px-2.5 py-1.5 sm:px-4 sm:py-2 bg-gradient-to-r from-slate-50 to-slate-100/50 dark:from-slate-950/60 dark:to-slate-900/40 border border-slate-200/40 dark:border-slate-800/80 rounded-2xl text-slate-700 dark:text-slate-300 shadow-sm shrink-0 hover:border-emerald-500/20 transition-all duration-200">
                    <span class="relative flex h-1.5 w-1.5 shrink-0">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
                    </span>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-[11px] sm:text-xs font-black font-mono tracking-tight text-slate-800 dark:text-slate-100" x-text="timeFull"></span>
                        <span class="text-[8px] sm:text-[9px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-widest hidden sm:inline" x-text="date"></span>
                    </div>
                </div>

                <!-- Dark / Light / System Theme Toggle Button -->
                <button 
                    x-data="{ 
                        theme: localStorage.getItem('color-theme') || 'system',
                        cycleTheme() {
                            if (this.theme === 'system') {
                                this.theme = 'light';
                            } else if (this.theme === 'light') {
                                this.theme = 'dark';
                            } else {
                                this.theme = 'system';
                            }
                            
                            localStorage.setItem('color-theme', this.theme);
                            this.applyTheme();
                        },
                        applyTheme() {
                            if (this.theme === 'dark' || (this.theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                                document.documentElement.classList.add('dark');
                            } else {
                                document.documentElement.classList.remove('dark');
                            }
                        }
                    }"
                    x-init="
                        applyTheme();
                        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                            if (theme === 'system') applyTheme();
                        });
                    "
                    @click="cycleTheme()"
                    class="p-2 rounded-2xl bg-gradient-to-r from-slate-50 to-slate-100/50 dark:from-slate-950/60 dark:to-slate-900/40 border border-slate-200/40 dark:border-slate-800/80 text-slate-700 dark:text-slate-300 shadow-sm shrink-0 hover:border-emerald-500/20 hover:scale-105 active:scale-95 transition-all duration-200 flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 text-sm sm:text-base focus:outline-none relative group"
                    title="Toggle Theme (Light / Dark / System)"
                >
                    <!-- Light Mode Icon -->
                    <span x-show="theme === 'light'" x-transition.duration.150ms class="inline-block">☀️</span>
                    
                    <!-- Dark Mode Icon -->
                    <span x-show="theme === 'dark'" x-transition.duration.150ms class="inline-block">🌙</span>
                    
                    <!-- System Mode Icon -->
                    <span x-show="theme === 'system'" x-transition.duration.150ms class="inline-block">💻</span>

                    <!-- Premium tooltip with dynamic text -->
                    <span class="absolute bottom-[-32px] left-1/2 transform -translate-x-1/2 bg-slate-800 text-white dark:bg-slate-100 dark:text-slate-900 text-[8px] font-black uppercase tracking-widest px-2 py-0.5 rounded shadow-sm opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap z-50">
                        Theme: <span x-text="theme"></span>
                    </span>
                </button>

                <!-- Settings Dropdown / Guest buttons (Desktop/Tablet) -->
                <div class="hidden xl:flex xl:items-center">
                    @auth
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3.5 py-2 border border-slate-200/50 dark:border-slate-800 text-sm leading-4 font-bold rounded-2xl text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-950/30 hover:text-slate-800 dark:hover:text-slate-100 focus:outline-none transition ease-in-out duration-150 shadow-sm hover:scale-[1.02] active:scale-[0.98]">
                                    <span class="mr-1">👤</span>
                                    <div>{{ Auth::user()->name }}</div>

                                    <div class="ms-1.5">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                @if(Auth::user()->is_admin)
                                    <x-dropdown-link :href="route('admin.dashboard')" class="font-bold text-emerald-600 dark:text-emerald-400 border-b border-slate-100 dark:border-slate-800 mb-1 pb-2">
                                        🛡️ {{ __('Admin Dashboard') }}
                                    </x-dropdown-link>
                                @endif

                                <x-dropdown-link :href="route('profile.edit')" class="font-medium">
                                    {{ __('Profile & Settings') }}
                                </x-dropdown-link>

                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault();
                                                        this.closest('form').submit();"
                                            class="font-medium text-red-650 dark:text-red-400">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="px-3.5 py-1.5 text-xs font-bold text-slate-600 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200">
                                Log In
                            </a>
                            <a href="{{ route('register') }}" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                                Register
                            </a>
                        </div>
                    @endauth
                </div>

                <!-- Hamburger (Mobile) -->
                <div class="-me-2 flex items-center xl:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-500 dark:text-slate-440 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 focus:outline-none transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden xl:hidden bg-slate-50 dark:bg-slate-950 border-t border-slate-100 dark:border-slate-900">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('prayer-times.index')" :active="request()->routeIs('prayer-times.*')">
                {{ __('Prayer Times') }}
            </x-responsive-nav-link>
            
            <x-responsive-nav-link :href="route('prayers.tracker')" :active="request()->routeIs('prayers.*') || request()->routeIs('qibla.*')">
                {{ __('Daily Prayers') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('eating.index')" :active="request()->routeIs('eating.*')">
                {{ __('Halal Eating') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('sunnahs.index')" :active="request()->routeIs('sunnahs.*') || request()->routeIs('adhkar.*')">
                {{ __('Sunnah Checklist') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('income.index')" :active="request()->routeIs('income.*')">
                {{ __('Halal Rizq') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('hadiths.index')" :active="request()->routeIs('hadiths.*')">
                {{ __('Hadith Library') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-slate-200 dark:border-slate-800">
            <!-- Mobile Live Clock -->
            <div x-data="{ 
                time: '', 
                date: '',
                updateTime() {
                    const now = new Date();
                    this.time = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
                    this.date = now.toLocaleDateString([], { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
                }
            }" x-init="updateTime(); setInterval(() => updateTime(), 1000)" class="mx-4 mb-4 flex items-center justify-between px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-2xl text-slate-600 dark:text-slate-300 shadow-sm">
                <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">Live Local Clock</span>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-bold font-mono tracking-tight text-slate-800 dark:text-slate-200" x-text="time"></span>
                    <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider" x-text="date"></span>
                </div>
            </div>

            @auth
                <div class="px-4">
                    <div class="font-semibold text-base text-slate-800 dark:text-slate-200">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    @if(Auth::user()->is_admin)
                        <x-responsive-nav-link :href="route('admin.dashboard')" class="text-emerald-600 dark:text-emerald-400 font-bold border-b border-slate-100 dark:border-slate-800 pb-2">
                            🛡️ {{ __('Admin Dashboard') }}
                        </x-responsive-nav-link>
                    @endif

                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile & Settings') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();"
                                class="text-red-650">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="px-4 py-2 flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="w-full text-center px-4 py-2 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 rounded-xl text-sm font-bold">
                        Log In
                    </a>
                    <a href="{{ route('register') }}" class="w-full text-center px-4 py-2 bg-emerald-600 text-white rounded-xl text-sm font-bold">
                        Register
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
