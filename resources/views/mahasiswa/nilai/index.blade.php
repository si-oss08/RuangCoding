@extends('layouts.app')
@section('title', 'Daftar Nilai — RUANG NGODING')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-paper border-2 border-ink shadow-hard p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b-2 border-ink pb-3">
            <div><span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink">NILAI PRIBADI ANDA</span>
                <h1 class="font-display text-3xl uppercase mt-1">{{ auth()->user()->name }}</h1></div>
            <div class="bg-ink text-volt font-mono font-extrabold text-3xl px-4 py-2 border-2 border-ink">{{ $myGrade ? number_format((float) $myGrade->total, 2) : '--' }}</div>
        </div>
        @if ($myGrade)
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 font-mono text-xs text-center">
                <div class="bg-white border-2 border-ink p-3"><span class="block text-ink/60 text-[10px]">FUNGSI (45%)</span><strong class="text-lg">{{ $myGrade->fungsi }}</strong></div>
                <div class="bg-white border-2 border-ink p-3"><span class="block text-ink/60 text-[10px]">KODE (20%)</span><strong class="text-lg">{{ $myGrade->kode }}</strong></div>
                <div class="bg-white border-2 border-ink p-3"><span class="block text-ink/60 text-[10px]">UI/UX (20%)</span><strong class="text-lg">{{ $myGrade->uiux }}</strong></div>
                <div class="bg-white border-2 border-ink p-3"><span class="block text-ink/60 text-[10px]">KREATIF (15%)</span><strong class="text-lg">{{ $myGrade->kreatif }}</strong></div>
            </div>
            @if ($myGrade->student_comment)
                <div class="p-3.5 bg-volt/40 border-2 border-ink text-xs">
                    <span class="font-mono font-bold uppercase block mb-1">Komentar Dosen (Hanya Terlihat oleh Anda):</span>
                    <p>{{ $myGrade->student_comment }}</p>
                </div>
            @endif
        @else
            <p class="text-xs font-mono text-ink/70">Nilai Anda belum diinput oleh dosen.</p>
        @endif
    </div>

    <div class="bg-paper border-2 border-ink shadow-hard overflow-hidden">
        <div class="p-4 border-b-2 border-ink bg-volt"><h2 class="font-display text-2xl uppercase">DAFTAR NILAI KELAS {{ $kelas->name }}</h2></div>
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse">
            <thead><tr class="bg-ink text-paper text-[11px] font-mono uppercase">
                <th class="py-3 px-4 w-14">No</th><th class="py-3 px-4">Nama</th><th class="py-3 px-4">NPM</th><th class="py-3 px-4 text-right">Nilai Akhir</th>
            </tr></thead>
            <tbody class="divide-y-2 divide-ink/20 text-sm">
                @foreach ($classmates as $idx => $c)
                    @php $isMe = $c->npm === auth()->user()->npm; @endphp
                    <tr class="{{ $isMe ? 'bg-volt/35 font-bold' : '' }}">
                        <td class="py-3 px-4 font-mono text-xs">{{ $idx + 1 }}</td>
                        <td class="py-3 px-4">{{ $c->name }} @if($isMe)<span class="ml-1 font-mono text-[10px] px-1 bg-ink text-volt">ANDA</span>@endif</td>
                        <td class="py-3 px-4 font-mono text-xs">{{ $c->npm }}</td>
                        <td class="py-3 px-4 text-right font-mono font-extrabold">{{ $c->total ? number_format((float) $c->total, 2) : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
</div>
@endsection
