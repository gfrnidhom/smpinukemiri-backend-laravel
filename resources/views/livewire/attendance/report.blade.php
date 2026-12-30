<div class="space-y-5">
    @php
        $report = $this->report;
        $summary = $report['summary'];
        $paginatedRows = $this->paginatedRows;
        $rows = $paginatedRows->items();
        $dates = $report['dates'];
        $effective = $this->effectiveDates;

        $startLabel = \Carbon\Carbon::parse($effective['start'])->locale('id')->translatedFormat('d F Y');
        $endLabel = \Carbon\Carbon::parse($effective['end'])->locale('id')->translatedFormat('d F Y');

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $totalRec = max((int) $summary['total_records'], 1);
        $hadirPct = round(($summary['hadir'] / $totalRec) * 100, 1);
        $telatPct = round(($summary['terlambat'] / $totalRec) * 100, 1);
        $izinPct = round(($summary['izin'] / $totalRec) * 100, 1);
        $sakitPct = round(($summary['sakit'] / $totalRec) * 100, 1);
        $alphaPct = round(($summary['alpha'] / $totalRec) * 100, 1);
    @endphp

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold tracking-[-0.02em] text-slate-950">Laporan &amp; Rekapitulasi Absensi</h1>
            <p class="text-xs text-slate-500 mt-0.5">Periode {{ $startLabel }} – {{ $endLabel }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="exportExcel" class="shadcn-btn-outline h-9 text-xs">
                Unduh Excel
            </button>
            <button type="button" wire:click="exportCsv" class="shadcn-btn-outline h-9 text-xs">
                Unduh CSV
            </button>
            <a href="{{ $this->pdfUrl }}" target="_blank" class="shadcn-btn-accent h-9 text-xs">
                Cetak PDF
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="shadcn-card p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5 items-end">
            <div>
                <label class="block text-[11px] font-medium text-slate-500 mb-1">Cari Siswa</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Nama atau NIS..." class="shadcn-input h-9 text-xs" />
            </div>
            <div>
                <label class="block text-[11px] font-medium text-slate-500 mb-1">Tahun Ajaran</label>
                <select wire:model.live="selectedAcademicYearId" class="shadcn-select h-9 text-xs">
                    <option value="">Semua TA</option>
                    @foreach($this->academicYearsList as $ay)
                        <option value="{{ $ay->id }}">{{ $ay->label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-medium text-slate-500 mb-1">Kelas</label>
                <select wire:model.live="selectedClassId" class="shadcn-select h-9 text-xs">
                    <option value="">Semua Kelas</option>
                    @foreach($this->classesList as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-medium text-slate-500 mb-1">Periode</label>
                <select wire:model.live="periodMode" class="shadcn-select h-9 text-xs">
                    <option value="month">Per Bulan</option>
                    <option value="custom">Rentang Tanggal</option>
                </select>
            </div>

            @if($periodMode === 'month')
                <div>
                    <label class="block text-[11px] font-medium text-slate-500 mb-1">Bulan</label>
                    <select wire:model.live="selectedMonth" class="shadcn-select h-9 text-xs">
                        @foreach($months as $mNum => $mName)
                            <option value="{{ $mNum }}">{{ $mName }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-medium text-slate-500 mb-1">Tahun</label>
                    <select wire:model.live="selectedYear" class="shadcn-select h-9 text-xs">
                        @foreach($this->availableYears as $yr)
                            <option value="{{ $yr }}">{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div>
                    <label class="block text-[11px] font-medium text-slate-500 mb-1">Dari Tanggal</label>
                    <input type="date" wire:model.live="startDate" class="shadcn-input h-9 text-xs" />
                </div>
                <div>
                    <label class="block text-[11px] font-medium text-slate-500 mb-1">Sampai Tanggal</label>
                    <input type="date" wire:model.live="endDate" class="shadcn-input h-9 text-xs" />
                </div>
            @endif
        </div>
    </div>

    {{-- Unified Divided Metric Strip (Zero Rainbow Box Slop) --}}
    <div class="shadcn-card overflow-hidden">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 divide-y sm:divide-y-0 sm:divide-x divide-slate-200/80">
            <div class="p-4">
                <p class="text-[11px] text-slate-500">Rata-rata Kehadiran</p>
                <p class="num text-2xl font-semibold tracking-tight text-slate-950 mt-1">{{ $summary['average_percentage'] }}%</p>
                <p class="num text-[11px] text-slate-400 mt-0.5">{{ $summary['total_students'] }} siswa</p>
            </div>
            <div class="p-4">
                <p class="text-[11px] text-slate-500 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hadir</p>
                <p class="num text-2xl font-semibold tracking-tight text-slate-950 mt-1">{{ number_format($summary['hadir']) }}</p>
                <p class="num text-[11px] text-slate-400 mt-0.5">{{ $hadirPct }}%</p>
            </div>
            <div class="p-4">
                <p class="text-[11px] text-slate-500 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Terlambat</p>
                <p class="num text-2xl font-semibold tracking-tight text-slate-950 mt-1">{{ number_format($summary['terlambat']) }}</p>
                <p class="num text-[11px] text-slate-400 mt-0.5">{{ $telatPct }}%</p>
            </div>
            <div class="p-4">
                <p class="text-[11px] text-slate-500 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Izin</p>
                <p class="num text-2xl font-semibold tracking-tight text-slate-950 mt-1">{{ number_format($summary['izin']) }}</p>
                <p class="num text-[11px] text-slate-400 mt-0.5">{{ $izinPct }}%</p>
            </div>
            <div class="p-4">
                <p class="text-[11px] text-slate-500 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-violet-500"></span> Sakit</p>
                <p class="num text-2xl font-semibold tracking-tight text-slate-950 mt-1">{{ number_format($summary['sakit']) }}</p>
                <p class="num text-[11px] text-slate-400 mt-0.5">{{ $sakitPct }}%</p>
            </div>
            <div class="p-4">
                <p class="text-[11px] text-slate-500 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Alpha</p>
                <p class="num text-2xl font-semibold tracking-tight {{ $summary['alpha'] > 0 ? 'text-rose-600' : 'text-slate-950' }} mt-1">{{ number_format($summary['alpha']) }}</p>
                <p class="num text-[11px] text-slate-400 mt-0.5">{{ $alphaPct }}%</p>
            </div>
        </div>

        {{-- Subtle 4px Composition Hairline --}}
        <div class="h-1 w-full bg-slate-100 flex">
            @if($hadirPct > 0)<div class="bg-emerald-500 h-full" style="width: {{ $hadirPct }}%"></div>@endif
            @if($telatPct > 0)<div class="bg-amber-400 h-full" style="width: {{ $telatPct }}%"></div>@endif
            @if($izinPct > 0)<div class="bg-blue-500 h-full" style="width: {{ $izinPct }}%"></div>@endif
            @if($sakitPct > 0)<div class="bg-violet-500 h-full" style="width: {{ $sakitPct }}%"></div>@endif
            @if($alphaPct > 0)<div class="bg-rose-500 h-full" style="width: {{ $alphaPct }}%"></div>@endif
        </div>
    </div>

    {{-- Main Tabbed Table Card --}}
    <div class="shadcn-card overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex p-0.5 rounded-lg bg-slate-100 text-xs">
                <button
                    type="button"
                    wire:click="$set('activeTab', 'recap')"
                    class="px-3 py-1.5 rounded-md font-medium transition {{ $activeTab === 'recap' ? 'bg-white text-slate-950 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}"
                >
                    Rekapitulasi Per Siswa
                </button>
                <button
                    type="button"
                    wire:click="$set('activeTab', 'matrix')"
                    class="px-3 py-1.5 rounded-md font-medium transition {{ $activeTab === 'matrix' ? 'bg-white text-slate-950 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}"
                >
                    Matriks Harian
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-3 text-[11px] text-slate-500">
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-sm bg-emerald-500"></span> H: Hadir</span>
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-sm bg-amber-400"></span> T: Terlambat</span>
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-sm bg-blue-500"></span> I: Izin</span>
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-sm bg-violet-500"></span> S: Sakit</span>
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-sm bg-rose-500"></span> A: Alpha</span>
            </div>
        </div>

        @if(empty($rows))
            <div class="p-12 text-center text-xs text-slate-400">
                Tidak ada data siswa yang cocok dengan filter periode ini.
            </div>
        @elseif($activeTab === 'recap')
            <div class="overflow-x-auto">
                <table class="w-full text-[13px] text-left">
                    <thead class="bg-slate-50/60 text-[11px] text-slate-500 border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3 font-medium w-10">No</th>
                            <th class="px-4 py-3 font-medium">Siswa</th>
                            <th class="px-4 py-3 font-medium">Kelas</th>
                            <th class="px-3 py-3 font-medium text-right">H</th>
                            <th class="px-3 py-3 font-medium text-right">T</th>
                            <th class="px-3 py-3 font-medium text-right">I</th>
                            <th class="px-3 py-3 font-medium text-right">S</th>
                            <th class="px-3 py-3 font-medium text-right">A</th>
                            <th class="px-4 py-3 font-medium w-44">Kehadiran</th>
                            <th class="px-4 py-3 font-medium">Predikat</th>
                            <th class="px-5 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($rows as $row)
                            @php
                                $predikat = $row['total'] === 0
                                    ? ['label' => 'Belum Ada', 'dot' => 'bg-slate-300', 'text' => 'text-slate-400']
                                    : ($row['percentage'] >= 90
                                        ? ['label' => 'Sangat Baik', 'dot' => 'bg-emerald-500', 'text' => 'text-slate-700']
                                        : ($row['percentage'] >= 75
                                            ? ['label' => 'Baik', 'dot' => 'bg-blue-500', 'text' => 'text-slate-700']
                                            : ['label' => 'Perlu Perhatian', 'dot' => 'bg-rose-500', 'text' => 'text-rose-700']));
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="num px-5 py-3 text-xs text-slate-400">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('attendance.students.show', $row['student_id']) }}" wire:navigate class="font-medium text-slate-900 hover:text-[#046c38]">
                                        {{ $row['full_name'] }}
                                    </a>
                                    <p class="num text-[11px] font-mono text-slate-400">{{ $row['nis'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">{{ $row['class_name'] }}</td>
                                <td class="num px-3 py-3 text-right font-medium text-slate-900">{{ $row['hadir'] }}</td>
                                <td class="num px-3 py-3 text-right font-medium {{ $row['terlambat'] > 0 ? 'text-amber-600' : 'text-slate-300' }}">{{ $row['terlambat'] }}</td>
                                <td class="num px-3 py-3 text-right font-medium {{ $row['izin'] > 0 ? 'text-blue-600' : 'text-slate-300' }}">{{ $row['izin'] }}</td>
                                <td class="num px-3 py-3 text-right font-medium {{ $row['sakit'] > 0 ? 'text-violet-600' : 'text-slate-300' }}">{{ $row['sakit'] }}</td>
                                <td class="num px-3 py-3 text-right font-semibold {{ $row['alpha'] > 0 ? 'text-rose-600' : 'text-slate-300' }}">{{ $row['alpha'] }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full {{ $row['percentage'] >= 90 ? 'bg-[#046c38]' : ($row['percentage'] >= 75 ? 'bg-amber-400' : 'bg-rose-500') }}"
                                                 style="width: {{ min($row['percentage'], 100) }}%"></div>
                                        </div>
                                        <span class="num text-xs font-semibold text-slate-800 w-11 text-right">{{ $row['percentage'] }}%</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium {{ $predikat['text'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $predikat['dot'] }}"></span>
                                        {{ $predikat['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('attendance.check', ['student' => $row['student_id']]) }}" wire:navigate
                                       class="text-xs font-medium text-[#046c38] hover:text-[#03542b]">
                                        Heatmap &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead class="bg-slate-50/80 text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5 sticky left-0 bg-slate-50 z-10 min-w-[185px] font-medium">Nama Siswa</th>
                            @foreach($dates as $d)
                                @php
                                    $carbonDay = \Carbon\Carbon::parse($d['date'])->locale('id');
                                    $indoShortDay = match($carbonDay->dayOfWeek) {
                                        0 => 'Min', 1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab',
                                    };
                                @endphp
                                <th class="px-1 py-2 text-center font-medium {{ $d['is_weekend'] ? 'bg-rose-50/60 text-rose-500' : '' }}"
                                    title="{{ $carbonDay->translatedFormat('l, d F Y') }}">
                                    <div class="text-[9px] opacity-75">{{ $indoShortDay }}</div>
                                    <div class="num font-semibold">{{ $d['day'] }}</div>
                                </th>
                            @endforeach
                            <th class="px-3 py-2 text-right font-medium">%</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($rows as $row)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-2 sticky left-0 bg-white z-10 border-r border-slate-100">
                                    <a href="{{ route('attendance.check', ['student' => $row['student_id']]) }}" wire:navigate class="font-medium text-slate-900 hover:text-blue-600 block truncate max-w-[170px]">
                                        {{ $row['full_name'] }}
                                    </a>
                                    <span class="num text-[10px] text-slate-400">{{ $row['class_name'] }} &middot; {{ $row['nis'] }}</span>
                                </td>
                                @foreach($dates as $d)
                                    @php
                                        $cell = $row['daily'][$d['date']] ?? null;
                                        $boxColor = match($cell['status'] ?? null) {
                                            'hadir' => '#10b981',
                                            'terlambat' => '#f59e0b',
                                            'izin' => '#3b82f6',
                                            'sakit' => '#8b5cf6',
                                            'alpha' => '#ef4444',
                                            default => $d['is_weekend'] ? '#ffe4e6' : '#f1f5f9',
                                        };
                                        $indoFullDate = \Carbon\Carbon::parse($d['date'])->locale('id')->translatedFormat('l, d F Y');
                                        $tip = $indoFullDate . ' — ' . ($cell['label'] ?? ($d['is_weekend'] ? 'Akhir Pekan' : 'Belum Diabsen'));
                                    @endphp
                                    <td class="px-1 py-2 text-center">
                                        <span
                                            title="{{ $tip }}"
                                            class="inline-flex items-center justify-center w-5 h-5 rounded text-[10px] font-semibold {{ $cell ? 'text-white' : 'text-slate-300' }}"
                                            style="background-color: {{ $boxColor }};"
                                        >
                                            {{ $cell['short'] ?? '' }}
                                        </span>
                                    </td>
                                @endforeach
                                <td class="num px-3 py-2 text-right font-semibold text-slate-800">{{ $row['percentage'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if($paginatedRows->hasPages())
            <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/60">
                {{ $paginatedRows->links() }}
            </div>
        @endif
    </div>
</div>
