@extends('layouts.app')
@section('title', 'Dashboard Penyelenggara — EventRuangCoding')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b-2 border-ink">
            <div>
                <span class="inline-block font-mono text-[11px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink mb-2">// PANEL_PENYELENGGARA</span>
                <h1 class="font-display text-3xl sm:text-4xl uppercase leading-none">KELOLA EVENT &amp; PESERTA</h1>
                <p class="text-xs text-ink/70 mt-2">Buat event, terbitkan ke katalog, buka check-in, dan nilai karya kompetisi dari satu tempat.</p>
            </div>
            <a href="{{ route('penyelenggara.event.create') }}" class="self-start px-4 py-2 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold">+ Buat Event Baru</a>
        </div>

        @php
            $totalEvents = $events->count();
            $totalParticipants = $events->sum('participants_count');
            $totalCheckedIn = $events->sum('checked_in_count');
            $activeCheckin = $events->filter(fn ($e) => $e->isCheckinOpen())->count();
        @endphp
        <div class="pt-4 grid grid-cols-2 lg:grid-cols-4 gap-2.5">
            <div class="bg-white border-2 border-ink p-3">
                <span class="block font-mono text-[10px] uppercase text-ink/55">Total Event</span>
                <span class="font-display text-3xl leading-none">{{ $totalEvents }}</span>
            </div>
            <div class="bg-white border-2 border-ink p-3">
                <span class="block font-mono text-[10px] uppercase text-ink/55">Peserta Terdaftar</span>
                <span class="font-display text-3xl leading-none">{{ $totalParticipants }}</span>
            </div>
            <div class="bg-white border-2 border-ink p-3">
                <span class="block font-mono text-[10px] uppercase text-ink/55">Sudah Check-in</span>
                <span class="font-display text-3xl leading-none">{{ $totalCheckedIn }}</span>
            </div>
            <div class="bg-white border-2 border-ink p-3">
                <span class="block font-mono text-[10px] uppercase text-ink/55">Check-in Aktif</span>
                <span class="font-display text-3xl leading-none">{{ $activeCheckin }}</span>
            </div>
        </div>
    </section>

    <section class="space-y-3">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-display text-2xl uppercase">EVENT SAYA</h2>
            <a href="{{ route('events.index') }}" class="text-xs font-mono underline">Lihat katalog publik &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @forelse ($events as $event)
                @php
                    $statusClass = match ($event->status) {
                        'published' => 'bg-volt',
                        'ongoing' => 'bg-ink text-volt',
                        'completed' => 'bg-stone-100',
                        'cancelled' => 'bg-rose-100 text-rose-800 border-rose-700',
                        default => 'bg-paper',
                    };
                @endphp
                <a href="{{ route('penyelenggara.event.show', $event) }}" class="bg-white border-2 border-ink p-4 hover:bg-volt/20 shadow-hard-sm flex flex-col gap-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-violet-100 border border-ink bg-kraft/40">{{ $event->category }}</span>
                        <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 border border-ink {{ $statusClass }}">{{ $event->statusLabel() }}</span>
                    </div>
                    <div>
                        <h3 class="font-display text-2xl uppercase leading-none">{{ $event->title }}</h3>
                        <p class="font-mono text-[11px] text-ink/70 mt-1.5">{{ $event->starts_at->translatedFormat('d M Y, H:i') }} &middot; {{ $event->modeLabel() }}</p>
                    </div>
                    <div class="mt-auto pt-2 border-t border-ink/15 font-mono text-[11px] space-y-0.5">
                        <div>Kode Event: <strong>{{ $event->event_code }}</strong></div>
                        <div class="text-ink/70">{{ $event->participants_count }} peserta &middot; {{ $event->checked_in_count }} check-in{{ $event->is_competition ? ' · '.$event->submissions_count.' karya' : '' }}</div>
                        @if ($event->isCheckinOpen())
                            <div class="inline-block mt-1 px-1.5 py-0.5 bg-ink text-volt font-bold">CHECK-IN OPEN</div>
                        @endif
                    </div>
                </a>
            @empty
                <div class="col-span-full bg-paper border-2 border-dashed border-ink p-8 text-center">
                    <p class="font-display text-2xl uppercase">Belum ada event.</p>
                    <p class="text-xs text-ink/70 mt-1">Klik &ldquo;Buat Event Baru&rdquo; untuk menyiapkan event pertamamu.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
