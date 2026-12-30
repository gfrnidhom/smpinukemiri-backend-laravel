<div class="space-y-6">
    @php
        $summary = $this->summaryCounts;
        $statusOptions = \App\Models\StudentAttendance::statusOptions();
    @endphp

    <div>
        <h2 class="text-xl font-semibold tracking-tight text-zinc-900">Input Absensi Harian</h2>
        <p class="text-sm text-zinc-500">Pilih tanggal dan kelas untuk mencatat kehadiran siswa secara massal.</p>
    </div>

    @if($this->currentHoliday)
        <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
            <strong>Hari Libur:</strong> {{ $this->currentHoliday }}. Auto-Alpa otomatis dinonaktifkan untuk tanggal ini.
        </div>
    @endif

    @if($flashMessage)
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
            <span>{{ $flashMessage }}</span>
            <button type="button" wire:click="$set('flashMessage', null)" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
        </div>
    @endif

    {{-- Filter & Actions Card --}}
    <div class="shadcn-card p-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs font-medium text-zinc-600 mb-1.5">Tanggal Absensi</label>
                <input type="date" wire:model.live="attendanceDate" class="shadcn-input" />
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-600 mb-1.5">Pilih Kelas</label>
                <select wire:model.live="selectedClassId" class="shadcn-select">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($this->classesList as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap gap-2 justify-start md:justify-end">
                <button type="button" wire:click="markAll('hadir')" class="shadcn-btn-outline">
                    Tandai Semua Hadir
                </button>
                @can('finalize-daily-alpha')
                    <button type="button"
                            wire:click="finalizeUnrecordedAlpha"
                            wire:confirm="Tandai semua siswa di kelas ini yang BELUM punya catatan absensi hari ini sebagai Alpa?"
                            class="shadcn-btn-secondary">
                        Auto-Alpa Belum Scan
                    </button>
                @endcan
                <button type="button" wire:click="saveAttendance" class="shadcn-btn-primary" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="saveAttendance">Simpan Absensi</span>
                    <span wire:loading wire:target="saveAttendance">Menyimpan...</span>
                </button>
            </div>
        </div>

        {{-- Mini Summary --}}
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5 mt-5 pt-4 border-t border-zinc-100 text-center">
            <div class="rounded-lg bg-zinc-50 border border-zinc-200/70 p-2.5">
                <p class="text-[11px] text-zinc-500">Total</p>
                <p class="text-lg font-bold text-zinc-900">{{ $summary['total'] }}</p>
            </div>
            <div class="rounded-lg bg-emerald-50/70 border border-emerald-200/70 p-2.5">
                <p class="text-[11px] text-emerald-700">Hadir</p>
                <p class="text-lg font-bold text-emerald-700">{{ $summary['hadir'] }}</p>
            </div>
            <div class="rounded-lg bg-amber-50/70 border border-amber-200/70 p-2.5">
                <p class="text-[11px] text-amber-700">Terlambat</p>
                <p class="text-lg font-bold text-amber-700">{{ $summary['terlambat'] }}</p>
            </div>
            <div class="rounded-lg bg-blue-50/70 border border-blue-200/70 p-2.5">
                <p class="text-[11px] text-blue-700">Izin</p>
                <p class="text-lg font-bold text-blue-700">{{ $summary['izin'] }}</p>
            </div>
            <div class="rounded-lg bg-violet-50/70 border border-violet-200/70 p-2.5">
                <p class="text-[11px] text-violet-700">Sakit</p>
                <p class="text-lg font-bold text-violet-700">{{ $summary['sakit'] }}</p>
            </div>
            <div class="rounded-lg bg-rose-50/70 border border-rose-200/70 p-2.5">
                <p class="text-[11px] text-rose-700">Alpha</p>
                <p class="text-lg font-bold text-rose-700">{{ $summary['alpha'] }}</p>
            </div>
        </div>
    </div>

    {{-- Students List Table --}}
    <div class="shadcn-card overflow-hidden">
        @if(empty($rows))
            <div class="p-12 text-center text-sm text-zinc-500">
                Belum ada siswa aktif pada kelas terpilih.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 text-xs text-zinc-500 border-b border-zinc-200">
                        <tr>
                            <th class="px-4 py-3 font-medium w-12">No</th>
                            <th class="px-4 py-3 font-medium">Siswa</th>
                            <th class="px-4 py-3 font-medium">Status Kehadiran</th>
                            <th class="px-4 py-3 font-medium w-32">Jam Masuk</th>
                            <th class="px-4 py-3 font-medium">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @php $paginatedRows = $this->paginatedRows; @endphp
                        @foreach($paginatedRows->items() as $studentId => $row)
                            <tr wire:key="lw-att-{{ $studentId }}" class="hover:bg-zinc-50/70">
                                <td class="px-4 py-3 text-xs text-zinc-400">{{ ($paginatedRows->firstItem() ?? 1) + $loop->index }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('attendance.students.show', $studentId) }}" wire:navigate class="font-medium text-zinc-900 hover:underline">
                                            {{ $row['full_name'] }}
                                        </a>
                                        @if($row['already_recorded'])
                                            <span class="shadcn-badge border-emerald-200 bg-emerald-50 text-emerald-700 text-[10px]">Tercatat</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-zinc-400">NIS: {{ $row['nis'] }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($statusOptions as $key => $label)
                                            @php
                                                $isActive = $row['status'] === $key;
                                                $activeCls = match($key) {
                                                    'hadir' => 'bg-emerald-600 text-white border-emerald-600',
                                                    'terlambat' => 'bg-amber-500 text-white border-amber-500',
                                                    'izin' => 'bg-blue-600 text-white border-blue-600',
                                                    'sakit' => 'bg-violet-600 text-white border-violet-600',
                                                    'alpha' => 'bg-rose-600 text-white border-rose-600',
                                                };
                                            @endphp
                                            <button
                                                type="button"
                                                wire:click="setRowStatus({{ $studentId }}, '{{ $key }}')"
                                                class="px-2.5 py-1 rounded-md text-xs font-medium border transition {{ $isActive ? $activeCls . ' shadow-sm' : 'border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-100' }}"
                                            >
                                                {{ $label }}
                                            </button>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="time" wire:model="rows.{{ $studentId }}.check_in_time" class="shadcn-input h-8 text-xs" />
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" wire:model="rows.{{ $studentId }}.note" placeholder="Catatan opsional..." class="shadcn-input h-8 text-xs" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($paginatedRows->hasPages())
                <div class="px-5 py-3 border-t border-slate-100 bg-white">
                    {{ $paginatedRows->links() }}
                </div>
            @endif

            <div class="px-5 py-3.5 bg-zinc-50 border-t border-zinc-200 flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-zinc-500">
                    Tanggal terpilih: <strong class="text-zinc-900">{{ \Carbon\Carbon::parse($attendanceDate)->translatedFormat('l, d F Y') }}</strong>
                </p>
                <button type="button" wire:click="saveAttendance" class="shadcn-btn-primary">
                    Simpan Semua Absensi ({{ $summary['total'] }} Siswa)
                </button>
            </div>
        @endif
    </div>
</div>
