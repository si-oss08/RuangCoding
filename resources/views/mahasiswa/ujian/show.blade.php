@extends('layouts.app')
@section('title', 'Ruang Ujian — RUANG NGODING')
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6"
     data-poll-url="{{ route('mahasiswa.ujian.status', $session) }}" data-on-close="reload">
    <section class="bg-paper border-2 border-ink shadow-hard p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="font-mono text-[11px] font-bold px-2 py-0.5 bg-volt border border-ink">KELAS {{ $session->kelas->name }}</span>
                <span class="font-mono text-[11px] font-bold px-2 py-0.5 bg-white border border-ink">
                    {{ $attempt ? strtoupper($attempt->attendanceLabel()) : 'BELUM MULAI' }}
                </span>
            </div>
            <h1 class="font-display text-3xl sm:text-4xl uppercase leading-none">{{ auth()->user()->name }}</h1>
            <p class="font-mono text-xs text-ink/75 mt-1">NPM: {{ auth()->user()->npm }} • {{ $session->kelas->subject }}</p>
        </div>
        <nav class="flex flex-wrap gap-2">
            <a href="{{ route('mahasiswa.ujian.show', $session) }}" class="px-4 py-2 border-2 border-ink bg-volt text-ink shadow-hard-sm text-xs font-bold">Ruang Ujian</a>
            <a href="{{ route('mahasiswa.nilai.index') }}" class="px-4 py-2 border-2 border-ink bg-white text-ink text-xs font-bold">Daftar Nilai</a>
        </nav>
    </section>

    @if (! $attempt || ! $attempt->started_at)
        <section class="bg-paper border-2 border-ink shadow-hard-lg p-6 sm:p-8 max-w-xl mx-auto text-center space-y-5">
            <span class="inline-block font-mono text-[11px] font-bold uppercase px-2.5 py-1 bg-volt border-2 border-ink">LOBI UJIAN // KELAS {{ $session->kelas->name }}</span>
            <h2 class="font-display text-4xl uppercase leading-none">
                {{ $session->isOpen() ? 'MASUKKAN KODE UJIAN' : 'UJIAN BELUM DIBUKA / SUDAH DITUTUP' }}
            </h2>
            <p class="text-xs sm:text-sm text-ink/80">
                {{ $session->isOpen() ? 'Masukkan kode ujian yang ditampilkan dosen di proyektor untuk mulai mengerjakan dan mencatat kehadiranmu.' : 'Silakan tunggu arahan dosen di kelas.' }}
            </p>
            @if ($session->isOpen())
                <form method="POST" action="{{ route('mahasiswa.ujian.start', $session) }}" class="space-y-4 pt-2">
                    @csrf
                    <input type="text" name="exam_code" required placeholder="CONTOH: UAS-ABCDEF" value="{{ old('exam_code') }}" class="w-full px-4 py-3 text-center font-mono font-extrabold text-xl uppercase tracking-widest bg-white border-2 border-ink focus:bg-volt/20 focus:outline-none">
                    @error('exam_code') <p class="text-xs text-rose-700 font-mono">{{ $message }}</p> @enderror
                    <button class="w-full py-3 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard font-bold text-sm">Mulai Ujian Sekarang</button>
                </form>
            @endif
        </section>
    @else
        @php
            $remaining = $session->remainingSecondsFor($attempt);
            $locked = ! $session->isOpen() || $remaining <= 0;
        @endphp
        <div class="bg-ink text-paper border-2 border-ink shadow-hard p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="font-mono text-[10px] font-bold px-2 py-0.5 {{ $attempt->attendance_status === 'terlambat' ? 'bg-amber-400 text-ink' : 'bg-volt text-ink' }} uppercase">
                        {{ $attempt->attendance_status === 'terlambat' ? 'TERLAMBAT (>10 MNT)' : 'HADIR TEPAT WAKTU' }}
                    </span>
                    <span class="font-mono text-[10px] text-stone-400">MULAI: {{ $attempt->started_at->format('H:i:s') }}</span>
                    @if ($attempt->extra_minutes > 0) <span class="font-mono text-[10px] font-bold text-volt">+{{ $attempt->extra_minutes }} MNT EXTRA</span> @endif
                </div>
                <p class="text-xs text-stone-300">Waktu dihitung serentak dari server dan tetap berjalan jika halaman di-refresh.</p>
            </div>
            <div class="text-left sm:text-right shrink-0">
                <span class="block font-mono text-[10px] uppercase text-stone-400">{{ $locked ? 'WAKTU HABIS / TERKUNCI' : 'SISA WAKTU' }}</span>
                <div data-server-timer class="font-mono font-extrabold text-4xl {{ $locked ? 'text-rose-400' : 'text-volt' }}">{{ gmdate('H:i:s', $remaining) }}</div>
            </div>
        </div>

        @if ($attempt->submission)
            <div class="bg-volt border-2 border-ink shadow-hard p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 font-mono text-xs sm:text-sm font-extrabold">✓ BERHASIL TERKIRIM</div>
                <span class="font-mono text-xs font-bold">Jam kirim terakhir: {{ $attempt->submission->submitted_at->format('H:i:s') }}</span>
            </div>
        @endif

        <div class="bg-paper border-2 border-ink shadow-hard p-5 sm:p-6">
            <h2 class="font-display text-2xl sm:text-3xl uppercase mb-1">FORM PENGUMPULAN HASIL</h2>
            <p class="text-xs text-ink/75 mb-5">{{ $locked ? 'Waktu telah habis. Pengumpulan sudah terkunci.' : 'Kamu dapat memperbarui tautan selama sisa waktu masih ada.' }}</p>

            <form method="POST" action="{{ route('mahasiswa.pengumpulan.store', $attempt) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div><label class="block text-xs font-mono font-bold uppercase mb-1">Judul Web *</label>
                    <input type="text" name="title" required {{ $locked ? 'disabled' : '' }} value="{{ old('title', $attempt->submission?->title) }}" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink disabled:bg-stone-200 focus:outline-none">
                    @error('title') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-xs font-mono font-bold uppercase mb-1">Link Web Hosting *</label>
                        <input type="url" name="live_url" required {{ $locked ? 'disabled' : '' }} value="{{ old('live_url', $attempt->submission?->live_url) }}" placeholder="https://namaproyek.vercel.app" class="w-full px-3.5 py-2 text-xs font-mono bg-white border-2 border-ink disabled:bg-stone-200 focus:outline-none">
                        @error('live_url') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror</div>
                    <div><label class="block text-xs font-mono font-bold uppercase mb-1">Link Repository *</label>
                        <input type="url" name="repo_url" required {{ $locked ? 'disabled' : '' }} value="{{ old('repo_url', $attempt->submission?->repo_url) }}" placeholder="https://github.com/user/repo" class="w-full px-3.5 py-2 text-xs font-mono bg-white border-2 border-ink disabled:bg-stone-200 focus:outline-none">
                        @error('repo_url') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror</div>
                </div>
                <div><label class="block text-xs font-mono font-bold uppercase mb-1">File ZIP Kode (Opsional — maks. 10 MB)</label>
                    <input type="file" name="zip_file" accept=".zip" {{ $locked ? 'disabled' : '' }} class="w-full px-3 py-2 text-xs font-mono bg-white border-2 border-ink disabled:bg-stone-200">
                    @error('zip_file') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
                    @if ($attempt->submission?->zip_path)
                        <p class="text-[11px] font-mono mt-1">ZIP tersimpan: <a href="{{ route('mahasiswa.zip.download', $attempt->submission) }}" class="underline font-bold">{{ $attempt->submission->zip_original_name }}</a> ({{ ceil($attempt->submission->zip_size / 1024) }} KB)</p>
                    @endif
                </div>
                @if (! $locked)
                    <div class="pt-2"><button class="px-6 py-2.5 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm font-bold text-xs sm:text-sm">Kumpulkan / Perbarui</button></div>
                @endif
            </form>
        </div>
    @endif
</div>
@endsection
