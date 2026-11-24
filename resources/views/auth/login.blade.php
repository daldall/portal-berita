@extends('layouts.master')

@section('title', 'Masuk ke Meja Redaksi')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-surface border border-hairline p-8">
        <div class="text-center pb-6 mb-6 border-b border-hairline">
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Autentikasi Redaksi
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Masuk ke Akun
            </h1>
            <p class="font-sans text-xs text-slate mt-2">
                Gunakan kredensial terdaftar untuk mengakses meja redaksi.
            </p>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-sans">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                    Alamat Surel
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="editorial-input @error('email') border-red-500 @enderror" placeholder="nama@portalberita.com">
                @error('email')
                    <p class="font-sans text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold">
                        Kata Sandi
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-mono text-[11px] text-zinc hover:text-ink">
                            Lupa sandi?
                        </a>
                    @endif
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="editorial-input @error('password') border-red-500 @enderror" placeholder="••••••••">
                @error('password')
                    <p class="font-sans text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center py-1">
                <input id="remember" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                       class="w-4 h-4 text-ink border-hairline rounded-none focus:ring-ink">
                <label for="remember" class="ml-2 font-sans text-xs text-slate">
                    Ingat sesi masuk di peramban ini
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" class="editorial-btn editorial-btn-primary w-full">
                    Masuk ke Meja Redaksi
                </button>
            </div>
        </form>

        <div class="mt-6 pt-6 border-t border-hairline text-center text-xs font-sans text-slate">
            Belum memiliki akun kontributor?
            <a href="{{ route('register') }}" class="text-vermilion font-semibold hover:underline">
                Daftar Akun Baru
            </a>
        </div>
    </div>
</div>
@endsection
