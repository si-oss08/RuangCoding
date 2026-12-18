@extends('layouts.app')
@section('title', 'Dashboard Mahasiswa — RUANG NGODING')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-10 space-y-5">
    <div class="bg-paper border-2 border-ink shadow-hard p-6">
        <span class="font-mono text-[11px] font-bold px-2 py-0.5 bg-volt border border-ink">MAHASISWA</span>
        <h1 class="font-display text-3xl uppercase mt-1">{{ auth()->user()->name }}</h1>
        <p class="font-mono text-xs text-ink/75 mt-1">NPM: {{ auth()->user()->npm }} • Kelas {{ $kelas?->name ?? '-' }}</p>
    </div>
    <div class="bg-ink text-paper border-2 border-ink shadow-hard p-6 text-center space-y-3">
        <p class="font-mono text-xs uppercase text-volt">// MENUNGGU UJIAN</p>
        <h2 class="font-display text-3xl uppercase">Belum ada sesi ujian untuk kelasmu.</h2>
        <p class="text-sm text-stone-300">Silakan tunggu arahan dosen. Halaman ini akan diperbarui saat dosen membuka ujian (muat ulang halaman).</p>
        <a href="{{ route('mahasiswa.dashboard') }}" class="inline-block px-4 py-2 bg-volt text-ink border-2 border-volt text-xs font-bold">Refresh Status</a>
    </div>
    <div class="text-center"><a href="{{ route('mahasiswa.nilai.index') }}" class="text-xs font-mono underline">Lihat Daftar Nilai Kelas →</a></div>
</div>
@endsection
