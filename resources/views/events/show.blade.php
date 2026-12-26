@extends('layouts.app')
@section('title', $event->title.' — EventRuangCoding')
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <nav class="flex flex-wrap items-center gap-2 text-xs font-mono">
        <a href="{{ route('events.index') }}" class="underline">&larr; Katalog Event</a>
        <span>/</span>
        <span>{{ $event->category }}</span>
    </nav>

    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-7">
        <div class="flex flex-wrap items-center gap-2 mb-3">
            <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink">{{ $event->category }}</span>
            <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 border border-ink {{ $event->status === 'ongoing' ? 'bg-ink text-volt' : 'bg-white' }}">{{ $event->statusLabel() }}</span>
            @if ($event->is_competition)
                <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-400 border border-ink">Event Kompetisi</span>
            @endif
            @if ($event->mode !== 'offline')
                <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-white border border-ink">{{ $event->modeLabel() }}</span>
            @endif
        </div>
        <h1 class="font-display text-4xl sm:text-6xl uppercase leading-[0.95]">{{ $event->title }}</h1>
        <p class="text-sm text-ink/80 leading-relaxed mt-4 max-w-3xl whitespace-pre-line">{{ $event->description }}</p>
        <div class="mt-5 pt-4 border-t-2 border-ink/20 flex flex-wrap gap-x-6 gap-y-2 font-mono text-[11px]">
            <span>KODE EVENT: <strong>{{ $event->event_code }}</strong></span>
            <span>PENYELENGGARA: <strong>{{ $event->penyelenggara->name ?? '-' }}</strong></span>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-5">
            <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
                <h2 class="font-display text-2xl uppercase mb-4">INFORMASI EVENT</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="bg-white border-2 border-ink p-3.5">
                        <span class="block font-mono text-[10px] uppercase text-ink/55 mb-1">Mulai</span>
                        <strong>{{ $event->starts_at->translatedFormat('l, d M Y') }}</strong>
                        <span class="block font-mono">{{ $event->starts_at->format('H:i') }} WIB</span>
                    </div>
                    <div class="bg-white border-2 border-ink p-3.5">
                        <span class="block font-mono text-[10px] uppercase text-ink/55 mb-1">Selesai</span>
                        <strong>{{ $event->ends_at->translatedFormat('l, d M Y') }}</strong>
                        <span class="block font-mono">{{ $event->ends_at->format('H:i') }} WIB</span>
                    </div>
                    <div class="bg-white border-2 border-ink p-3.5">
                        <span class="block font-mono text-[10px] uppercase text-ink/55 mb-1">Lokasi</span>
                        <strong>{{ $event->venue }}</strong>
                        <span class="block font-mono">{{ $event->modeLabel() }}</span>
                    </div>
                    <div class="bg-white border-2 border-ink p-3.5">
                        <span class="block font-mono text-[10px] uppercase text-ink/55 mb-1">Batas Pendaftaran</span>
                        <strong>{{ $event->registration_deadline->translatedFormat('d M Y, H:i') }}</strong>
                        <span class="block font-mono">WIB</span>
                    </div>
                    <div class="bg-white border-2 border-ink p-3.5">
                        <span class="block font-mono text-[10px] uppercase text-ink/55 mb-1">Kuota Peserta</span>
                        <strong>{{ $event->quota ? $event->participants_count.' / '.$event->quota.' terisi' : $event->participants_count.' terdaftar' }}</strong>
                        <span class="block font-mono">{{ $event->quota ? 'Sisa '.max(0, $event->quota - $event->participants_count).' kursi' : 'Tanpa batas kuota' }}</span>
                    </div>
                    @if ($event->is_competition)
                        <div class="bg-volt/35 border-2 border-ink p-3.5">
                            <span class="block font-mono text-[10px] uppercase text-ink/55 mb-1">Batas Pengumpulan Karya</span>
                            <strong>{{ $event->submission_deadline?->translatedFormat('d M Y, H:i') ?? '-' }}</strong>
                            <span class="block font-mono">WIB</span>
                        </div>
                    @endif
                </div>
            </section>

            @if ($event->is_competition && $event->is_result_published)
                <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
                    <div class="p-4 border-b-2 border-ink bg-volt flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-display text-2xl uppercase">Papan Peringkat</h2>
                        <span class="font-mono text-[10px] font-bold uppercase">HASIL RESMI</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm min-w-[520px]">
                            <thead>
                                <tr class="bg-ink text-paper font-mono text-[11px] uppercase">
                                    <th class="py-3 px-4 w-14">Rank</th>
                                    <th class="py-3 px-4">Peserta</th>
                                    <th class="py-3 px-4">Karya</th>
                                    <th class="py-3 px-4 text-right">Skor Akhir</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y-2 divide-ink/20">
                                @forelse ($leaderboard as $row)
                                    @php $isMe = auth()->check() && auth()->id() === $row->user_id; @endphp
                                    <tr class="{{ $isMe ? 'bg-volt/35 font-bold' : 'hover:bg-kraft/15' }}">
                                        <td class="py-3 px-4 font-mono font-extrabold">#{{ $loop->iteration }}</td>
                                        <td class="py-3 px-4">
                                            {{ $row->user->name }}
                                            @if ($isMe)<span class="ml-1 font-mono text-[10px] px-1 bg-ink text-volt">ANDA</span>@endif
                                            <span class="block font-mono text-[10px] text-ink/60">{{ $row->user->npm ?? $row->user->email }}</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            @if ($row->submission)
                                                <span class="block">{{ $row->submission->title }}</span>
                                                <span class="font-mono text-[10px] text-ink/60">Lihat di halaman hasil peserta</span>
                                            @else
                                                <span class="font-mono text-[10px] text-ink/55">Tanpa tautan publik</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-right font-mono font-extrabold">{{ number_format((float) $row->score->total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="py-8 text-center font-mono text-ink/60">Belum ada karya yang dinilai.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        </div>

        <aside class="lg:col-span-5 space-y-4">
            <section class="bg-ink text-paper border-2 border-ink shadow-hard p-5 sm:p-6 space-y-4">
                <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt text-ink">// PENDAFTARAN</span>
                <h2 class="font-display text-3xl uppercase leading-none">AMBIL KURSI<br>EVENT INI.</h2>

                @error('registration')
                    <p class="text-xs font-mono font-bold bg-rose-700 text-paper border border-rose-400 px-3 py-2">{{ $message }}</p>
                @enderror

                @auth
                    @if (auth()->user()->isPeserta())
                        @if ($registration && $registration->status === 'confirmed')
                            <div class="bg-paper text-ink border-2 border-paper p-4 space-y-2">
                                <span class="inline-block font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink">TERDAFTAR</span>
                                <p class="text-xs">Kode tiket digitalmu:</p>
                                <p class="font-mono font-extrabold text-lg tracking-wider">{{ $registration->ticket_code }}</p>
                                <a href="{{ route('peserta.tiket.show', $registration) }}" class="inline-block w-full text-center px-4 py-2.5 bg-ink text-paper border-2 border-ink text-xs font-bold">Buka Tiket Digital &rarr;</a>
                            </div>
                        @elseif ($event->registrationOpen())
                            <p class="text-sm text-stone-300">Daftar sekarang untuk mendapatkan tiket digital dengan kode unik dan akses check-in saat acara.</p>
                            <form method="POST" action="{{ route('peserta.event.register', $event) }}">@csrf
                                <button class="w-full px-5 py-3 bg-volt hover:bg-lime-300 text-ink border-2 border-volt text-sm font-bold">{{ $registration ? 'Daftar Ulang Sekarang' : 'Daftar Event Sekarang' }}</button>
                            </form>
                        @else
                            <p class="text-sm text-stone-300">Pendaftaran event ini sudah ditutup.</p>
                        @endif
                    @else
                        <p class="text-sm text-stone-300">Kamu masuk sebagai penyelenggara. Kelola event melalui dashboard penyelenggara.</p>
                        <a href="{{ route('penyelenggara.dashboard') }}" class="inline-block px-4 py-2.5 bg-volt text-ink border-2 border-volt text-xs font-bold">Buka Dashboard</a>
                    @endif
                @else
                    <p class="text-sm text-stone-300">Masuk sebagai peserta untuk mendaftar event ini dan mendapatkan tiket digital.</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('login') }}" class="px-4 py-2.5 bg-volt text-ink border-2 border-volt text-xs font-bold">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2.5 bg-transparent text-paper border-2 border-paper text-xs font-bold">Daftar Peserta</a>
                    </div>
                @endauth
            </section>

            <section class="bg-paper border-2 border-ink shadow-hard p-5 text-xs space-y-2">
                <span class="font-mono text-[10px] font-bold uppercase text-ink/60 block">// CATATAN_PESERTA</span>
                <p><strong>1. Satu akun, banyak event.</strong> Kamu dapat mendaftar beberapa event berbeda dengan akun yang sama.</p>
                <p><strong>2. Tiket digital.</strong> Simpan kode tiket; kode ini digunakan saat check-in dan verifikasi kehadiran.</p>
                @if ($event->is_competition)
                    <p><strong>3. Kompetisi karya.</strong> Setelah terdaftar, kirim tautan demo &amp; repository sebelum batas pengumpulan. Hasil diumumkan penyelenggara.</p>
                @endif
            </section>
        </aside>
    </div>
</div>
@endsection
