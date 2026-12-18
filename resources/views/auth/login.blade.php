@extends('layouts.app')
@section('title', 'Masuk — RUANG NGODING')
@section('content')
<div class="max-w-md mx-auto px-4 py-10">
    <div class="bg-paper border-2 border-ink shadow-hard-lg">
        <div class="px-5 py-3.5 bg-ink text-paper border-b-2 border-ink flex items-center gap-1.5 font-display text-lg uppercase">
            <span>RUANG</span><span class="bg-volt text-ink px-1">NGODING</span>
        </div>
        <form method="POST" action="{{ route('login.store') }}" class="p-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-mono font-bold uppercase mb-1.5">NPM (Mahasiswa) / Email (Dosen) *</label>
                <input type="text" name="identifier" value="{{ old('identifier') }}" required autofocus placeholder="Contoh: 24105111054 atau dosen@ruangngoding.id" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:bg-volt/15 focus:outline-none">
                @error('identifier') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-mono font-bold uppercase mb-1.5">Password *</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:bg-volt/15 focus:outline-none">
                @error('password') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-xs font-mono"><input type="checkbox" name="remember" value="1" class="w-4 h-4 border-2 border-ink"> Ingat saya</label>
            <button class="w-full py-2.5 px-4 text-xs font-bold text-ink bg-volt hover:bg-lime-300 border-2 border-ink shadow-hard-sm">Masuk ke RUANG NGODING</button>
            <p class="text-[11px] font-mono text-ink/65 text-center pt-1">Belum punya akun? <a href="{{ route('register') }}" class="underline font-bold text-ink">Daftar pakai Kode Kelas</a></p>
        </form>
    </div>
</div>
@endsection
