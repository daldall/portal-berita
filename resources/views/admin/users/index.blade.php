@extends('layouts.admin')

@section('title', 'Hak Akses & Pengguna')

@section('content')
<div>
    <div class="pb-6 mb-6 border-b-2 border-ink">
        <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
            Administrasi Pengguna
        </span>
        <h1 class="font-serif text-3xl font-bold text-ink">
            Hak Akses & Peran Pengguna
        </h1>
    </div>

    <div class="overflow-x-auto border border-hairline">
        <table class="w-full text-left font-sans text-sm">
            <thead class="bg-canvas border-b border-hairline font-mono text-xs uppercase tracking-wider text-zinc">
                <tr>
                    <th class="py-3 px-4">Nama Pengguna</th>
                    <th class="py-3 px-4">Alamat Surel</th>
                    <th class="py-3 px-4">Peran Saat Ini</th>
                    <th class="py-3 px-4">Ubah Peran</th>
                    <th class="py-3 px-4 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse($users as $u)
                    <tr class="hover:bg-canvas/50">
                        <td class="py-3 px-4 font-bold text-ink">
                            {{ $u->name }}
                            @if($u->id === auth()->id())
                                <span class="font-mono text-[10px] text-vermilion font-semibold uppercase block">(Akun Anda)</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-zinc">
                            {{ $u->email }}
                        </td>
                        <td class="py-3 px-4 font-mono text-xs uppercase font-semibold">
                            @if($u->role === 'admin')
                                <span class="text-rose-700">Administrator</span>
                            @elseif($u->role === 'editor')
                                <span class="text-blue-700">Editor Redaksi</span>
                            @else
                                <span class="text-zinc-600">Anggota</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <form method="POST" action="{{ route('admin.users.role', $u->id) }}" class="flex items-center space-x-2">
                                @csrf
                                @method('PUT')
                                <label for="role-{{ $u->id }}" class="sr-only">Pilih peran pengguna</label>
                                <select id="role-{{ $u->id }}" name="role" class="editorial-select text-xs py-1 px-2 w-32" {{ $u->id === auth()->id() ? 'disabled' : '' }}>
                                    <option value="member" {{ $u->role === 'member' ? 'selected' : '' }}>Member</option>
                                    <option value="editor" {{ $u->role === 'editor' ? 'selected' : '' }}>Editor</option>
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                @if($u->id !== auth()->id())
                                    <button type="submit" class="editorial-btn editorial-btn-secondary text-[11px] py-1 px-2.5">
                                        Perbarui
                                    </button>
                                @endif
                            </form>
                        </td>
                        <td class="py-3 px-4 text-right">
                            @if($u->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pengguna ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-mono text-xs text-red-600 hover:text-red-800 font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <span class="font-mono text-xs text-zinc">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center font-mono text-xs text-zinc">
                            Tidak ada pengguna ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
