@extends('layouts.admin')

@section('title', 'Manajemen Tagar Topik')

@section('content')
<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 mb-6 border-b-2 border-ink gap-4">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Klasifikasi Naskah & Metadata
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Tagar Topik Berita
            </h1>
        </div>

        <div class="font-mono text-xs text-zinc">
            Total Tagar: <span class="font-bold text-ink text-sm">{{ \App\Models\Tag::count() }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-mono">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-xs font-mono" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Add Tag Form -->
        <div class="bg-canvas p-5 border border-hairline h-fit">
            <h2 class="font-serif text-lg font-bold text-ink mb-3 pb-2 border-b border-hairline">
                Tambah Tagar Baru
            </h2>

            <form method="POST" action="{{ route('admin.tags.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Nama Tagar *
                    </label>
                    <input id="name" type="text" name="name" required placeholder="contoh: Kecerdasan Buatan"
                           class="editorial-input text-sm">
                </div>

                <button type="submit" class="editorial-btn editorial-btn-primary w-full text-xs">
                    + Simpan Tagar Baru
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-hairline">
                <span class="font-mono text-[11px] text-zinc uppercase tracking-wider block mb-2 font-semibold">
                    Cari Tagar
                </span>
                <form method="GET" action="{{ route('admin.tags.index') }}" class="flex items-center gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau slug..."
                           class="editorial-input text-xs">
                    <button type="submit" class="editorial-btn editorial-btn-secondary text-xs px-3">
                        Cari
                    </button>
                    @if(request('q'))
                        <a href="{{ route('admin.tags.index') }}" class="font-mono text-xs text-vermilion hover:underline">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Right: Tag List -->
        <div class="lg:col-span-2">
            <div class="overflow-x-auto border border-hairline bg-surface">
                <table class="w-full text-left font-sans text-sm">
                    <thead class="bg-canvas border-b border-hairline font-mono text-xs uppercase tracking-wider text-zinc">
                        <tr>
                            <th class="py-3 px-4">Nama Tagar</th>
                            <th class="py-3 px-4">Slug URL</th>
                            <th class="py-3 px-4 text-center">Jumlah Artikel</th>
                            <th class="py-3 px-4 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @forelse($tags as $t)
                            <tr class="hover:bg-canvas/50 transition-colors">
                                <td class="py-3 px-4 font-mono font-semibold text-ink text-xs">
                                    <a href="{{ route('tag.archive', $t->slug) }}" target="_blank" class="hover:text-vermilion">
                                        #{{ $t->name }}
                                    </a>
                                </td>
                                <td class="py-3 px-4 font-mono text-xs text-zinc">
                                    {{ $t->slug }}
                                </td>
                                <td class="py-3 px-4 font-mono text-xs text-center font-bold text-ink">
                                    {{ $t->news_count }}
                                </td>
                                <td class="py-3 px-4 text-right font-mono text-xs space-x-2">
                                    <button type="button"
                                            onclick="openEditTagModal('{{ $t->id }}', '{{ addslashes($t->name) }}', '{{ $t->slug }}')"
                                            class="text-ink hover:text-vermilion font-semibold">
                                        Sunting
                                    </button>
                                    <form action="{{ route('admin.tags.destroy', $t->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus tagar #{{ $t->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center font-mono text-xs text-zinc">
                                    Tidak ada tagar ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $tags->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Simple Edit Tag Modal -->
<div id="edit-tag-modal" class="fixed inset-0 bg-ink/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface border-2 border-ink max-w-md w-full p-6 shadow-none">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-hairline">
            <h3 class="font-serif text-lg font-bold text-ink">Sunting Tagar</h3>
            <button type="button" onclick="closeEditTagModal()" class="text-zinc hover:text-ink font-mono text-xs">Tutup</button>
        </div>

        <form id="edit-tag-form" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_tag_name" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                    Nama Tagar *
                </label>
                <input id="edit_tag_name" type="text" name="name" required class="editorial-input text-sm">
            </div>

            <div>
                <label for="edit_tag_slug" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                    Slug URL
                </label>
                <input id="edit_tag_slug" type="text" name="slug" class="editorial-input font-mono text-xs">
            </div>

            <div class="pt-2 flex items-center space-x-3">
                <button type="submit" class="editorial-btn editorial-btn-primary text-xs">
                    Simpan Perubahan
                </button>
                <button type="button" onclick="closeEditTagModal()" class="editorial-btn editorial-btn-secondary text-xs">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditTagModal(id, name, slug) {
        const modal = document.getElementById('edit-tag-modal');
        const form = document.getElementById('edit-tag-form');
        form.action = '/admin/tags/' + id;
        document.getElementById('edit_tag_name').value = name;
        document.getElementById('edit_tag_slug').value = slug;
        modal.classList.remove('hidden');
    }

    function closeEditTagModal() {
        document.getElementById('edit-tag-modal').classList.add('hidden');
    }
</script>
@endsection
