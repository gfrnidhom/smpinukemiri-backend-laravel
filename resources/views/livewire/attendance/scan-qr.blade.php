<div class="space-y-6">
    @php
        $stats = $this->todayStats;
    @endphp

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Scan QR Absensi</h1>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200/70">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live Scanner
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">Scan Kartu Pelajar QR Code siswa via kamera HP/laptop atau alat barcode scanner USB.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @can('finalize-daily-alpha')
                <button type="button"
                        wire:click="finalizeTodayAlpha"
                        wire:confirm="Finalisasi absensi tanggal {{ $attendanceDate }}? Semua siswa aktif yang belum scan akan otomatis ditandai ALPA."
                        class="shadcn-btn-accent h-9 rounded-full text-xs px-4">
                    Auto-Alpa Belum Scan
                </button>
            @endcan
            @can('manage-id-cards')
                <a href="{{ route('attendance.id-cards') }}" wire:navigate class="shadcn-btn-outline h-9 rounded-full text-xs px-4">
                    Cetak Kartu QR Siswa
                </a>
            @endcan
            <a href="{{ route('attendance.input') }}" wire:navigate class="shadcn-btn-secondary h-9 rounded-full text-xs px-4">
                Input Manual Kelas
            </a>
        </div>
    </div>

    @if($this->currentHoliday)
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
            <strong>Hari Libur:</strong> {{ $this->currentHoliday }}. Finalisasi Auto-Alpa otomatis dilewati.
        </div>
    @endif

    @if($flashMessage)
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
            <span>{{ $flashMessage }}</span>
            <button type="button" wire:click="$set('flashMessage', null)" class="font-bold text-emerald-700">&times;</button>
        </div>
    @endif

    {{-- Quick Today Counters --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="shadcn-card p-4">
            <p class="text-xs font-medium text-slate-500">Total Scan Hari Ini</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="shadcn-card p-4">
            <p class="text-xs font-medium text-emerald-600">Hadir Tepat Waktu</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['hadir'] }}</p>
        </div>
        <div class="shadcn-card p-4">
            <p class="text-xs font-medium text-amber-600">Terlambat</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['terlambat'] }}</p>
        </div>
        <div class="shadcn-card p-4">
            <p class="text-xs font-medium text-blue-600">Sudah Absen Pulang</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $stats['pulang'] }}</p>
        </div>
    </div>

    {{-- Main Scanner Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Left 7 cols: Camera + USB Scanner --}}
        <div class="lg:col-span-7 space-y-5">
            {{-- Controls Bar --}}
            <div class="shadcn-card p-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Mode Absensi</label>
                        <div class="grid grid-cols-2 gap-1 p-1 rounded-xl bg-slate-100">
                            <button type="button" wire:click="$set('scanMode', 'check_in')"
                                    class="py-1.5 rounded-lg text-xs font-semibold transition {{ $scanMode === 'check_in' ? 'bg-[#046c38] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                                Absen Masuk
                            </button>
                            <button type="button" wire:click="$set('scanMode', 'check_out')"
                                    class="py-1.5 rounded-lg text-xs font-semibold transition {{ $scanMode === 'check_out' ? 'bg-[#046c38] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                                Absen Pulang
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal</label>
                        <input type="date" wire:model.live="attendanceDate" class="shadcn-input h-9 text-xs" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Batas Jam Terlambat</label>
                        <input type="time" wire:model.live="lateThreshold" class="shadcn-input h-9 text-xs" />
                    </div>
                </div>
            </div>

            {{-- Camera Scanner Card --}}
            <div class="shadcn-card p-5" wire:ignore x-data="qrScannerComponent($wire)">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Kamera QR Scanner</h3>
                        <p class="text-[11px] text-slate-400">Arahkan Kartu Pelajar QR Code siswa ke area kamera</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" x-show="!scanning" @click="startCamera()" class="shadcn-btn-primary h-9 px-4 text-xs">
                            Aktifkan Kamera
                        </button>
                        <button type="button" x-show="scanning" @click="stopCamera()" class="shadcn-btn-danger h-9 px-4 text-xs" style="display: none;">
                            Matikan Kamera
                        </button>
                    </div>
                </div>

                <div class="relative rounded-2xl overflow-hidden bg-slate-950 min-h-[280px] flex items-center justify-center border border-slate-200">
                    <div id="qr-reader-region" class="w-full"></div>
                    <div x-show="!scanning" class="text-center p-8 text-slate-400">
                        <div class="w-14 h-14 rounded-2xl bg-slate-800 text-blue-400 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-white">Kamera belum aktif</p>
                        <p class="text-xs text-slate-400 mt-1">Klik <strong>Aktifkan Kamera</strong> atau gunakan alat USB Scanner di bawah.</p>
                        <p x-show="cameraError" x-text="cameraError" class="mt-3 text-xs text-rose-400"></p>
                    </div>
                </div>
            </div>

            {{-- USB Barcode Scanner / Manual Input Card --}}
            <div class="shadcn-card p-5">
                <form wire:submit="submitManual" class="flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-end">
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Alat Scanner USB / Input NIS atau Token QR</label>
                        <input
                            type="text"
                            wire:model="manualCode"
                            placeholder="Scan dengan alat USB atau ketik NIS / Token QR lalu tekan Enter..."
                            autofocus
                            class="shadcn-input"
                        />
                    </div>
                    <button type="submit" class="shadcn-btn-primary px-5">
                        Catat Absen
                    </button>
                </form>
            </div>
        </div>

        {{-- Right 5 cols: Last Scan Result + Live Feed --}}
        <div class="lg:col-span-5 space-y-5">
            {{-- Real-time Scan Result Banner --}}
            @if($lastResult)
                @php
                    $resStyles = match($lastResult['type']) {
                        'success' => 'border-emerald-200 bg-emerald-50/90 text-emerald-900',
                        'warning' => 'border-amber-200 bg-amber-50/90 text-amber-900',
                        default => 'border-rose-200 bg-rose-50/90 text-rose-900',
                    };
                    $badgeStyles = match($lastResult['type']) {
                        'success' => 'bg-emerald-600 text-white',
                        'warning' => 'bg-amber-500 text-white',
                        default => 'bg-rose-600 text-white',
                    };
                @endphp
                <div class="rounded-2xl border p-5 shadow-sm {{ $resStyles }}">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $badgeStyles }}">
                                {{ $lastResult['title'] }}
                            </span>
                            @if($lastResult['student_name'])
                                <h3 class="text-lg font-bold mt-2">{{ $lastResult['student_name'] }}</h3>
                                <p class="text-xs opacity-80">NIS: {{ $lastResult['nis'] }} &bull; Kelas {{ $lastResult['class_name'] }}</p>
                            @endif
                        </div>
                        <span class="text-sm font-mono font-bold">{{ $lastResult['time'] }}</span>
                    </div>
                    <p class="mt-2.5 text-xs font-medium opacity-90">{{ $lastResult['message'] }}</p>
                </div>
            @else
                <div class="shadcn-card p-6 text-center border-dashed">
                    <p class="text-sm font-semibold text-slate-700">Menunggu Scan Kartu QR Siswa...</p>
                    <p class="text-xs text-slate-400 mt-1">Hasil scan akan muncul secara real-time di sini.</p>
                </div>
            @endif

            {{-- Live Feed Today --}}
            <div class="shadcn-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Riwayat Scan Hari Ini</h3>
                    <span class="text-[11px] font-semibold text-slate-400">{{ $this->recentScans->count() }} terbaru</span>
                </div>

                @if($this->recentScans->isEmpty())
                    <div class="p-8 text-center text-xs text-slate-400">
                        Belum ada siswa yang scan hari ini.
                    </div>
                @else
                    <div class="divide-y divide-slate-100 max-h-[420px] overflow-y-auto">
                        @foreach($this->recentScans as $rec)
                            @php
                                $pill = match($rec->status) {
                                    'hadir' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'terlambat' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-slate-50 text-slate-600 border-slate-200',
                                };
                            @endphp
                            <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50/70">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $rec->student?->full_name ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-400">
                                        {{ $rec->schoolClass?->name ?? '-' }} &bull; Masuk: {{ $rec->check_in_time ? substr((string) $rec->check_in_time, 0, 5) : '-' }}
                                        @if($rec->check_out_time)
                                            &bull; Pulang: {{ substr((string) $rec->check_out_time, 0, 5) }}
                                        @endif
                                    </p>
                                </div>
                                <span class="shadcn-badge shrink-0 {{ $pill }}">{{ $rec->status_label }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@once
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        function playBeep(tone) {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.frequency.value = tone === 'success' ? 880 : (tone === 'warning' ? 520 : 240);
                osc.type = tone === 'error' ? 'sawtooth' : 'sine';
                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.18);
                osc.start();
                osc.stop(ctx.currentTime + 0.18);
            } catch (e) {}
        }

        document.addEventListener('livewire:init', () => {
            Livewire.on('qr-scan-feedback', (event) => {
                const tone = event.tone || (Array.isArray(event) ? event[0]?.tone : 'success');
                playBeep(tone);
            });
        });

        function qrScannerComponent($wire) {
            return {
                scanning: false,
                cameraError: '',
                scanner: null,
                lastCode: null,
                lastTime: 0,

                async startCamera() {
                    this.cameraError = '';
                    if (typeof Html5Qrcode === 'undefined') {
                        this.cameraError = 'Library kamera QR gagal dimuat. Pastikan koneksi internet aktif.';
                        return;
                    }
                    try {
                        this.scanner = new Html5Qrcode('qr-reader-region');
                        this.scanning = true;
                        await this.scanner.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: { width: 230, height: 230 } },
                            (decodedText) => {
                                const now = Date.now();
                                if (decodedText === this.lastCode && (now - this.lastTime) < 3000) {
                                    return;
                                }
                                this.lastCode = decodedText;
                                this.lastTime = now;
                                $wire.processScan(decodedText);
                            },
                            () => {}
                        );
                    } catch (err) {
                        this.scanning = false;
                        this.cameraError = 'Tidak dapat mengakses kamera: ' + (err?.message || err);
                    }
                },

                async stopCamera() {
                    if (this.scanner) {
                        try {
                            await this.scanner.stop();
                            await this.scanner.clear();
                        } catch (e) {}
                        this.scanner = null;
                    }
                    this.scanning = false;
                }
            };
        }
    </script>
@endonce
