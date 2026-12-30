<div class="w-full max-w-[400px]">
    <div class="text-center mb-6">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 text-white flex items-center justify-center mx-auto shadow-lg shadow-blue-500/25">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
            </svg>
        </div>
        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">SMP NU Kemiri</h1>
        <p class="mt-1 text-sm text-slate-500">Masuk ke Panel Admin & Absensi Siswa</p>
    </div>

    <div class="shadcn-card p-7 shadow-lg shadow-slate-200/50">
        <form wire:submit="authenticate" class="space-y-4">
            <div>
                <label for="identifier" class="block text-xs font-semibold text-slate-700 mb-1.5">Email atau NIP Guru</label>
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
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <input
                    id="password"
                    type="password"
                    wire:model="password"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    class="shadcn-input"
                />
                @error('password')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('home-dashboard') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">
                    Kembali ke Website
                </a>
            </div>

            <button type="submit" class="shadcn-btn-primary w-full h-11 rounded-xl font-semibold" wire:loading.attr="disabled">
                <span wire:loading.remove>Masuk ke Portal</span>
                <span wire:loading>Memproses...</span>
            </button>
        </form>

        <div class="mt-5 p-3.5 rounded-xl bg-blue-50/70 border border-blue-100 text-xs text-slate-600 leading-relaxed">
            <p class="font-semibold text-blue-700 mb-0.5">Login Guru Tanpa Daftar Akun</p>
            <p>Guru aktif dapat langsung masuk menggunakan <strong>Email atau NIP</strong> dengan password default <strong>NIP</strong>.</p>
        </div>
    </div>
</div>
