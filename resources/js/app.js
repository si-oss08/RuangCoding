import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Polling ringan untuk status ujian. Hanya membaca JSON dari server.
document.querySelectorAll('[data-poll-url]').forEach((el) => {
    const url = el.dataset.pollUrl;
    if (!url) return;
    setInterval(async () => {
        try {
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) return;
            const data = await res.json();
            if (data.status !== 'open' && el.dataset.onClose === 'reload') window.location.reload();
            const timer = document.querySelector('[data-server-timer]');
            if (timer && typeof data.remaining_seconds === 'number') {
                const s = data.remaining_seconds;
                timer.textContent = [Math.floor(s / 3600), Math.floor((s % 3600) / 60), s % 60]
                    .map((n) => String(n).padStart(2, '0')).join(':');
            }
        } catch (_) { /* jangan ganggu UI saat offline */ }
    }, 12000);
});

// Salin teks (kode kelas / kode ujian)
document.querySelectorAll('[data-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
        const text = button.dataset.copy;
        try { await navigator.clipboard.writeText(text); button.textContent = 'Tersalin ✓'; }
        catch (_) { button.textContent = 'Gagal'; }
        setTimeout(() => { button.textContent = 'Salin'; }, 1500);
    });
});
