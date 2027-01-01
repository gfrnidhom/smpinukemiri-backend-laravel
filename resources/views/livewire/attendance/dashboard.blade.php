<div class="space-y-6">
    @php
        $m = $this->metrics;
        $trend = $this->trend;
        $weekdays = $this->weekdayActivity;
        $monthAbsent = $m['month_izin'] + $m['month_sakit'] + $m['month_alpha'];

        $days = $trend['days'];
        $maxVal = max($trend['max'], 1);
        $svgW = 460;
        $svgH = 135;
        $padX = 10;
        $padTop = 12;
        $padBot = 18;
        $plotH = $svgH - $padTop - $padBot;
        $stepX = count($days) > 1 ? ($svgW - 2 * $padX) / (count($days) - 1) : 0;

        $presentPoints = [];
        $totalPoints = [];
        foreach ($days as $i => $d) {
            $x = round($padX + ($i * $stepX), 1);
            $presentVal = $d['hadir'] + $d['terlambat'];
            $yPresent = round($padTop + $plotH - (($presentVal / $maxVal) * $plotH), 1);
            $yTotal = round($padTop + $plotH - (($d['total'] / $maxVal) * $plotH), 1);
            $presentPoints[] = "{$x},{$yPresent}";
            $totalPoints[] = "{$x},{$yTotal}";
        }
        $polylinePresent = implode(' ', $presentPoints);
        $polylineTotal = implode(' ', $totalPoints);
        $lastX = round($padX + ((max(count($days) - 1, 0)) * $stepX), 1);
        $baseY = $svgH - $padBot;
        $areaPolygon = "{$padX},{$baseY} {$polylinePresent} {$lastX},{$baseY}";

        $gaugeRate = min(max((float) $m['month_rate'], 0), 100);
        $totalSegments = 24;
        $filledSegments = (int) round(($gaugeRate / 100) * $totalSegments);
    @endphp

    {{-- Neobank-Style Page Header --}}
    @php
        $userFirst = explode(' ', trim(auth()->user()?->name ?? 'Admin'))[0];
        $hr = (int) now()->format('H');
        $greet = $hr < 11 ? 'Selamat pagi' : ($hr < 15 ? 'Selamat siang' : ($hr < 18 ? 'Selamat sore' : 'Selamat malam'));
    @endphp
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900">{{ $greet }}, {{ $userFirst }}</h1>
            <p class="text-xs text-zinc-400 mt-0.5">
                Ringkasan Absensi &middot; {{ now()->startOfMonth()->locale('id')->translatedFormat('d F') }} – {{ now()->endOfMonth()->locale('id')->translatedFormat('d F Y') }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <select wire:model.live="filterClassId" class="shadcn-select w-44 h-10 text-xs bg-white shadow-[0_2px_10px_rgba(0,0,0,0.03)]">
                <option value="">Semua Kelas</option>
                @foreach($this->classesList as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
            @can('view-attendance-reports')
                <a href="{{ route('attendance.report') }}" wire:navigate class="shadcn-btn-outline h-10 text-xs">
                    Laporan
                </a>
            @endcan
            <a href="{{ route('attendance.scan') }}" wire:navigate class="shadcn-btn-primary h-10 text-xs">
                Scan QR Absen
            </a>
        </div>
    </div>

    {{-- Neobank-Style 4-Card KPI Grid (Lime + Charcoal + Clean White) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card 1: Fresh Lime Highlight --}}
        <div class="rounded-[26px] bg-[#BEF264] text-zinc-900 p-5 flex flex-col justify-between shadow-[0_2px_16px_rgba(0,0,0,0.03)]">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-zinc-800">Hadir Hari Ini</span>
                <span class="num inline-flex items-center rounded-full bg-zinc-900 text-[#BEF264] px-2.5 py-0.5 text-[11px] font-bold">{{ $m['today_rate'] }}%</span>
            </div>
            <div class="mt-4">
                <p class="num text-3xl font-extrabold tracking-tight text-zinc-900">
                    {{ number_format($m['today_present']) }}
                    <span class="text-sm font-semibold text-zinc-700">/ {{ number_format($m['today_total']) }}</span>
                </p>
                <p class="mt-1 text-[11px] font-medium text-zinc-700">Dari {{ number_format($m['total_students']) }} siswa aktif</p>
            </div>
        </div>

        {{-- Card 2: Charcoal Matte Highlight --}}
        <div class="rounded-[26px] bg-[#18181B] text-white p-5 flex flex-col justify-between shadow-[0_2px_16px_rgba(0,0,0,0.04)]">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-400">Rata-rata Bulan Ini</span>
                <span class="text-[11px] font-semibold text-[#BEF264]">{{ now()->locale('id')->translatedFormat('F Y') }}</span>
            </div>
            <div class="mt-4">
                <p class="num text-3xl font-extrabold tracking-tight text-white">{{ $m['month_rate'] }}%</p>
                <p class="mt-1 text-[11px] text-zinc-400">
                    {{ number_format($m['month_hadir']) }} hadir &middot; {{ number_format($m['month_terlambat']) }} terlambat
                </p>
            </div>
        </div>

        {{-- Card 3: Pure White --}}
        <div class="shadcn-card p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-400">Izin &amp; Sakit</span>
                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
            </div>
            <div class="mt-4">
                <p class="num text-3xl font-extrabold tracking-tight text-zinc-900">{{ number_format($m['month_izin'] + $m['month_sakit']) }}</p>
                <p class="mt-1 text-[11px] text-zinc-400">{{ number_format($m['month_izin']) }} izin &middot; {{ number_format($m['month_sakit']) }} sakit</p>
            </div>
        </div>

        {{-- Card 4: Pure White --}}
        <div class="shadcn-card p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-400">Tanpa Keterangan (Alpha)</span>
                <span class="w-2.5 h-2.5 rounded-full {{ $m['month_alpha'] > 0 ? 'bg-rose-500' : 'bg-[#84CC16]' }}"></span>
            </div>
            <div class="mt-4">
                <p class="num text-3xl font-extrabold tracking-tight {{ $m['month_alpha'] > 0 ? 'text-rose-600' : 'text-zinc-900' }}">
                    {{ number_format($m['month_alpha']) }}
                </p>
                <p class="mt-1 text-[11px] text-zinc-400">Catatan alpha bulan berjalan</p>
            </div>
        </div>
    </div>

    {{-- Row 2: 8-col Trend Area Chart | 4-col Weekday Activity --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="shadcn-card p-5 lg:col-span-8 flex flex-col justify-between gap-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Tren Kehadiran 14 Hari Terakhir</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Garis hijau: siswa hadir &amp; terlambat &middot; Garis putus: total tercatat</p>
                </div>
                <span class="num text-xs text-slate-400">Maks {{ $trend['max'] }}/hari</span>
            </div>

            <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full h-36 overflow-visible">
                <defs>
                    <linearGradient id="cleanAreaGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#84CC16" stop-opacity="0.24" />
                        <stop offset="100%" stop-color="#84CC16" stop-opacity="0.0" />
                    </linearGradient>
                </defs>
                <line x1="{{ $padX }}" y1="{{ $padTop }}" x2="{{ $svgW - $padX }}" y2="{{ $padTop }}" stroke="#F4F4F5" stroke-width="1" />
                <line x1="{{ $padX }}" y1="{{ round($padTop + $plotH / 2, 1) }}" x2="{{ $svgW - $padX }}" y2="{{ round($padTop + $plotH / 2, 1) }}" stroke="#F4F4F5" stroke-width="1" />
                <line x1="{{ $padX }}" y1="{{ $baseY }}" x2="{{ $svgW - $padX }}" y2="{{ $baseY }}" stroke="#E4E4E7" stroke-width="1" />
                <polyline fill="none" stroke="#D4D4D8" stroke-width="1.25" stroke-dasharray="3 3" points="{{ $polylineTotal }}" />
                <polygon fill="url(#cleanAreaGrad)" points="{{ $areaPolygon }}" />
                <polyline fill="none" stroke="#18181B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" points="{{ $polylinePresent }}" />

                @if(count($days) > 0)
                    <text x="{{ $padX }}" y="{{ $svgH - 2 }}" font-size="10" fill="#94A3B8">{{ $days[0]['label'] }}</text>
                    <text x="{{ round($svgW / 2, 1) }}" y="{{ $svgH - 2 }}" text-anchor="middle" font-size="10" fill="#94A3B8">{{ $days[(int) floor(count($days) / 2)]['label'] }}</text>
                    <text x="{{ $svgW - $padX }}" y="{{ $svgH - 2 }}" text-anchor="end" font-size="10" fill="#94A3B8">{{ $days[count($days) - 1]['label'] }}</text>
                @endif
            </svg>

            <div class="grid grid-cols-3 gap-4 pt-4 border-t border-slate-100">
                <div>
                    <p class="text-[11px] text-slate-500 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#046c38]"></span> Hadir Tepat Waktu
                    </p>
                    <p class="num text-base font-semibold text-slate-900 mt-1">{{ number_format($m['month_hadir']) }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-500 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Terlambat
                    </p>
                    <p class="num text-base font-semibold text-slate-900 mt-1">{{ number_format($m['month_terlambat']) }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-500 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Izin / Sakit / Alpha
                    </p>
                    <p class="num text-base font-semibold text-slate-900 mt-1">{{ number_format($monthAbsent) }}</p>
                </div>
            </div>
        </div>

        <div class="shadcn-card p-5 lg:col-span-4 flex flex-col justify-between">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Kehadiran Per Hari</h2>
                <p class="text-xs text-slate-400 mt-0.5">Distribusi hadir bulan {{ now()->locale('id')->translatedFormat('F') }}</p>
            </div>

            <div class="h-48 flex items-end justify-between gap-2 pt-6">
                @foreach($weekdays as $wd)
                    <div class="flex-1 flex flex-col items-center h-full justify-end" title="{{ $wd['label'] }}: {{ $wd['count'] }} hadir">
                        @if($wd['is_peak'])
                            <span class="num mb-1.5 text-[11px] font-semibold text-slate-900">{{ number_format($wd['count']) }}</span>
                        @endif
                        <div class="w-full max-w-[26px] rounded-md transition-colors {{ $wd['is_peak'] ? 'bg-[#046c38]' : 'bg-emerald-50 hover:bg-emerald-100' }}"
                             style="height: {{ $wd['height'] }}%;"></div>
                        <span class="mt-2 text-[11px] {{ $wd['is_peak'] ? 'font-semibold text-slate-900' : 'text-slate-400' }}">{{ $wd['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Row 3: 8-col Recent Activity | 4-col Target Kehadiran Gauge --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="shadcn-card lg:col-span-8 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-900">Aktivitas Absensi Terbaru</h2>
                <a href="{{ route('attendance.check') }}" wire:navigate class="text-xs font-medium text-[#046c38] hover:text-[#03542b]">
                    Cek Per Siswa &rarr;
                </a>
            </div>

            @if($this->recentAttendances->isEmpty())
                <div class="p-10 text-center text-xs text-slate-400">
                    Belum ada data absensi tercatat.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-[13px] text-left">
                        <thead class="text-[11px] font-medium text-slate-400 border-b border-slate-100 bg-slate-50/50">
                            <tr>
                                <th class="px-5 py-2.5 font-medium">NIS</th>
                                <th class="px-4 py-2.5 font-medium">Nama Siswa</th>
                                <th class="px-4 py-2.5 font-medium">Kelas</th>
                                <th class="px-4 py-2.5 font-medium">Status</th>
                                <th class="px-5 py-2.5 font-medium text-right">Hari, Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($this->recentAttendances as $rec)
                                @php
                                    $dotColor = match($rec->status) {
                                        'hadir' => 'bg-emerald-500',
                                        'terlambat' => 'bg-amber-500',
                                        'izin' => 'bg-blue-500',
                                        'sakit' => 'bg-violet-500',
                                        'alpha' => 'bg-rose-500',
                                        default => 'bg-slate-400',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="num px-5 py-3 text-xs font-mono text-slate-400">{{ $rec->student?->nis ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        @if($rec->student)
                                            <a href="{{ route('attendance.students.show', $rec->student) }}" wire:navigate class="font-medium text-slate-900 hover:text-[#046c38]">
                                                {{ $rec->student->full_name }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-500">{{ $rec->schoolClass?->name ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-700">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                                            {{ $rec->status_label }}
                                        </span>
                                    </td>
                                    <td class="num px-5 py-3 text-right text-xs text-slate-500 whitespace-nowrap">
                                        {{ $rec->attendance_date->locale('id')->translatedFormat('D, d M Y') }}
                                        @if($rec->check_in_time)
                                            <span class="text-slate-400">&middot; {{ substr((string) $rec->check_in_time, 0, 5) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($this->recentAttendances->hasPages())
                    <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/60">
                        {{ $this->recentAttendances->links() }}
                    </div>
                @endif
            @endif
        </div>

        <div class="shadcn-card p-5 lg:col-span-4 flex flex-col items-center justify-between text-center">
            <div class="w-full text-left">
                <h2 class="text-sm font-semibold text-slate-900">Target Kehadiran</h2>
                <p class="text-xs text-slate-400 mt-0.5">Standar minimal sekolah 85%</p>
            </div>

            <div class="relative w-full max-w-[230px] my-3">
                <svg viewBox="0 0 240 135" class="w-full h-auto">
                    @for($seg = 0; $seg < $totalSegments; $seg++)
                        @php
                            $angleDeg = -180 + ($seg * (180 / ($totalSegments - 1)));
                            $rad = deg2rad($angleDeg);
                            $cx = 120;
                            $cy = 118;
                            $rInner = 80;
                            $rOuter = 100;
                            $x1 = round($cx + $rInner * cos($rad), 2);
                            $y1 = round($cy + $rInner * sin($rad), 2);
                            $x2 = round($cx + $rOuter * cos($rad), 2);
                            $y2 = round($cy + $rOuter * sin($rad), 2);
                            $isFilled = $seg < $filledSegments;
                            $segColor = $isFilled
                                ? ($gaugeRate >= 85 ? '#046c38' : ($gaugeRate >= 70 ? '#d97706' : '#e11d48'))
                                : '#E2E8F0';
                        @endphp
                        <line x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}"
                              stroke="{{ $segColor }}" stroke-width="5" stroke-linecap="round" />
                    @endfor
                </svg>

                <div class="absolute inset-x-0 bottom-2 text-center">
                    <p class="num text-3xl font-semibold tracking-tight text-slate-950">{{ $m['month_rate'] }}%</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Capaian bulan ini</p>
                </div>
            </div>

            <a href="{{ route('attendance.report') }}" wire:navigate class="shadcn-btn-outline w-full text-xs">
                Buka Laporan Lengkap
            </a>
        </div>
    </div>

    {{-- Admin Overview Strip --}}
    @if(! empty($this->schoolOverview))
        @php $ov = $this->schoolOverview; @endphp
        <div class="shadcn-card grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 divide-y sm:divide-y-0 sm:divide-x divide-slate-200/80">
            <a href="{{ route('admin.resource', ['resource' => 'registration-students']) }}" wire:navigate class="p-4 hover:bg-slate-50 transition-colors">
                <p class="text-[11px] text-slate-500">Pendaftar PPDB</p>
                <p class="num text-lg font-semibold text-slate-950 mt-1">{{ $ov['ppdb_total'] }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">{{ $ov['ppdb_pending'] }} pending</p>
            </a>
            <a href="{{ route('admin.resource', ['resource' => 'students']) }}" wire:navigate class="p-4 hover:bg-slate-50 transition-colors">
                <p class="text-[11px] text-slate-500">Total Siswa</p>
                <p class="num text-lg font-semibold text-slate-950 mt-1">{{ $ov['students'] }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">{{ $ov['classes'] }} kelas</p>
            </a>
            <a href="{{ route('admin.resource', ['resource' => 'teachers']) }}" wire:navigate class="p-4 hover:bg-slate-50 transition-colors">
                <p class="text-[11px] text-slate-500">Total Guru</p>
                <p class="num text-lg font-semibold text-slate-950 mt-1">{{ $ov['teachers'] }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Auto-login</p>
            </a>
            <a href="{{ route('admin.resource', ['resource' => 'posts']) }}" wire:navigate class="p-4 hover:bg-slate-50 transition-colors">
                <p class="text-[11px] text-slate-500">Artikel</p>
                <p class="num text-lg font-semibold text-slate-950 mt-1">{{ $ov['posts'] }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Website</p>
            </a>
            <a href="{{ route('admin.resource', ['resource' => 'events']) }}" wire:navigate class="p-4 hover:bg-slate-50 transition-colors">
                <p class="text-[11px] text-slate-500">Event / Ekskul</p>
                <p class="num text-lg font-semibold text-slate-950 mt-1">{{ $ov['events'] }} / {{ $ov['programs'] }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Agenda</p>
            </a>
            <a href="{{ route('admin.resource', ['resource' => 'users']) }}" wire:navigate class="p-4 hover:bg-slate-50 transition-colors">
                <p class="text-[11px] text-slate-500">Pengguna</p>
                <p class="num text-lg font-semibold text-slate-950 mt-1">{{ $ov['users'] }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Akun terdaftar</p>
            </a>
        </div>
    @endif
</div>
