@extends('layouts.app')
@section('title', 'Edit Kelas — RUANG NGODING')
@section('content')
<div class="max-w-md mx-auto px-4 py-10">
    <div class="bg-paper border-2 border-ink shadow-hard-lg">
        <div class="px-5 py-3.5 bg-volt border-b-2 border-ink font-display text-xl uppercase">EDIT KELAS {{ $kelas->name }}</div>
        <form method="POST" action="{{ route('dosen.kelas.update', $kelas) }}" class="p-5 space-y-4">
            @csrf @method('PUT')
            <div><label class="block text-xs font-mono font-bold uppercase mb-1.5">Nama Kelas *</label>
                <input type="text" name="name" value="{{ old('name', $kelas->name) }}" required class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('name') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror</div>
            <div><label class="block text-xs font-mono font-bold uppercase mb-1.5">Mata Kuliah *</label>
                <input type="text" name="subject" value="{{ old('subject', $kelas->subject) }}" required class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('subject') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror</div>
            <div class="flex gap-2 pt-2 border-t-2 border-ink/20">
                <a href="{{ route('dosen.kelas.show', $kelas) }}" class="px-4 py-2 text-xs font-bold bg-white border-2 border-ink">Batal</a>
                <button class="px-4 py-2 text-xs font-bold bg-volt border-2 border-ink shadow-hard-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
