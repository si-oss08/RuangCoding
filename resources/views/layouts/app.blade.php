<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RUANG NGODING')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-kraft text-ink font-sans antialiased min-h-screen flex flex-col selection:bg-volt selection:text-ink">
    <header class="sticky top-0 z-40 pt-4 pb-2 px-4 sm:px-6 lg:px-8 bg-kraft/90 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto">
            <div class="bg-paper border-2 border-ink shadow-hard px-3.5 sm:px-5 py-2.5 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-1.5 font-display text-xl sm:text-2xl tracking-wide uppercase text-ink leading-none">
                    <span>RUANG</span>
                    <span class="bg-volt border border-ink px-1.5 py-0.5 text-ink">NGODING</span>
                </a>
                <div class="flex flex-wrap items-center justify-end gap-2 sm:gap-3">
                    @auth
                        <div class="flex items-center gap-2 bg-white px-2.5 py-1 border-2 border-ink">
                            <span class="text-xs font-bold text-ink">{{ auth()->user()->name }}</span>
                            <span class="text-[10px] font-mono font-bold uppercase px-1.5 py-0.5 bg-volt border border-ink text-ink">{{ auth()->user()->isDosen() ? 'DOSEN' : 'MHS' }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="px-3 py-1.5 bg-ink hover:bg-stone-800 text-paper border-2 border-ink text-xs font-bold">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-1.5 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-3" x-data="{ show: true }" x-show="show">
            <div class="bg-volt border-2 border-ink shadow-hard-sm px-4 py-2.5 text-xs font-mono font-bold flex justify-between items-center gap-3">
                <span>{{ session('status') }}</span>
                <button @click="show = false" class="font-bold">✕</button>
            </div>
        </div>
    @endif

    <main class="flex-1 w-full">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="border-t-2 border-ink/40 mt-auto py-6 bg-kraft">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-ink">
            <div>
                <div class="font-display text-lg uppercase tracking-wide">RUANG NGODING</div>
                <p class="text-ink/75 text-[11px]">Web Ujian Akhir Praktik Ngoding — Rubrik 45% / 20% / 20% / 15%</p>
            </div>
            <div class="font-mono text-[11px] text-ink/80">NILAI = (F×0.45) + (K×0.20) + (U×0.20) + (Cr×0.15)</div>
            <div class="text-[11px] font-mono text-ink/75">&copy; {{ date('Y') }} RUANG NGODING</div>
        </div>
    </footer>
</body>
</html>
