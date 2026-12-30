<div class="space-y-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Kenaikan Kelas &amp; Kelulusan</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pindahkan siswa secara aman dengan proteksi anti-tabrakan kelas dan riwayat absensi yang tetap utuh.</p>
        </div>

        <div class="rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2 text-xs text-amber-900">
            <strong>Urutan Disarankan:</strong> Kelas IX (Lulus) &rarr; Kelas VIII ke IX &rarr; Kelas VII ke VIII
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex flex-wrap items-center justify-between gap-3">
            <span>{{ $flashMessage }}</span>
            <div class="flex items-center gap-2">
                @if(! empty($lastBatchSnapshot))
                    <button type="button"
                            wire:click="rollbackLastBatch"
                            wire:confirm="Batalkan proses terakhir ({{ $lastBatchLabel }}) dan kembalikan siswa ke kelas semula?"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-amber-300 bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-900 hover:bg-amber-200">
                        Batalkan Proses Terakhir (Undo)
                    </button>
                @endif
                <button type="button" wire:click="$set('flashMessage', null)" class="font-bold text-emerald-700 px-1">&times;</button>
            </div>
        </div>
    @endif

    {{-- Configuration Card --}}
    <div class="shadcn-card p-6 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">1. Kelas Asal</label>
                <select wire:model.live="sourceClassId" class="shadcn-select">
                    <option value="">-- Pilih Kelas Asal --</option>
                    @foreach($this->classesList as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">2. Jenis Aksi</label>
                <select wire:model.live="actionType" class="shadcn-select">
                    <option value="promote">Naik Kelas</option>
                    <option value="retain">Tinggal Kelas</option>
                    <option value="graduate">Lulus / Alumni</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">3. Kelas Tujuan</label>
                <select wire:model.live="targetClassId" @disabled($actionType !== 'promote') class="shadcn-select">
                    <option value="">-- Pilih Kelas Tujuan --</option>
                    @foreach($this->classesList as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
                @error('targetClassId')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tahun Ajaran Baru</label>
                <select wire:model.live="toAcademicYearId" class="shadcn-select">
                    <option value="">-- Opsional --</option>
                    @foreach($this->academicYearsList as $ay)
                        <option value="{{ $ay->id }}">{{ $ay->label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Layer 2: Target Class Collision Guard Banner --}}
        @if($actionType === 'promote' && $this->targetClassOccupiedCount > 0)
            <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-xs text-amber-950 space-y-2.5">
                <div class="font-semibold">
                    Peringatan: Kelas tujuan masih memiliki {{ $this->targetClassOccupiedCount }} siswa lama yang belum diproses.
                </div>
                <p class="text-amber-900">
                    Agar data siswa tidak tercampur, disarankan memproses kelas yang lebih tinggi terlebih dahulu (<strong>IX &rarr; VIII &rarr; VII</strong>).
                    Siswa yang baru pindah akan otomatis <strong>dikunci</strong> agar tidak ikut tercentang saat Pilih Semua di kelas tujuan.
                </p>
                <label class="inline-flex items-center gap-2 font-semibold text-amber-950 cursor-pointer">
                    <input type="checkbox" wire:model.live="confirmTargetOccupied" class="rounded border-amber-400 text-emerald-700 focus:ring-emerald-600">
                    <span>Saya paham, tetap pindahkan ke kelas tujuan ini</span>
                </label>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end pt-2 border-t border-slate-100">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan (Opsional)</label>
                <input type="text" wire:model="note" placeholder="Contoh: Rapat Kenaikan Kelas TA 2026/2027" class="shadcn-input" />
            </div>
            <div class="flex items-center justify-end gap-2">
                <button type="button" wire:click="selectAllInSourceClass" class="shadcn-btn-outline h-10 text-xs">
                    Pilih Semua (Belum Naik)
                </button>
                <button type="button" wire:click="clearSelection" class="shadcn-btn-secondary h-10 text-xs">
                    Kosongkan
                </button>
            </div>
        </div>
    </div>

    {{-- Students Selection Table --}}
    @php
        $lockedIds = $this->alreadyProcessedStudentIds;
        $lockedCount = count($lockedIds);
        $eligibleCount = max(0, $this->sourceStudents->count() - $lockedCount);
    @endphp
    <div class="shadcn-card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-semibold text-slate-900">Daftar Siswa Kelas Asal</h3>
                <p class="text-xs text-slate-500">
                    Terpilih: <strong class="text-emerald-700">{{ count($selectedStudents) }}</strong> dari {{ $eligibleCount }} siswa yang belum diproses
                    @if($lockedCount > 0)
                        <span class="ml-2 inline-flex items-center rounded-md bg-amber-50 border border-amber-200 px-2 py-0.5 text-[11px] font-semibold text-amber-800">
                            {{ $lockedCount }} siswa baru naik (dikunci otomatis)
                        </span>
                    @endif
                </p>
            </div>
            @error('selectedStudents')
                <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        @if($this->sourceStudents->isEmpty())
            <div class="p-12 text-center text-sm text-slate-400">
                Tidak ada siswa aktif di kelas asal yang dipilih.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50/70 text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3 w-12">Pilih</th>
                            <th class="px-4 py-3">NIS</th>
                            <th class="px-4 py-3">Nama Siswa</th>
                            <th class="px-4 py-3">Kelas Saat Ini</th>
                            <th class="px-4 py-3">Status Kenaikan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($this->paginatedSourceStudents as $student)
                            @php $isLocked = in_array((int) $student->id, $lockedIds, true); @endphp
                            <tr class="{{ $isLocked ? 'bg-amber-50/40' : 'hover:bg-slate-50/70' }}">
                                <td class="px-6 py-3">
                                    <input type="checkbox"
                                           value="{{ $student->id }}"
                                           wire:model.live="selectedStudents"
                                           @disabled($isLocked)
                                           class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600 disabled:opacity-40 disabled:cursor-not-allowed" />
                                </td>
                                <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $student->nis }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-800">{{ $student->full_name }}</td>
                                <td class="px-4 py-3">
                                    <span class="shadcn-badge border-slate-200 bg-slate-50 text-slate-700">{{ $student->classes?->name ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($isLocked)
                                        <span class="shadcn-badge border-amber-200 bg-amber-50 text-amber-800">Sudah Naik (Dikunci)</span>
                                    @else
                                        <span class="shadcn-badge border-emerald-200 bg-emerald-50 text-emerald-700">Siap Diproses</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($this->paginatedSourceStudents->hasPages())
                <div class="px-6 py-3 border-t border-slate-100 bg-white">
                    {{ $this->paginatedSourceStudents->links() }}
                </div>
            @endif

            <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-slate-500">
                    Riwayat absensi lama siswa <strong>tidak akan berubah</strong> meskipun kelas diperbarui.
                </p>
                <button type="button"
                        wire:click="processPromotion"
                        wire:confirm="Proses {{ count($selectedStudents) }} siswa terpilih sekarang?"
                        @disabled(count($selectedStudents) === 0)
                        class="shadcn-btn-primary disabled:opacity-50">
                    Proses {{ count($selectedStudents) }} Siswa Sekarang
                </button>
            </div>
        @endif
    </div>
</div>
