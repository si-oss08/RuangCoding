@extends('layouts.app')
@section('title', 'RUANG NGODING — Ujian Akhir Praktik Ngoding')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-5 space-y-5">
            <span class="inline-block font-mono text-[11px] font-bold uppercase px-2.5 py-1 bg-ink text-volt border-2 border-ink">PRAKTIKUM // UJIAN AKHIR</span>
            <h1 class="font-display text-6xl sm:text-7xl lg:text-[78px] text-ink uppercase leading-[0.94] tracking-tight">UJIAN<br>AKHIR<br>PRAKTIK<br>NGODING.</h1>
            <p class="text-sm sm:text-base text-ink/85 leading-relaxed max-w-md font-medium">
                Portal resmi ujian praktik per kelas. Masuk menggunakan NPM, kerjakan dalam batas waktu serentak, hosting hasilmu, dan kumpulkan tautan sebelum timer habis.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs sm:text-sm font-bold">Buka Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs sm:text-sm font-bold">Masuk ke Portal</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-paper hover:bg-stone-100 text-ink border-2 border-ink shadow-hard-sm text-xs sm:text-sm font-bold">Daftar Mahasiswa</a>
                @endauth
            </div>
        </div>
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
            <div class="sm:col-span-7 bg-paper border-2 border-ink shadow-hard-lg p-6 sm:p-8 sm:-rotate-1">
                <span class="font-mono text-xs text-ink/70 block mb-3">01 / Daftar Kelas</span>
                <h2 class="font-display text-4xl sm:text-5xl uppercase leading-[0.98] mb-4">SATU NPM. SATU AKUN RESMI.</h2>
                <p class="text-xs sm:text-sm text-ink/80 leading-relaxed">Daftar satu kali menggunakan nama lengkap, NPM, password, dan <strong>Kode Kelas</strong> yang dibagikan dosen.</p>
            </div>
            <div class="sm:col-span-5 space-y-5">
                <div class="bg-volt border-2 border-ink shadow-hard p-5 sm:rotate-1">
                    <span class="font-mono text-[11px] text-ink/80 block mb-1.5">02 / Timer Server</span>
                    <h3 class="font-display text-2xl sm:text-3xl uppercase leading-none mb-2">SERENTAK PER KELAS.</h3>
                    <p class="text-xs text-ink/85">Waktu tetap berjalan meski halaman di-refresh atau laptop mati. Batas terlambat 10 menit sejak ujian dibuka.</p>
                </div>
                <div class="bg-paper border-2 border-ink shadow-hard p-5 sm:-rotate-1">
                    <span class="font-mono text-[11px] text-ink/70 block mb-1.5">03 / Penilaian Rubrik</span>
                    <h3 class="font-display text-2xl sm:text-3xl uppercase leading-none mb-2">4 ASPEK. TANPA PRESENTASI.</h3>
                    <p class="text-xs text-ink/80">Dinilai dari hasil hosting, repository, dan ZIP opsional setelah ujian selesai.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="bg-kraftdark border-y-2 border-ink py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 border-b-2 border-ink/40">
            <div>
                <span class="font-mono text-xs font-bold uppercase text-ink/80 block mb-1">// RUBRIK_RESMI_UJIAN</span>
                <h2 class="font-display text-4xl sm:text-5xl uppercase leading-[0.95]">EMPAT ASPEK<br>PENILAIAN.</h2>
            </div>
            <p class="text-sm text-ink/90 font-medium max-w-md">Tidak ada sesi presentasi. Setiap aspek dinilai pada skala <strong>0–100</strong> lalu dikalikan bobot resmi.</p>
        </div>
        <div class="divide-y-2 divide-ink/35">
            @foreach([['45%','FUNGSIONALITAS','Seluruh fitur berjalan sesuai soal dan bebas dari error.'],['20%','KUALITAS KODE','Kerapian, keterbacaan, penamaan variabel, dan struktur kode.'],['20%','UI/UX & RESPONSIF','Tampilan nyaman, kontras jelas, dan mudah di HP maupun laptop.'],['15%','KREATIVITAS','Keunikan ide, sentuhan visual, dan fitur tambahan yang relevan.']] as $r)
                <div class="py-5 grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    <div class="md:col-span-4 flex items-center gap-3">
                        <span class="font-mono text-sm font-extrabold bg-volt border-2 border-ink px-2.5 py-1 text-ink">{{ $r[0] }}</span>
                        <h3 class="font-display text-2xl sm:text-3xl uppercase">{{ $r[1] }}</h3>
                    </div>
                    <div class="md:col-span-8 text-sm text-ink/90 font-medium">{{ $r[2] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-4 space-y-3">
            <h2 class="font-display text-4xl sm:text-5xl uppercase leading-[0.95]">MASUK.<br>NGODING.<br>KUMPULKAN.</h2>
            <p class="text-sm text-ink/80 leading-relaxed">Pastikan kamu sudah menerima Kode Kelas dari dosen sebelum mendaftar akun mahasiswa.</p>
        </div>
        <div class="lg:col-span-4 divide-y-2 divide-ink/30 border-y-2 border-ink/30">
            @foreach([['1','Daftar & Login NPM','Daftar sekali pakai Kode Kelas, lalu login menggunakan NPM dan password.'],['2','Masukkan Kode Ujian','Ketik kode yang ditampilkan dosen di proyektor untuk mulai dan mencatat kehadiran.'],['3','Hosting & Kirim Link','Deploy ke Vercel/Netlify/GitHub Pages, kirim link & ZIP opsional sebelum waktu habis.']] as $s)
                <div class="py-4 flex items-start gap-4"><span class="font-display text-3xl leading-none w-6">{{ $s[0] }}</span>
                    <div><h3 class="font-bold text-sm sm:text-base">{{ $s[1] }}</h3><p class="text-xs text-ink/80 mt-0.5">{{ $s[2] }}</p></div></div>
            @endforeach
        </div>
        <div class="lg:col-span-4 bg-paper border-2 border-ink shadow-hard-lg p-6 sm:rotate-1">
            <div class="flex items-center justify-between border-b-2 border-ink pb-2.5 mb-4">
                <h3 class="font-display text-2xl uppercase tracking-wide">ATURAN UJIAN</h3>
                <span class="font-mono text-xs font-bold bg-volt border border-ink px-2 py-0.5">WAJIB</span>
            </div>
            <ul class="space-y-3 text-xs text-ink/85">
                <li><strong>01. Batas Terlambat 10 Menit:</strong> mulai lewat 10 menit otomatis ditandai Terlambat dan mendapat sisa waktu.</li>
                <li class="pt-2 border-t border-ink/15"><strong>02. Timer Berbasis Server:</strong> refresh browser atau ganti perangkat tidak mengulang waktu.</li>
                <li class="pt-2 border-t border-ink/15"><strong>03. Upload ZIP Opsional:</strong> lampirkan .ZIP kode sebagai bukti kondisi kode saat ujian.</li>
                <li class="pt-2 border-t border-ink/15"><strong>04. Privasi Nilai:</strong> daftar nilai hanya terlihat setelah login dan dipublikasikan dosen.</li>
            </ul>
        </div>
    </div>
</section>

<section class="bg-ink text-paper border-y-2 border-ink py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
        <div class="space-y-3 max-w-xl">
            <span class="font-mono text-xs uppercase tracking-widest text-volt">// EXAM_PORTAL_READY</span>
            <h2 class="font-display text-5xl sm:text-6xl uppercase leading-[0.94]">SIAP MULAI UJIAN?</h2>
            <p class="text-sm text-stone-300 leading-relaxed">Masuk ke ruang kelasmu untuk memasukkan Kode Ujian, memantau sisa waktu, mengumpulkan tautan hosting, dan melihat nilai setelah dipublikasikan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-volt text-ink font-bold text-sm border-2 border-volt">Buka Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-6 py-3 bg-volt text-ink font-bold text-sm border-2 border-volt">Masuk Sekarang</a>
                <a href="{{ route('register') }}" class="px-6 py-3 bg-transparent text-paper font-bold text-sm border-2 border-paper">Daftar Akun Baru</a>
            @endauth
        </div>
    </div>
</section>
@endsection
