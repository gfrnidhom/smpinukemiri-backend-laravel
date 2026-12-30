@props([
    'heatmap' => [],
    'title' => 'Indikator Kehadiran Per Tanggal',
    'subtitle' => null,
    'theme' => 'vivid', // 'vivid' (orange-red/white grid like reference image) or 'classic' (shadcn neutral)
])

@php
    $weeks = $heatmap['weeks'] ?? [];
    $monthLabels = $heatmap['monthLabels'] ?? [];
    $stats = $heatmap['stats'] ?? [
        'total' => 0, 'hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'percentage' => 0, 'current_streak' => 0, 'longest_streak' => 0
    ];
    $dayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
@endphp

<div
    x-data="{
        selected: null,
        hovered: null,
        themeMode: '{{ $theme }}'
    }"
    class="shadcn-card overflow-hidden"
>
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-zinc-200">
        <div>
            <div class="flex items-center gap-2">
                <h3 class="text-sm font-semibold text-zinc-900">{{ $title }}</h3>
                <span class="shadcn-badge border-emerald-200 bg-emerald-50 text-emerald-700">
                    {{ $stats['percentage'] }}% Hadir
                </span>
            </div>
            @if($subtitle)
                <p class="text-xs text-zinc-500 mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>

        {{-- shadcn Tabs-style Mode Switcher --}}
        <div class="inline-flex h-8 items-center rounded-md bg-zinc-100 p-0.5 text-xs">
            <button
                type="button"
                @click="themeMode = 'vivid'"
                :class="themeMode === 'vivid' ? 'bg-orange-600 text-white shadow-sm' : 'text-zinc-600 hover:text-zinc-900'"
                class="px-2.5 py-1 rounded font-medium transition"
            >
                Grid Kontras
            </button>
            <button
                type="button"
                @click="themeMode = 'classic'"
                :class="themeMode === 'classic' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900'"
                class="px-2.5 py-1 rounded font-medium transition"
            >
                Multi Status
            </button>
        </div>
    </div>

    {{-- Heatmap Body --}}
    <div
        :class="themeMode === 'vivid'
            ? 'bg-gradient-to-br from-orange-600 via-orange-600 to-red-600 text-white'
            : 'bg-white text-zinc-700'"
        class="p-5 transition-colors duration-200"
    >
        @if(empty($weeks))
            <div class="py-8 text-center text-sm opacity-75">
                Belum ada data rentang tanggal untuk ditampilkan.
            </div>
        @else
            <div class="overflow-x-auto pb-2">
                <div class="inline-block min-w-max">
                    {{-- Month labels --}}
                    <div class="flex items-center mb-1.5" style="padding-left: 34px;">
                        @foreach($weeks as $weekIdx => $weekDays)
                            <div class="text-[10px] font-medium leading-none select-none"
                                 style="width: 14px; margin-right: 3px;"
                                 :class="themeMode === 'vivid' ? 'text-orange-100' : 'text-zinc-400'">
                                {{ $monthLabels[$weekIdx] ?? '' }}
                            </div>
                        @endforeach
                    </div>

                    {{-- 7 rows (Mon - Sun) --}}
                    <div class="flex flex-col gap-[3px]">
                        @for($dayRow = 0; $dayRow < 7; $dayRow++)
                            <div class="flex items-center">
                                <div class="text-[10px] font-medium pr-2 text-right select-none"
                                     style="width: 34px;"
                                     :class="themeMode === 'vivid' ? 'text-orange-100/90' : 'text-zinc-400'">
                                    @if(in_array($dayRow, [0, 2, 4, 6]))
                                        {{ $dayLabels[$dayRow] }}
                                    @endif
                                </div>

                                @foreach($weeks as $weekIdx => $weekDays)
                                    @php
                                        $cell = $weekDays[$dayRow] ?? null;
                                    @endphp

                                    @if($cell === null)
                                        <div style="width: 14px; height: 14px; margin-right: 3px;"></div>
                                    @else
                                        @php
                                            $status = $cell['status'];
                                            $classicBg = match($status) {
                                                'hadir' => '#10b981',
                                                'terlambat' => '#f59e0b',
                                                'izin' => '#3b82f6',
                                                'sakit' => '#8b5cf6',
                                                'alpha' => '#ef4444',
                                                default => $cell['is_weekend'] ? '#f4f4f5' : '#e4e4e7',
                                            };
                                            $vividBg = match($status) {
                                                'hadir' => '#ffffff',
                                                'terlambat' => '#fde68a',
                                                'izin' => '#bae6fd',
                                                'sakit' => '#ddd6fe',
                                                'alpha' => '#7f1d1d',
                                                default => 'rgba(255, 255, 255, 0.28)',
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
                                            :style="{
                                                width: '14px',
                                                height: '14px',
                                                marginRight: '3px',
                                                borderRadius: '3px',
                                                backgroundColor: themeMode === 'vivid' ? '{{ $vividBg }}' : '{{ $classicBg }}',
                                                outline: {{ $cell['is_today'] ? 'true' : 'false' }} ? '2px solid #18181b' : 'none',
                                                outlineOffset: '1px'
                                            }"
                                            class="transition-transform duration-100 hover:scale-125 focus:outline-none cursor-pointer"
                                        ></button>
                                    @endif
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- Legend & Hover / Selected Detail --}}
            <div class="mt-4 pt-3 border-t flex flex-wrap items-center justify-between gap-3 text-xs"
                 :class="themeMode === 'vivid' ? 'border-white/20 text-orange-50' : 'border-zinc-100 text-zinc-500'">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3 h-3 rounded-[3px]" :style="{ backgroundColor: themeMode === 'vivid' ? '#ffffff' : '#10b981' }"></span>
                        Hadir ({{ $stats['hadir'] }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3 h-3 rounded-[3px]" :style="{ backgroundColor: themeMode === 'vivid' ? '#fde68a' : '#f59e0b' }"></span>
                        Terlambat ({{ $stats['terlambat'] }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3 h-3 rounded-[3px]" :style="{ backgroundColor: themeMode === 'vivid' ? '#bae6fd' : '#3b82f6' }"></span>
                        Izin ({{ $stats['izin'] }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3 h-3 rounded-[3px]" :style="{ backgroundColor: themeMode === 'vivid' ? '#ddd6fe' : '#8b5cf6' }"></span>
                        Sakit ({{ $stats['sakit'] }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3 h-3 rounded-[3px]" :style="{ backgroundColor: themeMode === 'vivid' ? '#7f1d1d' : '#ef4444' }"></span>
                        Alpha ({{ $stats['alpha'] }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="inline-block w-3 h-3 rounded-[3px]" :style="{ backgroundColor: themeMode === 'vivid' ? 'rgba(255,255,255,0.28)' : '#e4e4e7' }"></span>
                        Kosong / Libur
                    </span>
                </div>

                <div class="text-xs font-medium min-h-[18px]">
                    <template x-if="hovered">
                        <span>
                            <span x-text="hovered.formatted_date"></span>:
                            <strong x-text="hovered.status_label"></strong>
                            <template x-if="hovered.check_in_time">
                                <span x-text="' (' + hovered.check_in_time + ')'"></span>
                            </template>
                        </span>
                    </template>
                    <template x-if="!hovered && selected">
                        <span>
                            Dipilih: <span x-text="selected.formatted_date"></span> —
                            <strong x-text="selected.status_label"></strong>
                            <template x-if="selected.note">
                                <span x-text="' (' + selected.note + ')'"></span>
                            </template>
                        </span>
                    </template>
                    <template x-if="!hovered && !selected">
                        <span class="opacity-80">Arahkan kursor atau klik kotak tanggal untuk detail</span>
                    </template>
                </div>
            </div>
        @endif
    </div>
</div>
