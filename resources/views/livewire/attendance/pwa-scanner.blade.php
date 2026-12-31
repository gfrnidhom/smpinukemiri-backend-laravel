@php
    $stats = $this->todayStats;
    $classSummary = $this->classScanSummary;
    $user = auth()->user();
    $firstName = explode(' ', trim($user?->name ?? 'Petugas'))[0];
    $hour = (int) now()->format('H');
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $totalActive = $stats['recorded'] + $stats['unscanned'];
@endphp

<div class="min-h-dvh bg-[#F4F5F7] text-zinc-900 flex flex-col">
    {{-- Centered Clean App Container --}}
    <div class="flex-1 w-full max-w-[440px] mx-auto px-5 pt-5 pb-28 safe-top space-y-5">

        {{-- ================= TAB 1: HOME / SCANNER ================= --}}
        <div class="{{ $activeTab === 'scan' ? 'space-y-5' : 'hidden' }}">
            {{-- Greeting Top Header (Neobank style) --}}
            <header class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h1 class="text-[20px] font-bold tracking-tight text-zinc-900 truncate">{{ $greeting }}, {{ $firstName }}</h1>
                    <p class="text-xs text-zinc-400 mt-0.5">
                        Scanner Absensi &middot; {{ \Carbon\Carbon::parse($attendanceDate)->locale('id')->translatedFormat('d F Y') }}
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" data-pwa-install style="display: none;"
                            class="h-10 px-3.5 rounded-2xl bg-[#BEF264] text-zinc-900 text-xs font-bold">
                        Install
                    </button>
                    <button type="button" wire:click="setTab('classes')"
                            title="Kelas Belum Scan"
                            class="relative w-10 h-10 rounded-2xl bg-white flex items-center justify-center text-zinc-700 shadow-[0_2px_10px_rgba(0,0,0,0.03)]">
                        @if($classSummary['incomplete_classes'] > 0)
                            <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-[#84CC16] ring-2 ring-white"></span>
                        @endif
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                    </button>
                </div>
            </header>

            @if($this->currentHoliday)
                <div class="rounded-2xl bg-amber-50 px-4 py-3 text-xs font-medium text-amber-900">
                    Hari Libur: {{ $this->currentHoliday }}
                </div>
            @endif

            @if($flashMessage)
                <div class="rounded-2xl bg-[#ECFCCB] px-4 py-3 text-xs font-medium text-[#365314] flex items-center justify-between gap-2">
                    <span>{{ $flashMessage }}</span>
                    <button type="button" wire:click="$set('flashMessage', null)" class="font-bold">&times;</button>
                </div>
            @endif

            {{-- Hero Summary & Camera Trigger Card (Counter updates LIVE outside wire:ignore!) --}}
            <div class="bg-white rounded-[28px] p-5 shadow-[0_2px_16px_rgba(0,0,0,0.03)] space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-zinc-400">Kehadiran Tercatat Hari Ini</p>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="num text-[30px] font-extrabold tracking-tight text-zinc-900 leading-none">{{ $stats['recorded'] }}</span>
                            <span class="num text-sm font-semibold text-zinc-400">/ {{ $totalActive }} siswa</span>
                        </div>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-[#ECFCCB] text-[#365314] px-2.5 py-1 text-[11px] font-bold">
                        {{ $stats['hadir'] }} Hadir
                    </span>
                </div>

                {{-- Isolated Camera Container (wire:ignore ONLY wraps camera so counter updates live!) --}}
                <div wire:ignore x-data="pwaQrScanner($wire)" class="space-y-3">
                    <div x-show="scanning" class="relative rounded-3xl overflow-hidden bg-zinc-950 aspect-square w-full border-2 transition-all duration-200"
                         :class="{
                             'border-[#84CC16] ring-4 ring-[#84CC16]/30': flashTone === 'success',
                             'border-amber-400 ring-4 ring-amber-400/30': flashTone === 'warning',
                             'border-rose-500 ring-4 ring-rose-500/30': flashTone === 'error',
                             'border-zinc-900': !flashTone
                         }"
                         style="display: none;">
                        <div id="pwa-qr-reader" class="w-full h-full"></div>

                        <div class="absolute bottom-3 inset-x-3 flex items-center justify-center gap-2 z-20">
                            <button type="button" x-show="torchSupported" @click="toggleTorch()"
                                    :class="torchOn ? 'bg-[#BEF264] text-zinc-950' : 'bg-black/65 text-white'"
                                    class="px-3.5 py-2 rounded-full text-xs font-semibold backdrop-blur-md">
                                <span x-text="torchOn ? 'Senter ON' : 'Senter'"></span>
                            </button>
                            <button type="button" @click="switchCamera()"
                                    class="px-3.5 py-2 rounded-full bg-black/65 text-white text-xs font-semibold backdrop-blur-md">
                                Balik
                            </button>
                            <button type="button" @click="stopCamera()"
                                    class="px-3.5 py-2 rounded-full bg-rose-600 text-white text-xs font-semibold">
                                Tutup
                            </button>
                        </div>
                    </div>

                    <div x-show="isInsecureContext" class="rounded-2xl bg-amber-50 px-3.5 py-2.5 text-[11.5px] text-amber-900" style="display: none;">
                        Kamera HP memerlukan koneksi <strong>HTTPS</strong>.
                    </div>

                    <p x-show="cameraError" x-text="cameraError" class="text-xs font-medium text-rose-600" style="display: none;"></p>

                    {{-- Solid Charcoal Black Primary Pill CTA --}}
                    <button type="button" x-show="!scanning" @click="startCamera()"
                            class="w-full h-12 rounded-full bg-[#18181B] hover:bg-zinc-800 active:scale-[0.99] text-white text-sm font-semibold transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                        </svg>
                        <span>Mulai Scan QR</span>
                    </button>
                </div>
            </div>

            {{-- Instant Scan Result Toast Card --}}
            @if($lastResult)
                @php
                    $isOk = $lastResult['type'] === 'success';
                    $isWarn = $lastResult['type'] === 'warning';
                @endphp
                <div class="bg-white rounded-[24px] p-4 shadow-[0_2px_16px_rgba(0,0,0,0.03)] flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-11 h-11 rounded-2xl flex items-center justify-center font-bold text-xs shrink-0 {{ $isOk ? 'bg-[#BEF264] text-zinc-900' : ($isWarn ? 'bg-amber-200 text-amber-950' : 'bg-rose-100 text-rose-700') }}">
                            {{ $lastResult['student_name'] ? strtoupper(substr($lastResult['student_name'], 0, 2)) : '!' }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-zinc-900 truncate">{{ $lastResult['student_name'] ?: $lastResult['title'] }}</p>
                            <p class="text-xs text-zinc-400 truncate">
                                {{ $lastResult['student_name'] ? 'Kelas ' . $lastResult['class_name'] . ' · ' . $lastResult['time'] . ' WIB' : $lastResult['message'] }}
                            </p>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold {{ $isOk ? 'bg-[#ECFCCB] text-[#365314]' : ($isWarn ? 'bg-amber-100 text-amber-900' : 'bg-rose-100 text-rose-700') }}">
                        {{ $lastResult['status_label'] ?: $lastResult['title'] }}
                    </span>
                </div>
            @endif

            {{-- Mode Cards Section (Inspired by Neobank "Your cards" Lime + Charcoal Pair) --}}
            <div>
                <div class="flex items-center justify-between mb-3 px-0.5">
                    <h2 class="text-[15px] font-bold text-zinc-900">Mode Scan</h2>
                    <span class="text-xs font-medium text-zinc-400">Batas telat {{ $lateThreshold }}</span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    {{-- Lime Accent Card: Absen Masuk --}}
                    <button type="button" wire:click="$set('scanMode', 'check_in')"
                            class="relative text-left rounded-[24px] p-4 h-[136px] flex flex-col justify-between transition {{ $scanMode === 'check_in' ? 'bg-[#BEF264] text-zinc-900 ring-2 ring-zinc-900 ring-offset-2 ring-offset-[#F4F5F7]' : 'bg-[#D9F99D]/70 text-zinc-800 opacity-80' }}">
                        <div class="flex items-center justify-between">
                            <span class="text-base font-extrabold tracking-tight">IN.</span>
                            <span class="w-6 h-6 rounded-full {{ $scanMode === 'check_in' ? 'bg-zinc-900 text-[#BEF264]' : 'bg-white/70 text-zinc-600' }} flex items-center justify-center text-[11px] font-bold">
                                {{ $scanMode === 'check_in' ? '✓' : '' }}
                            </span>
                        </div>
                        <div>
                            <p class="text-[11px] font-semibold opacity-75">Mode Aktif</p>
                            <p class="text-sm font-bold leading-tight mt-0.5">Absen Masuk</p>
                        </div>
                    </button>

                    {{-- Charcoal Matte Card: Absen Pulang --}}
                    <button type="button" wire:click="$set('scanMode', 'check_out')"
                            class="relative text-left rounded-[24px] p-4 h-[136px] flex flex-col justify-between transition {{ $scanMode === 'check_out' ? 'bg-[#18181B] text-white ring-2 ring-zinc-900 ring-offset-2 ring-offset-[#F4F5F7]' : 'bg-[#27272A] text-zinc-200 opacity-80' }}">
                        <div class="flex items-center justify-between">
                            <span class="text-base font-extrabold tracking-tight">OUT.</span>
                            <span class="w-6 h-6 rounded-full {{ $scanMode === 'check_out' ? 'bg-[#BEF264] text-zinc-900' : 'bg-white/15 text-zinc-300' }} flex items-center justify-center text-[11px] font-bold">
                                {{ $scanMode === 'check_out' ? '✓' : '' }}
                            </span>
                        </div>
                        <div>
                            <p class="text-[11px] font-medium text-zinc-400">Jam Pulang</p>
                            <p class="text-sm font-bold leading-tight mt-0.5">Absen Pulang</p>
                        </div>
                    </button>
                </div>
            </div>

            {{-- Quick USB / Manual NIS Input Pill --}}
            <form wire:submit="submitManual" class="bg-white rounded-[22px] p-2 pl-4 shadow-[0_2px_12px_rgba(0,0,0,0.03)] flex items-center gap-2">
                <input type="text" wire:model="manualCode" placeholder="Ketik NIS atau scan alat USB..."
                       class="flex-1 bg-transparent text-xs text-zinc-900 placeholder:text-zinc-400 focus:outline-none" />
                <button type="submit" class="h-9 px-4 rounded-full bg-[#18181B] text-white text-xs font-semibold shrink-0">
                    Catat
                </button>
            </form>

            {{-- Recent Scans Preview Card (Like "Transactions" with "See all") --}}
            <div class="bg-white rounded-[28px] p-5 shadow-[0_2px_16px_rgba(0,0,0,0.03)]">
                <div class="flex items-center justify-between mb-3.5">
                    <h2 class="text-[15px] font-bold text-zinc-900">Scan Terbaru</h2>
                    <button type="button" wire:click="setTab('history')" class="text-xs font-semibold text-zinc-400 hover:text-zinc-900">
                        Lihat semua
                    </button>
                </div>

                @if($this->recentScans->isEmpty())
                    <p class="py-5 text-center text-xs text-zinc-400">Belum ada siswa yang scan hari ini.</p>
                @else
                    <div class="space-y-3.5">
                        @foreach($this->recentScans->take(4) as $rec)
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-full bg-[#F4F5F7] text-zinc-800 flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($rec->student?->full_name ?? 'S', 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[13.5px] font-semibold text-zinc-900 truncate">{{ $rec->student?->full_name ?? '-' }}</p>
                                        <p class="text-[11px] text-zinc-400">
                                            {{ $rec->schoolClass?->name ?? '-' }} &middot; {{ $rec->check_in_time ? substr((string) $rec->check_in_time, 0, 5) : '-' }}
                                        </p>
                                    </div>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $rec->status === 'hadir' ? 'bg-[#ECFCCB] text-[#365314]' : ($rec->status === 'terlambat' ? 'bg-amber-100 text-amber-900' : 'bg-zinc-100 text-zinc-600') }}">
                                    {{ $rec->status_label }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- ================= TAB 2: KELAS BELUM SCAN ================= --}}
        @if($activeTab === 'classes')
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-[20px] font-bold tracking-tight text-zinc-900">Belum Scan</h1>
                        <p class="text-xs text-zinc-400">{{ $stats['unscanned'] }} siswa di {{ $classSummary['incomplete_classes'] }} kelas</p>
                    </div>
                    @can('finalize-daily-alpha')
                        <button type="button"
                                wire:click="finalizeTodayAlpha"
                                wire:confirm="Tandai semua siswa yang belum scan hari ini sebagai ALPA?"
                                class="h-9 px-4 rounded-full bg-[#18181B] text-white text-xs font-semibold">
                            Auto-Alpa
                        </button>
                    @endcan
                </div>

                @if(empty($classSummary['rows']))
                    <div class="bg-white rounded-[28px] p-10 text-center text-sm font-semibold text-[#365314]">
                        Semua kelas sudah lengkap hari ini!
                    </div>
                @else
                    <div class="space-y-2.5">
                        @foreach($classSummary['rows'] as $row)
                            @php $isOpen = $inspectClassId === $row['class_id']; @endphp
                            <div class="bg-white rounded-[22px] overflow-hidden shadow-[0_2px_12px_rgba(0,0,0,0.03)]">
                                <button type="button" wire:click="toggleInspectClass({{ $row['class_id'] }})"
                                        class="w-full px-4 py-3.5 flex items-center justify-between gap-3 text-left">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-2xl {{ $row['unscanned'] > 0 ? 'bg-[#F4F5F7] text-zinc-900' : 'bg-[#ECFCCB] text-[#365314]' }} flex items-center justify-center text-xs font-bold shrink-0">
                                            {{ $row['class_name'] }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-zinc-900">Kelas {{ $row['class_name'] }}</p>
                                            <p class="text-[11px] text-zinc-400">{{ $row['scanned'] }}/{{ $row['total'] }} siswa sudah scan ({{ $row['percentage'] }}%)</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $row['unscanned'] > 0 ? 'bg-rose-50 text-rose-600' : 'bg-[#ECFCCB] text-[#365314]' }}">
                                            {{ $row['unscanned'] > 0 ? $row['unscanned'] . ' belum' : 'Lengkap' }}
                                        </span>
                                        <svg class="w-4 h-4 text-zinc-400 transition-transform {{ $isOpen ? 'rotate-90' : '' }}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                        </svg>
                                    </div>
                                </button>

                                @if($isOpen && $row['unscanned'] > 0)
                                    <div class="px-4 pb-4 pt-2 border-t border-zinc-100 bg-[#F9FAFB]">
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($this->inspectClassUnscannedStudents as $s)
                                                <span class="inline-flex items-center gap-1 rounded-full bg-white px-3 py-1 text-xs text-zinc-800 shadow-xs">
                                                    <strong class="font-medium">{{ $s->full_name }}</strong>
                                                    <span class="text-zinc-400 font-mono text-[10px]">{{ $s->nis }}</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- ================= TAB 3: RIWAYAT HARI INI ================= --}}
        @if($activeTab === 'history')
            <div class="space-y-4">
                <div>
                    <h1 class="text-[20px] font-bold tracking-tight text-zinc-900">Riwayat Scan</h1>
                    <p class="text-xs text-zinc-400">{{ $this->recentScans->count() }} aktivitas terbaru hari ini</p>
                </div>

                <div class="bg-white rounded-[28px] p-5 shadow-[0_2px_16px_rgba(0,0,0,0.03)]">
                    @if($this->recentScans->isEmpty())
                        <p class="py-8 text-center text-xs text-zinc-400">Belum ada scan tercatat hari ini.</p>
                    @else
                        <div class="divide-y divide-zinc-100">
                            @foreach($this->recentScans as $rec)
                                <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-full bg-[#F4F5F7] text-zinc-800 flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ strtoupper(substr($rec->student?->full_name ?? 'S', 0, 2)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-zinc-900 truncate">{{ $rec->student?->full_name ?? '-' }}</p>
                                            <p class="text-[11px] text-zinc-400">
                                                {{ $rec->schoolClass?->name ?? '-' }} &middot; {{ $rec->check_in_time ? substr((string) $rec->check_in_time, 0, 5) . ' WIB' : '-' }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $rec->status === 'hadir' ? 'bg-[#ECFCCB] text-[#365314]' : ($rec->status === 'terlambat' ? 'bg-amber-100 text-amber-900' : 'bg-zinc-100 text-zinc-600') }}">
                                        {{ $rec->status_label }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- ================= TAB 4: PROFIL PETUGAS (Like Neobank 3rd screen) ================= --}}
        @if($activeTab === 'profile')
            <div class="space-y-5">
                <h1 class="text-center text-base font-bold text-zinc-900">Profil</h1>

                <div class="flex flex-col items-center">
                    <div class="w-24 h-24 rounded-full bg-[#BEF264] text-zinc-900 flex items-center justify-center text-2xl font-extrabold ring-4 ring-white shadow-sm">
                        {{ strtoupper(substr($user?->name ?? 'P', 0, 2)) }}
                    </div>
                </div>

                <div class="bg-white rounded-[28px] p-5 shadow-[0_2px_16px_rgba(0,0,0,0.03)] space-y-4">
                    <h2 class="text-[15px] font-bold text-zinc-900">Informasi Petugas</h2>
                    <div class="space-y-3.5 text-sm">
                        <div>
                            <p class="text-[11px] text-zinc-400">Nama Lengkap</p>
                            <p class="font-semibold text-zinc-900">{{ $user?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-zinc-400">Email</p>
                            <p class="font-semibold text-zinc-900">{{ $user?->email ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-zinc-400">Peran Akses</p>
                            <p class="font-semibold text-zinc-900">{{ $user?->role_label ?? 'Guru' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-zinc-400">Batas Jam Terlambat</p>
                            <p class="font-semibold text-zinc-900">{{ $lateThreshold }} WIB</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('attendance.pwa.logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full h-12 rounded-full bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-semibold transition">
                        Keluar dari Aplikasi
                    </button>
                </form>
            </div>
        @endif
    </div>

    {{-- Minimal Clean White Bottom Navigation Bar (4 Tabs like Neobank) --}}
    <nav class="fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-zinc-100 safe-bottom z-40">
        <div class="max-w-[440px] mx-auto grid grid-cols-4 px-2 pt-2 pb-1">
            <button type="button" wire:click="setTab('scan')"
                    class="flex flex-col items-center py-1 transition {{ $activeTab === 'scan' ? 'text-zinc-900 font-semibold' : 'text-zinc-400 font-medium' }}">
                <svg class="w-5 h-5" fill="{{ $activeTab === 'scan' ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span class="text-[10px] mt-1">Beranda</span>
            </button>

            <button type="button" wire:click="setTab('classes')"
                    class="relative flex flex-col items-center py-1 transition {{ $activeTab === 'classes' ? 'text-zinc-900 font-semibold' : 'text-zinc-400 font-medium' }}">
                @if($classSummary['incomplete_classes'] > 0)
                    <span class="absolute top-0.5 right-6 w-2 h-2 rounded-full bg-[#84CC16]"></span>
                @endif
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                </svg>
                <span class="text-[10px] mt-1">Belum Scan</span>
            </button>

            <button type="button" wire:click="setTab('history')"
                    class="flex flex-col items-center py-1 transition {{ $activeTab === 'history' ? 'text-zinc-900 font-semibold' : 'text-zinc-400 font-medium' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-[10px] mt-1">Riwayat</span>
            </button>

            <button type="button" wire:click="setTab('profile')"
                    class="flex flex-col items-center py-1 transition {{ $activeTab === 'profile' ? 'text-zinc-900 font-semibold' : 'text-zinc-400 font-medium' }}">
                <span class="w-5 h-5 rounded-full {{ $activeTab === 'profile' ? 'bg-[#BEF264] text-zinc-900 ring-2 ring-zinc-900' : 'bg-zinc-200 text-zinc-600' }} flex items-center justify-center text-[9px] font-extrabold">
                    {{ strtoupper(substr($user?->name ?? 'P', 0, 1)) }}
                </span>
                <span class="text-[10px] mt-1">Profil</span>
            </button>
        </div>
    </nav>
</div>

@once
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        function pwaBeep(tone) {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.frequency.value = tone === 'success' ? 880 : (tone === 'warning' ? 520 : 240);
                osc.type = tone === 'error' ? 'sawtooth' : 'sine';
                gain.gain.setValueAtTime(0.16, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.18);
                osc.start();
                osc.stop(ctx.currentTime + 0.18);
            } catch (e) {}
        }

        function pwaVibrate(tone) {
            try {
                if (!('vibrate' in navigator)) return;
                if (tone === 'success') navigator.vibrate(80);
                else if (tone === 'warning') navigator.vibrate([60, 40, 60]);
                else navigator.vibrate(180);
            } catch (e) {}
        }

        document.addEventListener('livewire:init', () => {
            Livewire.on('pwa-scan-feedback', (event) => {
                const tone = event.tone || (Array.isArray(event) ? event[0]?.tone : 'success');
                pwaBeep(tone);
                pwaVibrate(tone);
                window.dispatchEvent(new CustomEvent('pwa-viewfinder-flash', { detail: { tone } }));
            });
            Livewire.on('pwa-stop-camera', () => {
                window.dispatchEvent(new CustomEvent('pwa-force-stop-camera'));
            });
        });

        function pwaQrScanner($wire) {
            return {
                scanning: false,
                facingMode: 'environment',
                torchSupported: false,
                torchOn: false,
                flashTone: null,
                cameraError: '',
                scanner: null,
                lastCode: null,
                lastTime: 0,
                isInsecureContext: !window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1',

                init() {
                    window.addEventListener('pwa-viewfinder-flash', (e) => {
                        this.flashTone = e.detail?.tone || 'success';
                        setTimeout(() => { this.flashTone = null; }, 900);
                    });
                    window.addEventListener('pwa-force-stop-camera', () => {
                        this.stopCamera();
                    });
                },

                async startCamera() {
                    this.cameraError = '';
                    this.torchSupported = false;
                    this.torchOn = false;
                    if (typeof Html5Qrcode === 'undefined') {
                        this.cameraError = 'Library QR gagal dimuat. Periksa koneksi internet.';
                        return;
                    }
                    try {
                        this.scanner = new Html5Qrcode('pwa-qr-reader');
                        this.scanning = true;
                        const box = Math.min(230, Math.floor(window.innerWidth * 0.6));
                        await this.scanner.start(
                            { facingMode: this.facingMode },
                            { fps: 12, qrbox: { width: box, height: box }, aspectRatio: 1.0 },
                            (decodedText) => {
                                const now = Date.now();
                                if (decodedText === this.lastCode && (now - this.lastTime) < 3000) return;
                                this.lastCode = decodedText;
                                this.lastTime = now;
                                $wire.processScan(decodedText);
                            },
                            () => {}
                        );
                        try {
                            const caps = this.scanner.getRunningTrackCapabilities();
                            this.torchSupported = Boolean(caps && caps.torch);
                        } catch (e) {}
                    } catch (err) {
                        this.scanning = false;
                        this.cameraError = 'Gagal membuka kamera: ' + (err?.message || err);
                    }
                },

                async switchCamera() {
                    this.facingMode = this.facingMode === 'environment' ? 'user' : 'environment';
                    await this.stopCamera();
                    await this.startCamera();
                },

                async toggleTorch() {
                    if (!this.scanner || !this.torchSupported) return;
                    try {
                        const next = !this.torchOn;
                        await this.scanner.applyVideoConstraints({ advanced: [{ torch: next }] });
                        this.torchOn = next;
                    } catch (e) {}
                },

                async stopCamera() {
                    if (this.scanner) {
                        try {
                            await this.scanner.stop();
                            await this.scanner.clear();
                        } catch (e) {}
                        this.scanner = null;
                    }
                    this.scanning = false;
                    this.torchSupported = false;
                    this.torchOn = false;
                }
            };
        }
    </script>
@endonce
