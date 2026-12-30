<div class="space-y-6">
    @php
        $report = $this->report;
        $summary = $report['summary'];
        $rows = $report['rows'];
        $dates = $report['dates'];
        $effective = $this->effectiveDates;
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    @endphp

    <div>
        <h2 class="text-xl font-semibold tracking-tight text-zinc-900">Laporan & Rekapitulasi Absensi</h2>
        <p class="text-sm text-zinc-500">Lihat rekap per siswa atau matriks indikator harian, lalu export ke CSV atau cetak PDF.</p>
    </div>

    {{-- Filter Card --}}
    <div class="shadcn-card p-5">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-zinc-500 mb-1">Kelas</label>
                <select wire:model.live="selectedClassId" class="shadcn-select">
                    <option value="">Semua Kelas</option>
                    @foreach($this->classesList as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-500 mb-1">Mode Periode</label>
                <select wire:model.live="periodMode" class="shadcn-select">
                    <option value="month">Per Bulan</option>
                    <option value="custom">Rentang Tanggal</option>
                </select>
            </div>

            @if($periodMode === 'month')
                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1">Bulan</label>
                    <select wire:model.live="selectedMonth" class="shadcn-select">
                        @foreach($months as $mNum => $mName)
                            <option value="{{ $mNum }}">{{ $mName }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1">Tahun</label>
                    <select wire:model.live="selectedYear" class="shadcn-select">
                        @foreach($this->availableYears as $yr)
                            <option value="{{ $yr }}">{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1">Dari Tanggal</label>
                    <input type="date" wire:model.live="startDate" class="shadcn-input" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1">Sampai Tanggal</label>
                    <input type="date" wire:model.live="endDate" class="shadcn-input" />
                </div>
            @endif

            <div class="flex flex-wrap gap-2 justify-start md:justify-end">
                <button type="button" wire:click="exportCsv" class="shadcn-btn-outline">
                    Export CSV
                </button>
                <a href="{{ $this->pdfUrl }}" target="_blank" class="shadcn-btn-primary">
                    Cetak PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Summary Strip --}}
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
        <div class="shadcn-card p-4">
            <p class="text-xs text-zinc-500">Total Siswa</p>
            <p class="text-2xl font-bold text-zinc-900 mt-1">{{ $summary['total_students'] }}</p>
        </div>
        <div class="shadcn-card p-4">
            <p class="text-xs text-zinc-500">Rata-rata</p>
            <p class="text-2xl font-bold mt-1 {{ $summary['average_percentage'] >= 85 ? 'text-emerald-600' : ($summary['average_percentage'] >= 70 ? 'text-amber-600' : 'text-rose-600') }}">
                {{ $summary['average_percentage'] }}%
            </p>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4">
            <p class="text-xs text-emerald-700">Hadir</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $summary['hadir'] }}</p>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4">
            <p class="text-xs text-amber-700">Terlambat</p>
            <p class="text-2xl font-bold text-amber-700 mt-1">{{ $summary['terlambat'] }}</p>
        </div>
        <div class="rounded-xl border border-blue-200 bg-blue-50/70 p-4">
            <p class="text-xs text-blue-700">Izin</p>
            <p class="text-2xl font-bold text-blue-700 mt-1">{{ $summary['izin'] }}</p>
        </div>
        <div class="rounded-xl border border-violet-200 bg-violet-50/70 p-4">
            <p class="text-xs text-violet-700">Sakit</p>
            <p class="text-2xl font-bold text-violet-700 mt-1">{{ $summary['sakit'] }}</p>
        </div>
        <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-4">
            <p class="text-xs text-rose-700">Alpha</p>
            <p class="text-2xl font-bold text-rose-700 mt-1">{{ $summary['alpha'] }}</p>
        </div>
    </div>

    {{-- Tabs Card --}}
    <div class="shadcn-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-zinc-200 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex h-9 items-center rounded-md bg-zinc-100 p-1 text-xs">
                <button
                    type="button"
                    wire:click="$set('activeTab', 'recap')"
                    class="px-3 py-1 rounded font-medium transition {{ $activeTab === 'recap' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-500 hover:text-zinc-900' }}"
                >
                    Rekapitulasi Per Siswa
                </button>
                <button
                    type="button"
                    wire:click="$set('activeTab', 'matrix')"
                    class="px-3 py-1 rounded font-medium transition {{ $activeTab === 'matrix' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-500 hover:text-zinc-900' }}"
                >
                    Matriks Indikator Per Tanggal
                </button>
            </div>

            <p class="text-xs text-zinc-500">
                Periode: <strong class="text-zinc-800">{{ \Carbon\Carbon::parse($effective['start'])->translatedFormat('d M Y') }}</strong>
                s/d <strong class="text-zinc-800">{{ \Carbon\Carbon::parse($effective['end'])->translatedFormat('d M Y') }}</strong>
            </p>
        </div>

        @if(empty($rows))
            <div class="p-12 text-center text-sm text-zinc-500">
                Belum ada data siswa pada filter yang dipilih.
            </div>
        @elseif($activeTab === 'recap')
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 text-xs text-zinc-500 border-b border-zinc-200">
                        <tr>
                            <th class="px-4 py-3 font-medium w-10">No</th>
                            <th class="px-4 py-3 font-medium">NIS</th>
                            <th class="px-4 py-3 font-medium">Nama Siswa</th>
                            <th class="px-4 py-3 font-medium">Kelas</th>
                            <th class="px-3 py-3 font-medium text-center text-emerald-700">H</th>
                            <th class="px-3 py-3 font-medium text-center text-amber-700">T</th>
                            <th class="px-3 py-3 font-medium text-center text-blue-700">I</th>
                            <th class="px-3 py-3 font-medium text-center text-violet-700">S</th>
                            <th class="px-3 py-3 font-medium text-center text-rose-700">A</th>
                            <th class="px-3 py-3 font-medium text-center">Total</th>
                            <th class="px-4 py-3 font-medium w-44">Kehadiran</th>
                            <th class="px-4 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach($rows as $row)
                            <tr class="hover:bg-zinc-50/70">
                                <td class="px-4 py-3 text-xs text-zinc-400">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-zinc-600">{{ $row['nis'] }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('attendance.students.show', $row['student_id']) }}" wire:navigate class="font-medium text-zinc-900 hover:underline">
                                        {{ $row['full_name'] }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="shadcn-badge border-zinc-200 bg-zinc-50 text-zinc-700">{{ $row['class_name'] }}</span>
                                </td>
                                <td class="px-3 py-3 text-center font-semibold text-emerald-600">{{ $row['hadir'] }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-amber-600">{{ $row['terlambat'] }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-blue-600">{{ $row['izin'] }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-violet-600">{{ $row['sakit'] }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-rose-600">{{ $row['alpha'] }}</td>
                                <td class="px-3 py-3 text-center text-zinc-600">{{ $row['total'] }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-full h-2 rounded-full bg-zinc-100 overflow-hidden">
                                            <div class="h-full rounded-full {{ $row['percentage'] >= 85 ? 'bg-emerald-500' : ($row['percentage'] >= 70 ? 'bg-amber-500' : 'bg-rose-500') }}" style="width: {{ min($row['percentage'], 100) }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold w-12 text-right">{{ $row['percentage'] }}%</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('attendance.check', ['student' => $row['student_id']]) }}" wire:navigate class="text-xs font-medium text-zinc-900 hover:underline">
                                        Cek Heatmap &rarr;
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
                    <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                        <tr>
                            <th class="px-3 py-2.5 sticky left-0 bg-zinc-50 z-10 min-w-[180px] font-medium">Siswa</th>
                            @foreach($dates as $d)
                                <th class="px-1 py-2 text-center font-medium {{ $d['is_weekend'] ? 'bg-rose-50/70 text-rose-500' : '' }}"
                                    title="{{ \Carbon\Carbon::parse($d['date'])->translatedFormat('l, d M Y') }}">
                                    {{ $d['day'] }}
                                </th>
                            @endforeach
                            <th class="px-2 py-2 text-center font-medium">%</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach($rows as $row)
                            <tr class="hover:bg-zinc-50/60">
                                <td class="px-3 py-2 sticky left-0 bg-white z-10 border-r border-zinc-100">
                                    <a href="{{ route('attendance.check', ['student' => $row['student_id']]) }}" wire:navigate class="font-medium text-zinc-900 hover:underline block truncate max-w-[170px]">
                                        {{ $row['full_name'] }}
                                    </a>
                                    <span class="text-[10px] text-zinc-400">{{ $row['class_name'] }}</span>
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
                                            default => $d['is_weekend'] ? '#ffe4e6' : '#f4f4f5',
                                        };
                                        $tip = \Carbon\Carbon::parse($d['date'])->translatedFormat('d M Y') . ' — ' . ($cell['label'] ?? ($d['is_weekend'] ? 'Akhir Pekan' : 'Kosong'));
                                    @endphp
                                    <td class="px-1 py-2 text-center">
                                        <span
                                            title="{{ $tip }}"
                                            class="inline-flex items-center justify-center w-5 h-5 rounded-[4px] text-[10px] font-bold {{ $cell ? 'text-white' : 'text-zinc-400' }}"
                                            style="background-color: {{ $boxColor }};"
                                        >
                                            {{ $cell['short'] ?? '' }}
                                        </span>
                                    </td>
                                @endforeach
                                <td class="px-2 py-2 text-center font-semibold text-zinc-900">{{ $row['percentage'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
