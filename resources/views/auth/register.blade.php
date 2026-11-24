@extends('layouts.master')

@section('title', 'Pendaftaran Akun Kontributor')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-surface border border-hairline p-6 sm:p-8">
        <div class="text-center pb-6 mb-6 border-b border-hairline">
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Registrasi Kontributor
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Daftar Akun Baru
            </h1>
            <p class="font-sans text-xs text-slate mt-2 leading-relaxed">
                Daftar untuk mulai menulis artikel berita, ikut diskusi komentar, dan menjadi kontributor terverifikasi.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs font-sans">
                <span class="font-bold block mb-1">Mohon perbaiki data pendaftaran:</span>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                    Nama Lengkap *
                </label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="editorial-input @error('name') border-red-500 @enderror" placeholder="Nama Lengkap Anda">
                @error('name')
                    <p class="font-sans text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                    Alamat Surel *
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="editorial-input @error('email') border-red-500 @enderror" placeholder="nama@domain.com">
                @error('email')
                    <p class="font-sans text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Kata Sandi *
                    </label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="editorial-input @error('password') border-red-500 @enderror" placeholder="Min. 8 karakter">
                    @error('password')
                        <p class="font-sans text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password-confirm" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Ulangi Sandi *
                    </label>
                    <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="editorial-input" placeholder="Ulangi kata sandi">
                </div>
            </div>

            <!-- Optional Profile Details for Authors -->
            <div class="pt-2 border-t border-hairline">
                <span class="font-mono text-[11px] uppercase tracking-wider text-zinc block mb-2 font-semibold">
                    Informasi Profil (Dapat Diisi Nanti)
                </span>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                    <div>
                        <label for="age" class="block font-mono text-[11px] text-zinc mb-1">Usia</label>
                        <input id="age" type="number" name="age" value="{{ old('age') }}" min="12" max="120"
                               class="editorial-input text-xs" placeholder="contoh: 24">
                    </div>
                    <div>
                        <label for="address" class="block font-mono text-[11px] text-zinc mb-1">Domisili / Kota</label>
                        <input id="address" type="text" name="address" value="{{ old('address') }}"
                               class="editorial-input text-xs" placeholder="contoh: Jakarta">
                    </div>
                </div>

                <div>
                    <label for="bio" class="block font-mono text-[11px] text-zinc mb-1">Biografi Singkat Penulis</label>
                    <textarea id="bio" name="bio" rows="2"
                              class="editorial-textarea text-xs" placeholder="Latar belakang atau fokus ketertarikan Anda...">{{ old('bio') }}</textarea>
                </div>
            </div>

            <div class="pt-3">
                <button type="submit" class="editorial-btn editorial-btn-primary w-full">
                    Selesaikan Pendaftaran
                </button>
            </div>
        </form>

        <div class="mt-6 pt-6 border-t border-hairline text-center text-xs font-sans text-slate">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="text-vermilion font-semibold hover:underline">
                Masuk di Sini
            </a>
        </div>
    </div>
</div>
@endsection
