<div class="space-y-6">
    @php
        $student = $this->selectedStudent;
        $heatmap = $this->heatmap;
        $stats = $heatmap['stats'] ?? null;
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    @endphp

    <div>
        <h2 class="text-xl font-semibold tracking-tight text-zinc-900">Cek Absensi Per Siswa</h2>
        <p class="text-sm text-zinc-500">Pilih siswa untuk melihat indikator kehadiran harian, statistik lengkap, dan riwayat catatan.</p>
    </div>

    {{-- Search & Selector Card --}}
    <div class="shadcn-card p-5">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-medium text-zinc-500 mb-1">Filter Kelas</label>
                <select wire:model.live="filterClassId" class="shadcn-select">
                    <option value="">Semua Kelas</option>
                    @foreach($this->classesList as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-500 mb-1">Cari Nama / NIS</label>
                <input type="text" wire:model.live.debounce.300ms="searchQuery" placeholder="Ketik nama atau NIS..." class="shadcn-input" />
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-500 mb-1">Pilih Siswa</label>
                <select wire:model.live="selectedStudentId" class="shadcn-select">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($this->filteredStudents as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->full_name }} ({{ $item->nis }}){{ $item->classes ? ' - ' . $item->classes->name : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1">Rentang</label>
                    <select wire:model.live="selectedRange" class="shadcn-select">
                        <option value="year">1 Tahun</option>
                        <option value="6months">6 Bulan</option>
                        <option value="90days">90 Hari</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1">Tahun</label>
                    <select wire:model.live="selectedYear" @disabled($selectedRange !== 'year') class="shadcn-select">
                        @foreach($this->availableYears as $yr)
                            <option value="{{ $yr }}">{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    @if(! $student)
        <div class="shadcn-card p-12 text-center text-sm text-zinc-500">
            Silakan pilih siswa untuk menampilkan data absensi dan indikator per tanggal.
        </div>
    @else
        {{-- Student Profile Strip --}}
        <div class="shadcn-card p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-base shadow-md shadow-blue-500/20 shrink-0">
                    {{ strtoupper(substr($student->first_name, 0, 1) . substr((string) $student->last_name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-base font-semibold text-zinc-900">{{ $student->full_name }}</h3>
                        <span class="shadcn-badge border-zinc-200 bg-zinc-50 text-zinc-700">{{ $student->classes?->name ?? 'Tanpa Kelas' }}</span>
                        <span class="shadcn-badge {{ $student->status === 'active' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                            {{ $student->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>
                    <p class="text-xs text-zinc-500 mt-1">
                        NIS: <strong>{{ $student->nis }}</strong>
                        @if($student->phone) &bull; WA: {{ $student->phone }} @endif
                        @if($student->email) &bull; {{ $student->email }} @endif
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('attendance.students.show', $student) }}" wire:navigate class="shadcn-btn-outline h-8 px-3 text-xs">
                    Detail Biodata
                </a>
                <a href="{{ route('attendance.student-pdf', ['student' => $student->id, 'year' => $selectedYear]) }}" target="_blank" class="shadcn-btn-primary h-8 px-3 text-xs">
                    Cetak PDF Rekap
                </a>
            </div>
        </div>

        {{-- Stats Row --}}
        @if($stats)
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
                <div class="shadcn-card p-4">
                    <p class="text-xs text-zinc-500">Persentase</p>
                    <p class="text-2xl font-bold mt-1 {{ $stats['percentage'] >= 85 ? 'text-emerald-600' : ($stats['percentage'] >= 70 ? 'text-amber-600' : 'text-rose-600') }}">
                        {{ $stats['percentage'] }}%
                    </p>
                    <p class="text-[11px] text-zinc-400">{{ $stats['total'] }} hari</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4">
                    <p class="text-xs text-emerald-700">Hadir</p>
                    <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['hadir'] }}</p>
                </div>
                <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4">
                    <p class="text-xs text-amber-700">Terlambat</p>
                    <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['terlambat'] }}</p>
                </div>
                <div class="rounded-xl border border-blue-200 bg-blue-50/70 p-4">
                    <p class="text-xs text-blue-700">Izin</p>
                    <p class="text-2xl font-bold text-blue-700 mt-1">{{ $stats['izin'] }}</p>
                </div>
                <div class="rounded-xl border border-violet-200 bg-violet-50/70 p-4">
                    <p class="text-xs text-violet-700">Sakit</p>
                    <p class="text-2xl font-bold text-violet-700 mt-1">{{ $stats['sakit'] }}</p>
                </div>
                <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-4">
                    <p class="text-xs text-rose-700">Alpha</p>
                    <p class="text-2xl font-bold text-rose-700 mt-1">{{ $stats['alpha'] }}</p>
                </div>
                <div class="rounded-xl border border-orange-200 bg-orange-50/70 p-4">
                    <p class="text-xs text-orange-700">Streak Hadir</p>
                    <p class="text-2xl font-bold text-orange-700 mt-1">{{ $stats['current_streak'] }}</p>
                    <p class="text-[11px] text-orange-600/80">Maks: {{ $stats['longest_streak'] }} hr</p>
                </div>
            </div>
        @endif

        {{-- Heatmap Indikator Per Date --}}
        <x-attendance-heatmap
            :heatmap="$heatmap"
            :title="'Indikator Absensi Per Tanggal — ' . $student->full_name"
            :subtitle="'Periode ' . \Carbon\Carbon::parse($heatmap['startDate'])->translatedFormat('d M Y') . ' s/d ' . \Carbon\Carbon::parse($heatmap['endDate'])->translatedFormat('d M Y')"
            theme="vivid"
        />

        {{-- History Table --}}
        <div class="shadcn-card overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-200 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-sm font-semibold text-zinc-900">Riwayat Absensi Detail</h3>
                <div class="flex items-center gap-2">
                    <select wire:model.live="filterMonth" class="shadcn-select h-8 text-xs w-36">
                        <option value="">Semua Bulan</option>
                        @foreach($months as $mNum => $mName)
                            <option value="{{ $mNum }}">{{ $mName }}</option>
                        @endforeach
                    </select>
                    <select wire:model.live="filterStatus" class="shadcn-select h-8 text-xs w-32">
                        <option value="">Semua Status</option>
                        @foreach(\App\Models\StudentAttendance::statusOptions() as $stKey => $stLabel)
                            <option value="{{ $stKey }}">{{ $stLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($this->history->isEmpty())
                <div class="p-10 text-center text-sm text-zinc-500">
                    Tidak ada catatan absensi pada filter yang dipilih.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-zinc-50 text-xs text-zinc-500 border-b border-zinc-200">
                            <tr>
                                <th class="px-5 py-3 font-medium">Tanggal</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 font-medium">Jam Masuk</th>
                                <th class="px-5 py-3 font-medium">Jam Pulang</th>
                                <th class="px-5 py-3 font-medium">Keterangan</th>
                                <th class="px-5 py-3 font-medium">Pencatat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @foreach($this->history as $rec)
                                @php
                                    $badgeStyle = match($rec->status) {
                                        'hadir' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                        'terlambat' => 'border-amber-200 bg-amber-50 text-amber-700',
                                        'izin' => 'border-blue-200 bg-blue-50 text-blue-700',
                                        'sakit' => 'border-violet-200 bg-violet-50 text-violet-700',
                                        'alpha' => 'border-rose-200 bg-rose-50 text-rose-700',
                                        default => 'border-zinc-200 bg-zinc-50 text-zinc-700',
                                    };
                                @endphp
                                <tr class="hover:bg-zinc-50/70">
                                    <td class="px-5 py-3 font-medium text-zinc-900">{{ $rec->attendance_date->translatedFormat('l, d M Y') }}</td>
                                    <td class="px-5 py-3"><span class="shadcn-badge {{ $badgeStyle }}">{{ $rec->status_label }}</span></td>
                                    <td class="px-5 py-3 text-xs text-zinc-600">{{ $rec->check_in_time ? substr((string) $rec->check_in_time, 0, 5) : '-' }}</td>
                                    <td class="px-5 py-3 text-xs text-zinc-600">{{ $rec->check_out_time ? substr((string) $rec->check_out_time, 0, 5) : '-' }}</td>
                                    <td class="px-5 py-3 text-xs text-zinc-600">{{ $rec->note ?: '-' }}</td>
                                    <td class="px-5 py-3 text-xs text-zinc-400">{{ $rec->recorder?->name ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif
</div>
