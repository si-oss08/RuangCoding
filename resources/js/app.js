import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const formatSeconds = (s) => [Math.floor(s / 3600), Math.floor((s % 3600) / 60), s % 60]
    .map((n) => String(Math.max(0, n)).padStart(2, '0')).join(':');

// Polling ringan untuk status check-in & timer. Hanya membaca JSON dari server.
const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
document.querySelectorAll('[data-poll-url]').forEach((el) => {
    const url = el.dataset.pollUrl;
    if (!url) return;

    const timers = new Map();
    const timer = el.querySelector('[data-server-timer]') || document.querySelector('[data-server-timer]');
    if (timer) timers.set(timer, null);

    const poll = async () => {
        try {
            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                credentials: 'same-origin',
            });
            if (!res.ok) return;
            const data = await res.json();

            if (timer && typeof data.remaining_seconds === 'number') {
                timer.textContent = formatSeconds(data.remaining_seconds);
                timers.set(timer, data.remaining_seconds);
            }

            if (data.closed === true && el.dataset.onClose === 'reload') {
                window.location.reload();
            }
        } catch (_) { /* jangan ganggu UI saat offline */ }
    };

    poll();
    setInterval(poll, 12000);

    if (timer) {
        setInterval(() => {
            const current = timers.get(timer);
            if (typeof current !== 'number') return;
            const next = Math.max(0, current - 1);
            timers.set(timer, next);
            timer.textContent = formatSeconds(next);
        }, 1000);
    }
});

// Salin teks (kode event / kode check-in / kode tiket)
document.querySelectorAll('[data-copy]').forEach((button) => {
    const original = button.textContent;
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copy);
            button.textContent = 'Tersalin!';
        } catch (_) {
            button.textContent = 'Gagal';
        }
        setTimeout(() => { button.textContent = original; }, 1500);
    });
});
