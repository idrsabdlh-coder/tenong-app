{{--
    DESIGN.md Navigation:
    - bg-surface-card dengan border bawah (hairline outline-v)
    - Logo: "Tenong.id" dalam font Hanken Grotesk, warna primary-container (Amber)
    - Nav links: text-on-surface-v, active = border-b amber + text primary
    - User dropdown: tertiary button style
--}}
<nav x-data="{ open: false, userMenu: false }" class="bg-surface-card border-b border-outline-v/20 shadow-card sticky top-0 z-40">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- ── Logo ──────────────────────────────────────────── --}}
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                    {{-- Tenong logo mark --}}
                    <div class="h-8 w-8 rounded-lg bg-primary-container flex items-center justify-center shadow-sm">
                        <span class="font-mono font-bold text-label-md text-on-primary leading-none">T</span>
                    </div>
                    <span class="font-sans font-extrabold text-body-lg text-on-surface tracking-tight group-hover:text-primary transition-colors">
                        Tenong<span class="text-primary-container">.id</span>
                    </span>
                </a>

                {{-- ── Desktop Nav Links ──────────────────────────── --}}
                <div class="hidden sm:flex items-center gap-1">

                    <a href="{{ route('dashboard') }}"
                       id="nav-dashboard"
                       class="px-3 py-2 rounded-lg text-body-sm font-medium transition-all duration-150
                              {{ request()->routeIs('dashboard')
                                  ? 'text-on-primary-container bg-primary-container/10 font-semibold'
                                  : 'text-on-surface-v hover:text-on-surface hover:bg-surface-high' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('products.index') }}"
                       id="nav-products"
                       class="px-3 py-2 rounded-lg text-body-sm font-medium transition-all duration-150
                              {{ request()->routeIs('products.*')
                                  ? 'text-on-primary-container bg-primary-container/10 font-semibold'
                                  : 'text-on-surface-v hover:text-on-surface hover:bg-surface-high' }}">
                        Produk
                    </a>

                    <a href="{{ route('transactions.index') }}"
                       id="nav-transactions"
                       class="px-3 py-2 rounded-lg text-body-sm font-medium transition-all duration-150
                              {{ request()->routeIs('transactions.*')
                                  ? 'text-on-primary-container bg-primary-container/10 font-semibold'
                                  : 'text-on-surface-v hover:text-on-surface hover:bg-surface-high' }}">
                        Transaksi
                    </a>

                    <a href="{{ route('settlements.index') }}"
                       id="nav-settlements"
                       class="px-3 py-2 rounded-lg text-body-sm font-medium transition-all duration-150
                              {{ request()->routeIs('settlements.*')
                                  ? 'text-on-primary-container bg-primary-container/10 font-semibold'
                                  : 'text-on-surface-v hover:text-on-surface hover:bg-surface-high' }}">
                        Setoran
                    </a>

                    <a href="{{ route('sisa-tagihan') }}"
                       id="nav-sisa-tagihan"
                       class="px-3 py-2 rounded-lg text-body-sm font-medium transition-all duration-150
                              {{ request()->routeIs('sisa-tagihan')
                                  ? 'text-on-primary-container bg-primary-container/10 font-semibold'
                                  : 'text-on-surface-v hover:text-on-surface hover:bg-surface-high' }}">
                        Sisa Tagihan
                    </a>

                    <a href="{{ route('reports.index') }}"
                       id="nav-reports"
                       class="px-3 py-2 rounded-lg text-body-sm font-medium transition-all duration-150
                              {{ request()->routeIs('reports.*')
                                  ? 'text-on-primary-container bg-primary-container/10 font-semibold'
                                  : 'text-on-surface-v hover:text-on-surface hover:bg-surface-high' }}">
                        Laporan
                    </a>

                    <a href="{{ route('producer.dashboard') }}"
                       id="nav-producer-dashboard"
                       class="px-3 py-2 rounded-lg text-body-sm font-medium transition-all duration-150
                              {{ request()->routeIs('producer.dashboard')
                                  ? 'text-on-primary-container bg-primary-container/10 font-semibold'
                                  : 'text-on-surface-v hover:text-on-surface hover:bg-surface-high' }}">
                        Analisis Produsen
                    </a>
                </div>
            </div>

            {{-- ── Right Side: Role Badge + User Menu ───────────── --}}
            <div class="hidden sm:flex items-center gap-3">

                {{-- Role Badge --}}
                @auth
                    @if(auth()->user()->isProdusen())
                        <span class="badge badge-warning" title="Anda login sebagai Produsen">
                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9.664 1.319a.75.75 0 0 1 .672 0 41.059 41.059 0 0 1 8.198 5.424.75.75 0 0 1-.254 1.285 31.372 31.372 0 0 0-7.86 3.83.75.75 0 0 1-.84 0 31.508 31.508 0 0 0-2.08-1.287V9.394c0-.244.116-.463.315-.6a32.886 32.886 0 0 1 1.567-.99V8.26a26.462 26.462 0 0 0-4.9 2.41.75.75 0 0 1-.84 0 31.372 31.372 0 0 0-7.86-3.83.75.75 0 0 1-.254-1.285 41.059 41.059 0 0 1 8.198-5.424Z" clip-rule="evenodd" />
                            </svg>
                            Produsen
                        </span>
                    @else
                        <span class="badge badge-success" title="Anda login sebagai Pedagang">
                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.879 7.121A3 3 0 0 0 7.5 6.66a2.997 2.997 0 0 0 2.5 1.34 2.997 2.997 0 0 0 2.5-1.34 3 3 0 1 0 4.622-3.78l-.293-.293A2 2 0 0 0 15.415 2H4.585a2 2 0 0 0-1.414.586l-.292.292a3.018 3.018 0 0 0-.305 4.244Z"/>
                                <path d="M3 9.032a4.507 4.507 0 0 0 4.5-.29A4.48 4.48 0 0 0 10 9.5a4.48 4.48 0 0 0 2.5-.758 4.507 4.507 0 0 0 4.5.29V16.5h.25a.75.75 0 0 1 0 1.5h-4.5a.75.75 0 0 1-.75-.75v-3.5a.75.75 0 0 0-.75-.75h-2.5a.75.75 0 0 0-.75.75v3.5a.75.75 0 0 1-.75.75h-4.5a.75.75 0 0 1 0-1.5H3V9.032Z"/>
                            </svg>
                            Pedagang
                        </span>
                    @endif
                @endauth

                {{-- User Dropdown --}}
                @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                            id="btn-user-menu"
                            class="flex items-center gap-2 px-3 py-1.5 rounded-full
                                   bg-surface-high border border-outline-v/40
                                   text-body-sm text-on-surface font-medium
                                   hover:bg-surface-highest transition-all duration-150
                                   focus:outline-none focus:ring-2 focus:ring-primary-container/40">
                        {{-- Avatar initials --}}
                        <div class="h-6 w-6 rounded-full bg-primary-container/20 flex items-center justify-center shrink-0">
                            <span class="font-mono text-label-sm text-on-primary-container font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        </div>
                        <span class="max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                        <svg class="h-3.5 w-3.5 text-outline transition-transform duration-200"
                             :class="{ 'rotate-180': open }"
                             xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    {{-- Dropdown Panel --}}
                    <div x-show="open"
                         @click.outside="open = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                         class="absolute right-0 mt-2 w-56 rounded-xl bg-surface-card shadow-modal border border-outline-v/20 py-1 z-50"
                         style="display: none;">

                        <div class="px-4 py-3 border-b border-outline-v/20">
                            <p class="font-sans font-semibold text-body-sm text-on-surface truncate">{{ auth()->user()->name }}</p>
                            <p class="font-mono text-label-sm text-on-surface-v truncate mt-0.5">{{ auth()->user()->email }}</p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                           id="nav-profile"
                           class="flex items-center gap-3 px-4 py-2.5 text-body-sm text-on-surface hover:bg-surface-low transition-colors">
                            <svg class="h-4 w-4 text-on-surface-v" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM3.465 14.493a1.23 1.23 0 0 0 .41 1.412A9.957 9.957 0 0 0 10 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.41a7.002 7.002 0 0 0-13.074.003Z"/>
                            </svg>
                            Profil Saya
                        </a>

                        <div class="border-t border-outline-v/20 mt-1 pt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        id="btn-logout"
                                        class="flex w-full items-center gap-3 px-4 py-2.5 text-body-sm text-error hover:bg-error/5 transition-colors">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 0 1 5.25 2h5.5A2.25 2.25 0 0 1 13 4.25v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 0-.75-.75h-5.5a.75.75 0 0 0-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 0 0 .75-.75v-2a.75.75 0 0 1 1.5 0v2A2.25 2.25 0 0 1 10.75 18h-5.5A2.25 2.25 0 0 1 3 15.75V4.25Z" clip-rule="evenodd" />
                                        <path fill-rule="evenodd" d="M6 10a.75.75 0 0 1 .75-.75h9.546l-1.048-.943a.75.75 0 1 1 1.004-1.114l2.5 2.25a.75.75 0 0 1 0 1.114l-2.5 2.25a.75.75 0 1 1-1.004-1.114l1.048-.943H6.75A.75.75 0 0 1 6 10Z" clip-rule="evenodd" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endauth
            </div>

            {{-- ── Hamburger (Mobile) ─────────────────────────────── --}}
            <button @click="open = !open"
                    id="btn-hamburger"
                    class="sm:hidden btn-icon"
                    :aria-expanded="open">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex"
                          stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden"
                          stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- ── Mobile Menu ───────────────────────────────────────── --}}
    <div :class="{'block': open, 'hidden': !open}"
         class="hidden sm:hidden border-t border-outline-v/20 bg-surface-card">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-body-sm font-medium
                      {{ request()->routeIs('dashboard') ? 'bg-primary-container/10 text-on-primary-container font-semibold' : 'text-on-surface-v hover:bg-surface-low' }}">
                Dashboard
            </a>
            <a href="{{ route('products.index') }}"
               class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-body-sm font-medium
                      {{ request()->routeIs('products.*') ? 'bg-primary-container/10 text-on-primary-container font-semibold' : 'text-on-surface-v hover:bg-surface-low' }}">
                Produk
            </a>
            <a href="{{ route('transactions.index') }}"
               class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-body-sm font-medium
                      {{ request()->routeIs('transactions.*') ? 'bg-primary-container/10 text-on-primary-container font-semibold' : 'text-on-surface-v hover:bg-surface-low' }}">
                Transaksi
            </a>
            <a href="{{ route('settlements.index') }}"
               class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-body-sm font-medium
                      {{ request()->routeIs('settlements.*') ? 'bg-primary-container/10 text-on-primary-container font-semibold' : 'text-on-surface-v hover:bg-surface-low' }}">
                Setoran
            </a>
            <a href="{{ route('sisa-tagihan') }}"
               class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-body-sm font-medium
                      {{ request()->routeIs('sisa-tagihan') ? 'bg-primary-container/10 text-on-primary-container font-semibold' : 'text-on-surface-v hover:bg-surface-low' }}">
                Sisa Tagihan
            </a>
            <a href="{{ route('producer.dashboard') }}"
               class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-body-sm font-medium
                      {{ request()->routeIs('producer.dashboard') ? 'bg-primary-container/10 text-on-primary-container font-semibold' : 'text-on-surface-v hover:bg-surface-low' }}">
                Analisis Produsen
            </a>
        </div>


        @auth
        <div class="px-4 pb-3 border-t border-outline-v/20 pt-3">
            <div class="flex items-center gap-3 mb-3">
                <div class="h-9 w-9 rounded-full bg-primary-container/20 flex items-center justify-center shrink-0">
                    <span class="font-mono text-label-md text-on-primary-container font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                </div>
                <div>
                    <p class="font-sans font-semibold text-body-sm text-on-surface">{{ auth()->user()->name }}</p>
                    <p class="font-mono text-label-sm text-on-surface-v">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}"
               class="block px-3 py-2 rounded-xl text-body-sm text-on-surface-v hover:bg-surface-low transition-colors mb-1">
                Profil Saya
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-body-sm text-error hover:bg-error/5 transition-colors">
                    Keluar
                </button>
            </form>
        </div>
        @endauth
    </div>
</nav>
