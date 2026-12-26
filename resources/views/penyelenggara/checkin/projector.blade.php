@extends('layouts.app')
@section('title', 'Layar Check-in — '.$event->title)
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     data-poll-url="{{ route('penyelenggara.event.status', $event) }}">
    <section class="bg-ink text-paper border-2 border-ink shadow-hard-lg p-6 sm:p-10 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <span class="font-mono text-xs font-bold uppercase px-2.5 py-1 bg-volt text-ink">// LAYAR_CHECK_IN</span>
            <a href="{{ route('penyelenggara.event.show', $event) }}" class="font-mono text-xs underline text-stone-300">&larr; Kembali ke Kelola Event</a>
        </div>
        <div class="text-center space-y-2">
            <p class="font-mono text-xs uppercase tracking-widest text-stone-300">Event</p>
            <h1 class="font-display text-3xl sm:text-5xl uppercase leading-none">{{ $event->title }}</h1>
            <p class="font-mono text-xs text-stone-400">{{ $event->venue }} &middot; {{ $event->starts_at->translatedFormat('d M Y, H:i') }}</p>
        </div>

        @if ($event->isCheckinOpen())
            <div class="bg-paper text-ink border-2 border-paper p-6 sm:p-10 text-center space-y-3">
                <span class="block font-mono text-xs font-bold uppercase text-ink/65">Masukkan kode berikut di halaman tiket digitalmu</span>
                <strong class="block font-display text-6xl sm:text-8xl tracking-[0.12em] leading-none">{{ $event->checkin_code }}</strong>
                <div class="inline-flex flex-wrap items-center justify-center gap-2 pt-2">
                    <span class="font-mono text-[11px] uppercase text-ink/65">Sisa waktu</span>
                    <span class="font-mono text-xl font-extrabold bg-volt border-2 border-ink px-3 py-1" data-server-timer>{{ gmdate('H:i:s', $event->remainingCheckinSeconds()) }}</span>
                </div>
                <p class="font-mono text-[11px] text-ink/65">Batas terlambat {{ $event->late_threshold_minutes }} menit setelah check-in dibuka.</p>
            </div>
        @else
            <div class="bg-paper text-ink border-2 border-paper p-8 sm:p-10 text-center space-y-3">
                <h2 class="font-display text-4xl uppercase">CHECK-IN DITUTUP</h2>
                <p class="text-sm text-ink/75">Sesi check-in tidak sedang aktif. Buka kembali dari halaman kelola event bila diperlukan.</p>
                <a href="{{ route('penyelenggara.event.show', $event) }}" class="inline-block px-4 py-2 bg-volt border-2 border-ink text-xs font-bold">Buka Panel Check-in</a>
            </div>
        @endif

        <div class="grid grid-cols-2 gap-3 max-w-2xl mx-auto">
            <div class="bg-paper text-ink border-2 border-paper p-4 text-center">
                <span class="block font-mono text-[10px] uppercase text-ink/60">Peserta Terdaftar</span>
                <strong class="font-display text-4xl">{{ $event->participants_count }}</strong>
            </div>
            <div class="bg-volt text-ink border-2 border-volt p-4 text-center">
                <span class="block font-mono text-[10px] uppercase text-ink/65">Sudah Check-in</span>
                <strong class="font-display text-4xl">{{ $event->checked_in_count }}</strong>
            </div>
        </div>
    </section>

    @if ($event->isCheckinOpen())
        <div class="mt-5 flex flex-wrap justify-center gap-2">
            <form method="POST" action="{{ route('penyelenggara.checkin.rotate', $event) }}">@csrf
                <button class="px-4 py-2 bg-volt border-2 border-ink shadow-hard-sm text-xs font-bold">Ganti Kode</button>
            </form>
            <form method="POST" action="{{ route('penyelenggara.checkin.extend', $event) }}">@csrf
                <input type="hidden" name="minutes" value="15">
                <button class="px-4 py-2 bg-paper border-2 border-ink shadow-hard-sm text-xs font-bold">Tambah 15 Menit</button>
            </form>
            <form method="POST" action="{{ route('penyelenggara.checkin.close', $event) }}">@csrf
                <button class="px-4 py-2 bg-ink text-paper border-2 border-ink shadow-hard-sm text-xs font-bold">Tutup Check-in</button>
            </form>
        </div>
    @endif
</div>
@endsection
