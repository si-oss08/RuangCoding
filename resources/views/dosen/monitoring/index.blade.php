@extends('layouts.app')
@section('title', 'Pemantauan Ujian — RUANG NGODING')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6"
     data-poll-url="{{ route('dosen.sesi.status', $session) }}">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('dosen.kelas.show', $session->kelas) }}" class="text-xs font-mono underline">← Kelas {{ $session->kelas->name }}</a>
            <h1 class="font-display text-3xl sm:text-4xl uppercase mt-1">PEMANTAUAN &amp; PENILAIAN</h1>
            <p class="text-xs text-ink/75 font-mono mt-1">Sesi #{{ $session->id }} • Kode {{ $session->exam_code }} • Status {{ strtoupper($session->status) }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('dosen.export.xlsx', $session) }}" class="px-3.5 py-2 bg-volt border-2 border-ink shadow-hard-sm text-xs font-mono font-bold">Export Excel (.xlsx)</a>
            <form method="POST" action="{{ route('dosen.monitoring.extra-class', $session) }}" class="flex items-center gap-2">@csrf
                <input type="number" name="minutes" value="5" min="1" max="240" class="w-16 px-2 py-1.5 text-xs font-mono bg-white border-2 border-ink">
                <button class="px-3 py-2 bg-white border-2 border-ink text-xs font-bold">+ Menit Semua</button>
            </form>
        </div>
    </div>

    <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse min-w-[960px]">
            <thead><tr class="bg-ink text-paper text-[11px] font-mono uppercase tracking-wider">
                <th class="py-3 px-4">Mahasiswa &amp; NPM</th><th class="py-3 px-3">Kehadiran</th><th class="py-3 px-3">Jam Mulai</th>
                <th class="py-3 px-3">Pengumpulan</th><th class="py-3 px-3 text-center">Extra Waktu</th>
                <th class="py-3 px-3 text-center bg-volt text-ink font-bold">Nilai Akhir</th><th class="py-3 px-4 text-right">Aksi</th>
            </tr></thead>
            <tbody class="divide-y-2 divide-ink/20 text-xs sm:text-sm">
                @foreach ($session->kelas->mahasiswa as $m)
                    @php
                        $attempt = $session->attempts->firstWhere('user_id', $m->id);
                        $sub = $attempt?->submission;
                        $grade = $attempt?->grade;
                    @endphp
                    <tr class="hover:bg-kraft/15">
                        <td class="py-3 px-4"><div class="font-bold">{{ $m->name }}</div><div class="font-mono text-[11px] text-ink/70">{{ $m->npm }}</div></td>
                        <td class="py-3 px-3">
                            @if ($attempt)
                                <form method="POST" action="{{ route('dosen.attempt.attendance', $attempt) }}" class="flex flex-wrap items-center gap-1">@csrf @method('PATCH')
                                    <select name="attendance_status" class="text-[11px] font-mono font-bold border-2 border-ink bg-white px-2 py-1">
                                        @foreach(['hadir'=>'Hadir','terlambat'=>'Terlambat','tidak_hadir'=>'Tidak Hadir','izin_sakit'=>'Izin/Sakit'] as $val=>$label)
                                            <option value="{{ $val }}" {{ $attempt->attendance_status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button class="px-1.5 py-0.5 text-[10px] font-mono font-bold bg-white border border-ink">Simpan</button>
                                </form>
                                <form method="POST" action="{{ route('dosen.attempt.verify', $attempt) }}">@csrf
                                    <button class="mt-1 font-mono text-[10px] font-bold {{ $attempt->attendance_verified_at ? 'bg-volt border border-ink px-1.5' : 'underline' }}">
                                        {{ $attempt->attendance_verified_at ? '✓ Terverifikasi' : 'Verifikasi' }}
                                    </button>
                                </form>
                            @else
                                <span class="font-mono text-ink/60">Belum ada attempt</span>
                            @endif
                        </td>
                        <td class="py-3 px-3 font-mono">{{ $attempt?->started_at?->format('H:i:s') ?? '-' }}</td>
                        <td class="py-3 px-3">
                            @if ($sub)
                                <span class="inline-block px-2 py-0.5 font-mono text-[10px] font-bold bg-volt border border-ink">SUDAH</span>
                                <span class="block font-mono text-[10px] text-ink/70 mt-0.5">{{ $sub->submitted_at->format('H:i:s') }}</span>
                                <div class="flex flex-wrap gap-1 mt-1">
                                    <a href="{{ $sub->live_url }}" target="_blank" rel="noopener noreferrer" class="font-mono text-[10px] underline">Live</a>
                                    <a href="{{ $sub->repo_url }}" target="_blank" rel="noopener noreferrer" class="font-mono text-[10px] underline">Repo</a>
                                    @if ($sub->zip_path)
                                        <a href="{{ route('mahasiswa.zip.download', $sub) }}" class="font-mono text-[10px] underline">ZIP</a>
                                    @endif
                                </div>
                            @else
                                <span class="inline-block px-2 py-0.5 font-mono text-[10px] font-bold bg-rose-100 border border-rose-700 text-rose-800">BELUM</span>
                            @endif
                        </td>
                        <td class="py-3 px-3 text-center">
                            <div class="font-mono text-[11px] font-bold mb-1">+{{ $attempt?->extra_minutes ?? 0 }} mnt</div>
                            @if ($attempt)
                                <div class="inline-flex gap-1">
                                    @foreach([5,10,15] as $min)
                                        <form method="POST" action="{{ route('dosen.attempt.extra', $attempt) }}">@csrf
                                            <input type="hidden" name="minutes" value="{{ $min }}">
                                            <button class="px-1.5 py-0.5 text-[10px] font-mono font-bold bg-white border border-ink hover:bg-volt">+{{ $min }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="py-3 px-3 text-center bg-volt/30 border-x border-ink/20 font-mono font-extrabold">{{ $grade ? number_format((float) $grade->total, 2) : '-' }}</td>
                        <td class="py-3 px-4 text-right">
                            @if ($attempt)
                                <a href="{{ route('dosen.nilai.create', $attempt) }}" class="px-3 py-1.5 {{ $grade ? 'bg-white' : 'bg-volt' }} border-2 border-ink shadow-hard-sm text-xs font-bold">{{ $grade ? 'Edit Nilai' : 'Nilai' }}</a>
                            @else
                                <span class="text-ink/50">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
    </section>
</div>
@endsection
