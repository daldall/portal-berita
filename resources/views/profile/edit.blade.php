@extends('layouts.master')

@section('title', 'Sunting Profil & Biodata Penulis')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="pb-6 mb-6 border-b-2 border-ink">
        <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
            Kredibilitas E-E-A-T
        </span>
        <h1 class="font-serif text-3xl font-bold text-ink">
            Profil & Biodata Penulis
        </h1>
        <p class="font-sans text-xs text-slate mt-1">
            Biodata dan foto Anda akan tampil di setiap artikel berita yang Anda terbitkan untuk membangun otoritas dan kepatuhan standar E-E-A-T Google.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-sans">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update', $profile->id) }}" enctype="multipart/form-data" class="bg-surface border border-hairline p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Nama Tampilan Publik *
            </label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="editorial-input font-bold">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="age" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                    Usia (Tahun) *
                </label>
                <input id="age" type="number" name="age" value="{{ old('age', $profile->age) }}" required min="15" max="120"
                       class="editorial-input">
            </div>

            <div>
                <label for="address" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                    Lokasi / Domisili *
                </label>
                <input id="address" type="text" name="address" value="{{ old('address', $profile->address) }}" required
                       class="editorial-input" placeholder="contoh: Jakarta, Indonesia">
            </div>
        </div>

        <div>
            <label for="profession" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Jabatan / Peran Penulis *
            </label>
            <input id="profession" type="text" name="profession" value="{{ old('profession', $profile->profession ?? 'Jurnalis Teknologi') }}" required
                   class="editorial-input" placeholder="contoh: Jurnalis AI & Infrastruktur">
        </div>

        <div>
            <label for="bio" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Biografi Singkat Penulis *
            </label>
            <textarea id="bio" name="bio" rows="4" required
                      class="editorial-textarea text-sm leading-relaxed" placeholder="Latar belakang keahlian, pengalaman riset komputasi, atau fokus jurnalistik...">{{ old('bio', $profile->bio) }}</textarea>
        </div>

        <div>
            <span class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-2">
                Foto Profil Penulis
            </span>
            <div class="flex items-center space-x-4 mb-3">
                <img src="{{ asset('uploads/profile/' . ($profile->photo_profile ?: 'default.png')) }}"
                     alt="{{ $user->name }}"
                     width="64"
                     height="64"
                     class="w-16 h-16 rounded-none border border-hairline object-cover bg-slate-200">
                <div class="text-xs font-mono text-zinc">
                    Foto saat ini ditampilkan di byline artikel.
                </div>
            </div>
            <label for="photo_profile" class="block font-mono text-xs text-zinc mb-1">
                Ganti Foto Profil (JPG/PNG dikonversi otomatis ke WebP)
            </label>
            <input id="photo_profile" type="file" name="photo_profile" accept="image/*"
                   class="editorial-input text-xs file:mr-3 file:py-1 file:px-2.5 file:border-0 file:bg-ink file:text-white file:font-mono file:text-xs">
        </div>

        <div class="pt-4 border-t border-hairline flex items-center space-x-3">
            <button type="submit" class="editorial-btn editorial-btn-primary">
                Simpan Pembaruan Profil
            </button>
            @if(auth()->user()->isEditor())
                <a href="{{ route('admin.dashboard') }}" class="editorial-btn editorial-btn-secondary">
                    Kembali ke Dashboard
                </a>
            @endif
        </div>
    </form>
</div>
@endsection
