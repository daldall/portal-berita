@extends('layouts.admin')

@section('title', 'Manajemen Slot Iklan Banner')

@section('content')
<div>
    <div class="pb-6 mb-6 border-b-2 border-ink">
        <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
            Monetisasi Mandiri
        </span>
        <h1 class="font-serif text-3xl font-bold text-ink">
            Manajemen Slot Iklan
        </h1>
        <p class="font-sans text-xs text-slate mt-1 max-w-2xl leading-relaxed">
            Pasang atau ubah skrip iklan (Google AdSense, banner sponsor) secara langsung dari dashboard tanpa menyentuh kode aplikasi. Kontainer dirancang anti pergeseran tata letak (Zero CLS).
        </p>
    </div>

    <div class="space-y-8">
        @foreach($adSlots as $slot)
            <div class="p-6 bg-surface border border-hairline">
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-hairline">
                    <div>
                        <span class="font-mono text-xs uppercase font-bold text-vermilion">
                            Slot: {{ $slot->slot_key }}
                        </span>
                        <h2 class="font-serif text-xl font-bold text-ink">
                            {{ $slot->name }}
                        </h2>
                    </div>

                    <span class="font-mono text-xs px-2.5 py-1 {{ $slot->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-zinc-100 text-zinc-600' }}">
                        {{ $slot->is_active ? 'AKTIF' : 'NONAKTIF' }}
                    </span>
                </div>

                <form method="POST" action="{{ route('admin.ad-slots.update', $slot->id) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="code-{{ $slot->id }}" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                            Kode Iklan HTML / JavaScript AdSense
                        </label>
                        <textarea id="code-{{ $slot->id }}" name="code" rows="4"
                                  class="editorial-textarea font-mono text-xs" placeholder="Tempelkan tag <ins class='adsbygoogle' ...></ins> atau banner HTML kustom...">{{ old('code', $slot->code) }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center font-sans text-xs text-ink cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slot->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 text-ink border-hairline rounded-none mr-2">
                            <span>Aktifkan penayangan pada slot ini</span>
                        </label>

                        <button type="submit" class="editorial-btn editorial-btn-primary text-xs">
                            Simpan Pengaturan Slot
                        </button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
