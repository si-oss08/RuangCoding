@extends('layouts.app')
@section('title', 'Dashboard Dosen — RUANG NGODING')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b-2 border-ink">
            <div>
                <span class="inline-block font-mono text-[11px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink mb-2">// PANEL_KENDALI_DOSEN</span>
                <h1 class="font-display text-3xl sm:text-4xl uppercase leading-none">MANAJEMEN KELAS &amp; UJIAN</h1>
            </div>
            <a href="{{ route('dosen.kelas.create') }}" class="px-4 py-2 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold">+ Buat Kelas Baru</a>
        </div>
        <div class="pt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @forelse ($kelasList as $k)
                <a href="{{ route('dosen.kelas.show', $k) }}" class="bg-white border-2 border-ink p-4 hover:bg-volt/20 shadow-hard-sm">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="font-display text-2xl uppercase">KELAS {{ $k->name }}</span>
                        <span class="font-mono text-[10px] font-bold px-2 py-0.5 border border-ink {{ $k->activeSession() ? 'bg-volt' : 'bg-paper' }}">{{ $k->activeSession() ? 'UJIAN OPEN' : 'TUTUP' }}</span>
                    </div>
                    <p class="text-xs text-ink/75">{{ $k->subject }}</p>
                    <p class="font-mono text-[11px] mt-2">Kode Kelas: <strong>{{ $k->class_code }}</strong></p>
                    <p class="font-mono text-[11px] text-ink/60 mt-1">{{ $k->mahasiswa()->count() }} mahasiswa • {{ $k->sessions()->count() }} sesi</p>
                </a>
            @empty
                <div class="col-span-full bg-paper border-2 border-dashed border-ink p-8 text-center text-sm font-bold">Belum ada kelas. Klik “Buat Kelas Baru”.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection
