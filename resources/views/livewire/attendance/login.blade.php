<div class="w-full max-w-[380px]">
    <div class="mb-6">
        <div class="w-9 h-9 rounded-lg bg-[#046c38] text-amber-200 border border-amber-300/40 flex items-center justify-center font-bold text-xs mb-4">
            SN
        </div>
        <h1 class="text-xl font-semibold tracking-[-0.02em] text-slate-950">Masuk ke Sistem Absensi</h1>
        <p class="mt-1 text-[13px] text-slate-500">SMP Islam Nurul Ulum Kemiri</p>
    </div>

    <div class="shadcn-card p-6">
        <form wire:submit="authenticate" class="space-y-4">
            <div>
                <label for="identifier" class="block text-xs font-medium text-slate-700 mb-1.5">Email atau NIP Guru</label>
                <input
                    id="identifier"
                    type="text"
                    wire:model="identifier"
                    placeholder="email@sekolah.sch.id atau NIP"
                    autocomplete="username"
                    autofocus
                    class="shadcn-input"
                />
                @error('identifier')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-slate-700 mb-1.5">Password</label>
                <input
                    id="password"
                    type="password"
                    wire:model="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    class="shadcn-input"
                />
                @error('password')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between pt-0.5">
                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-[#046c38] focus:ring-[#046c38]">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('home-dashboard') }}" class="text-xs font-medium text-slate-500 hover:text-slate-900">
                    Kembali ke Website
                </a>
            </div>

            <button type="submit" class="shadcn-btn-primary w-full h-10" wire:loading.attr="disabled">
                <span wire:loading.remove>Masuk</span>
                <span wire:loading>Memproses...</span>
            </button>
        </form>

        <div class="mt-5 p-3 rounded-lg bg-amber-50/70 border border-amber-200/70 text-xs text-amber-900 leading-relaxed">
            Guru aktif dapat langsung masuk tanpa membuat akun menggunakan <strong>Email atau NIP</strong> dengan password default <strong>NIP</strong>.
        </div>
    </div>
</div>
