@extends('layouts.app')
@section('title', 'Daftar Peserta — EventRuangCoding')
@section('content')
<div class="max-w-md mx-auto px-4 py-10">
    <div class="bg-paper border-2 border-ink shadow-hard-lg">
        <div class="px-5 py-3.5 bg-volt border-b-2 border-ink font-display text-xl uppercase">DAFTAR PESERTA</div>
        <form method="POST" action="{{ route('register.store') }}" class="p-5 space-y-3.5">
            @csrf
            <p class="text-[11px] font-mono text-ink/75 bg-kraft/25 border border-ink p-2.5">Satu akun peserta dapat digunakan untuk mendaftar berbagai event di EventRuangCoding.</p>
            <div>
                <label for="name" class="block text-xs font-mono font-bold uppercase mb-1">Nama Lengkap *</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('name') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-xs font-mono font-bold uppercase mb-1">Email *</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('email') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="npm" class="block text-xs font-mono font-bold uppercase mb-1">NPM / ID Peserta (Opsional)</label>
                <input id="npm" type="text" name="npm" value="{{ old('npm') }}" inputmode="numeric" pattern="[0-9]{6,20}" placeholder="6-20 digit angka" class="w-full px-3.5 py-2 text-sm font-mono bg-white border-2 border-ink focus:outline-none">
                @error('npm') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-xs font-mono font-bold uppercase mb-1">Password * (min. 8 karakter)</label>
                <input id="password" type="password" name="password" required minlength="8" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('password') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-mono font-bold uppercase mb-1">Ulangi Password *</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
            </div>
            <button class="w-full py-2.5 px-4 text-xs font-bold text-ink bg-volt hover:bg-lime-300 border-2 border-ink shadow-hard-sm">Daftar &amp; Masuk</button>
            <p class="text-[11px] font-mono text-center"><a href="{{ route('login') }}" class="underline font-bold">Sudah punya akun? Masuk</a></p>
        </form>
    </div>
</div>
@endsection
