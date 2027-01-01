@php
    $ov = $this->overview;
    $userFirst = explode(' ', trim(auth()->user()?->name ?? 'Admin'))[0];
    $hr = (int) now()->format('H');
    $greet = $hr < 11 ? 'Selamat pagi' : ($hr < 15 ? 'Selamat siang' : ($hr < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900">{{ $greet }}, {{ $userFirst }}</h1>
            <p class="text-xs text-zinc-400 mt-0.5">
                Dashboard Website, PPDB &amp; Konten Sekolah &middot; SMP Islam Nurul Ulum Kemiri
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('home-dashboard') }}" target="_blank" class="shadcn-btn-outline h-10 text-xs">
                Buka Website
            </a>
            <a href="{{ route('admin.settings', ['section' => 'general']) }}" wire:navigate class="shadcn-btn-outline h-10 text-xs">
                Pengaturan Web
            </a>
            <a href="{{ route('attendance.dashboard') }}" wire:navigate class="shadcn-btn-primary h-10 text-xs">
                Dashboard Absensi &rarr;
            </a>
        </div>
    </div>

    {{-- 4 Neobank KPI Cards (Strictly Website, PPDB, School Data) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card 1: Lime Highlight — PPDB --}}
        <a href="{{ route('admin.resource', ['resource' => 'registration-students']) }}" wire:navigate
           class="rounded-[26px] bg-[#BEF264] text-zinc-900 p-5 flex flex-col justify-between shadow-[0_2px_16px_rgba(0,0,0,0.03)] hover:brightness-95 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-zinc-800">Pendaftar PPDB</span>
                <span class="num inline-flex items-center rounded-full bg-zinc-900 text-[#BEF264] px-2.5 py-0.5 text-[11px] font-bold">
                    {{ $ov['ppdb_pending'] }} Pending
                </span>
            </div>
            <div class="mt-4">
                <p class="num text-3xl font-extrabold tracking-tight text-zinc-900">{{ number_format($ov['ppdb_total']) }}</p>
                <p class="mt-1 text-[11px] font-medium text-zinc-700">
                    {{ $ov['ppdb_accepted'] }} diterima &middot; {{ $ov['open_periods'] }} gelombang buka
                </p>
            </div>
        </a>

        {{-- Card 2: Charcoal Matte — Siswa & Guru --}}
        <a href="{{ route('admin.resource', ['resource' => 'students']) }}" wire:navigate
           class="rounded-[26px] bg-[#18181B] text-white p-5 flex flex-col justify-between shadow-[0_2px_16px_rgba(0,0,0,0.04)] hover:bg-zinc-800 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-400">Siswa Aktif</span>
                <span class="text-[11px] font-semibold text-[#BEF264]">{{ $ov['classes'] }} Kelas</span>
            </div>
            <div class="mt-4">
                <p class="num text-3xl font-extrabold tracking-tight text-white">{{ number_format($ov['students']) }}</p>
                <p class="mt-1 text-[11px] text-zinc-400">
                    {{ number_format($ov['teachers']) }} guru &amp; staf &middot; {{ number_format($ov['users']) }} akun
                </p>
            </div>
        </a>

        {{-- Card 3: Pure White — Publikasi Website --}}
        <a href="{{ route('admin.resource', ['resource' => 'posts']) }}" wire:navigate
           class="shadcn-card p-5 flex flex-col justify-between hover:border-zinc-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-400">Berita &amp; Event</span>
                <span class="w-2.5 h-2.5 rounded-full bg-[#84CC16]"></span>
            </div>
            <div class="mt-4">
                <p class="num text-3xl font-extrabold tracking-tight text-zinc-900">{{ number_format($ov['posts'] + $ov['events']) }}</p>
                <p class="mt-1 text-[11px] text-zinc-400">
                    {{ number_format($ov['posts']) }} berita &middot; {{ number_format($ov['events']) }} event &middot; {{ number_format($ov['programs']) }} ekskul
                </p>
            </div>
        </a>

        {{-- Card 4: Pure White — Pesan & Moderasi --}}
        <a href="{{ route('admin.resource', ['resource' => 'messages']) }}" wire:navigate
           class="shadcn-card p-5 flex flex-col justify-between hover:border-zinc-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-400">Pesan &amp; Komentar</span>
                <span class="w-2.5 h-2.5 rounded-full {{ $ov['pending_comments'] > 0 ? 'bg-amber-400' : 'bg-zinc-300' }}"></span>
            </div>
            <div class="mt-4">
                <p class="num text-3xl font-extrabold tracking-tight text-zinc-900">{{ number_format($ov['messages']) }}</p>
                <p class="mt-1 text-[11px] text-zinc-400">
                    {{ number_format($ov['pending_comments']) }} komentar menunggu moderasi
                </p>
            </div>
        </a>
    </div>

    {{-- Quick Shortcuts Strip --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @php
            $shortcuts = [
                ['label' => 'Artikel Berita', 'route' => route('admin.resource', ['resource' => 'posts']), 'count' => $ov['posts']],
                ['label' => 'Agenda Event', 'route' => route('admin.resource', ['resource' => 'events']), 'count' => $ov['events']],
                ['label' => 'Gelombang PPDB', 'route' => route('admin.resource', ['resource' => 'enrollment-periods']), 'count' => $ov['open_periods']],
                ['label' => 'Guru & Staf', 'route' => route('admin.resource', ['resource' => 'teachers']), 'count' => $ov['teachers']],
                ['label' => 'Slider Beranda', 'route' => route('admin.resource', ['resource' => 'home-sliders']), 'count' => null],
                ['label' => 'Hari Libur', 'route' => route('admin.resource', ['resource' => 'school-holidays']), 'count' => null],
            ];
        @endphp
        @foreach($shortcuts as $sc)
            <a href="{{ $sc['route'] }}" wire:navigate
               class="shadcn-card px-4 py-3.5 flex items-center justify-between gap-2 hover:bg-zinc-900 hover:text-white group transition">
                <span class="text-xs font-semibold truncate">{{ $sc['label'] }}</span>
                @if($sc['count'] !== null)
                    <span class="num text-[11px] font-bold rounded-full bg-[#F4F5F7] text-zinc-700 group-hover:bg-[#BEF264] group-hover:text-zinc-950 px-2 py-0.5">
                        {{ $sc['count'] }}
                    </span>
                @else
                    <span class="text-zinc-400 group-hover:text-[#BEF264] text-xs">&rarr;</span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- Row 2: Recent PPDB Registrations + Recent Messages & Posts --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Left 7 cols: Recent PPDB --}}
        <div class="shadcn-card overflow-hidden lg:col-span-7">
            <div class="px-6 py-4 border-b border-zinc-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-zinc-900">Pendaftar PPDB Terbaru</h2>
                    <p class="text-xs text-zinc-400 mt-0.5">Pantau pengajuan siswa baru yang masuk lewat website</p>
                </div>
                <a href="{{ route('admin.resource', ['resource' => 'registration-students']) }}" wire:navigate class="text-xs font-semibold text-zinc-500 hover:text-zinc-900">
                    Kelola semua &rarr;
                </a>
            </div>

            @if($this->recentPpdb->isEmpty())
                <div class="p-10 text-center text-xs text-zinc-400">Belum ada data pendaftar PPDB.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-[13px] text-left">
                        <thead class="text-[11px] uppercase tracking-wider text-zinc-400 bg-zinc-50/70 border-b border-zinc-100">
                            <tr>
                                <th class="px-5 py-3 font-semibold">No. Daftar</th>
                                <th class="px-4 py-3 font-semibold">Nama Calon Siswa</th>
                                <th class="px-4 py-3 font-semibold">Asal Sekolah</th>
                                <th class="px-5 py-3 font-semibold text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @foreach($this->recentPpdb as $reg)
                                @php
                                    $stCls = match($reg->registration_status) {
                                        'Accepted' => 'bg-[#ECFCCB] text-[#365314] border-lime-200',
                                        'Rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default => 'bg-amber-50 text-amber-800 border-amber-200',
                                    };
                                @endphp
                                <tr class="hover:bg-zinc-50/70">
                                    <td class="num px-5 py-3 font-mono text-xs text-zinc-500">{{ $reg->registration_number }}</td>
                                    <td class="px-4 py-3 font-semibold text-zinc-900">{{ $reg->full_name }}</td>
                                    <td class="px-4 py-3 text-xs text-zinc-500">{{ $reg->previous_school_name ?: '-' }}</td>
                                    <td class="px-5 py-3 text-right">
                                        <span class="shadcn-badge {{ $stCls }}">{{ $reg->registration_status }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Right 5 cols: Recent Articles + Contact Messages --}}
        <div class="space-y-5 lg:col-span-5">
            <div class="shadcn-card overflow-hidden">
                <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-zinc-900">Berita Website Terbaru</h2>
                    <a href="{{ route('admin.resource', ['resource' => 'posts']) }}" wire:navigate class="text-xs font-semibold text-zinc-500 hover:text-zinc-900">
                        Semua &rarr;
                    </a>
                </div>
                @if($this->recentPosts->isEmpty())
                    <div class="p-8 text-center text-xs text-zinc-400">Belum ada berita dipublikasikan.</div>
                @else
                    <div class="divide-y divide-zinc-100">
                        @foreach($this->recentPosts as $post)
                            <div class="px-5 py-3 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-zinc-900 truncate">{{ $post->title }}</p>
                                    <p class="text-[11px] text-zinc-400">
                                        {{ $post->category?->name ?? 'Umum' }} &middot; {{ optional($post->created_at)->locale('id')->translatedFormat('d M Y') }}
                                    </p>
                                </div>
                                <span class="shadcn-badge shrink-0 {{ $post->status === 'published' ? 'bg-[#ECFCCB] text-[#365314] border-lime-200' : 'bg-zinc-100 text-zinc-600 border-zinc-200' }}">
                                    {{ $post->status ?? 'draft' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="shadcn-card overflow-hidden">
                <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-zinc-900">Pesan Kontak Terbaru</h2>
                    <a href="{{ route('admin.resource', ['resource' => 'messages']) }}" wire:navigate class="text-xs font-semibold text-zinc-500 hover:text-zinc-900">
                        Semua &rarr;
                    </a>
                </div>
                @if($this->recentMessages->isEmpty())
                    <div class="p-8 text-center text-xs text-zinc-400">Belum ada pesan masuk dari website.</div>
                @else
                    <div class="divide-y divide-zinc-100">
                        @foreach($this->recentMessages as $msg)
                            <div class="px-5 py-3">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-zinc-900 truncate">{{ $msg->name }}</p>
                                    <span class="text-[10.5px] text-zinc-400 shrink-0">{{ optional($msg->created_at)->locale('id')->translatedFormat('d M') }}</span>
                                </div>
                                <p class="text-[11.5px] text-zinc-500 truncate mt-0.5">{{ strip_tags((string) $msg->message) }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
