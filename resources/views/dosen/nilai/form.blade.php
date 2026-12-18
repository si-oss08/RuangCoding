@extends('layouts.app')
@section('title', 'Penilaian '.$attempt->user->name.' — RUANG NGODING')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="bg-paper border-2 border-ink shadow-hard-lg overflow-hidden">
        <div class="px-5 py-4 bg-ink text-paper border-b-2 border-ink">
            <span class="text-[10px] font-mono font-bold uppercase px-2 py-0.5 bg-volt text-ink">FORM_PENILAIAN_DOSEN</span>
            <h1 class="font-display text-2xl uppercase mt-1">{{ $attempt->user->name }}</h1>
            <p class="text-xs font-mono text-stone-300">NPM: {{ $attempt->user->npm }} • Sesi #{{ $attempt->session_id }}</p>
        </div>
        <form method="POST" action="{{ route('dosen.nilai.store', $attempt) }}" class="p-5 space-y-4"
              x-data="{
                fungsi: {{ (int) old('fungsi', $attempt->grade?->fungsi ?? 0) }},
                kode: {{ (int) old('kode', $attempt->grade?->kode ?? 0) }},
                uiux: {{ (int) old('uiux', $attempt->grade?->uiux ?? 0) }},
                kreatif: {{ (int) old('kreatif', $attempt->grade?->kreatif ?? 0) }},
                clamp(v){ return Math.min(100, Math.max(0, Number(v)||0)) },
                get total(){ return (this.clamp(this.fungsi)*0.45 + this.clamp(this.kode)*0.20 + this.clamp(this.uiux)*0.20 + this.clamp(this.kreatif)*0.15).toFixed(2) }
              }">
            @csrf
            @if ($attempt->submission)
                <div class="p-3 bg-kraft/30 border-2 border-ink text-xs flex flex-wrap items-center gap-2">
                    <span class="font-mono font-bold">KIRIMAN: {{ $attempt->submission->title }}</span>
                    <a href="{{ $attempt->submission->live_url }}" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1 bg-volt border border-ink font-mono font-bold">Live Web</a>
                    <a href="{{ $attempt->submission->repo_url }}" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1 bg-white border border-ink font-mono font-bold">Repository</a>
                </div>
            @else
                <p class="text-xs font-mono text-rose-800">Mahasiswa belum mengumpulkan tautan karya.</p>
            @endif

            @foreach([
                ['fungsi','Fungsionalitas','45%','0.45'],
                ['kode','Kualitas Kode','20%','0.20'],
                ['uiux','UI/UX & Responsif','20%','0.20'],
                ['kreatif','Kreativitas','15%','0.15'],
            ] as $c)
                <div class="p-3 border-2 border-ink bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div><span class="font-bold text-xs sm:text-sm">{{ $loop->iteration }}. {{ $c[1] }}</span>
                        <span class="ml-1.5 text-[11px] font-mono font-bold px-1.5 py-0.5 bg-volt border border-ink">{{ $c[2] }}</span></div>
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-[11px]">+<strong x-text="(clamp({{ $c[0] }}) * {{ $c[3] }}).toFixed(2)"></strong></span>
                        <input type="number" name="{{ $c[0] }}" x-model="{{ $c[0] }}" min="0" max="100" step="1" required value="{{ old($c[0], $attempt->grade?->{$c[0]} ?? 0) }}" class="w-16 px-2 py-1 text-center font-mono font-bold bg-paper border-2 border-ink">
                        @error($c[0]) <p class="text-xs text-rose-700 font-mono">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endforeach

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div><label class="block text-[11px] font-mono font-bold uppercase mb-1">Catatan Dosen (Privat)</label>
                    <textarea name="dosen_note" rows="2" class="w-full px-3 py-2 text-xs bg-white border-2 border-ink">{{ old('dosen_note', $attempt->grade?->dosen_note) }}</textarea></div>
                <div><label class="block text-[11px] font-mono font-bold uppercase mb-1">Komentar untuk Mahasiswa</label>
                    <textarea name="student_comment" rows="2" class="w-full px-3 py-2 text-xs bg-white border-2 border-ink">{{ old('student_comment', $attempt->grade?->student_comment) }}</textarea></div>
            </div>

            <div class="bg-ink text-paper p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-2 border-ink">
                <div><span class="text-[10px] font-mono uppercase text-stone-400 block">NILAI_AKHIR_OTOMATIS</span>
                    <div class="flex items-baseline gap-2"><span class="font-mono font-extrabold text-3xl text-volt" x-text="total"></span><span class="font-mono text-xs text-stone-400">/ 100.00</span></div></div>
                <div class="flex gap-2">
                    <a href="{{ route('dosen.monitoring.index', $attempt->session) }}" class="px-3.5 py-2 text-xs font-bold text-paper bg-stone-800 border border-stone-600">Batal</a>
                    <button class="px-4 py-2 text-xs font-bold text-ink bg-volt hover:bg-lime-300 border-2 border-volt">Simpan Nilai</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
