@extends('layouts.app')
@section('title', 'Penilaian Karya — '.$registration->user->name)
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">
    <nav class="flex flex-wrap items-center gap-2 text-xs font-mono">
        <a href="{{ route('penyelenggara.event.show', $registration->event) }}" class="underline">&larr; {{ $registration->event->title }}</a>
        <span>/</span>
        <span>Penilaian Juri</span>
    </nav>

    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
        <span class="inline-block font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink mb-2">// PENILAIAN_JURI</span>
        <h1 class="font-display text-3xl sm:text-4xl uppercase leading-none">{{ $registration->user->name }}</h1>
        <p class="font-mono text-[11px] text-ink/65 mt-1">
            {{ $registration->user->npm ?? $registration->user->email }} &middot; Tiket {{ $registration->ticket_code }}
            &middot; Kehadiran: {{ $registration->attendanceLabel() }}
        </p>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-5 bg-paper border-2 border-ink shadow-hard p-5 space-y-3">
            <h2 class="font-display text-xl uppercase border-b-2 border-ink pb-2">Karya Peserta</h2>
            @if ($registration->submission)
                <div>
                    <span class="block font-mono text-[10px] uppercase text-ink/55">Judul Karya</span>
                    <strong class="text-base">{{ $registration->submission->title }}</strong>
                </div>
                @if ($registration->submission->description)
                    <div>
                        <span class="block font-mono text-[10px] uppercase text-ink/55">Deskripsi</span>
                        <p class="text-xs leading-relaxed whitespace-pre-line">{{ $registration->submission->description }}</p>
                    </div>
                @endif
                <div class="space-y-1.5 text-xs">
                    <div><span class="block font-mono text-[10px] uppercase text-ink/55">Link Demo</span>
                        <a href="{{ $registration->submission->live_url }}" target="_blank" rel="noopener noreferrer" class="underline break-all">{{ $registration->submission->live_url }}</a>
                    </div>
                    <div><span class="block font-mono text-[10px] uppercase text-ink/55">Repository</span>
                        <a href="{{ $registration->submission->repo_url }}" target="_blank" rel="noopener noreferrer" class="underline break-all">{{ $registration->submission->repo_url }}</a>
                    </div>
                    @if ($registration->submission->zip_path)
                        <div>
                            <a href="{{ route('peserta.zip.download', $registration->submission) }}" class="inline-block px-3 py-1.5 bg-white border-2 border-ink text-xs font-bold">Unduh ZIP Karya</a>
                            <span class="block font-mono text-[10px] text-ink/55 mt-1">{{ $registration->submission->zip_original_name }} ({{ number_format(($registration->submission->zip_size ?? 0) / 1024, 1) }} KB)</span>
                        </div>
                    @endif
                </div>
                <p class="font-mono text-[10px] text-ink/55">Dikirim {{ $registration->submission->submitted_at?->translatedFormat('d M Y, H:i') }}</p>
            @else
                <p class="text-xs text-ink/70">Peserta belum mengirim karya. Penilaian tetap dapat disimpan, tetapi pastikan karya sudah diverifikasi.</p>
            @endif
        </section>

        <section class="lg:col-span-7 bg-paper border-2 border-ink shadow-hard overflow-hidden">
            <div class="px-4 py-3 bg-ink text-paper border-b-2 border-ink flex items-center justify-between gap-2">
                <h2 class="font-display text-xl uppercase">Form Skor</h2>
                @if ($registration->score)
                    <span class="font-mono text-[10px] font-bold px-2 py-0.5 bg-volt text-ink">SKOR SAAT INI: {{ number_format((float) $registration->score->total, 2) }}</span>
                @endif
            </div>
            <form method="POST" action="{{ route('penyelenggara.skor.store', $registration) }}" class="p-5 space-y-4">@csrf
                @if ($errors->any())
                    <div class="bg-rose-100 border-2 border-rose-700 text-rose-900 px-3 py-2 text-xs font-mono">
                        @foreach ($errors->all() as $error)<div>&bull; {{ $error }}</div>@endforeach
                    </div>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ([
                        ['innovation', 'Inovasi', '25%', $registration->score?->innovation],
                        ['functionality', 'Fungsionalitas', '35%', $registration->score?->functionality],
                        ['code_quality', 'Kualitas Kode', '20%', $registration->score?->code_quality],
                        ['presentation', 'Presentasi & Dampak', '20%', $registration->score?->presentation],
                    ] as [$field, $label, $weight, $current])
                        <div class="bg-white border-2 border-ink p-3">
                            <label for="{{ $field }}" class="block text-xs font-mono font-bold uppercase mb-1">{{ $label }} <span class="text-ink/55">({{ $weight }})</span></label>
                            <input id="{{ $field }}" type="number" name="{{ $field }}" min="0" max="100" step="1" value="{{ old($field, $current ?? 0) }}" required class="w-full px-3 py-2 text-sm font-mono bg-white border-2 border-ink focus:bg-volt/15 focus:outline-none">
                            <span class="block text-[10px] font-mono text-ink/55 mt-1">Skala 0–100</span>
                        </div>
                    @endforeach
                </div>
                <p class="font-mono text-[11px] text-ink/65 bg-kraft/25 border border-ink px-3 py-2">
                    Total = (Inovasi &times; 0.25) + (Fungsionalitas &times; 0.35) + (Kode &times; 0.20) + (Presentasi &times; 0.20). Dihitung otomatis di server.
                </p>
                <div>
                    <label for="participant_feedback" class="block text-xs font-mono font-bold uppercase mb-1">Umpan Balik untuk Peserta</label>
                    <textarea id="participant_feedback" name="participant_feedback" rows="3" placeholder="Ditampilkan ke peserta setelah hasil dipublikasikan." class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">{{ old('participant_feedback', $registration->score?->participant_feedback) }}</textarea>
                </div>
                <div>
                    <label for="private_note" class="block text-xs font-mono font-bold uppercase mb-1">Catatan Privat Juri <span class="text-rose-700">(tidak dikirim ke peserta)</span></label>
                    <textarea id="private_note" name="private_note" rows="3" placeholder="Hanya terlihat oleh penyelenggara; tidak ikut rekap Excel." class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">{{ old('private_note', $registration->score?->private_note) }}</textarea>
                </div>
                <div class="flex flex-wrap gap-2 pt-2 border-t-2 border-ink/20">
                    <a href="{{ route('penyelenggara.event.show', $registration->event) }}" class="px-4 py-2 bg-white border-2 border-ink text-xs font-bold">Batal</a>
                    <button class="px-4 py-2 bg-volt hover:bg-lime-300 border-2 border-ink shadow-hard-sm text-xs font-bold">Simpan Skor</button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection
