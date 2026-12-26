{{-- Splash screen (Kraft Editorial): ink + volt + kraft. Muncul sekali per sesi. --}}
<style>
    :root {
        --splash-bg: #141210;
        --splash-kraft: #C4A57B;
        --splash-paper: #F7F5F0;
        --splash-volt: #DDF216;
        --s: 1;
    }

    #splash,
    #splash * {
        box-sizing: border-box;
    }

    #splash {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: grid;
        place-items: center;
        background: radial-gradient(circle at 50% 45%, rgba(221, 242, 22, .08), transparent 55%), var(--splash-bg);
        padding: env(safe-area-inset-top) env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left);
        transition: opacity .3s ease, visibility .3s;
    }

    #splash.done {
        opacity: 0;
        visibility: hidden;
    }

    html.splash-seen #splash {
        display: none;
    }

    #splash svg {
        width: min(78vmin, 720px);
        height: auto;
        aspect-ratio: 1;
        overflow: visible;
        animation: splash-fadein calc(var(--s) * .15s) ease-out both;
    }

    @keyframes splash-fadein {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    #splash .draw {
        stroke-dasharray: 1;
        stroke-dashoffset: 0;
        fill: none;
        stroke-linecap: round;
    }

    #splash .spoke {
        animation: splash-draw calc(var(--s) * .45s) cubic-bezier(.2, .7, .2, 1) calc(var(--s) * var(--i) * .02s) both;
    }

    #splash .ring {
        animation: splash-draw calc(var(--s) * .5s) cubic-bezier(.2, .7, .2, 1) calc(var(--s) * (.12s + var(--k) * .09s + var(--i) * .012s)) both;
    }

    @keyframes splash-draw {
        from { stroke-dashoffset: 1; }
        to { stroke-dashoffset: 0; }
    }

    #splash .node {
        transform-box: fill-box;
        transform-origin: center;
        animation: splash-pop calc(var(--s) * .3s) cubic-bezier(.3, 1.6, .5, 1) calc(var(--s) * var(--d)) both;
    }

    @keyframes splash-pop {
        from { transform: scale(0); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    #splash .bang {
        transform-box: fill-box;
        transform-origin: center;
        animation: splash-bangin calc(var(--s) * .45s) cubic-bezier(.3, 1.5, .5, 1) calc(var(--s) * .15s) both,
                   splash-beat calc(var(--s) * .45s) ease-in-out calc(var(--s) * .65s) 2;
    }

    @keyframes splash-bangin {
        from { transform: scale(.35); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    @keyframes splash-beat {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.07); }
    }

    #splash .halo {
        transform-box: fill-box;
        transform-origin: center;
        animation: splash-halo calc(var(--s) * .45s) ease-in-out calc(var(--s) * .65s) 2,
                   splash-haloin calc(var(--s) * .5s) ease-out calc(var(--s) * .15s) both;
    }

    @keyframes splash-halo {
        0%, 100% { opacity: .55; }
        50% { opacity: 1; }
    }

    @keyframes splash-haloin {
        from { opacity: 0; }
        to { opacity: .55; }
    }

    #splash .shard {
        transform-box: fill-box;
        transform-origin: center;
        animation: splash-shard calc(var(--s) * .9s) cubic-bezier(.2, .8, .3, 1) calc(var(--s) * var(--d)) both;
    }

    @keyframes splash-shard {
        0% { transform: translate(var(--tx), var(--ty)) scale(.2); opacity: 0; }
        35% { transform: translate(0, 0) scale(1); opacity: 1; }
        100% { transform: translate(var(--ox), var(--oy)) rotate(var(--r)) scale(.9); opacity: .8; }
    }

    @media (prefers-reduced-motion: reduce) {
        #splash svg,
        #splash .spoke,
        #splash .ring,
        #splash .node,
        #splash .bang,
        #splash .halo,
        #splash .shard {
            animation: none !important;
        }
    }
</style>

<div id="splash" role="img" aria-label="Memuat EventRuangCoding">
    <svg id="art" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"></svg>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        /* ====== Pengaturan ====== */
        const DURATION = 2000; // milidetik: 2000 = 2 detik, 1500 = 1,5 detik
        const FADE = 300;      // lama memudar di akhir (ms)

        const splash = document.getElementById('splash');

        if (!splash || document.documentElement.classList.contains('splash-seen')) {
            return;
        }

        const svg = document.getElementById('art');
        document.documentElement.style.setProperty('--s', DURATION / 2000);

        /* Angka acak yang konsisten (supaya tampilan selalu sama) */
        let seed = 7;
        const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;

        const C = 512, SPOKES = 12;
        const pt = (a, r) => [C + Math.cos(a) * r, C + Math.sin(a) * r];
        const f = n => n.toFixed(1);
        const deg = d => d * Math.PI / 180;
        const angles = Array.from({ length: SPOKES }, (_, i) => -Math.PI / 2 + i * 2 * Math.PI / SPOKES);
        const rings = [105, 165, 235, 315, 385, 440];

        /* Dua area jaring yang "rusak": kanan-atas dan kiri-bawah */
        const damaged = [deg(-42), deg(138)];
        const inDamage = (a, span = 28) => damaged.some(c => {
            let d = Math.abs(((a - c) * 180 / Math.PI + 540) % 360 - 180);
            return d < span;
        });

        const defs = `
            <defs>
                <linearGradient id="splash-web" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#DDF216"/><stop offset="1" stop-color="#C4A57B"/>
                </linearGradient>
                <linearGradient id="splash-bang" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#F7F5F0"/><stop offset="1" stop-color="#DDF216"/>
                </linearGradient>
                <radialGradient id="splash-halo">
                    <stop offset="0" stop-color="#DDF216" stop-opacity=".35"/>
                    <stop offset="1" stop-color="#DDF216" stop-opacity="0"/>
                </radialGradient>
                <filter id="splash-glow" x="-50%" y="-50%" width="200%" height="200%">
                    <feGaussianBlur stdDeviation="7" result="b"/>
                    <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
                </filter>
            </defs>`;

        /* Garis jari-jari */
        let spokes = '';
        angles.forEach((a, i) => {
            let R = 440 + (rnd() - .5) * 20;
            if (inDamage(a, 30) && rnd() > .45) R *= .62; // sebagian patah
            const [x1, y1] = pt(a, 70), [x2, y2] = pt(a, R);
            spokes += `<path class="draw spoke" pathLength="1" style="--i:${i}" d="M${f(x1)} ${f(y1)}L${f(x2)} ${f(y2)}"/>`;
        });

        /* Lingkaran jaring (melengkung ke dalam) + titik simpul */
        let ringsSvg = '', nodes = '';
        rings.forEach((r, k) => {
            for (let i = 0; i < SPOKES; i++) {
                const a1 = angles[i], a2 = a1 + 2 * Math.PI / SPOKES, am = (a1 + a2) / 2;
                if (k >= 2 && inDamage(am) && rnd() > .35) continue; // segmen hilang di area rusak
                const [x1, y1] = pt(a1, r), [x2, y2] = pt(a2, r), [cx, cy] = pt(am, r * .88);
                ringsSvg += `<path class="draw ring" pathLength="1" style="--k:${k};--i:${i}" d="M${f(x1)} ${f(y1)}Q${f(cx)} ${f(cy)} ${f(x2)} ${f(y2)}"/>`;
            }
            angles.forEach((a, i) => {
                if (inDamage(a, 24) && k >= 2) return;
                const show = (k === 5 && i % 2 === 0) || (k === 4 && i % 3 === 1) || (k === 2 && i % 4 === 0) || (k === 3 && rnd() > .8);
                if (!show) return;
                const [x, y] = pt(a, r);
                const big = k >= 4;
                nodes += `<circle class="node" style="--d:${(.55 + k * .05 + rnd() * .2).toFixed(2)}s" cx="${f(x)}" cy="${f(y)}" r="${big ? 11 : 8}" fill="#DDF216"/>`;
            });
        });

        /* Serpihan dari area rusak (danger + warning dari palet) */
        let shards = '';
        damaged.forEach(c => {
            for (let n = 0; n < 40; n++) {
                const a = c + (rnd() - .5) * deg(64);
                const r = 190 + Math.pow(rnd(), .8) * 250;
                const [x, y] = pt(a, r);
                const size = 7 + rnd() * 15;
                const col = ['#BE123C', '#E11D48', '#FBBF24', '#A68459'][Math.floor(rnd() * 4)];
                const tx = -Math.cos(a) * 70, ty = -Math.sin(a) * 70;
                const ox = Math.cos(a) * (10 + rnd() * 26), oy = Math.sin(a) * (10 + rnd() * 26);
                const sliver = rnd() > .82;
                const w = sliver ? size * 1.8 : size, h = sliver ? size * .35 : size * (.7 + rnd() * .5);
                shards += `<rect class="shard" style="--d:${(.7 + rnd() * .3).toFixed(2)}s;--tx:${f(tx)}px;--ty:${f(ty)}px;--ox:${f(ox)}px;--oy:${f(oy)}px;--r:${f((rnd() - .5) * 80)}deg"
                    x="${f(x - w / 2)}" y="${f(y - h / 2)}" width="${f(w)}" height="${f(h)}" fill="${col}" ${sliver ? `transform="rotate(${f(rnd() * 180)} ${f(x)} ${f(y)})"` : ''}/>`;
            }
        });

        /* Tanda seru */
        const bang = `
            <circle class="halo" cx="512" cy="512" r="190" fill="url(#splash-halo)"/>
            <g class="bang" filter="url(#splash-glow)">
                <path d="M476 402Q476 368 512 368Q548 368 548 402L535 558Q533 584 512 584Q491 584 489 558Z" fill="url(#splash-bang)"/>
                <circle cx="512" cy="629" r="31" fill="url(#splash-bang)"/>
            </g>`;

        svg.innerHTML = defs +
            `<g stroke="url(#splash-web)" stroke-width="7" filter="url(#splash-glow)">${spokes}${ringsSvg}</g>` +
            `<g filter="url(#splash-glow)">${nodes}</g>` + shards + bang;

        /* ====== Selesai: pudar lalu lepas dari halaman ====== */
        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
        const total = reduce ? 700 : DURATION;
        let finished = false;

        const finish = () => {
            if (finished) return;
            finished = true;
            splash.classList.add('done');

            setTimeout(() => {
                splash.remove();
                window.dispatchEvent(new Event('splash:done'));

                try {
                    sessionStorage.setItem('eventruangcoding:splash-seen', '1');
                } catch (error) {
                    // Storage bisa diblokir; splash akan muncul lagi saat berikutnya.
                }
            }, FADE);
        };

        setTimeout(finish, total - FADE);
        splash.addEventListener('click', finish); // ketuk untuk melewati
    });
</script>
