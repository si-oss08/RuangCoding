@extends('layouts.app')
@section('title', 'Kelas '.$kelas->name.' — RUANG NGODING')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="flex flex-wrap items-center gap-2 text-xs font-mono">
        <a href="{{ route('dosen.dashboard') }}" class="underline">← Dashboard</a><span>/</span><span>Kelas {{ $kelas->name }}</span>
    </div>

    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b-2 border-ink">
            <div>
                <span class="font-mono text-[11px] font-bold uppercase text-ink/70">{{ $kelas->subject }}</span>
                <h1 class="font-display text-3xl sm:text-4xl uppercase leading-none mt-1">KELAS {{ $kelas->name }}</h1>
            </div>
            <div class="bg-volt border-2 border-ink px-3 py-1.5 flex items-center gap-2">
                <div><span class="block font-mono text-[9px] uppercase text-ink/70">KODE KELAS</span>
                    <span class="font-mono font-extrabold text-sm">{{ $kelas->class_code }}</span></div>
                <button type="button" data-copy="{{ $kelas->class_code }}" class="px-2 py-0.5 bg-white border border-ink text-xs font-mono font-bold">Salin</button>
            </div>
        </div>

        <div class="pt-4 grid grid-cols-2 sm:grid-cols-4 gap-2.5">
            <div class="bg-white border-2 border-ink p-2.5"><span class="block font-mono text-[10px] text-ink/60 uppercase">Terdaftar</span><span class="font-display text-2xl">{{ $kelas->mahasiswa->count() }}</span></div>
            <div class="bg-white border-2 border-ink p-2.5"><span class="block font-mono text-[10px] text-ink/60 uppercase">Sesi Ujian</span><span class="font-display text-2xl">{{ $kelas->sessions->count() }}</span></div>
            <div class="bg-white border-2 border-ink p-2.5"><span class="block font-mono text-[10px] text-ink/60 uppercase">Sesi Open</span><span class="font-display text-2xl">{{ $kelas->sessions->where('status','open')->count() }}</span></div>
            <div class="bg-white border-2 border-ink p-2.5"><span class="block font-mono text-[10px] text-ink/60 uppercase">Nilai</span><span class="font-display text-2xl">{{ $kelas->sessions->sum(fn($s) => $s->attempts()->whereHas('grade')->count()) }}</span></div>
        </div>

        <div class="pt-5 flex flex-wrap items-center gap-2 border-t-2 border-ink mt-5">
            <a href="{{ route('dosen.kelas.edit', $kelas) }}" class="px-3.5 py-2 bg-white border-2 border-ink text-xs font-bold">Ubah Kelas</a>
            <form method="POST" action="{{ route('dosen.kelas.publish', $kelas) }}">@csrf
                <button class="px-3.5 py-2 border-2 border-ink shadow-hard-sm text-xs font-bold {{ $kelas->is_published ? 'bg-volt' : 'bg-white' }}">
                    {{ $kelas->is_published ? 'Tarik Publikasi Nilai' : 'Publikasikan Nilai Kelas' }}
                </button>
            </form>
            <form method="POST" action="{{ route('dosen.kelas.destroy', $kelas) }}" onsubmit="return confirm('Hapus kelas ini beserta semua sesi?')">@csrf @method('DELETE')
                <button class="px-3.5 py-2 bg-ink text-paper border-2 border-ink text-xs font-bold">Hapus Kelas</button>
            </form>
        </div>
    </section>

    <section class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
        <h2 class="font-display text-2xl uppercase mb-3">BUKA UJIAN BARU</h2>
        @if ($kelas->activeSession())
            <p class="text-sm font-mono mb-3">Sesi open: <strong>{{ $kelas->activeSession()->exam_code }}</strong></p>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dosen.sesi.projector', $kelas->activeSession()) }}" class="px-4 py-2 bg-volt border-2 border-ink shadow-hard-sm text-xs font-bold">Mode Proyektor</a>
                <a href="{{ route('dosen.monitoring.index', $kelas->activeSession()) }}" class="px-4 py-2 bg-white border-2 border-ink text-xs font-bold">Pantau Ujian</a>
                <form method="POST" action="{{ route('dosen.sesi.close', $kelas->activeSession()) }}">@csrf
                    <button class="px-4 py-2 bg-rose-700 text-paper border-2 border-ink text-xs font-bold">Tutup Ujian</button>
                </form>
            </div>
        @else
            <form method="POST" action="{{ route('dosen.sesi.open', $kelas) }}" class="flex flex-wrap items-end gap-3">
                @csrf
                <div><label class="block text-xs font-mono font-bold uppercase mb-1">Durasi (menit)</label>
                    <select name="duration_minutes" class="px-3 py-2 text-sm font-mono font-bold bg-white border-2 border-ink">
                        @foreach([60,90,120,150] as $d)<option value="{{ $d }}" {{ $d === 90 ? 'selected' : '' }}>{{ $d }} menit</option>@endforeach
                    </select></div>
                <button class="px-4 py-2 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold">Buka Ujian Sekarang</button>
                @error('session') <p class="text-xs text-rose-700 font-mono">{{ $message }}</p> @enderror
            </form>
        @endif
    </section>

    <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
        <div class="p-4 border-b-2 border-ink"><h2 class="font-display text-2xl uppercase">RIWAYAT SESI UJIAN</h2></div>
        <div class="overflow-x-auto"><table class="w-full text-left text-xs sm:text-sm min-w-[720px]">
            <thead><tr class="bg-ink text-paper font-mono text-[11px] uppercase">
                <th class="py-3 px-4">Sesi</th><th class="py-3 px-3">Kode Ujian</th><th class="py-3 px-3">Durasi</th><th class="py-3 px-3">Status</th><th class="py-3 px-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y-2 divide-ink/20">
                @forelse ($kelas->sessions->sortByDesc('id') as $s)
                    <tr>
                        <td class="py-3 px-4 font-mono">#{{ $s->id }} • {{ $s->opened_at?->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-3 font-mono font-bold">{{ $s->exam_code }}</td>
                        <td class="py-3 px-3 font-mono">{{ $s->duration_minutes }} mnt</td>
                        <td class="py-3 px-3 font-mono font-bold uppercase">{{ $s->status }}</td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('dosen.monitoring.index', $s) }}" class="px-2.5 py-1 bg-white border-2 border-ink text-xs font-bold">Pantau</a>
                            <a href="{{ route('dosen.export.xlsx', $s) }}" class="px-2.5 py-1 bg-volt border-2 border-ink text-xs font-bold">Export Excel</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center font-mono text-ink/60">Belum ada sesi ujian.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </section>

    <section class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
        <div class="p-4 border-b-2 border-ink"><h2 class="font-display text-2xl uppercase">AKUN MAHASISWA</h2></div>
        <div class="overflow-x-auto"><table class="w-full text-left text-xs sm:text-sm min-w-[640px]">
            <thead><tr class="bg-ink text-paper font-mono text-[11px] uppercase">
                <th class="py-3 px-4">Nama</th><th class="py-3 px-4">NPM</th><th class="py-3 px-4 text-right">Aksi Akun</th></tr></thead>
            <tbody class="divide-y-2 divide-ink/20">
                @forelse ($kelas->mahasiswa as $m)
                    <tr><td class="py-3 px-4 font-bold">{{ $m->name }}</td><td class="py-3 px-4 font-mono">{{ $m->npm }}</td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <form method="POST" action="{{ route('dosen.akun.reset', $m) }}" class="inline">@csrf
                                <input type="hidden" name="npm" value="{{ $m->npm }}">
                                <button class="px-2.5 py-1 bg-white border-2 border-ink text-xs font-mono font-bold">Reset Password</button></form>
                            <form method="POST" action="{{ route('dosen.akun.destroy', $m) }}" class="inline" onsubmit="return confirm('Hapus akun {{ $m->name }}?')">@csrf @method('DELETE')
                                <button class="px-2.5 py-1 bg-ink text-paper border-2 border-ink text-xs font-mono font-bold">Hapus</button></form>
                        </td></tr>
                @empty
                    <tr><td colspan="3" class="py-8 text-center font-mono text-ink/60">Belum ada mahasiswa mendaftar.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </section>
</div>
@endsection
