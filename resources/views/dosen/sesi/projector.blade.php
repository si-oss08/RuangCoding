@extends('layouts.app')
@section('title', 'Mode Proyektor — RUANG NGODING')
@section('content')
<div class="bg-ink text-paper min-h-[70vh] flex flex-col justify-between p-6 sm:p-10"
     data-poll-url="{{ route('dosen.sesi.status', $session) }}" data-on-close="reload">
    <div class="flex items-center justify-between gap-4 border-b-2 border-stone-700 pb-4">
        <div class="flex items-center gap-3">
            <span class="bg-volt text-ink font-display text-xl px-2 py-0.5 uppercase">PROJECTOR MODE</span>
            <span class="font-display text-2xl sm:text-3xl uppercase">KELAS {{ $session->kelas->name }}</span>
        </div>
        <a href="{{ route('dosen.kelas.show', $session->kelas) }}" class="px-4 py-2 bg-stone-800 text-paper border border-stone-500 text-xs font-mono font-bold">Tutup Layar</a>
    </div>

    <div class="text-center my-auto py-8 space-y-6">
        <p class="font-mono text-sm sm:text-base uppercase tracking-[0.2em] text-stone-400">MASUKKAN KODE UJIAN BERIKUT UNTUK MULAI</p>
        <div class="inline-block bg-volt text-ink font-mono font-extrabold text-5xl sm:text-7xl lg:text-8xl tracking-[0.15em] px-8 sm:px-12 py-6 border-4 border-paper shadow-hard-lg">{{ $session->exam_code }}</div>
        <div class="pt-4">
            <span class="block font-mono text-xs uppercase text-stone-400 mb-1">SISA WAKTU SERENTAK KELAS</span>
            <div data-server-timer class="font-mono font-extrabold text-4xl sm:text-6xl text-volt">{{ gmdate('H:i:s', $session->remainingSecondsFor(null)) }}</div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-center gap-3 border-t-2 border-stone-700 pt-5">
        <form method="POST" action="{{ route('dosen.sesi.rotate', $session) }}">@csrf
            <button class="px-5 py-2.5 bg-paper text-ink hover:bg-volt border-2 border-paper text-xs sm:text-sm font-bold">Ganti Kode Ujian</button></form>
        <form method="POST" action="{{ route('dosen.sesi.extend', $session) }}">@csrf
            <input type="hidden" name="minutes" value="15">
            <button class="px-5 py-2.5 bg-stone-800 text-volt hover:bg-stone-700 border-2 border-volt text-xs sm:text-sm font-bold">+15 Menit Serentak</button></form>
        <form method="POST" action="{{ route('dosen.sesi.close', $session) }}">@csrf
            <button class="px-5 py-2.5 bg-rose-700 text-paper hover:bg-rose-600 border-2 border-rose-400 text-xs sm:text-sm font-bold">Tutup Ujian</button></form>
    </div>
</div>
@endsection
