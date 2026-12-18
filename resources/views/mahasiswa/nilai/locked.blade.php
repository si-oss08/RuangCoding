@extends('layouts.app')
@section('title', 'Daftar Nilai — RUANG NGODING')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-paper border-2 border-ink shadow-hard p-10 text-center space-y-2">
        <h1 class="font-display text-2xl uppercase">Nilai belum dipublikasikan oleh dosen.</h1>
        <p class="text-xs text-ink/75">Nilai pribadi dan daftar nilai Kelas {{ $kelas?->name ?? '' }} akan tampil setelah dosen memublikasikan nilai.</p>
        <a href="{{ route('mahasiswa.dashboard') }}" class="inline-block mt-2 text-xs font-mono underline">Kembali ke dashboard</a>
    </div>
</div>
@endsection
