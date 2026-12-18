@extends('layouts.app')
@section('title', 'Daftar Mahasiswa — RUANG NGODING')
@section('content')
<div class="max-w-md mx-auto px-4 py-10">
    <div class="bg-paper border-2 border-ink shadow-hard-lg">
        <div class="px-5 py-3.5 bg-volt border-b-2 border-ink font-display text-xl uppercase">DAFTAR MAHASISWA</div>
        <form method="POST" action="{{ route('register.store') }}" class="p-5 space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-mono font-bold uppercase mb-1">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('name') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-mono font-bold uppercase mb-1">NPM (1 NPM = 1 Akun) *</label>
                <input type="text" name="npm" value="{{ old('npm') }}" required pattern="[0-9]{6,20}" class="w-full px-3.5 py-2 text-sm font-mono bg-white border-2 border-ink focus:outline-none">
                @error('npm') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-mono font-bold uppercase mb-1">Kode Kelas (Dari Dosen) *</label>
                <input type="text" name="class_code" value="{{ old('class_code') }}" required class="w-full px-3.5 py-2 text-sm font-mono uppercase bg-white border-2 border-ink focus:outline-none">
                @error('class_code') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-mono font-bold uppercase mb-1">Password * (min. 8 karakter)</label>
                <input type="password" name="password" required minlength="8" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('password') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-mono font-bold uppercase mb-1">Ulangi Password *</label>
                <input type="password" name="password_confirmation" required minlength="8" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
            </div>
            <button class="w-full py-2.5 px-4 text-xs font-bold text-ink bg-volt hover:bg-lime-300 border-2 border-ink shadow-hard-sm">Daftar & Masuk</button>
            <p class="text-[11px] font-mono text-center"><a href="{{ route('login') }}" class="underline font-bold">Sudah punya akun? Masuk</a></p>
        </form>
    </div>
</div>
@endsection
