<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200/80 px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-[#046c38] mb-1.5">Konfigurasi Sistem</span>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">{{ $config['title'] }}</h2>
        </div>
        <div class="inline-flex flex-wrap items-center gap-1 rounded-xl bg-white border border-slate-200/80 p-1 text-xs shadow-xs">
            @foreach(['general' => 'Umum', 'about' => 'Tentang Kami', 'contact' => 'Kontak Kami', 'attendance' => 'Absensi & WA'] as $secKey => $secLabel)
                <a href="{{ route('admin.settings', ['section' => $secKey]) }}" wire:navigate
                   class="px-3.5 py-1.5 rounded-lg font-semibold transition {{ $section === $secKey ? 'bg-[#046c38] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    {{ $secLabel }}
                </a>
            @endforeach
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
            <span>{{ $flashMessage }}</span>
            <button type="button" wire:click="$set('flashMessage', null)" class="font-bold text-emerald-600">&times;</button>
        </div>
    @endif

    <form wire:submit="save" class="shadcn-card p-6 space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($config['fields'] as $field)
                @php
                    $key = $field['key'];
                    $type = $field['type'];
                    $span = ! empty($field['full']) ? 'md:col-span-2' : '';
                @endphp
                <div class="{{ $span }}">
                    <label class="block text-xs font-medium text-zinc-700 mb-1.5">{{ $field['label'] }}</label>
                    @if($type === 'textarea')
                        <textarea wire:model="values.{{ $key }}" rows="3" class="w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900"></textarea>
                    @elseif($type === 'select')
                        <select wire:model="values.{{ $key }}" class="shadcn-select">
                            @foreach($field['options'] as $optVal => $optLabel)
                                <option value="{{ $optVal }}">{{ $optLabel }}</option>
                            @endforeach
                        </select>
                    @elseif($type === 'image')
                        <input type="file" wire:model="uploads.{{ $key }}" accept="image/*" class="block w-full text-xs text-zinc-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-zinc-200 file:text-xs file:font-medium file:bg-zinc-50 file:text-zinc-700" />
                        @if(! empty($values[$key]))
                            <img src="{{ asset('storage/' . $values[$key]) }}" alt="" class="mt-2 h-16 rounded-md border border-zinc-200 object-cover">
                        @endif
                    @else
                        <input type="{{ $type }}"
                               wire:model="values.{{ $key }}"
                               @if(isset($field['min'])) min="{{ $field['min'] }}" @endif
                               @if(isset($field['max'])) max="{{ $field['max'] }}" @endif
                               class="shadcn-input" />
                    @endif
                </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-zinc-200 flex justify-end">
            <button type="submit" class="shadcn-btn-primary" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">Simpan Pengaturan</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
