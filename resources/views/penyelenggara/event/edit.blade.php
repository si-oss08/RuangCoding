@extends('layouts.app')
@section('title', 'Edit Event — EventRuangCoding')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-paper border-2 border-ink shadow-hard-lg">
        <div class="px-5 py-3.5 bg-volt border-b-2 border-ink flex justify-between items-center gap-3">
            <h1 class="font-display text-xl uppercase">EDIT EVENT</h1>
            <span class="font-mono text-[11px] font-bold">{{ $event->event_code }}</span>
        </div>
        @include('penyelenggara.event._form', [
            'event' => $event,
            'action' => route('penyelenggara.event.update', $event),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
</div>
@endsection
