# Panduan Favicon & Splash

Panduan memakai aset favicon dan splash yang sudah dipisahkan ke folder tersendiri
dan disalin ke tiga proyek lokal: **BattleArena**, **event-kita**, dan
**EventSphere**.

## Struktur Folder

```text
public/
├── favicon/
│   ├── favicon.ico
│   ├── favicon.svg
│   ├── favicon-16x16.png
│   ├── favicon-32x32.png
│   ├── apple-touch-icon.png
│   ├── android-chrome-192x192.png
│   ├── android-chrome-512x512.png
│   └── site.webmanifest
└── splash/
    └── splash.html
```

Semua path di bawah sudah memakai prefiks `/favicon/`, termasuk `src` ikon di
`site.webmanifest`.

## URL di Herd

| Proyek      | Favicon                                      | Splash                                      |
| ----------- | -------------------------------------------- | ------------------------------------------- |
| BattleArena | `http://battlearena.test/favicon/favicon.svg` | `http://battlearena.test/splash/splash.html` |
| event-kita  | `http://event-kita.test/favicon/favicon.svg`  | `http://event-kita.test/splash/splash.html`  |
| EventSphere | `http://eventsphere.test/favicon/favicon.svg` | `http://eventsphere.test/splash/splash.html` |

Herd menyajikan sitenya otomatis, jadi tidak perlu menjalankan web server.

## Memakai Favicon

### BattleArena

`resources/views/app.blade.php` sudah memuat tautan ini di `<head>`:

```html
<link rel="icon" href="/favicon/favicon.ico" sizes="any">
<link rel="icon" href="/favicon/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/favicon/apple-touch-icon.png">
```

### event-kita

Folder sudah disalin ke `public/`, tetapi tautannya **belum** dipasang. Tambahkan
ini ke `<head>` pada `resources/views/layouts/app.blade.php`:

```html
<link rel="icon" href="/favicon/favicon.ico" sizes="any">
<link rel="icon" href="/favicon/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/favicon/apple-touch-icon.png">
<link rel="manifest" href="/favicon/site.webmanifest">
```

### EventSphere

Tautan di atas **sudah dipasang** di `<head>` `resources/views/layouts/app.blade.php`,
termasuk `site.webmanifest`. `public/favicon.ico` lama tidak dipakai dan boleh
dihapus atau dibiarkan.

## Memakai Splash

### Opsi 1 - Halaman standalone

Buka `/splash/splash.html`. File ini adalah demo mandiri: splash akan tampil
sekitar 2 detik, memudar, lalu memperlihatkan `<main>` contoh. Klik splash untuk
melewati lebih cepat.

### Opsi 2 - Splash di dalam aplikasi

EventSphere sudah memakai cara ini: ketiga bagian di bawah terpasang di
`resources/views/layouts/app.blade.php`. Untuk proyek lain (misalnya BattleArena),
salin tiga bagian dari `resources/views/app.blade.php` ke layout tujuan:

1. Blok `<style>` bertanda `{{-- Splash screen --}}`.
2. Blok `<script>` yang diawali `const DURATION = 2000;`.
3. Elemen `<div id="splash">` di dalam `<body>`.

Pengaturan cepat:

| Bagian           | Nilai  | Keterangan                                      |
| ---------------- | ------ | ----------------------------------------------- |
| `DURATION`       | `2000` | Total animasi dalam milidetik                   |
| `FADE`           | `300`  | Lama transisi memudar di akhir                  |
| `--s`            | otomatis | Skala kecepatan, dihitung dari `DURATION / 2000` |
| `prefers-reduced-motion` | - | Animasi dimatikan, splash tetap singkat          |

Splash mengirim event `splash:done` setelah elemen dihapus:

```js
window.addEventListener('splash:done', () => {
    // Mulai sesuatu setelah splash selesai.
});
```

## Mengganti Aset

- Timpa file di dalam `public/favicon/` dengan nama file yang sama agar tautan
  tidak perlu diubah.
- Jika mengganti ikon, perbarui juga `public/favicon/site.webmanifest` agar
  `sizes` dan `type` sesuai.
- Untuk menyebarkan ke proyek lain, salin ulang kedua folder ke `public/`
  proyek tersebut.
