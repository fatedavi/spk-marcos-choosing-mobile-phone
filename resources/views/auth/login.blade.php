<x-guest-layout>
    <div class="mb-8">
        <p class="text-xs font-semibold tracking-[.2em] uppercase text-[#6a7a5f] mb-3">Selamat datang</p>
        <h2 class="font-display text-4xl text-[#121816] leading-tight">Masuk ke akun</h2>
        <p class="mt-3 text-sm text-[#5f6a66] leading-relaxed">Lanjutkan untuk menghitung rekomendasi smartphone gaming Anda.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-[#2a332f]">Email</label>
            <input id="email" class="input-auth" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block text-sm font-medium text-[#2a332f]">Kata sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-sm link-auth" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif
            </div>
            <div class="relative mt-1">
                <input id="password" class="input-auth mt-0 pr-12" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" />
                <button type="button" id="toggle-password" class="absolute inset-y-0 right-0 flex items-center px-4 text-[#6b7672] hover:text-[#121816]" aria-label="Tampilkan kata sandi" aria-pressed="false">
                    <svg id="eye-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg id="eye-closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#4f6a3a] shadow-sm focus:ring-[#b8f06a]" name="remember">
                <span class="text-sm text-[#5f6a66]">Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="btn-auth mt-2">
            Masuk
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </button>
    </form>

    <p class="mt-8 text-sm text-[#5f6a66]">
        Akses akun disediakan oleh administrator.
    </p>

    <script>
        (function () {
            const btn = document.getElementById('toggle-password');
            const input = document.getElementById('password');
            const open = document.getElementById('eye-open');
            const closed = document.getElementById('eye-closed');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                open.classList.toggle('hidden', show);
                closed.classList.toggle('hidden', !show);
            });
        })();
    </script>
</x-guest-layout>
