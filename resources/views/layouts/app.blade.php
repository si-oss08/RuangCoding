<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EventRuangCoding')</title>

    <link rel="icon" href="/favicon/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/favicon/apple-touch-icon.png">
    <link rel="manifest" href="/favicon/site.webmanifest">
    <meta name="theme-color" content="#141210">

    {{-- Splash hanya tampil sekali per sesi peramban. --}}
    <script>
        try {
            if (sessionStorage.getItem('eventruangcoding:splash-seen') === '1') {
                document.documentElement.classList.add('splash-seen');
            }
        } catch (error) {
            // Storage bisa diblokir; splash tetap ditampilkan.
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-kraft text-ink font-sans antialiased min-h-screen flex flex-col selection:bg-volt selection:text-ink" x-data="{ confirmLogout: false }">
    @include('partials.splash')
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-50 focus:bg-volt focus:text-ink focus:px-3 focus:py-2 focus:border-2 focus:border-ink focus:font-bold focus:text-xs">Lewati ke konten utama</a>
    <header class="sticky top-0 z-40 pt-4 pb-2 px-4 sm:px-6 lg:px-8 bg-kraft/90 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto">
            <div class="bg-paper border-2 border-ink shadow-hard px-3.5 sm:px-5 py-2.5 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-1.5 font-display text-lg sm:text-2xl tracking-wide uppercase text-ink leading-none">
                    <span>EVENT</span>
                    <span class="bg-volt border border-ink px-1.5 py-0.5 text-ink">RUANGCODING</span>
                </a>
                <div class="flex flex-wrap items-center justify-end gap-2 sm:gap-3">
                    @auth
                        <a href="{{ route('events.index') }}" class="hidden sm:inline-block px-3 py-1.5 bg-paper hover:bg-stone-100 text-ink border-2 border-ink text-xs font-bold">Katalog Event</a>
                        <a href="{{ route('dashboard') }}" class="hidden sm:inline-block px-3 py-1.5 bg-paper hover:bg-stone-100 text-ink border-2 border-ink text-xs font-bold">Dashboard</a>
                        <div class="flex items-center gap-2 bg-white px-2.5 py-1 border-2 border-ink">
                            <span class="text-xs font-bold text-ink">{{ auth()->user()->name }}</span>
                            <span class="text-[9px] font-mono font-bold uppercase px-1.5 py-0.5 bg-volt border border-ink text-ink">{{ auth()->user()->isPenyelenggara() ? 'PENYELENGGARA' : 'PESERTA' }}</span>
                        </div>
                        <form x-ref="logoutForm" method="POST" action="{{ route('logout') }}" @submit.prevent="confirmLogout = true">@csrf
                            <button type="submit" class="px-3 py-1.5 bg-ink hover:bg-stone-800 text-paper border-2 border-ink text-xs font-bold">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('events.index') }}" class="px-3 py-1.5 bg-paper hover:bg-stone-100 text-ink border-2 border-ink text-xs font-bold">Katalog Event</a>
                        <a href="{{ route('login') }}" class="px-3.5 py-1.5 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div
            class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-3"
            x-data="{ show: true }"
            x-show="show"
            x-transition.duration.300ms
            x-init="setTimeout(() => show = false, 4000)"
        >
            <div class="bg-volt border-2 border-ink shadow-hard-sm px-4 py-2.5 text-xs font-mono font-bold flex justify-between items-center gap-3">
                <span>{{ session('status') }}</span>
                <button @click="show = false" class="font-bold" aria-label="Tutup notifikasi">&times;</button>
            </div>
        </div>
    @endif

    <main id="konten" class="flex-1 w-full">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="border-t-2 border-ink/40 mt-auto py-6 bg-kraft">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-3 text-xs text-ink">
            <div>
                <div class="font-display text-lg uppercase tracking-wide">EVENT RUANGCODING</div>
                <p class="text-ink/75 text-[11px]">Platform event &amp; kompetisi coding — katalog, tiket digital, check-in, dan penilaian karya</p>
            </div>
            <div class="font-mono text-[11px] text-ink/80">SKOR KARYA = (Inovasi &times; 0.25) + (Fungsionalitas &times; 0.35) + (Kode &times; 0.20) + (Presentasi &times; 0.20)</div>
            <div class="text-[11px] font-mono text-ink/75">&copy; {{ date('Y') }} EVENT RUANGCODING</div>
        </div>
    </footer>

    {{-- Konfirmasi keluar akun (di luar header agar tidak terpengaruh backdrop-blur) --}}
    <div
        x-show="confirmLogout"
        x-transition.opacity.duration.200ms
        style="display: none"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="logout-confirm-title"
        @keydown.escape.window="confirmLogout = false"
    >
        <div class="absolute inset-0 bg-ink" style="opacity: .6" @click="confirmLogout = false"></div>
        <div class="relative w-full max-w-sm bg-paper border-2 border-ink shadow-hard-lg">
            <div class="px-4 py-3 bg-ink text-paper border-b-2 border-ink font-display uppercase tracking-wide">Konfirmasi</div>
            <div class="p-4 space-y-3">
                <p id="logout-confirm-title" class="text-sm font-bold">Keluar dari akun ini?</p>
                <p class="text-xs text-ink">Anda harus masuk kembali untuk melanjutkan.</p>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="confirmLogout = false" class="px-3 py-1.5 bg-white text-ink border-2 border-ink text-xs font-bold">Batal</button>
                    <button type="button" @click="$refs.logoutForm.submit()" class="px-3 py-1.5 bg-ink text-paper border-2 border-ink text-xs font-bold">Ya, keluar</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
