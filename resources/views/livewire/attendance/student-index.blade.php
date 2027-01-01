<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-zinc-900">Data &amp; Detail Siswa</h2>
            <p class="text-xs text-zinc-500 mt-0.5">Klik nama siswa untuk melihat biodata lengkap, statistik kehadiran, dan heatmap per tanggal.</p>
        </div>
        @can('manage-admin-resources')
            <a href="{{ route('admin.resource', ['resource' => 'students']) }}" wire:navigate class="shadcn-btn-gold h-9 text-xs">
                Import Excel &amp; Kelola Siswa
            </a>
        @endcan
    </div>

    {{-- Filters --}}
    <div class="shadcn-card p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div class="md:col-span-2">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau NIS siswa..." class="shadcn-input" />
            </div>
            <div>
                <select wire:model.live="filterClassId" class="shadcn-select">
                    <option value="">Semua Kelas</option>
                    @foreach($this->classesList as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select wire:model.live="filterStatus" class="shadcn-select">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="shadcn-card overflow-hidden">
        @if($students->isEmpty())
            <div class="p-12 text-center text-sm text-zinc-500">
                Tidak ada data siswa yang cocok dengan filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 text-xs text-zinc-500 border-b border-zinc-200">
                        <tr>
                            <th class="px-5 py-3 font-medium">NIS</th>
                            <th class="px-5 py-3 font-medium">Nama Siswa</th>
                            <th class="px-5 py-3 font-medium">Kelas</th>
                            <th class="px-5 py-3 font-medium w-48">Kehadiran</th>
                            <th class="px-5 py-3 font-medium text-center">Alpha</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach($students as $student)
                            @php
                                $total = (int) $student->attendances_count;
                                $present = (int) $student->present_count;
                                $pct = $total > 0 ? round(($present / $total) * 100, 1) : 0;
                            @endphp
                            <tr class="hover:bg-zinc-50/70">
                                <td class="px-5 py-3 font-mono text-xs text-zinc-600">{{ $student->nis }}</td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('attendance.students.show', $student) }}" wire:navigate class="font-medium text-zinc-900 hover:underline">
                                        {{ $student->full_name }}
                                    </a>
                                    @if($student->phone)
                                        <p class="text-[11px] text-zinc-400">{{ $student->phone }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <span class="shadcn-badge border-zinc-200 bg-zinc-50 text-zinc-700">{{ $student->classes?->name ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    @if($total === 0)
                                        <span class="text-xs text-zinc-400">Belum ada data</span>
                                    @else
                                        <div class="flex items-center gap-2">
                                            <div class="w-full h-2 rounded-full bg-zinc-100 overflow-hidden">
                                                <div class="h-full rounded-full {{ $pct >= 85 ? 'bg-emerald-500' : ($pct >= 70 ? 'bg-amber-500' : 'bg-rose-500') }}" style="width: {{ min($pct, 100) }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-zinc-800 w-12 text-right">{{ $pct }}%</span>
                                        </div>
                                        <p class="text-[10px] text-zinc-400 mt-0.5">{{ $present }}/{{ $total }} hari hadir</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-center">
                                    <span class="text-xs font-semibold {{ $student->alpha_count > 0 ? 'text-rose-600' : 'text-zinc-400' }}">
                                        {{ $student->alpha_count }}
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="shadcn-badge {{ $student->status === 'active' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                        {{ $student->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('attendance.students.show', $student) }}" wire:navigate class="shadcn-btn-outline h-8 px-2.5 text-xs">
                                        Detail
                                    </a>
                                    <a href="{{ route('attendance.check', ['student' => $student->id]) }}" wire:navigate class="shadcn-btn-secondary h-8 px-2.5 text-xs">
                                        Heatmap
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div class="px-5 py-3 border-t border-zinc-200 bg-zinc-50/50">
                    {{ $students->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
