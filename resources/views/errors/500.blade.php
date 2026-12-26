@extends('layouts.app')
@section('title', '500 — Gangguan Server — EventRuangCoding')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-16">
    <div class="bg-paper border-2 border-ink shadow-hard-lg p-8 text-center space-y-4">
        <span class="font-mono text-xs font-bold uppercase px-2.5 py-1 bg-ink text-volt border-2 border-ink">ERROR // 500</span>
        <h1 class="font-display text-5xl sm:text-6xl uppercase leading-none">GANGGUAN SERVER</h1>
        <p class="text-sm text-ink/80">Terjadi kesalahan di server. Silakan muat ulang halaman beberapa saat lagi atau hubungi penyelenggara event.</p>
        <a href="{{ route('home') }}" class="inline-block px-5 py-2.5 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold">Kembali ke Beranda</a>
    </div>
</div>
@endsection
