<x-guest-layout>
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Left Side: Banner -->
        <div class="hidden md:flex flex-[0.8] bg-gradient-to-br from-amber-500 to-orange-600 p-12 text-white flex-col justify-center relative overflow-hidden">
            <!-- Decorative Orbs -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-80 h-80 bg-orange-400/20 rounded-full blur-2xl"></div>
            
            <div class="relative z-10 max-w-lg">
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-8 backdrop-blur-sm border border-white/30 shadow-lg">
                    <span class="font-mono text-3xl font-bold">T</span>
                </div>
                <h1 class="font-sans text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4 text-white">Bergabung Bersama Kami</h1>
                <p class="font-sans text-lg text-white/90 leading-relaxed mb-8">Pusat kendali modern untuk pedagang dan produsen. Mulai kelola bisnis dengan lebih baik hari ini.</p>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="flex-1 flex flex-col justify-center items-center p-6 sm:p-12 bg-surface-lowest relative">
            <div class="w-full max-w-md">
                <div class="md:hidden flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-md">
                        <span class="font-mono text-2xl font-bold text-white">T</span>
                    </div>
                    <span class="font-sans text-2xl font-extrabold text-on-surface">Tenong.id</span>
                </div>

                <div class="mb-8">
                    <h2 class="font-sans text-2xl sm:text-3xl font-bold text-on-surface mb-2">Buat Akun Baru</h2>
                    <p class="font-sans text-on-surface-v">Lengkapi data Anda untuk mendaftar.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block font-sans text-sm font-semibold text-on-surface mb-1.5">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                               class="w-full rounded-xl border-outline/30 bg-surface-low focus:bg-surface-lowest px-4 py-3 text-on-surface focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all font-sans outline-none shadow-sm">
                        <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-red-600 font-sans text-sm" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block font-sans text-sm font-semibold text-on-surface mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                               class="w-full rounded-xl border-outline/30 bg-surface-low focus:bg-surface-lowest px-4 py-3 text-on-surface focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all font-sans outline-none shadow-sm">
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-red-600 font-sans text-sm" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block font-sans text-sm font-semibold text-on-surface mb-1.5">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                               class="w-full rounded-xl border-outline/30 bg-surface-low focus:bg-surface-lowest px-4 py-3 text-on-surface focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all font-sans outline-none shadow-sm">
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-red-600 font-sans text-sm" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block font-sans text-sm font-semibold text-on-surface mb-1.5">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                               class="w-full rounded-xl border-outline/30 bg-surface-low focus:bg-surface-lowest px-4 py-3 text-on-surface focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all font-sans outline-none shadow-sm">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-red-600 font-sans text-sm" />
                    </div>

                    <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-sans font-semibold py-3.5 px-4 rounded-xl shadow-md hover:shadow-lg transition-all active:scale-[0.98] flex items-center justify-center gap-2 mt-4">
                        Daftar
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                    
                    <p class="text-center font-sans text-sm text-on-surface-v mt-6">
                        Sudah punya akun? <a href="{{ route('login') }}" class="font-medium text-amber-600 hover:text-amber-700 underline underline-offset-2">Masuk di sini</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
