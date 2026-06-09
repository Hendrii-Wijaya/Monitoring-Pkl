<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white mb-4 shadow-lg shadow-indigo-500/25">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
        </div>
        <h2 class="text-2xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Portal PKL</h2>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mt-1.5">Sistem Monitoring Magang Terpadu</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Username -->
        <div>
            <x-input-label for="username" :value="__('Username')" />
            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autofocus autocomplete="username" placeholder="Masukkan username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Ingat saya') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors" href="{{ route('register') }}">
                Belum punya akun?
            </a>

            <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold text-sm rounded-xl shadow-lg hover:shadow-indigo-500/25 transition-all duration-300 transform hover:-translate-y-0.5">
                {{ __('Masuk') }}
            </button>
        </div>
    </form>

    <div class="mt-8 p-4 bg-indigo-50/50 backdrop-blur-sm rounded-2xl border border-indigo-100/40">
        <div class="flex gap-3">
            <svg class="w-5 h-5 text-indigo-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div class="text-xs text-slate-600 leading-relaxed">
                <strong class="text-indigo-950 font-bold">Akun Demo:</strong><br>
                Guru &rarr; <span class="bg-indigo-100/80 text-indigo-800 px-1.5 py-0.5 rounded font-mono font-semibold">guru</span> / 123456<br>
                Siswa &rarr; <span class="bg-indigo-100/80 text-indigo-800 px-1.5 py-0.5 rounded font-mono font-semibold">rianti</span>, <span class="bg-indigo-100/80 text-indigo-800 px-1.5 py-0.5 rounded font-mono font-semibold">azuan</span>, <span class="bg-indigo-100/80 text-indigo-800 px-1.5 py-0.5 rounded font-mono font-semibold">wahyu</span> (pw: 123456)
            </div>
        </div>
    </div>
</x-guest-layout>
