@extends('layouts.app')
@section('title', 'Monitoring — '.$event->title)
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5"
     @if ($event->isCheckinOpen()) data-poll-url="{{ route('penyelenggara.event.status', $event) }}" @endif>
    <nav class="flex flex-wrap items-center gap-2 text-xs font-mono">
        <a href="{{ route('penyelenggara.event.show', $event) }}" class="underline">&larr; Kelola Event</a>
        <span>/</span>
        <span>Monitoring</span>
    </nav>

    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
            <div>
                <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink">// MONITORING_EVENT</span>
                <h1 class="font-display text-3xl sm:text-4xl uppercase leading-none mt-2">{{ $event->title }}</h1>
                <p class="font-mono text-[11px] text-ink/70 mt-2">
                    {{ $registrations->count() }} peserta terkonfirmasi
                    @if ($event->isCheckinOpen())
                        &middot; check-in dibuka sampai {{ $event->checkin_closes_at?->format('H:i') }}
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if ($event->isCheckinOpen())
                    <span class="inline-flex items-center gap-2 px-3 py-2 bg-ink text-paper border-2 border-ink text-xs font-mono font-bold">
                        Sisa <span data-server-timer>{{ gmdate('H:i:s', $event->remainingCheckinSeconds()) }}</span>
                    </span>
                @endif
                <a href="{{ route('penyelenggara.export.xlsx', $event) }}" class="px-3 py-2 bg-white border-2 border-ink text-xs font-bold">Unduh Excel</a>
                <a href="{{ route('penyelenggara.event.show', $event) }}" class="px-3 py-2 bg-volt border-2 border-ink text-xs font-bold">Panel Event</a>
            </div>
        </div>
    </section>

    <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
        <div class="px-4 py-3 bg-ink text-paper border-b-2 border-ink flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-display text-xl uppercase">Daftar Kehadiran &amp; Karya</h2>
            <span class="font-mono text-[10px] uppercase">Verifikasi hanya menandai, tidak mengubah status kehadiran</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs min-w-[980px]">
                <thead>
                    <tr class="bg-kraft/30 border-b-2 border-ink font-mono text-[10px] uppercase">
                        <th class="py-2.5 px-3">Peserta</th>
                        <th class="py-2.5 px-3">Tiket</th>
                        <th class="py-2.5 px-3">Kehadiran</th>
                        <th class="py-2.5 px-3">Check-in</th>
                        <th class="py-2.5 px-3">Verifikasi</th>
                        <th class="py-2.5 px-3">Karya</th>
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
                                <span class="inline-block font-mono text-[10px] font-bold uppercase px-2 py-0.5 border border-ink
                                    {{ in_array($registration->attendance_status, ['hadir', 'terlambat'], true) ? 'bg-volt' : ($registration->attendance_status === 'tidak_hadir' ? 'bg-rose-100 text-rose-800' : 'bg-white') }}">
                                    {{ $registration->attendanceLabel() }}
                                </span>
                                <form method="POST" action="{{ route('penyelenggara.registration.attendance', $registration) }}" class="mt-2 flex items-center gap-1">@csrf @method('PATCH')
                                    <select name="attendance_status" class="px-2 py-1 text-[10px] font-mono bg-white border-2 border-ink">
                                        @foreach (['belum_hadir' => 'Belum Hadir', 'hadir' => 'Hadir', 'terlambat' => 'Terlambat', 'tidak_hadir' => 'Tidak Hadir', 'izin' => 'Izin'] as $val => $label)
                                            <option value="{{ $val }}" {{ $registration->attendance_status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button class="px-2 py-1 bg-white border-2 border-ink text-[10px] font-bold">Set</button>
                                </form>
                            </td>
                            <td class="py-3 px-3 font-mono text-[11px]">
                                {{ $registration->checked_in_at ? $registration->checked_in_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="py-3 px-3">
                                <form method="POST" action="{{ route('penyelenggara.registration.verify', $registration) }}">@csrf
                                    <button class="px-2.5 py-1 border-2 border-ink text-[10px] font-bold {{ $registration->attendance_verified_at ? 'bg-volt' : 'bg-white' }}">
                                        {{ $registration->attendance_verified_at ? 'Terverifikasi' : 'Verifikasi' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-3">
                                @if ($registration->submission)
                                    <strong class="block">{{ \Illuminate\Support\Str::limit($registration->submission->title, 32) }}</strong>
                                    <span class="font-mono text-[10px] text-ink/60">{{ $registration->submission->submitted_at?->format('d/m H:i') }}</span>
                                    @if ($registration->score)
                                        <span class="block mt-1 font-mono text-[10px] font-bold">Skor: {{ number_format((float) $registration->score->total, 2) }}</span>
                                    @endif
                                @else
                                    <span class="font-mono text-[10px] text-ink/55">{{ $event->is_competition ? 'Belum kirim karya' : 'Tidak ada karya' }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex flex-col items-end gap-1.5">
                                    @if ($event->is_competition)
                                        <a href="{{ route('penyelenggara.skor.create', $registration) }}" class="px-2.5 py-1 bg-volt border-2 border-ink text-[10px] font-bold">{{ $registration->score ? 'Edit Skor' : 'Beri Skor' }}</a>
                                    @endif
                                    @if ($registration->submission?->zip_path)
                                        <a href="{{ route('peserta.zip.download', $registration->submission) }}" class="px-2.5 py-1 bg-white border border-ink text-[10px] font-bold">Unduh ZIP</a>
                                    @endif
                                    <form method="POST" action="{{ route('penyelenggara.registration.remove', $registration) }}" onsubmit="return confirm('Batalkan pendaftaran peserta ini?')">@csrf @method('DELETE')
                                        <button class="px-2.5 py-1 bg-rose-100 text-rose-800 border border-rose-700 text-[10px] font-bold">Batalkan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center font-mono text-ink/60">Belum ada peserta terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
