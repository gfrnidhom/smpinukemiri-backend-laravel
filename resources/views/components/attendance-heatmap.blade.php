@props([
    'heatmap' => [],
    'title' => 'Indikator Kehadiran Per Tanggal',
    'subtitle' => null,
])

@php
    $weeks = $heatmap['weeks'] ?? [];
    $weekCount = count($weeks);
    $monthLabels = $heatmap['monthLabels'] ?? [];
    $stats = $heatmap['stats'] ?? [
        'total' => 0, 'hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'percentage' => 0, 'current_streak' => 0, 'longest_streak' => 0
    ];
    $dayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
@endphp

<div
    x-data="{
        selected: null,
        hovered: null
    }"
    class="shadcn-card overflow-hidden"
>
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 border-b border-slate-100">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h3 class="text-sm font-bold text-slate-900">{{ $title }}</h3>
                <span class="shadcn-badge border-emerald-200 bg-emerald-50 text-emerald-700">
                    {{ $stats['percentage'] }}% Hadir
                </span>
            </div>
            @if($subtitle)
                <p class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="text-xs font-medium text-slate-500 min-h-[20px]">
            <template x-if="hovered">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-slate-700">
                    <span x-text="hovered.formatted_date"></span>:
                    <strong class="text-slate-900" x-text="hovered.status_label"></strong>
                    <template x-if="hovered.check_in_time">
                        <span x-text="'(' + hovered.check_in_time + ')'"></span>
                    </template>
                </span>
            </template>
            <template x-if="!hovered && selected">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-emerald-900">
                    <span x-text="selected.formatted_date"></span> —
                    <strong x-text="selected.status_label"></strong>
                    <template x-if="selected.note">
                        <span x-text="'(' + selected.note + ')'"></span>
                    </template>
                </span>
            </template>
            <template x-if="!hovered && !selected">
                <span class="text-slate-400">Arahkan kursor atau klik kotak tanggal untuk detail</span>
            </template>
        </div>
    </div>

    {{-- Full-Width Taller Heatmap Body --}}
    <div class="p-6 bg-white">
        @if($weekCount === 0)
            <div class="py-10 text-center text-sm text-slate-400">
                Belum ada data rentang tanggal untuk ditampilkan.
            </div>
        @else
            <div class="overflow-x-auto pb-2">
                <div class="w-full min-w-[780px]">
                    {{-- Month labels aligned to full-width grid --}}
                    <div
                        class="items-center mb-2"
                        style="display: grid; grid-template-columns: 38px repeat({{ $weekCount }}, minmax(12px, 1fr)); column-gap: 4px;"
                    >
                        <div></div>
                        @foreach($weeks as $weekIdx => $weekDays)
                            <div class="text-[11px] font-semibold text-slate-400 leading-none select-none overflow-visible whitespace-nowrap">
                                {{ $monthLabels[$weekIdx] ?? '' }}
                            </div>
                        @endforeach
                    </div>

                    {{-- 7 Tall Rows (Sen - Min) Stretching Full Card Width --}}
                    <div class="flex flex-col gap-1.5">
                        @for($dayRow = 0; $dayRow < 7; $dayRow++)
                            <div
                                class="items-center"
                                style="display: grid; grid-template-columns: 38px repeat({{ $weekCount }}, minmax(12px, 1fr)); column-gap: 4px;"
                            >
                                <div class="text-[11px] font-medium text-slate-400 pr-2 text-right select-none">
                                    {{ $dayLabels[$dayRow] }}
                                </div>

                                @foreach($weeks as $weekIdx => $weekDays)
                                    @php
                                        $cell = $weekDays[$dayRow] ?? null;
                                    @endphp

                                    @if($cell === null)
                                        <div class="w-full h-6"></div>
                                    @else
                                        @php
                                            $status = $cell['status'];
                                            $isHoliday = ! empty($cell['is_holiday']);
                                            $cellBg = match($status) {
                                                'hadir' => '#10b981',
                                                'terlambat' => '#f59e0b',
                                                'izin' => '#3b82f6',
                                                'sakit' => '#8b5cf6',
                                                'alpha' => '#ef4444',
                                                default => $isHoliday ? '#fef3c7' : ($cell['is_weekend'] ? '#f1f5f9' : '#e2e8f0'),
                                            };
                                            $tooltipText = $cell['formatted_date'] . ' • ' . $cell['status_label']
                                                . ($cell['check_in_time'] ? ' (' . $cell['check_in_time'] . ')' : '')
                                                . ($cell['note'] ? ' — ' . $cell['note'] : '');
                                        @endphp
                                        <button
                                            type="button"
                                            title="{{ $tooltipText }}"
                                            @mouseenter="hovered = {{ \Illuminate\Support\Js::from($cell) }}"
                                            @mouseleave="hovered = null"
                                            @click="selected = {{ \Illuminate\Support\Js::from($cell) }}"
                                            style="background-color: {{ $cellBg }}; {{ $cell['is_today'] ? 'outline: 2px solid #0f172a; outline-offset: 1px;' : '' }}"
                                            class="w-full h-6 rounded-[5px] transition-transform duration-100 hover:scale-110 hover:z-10 focus:outline-none cursor-pointer"
                                        ></button>
                                    @endif
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- Clean Legend --}}
            <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3.5 h-3.5 rounded-[4px]" style="background-color: #10b981;"></span>
                        Hadir ({{ $stats['hadir'] }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3.5 h-3.5 rounded-[4px]" style="background-color: #f59e0b;"></span>
                        Terlambat ({{ $stats['terlambat'] }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3.5 h-3.5 rounded-[4px]" style="background-color: #3b82f6;"></span>
                        Izin ({{ $stats['izin'] }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3.5 h-3.5 rounded-[4px]" style="background-color: #8b5cf6;"></span>
                        Sakit ({{ $stats['sakit'] }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3.5 h-3.5 rounded-[4px]" style="background-color: #ef4444;"></span>
                        Alpha ({{ $stats['alpha'] }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3.5 h-3.5 rounded-[4px] border border-amber-200" style="background-color: #fef3c7;"></span>
                        Hari Libur
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3.5 h-3.5 rounded-[4px]" style="background-color: #e2e8f0;"></span>
                        Kosong
                    </span>
                </div>

                <span class="text-[11px] text-slate-400">
                    Total tercatat: <strong class="text-slate-700">{{ $stats['total'] }}</strong> hari
                </span>
            </div>
        @endif
    </div>
</div>
