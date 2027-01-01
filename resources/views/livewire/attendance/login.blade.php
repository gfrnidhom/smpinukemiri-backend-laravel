<div class="w-full max-w-[390px] mx-auto">
    {{-- Minimalist Brand Mark (Identical to PWA Neobank Login) --}}
    <div class="flex flex-col items-center text-center mb-7">
        <div class="w-16 h-16 rounded-3xl bg-white shadow-[0_4px_20px_rgba(0,0,0,0.04)] flex items-center justify-center mb-5">
            <img src="{{ asset('frontend/img/logo_smp.png') }}" alt="Logo SMP NU Kemiri" class="w-10 h-10 object-contain">
        </div>
        <h1 class="text-[22px] font-bold tracking-tight text-zinc-900">Masuk ke Sistem Absensi</h1>
        <p class="mt-1 text-xs text-zinc-400">SMP Islam Nurul Ulum Kemiri</p>
    </div>

    {{-- Pure White Floating Card --}}
    <div class="bg-white rounded-[28px] p-6 shadow-[0_2px_16px_rgba(0,0,0,0.03)]">
        <form wire:submit="authenticate" class="space-y-4" x-data="{ showPass: false }">
            <div>
                <label for="identifier" class="block text-xs font-semibold text-zinc-500 mb-1.5">Email atau NIP Guru</label>
                <input
                    id="identifier"
                    type="text"
                    wire:model="identifier"
                    placeholder="email@sekolah.sch.id atau NIP"
                    autocomplete="username"
                    autofocus
                    class="w-full h-12 rounded-2xl bg-[#F4F5F7] border border-transparent px-4 text-sm text-zinc-900 placeholder:text-zinc-400 focus:bg-white focus:border-zinc-900 focus:outline-none transition"
                />
                @error('identifier')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-zinc-500 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input
                        id="password"
                        :type="showPass ? 'text' : 'password'"
                        wire:model="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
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

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-xs text-zinc-500 cursor-pointer">
                    <input type="checkbox" wire:model="remember" class="rounded-md border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('home-dashboard') }}" class="text-xs font-semibold text-zinc-400 hover:text-zinc-900 transition">
                    Kembali ke Website
                </a>
            </div>

            <button type="submit" class="w-full h-12 rounded-full bg-[#18181B] hover:bg-zinc-800 active:scale-[0.99] text-white text-sm font-semibold transition flex items-center justify-center" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="authenticate">Masuk</span>
                <span wire:loading wire:target="authenticate">Memproses...</span>
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-zinc-100 text-center">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#ECFCCB] text-[#365314] px-3 py-1 text-[11px] font-semibold">
                Guru aktif bisa langsung login dengan Email / NIP
            </span>
        </div>
    </div>
</div>
