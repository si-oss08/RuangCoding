@extends('layouts.app')
@section('title', 'Ganti Password — EventRuangCoding')
@section('content')
<div class="max-w-md mx-auto px-4 py-10">
    <div class="bg-paper border-2 border-ink shadow-hard-lg">
        <div class="px-5 py-3.5 bg-ink text-paper border-b-2 border-ink font-display text-xl uppercase">WAJIB GANTI PASSWORD</div>
        <form method="POST" action="{{ route('password.change.store') }}" class="p-5 space-y-4">
            @csrf
            <p class="text-xs font-mono bg-volt/30 border-2 border-ink p-3">Untuk keamanan, password sementara harus diganti sebelum melanjutkan.</p>
            <div>
                <label for="current_password" class="block text-xs font-mono font-bold uppercase mb-1.5">Password Saat Ini *</label>
                <input id="current_password" type="password" name="current_password" required class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('current_password') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-xs font-mono font-bold uppercase mb-1.5">Password Baru * (min. 8)</label>
                <input id="password" type="password" name="password" required minlength="8" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
                @error('password') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-mono font-bold uppercase mb-1.5">Ulangi Password Baru *</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
            </div>
            <button class="w-full py-2.5 px-4 text-xs font-bold text-ink bg-volt hover:bg-lime-300 border-2 border-ink shadow-hard-sm">Simpan Password Baru</button>
        </form>
    </div>
</div>
@endsection
