<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200/80 px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-[#046c38] mb-1.5">{{ $config['group'] }}</span>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">{{ $config['label'] }}</h2>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <div class="relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari {{ strtolower($config['label']) }}..." class="shadcn-input w-60 pl-9" />
            </div>
            @if($resource === 'students')
                <button type="button" wire:click="openImportModal" class="shadcn-btn-gold">
                    Import Excel &amp; QR
                </button>
            @endif
            <button type="button" wire:click="openCreate" class="shadcn-btn-primary">
                + Tambah {{ $config['singular'] }}
            </button>
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
            <span>{{ $flashMessage }}</span>
            <button type="button" wire:click="$set('flashMessage', null)" class="font-bold text-emerald-600">&times;</button>
        </div>
    @endif

    <div class="shadcn-card overflow-hidden">
        @if($records->isEmpty())
            <div class="p-12 text-center text-sm text-zinc-500">
                Belum ada data {{ strtolower($config['label']) }}. Klik tombol <strong>+ Tambah</strong> untuk membuat data baru.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200/80">
                        <tr>
                            @foreach($config['columns'] as $col)
                                <th class="px-5 py-3.5 font-semibold">{{ $col['label'] }}</th>
                            @endforeach
                            @if($resource === 'teachers')
                                <th class="px-5 py-3.5 font-semibold">Akun Login</th>
                            @endif
                            <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($records as $record)
                            <tr class="hover:bg-emerald-50/30 transition-colors">
                                @foreach($config['columns'] as $col)
                                    @php
                                        $val = data_get($record, $col['key']);
                                        $colType = $col['type'] ?? 'text';
                                    @endphp
                                    <td class="px-4 py-3">
                                        @if($colType === 'image')
                                            @if($val)
                                                <img src="{{ asset('storage/' . $val) }}" alt="" class="w-9 h-9 rounded-md object-cover border border-zinc-200">
                                            @else
                                                <div class="w-9 h-9 rounded-md bg-zinc-100 border border-zinc-200 flex items-center justify-center text-[10px] text-zinc-400">IMG</div>
                                            @endif
                                        @elseif(! empty($col['badge']))
                                            @php
                                                $strVal = (string) ($val ?? '-');
                                                $badgeColor = match(strtolower($strVal)) {
                                                    'active', 'open', 'published', 'accepted', 'approved', 'admin' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                                    'pending', 'draft', 'upcoming', 'teacher' => 'border-amber-200 bg-amber-50 text-amber-700',
                                                    'inactive', 'closed', 'rejected', 'retired' => 'border-rose-200 bg-rose-50 text-rose-700',
                                                    default => 'border-zinc-200 bg-zinc-50 text-zinc-700',
                                                };
                                            @endphp
                                            <span class="shadcn-badge {{ $badgeColor }}">{{ $strVal }}</span>
                                        @else
                                            @php
                                                $cleanText = strip_tags((string) ($val ?? '-'));
                                                if (! empty($col['limit'])) {
                                                    $cleanText = \Illuminate\Support\Str::limit($cleanText, $col['limit']);
                                                }
                                            @endphp
                                            <span class="text-zinc-800">{{ $cleanText }}</span>
                                        @endif
                                    </td>
                                @endforeach

                                @if($resource === 'teachers')
                                    <td class="px-4 py-3">
                                        <span class="shadcn-badge {{ $record->user_id ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-blue-200 bg-blue-50 text-blue-700' }}">
                                            {{ $record->user_id ? 'Terhubung' : 'Auto-Login Siap' }}
                                        </span>
                                    </td>
                                @endif

                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                    @if($resource === 'students')
                                        <a href="{{ route('attendance.students.show', $record->id) }}" wire:navigate class="shadcn-btn-secondary h-8 px-2.5 text-xs">
                                            Detail & Heatmap
                                        </a>
                                    @endif
                                    @if($resource === 'teachers')
                                        <button type="button" wire:click="syncTeacherAccount({{ $record->id }})" class="shadcn-btn-secondary h-8 px-2.5 text-xs">
                                            Sinkron / Reset Pwd
                                        </button>
                                    @endif
                                    <button type="button" wire:click="openEdit({{ $record->id }})" class="shadcn-btn-outline h-8 px-2.5 text-xs">
                                        Edit
                                    </button>
                                    <button type="button"
                                            wire:click="deleteRecord({{ $record->id }})"
                                            wire:confirm="Yakin ingin menghapus data ini?"
                                            class="shadcn-btn-outline h-8 px-2.5 text-xs text-rose-600 hover:bg-rose-50 hover:border-rose-200">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($records->hasPages())
                <div class="px-5 py-3 border-t border-zinc-200 bg-zinc-50/50">
                    {{ $records->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- shadcn Dialog Modal for Create / Edit --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/45 backdrop-blur-xs overflow-y-auto">
            <div class="shadcn-card w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden bg-white shadow-2xl">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-base font-bold text-slate-900">
                        {{ $editingId ? 'Edit ' . $config['singular'] : 'Tambah ' . $config['singular'] }}
                    </h3>
                    <button type="button" wire:click="$set('showModal', false)" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-900 hover:bg-slate-200/60 text-lg leading-none transition">&times;</button>
                </div>

                <form wire:submit="save" class="flex-1 overflow-y-auto p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($config['fields'] as $field)
                            @php
                                $name = $field['name'];
                                $type = $field['type'];
                                $span = ! empty($field['full']) ? 'sm:col-span-2' : '';
                            @endphp
                            <div class="{{ $span }}">
                                <label class="block text-xs font-medium text-zinc-700 mb-1">
                                    {{ $field['label'] }}
                                    @if(! empty($field['required']))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </label>

                                @if($type === 'textarea')
                                    <textarea wire:model="form.{{ $name }}" rows="3" class="w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900"></textarea>
                                @elseif($type === 'select')
                                    <select wire:model="form.{{ $name }}" class="shadcn-select">
                                        <option value="">-- Pilih --</option>
                                        @foreach($field['options'] as $optVal => $optLabel)
                                            <option value="{{ $optVal }}">{{ $optLabel }}</option>
                                        @endforeach
                                    </select>
                                @elseif($type === 'relation')
                                    <select wire:model="form.{{ $name }}" class="shadcn-select">
                                        <option value="">-- Pilih {{ $field['label'] }} --</option>
                                        @foreach($relationOptions[$name] ?? [] as $relId => $relLabel)
                                            <option value="{{ $relId }}">{{ $relLabel }}</option>
                                        @endforeach
                                    </select>
                                @elseif($type === 'image')
                                    <input type="file" wire:model="uploads.{{ $name }}" accept="image/*" class="block w-full text-xs text-zinc-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-zinc-200 file:text-xs file:font-medium file:bg-zinc-50 file:text-zinc-700 hover:file:bg-zinc-100" />
                                    @if(! empty($form[$name]) && empty($uploads[$name]))
                                        <img src="{{ asset('storage/' . $form[$name]) }}" alt="" class="mt-2 h-16 rounded-md border border-zinc-200 object-cover">
                                    @endif
                                @else
                                    <input type="{{ $type }}" wire:model="form.{{ $name }}" class="shadcn-input" />
                                @endif

                                @error("form.{$name}")
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                                @error("uploads.{$name}")
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 pt-4 border-t border-zinc-200 flex items-center justify-end gap-2">
                        <button type="button" wire:click="$set('showModal', false)" class="shadcn-btn-outline">
                            Batal
                        </button>
                        <button type="submit" class="shadcn-btn-primary" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="save">Simpan</span>
                            <span wire:loading wire:target="save">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Import Excel Siswa + Auto Generate QR Code --}}
    @if($showImportModal && $resource === 'students')
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/45 backdrop-blur-xs overflow-y-auto">
            <div class="shadcn-card w-full max-w-xl overflow-hidden bg-white shadow-2xl">
                <div class="px-6 py-4 border-b border-zinc-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-zinc-900">Import Data Siswa dari Excel</h3>
                        <p class="text-xs text-zinc-400 mt-0.5">Mendukung format .xlsx &amp; .csv (otomatis membuat QR Code setiap siswa)</p>
                    </div>
                    <button type="button" wire:click="$set('showImportModal', false)" class="w-8 h-8 rounded-full flex items-center justify-center text-zinc-400 hover:text-zinc-900 hover:bg-zinc-100 text-lg">&times;</button>
                </div>

                <div class="p-6 space-y-5">
                    {{-- Step 1: Download Template --}}
                    <div class="rounded-2xl bg-[#F4F5F7] p-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <p class="text-xs font-bold text-zinc-900">1. Unduh Template Resmi (.xlsx)</p>
                            <p class="text-[11px] text-zinc-500">Berisi seluruh kolom database siswa (NIS, Nama, Kelas, JK, Tgl Lahir, Email, HP, Alamat, Status, QR Token).</p>
                        </div>
                        <button type="button" wire:click="downloadStudentTemplate" class="shadcn-btn-outline h-9 px-4 text-xs shrink-0">
                            Unduh Template .xlsx
                        </button>
                    </div>

                    {{-- Step 2: Upload Form --}}
                    <form wire:submit="importStudents" class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">2. Unggah File Excel (.xlsx) atau CSV</label>
                            <input type="file"
                                   wire:model="importFile"
                                   accept=".xlsx,.csv,.txt"
                                   class="block w-full text-xs text-zinc-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#18181B] file:text-white hover:file:bg-zinc-800 cursor-pointer" />
                            @error('importFile')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1.5 text-[11px] text-zinc-400">
                                Kosongkan kolom <code>qr_token</code> agar sistem membuatkan kode QR unik secara otomatis. Nama kelas baru yang belum ada akan dibuat otomatis.
                            </p>
                        </div>

                        @if($importSummary)
                            <div class="rounded-2xl bg-[#ECFCCB] border border-lime-200 p-4 space-y-2 text-xs text-[#365314]">
                                <div class="font-bold">Hasil Import Data Siswa:</div>
                                <div class="grid grid-cols-3 gap-2 text-center">
                                    <div class="rounded-xl bg-white/80 p-2">
                                        <p class="text-[10px] text-zinc-500">Siswa Baru</p>
                                        <p class="num text-base font-extrabold text-zinc-900">{{ $importSummary['created'] }}</p>
                                    </div>
                                    <div class="rounded-xl bg-white/80 p-2">
                                        <p class="text-[10px] text-zinc-500">Diperbarui</p>
                                        <p class="num text-base font-extrabold text-zinc-900">{{ $importSummary['updated'] }}</p>
                                    </div>
                                    <div class="rounded-xl bg-white/80 p-2">
                                        <p class="text-[10px] text-zinc-500">QR Dibuat</p>
                                        <p class="num text-base font-extrabold text-[#365314]">{{ $importSummary['qr_generated'] }}</p>
                                    </div>
                                </div>
                                @if(! empty($importSummary['errors']))
                                    <ul class="list-disc pl-4 text-rose-700 space-y-0.5 pt-1">
                                        @foreach($importSummary['errors'] as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                <div class="pt-1">
                                    <a href="{{ route('attendance.id-cards') }}" wire:navigate class="font-bold underline text-zinc-900">
                                        Lihat &amp; Cetak Kartu Pelajar QR &rarr;
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-zinc-100 flex items-center justify-end gap-2">
                            <button type="button" wire:click="$set('showImportModal', false)" class="shadcn-btn-outline">
                                Tutup
                            </button>
                            <button type="submit" class="shadcn-btn-primary" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="importStudents">Mulai Import &amp; Buat QR</span>
                                <span wire:loading wire:target="importStudents">Memproses...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
