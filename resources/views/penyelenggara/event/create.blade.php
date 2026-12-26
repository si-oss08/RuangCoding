@extends('layouts.app')
@section('title', 'Buat Event — EventRuangCoding')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-paper border-2 border-ink shadow-hard-lg">
        <div class="px-5 py-3.5 bg-volt border-b-2 border-ink flex justify-between items-center gap-3">
            <h1 class="font-display text-xl uppercase">BUAT EVENT BARU</h1>
            <a href="{{ route('penyelenggara.dashboard') }}" class="text-xs font-mono underline">Batal</a>
        </div>
        @include('penyelenggara.event._form', [
            'event' => null,
            'action' => route('penyelenggara.event.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Event',
        ])
    </div>
</div>
@endsection
