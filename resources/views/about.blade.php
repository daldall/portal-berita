@extends('layouts.master')

@section('title', 'Tentang Kami')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <header class="border-b-2 border-ink pb-6 mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
            Informasi Resmi
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-ink tracking-tight">
            Tentang Tech Broadsheet
        </h1>
    </header>

    <article class="article-prose bg-surface p-6 sm:p-10 border border-hairline">
        <h2>Misi Jurnalistik Kami</h2>
        <p>Tech Broadsheet didirikan sebagai ruang publikasi jurnalisme teknologi independen yang mengedepankan akurasi fakta, kedalaman teknis, dan verifikasi menyeluruh. Kami meliput perkembangan kecerdasan buatan, rekayasa perangkat lunak, sistem terbuka, dan semikonduktor tanpa retorika sensasional.</p>

        <h2>Standar Redaksi & Kredibilitas</h2>
        <p>Setiap naskah yang diterbitkan melalui proses peninjauan fakta oleh tim redaksi kami. Penulis kami memiliki latar belakang praktisi dalam rekayasa perangkat lunak dan jurnalisme komputasi. Kami menolak publikasi berbayar tanpa penandaan eksplisit dan menjaga independensi penilaian produk secara utuh.</p>
    </article>
</div>
@endsection
