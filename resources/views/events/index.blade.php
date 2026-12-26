@extends('layouts.app')
@section('title', 'Katalog Event — EventRuangCoding')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-7">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
            <div>
                <span class="inline-block font-mono text-[11px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink mb-2">// KATALOG_EVENT</span>
                <h1 class="font-display text-4xl sm:text-5xl uppercase leading-none">TEMUKAN EVENT CODINGMU</h1>
                <p class="text-sm text-ink/75 mt-2 max-w-2xl">Cari seminar, workshop, hackathon, kompetisi, bootcamp, atau meetup yang sesuai dengan minatmu.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('events.index') }}" class="mt-5 grid grid-cols-1 md:grid-cols-12 gap-3 items-end border-t-2 border-ink/20 pt-4">
            <div class="md:col-span-6">
                <label for="q" class="block text-[11px] font-mono font-bold uppercase mb-1">Cari Event / Lokasi</label>
                <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Contoh: hackathon, Laravel, Bandung" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:bg-volt/15 focus:outline-none">
            </div>
            <div class="md:col-span-3">
                <label for="category" class="block text-[11px] font-mono font-bold uppercase mb-1">Kategori</label>
                <select id="category" name="category" class="w-full px-3 py-2 text-xs font-mono font-bold bg-white border-2 border-ink">
                    <option value="">Semua Kategori</option>
                    @foreach (\App\Models\Event::CATEGORIES as $cat)
                        <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3 flex gap-2">
                <button class="px-5 py-2.5 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold">Terapkan Filter</button>
                @if ($q !== '' || $category !== '')
                    <a href="{{ route('events.index') }}" class="px-3 py-2.5 bg-white text-ink border-2 border-ink text-xs font-bold">Reset</a>
                @endif
            </div>
        </form>
    </section>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <p class="font-mono text-xs text-ink/75">{{ $events->count() }} event ditemukan</p>
        @if ($q !== '' || $category !== '')
            <p class="font-mono text-[11px] text-ink/60">Filter aktif: {{ $q !== '' ? '"'.$q.'"' : '' }} {{ $category !== '' ? '#' . $category : '' }}</p>
        @endif
    </div>

    @if ($events->isEmpty())
        <div class="bg-paper border-2 border-dashed border-ink p-10 text-center space-y-3">
            <h2 class="font-display text-3xl uppercase">Event tidak ditemukan.</h2>
            <p class="text-xs text-ink/70">Coba kata kunci lain atau reset filter untuk melihat semua event yang tersedia.</p>
            <a href="{{ route('events.index') }}" class="inline-block px-4 py-2 bg-volt border-2 border-ink shadow-hard-sm text-xs font-bold">Lihat Semua Event</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($events as $event)
                <article class="bg-paper border-2 border-ink shadow-hard p-5 flex flex-col gap-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink">{{ $event->category }}</span>
                        <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 border border-ink {{ $event->status === 'ongoing' ? 'bg-ink text-volt' : ($event->status === 'completed' ? 'bg-stone-100' : 'bg-white') }}">{{ $event->statusLabel() }}</span>
                    </div>
                    <div>
                        <h2 class="font-display text-3xl uppercase leading-none">{{ $event->title }}</h2>
                        <p class="text-xs text-ink/75 mt-2 leading-relaxed">{{ \Illuminate\Support\Str::limit($event->description, 135) }}</p>
                    </div>
                    <div class="space-y-1.5 text-xs border-t-2 border-ink/20 pt-3">
                        <div class="flex gap-2"><span class="font-mono text-[10px] font-bold uppercase text-ink/55 w-16 shrink-0">Jadwal</span><span>{{ $event->starts_at->translatedFormat('d M Y, H:i') }}</span></div>
                        <div class="flex gap-2"><span class="font-mono text-[10px] font-bold uppercase text-ink/55 w-16 shrink-0">Lokasi</span><span>{{ $event->venue }} &middot; {{ $event->modeLabel() }}</span></div>
                        <div class="flex gap-2"><span class="font-mono text-[10px] font-bold uppercase text-ink/55 w-16 shrink-0">Peserta</span><span class="font-bold">{{ $event->participants_count }}{{ $event->quota ? ' / '.$event->quota : '' }} terdaftar</span></div>
                    </div>
                    <div class="mt-auto flex items-center justify-between gap-2 pt-1">
                        <span class="font-mono text-[10px] text-ink/60">Oleh {{ $event->penyelenggara->name ?? 'Penyelenggara' }}</span>
                        <a href="{{ route('events.show', $event) }}" class="px-3.5 py-2 bg-ink text-paper hover:bg-stone-800 border-2 border-ink text-xs font-bold">Lihat Detail &rarr;</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
