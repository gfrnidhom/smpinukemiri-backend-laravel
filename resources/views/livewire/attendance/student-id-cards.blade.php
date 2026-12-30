<div class="space-y-6">
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            aside, header, .no-print { display: none !important; }
            html, body, main {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }
            .id-card-grid {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 14px !important;
            }
            .id-card-item {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
                border: 1px solid #cbd5e1 !important;
                border-radius: 16px !important;
                overflow: hidden !important;
                background: #ffffff !important;
            }
            .id-card-header {
                background: linear-gradient(90deg, #046c38 0%, #059669 100%) !important;
                color: #ffffff !important;
            }
        }
    </style>

    {{-- Header --}}
    <div class="no-print flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Kartu Pelajar QR Code</h1>
            <p class="text-xs text-slate-500 mt-0.5">Cetak ID Card QR Code siswa per kelas untuk digunakan pada Scan QR Absensi.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="generateMissingTokens" class="shadcn-btn-outline h-9 rounded-full text-xs px-4">
                Generate QR Semua Siswa
            </button>
            <button type="button" onclick="window.print()" class="shadcn-btn-pill text-xs">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                <span>Cetak Kartu (Print / PDF)</span>
            </button>
        </div>
    </div>

    @if($flashMessage)
        <div class="no-print rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
            <span>{{ $flashMessage }}</span>
            <button type="button" wire:click="$set('flashMessage', null)" class="font-bold text-emerald-600">&times;</button>
        </div>
    @endif

    {{-- Filters --}}
    <div class="no-print shadcn-card p-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2">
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
        </div>
    </div>

    {{-- ID Card Grid --}}
    @if($students->isEmpty())
        <div class="shadcn-card p-12 text-center text-sm text-slate-400">
            Belum ada siswa aktif untuk ditampilkan.
        </div>
    @else
        <div class="id-card-grid grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($students as $student)
                <div wire:key="id-card-{{ $student->id }}-{{ $student->qr_token }}"
                     class="id-card-item rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm flex flex-col justify-between">
                    {{-- Top School Header (Soft Green + Soft Gold Accent) --}}
                    <div class="id-card-header px-5 py-3.5 bg-gradient-to-r from-[#046c38] to-emerald-600 text-white flex items-center justify-between border-b-2 border-amber-300">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-white/20 text-amber-200 flex items-center justify-center font-bold text-xs">
                                SN
                            </div>
                            <div class="leading-tight">
                                <p class="text-[11px] font-bold tracking-wide uppercase">SMP Islam Nurul Ulum Kemiri</p>
                                <p class="text-[10px] text-emerald-100">Kartu Pelajar &amp; Absensi Digital</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-md bg-amber-300/25 text-amber-100 border border-amber-200/30 text-[10px] font-semibold">
                            {{ $student->classes?->name ?? '-' }}
                        </span>
                    </div>

                    {{-- Card Body: Biodata + QR Code --}}
                    <div class="p-5 flex items-center justify-between gap-4">
                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="flex items-center gap-2.5">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#046c38] border border-emerald-100 flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ strtoupper(substr($student->first_name, 0, 1) . substr((string) $student->last_name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-slate-900 truncate">{{ $student->full_name }}</h3>
                                    <p class="text-xs font-mono text-slate-500">NIS: {{ $student->nis }}</p>
                                </div>
                            </div>

                            <div class="pt-1 space-y-0.5 text-[11px] text-slate-500">
                                <p>Kelas: <strong class="text-slate-800">{{ $student->classes?->name ?? '-' }}</strong></p>
                                <p>Status: <strong class="text-emerald-600">Siswa Aktif</strong></p>
                            </div>
                        </div>

                        {{-- Server-side Vector SVG QR Code --}}
                        <div class="shrink-0 text-center">
                            <div class="p-1.5 rounded-xl border border-slate-200 bg-white inline-block">
                                <img
                                    src="{{ $student->qr_code_svg_data_uri }}"
                                    alt="QR Code {{ $student->full_name }}"
                                    class="w-24 h-24 block object-contain"
                                />
                            </div>
                            <p class="text-[9px] font-mono text-slate-400 mt-1 tracking-tight">{{ $student->qr_token }}</p>
                        </div>
                    </div>

                    {{-- Footer Actions (hidden when printing) --}}
                    <div class="no-print px-5 py-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                        <a href="{{ route('attendance.students.show', $student) }}" wire:navigate class="font-medium text-[#046c38] hover:underline">
                            Detail Siswa
                        </a>
                        <button type="button"
                                wire:click="regenerateToken({{ $student->id }})"
                                wire:confirm="Generate ulang QR Code untuk {{ $student->full_name }}? QR lama tidak akan berlaku."
                                class="text-slate-500 hover:text-slate-900 font-medium">
                            Reset QR
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        @if($students->hasPages())
            <div class="no-print">
                {{ $students->links() }}
            </div>
        @endif
    @endif
</div>
