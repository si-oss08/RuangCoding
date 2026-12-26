@extends('layouts.app')
@section('title', '404 — Halaman Tidak Ditemukan — EventRuangCoding')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-16">
    <div class="bg-paper border-2 border-ink shadow-hard-lg p-8 text-center space-y-4">
        <span class="font-mono text-xs font-bold uppercase px-2.5 py-1 bg-ink text-volt border-2 border-ink">ERROR // 404</span>
        <h1 class="font-display text-5xl sm:text-6xl uppercase leading-none">TIDAK DITEMUKAN</h1>
        <p class="text-sm text-ink/80">Halaman atau data yang Anda cari tidak tersedia. Periksa kembali tautan atau kembali ke beranda.</p>
        <a href="{{ route('home') }}" class="inline-block px-5 py-2.5 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold">Kembali ke Beranda</a>
    </div>
</div>
@endsection
