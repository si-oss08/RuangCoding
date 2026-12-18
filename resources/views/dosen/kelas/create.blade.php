@extends('layouts.app')
@section('title', 'Buat Kelas — RUANG NGODING')
@section('content')
<div class="max-w-md mx-auto px-4 py-10">
    <div class="bg-paper border-2 border-ink shadow-hard-lg">
        <div class="px-5 py-3.5 bg-volt border-b-2 border-ink flex justify-between items-center">
            <h1 class="font-display text-xl uppercase">BUAT KELAS BARU</h1>
            <a href="{{ route('dosen.dashboard') }}" class="text-xs font-mono underline">Batal</a>
        </div>
        <form method="POST" action="{{ route('dosen.kelas.store') }}" class="p-5 space-y-4">
            @csrf
            <div><label class="block text-xs font-mono font-bold uppercase mb-1.5">Nama Kelas *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: 5.3 atau TI-A" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('name') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror</div>
            <div><label class="block text-xs font-mono font-bold uppercase mb-1.5">Mata Kuliah *</label>
                <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Contoh: Pemrograman Web Lanjut" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('subject') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror</div>
            <p class="text-[11px] font-mono text-ink/70 bg-kraft/25 p-2.5 border border-ink">Kode Kelas dibuat otomatis (minimal 6 karakter) dan dipakai mahasiswa sekali saat mendaftar.</p>
            <button class="w-full py-2.5 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold">Simpan Kelas</button>
        </form>
    </div>
</div>
@endsection
