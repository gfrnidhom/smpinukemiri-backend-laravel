<div class="min-h-dvh bg-[#F4F5F7] text-zinc-900 flex flex-col justify-between px-5 py-8 safe-top safe-bottom">
    <div class="flex-1 flex flex-col items-center justify-center w-full max-w-[390px] mx-auto">
        {{-- Minimalist Emblem --}}
        <div class="w-16 h-16 rounded-3xl bg-white shadow-[0_4px_20px_rgba(0,0,0,0.04)] flex items-center justify-center mb-5">
            <img src="{{ asset('frontend/img/logo_smp.png') }}" alt="Logo SMP NU Kemiri" class="w-10 h-10 object-contain">
        </div>

        <h1 class="text-[22px] font-bold tracking-tight text-zinc-900 text-center">Scanner Absensi QR</h1>
        <p class="text-xs text-zinc-400 mt-1 mb-7 text-center">SMP Islam Nurul Ulum Kemiri</p>

        {{-- Pure White Floating Card --}}
        <div class="w-full bg-white rounded-[28px] p-6 shadow-[0_2px_16px_rgba(0,0,0,0.03)]">
            <form wire:submit="authenticate" class="space-y-4" x-data="{ showPass: false }">
                <div>
                    <label for="pwa-login-id" class="block text-xs font-semibold text-zinc-500 mb-1.5">Email atau NIP Guru</label>
                    <input
                        id="pwa-login-id"
                        type="text"
                        wire:model="login"
                        autocomplete="username"
                        placeholder="Masukkan email atau NIP"
                        class="w-full h-12 rounded-2xl bg-[#F4F5F7] border border-transparent px-4 text-sm text-zinc-900 placeholder:text-zinc-400 focus:bg-white focus:border-zinc-900 focus:outline-none transition"
                        autofocus
                    />
                    @error('login')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="pwa-login-pass" class="block text-xs font-semibold text-zinc-500 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input
                            id="pwa-login-pass"
                            :type="showPass ? 'text' : 'password'"
                            wire:model="password"
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full h-12 rounded-2xl bg-[#F4F5F7] border border-transparent px-4 pr-16 text-sm text-zinc-900 placeholder:text-zinc-400 focus:bg-white focus:border-zinc-900 focus:outline-none transition"
                        />
                        <button type="button" @click="showPass = !showPass"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-zinc-400 hover:text-zinc-800">
                            <span x-text="showPass ? 'Tutup' : 'Lihat'"></span>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2.5 text-xs text-zinc-500 cursor-pointer pt-1">
                    <input type="checkbox" wire:model="remember" class="rounded-md border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                    <span>Ingat perangkat ini</span>
                </label>

                <button type="submit" wire:loading.attr="disabled"
                        class="w-full h-12 rounded-full bg-[#18181B] hover:bg-zinc-800 active:scale-[0.99] text-white text-sm font-semibold transition flex items-center justify-center">
                    <span wire:loading.remove wire:target="authenticate">Masuk</span>
                    <span wire:loading wire:target="authenticate">Memverifikasi...</span>
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-zinc-100 text-center">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#ECFCCB] text-[#365314] px-3 py-1 text-[11px] font-semibold">
                    Auto-Login Guru: gunakan NIP
                </span>
            </div>
        </div>

        <button type="button" data-pwa-install style="display: none;"
                class="mt-5 inline-flex items-center gap-1.5 rounded-full bg-white shadow-xs px-4 py-2 text-xs font-semibold text-zinc-800">
            Install Aplikasi ke HP
        </button>
    </div>

    <p class="text-center text-[11px] text-zinc-400 pt-6">
        &copy; {{ date('Y') }} SMP Islam Nurul Ulum Kemiri
    </p>
</div>
