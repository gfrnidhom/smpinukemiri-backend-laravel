<div class="space-y-6">
    @php
        $heatmap = $this->heatmap;
        $stats = $heatmap['stats'];
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    @endphp

    {{-- Breadcrumb & Actions --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-sm text-zinc-500">
            <a href="{{ route('attendance.students') }}" wire:navigate class="hover:text-zinc-900">Data Siswa</a>
            <span>/</span>
            <span class="font-medium text-zinc-900">{{ $student->full_name }}</span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('attendance.check', ['student' => $student->id]) }}" wire:navigate class="shadcn-btn-outline h-8 px-3 text-xs">
                Buka Cek Absensi
            </a>
            <a href="{{ route('attendance.student-pdf', ['student' => $student->id, 'year' => $selectedYear]) }}" target="_blank" class="shadcn-btn-primary h-8 px-3 text-xs">
                Cetak PDF Rekap
            </a>
        </div>
    </div>

    {{-- Biodata Card --}}
    <div class="shadcn-card p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-5 border-b border-zinc-100">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-emerald-50 text-[#046c38] border border-emerald-200/80 flex items-center justify-center text-lg font-bold shrink-0">
                    {{ strtoupper(substr($student->first_name, 0, 1) . substr((string) $student->last_name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl font-semibold text-zinc-900">{{ $student->full_name }}</h2>
                        <span class="shadcn-badge {{ $student->status === 'active' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                            {{ $student->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>
                    <p class="text-sm text-zinc-500 mt-0.5">
                        NIS: <strong class="text-zinc-800">{{ $student->nis }}</strong>
                        &bull; Kelas: <strong class="text-zinc-800">{{ $student->classes?->name ?? '-' }}</strong>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <select wire:model.live="selectedRange" class="shadcn-select w-36 h-8 text-xs">
                    <option value="year">1 Tahun Penuh</option>
                    <option value="6months">6 Bulan Terakhir</option>
                    <option value="90days">90 Hari Terakhir</option>
                </select>
                @if($selectedRange === 'year')
                    <select wire:model.live="selectedYear" class="shadcn-select w-28 h-8 text-xs">
                        @foreach($this->availableYears as $yr)
                            <option value="{{ $yr }}">{{ $yr }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 pt-5 text-sm items-center">
            <div>
                <p class="text-xs text-zinc-400">Jenis Kelamin</p>
                <p class="font-medium text-zinc-900 mt-0.5">{{ $student->gender === 'male' ? 'Laki-Laki' : ($student->gender === 'female' ? 'Perempuan' : '-') }}</p>
            </div>
            <div>
                <p class="text-xs text-zinc-400">Tanggal Lahir</p>
                <p class="font-medium text-zinc-900 mt-0.5">{{ $student->date_of_birth ? $student->date_of_birth->translatedFormat('d F Y') : '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-zinc-400">Nomor HP / WA</p>
                <p class="font-medium text-zinc-900 mt-0.5">{{ $student->phone ?: '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-zinc-400">Email</p>
                <p class="font-medium text-zinc-900 mt-0.5">{{ $student->email ?: '-' }}</p>
            </div>
            <div class="flex items-center gap-3 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70">
                <div class="p-1 rounded-lg bg-white border border-slate-200 shrink-0" wire:key="detail-qr-{{ $student->qr_token }}">
                    <img
                        src="{{ $student->qr_code_svg_data_uri }}"
                        alt="QR Code {{ $student->full_name }}"
                        class="w-16 h-16 block object-contain"
                    />
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-slate-800">QR ID Card</p>
                    <p class="text-[10px] font-mono text-slate-400 truncate">{{ $student->qr_token }}</p>
                    <div class="mt-1 flex items-center gap-2">
                        <a href="{{ route('attendance.id-cards', ['search' => $student->nis]) }}" wire:navigate class="text-[10px] font-semibold text-blue-600 hover:underline">Cetak</a>
                        <button type="button" wire:click="regenerateQr" class="text-[10px] text-slate-500 hover:text-slate-800">Reset</button>
                    </div>
                </div>
            </div>
            @if($student->address)
                <div class="sm:col-span-2 lg:col-span-5">
                    <p class="text-xs text-zinc-400">Alamat</p>
                    <p class="text-sm text-zinc-700 mt-0.5">{{ strip_tags($student->address) }}</p>
                </div>
            @endif
        </div>

        @if($student->classHistories->isNotEmpty())
            <div class="mt-5 pt-4 border-t border-slate-100">
                <p class="text-xs font-semibold text-slate-500 mb-2">Riwayat Kelas &amp; Kenaikan</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($student->classHistories as $hist)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-50 text-xs text-slate-700">
                            <strong>{{ $hist->schoolClass?->name ?? '-' }}</strong>
                            @if($hist->academicYear)
                                <span class="text-slate-400">&bull; {{ $hist->academicYear->label }}</span>
                            @endif
                            <span class="text-[10px] font-semibold {{ $hist->status === 'active' ? 'text-emerald-600' : 'text-blue-600' }}">
                                ({{ $hist->status_label }})
                            </span>
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Unified Divided Attendance Metric Strip --}}
    <div class="shadcn-card grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 divide-y sm:divide-y-0 sm:divide-x divide-slate-200/80">
        <div class="p-4">
            <p class="text-[11px] text-slate-500">Kehadiran</p>
            <p class="num text-2xl font-semibold mt-1 text-slate-950">{{ $stats['percentage'] }}%</p>
            <p class="num text-[11px] text-slate-400">{{ $stats['total'] }} hari</p>
        </div>
        <div class="p-4">
            <p class="text-[11px] text-slate-500 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hadir</p>
            <p class="num text-2xl font-semibold text-slate-950 mt-1">{{ $stats['hadir'] }}</p>
        </div>
        <div class="p-4">
            <p class="text-[11px] text-slate-500 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Terlambat</p>
            <p class="num text-2xl font-semibold text-slate-950 mt-1">{{ $stats['terlambat'] }}</p>
        </div>
        <div class="p-4">
            <p class="text-[11px] text-slate-500 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Izin</p>
            <p class="num text-2xl font-semibold text-slate-950 mt-1">{{ $stats['izin'] }}</p>
        </div>
        <div class="p-4">
            <p class="text-[11px] text-slate-500 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-violet-500"></span> Sakit</p>
            <p class="num text-2xl font-semibold text-slate-950 mt-1">{{ $stats['sakit'] }}</p>
        </div>
        <div class="p-4">
            <p class="text-[11px] text-slate-500 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Alpha</p>
            <p class="num text-2xl font-semibold {{ $stats['alpha'] > 0 ? 'text-rose-600' : 'text-slate-950' }} mt-1">{{ $stats['alpha'] }}</p>
        </div>
        <div class="p-4">
            <p class="text-[11px] text-slate-500">Streak Hadir</p>
            <p class="num text-2xl font-semibold text-slate-950 mt-1">{{ $stats['current_streak'] }}</p>
            <p class="num text-[11px] text-slate-400">Maks {{ $stats['longest_streak'] }} hr</p>
        </div>
    </div>

    {{-- Heatmap Per Date --}}
    <x-attendance-heatmap
        :heatmap="$heatmap"
        :title="'Indikator Absensi Per Tanggal — ' . $student->full_name"
        :subtitle="'Periode ' . \Carbon\Carbon::parse($heatmap['startDate'])->translatedFormat('d M Y') . ' s/d ' . \Carbon\Carbon::parse($heatmap['endDate'])->translatedFormat('d M Y')"
        theme="vivid"
    />

    {{-- History Table --}}
    <div class="shadcn-card overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-200 flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-sm font-semibold text-zinc-900">Riwayat Absensi Siswa</h3>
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
                Belum ada riwayat absensi pada filter ini.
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

            @if($this->history->hasPages())
                <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/60">
                    {{ $this->history->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
