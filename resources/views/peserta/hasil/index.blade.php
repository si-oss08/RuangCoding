@extends('layouts.app')
@section('title', 'Hasil Kompetisi — EventRuangCoding')
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <nav class="flex flex-wrap items-center gap-2 text-xs font-mono">
        <a href="{{ route('peserta.dashboard') }}" class="underline">&larr; Dashboard Peserta</a>
        <span>/</span>
        <span>Hasil Kompetisi</span>
    </nav>

    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
        <span class="inline-block font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink mb-2">// HASIL_KOMPETISI</span>
        <h1 class="font-display text-4xl uppercase leading-none">SKOR &amp; PAPAN PERINGKAT</h1>
        <p class="text-sm text-ink/75 mt-2">Hanya kompetisi yang hasilnya sudah dipublikasikan penyelenggara yang tampil di sini. Catatan privat juri tidak pernah ditampilkan.</p>
    </section>

    @if ($registrations->isEmpty())
        <div class="bg-paper border-2 border-dashed border-ink p-10 text-center space-y-3">
            <h2 class="font-display text-3xl uppercase">Belum ada hasil yang dipublikasikan.</h2>
            <p class="text-xs text-ink/70">Ikuti event kompetisi lalu tunggu pengumuman resmi dari penyelenggara.</p>
            <a href="{{ route('events.index') }}" class="inline-block px-4 py-2 bg-volt border-2 border-ink shadow-hard-sm text-xs font-bold">Cari Kompetisi</a>
        </div>
    @else
        @foreach ($registrations as $registration)
            @php
                $event = $registration->event;
                $myScore = $registration->score;
                $board = $leaderboards[$event->id] ?? collect();
                $myRank = $board->search(fn ($row) => $row->user_id === auth()->id());
            @endphp
            <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
                <div class="p-4 sm:p-5 bg-ink text-paper border-b-2 border-ink flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt text-ink">{{ $event->category }}</span>
                        <h2 class="font-display text-3xl uppercase leading-none mt-2">{{ $event->title }}</h2>
                        <p class="font-mono text-[11px] text-stone-300 mt-1">{{ $event->ends_at->translatedFormat('d M Y') }} &middot; {{ $board->count() }} karya dinilai</p>
                    </div>
                    <a href="{{ route('events.show', $event) }}" class="self-start px-3 py-2 bg-paper text-ink border-2 border-paper text-xs font-bold">Halaman Event</a>
                </div>

                <div class="p-4 sm:p-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    <div class="lg:col-span-4 space-y-3">
                        @if ($myScore)
                            <div class="bg-white border-2 border-ink p-4 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-[10px] font-bold uppercase text-ink/55">Skor Kamu</span>
                                    @if ($myRank !== false)
                                        <span class="font-mono text-[10px] font-bold px-2 py-0.5 bg-volt border border-ink">PERINGKAT #{{ $myRank + 1 }}</span>
                                    @endif
                                </div>
                                <strong class="block font-display text-5xl leading-none">{{ number_format((float) $myScore->total, 2) }}</strong>
                                <div class="grid grid-cols-2 gap-1.5 text-[11px] font-mono">
                                    <div class="bg-kraft/20 border border-ink px-2 py-1.5">Inovasi <strong>{{ $myScore->innovation }}</strong></div>
                                    <div class="bg-kraft/20 border border-ink px-2 py-1.5">Fungsi <strong>{{ $myScore->functionality }}</strong></div>
                                    <div class="bg-kraft/20 border border-ink px-2 py-1.5">Kode <strong>{{ $myScore->code_quality }}</strong></div>
                                    <div class="bg-kraft/20 border border-ink px-2 py-1.5">Presentasi <strong>{{ $myScore->presentation }}</strong></div>
                                </div>
                                @if ($myScore->participant_feedback)
                                    <div class="border-t-2 border-ink/20 pt-2 text-xs">
                                        <span class="block font-mono text-[10px] font-bold uppercase text-ink/55 mb-1">Umpan Balik Juri</span>
                                        <p class="whitespace-pre-line">{{ $myScore->participant_feedback }}</p>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="bg-white border-2 border-dashed border-ink p-4 text-xs text-ink/70">
                                Karya kamu belum dinilai oleh juri untuk kompetisi ini.
                            </div>
                        @endif
                    </div>

                    <div class="lg:col-span-8 border-2 border-ink overflow-hidden">
                        <div class="px-3.5 py-2.5 bg-volt border-b-2 border-ink flex items-center justify-between gap-2">
                            <h3 class="font-display text-xl uppercase">Papan Peringkat</h3>
                            <span class="font-mono text-[10px] font-bold uppercase">HASIL RESMI</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs min-w-[480px]">
                                <thead>
                                    <tr class="bg-ink text-paper font-mono text-[10px] uppercase">
                                        <th class="py-2.5 px-3 w-14">Rank</th>
                                        <th class="py-2.5 px-3">Peserta</th>
                                        <th class="py-2.5 px-3 text-right">Skor Akhir</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-ink/15">
                                    @forelse ($board as $row)
                                        @php $isMe = $row->user_id === auth()->id(); @endphp
                                        <tr class="{{ $isMe ? 'bg-volt/40 font-bold' : 'bg-white' }}">
                                            <td class="py-2.5 px-3 font-mono font-extrabold">#{{ $loop->iteration }}</td>
                                            <td class="py-2.5 px-3">
                                                {{ $row->user->name }}
                                                @if ($isMe)<span class="ml-1 font-mono text-[9px] px-1 bg-ink text-volt">ANDA</span>@endif
                                                <span class="block font-mono text-[10px] text-ink/55">{{ $row->user->npm ?? $row->user->email }}</span>
                                            </td>
                                            <td class="py-2.5 px-3 text-right font-mono font-extrabold">{{ number_format((float) $row->score->total, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="py-8 text-center font-mono text-ink/60">Belum ada karya yang dinilai.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        @endforeach
    @endif
</div>
@endsection
