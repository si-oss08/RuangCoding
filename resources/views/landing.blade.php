@extends('layouts.app')
@section('title', 'EventRuangCoding — Platform Event & Kompetisi Coding')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-5 space-y-5">
            <span class="inline-block font-mono text-[11px] font-bold uppercase px-2.5 py-1 bg-ink text-volt border-2 border-ink">EVENT // CODING COMMUNITY</span>
            <h1 class="font-display text-6xl sm:text-7xl lg:text-[78px] text-ink uppercase leading-[0.94] tracking-tight">TEMUKAN<br>EVENT<br>CODINGMU.</h1>
            <p class="text-sm sm:text-base text-ink/85 leading-relaxed max-w-md font-medium">
                EventRuangCoding mempertemukan peserta dengan seminar, workshop, hackathon, dan kompetisi coding. Daftar event, simpan tiket digital, check-in di lokasi, lalu kirim karya terbaikmu.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="{{ route('events.index') }}" class="px-5 py-2.5 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs sm:text-sm font-bold">Jelajahi Katalog Event</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-paper hover:bg-stone-100 text-ink border-2 border-ink shadow-hard-sm text-xs sm:text-sm font-bold">Buka Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-paper hover:bg-stone-100 text-ink border-2 border-ink shadow-hard-sm text-xs sm:text-sm font-bold">Daftar Peserta</a>
                @endauth
            </div>
            <div class="grid grid-cols-3 gap-2.5 pt-3 max-w-md">
                <div class="bg-white border-2 border-ink p-3">
                    <span class="block font-display text-3xl leading-none">{{ $stats['events'] }}</span>
                    <span class="font-mono text-[10px] uppercase text-ink/65">Event Publik</span>
                </div>
                <div class="bg-white border-2 border-ink p-3">
                    <span class="block font-display text-3xl leading-none">{{ $stats['participants'] }}</span>
                    <span class="font-mono text-[10px] uppercase text-ink/65">Peserta Aktif</span>
                </div>
                <div class="bg-white border-2 border-ink p-3">
                    <span class="block font-display text-3xl leading-none">{{ $stats['competitions'] }}</span>
                    <span class="font-mono text-[10px] uppercase text-ink/65">Kompetisi</span>
                </div>
            </div>
        </div>
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
            <div class="sm:col-span-7 bg-paper border-2 border-ink shadow-hard-lg p-6 sm:p-8 sm:-rotate-1">
                <span class="font-mono text-xs text-ink/70 block mb-3">01 / Katalog Event</span>
                <h2 class="font-display text-4xl sm:text-5xl uppercase leading-[0.98] mb-4">SATU PORTAL. BANYAK EVENT.</h2>
                <p class="text-xs sm:text-sm text-ink/80 leading-relaxed">Temukan event berdasarkan kategori, lokasi, dan jadwal. Setiap event menampilkan informasi lengkap, kuota peserta, dan batas pendaftaran.</p>
            </div>
            <div class="sm:col-span-5 space-y-5">
                <div class="bg-volt border-2 border-ink shadow-hard p-5 sm:rotate-1">
                    <span class="font-mono text-[11px] text-ink/80 block mb-1.5">02 / Tiket Digital</span>
                    <h3 class="font-display text-2xl sm:text-3xl uppercase leading-none mb-2">DAFTAR. DAPAT TIKET. CHECK-IN.</h3>
                    <p class="text-xs text-ink/85">Satu event satu tiket dengan kode unik. Check-in dilakukan memakai kode yang ditampilkan penyelenggara di layar acara.</p>
                </div>
                <div class="bg-paper border-2 border-ink shadow-hard p-5 sm:-rotate-1">
                    <span class="font-mono text-[11px] text-ink/70 block mb-1.5">03 / Kompetisi Karya</span>
                    <h3 class="font-display text-2xl sm:text-3xl uppercase leading-none mb-2">KIRIM KARYA. DINILAI JURI.</h3>
                    <p class="text-xs text-ink/80">Event kompetisi membuka pengumpulan tautan demo, repository, dan ZIP opsional. Juri memberi skor dan hasil diumumkan setelah dipublikasikan.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="bg-kraftdark border-y-2 border-ink py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 border-b-2 border-ink/40">
            <div>
                <span class="font-mono text-xs font-bold uppercase text-ink/80 block mb-1">// EVENT_TERBARU</span>
                <h2 class="font-display text-4xl sm:text-5xl uppercase leading-[0.95]">EVENT<br>UNGGULAN.</h2>
            </div>
            <a href="{{ route('events.index') }}" class="self-start md:self-auto px-4 py-2 bg-paper hover:bg-stone-100 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold">Lihat Semua Event &rarr;</a>
        </div>

        @if ($featured->isEmpty())
            <div class="mt-6 bg-paper border-2 border-dashed border-ink p-8 text-center">
                <p class="font-display text-2xl uppercase">Belum ada event yang dipublikasikan.</p>
                <p class="text-xs text-ink/70 mt-1">Penyelenggara dapat menerbitkan event baru dari dashboard.</p>
            </div>
        @else
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($featured as $event)
                    <a href="{{ route('events.show', $event) }}" class="bg-paper border-2 border-ink shadow-hard p-5 flex flex-col gap-4 hover:bg-volt/20">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-volt border border-ink">{{ $event->category }}</span>
                            <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 border border-ink {{ $event->status === 'ongoing' ? 'bg-ink text-volt' : 'bg-white' }}">{{ $event->statusLabel() }}</span>
                        </div>
                        <h3 class="font-display text-3xl uppercase leading-none">{{ $event->title }}</h3>
                        <p class="text-xs text-ink/80 leading-relaxed line-clamp-3">{{ \Illuminate\Support\Str::limit($event->description, 130) }}</p>
                        <div class="mt-auto pt-3 border-t-2 border-ink/20 font-mono text-[11px] space-y-1">
                            <div>{{ $event->starts_at->translatedFormat('d M Y, H:i') }}</div>
                            <div class="text-ink/70">{{ $event->venue }} &middot; {{ $event->modeLabel() }}</div>
                            <div class="font-bold">{{ $event->participants_count }} peserta terdaftar{{ $event->quota ? ' / '.$event->quota : '' }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-4 space-y-3">
            <span class="font-mono text-xs font-bold uppercase text-ink/70">// ALUR_PESERTA</span>
            <h2 class="font-display text-4xl sm:text-5xl uppercase leading-[0.95]">DAFTAR.<br>CHECK-IN.<br>BERKARYA.</h2>
            <p class="text-sm text-ink/80 leading-relaxed">Semua kebutuhan peserta event coding ada dalam satu akun. Tidak perlu lagi menebak jadwal atau menunggu informasi tersebar di banyak grup.</p>
        </div>
        <div class="lg:col-span-4 divide-y-2 divide-ink/30 border-y-2 border-ink/30">
            @foreach([
                ['1','Jelajahi & Daftar Event','Pilih event dari katalog, baca detailnya, lalu daftar selama kuota dan batas pendaftaran masih tersedia.'],
                ['2','Tunjukkan Tiket & Check-in','Tiket digital berisi kode unik. Saat acara berlangsung, masukkan kode check-in yang tampil di layar penyelenggara.'],
                ['3','Kirim Karya & Lihat Hasil','Untuk event kompetisi, unggah tautan demo dan repository sebelum batas waktu, lalu lihat skor juri setelah diumumkan.'],
            ] as $s)
                <div class="py-4 flex items-start gap-4">
                    <span class="font-display text-3xl leading-none w-6">{{ $s[0] }}</span>
                    <div>
                        <h3 class="font-bold text-sm sm:text-base">{{ $s[1] }}</h3>
                        <p class="text-xs text-ink/80 mt-0.5">{{ $s[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="lg:col-span-4 bg-paper border-2 border-ink shadow-hard-lg p-6 sm:rotate-1">
            <div class="flex items-center justify-between border-b-2 border-ink pb-2.5 mb-4">
                <h3 class="font-display text-2xl uppercase tracking-wide">KATEGORI EVENT</h3>
                <span class="font-mono text-xs font-bold bg-volt border border-ink px-2 py-0.5">6 JENIS</span>
            </div>
            <div class="grid grid-cols-2 gap-2 text-xs">
                @foreach ([
                    'Seminar' => 'Berbagi wawasan & tren teknologi.',
                    'Workshop' => 'Belajar praktik langsung bersama mentor.',
                    'Hackathon' => 'Bangun solusi dalam waktu terbatas.',
                    'Kompetisi' => 'Adu karya terbaik di hadapan juri.',
                    'Bootcamp' => 'Pelatihan intensif dengan kurikulum terarah.',
                    'Meetup' => 'Bertemu dan berjejaring dengan komunitas.',
                ] as $name => $desc)
                    <div class="bg-white border-2 border-ink p-2.5">
                        <span class="font-mono text-[10px] font-bold uppercase block">{{ $name }}</span>
                        <span class="text-[11px] text-ink/75">{{ $desc }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="bg-ink text-paper border-y-2 border-ink py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
        <div class="space-y-3 max-w-xl">
            <span class="font-mono text-xs uppercase tracking-widest text-volt">// EVENT_PORTAL_READY</span>
            <h2 class="font-display text-5xl sm:text-6xl uppercase leading-[0.94]">SIAP IKUT EVENT BERIKUTNYA?</h2>
            <p class="text-sm text-stone-300 leading-relaxed">Buat akun peserta gratis, daftar event favoritmu, dan kelola tiket digital serta karya kompetisimu dari satu dashboard.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('events.index') }}" class="px-6 py-3 bg-volt text-ink font-bold text-sm border-2 border-volt">Lihat Katalog Event</a>
            @auth
                <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-transparent text-paper font-bold text-sm border-2 border-paper">Buka Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="px-6 py-3 bg-transparent text-paper font-bold text-sm border-2 border-paper">Daftar Peserta</a>
            @endauth
        </div>
    </div>
</section>
@endsection
