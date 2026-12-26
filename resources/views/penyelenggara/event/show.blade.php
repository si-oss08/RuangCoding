@extends('layouts.app')
@section('title', $event->title.' — Kelola Event — EventRuangCoding')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <nav class="flex flex-wrap items-center gap-2 text-xs font-mono">
        <a href="{{ route('penyelenggara.dashboard') }}" class="underline">&larr; Dashboard</a>
        <span>/</span>
        <span>Kelola Event</span>
    </nav>

    @if ($errors->any())
        <div class="bg-rose-100 border-2 border-rose-700 text-rose-900 px-4 py-3 text-xs font-mono space-y-1">
            @foreach ($errors->all() as $error)
                <div>&bull; {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink">{{ $event->category }}</span>
                    <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 border border-ink {{ $event->status === 'ongoing' ? 'bg-ink text-volt' : 'bg-white' }}">{{ $event->statusLabel() }}</span>
                    @if ($event->is_competition)
                        <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-400 border border-ink">Kompetisi</span>
                    @endif
                </div>
                <h1 class="font-display text-3xl sm:text-5xl uppercase leading-[0.95]">{{ $event->title }}</h1>
                <p class="font-mono text-[11px] text-ink/70">
                    Kode Event <strong>{{ $event->event_code }}</strong> &middot; {{ $event->starts_at->translatedFormat('d M Y, H:i') }} &middot; {{ $event->venue }} ({{ $event->modeLabel() }})
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if ($event->isPubliclyVisible())
                    <a href="{{ route('events.show', $event) }}" target="_blank" class="px-3 py-2 bg-white border-2 border-ink text-xs font-bold">Lihat Halaman Publik</a>
                @endif
                <a href="{{ route('penyelenggara.event.edit', $event) }}" class="px-3 py-2 bg-white border-2 border-ink text-xs font-bold">Edit Event</a>
                <form method="POST" action="{{ route('penyelenggara.event.publish', $event) }}">@csrf
                    <button class="px-3 py-2 bg-volt border-2 border-ink shadow-hard-sm text-xs font-bold">{{ $event->status === 'draft' ? 'Terbitkan ke Katalog' : ($event->status === 'published' ? 'Tarik ke Draft' : 'Status Terkunci') }}</button>
                </form>
            </div>
        </div>

        <div class="mt-5 pt-4 border-t-2 border-ink/20 grid grid-cols-2 lg:grid-cols-4 gap-2.5">
            <div class="bg-white border-2 border-ink p-3">
                <span class="block font-mono text-[10px] uppercase text-ink/55">Peserta Terkonfirmasi</span>
                <span class="font-display text-3xl leading-none">{{ $stats['participants'] }}</span>
            </div>
            <div class="bg-white border-2 border-ink p-3">
                <span class="block font-mono text-[10px] uppercase text-ink/55">Sudah Check-in</span>
                <span class="font-display text-3xl leading-none">{{ $stats['checked_in'] }}</span>
            </div>
            <div class="bg-white border-2 border-ink p-3">
                <span class="block font-mono text-[10px] uppercase text-ink/55">Karya Masuk</span>
                <span class="font-display text-3xl leading-none">{{ $stats['submissions'] }}</span>
            </div>
            <div class="bg-white border-2 border-ink p-3">
                <span class="block font-mono text-[10px] uppercase text-ink/55">Sudah Dinilai</span>
                <span class="font-display text-3xl leading-none">{{ $stats['scored'] }}</span>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-4 space-y-5">
            <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
                <div class="px-4 py-3 bg-ink text-paper border-b-2 border-ink flex items-center justify-between gap-2">
                    <h2 class="font-display text-xl uppercase">Check-in Peserta</h2>
                    <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 {{ $event->isCheckinOpen() ? 'bg-volt text-ink' : 'bg-stone-700 text-paper' }}">{{ $event->isCheckinOpen() ? 'OPEN' : 'CLOSED' }}</span>
                </div>
                <div class="p-4 space-y-3"
                     @if ($event->isCheckinOpen()) data-poll-url="{{ route('penyelenggara.event.status', $event) }}" @endif>
                    @if ($event->isCheckinOpen())
                        <p class="text-xs text-ink/75">Tampilkan kode ini di layar acara agar peserta dapat check-in:</p>
                        <div class="bg-ink text-volt border-2 border-ink p-4 text-center">
                            <span class="block font-mono text-[10px] uppercase text-paper/70 mb-1">Kode Check-in</span>
                            <strong class="block font-display text-4xl tracking-widest">{{ $event->checkin_code }}</strong>
                        </div>
                        <div class="bg-white border-2 border-ink p-3 text-center">
                            <span class="block font-mono text-[10px] uppercase text-ink/55">Sisa Waktu Check-in</span>
                            <span class="font-mono text-2xl font-extrabold" data-server-timer>{{ gmdate('H:i:s', $event->remainingCheckinSeconds()) }}</span>
                        </div>
                        <p class="font-mono text-[11px] text-ink/70">Dibuka {{ $event->checkin_opened_at?->format('H:i') }} &middot; ditutup {{ $event->checkin_closes_at?->format('H:i') }} &middot; batas terlambat {{ $event->late_threshold_minutes }} menit.</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('penyelenggara.checkin.projector', $event) }}" class="px-3 py-2 bg-volt border-2 border-ink text-xs font-bold">Buka Layar Proyektor</a>
                            <a href="{{ route('penyelenggara.monitoring.index', $event) }}" class="px-3 py-2 bg-white border-2 border-ink text-xs font-bold">Monitoring</a>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                            <form method="POST" action="{{ route('penyelenggara.checkin.rotate', $event) }}">@csrf
                                <button class="w-full px-3 py-2 bg-white hover:bg-stone-100 border-2 border-ink text-xs font-bold">Ganti Kode</button>
                            </form>
                            <form method="POST" action="{{ route('penyelenggara.checkin.extend', $event) }}" class="flex gap-1">@csrf
                                <input type="hidden" name="minutes" value="15">
                                <button class="w-full px-3 py-2 bg-white hover:bg-stone-100 border-2 border-ink text-xs font-bold">+15 Menit</button>
                            </form>
                        </div>
                        <form method="POST" action="{{ route('penyelenggara.checkin.close', $event) }}">@csrf
                            <button class="w-full px-3 py-2 bg-ink text-paper border-2 border-ink text-xs font-bold">Tutup Check-in Sekarang</button>
                        </form>
                    @else
                        <p class="text-xs text-ink/75">Buka sesi check-in. Peserta yang memasukkan kode setelah batas terlambat otomatis ditandai <strong>terlambat</strong>.</p>
                        <form method="POST" action="{{ route('penyelenggara.checkin.open', $event) }}" class="space-y-3">@csrf
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label for="duration_minutes" class="block text-[10px] font-mono font-bold uppercase mb-1">Durasi (menit)</label>
                                    <input id="duration_minutes" type="number" name="duration_minutes" min="5" max="1440" value="{{ old('duration_minutes', 30) }}" required class="w-full px-3 py-2 text-sm font-mono bg-white border-2 border-ink">
                                </div>
                                <div>
                                    <label for="late_threshold_minutes" class="block text-[10px] font-mono font-bold uppercase mb-1">Batas Terlambat</label>
                                    <input id="late_threshold_minutes" type="number" name="late_threshold_minutes" min="1" max="240" value="{{ old('late_threshold_minutes', $event->late_threshold_minutes ?? 15) }}" required class="w-full px-3 py-2 text-sm font-mono bg-white border-2 border-ink">
                                </div>
                            </div>
                            @error('checkin') <p class="text-xs font-mono text-rose-700">{{ $message }}</p> @enderror
                            <button class="w-full px-4 py-2.5 bg-volt hover:bg-lime-300 border-2 border-ink shadow-hard-sm text-xs font-bold">Buka Check-in</button>
                        </form>
                    @endif
                </div>
            </section>

            <section class="bg-paper border-2 border-ink shadow-hard p-4 space-y-3">
                <h2 class="font-display text-xl uppercase">Aksi Cepat</h2>
                <a href="{{ route('penyelenggara.monitoring.index', $event) }}" class="block px-3 py-2 bg-white border-2 border-ink text-xs font-bold">Monitoring Kehadiran &amp; Karya</a>
                <a href="{{ route('penyelenggara.export.xlsx', $event) }}" class="block px-3 py-2 bg-white border-2 border-ink text-xs font-bold">Unduh Rekap Excel</a>
                @if ($event->is_competition)
                    <form method="POST" action="{{ route('penyelenggara.event.publish-result', $event) }}">@csrf
                        <button class="w-full px-3 py-2 border-2 border-ink text-xs font-bold {{ $event->is_result_published ? 'bg-stone-200' : 'bg-amber-400' }}">
                            {{ $event->is_result_published ? 'Tarik Publikasi Hasil' : 'Publikasikan Hasil Kompetisi' }}
                        </button>
                    </form>
                    <p class="text-[11px] font-mono text-ink/65">{{ $event->is_result_published ? 'Hasil dan papan peringkat sudah terlihat oleh peserta.' : 'Hasil masih terkunci untuk peserta.' }}</p>
                @endif
                <form method="POST" action="{{ route('penyelenggara.event.destroy', $event) }}" onsubmit="return confirm('Hapus event beserta seluruh pendaftaran dan karya?')">@csrf @method('DELETE')
                    <button class="w-full px-3 py-2 bg-rose-100 text-rose-800 border-2 border-rose-700 text-xs font-bold">Hapus Event</button>
                </form>
            </section>
        </div>

        <div class="lg:col-span-8">
            <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
                <div class="px-4 py-3 bg-volt border-b-2 border-ink flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-display text-xl uppercase">Peserta Terdaftar ({{ $registrations->count() }})</h2>
                    <a href="{{ route('penyelenggara.monitoring.index', $event) }}" class="font-mono text-[11px] font-bold underline">Buka Monitoring &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs min-w-[760px]">
                        <thead>
                            <tr class="bg-ink text-paper font-mono text-[10px] uppercase">
                                <th class="py-2.5 px-3">Peserta</th>
                                <th class="py-2.5 px-3">Tiket</th>
                                <th class="py-2.5 px-3">Kehadiran</th>
                                <th class="py-2.5 px-3">Verifikasi</th>
                                <th class="py-2.5 px-3">Karya / Skor</th>
                                <th class="py-2.5 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-ink/15">
                            @forelse ($registrations as $registration)
                                <tr class="hover:bg-kraft/10 align-top">
                                    <td class="py-3 px-3">
                                        <strong class="block">{{ $registration->user->name }}</strong>
                                        <span class="font-mono text-[10px] text-ink/60">{{ $registration->user->npm ?? $registration->user->email }}</span>
                                    </td>
                                    <td class="py-3 px-3 font-mono text-[11px]">{{ $registration->ticket_code }}</td>
                                    <td class="py-3 px-3">
                                        <form method="POST" action="{{ route('penyelenggara.registration.attendance', $registration) }}" class="flex items-center gap-1.5">@csrf @method('PATCH')
                                            <select name="attendance_status" class="px-2 py-1 text-[11px] font-mono font-bold bg-white border-2 border-ink">
                                                @foreach (['belum_hadir' => 'Belum Hadir', 'hadir' => 'Hadir', 'terlambat' => 'Terlambat', 'tidak_hadir' => 'Tidak Hadir', 'izin' => 'Izin'] as $val => $label)
                                                    <option value="{{ $val }}" {{ $registration->attendance_status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button class="px-2 py-1 bg-white border-2 border-ink text-[10px] font-bold">Simpan</button>
                                        </form>
                                        <span class="block mt-1 font-mono text-[10px] text-ink/60">{{ $registration->checked_in_at ? 'Check-in '.$registration->checked_in_at->format('d/m H:i') : 'Belum check-in' }}</span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <form method="POST" action="{{ route('penyelenggara.registration.verify', $registration) }}">@csrf
                                            <button class="px-2 py-1 border-2 border-ink text-[10px] font-bold {{ $registration->attendance_verified_at ? 'bg-volt' : 'bg-white' }}">
                                                {{ $registration->attendance_verified_at ? 'Terverifikasi' : 'Verifikasi' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-3 px-3">
                                        @if ($event->is_competition)
                                            @if ($registration->submission)
                                                <strong class="block">{{ \Illuminate\Support\Str::limit($registration->submission->title, 28) }}</strong>
                                                <span class="block font-mono text-[10px] text-ink/60">{{ $registration->submission->submitted_at?->format('d/m H:i') }}</span>
                                            @else
                                                <span class="font-mono text-[10px] text-ink/55">Belum kirim karya</span>
                                            @endif
                                            @if ($registration->score)
                                                <span class="inline-block mt-1 font-mono text-[10px] font-bold px-1.5 py-0.5 bg-volt border border-ink">Skor {{ number_format((float) $registration->score->total, 2) }}</span>
                                            @endif
                                        @else
                                            <span class="font-mono text-[10px] text-ink/55">Event non-kompetisi</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="flex flex-col items-end gap-1.5">
                                            @if ($event->is_competition)
                                                <a href="{{ route('penyelenggara.skor.create', $registration) }}" class="px-2.5 py-1 bg-volt border-2 border-ink text-[10px] font-bold">{{ $registration->score ? 'Edit Skor' : 'Beri Skor' }}</a>
                                            @endif
                                            <form method="POST" action="{{ route('penyelenggara.akun.reset', $registration->user) }}">@csrf
                                                <input type="hidden" name="npm" value="{{ $registration->user->npm }}">
                                                <button class="px-2.5 py-1 bg-white border border-ink text-[10px] font-bold" title="Reset password peserta">Reset Password</button>
                                            </form>
                                            <form method="POST" action="{{ route('penyelenggara.registration.remove', $registration) }}" onsubmit="return confirm('Batalkan pendaftaran peserta ini?')">@csrf @method('DELETE')
                                                <button class="px-2.5 py-1 bg-rose-100 text-rose-800 border border-rose-700 text-[10px] font-bold">Batalkan</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center font-mono text-ink/60">Belum ada peserta terdaftar di event ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
