<div class="space-y-6">
    @php
        $m = $this->metrics;
        $trend = $this->trend;
        $weekdays = $this->weekdayActivity;
        $monthAbsent = $m['month_izin'] + $m['month_sakit'] + $m['month_alpha'];

        // Build SVG Area Chart polyline points for 14-day trend
        $days = $trend['days'];
        $maxVal = max($trend['max'], 1);
        $svgW = 460;
        $svgH = 135;
        $padX = 12;
        $padTop = 14;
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

        // Semicircle gauge (24 segments)
        $gaugeRate = min(max((float) $m['month_rate'], 0), 100);
        $totalSegments = 24;
        $filledSegments = (int) round(($gaugeRate / 100) * $totalSegments);
    @endphp

    {{-- Top Page Header (matching reference Dashboard header) --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1>
            <p class="text-xs text-slate-500 mt-0.5">Ringkasan statistik kehadiran siswa & operasional sekolah</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <div class="inline-flex items-center gap-2 h-9 px-3.5 rounded-full border border-slate-200 bg-white text-xs font-medium text-slate-600 shadow-xs">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
                <span>{{ now()->startOfMonth()->translatedFormat('d M') }} - {{ now()->endOfMonth()->translatedFormat('d M Y') }}</span>
            </div>

            <select wire:model.live="filterClassId"
                    class="h-9 rounded-full border border-slate-200 bg-white pl-3.5 pr-8 text-xs font-medium text-slate-700 shadow-xs focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15">
                <option value="">Semua Kelas</option>
                @foreach($this->classesList as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>

            <a href="{{ route('attendance.report') }}" wire:navigate
               class="inline-flex items-center gap-1.5 h-9 px-4 rounded-full border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs transition">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Laporan</span>
            </a>

            <a href="{{ route('attendance.scan') }}" wire:navigate class="shadcn-btn-pill text-xs">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                </svg>
                <span>Scan QR Absen</span>
            </a>
        </div>
    </div>

    {{-- Row 1: 4 KPI Cards (Shopeers style) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card 1 --}}
        <div class="shadcn-card p-5 hover:border-blue-200/80 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Hadir Hari Ini</span>
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-bold tracking-tight text-slate-900">{{ number_format($m['today_present']) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-600">
                    ▲ {{ $m['today_rate'] }}%
                </span>
            </div>
            <p class="mt-1.5 text-[11px] text-slate-400">dari {{ $m['today_total'] }} tercatat ({{ $m['total_students'] }} siswa aktif)</p>
        </div>

        {{-- Card 2 --}}
        <div class="shadcn-card p-5 hover:border-blue-200/80 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Total Siswa Aktif</span>
                <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-bold tracking-tight text-slate-900">{{ number_format($m['total_students']) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-600">
                    ▲ Aktif
                </span>
            </div>
            <p class="mt-1.5 text-[11px] text-slate-400">Terdaftar di {{ $this->classesList->count() }} kelas</p>
        </div>

        {{-- Card 3 --}}
        <div class="shadcn-card p-5 hover:border-blue-200/80 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Izin & Sakit</span>
                <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-bold tracking-tight text-slate-900">{{ number_format($m['month_izin'] + $m['month_sakit']) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-600">
                    Bulan ini
                </span>
            </div>
            <p class="mt-1.5 text-[11px] text-slate-400">Izin: {{ $m['month_izin'] }} &bull; Sakit: {{ $m['month_sakit'] }}</p>
        </div>

        {{-- Card 4 --}}
        <div class="shadcn-card p-5 hover:border-blue-200/80 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Tanpa Keterangan (Alpha)</span>
                <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-bold tracking-tight text-slate-900">{{ number_format($m['month_alpha']) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[11px] font-semibold {{ $m['month_alpha'] > 0 ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                    {{ $m['month_alpha'] > 0 ? '▼ Perlu Cek' : '▲ 0 Alpha' }}
                </span>
            </div>
            <p class="mt-1.5 text-[11px] text-slate-400">Total catatan bulan {{ now()->translatedFormat('F') }}</p>
        </div>
    </div>

    {{-- Row 2: 8-col Main Area Chart + Breakdown | 4-col Most Active Weekday Bars --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Left 8 cols: Main Analytics Card (like Total Profit + Customers card in reference) --}}
        <div class="shadcn-card p-6 lg:col-span-8 flex flex-col justify-between gap-5">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                <div class="md:col-span-4">
                    <p class="text-xs font-medium text-slate-500">Rata-rata Kehadiran</p>
                    <p class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">{{ $m['month_rate'] }}%</p>
                    <div class="mt-2.5 flex items-center gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold {{ $m['month_rate'] >= 85 ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                            ▲ {{ $m['month_hadir'] + $m['month_terlambat'] }}
                        </span>
                        <span class="text-xs text-slate-400">total hadir bulan ini</span>
                    </div>
                </div>

                {{-- Smooth SVG Area Line Chart --}}
                <div class="md:col-span-8">
                    <div class="flex items-center justify-between text-[11px] text-slate-400 mb-1 px-1">
                        <span>Tren 14 Hari Terakhir</span>
                        <span>Maks: {{ $trend['max'] }} siswa/hari</span>
                    </div>
                    <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full h-36 overflow-visible">
                        <defs>
                            <linearGradient id="attendanceAreaGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.22" />
                                <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.01" />
                            </linearGradient>
                        </defs>

                        {{-- Horizontal Grid Lines --}}
                        <line x1="{{ $padX }}" y1="{{ $padTop }}" x2="{{ $svgW - $padX }}" y2="{{ $padTop }}" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="{{ $padX }}" y1="{{ round($padTop + $plotH / 2, 1) }}" x2="{{ $svgW - $padX }}" y2="{{ round($padTop + $plotH / 2, 1) }}" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="{{ $padX }}" y1="{{ $baseY }}" x2="{{ $svgW - $padX }}" y2="{{ $baseY }}" stroke="#E2E8F0" stroke-width="1" />

                        {{-- Dashed Total Comparison Line --}}
                        <polyline fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-dasharray="4 4" points="{{ $polylineTotal }}" />

                        {{-- Royal Blue Area Fill + Stroke --}}
                        <polygon fill="url(#attendanceAreaGrad)" points="{{ $areaPolygon }}" />
                        <polyline fill="none" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" points="{{ $polylinePresent }}" />

                        {{-- X-Axis Labels (first, mid, last) --}}
                        @if(count($days) > 0)
                            <text x="{{ $padX }}" y="{{ $svgH - 2 }}" font-size="10" fill="#94A3B8">{{ $days[0]['label'] }}</text>
                            <text x="{{ round($svgW / 2, 1) }}" y="{{ $svgH - 2 }}" text-anchor="middle" font-size="10" fill="#94A3B8">{{ $days[(int) floor(count($days) / 2)]['label'] }}</text>
                            <text x="{{ $svgW - $padX }}" y="{{ $svgH - 2 }}" text-anchor="end" font-size="10" fill="#94A3B8">{{ $days[count($days) - 1]['label'] }}</text>
                        @endif
                    </svg>
                </div>
            </div>

            {{-- Bottom Sub-Card: 3-Column Segmented Breakdown (matching reference Customers bar) --}}
            <div class="rounded-2xl border border-slate-100 bg-slate-50/50 p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-700">Komposisi Kehadiran Bulan Ini</span>
                    <a href="{{ route('attendance.report') }}" wire:navigate class="text-xs font-medium text-blue-600 hover:underline">Detail &rarr;</a>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            <span class="text-lg font-bold text-slate-900">{{ number_format($m['month_hadir']) }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5 mb-2">Hadir Tepat Waktu</p>
                        <div class="h-1.5 rounded-full bg-blue-600"></div>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-lg font-bold text-slate-900">{{ number_format($m['month_terlambat']) }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5 mb-2">Terlambat</p>
                        <div class="h-1.5 rounded-full bg-emerald-500"></div>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                            <span class="text-lg font-bold text-slate-900">{{ number_format($monthAbsent) }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5 mb-2">Izin / Sakit / Alpha</p>
                        <div class="h-1.5 rounded-full bg-orange-500"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right 4 cols: Most Day Active (7 Rounded Pill Bars like reference!) --}}
        <div class="shadcn-card p-6 lg:col-span-4 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Hari Paling Aktif</h3>
                    <p class="text-[11px] text-slate-400">Kehadiran siswa per hari bulan ini</p>
                </div>
                <span class="text-slate-300 text-lg leading-none">•••</span>
            </div>

            <div class="h-52 flex items-end justify-between gap-2.5 pt-6">
                @foreach($weekdays as $wd)
                    <div class="flex-1 flex flex-col items-center h-full justify-end group" title="{{ $wd['label'] }}: {{ $wd['count'] }} hadir">
                        @if($wd['is_peak'])
                            <span class="mb-1.5 text-[11px] font-bold text-slate-900">{{ number_format($wd['count']) }}</span>
                        @endif
                        <div class="w-full max-w-[30px] rounded-xl transition-all duration-200 {{ $wd['is_peak'] ? 'bg-gradient-to-t from-blue-600 to-blue-400 shadow-md shadow-blue-500/25' : 'bg-slate-100 group-hover:bg-blue-100' }}"
                             style="height: {{ $wd['height'] }}%;"></div>
                        <span class="mt-2.5 text-[11px] {{ $wd['is_peak'] ? 'font-bold text-slate-900' : 'font-medium text-slate-400' }}">{{ $wd['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Row 3: 8-col Recent Activity Table | 4-col Semicircle Segmented Gauge --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Left 8 cols: Clean Table --}}
        <div class="shadcn-card lg:col-span-8 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Aktivitas Absensi Terbaru</h3>
                    <p class="text-[11px] text-slate-400">Catatan kehadiran terakhir yang masuk ke sistem</p>
                </div>
                <a href="{{ route('attendance.check') }}" wire:navigate class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                    Cek Per Siswa &rarr;
                </a>
            </div>

            @if($this->recentAttendances->isEmpty())
                <div class="p-12 text-center text-sm text-slate-400">
                    Belum ada data absensi. Klik <strong>Input Absensi</strong> untuk memulai.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100 bg-slate-50/40">
                            <tr>
                                <th class="px-6 py-3 font-semibold">NIS</th>
                                <th class="px-4 py-3 font-semibold">Nama Siswa</th>
                                <th class="px-4 py-3 font-semibold">Kelas</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold text-right">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($this->recentAttendances as $rec)
                                @php
                                    $badgeStyle = match($rec->status) {
                                        'hadir' => 'border-emerald-200/80 bg-emerald-50 text-emerald-700',
                                        'terlambat' => 'border-amber-200/80 bg-amber-50 text-amber-700',
                                        'izin' => 'border-blue-200/80 bg-blue-50 text-blue-700',
                                        'sakit' => 'border-violet-200/80 bg-violet-50 text-violet-700',
                                        'alpha' => 'border-rose-200/80 bg-rose-50 text-rose-700',
                                        default => 'border-slate-200 bg-slate-50 text-slate-600',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-6 py-3.5 text-xs font-mono text-slate-400">#{{ $rec->student?->nis ?? '-' }}</td>
                                    <td class="px-4 py-3.5">
                                        @if($rec->student)
                                            <a href="{{ route('attendance.students.show', $rec->student) }}" wire:navigate class="flex items-center gap-2.5 group">
                                                <span class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-[11px] font-bold shrink-0">
                                                    {{ strtoupper(substr($rec->student->first_name, 0, 1)) }}
                                                </span>
                                                <span class="font-semibold text-slate-800 group-hover:text-blue-600 transition">{{ $rec->student->full_name }}</span>
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-slate-500">{{ $rec->schoolClass?->name ?? '-' }}</td>
                                    <td class="px-4 py-3.5">
                                        <span class="shadcn-badge {{ $badgeStyle }}">{{ $rec->status_label }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right text-xs text-slate-500 whitespace-nowrap">
                                        {{ $rec->attendance_date->translatedFormat('d M Y') }}
                                        @if($rec->check_in_time)
                                            <span class="text-slate-400">({{ substr((string) $rec->check_in_time, 0, 5) }})</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Right 4 cols: Semicircle Segmented Gauge (matching Repeat Customer Rate 68% in reference!) --}}
        <div class="shadcn-card p-6 lg:col-span-4 flex flex-col items-center justify-between text-center">
            <div class="w-full flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">Target Kehadiran</h3>
                <span class="text-slate-300 text-lg leading-none">•••</span>
            </div>

            <div class="relative w-full max-w-[260px] my-3">
                <svg viewBox="0 0 240 135" class="w-full h-auto">
                    @for($seg = 0; $seg < $totalSegments; $seg++)
                        @php
                            $angleDeg = -180 + ($seg * (180 / ($totalSegments - 1)));
                            $rad = deg2rad($angleDeg);
                            $cx = 120;
                            $cy = 118;
                            $rInner = 78;
                            $rOuter = 100;
                            $x1 = round($cx + $rInner * cos($rad), 2);
                            $y1 = round($cy + $rInner * sin($rad), 2);
                            $x2 = round($cx + $rOuter * cos($rad), 2);
                            $y2 = round($cy + $rOuter * sin($rad), 2);
                            $isFilled = $seg < $filledSegments;
                            $segColor = $isFilled
                                ? ($gaugeRate >= 85 ? '#22C55E' : ($gaugeRate >= 70 ? '#3B82F6' : '#F59E0B'))
                                : '#E2E8F0';
                        @endphp
                        <line x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}"
                              stroke="{{ $segColor }}" stroke-width="5.5" stroke-linecap="round" />
                    @endfor
                </svg>

                <div class="absolute inset-x-0 bottom-2 text-center">
                    <p class="text-3xl font-extrabold tracking-tight text-slate-900">{{ $m['month_rate'] }}%</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Target minimal 85% kehadiran</p>
                </div>
            </div>

            <a href="{{ route('attendance.report') }}" wire:navigate
               class="inline-flex items-center justify-center h-9 px-5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:border-slate-300 shadow-xs transition">
                Lihat Detail Laporan
            </a>
        </div>
    </div>

    {{-- Row 4: Admin School Overview Strip --}}
    @if(! empty($this->schoolOverview))
        @php $ov = $this->schoolOverview; @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
            <a href="{{ route('admin.resource', ['resource' => 'registration-students']) }}" wire:navigate class="shadcn-card p-4 hover:border-blue-300 transition">
                <p class="text-[11px] font-medium text-slate-400">Pendaftar PPDB</p>
                <p class="text-xl font-bold text-slate-900 mt-1">{{ $ov['ppdb_total'] }}</p>
                <p class="text-[10px] text-amber-600 font-medium mt-0.5">{{ $ov['ppdb_pending'] }} pending &bull; {{ $ov['ppdb_accepted'] }} diterima</p>
            </a>
            <a href="{{ route('admin.resource', ['resource' => 'students']) }}" wire:navigate class="shadcn-card p-4 hover:border-blue-300 transition">
                <p class="text-[11px] font-medium text-slate-400">Total Siswa</p>
                <p class="text-xl font-bold text-slate-900 mt-1">{{ $ov['students'] }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">{{ $ov['classes'] }} kelas terdaftar</p>
            </a>
            <a href="{{ route('admin.resource', ['resource' => 'teachers']) }}" wire:navigate class="shadcn-card p-4 hover:border-blue-300 transition">
                <p class="text-[11px] font-medium text-slate-400">Total Guru</p>
                <p class="text-xl font-bold text-slate-900 mt-1">{{ $ov['teachers'] }}</p>
                <p class="text-[10px] text-blue-600 font-medium mt-0.5">Auto-login aktif</p>
            </a>
            <a href="{{ route('admin.resource', ['resource' => 'posts']) }}" wire:navigate class="shadcn-card p-4 hover:border-blue-300 transition">
                <p class="text-[11px] font-medium text-slate-400">Artikel / Blog</p>
                <p class="text-xl font-bold text-slate-900 mt-1">{{ $ov['posts'] }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Konten website</p>
            </a>
            <a href="{{ route('admin.resource', ['resource' => 'events']) }}" wire:navigate class="shadcn-card p-4 hover:border-blue-300 transition">
                <p class="text-[11px] font-medium text-slate-400">Event & Ekskul</p>
                <p class="text-xl font-bold text-slate-900 mt-1">{{ $ov['events'] }} / {{ $ov['programs'] }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Agenda sekolah</p>
            </a>
            <a href="{{ route('admin.resource', ['resource' => 'users']) }}" wire:navigate class="shadcn-card p-4 hover:border-blue-300 transition">
                <p class="text-[11px] font-medium text-slate-400">Total Pengguna</p>
                <p class="text-xl font-bold text-slate-900 mt-1">{{ $ov['users'] }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Admin, Guru & User</p>
            </a>
        </div>
    @endif
</div>
