@extends('layouts.app')
@section('title', 'Dashboard Peserta — EventRuangCoding')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="inline-block font-mono text-[11px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink mb-2">// DASHBOARD_PESERTA</span>
                <h1 class="font-display text-3xl sm:text-4xl uppercase leading-none">HALO, {{ auth()->user()->name }}</h1>
                <p class="font-mono text-xs font-bold mt-2">ID Peserta: <span class="bg-volt border border-ink px-1.5 py-0.5">{{ auth()->user()->npm }}</span></p>
                <p class="text-xs text-ink/70 mt-2">Lihat tiket digital, ikuti check-in saat acara, kirim karya kompetisi, dan pantau hasil dari satu tempat.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('events.index') }}" class="px-4 py-2 bg-volt hover:bg-lime-300 border-2 border-ink shadow-hard-sm text-xs font-bold">Cari Event Baru</a>
                <a href="{{ route('peserta.hasil.index') }}" class="px-4 py-2 bg-white border-2 border-ink text-xs font-bold">Hasil Kompetisi</a>
            </div>
        </div>
    </section>

    <section class="space-y-3">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-display text-2xl uppercase">Tiket &amp; Event Saya</h2>
            <span class="font-mono text-[11px] text-ink/60">{{ $active->count() }} event aktif</span>
        </div>

        @if ($active->isEmpty())
            <div class="bg-paper border-2 border-dashed border-ink p-10 text-center space-y-3">
                <h3 class="font-display text-3xl uppercase">Belum ada tiket aktif.</h3>
                <p class="text-xs text-ink/70">Jelajahi katalog event lalu daftar untuk mendapatkan tiket digital pertamamu.</p>
                <a href="{{ route('events.index') }}" class="inline-block px-4 py-2 bg-volt border-2 border-ink shadow-hard-sm text-xs font-bold">Lihat Katalog Event</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach ($active as $registration)
                    @php $event = $registration->event; @endphp
                    <article class="bg-paper border-2 border-ink shadow-hard p-5 flex flex-col gap-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink">{{ $event->category }}</span>
                            <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 border border-ink {{ $event->status === 'ongoing' ? 'bg-ink text-volt' : 'bg-white' }}">{{ $event->statusLabel() }}</span>
                        </div>
                        <div>
                            <h3 class="font-display text-2xl sm:text-3xl uppercase leading-none">{{ $event->title }}</h3>
                            <p class="font-mono text-[11px] text-ink/70 mt-2">{{ $event->starts_at->translatedFormat('d M Y, H:i') }}</p>
                            <p class="font-mono text-[11px] text-ink/70">{{ $event->venue }} &middot; {{ $event->modeLabel() }}</p>
                        </div>
                        <div class="bg-white border-2 border-ink p-3 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] uppercase text-ink/55">Kode Tiket</span>
                                <span class="font-mono text-[10px] font-bold uppercase px-1.5 py-0.5 border border-ink {{ in_array($registration->attendance_status, ['hadir', 'terlambat'], true) ? 'bg-volt' : 'bg-kraft/25' }}">{{ $registration->attendanceLabel() }}</span>
                            </div>
                            <strong class="block font-mono text-lg tracking-wider">{{ $registration->ticket_code }}</strong>
                            @if ($event->is_competition)
                                <span class="block font-mono text-[10px] text-ink/65">
                                    {{ $registration->submission ? 'Karya terkirim: '.$registration->submission->title : 'Belum mengirim karya' }}
                                </span>
                            @endif
                        </div>
                        <div class="mt-auto flex flex-wrap items-center gap-2 pt-1">
                            <a href="{{ route('peserta.tiket.show', $registration) }}" class="px-3.5 py-2 bg-ink text-paper hover:bg-stone-800 border-2 border-ink text-xs font-bold">Buka Tiket</a>
                            @if ($event->isCheckinOpen() && ! $registration->isCheckedIn())
                                <span class="font-mono text-[10px] font-bold uppercase px-2 py-1 bg-volt border border-ink">Check-in Dibuka</span>
                            @endif
                            @if ($registration->canBeCancelled())
                                <form method="POST" action="{{ route('peserta.registration.cancel', $registration) }}" onsubmit="return confirm('Batalkan pendaftaran event ini?')">@csrf @method('DELETE')
                                    <button class="px-3 py-2 bg-white text-rose-700 border-2 border-rose-700 text-xs font-bold">Batalkan</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    @if ($registrations->where('status', 'cancelled')->isNotEmpty())
        <section class="bg-paper border-2 border-ink shadow-hard p-4 space-y-2">
            <h2 class="font-display text-xl uppercase">Riwayat Pembatalan</h2>
            <div class="divide-y divide-ink/15 text-xs">
                @foreach ($registrations->where('status', 'cancelled') as $registration)
                    <div class="py-2 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <strong>{{ $registration->event->title }}</strong>
                            <span class="font-mono text-[10px] text-ink/60 block">Dibatalkan {{ $registration->cancelled_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                        </div>
                        @if ($registration->event->registrationOpen())
                            <a href="{{ route('events.show', $registration->event) }}" class="px-2.5 py-1 bg-white border border-ink text-[10px] font-bold">Daftar Ulang</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="space-y-3">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-display text-2xl uppercase">Rekomendasi Event</h2>
            <a href="{{ route('events.index') }}" class="text-xs font-mono underline">Semua event &rarr;</a>
        </div>
        @if ($recommended->isEmpty())
            <div class="bg-paper border-2 border-dashed border-ink p-6 text-center font-mono text-xs text-ink/65">Belum ada rekomendasi event yang sedang membuka pendaftaran.</div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($recommended as $event)
                    <article class="bg-white border-2 border-ink shadow-hard-sm p-4 flex flex-col gap-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink">{{ $event->category }}</span>
                            <span class="font-mono text-[10px] text-ink/60">{{ $event->participants_count }}{{ $event->quota ? ' / '.$event->quota : '' }} peserta</span>
                        </div>
                        <div>
                            <h3 class="font-display text-2xl uppercase leading-none">{{ $event->title }}</h3>
                            <p class="font-mono text-[11px] text-ink/70 mt-2">{{ $event->starts_at->translatedFormat('d M Y, H:i') }} &middot; {{ $event->modeLabel() }}</p>
                            <p class="text-xs text-ink/75 mt-1">{{ \Illuminate\Support\Str::limit($event->description, 105) }}</p>
                        </div>
                        <div class="mt-auto flex items-center gap-2">
                            <a href="{{ route('events.show', $event) }}" class="px-3 py-2 bg-white border-2 border-ink text-xs font-bold">Detail</a>
                            <form method="POST" action="{{ route('peserta.event.register', $event) }}">@csrf
                                <button class="px-3 py-2 bg-volt border-2 border-ink text-xs font-bold">Daftar</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
