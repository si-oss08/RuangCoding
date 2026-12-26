@extends('layouts.app')
@section('title', 'Tiket '.$registration->ticket_code.' — '.$registration->event->title)
@section('content')
@php
    $event = $registration->event;
    $submission = $registration->submission;
    $score = $registration->relationLoaded('score') ? $registration->score : null;
@endphp
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6"
     @if ($event->isCheckinOpen()) data-poll-url="{{ route('peserta.tiket.status', $registration) }}" @endif>
    <nav class="flex flex-wrap items-center gap-2 text-xs font-mono">
        <a href="{{ route('peserta.dashboard') }}" class="underline">&larr; Dashboard Peserta</a>
        <span>/</span>
        <span>Tiket Digital</span>
    </nav>

    @if ($errors->any())
        <div class="bg-rose-100 border-2 border-rose-700 text-rose-900 px-4 py-3 text-xs font-mono space-y-1">
            @foreach ($errors->all() as $error)<div>&bull; {{ $error }}</div>@endforeach
        </div>
    @endif

    <section class="bg-ink text-paper border-2 border-ink shadow-hard-lg overflow-hidden">
        <div class="bg-volt text-ink px-5 py-2.5 border-b-2 border-ink flex flex-wrap items-center justify-between gap-2">
            <span class="font-display text-xl uppercase tracking-wide">TIKET DIGITAL PESERTA</span>
            <span class="font-mono text-[10px] font-bold uppercase">{{ $event->category }} &middot; {{ $event->statusLabel() }}</span>
        </div>
        <div class="p-5 sm:p-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-8 space-y-3">
                <h1 class="font-display text-4xl sm:text-5xl uppercase leading-[0.95]">{{ $event->title }}</h1>
                <div class="flex flex-wrap gap-x-5 gap-y-1 font-mono text-[11px] text-stone-300">
                    <span>{{ $event->starts_at->translatedFormat('l, d M Y, H:i') }} WIB</span>
                    <span>{{ $event->venue }} &middot; {{ $event->modeLabel() }}</span>
                    <span>Oleh {{ $event->penyelenggara->name ?? 'Penyelenggara' }}</span>
                </div>
                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-paper text-ink border border-paper">{{ $registration->statusLabel() }}</span>
                    <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 border border-paper {{ in_array($registration->attendance_status, ['hadir', 'terlambat'], true) ? 'bg-volt text-ink border-volt' : 'text-paper' }}">{{ $registration->attendanceLabel() }}</span>
                    @if ($event->is_competition)
                        <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-400 text-ink border border-amber-400">Kompetisi</span>
                    @endif
                </div>
            </div>
            <div class="lg:col-span-4 bg-paper text-ink border-2 border-paper p-5 text-center space-y-2">
                <span class="block font-mono text-[10px] font-bold uppercase text-ink/60">Kode Tiket</span>
                <strong class="block font-mono text-2xl sm:text-3xl tracking-widest">{{ $registration->ticket_code }}</strong>
                <button type="button" data-copy="{{ $registration->ticket_code }}" class="px-3 py-1.5 bg-volt border-2 border-ink text-xs font-bold">Salin Kode</button>
                <span class="block font-mono text-[10px] text-ink/55">Tunjukkan tiket ini saat verifikasi di lokasi.</span>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-5">
            <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
                <div class="px-4 py-3 bg-volt border-b-2 border-ink flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-display text-xl uppercase">Check-in Kehadiran</h2>
                    @if ($event->isCheckinOpen())
                        <span class="font-mono text-[10px] font-bold px-2 py-0.5 bg-ink text-volt">DIBUKA &middot; <span data-server-timer>{{ gmdate('H:i:s', $event->remainingCheckinSeconds()) }}</span></span>
                    @endif
                </div>
                <div class="p-4 space-y-3">
                    @if ($registration->isCheckedIn())
                        <div class="bg-volt/40 border-2 border-ink p-4 space-y-1">
                            <strong class="block font-display text-2xl uppercase">CHECK-IN BERHASIL</strong>
                            <p class="text-xs">Status kehadiranmu: <strong>{{ $registration->attendanceLabel() }}</strong> pada {{ $registration->checked_in_at?->translatedFormat('d M Y, H:i') ?? '-' }}.</p>
                        </div>
                    @elseif ($event->isCheckinOpen())
                        <p class="text-xs text-ink/80">Masukkan kode check-in yang ditampilkan penyelenggara di layar acara. Keterlambatan dihitung otomatis oleh server.</p>
                        <form method="POST" action="{{ route('peserta.tiket.checkin', $registration) }}" class="flex flex-col sm:flex-row gap-2">@csrf
                            <div class="flex-1">
                                <label for="checkin_code" class="sr-only">Kode Check-in</label>
                                <input id="checkin_code" type="text" name="checkin_code" value="{{ old('checkin_code') }}" required maxlength="16" placeholder="CHK-XXXXXX" autocomplete="off" class="w-full px-3.5 py-2.5 text-sm font-mono font-bold uppercase tracking-wider bg-white border-2 border-ink focus:bg-volt/15 focus:outline-none">
                            </div>
                            <button class="px-5 py-2.5 bg-ink text-paper border-2 border-ink text-xs font-bold">Check-in Sekarang</button>
                        </form>
                        @error('checkin_code') <p class="text-xs font-mono text-rose-700">{{ $message }}</p> @enderror
                    @else
                        <div class="bg-white border-2 border-dashed border-ink p-5 text-center space-y-1">
                            <strong class="block font-display text-xl uppercase">Check-in Belum Dibuka</strong>
                            <p class="text-xs text-ink/70">Halaman ini akan menampilkan formulir check-in saat penyelenggara membuka sesi check-in.</p>
                        </div>
                    @endif
                </div>
            </section>

            @if ($event->is_competition)
                <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
                    <div class="px-4 py-3 bg-ink text-paper border-b-2 border-ink flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-display text-xl uppercase">Pengumpulan Karya</h2>
                        <span class="font-mono text-[10px] text-stone-300">Batas: {{ $event->submission_deadline?->translatedFormat('d M Y, H:i') ?? '-' }} WIB</span>
                    </div>
                    <div class="p-4 space-y-4">
                        @if ($submission)
                            <div class="bg-white border-2 border-ink p-3.5 space-y-2 text-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <strong class="font-display text-xl uppercase">{{ $submission->title }}</strong>
                                    <span class="font-mono text-[10px] px-2 py-0.5 bg-volt border border-ink font-bold">TERKIRIM</span>
                                </div>
                                @if ($submission->description)<p class="text-ink/75 whitespace-pre-line">{{ $submission->description }}</p>@endif
                                <div class="font-mono text-[11px] space-y-1">
                                    <div>Demo: <a href="{{ $submission->live_url }}" target="_blank" rel="noopener noreferrer" class="underline break-all">{{ $submission->live_url }}</a></div>
                                    <div>Repo: <a href="{{ $submission->repo_url }}" target="_blank" rel="noopener noreferrer" class="underline break-all">{{ $submission->repo_url }}</a></div>
                                </div>
                                @if ($submission->zip_path)
                                    <a href="{{ route('peserta.zip.download', $submission) }}" class="inline-block px-3 py-1.5 bg-white border-2 border-ink text-xs font-bold">Unduh ZIP ({{ $submission->zip_original_name }})</a>
                                @endif
                            </div>
                        @endif

                        @if ($registration->isActive() && $event->canAcceptSubmission())
                            <form method="POST" action="{{ route('peserta.karya.store', $registration) }}" enctype="multipart/form-data" class="space-y-3">@csrf
                                <h3 class="font-mono text-xs font-bold uppercase">{{ $submission ? 'Perbarui Karya' : 'Kirim Karya Baru' }}</h3>
                                <div>
                                    <label for="title" class="block text-xs font-mono font-bold uppercase mb-1">Judul Karya *</label>
                                    <input id="title" type="text" name="title" value="{{ old('title', $submission?->title) }}" required maxlength="150" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                                    @error('title') <p class="text-xs font-mono text-rose-700 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="description" class="block text-xs font-mono font-bold uppercase mb-1">Deskripsi Singkat</label>
                                    <textarea id="description" name="description" rows="2" maxlength="1000" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">{{ old('description', $submission?->description) }}</textarea>
                                    @error('description') <p class="text-xs font-mono text-rose-700 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="live_url" class="block text-xs font-mono font-bold uppercase mb-1">Link Demo *</label>
                                        <input id="live_url" type="url" name="live_url" value="{{ old('live_url', $submission?->live_url) }}" required placeholder="https://..." class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                                        @error('live_url') <p class="text-xs font-mono text-rose-700 mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="repo_url" class="block text-xs font-mono font-bold uppercase mb-1">Link Repository *</label>
                                        <input id="repo_url" type="url" name="repo_url" value="{{ old('repo_url', $submission?->repo_url) }}" required placeholder="https://github.com/..." class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                                        @error('repo_url') <p class="text-xs font-mono text-rose-700 mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div>
                                    <label for="zip_file" class="block text-xs font-mono font-bold uppercase mb-1">File ZIP Karya (Opsional, maks. 10 MB)</label>
                                    <input id="zip_file" type="file" name="zip_file" accept=".zip,application/zip" class="block w-full text-xs font-mono bg-white border-2 border-ink p-2">
                                    @error('zip_file') <p class="text-xs font-mono text-rose-700 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <button class="px-5 py-2.5 bg-volt hover:bg-lime-300 border-2 border-ink shadow-hard-sm text-xs font-bold">{{ $submission ? 'Simpan Perubahan Karya' : 'Kirim Karya' }}</button>
                            </form>
                        @else
                            <div class="bg-kraft/25 border-2 border-ink p-3.5 text-xs">
                                <strong>Pengumpulan karya terkunci.</strong>
                                {{ $registration->isActive() ? 'Batas waktu pengumpulan sudah lewat atau event belum/tidak menerima karya.' : 'Pendaftaranmu tidak aktif.' }}
                            </div>
                        @endif
                    </div>
                </section>
            @endif
        </div>

        <aside class="lg:col-span-5 space-y-5">
            @if ($event->is_competition && $event->is_result_published && $score)
                <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
                    <div class="px-4 py-3 bg-volt border-b-2 border-ink">
                        <h2 class="font-display text-xl uppercase">Hasil Penilaian Juri</h2>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="bg-ink text-volt border-2 border-ink p-4 text-center">
                            <span class="block font-mono text-[10px] uppercase text-paper/70">Skor Akhir</span>
                            <strong class="font-display text-5xl leading-none">{{ number_format((float) $score->total, 2) }}</strong>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-white border-2 border-ink p-2.5"><span class="block font-mono text-[10px] uppercase text-ink/55">Inovasi (25%)</span><strong>{{ $score->innovation }}</strong></div>
                            <div class="bg-white border-2 border-ink p-2.5"><span class="block font-mono text-[10px] uppercase text-ink/55">Fungsionalitas (35%)</span><strong>{{ $score->functionality }}</strong></div>
                            <div class="bg-white border-2 border-ink p-2.5"><span class="block font-mono text-[10px] uppercase text-ink/55">Kualitas Kode (20%)</span><strong>{{ $score->code_quality }}</strong></div>
                            <div class="bg-white border-2 border-ink p-2.5"><span class="block font-mono text-[10px] uppercase text-ink/55">Presentasi (20%)</span><strong>{{ $score->presentation }}</strong></div>
                        </div>
                        @if ($score->participant_feedback)
                            <div class="bg-white border-2 border-ink p-3 text-xs">
                                <span class="block font-mono text-[10px] font-bold uppercase text-ink/55 mb-1">Umpan Balik Juri</span>
                                <p class="whitespace-pre-line">{{ $score->participant_feedback }}</p>
                            </div>
                        @endif
                        <a href="{{ route('peserta.hasil.index') }}" class="block text-center px-4 py-2 bg-white border-2 border-ink text-xs font-bold">Lihat Papan Peringkat &rarr;</a>
                    </div>
                </section>
            @elseif ($event->is_competition)
                <section class="bg-paper border-2 border-ink shadow-hard p-4 space-y-2">
                    <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-kraft/40 border border-ink">// HASIL_BELUM_DIUMUMKAN</span>
                    <h2 class="font-display text-2xl uppercase leading-none">HASIL MASIH TERKUNCI</h2>
                    <p class="text-xs text-ink/75">Skor dan umpan balik juri akan tampil setelah penyelenggara mempublikasikan hasil kompetisi.</p>
                </section>
            @endif

            <section class="bg-paper border-2 border-ink shadow-hard p-4 space-y-2 text-xs">
                <h2 class="font-display text-xl uppercase">Informasi Event</h2>
                <p>{{ $event->description }}</p>
                <p class="font-mono text-[11px] text-ink/65">Kode Event: {{ $event->event_code }}</p>
                <a href="{{ route('events.show', $event) }}" class="inline-block px-3 py-2 bg-white border-2 border-ink text-xs font-bold">Halaman Publik Event</a>
                @if ($registration->canBeCancelled())
                    <form method="POST" action="{{ route('peserta.registration.cancel', $registration) }}" onsubmit="return confirm('Batalkan pendaftaran event ini?')">@csrf @method('DELETE')
                        <button class="w-full px-3 py-2 bg-rose-100 text-rose-800 border-2 border-rose-700 text-xs font-bold">Batalkan Pendaftaran</button>
                    </form>
                @endif
            </section>
        </aside>
    </div>
</div>
@endsection
