<x-guest-layout>
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Left Side: Banner -->
        <div class="hidden md:flex flex-1 bg-gradient-to-br from-amber-500 to-orange-600 p-12 text-white flex-col justify-center relative overflow-hidden">
            <!-- Decorative Orbs -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-80 h-80 bg-orange-400/20 rounded-full blur-2xl"></div>
            
            <div class="relative z-10 max-w-lg">
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-8 backdrop-blur-sm border border-white/30 shadow-lg">
                    <span class="font-mono text-3xl font-bold">T</span>
                </div>
                <h1 class="font-sans text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4 text-white">Tenong.id</h1>
                <p class="font-sans text-lg text-white/90 leading-relaxed mb-8">Pusat kendali modern untuk pedagang dan produsen. Pantau penjualan, setoran, dan tagihan dengan efisien dan elegan.</p>
                
                <div class="flex items-center gap-5 text-white/90 font-mono text-sm">
                    <span class="flex items-center gap-2"><svg class="w-5 h-5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Terorganisir</span>
                    <span class="flex items-center gap-2"><svg class="w-5 h-5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Real-time</span>
                    <span class="flex items-center gap-2"><svg class="w-5 h-5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Estetik</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="flex-[1.2] flex flex-col justify-center items-center p-6 sm:p-12 bg-surface-lowest relative">
            <div class="w-full max-w-md">
                <div class="md:hidden flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-md">
                        <span class="font-mono text-2xl font-bold text-white">T</span>
                    </div>
                    <span class="font-sans text-2xl font-extrabold text-on-surface">Tenong.id</span>
                </div>

                <div class="mb-8">
                    <h2 class="font-sans text-2xl sm:text-3xl font-bold text-on-surface mb-2">Selamat Datang 👋</h2>
                    <p class="font-sans text-on-surface-v">Silakan masuk ke akun Anda.</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block font-sans text-sm font-semibold text-on-surface mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                               class="w-full rounded-xl border-outline/30 bg-surface-low focus:bg-surface-lowest px-4 py-3 text-on-surface focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all font-sans outline-none shadow-sm">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 font-sans text-sm" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block font-sans text-sm font-semibold text-on-surface">Password</label>
                            @if (Route::has('password.request'))
                                <a class="font-sans text-sm font-medium text-amber-600 hover:text-amber-700 transition-colors" href="{{ route('password.request') }}">Lupa sandi?</a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="w-full rounded-xl border-outline/30 bg-surface-low focus:bg-surface-lowest px-4 py-3 text-on-surface focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all font-sans outline-none shadow-sm">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 font-sans text-sm" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-outline/40 text-amber-600 focus:ring-amber-500 focus:ring-offset-0 bg-surface-low h-4 w-4">
                        <label for="remember_me" class="ml-2 block font-sans text-sm text-on-surface-v">Ingat saya</label>
                    </div>

                    <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-sans font-semibold py-3.5 px-4 rounded-xl shadow-md hover:shadow-lg transition-all active:scale-[0.98] flex items-center justify-center gap-2 mt-2">
                        Masuk
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                    
                    @if (Route::has('register'))
                    <p class="text-center font-sans text-sm text-on-surface-v mt-6">
                        Belum punya akun? <a href="{{ route('register') }}" class="font-medium text-amber-600 hover:text-amber-700 underline underline-offset-2">Daftar sekarang</a>
                    </p>
                    @endif
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
