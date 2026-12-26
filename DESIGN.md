# Design System — EventRuangCoding

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventRuangCoding |
| Versi dokumen | `2.0` |
| Tanggal | 23 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `resources/css/app.css`, `resources/views/layouts/app.blade.php`, `docs/02_Rancangan_Sistem/rancangan-sistem.md` |

## Arah Desain

| Aspek | Isi |
| --- | --- |
| Nama tema | **Kraft Editorial** |
| Mood | tegas, editorial, praktis, energik |
| Mode | Terang berkertas (kraft/paper) dengan panel gelap (`ink`) untuk tiket digital, proyektor check-in, timer, dan CTA |
| Inspirasi | Poster tipografi acara kampus, papan tulis acara, label/tiket teknis, zine editorial |
| Alasan | Platform event dipakai di katalog publik, layar proyektor, dan ponsel peserta. Kontras tinggi, tipografi besar, dan blok tegas membuat kode event/tiket/check-in serta timer terbaca dari jauh. Nuansa kraft/editorial terasa seperti alat kerja komunitas, bukan template generik. |

Detail token diterapkan di `resources/css/app.css` melalui `@theme` Tailwind CSS 4. Font di-bundle lokal melalui `@fontsource` (tanpa CDN).

## 1. Warna

### 1.1 Permukaan

| Token | Hex | Kelas Tailwind | Pemakaian |
| --- | --- | --- | --- |
| `canvas` / `kraft` | `#C4A57B` | `bg-kraft` | Latar halaman utama dan footer |
| `kraftdark` | `#A68459` | `bg-kraftdark` | Aksen permukaan gelap-kraft (tersedia di token) |
| `surface` / `paper` | `#F7F5F0` | `bg-paper`, `bg-surface` | Kartu utama, header, formulir auth, panel konten |
| `surface-raised` | `#FFFFFF` | `bg-white` | Field input, kartu event, panel di atas paper |
| `surface-muted` | `#F5F5F4` | `bg-stone-100`, `bg-stone-200` | Permukaan input nonaktif / hover sekunder |
| `surface-invert` | `#141210` | `bg-ink` | Panel gelap: tiket digital, proyektor check-in, timer, modal header |
| `line` | `#141210` | `border-ink` | Garis/tepi utama 2px |
| `line-strong` | `#44403C` | `border-stone-600`, `border-stone-700` | Garis pada permukaan gelap (`ink`) |

### 1.2 Teks

| Token | Hex | Kelas Tailwind | Pemakaian |
| --- | --- | --- | --- |
| `ink` | `#141210` | `text-ink` | Teks utama di atas kraft/paper; teks di atas volt |
| `ink-muted` | `rgba(20,18,16,0.75)` | `text-ink/75`, `text-ink/80` | Teks sekunder di atas kraft/paper |
| `ink-faint` | `rgba(20,18,16,0.50)` | `text-ink/50`, `text-ink/60` | Metadata dan placeholder |
| `paper` | `#F7F5F0` | `text-paper` | Teks di atas panel `ink` |
| `on-dark-muted` | `#D6D3D1` | `text-stone-300`, `text-stone-400` | Teks sekunder di atas panel `ink` |

Kontras: `ink` di atas `kraft` ≈ 7.6:1, `ink` di atas `paper` ≈ 16.8:1, `ink` di atas `volt` ≈ 14.5:1, `paper` di atas `ink` ≈ 16.8:1 — seluruhnya lolos WCAG AA/AAA untuk teks normal. Hindari `text-ink/50` untuk teks penting (hanya metadata dekoratif).

### 1.3 Aksen dan Semantik

| Token | Hex | Kelas Tailwind | Pemakaian |
| --- | --- | --- | --- |
| `accent` / `volt` | `#DDF216` | `bg-volt`, `text-volt`, `border-volt` | Satu-satunya aksen utama: tombol primer, badge peran, timer check-in, highlight kode event/tiket, flash sukses |
| `accent-hover` | `#BEF264` | `hover:bg-lime-300` | Hover tombol primer |
| `accent-soft` | `rgba(221,242,22,0.20)` | `bg-volt/20`, `bg-volt/30` | Highlight kartu hover, ring fokus |
| `success` | `#DDF216` | alias `--color-success` = volt | Status sukses/aktif memakai aksen volt + teks eksplisit (`HADIR`, `TERVERIFIKASI`, `TERKIRIM`, `PENDAFTARAN DIBUKA`) |
| `warning` | `#FBBF24` | `bg-amber-400`, alias `--color-warning` | Status terlambat (`TERLAMBAT`), badge kompetisi, peringatan |
| `danger` | `#BE123C` | `bg-rose-700`, `text-rose-700`, `border-rose-700`, alias `--color-danger` | Aksi destruktif (`Hapus Event`, `Batalkan`), pesan error validasi, status terkunci |
| `danger-hover` | `#E11D48` | `hover:bg-rose-600`, alias `--color-danger-hover` | Hover aksi destruktif |

### 1.4 Aturan Mutlak Warna

- **Jangan** memakai warna di luar palet di atas pada halaman aktif: tidak ada ungu, biru, hijau toska, atau gradien warna. (File `resources/views/welcome.blade.php` adalah sisa bawaan Laravel dan tidak dirutekan; jangan dijadikan acuan.)
- **Satu aksen per layar**: `volt` hanya untuk satu fokus utama (tombol primer / timer / kode check-in). Jangan memberi `bg-volt` pada dua tombol bersaing dalam satu panel aksi.
- **Danger hanya untuk** aksi destruktif dan pesan error; jangan dipakai untuk dekorasi atau badge netral.
- **Status tidak boleh bergantung pada warna saja**: selalu sertakan teks status (`HADIR`, `TERLAMBAT`, `BELUM HADIR`, `SELESAI`, `DIBUKA`, `TERKUNCI`).
- **Jangan** memakai `bg-white` di atas `bg-kraft` tanpa `border-2 border-ink`; permukaan harus selalu punya tepi tegas.
- **Jangan** memakai teks abu-abu bawaan Tailwind (`text-gray-*`) pada halaman aplikasi; gunakan `text-ink/…` atau `text-stone-*` hanya di atas `ink`.

## 2. Tipografi

Font dimuat lokal di `resources/css/app.css` via `@fontsource`:

| Peran | Font | Token | Ukuran/Pemakaian |
| --- | --- | --- | --- |
| Display | **Anton** | `--font-display: 'Anton', Impact, sans-serif` | Hero `text-6xl`–`lg:text-[78px]`, judul halaman `text-3xl`/`text-4xl`, judul kartu `text-xl`/`text-2xl`; selalu `uppercase`, `leading-none`/`leading-[0.94]`, `tracking-tight`/`tracking-wide` |
| Body | **Plus Jakarta Sans** | `--font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif` | Paragraf `text-sm`/`text-base`, label `text-xs`, tombol `text-xs`/`text-sm`, `leading-relaxed` untuk paragraf panjang |
| Mono | **JetBrains Mono** | `--font-mono: 'JetBrains Mono', ui-monospace, monospace` | Eyebrow/badge `text-[10px]`–`text-[11px]`, kode event/tiket/check-in, timer, URL, label teknis; `font-bold`/`font-extrabold`, `uppercase`, `tracking-[0.15em]` untuk kode proyektor |

Aturan:

- Heading **wajib** memakai `font-display uppercase`; jangan memakai Anton untuk paragraf atau isi tabel.
- Eyebrow/label teknis memakai `font-mono text-[10px]`–`text-[11px] font-bold uppercase` dengan awalan `//` bila sebagai penanda seksi (mis. `// PANEL_PENYELENGGARA`, `// DASHBOARD_PESERTA`).
- Paragraf isi memakai `text-sm`–`text-base`, `text-ink/85`–`text-ink`, `leading-relaxed`, tanpa huruf kapital semua.
- Angka timer/kode event memakai `font-mono font-extrabold` dan `tabular-nums` secara visual melalui lebar tetap font mono.
- **Deviasi dari standar**: standar menyarankan maksimal 2 keluarga font; aplikasi yang sudah ada memakai 3 (display, body, mono). Dipertahankan karena fungsi teknis label/kode/timer membutuhkan lebar tetap; dicatat di dokumen 01 dan laporan pengujian.

## 3. Bentuk dan Elevation

| Token | Nilai | Kelas | Pemakaian |
| --- | --- | --- | --- |
| Radius | `0` | tanpa `rounded-*` | Semua kartu, tombol, input, badge, modal — sudut tajam editorial |
| Border | `2px solid #141210` | `border-2 border-ink` | Hampir semua komponen; panel gelap memakai `border-stone-600/700` atau `border-volt` |
| Border tipis | `1px` | `border` | Badge kecil, pemisah dalam |
| `shadow-hard-sm` | `2px 2px 0 #141210` | `shadow-hard-sm` | Tombol primer/sekunder kecil, flash message |
| `shadow-hard` | `4px 4px 0 #141210` | `shadow-hard` | Kartu utama, header bar |
| `shadow-hard-lg` | `6px 6px 0 #141210` | `shadow-hard-lg` | Kartu auth, modal konfirmasi, tiket digital |
| `shadow-hard-volt` | `4px 4px 0 #DDF216` | `shadow-hard-volt` | Aksen di atas permukaan gelap (tersedia di token) |
| Pemisah | `border-t-2 border-ink/40` | `.border-b-2`, `.border-t-2` | Batas header kartu, footer |

Aturan: bayangan keras offset tanpa blur adalah arah desain (bukan bayangan lembut). **Jangan** memakai `rounded-*`, `shadow-md`/`shadow-lg` blur, atau gradien. Backdrop blur hanya diizinkan pada header sticky (`bg-kraft/90 backdrop-blur-sm`) agar teks tetap terbaca saat konten bergulir.

## 4. Komponen

Komponen saat ini diimplementasikan sebagai utility class berulang di Blade (belum diekstrak menjadi komponen anonim `x-*`). Tabel di bawah adalah kontrak kelas yang dipakai konsisten.

### 4.1 Tombol

| Varian | Kelas | Contoh pemakaian |
| --- | --- | --- |
| Primary | `px-4 py-2 bg-volt hover:bg-lime-300 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold` | `Masuk`, `+ Buat Event Baru`, `Buka Check-in`, `Daftar`, `Kirim Karya`, `Simpan Password Baru` |
| Secondary | `px-4 py-2 bg-paper hover:bg-stone-100 text-ink border-2 border-ink shadow-hard-sm text-xs font-bold` | `Daftar Peserta`, `Edit Event`, `Cari Event Baru`, tombol batal |
| Dark / inverse | `px-4 py-2 bg-ink hover:bg-stone-800 text-paper border-2 border-ink text-xs font-bold` | `Keluar`, `Ya, keluar`, `Buka Tiket`, `Check-in Sekarang` |
| Ghost/minimal | `px-3 py-1.5 bg-stone-800 text-paper border border-stone-500 text-xs font-mono font-bold` | Aksi sekunder di mode proyektor check-in |
| Danger | `px-4 py-2 bg-rose-700 hover:bg-rose-600 text-paper border-2 border-ink (atau border-rose-400 di atas ink) text-xs font-bold` | `Hapus Event`, `Batalkan Pendaftaran` (dengan konfirmasi browser) |
| Link teks | `text-xs font-mono font-bold underline` / `text-xs text-ink/75` | Navigasi sekunder di kartu auth dan dasbor |

Aturan tombol: satu primary per panel; tombol destruktif selalu memakai konfirmasi; tinggi minimum yang disarankan 40–44 px (tombol kecil tabel saat ini ±28–32 px dicatat sebagai keterbatasan aksesibilitas).

### 4.2 Form

| Elemen | Kelas | Catatan |
| --- | --- | --- |
| Label | `block text-[11px] sm:text-xs font-mono font-bold uppercase mb-1` | Terhubung visual ke input; sebagian belum memakai atribut `for`/`id` |
| Input teks/email/url/password | `w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none disabled:bg-stone-200` | Input terkunci saat batas waktu lewat memakai `disabled` |
| Textarea | `w-full px-3.5 py-2 text-sm bg-white border-2 border-ink` | Deskripsi event, deskripsi karya, catatan juri, umpan balik peserta |
| Select | `w-full px-3 py-2 text-xs font-mono bg-white border-2 border-ink` | Mode event, status event, kategori, status kehadiran |
| Error validasi | `text-xs text-rose-700 font-mono mt-1` | Selalu di bawah field, Bahasa Indonesia |
| Hint | `text-[11px] font-mono text-ink/60` | Contoh format NPM, kode tiket `TIX-…`, kode check-in `CHK-…` |

Semua form mempertahankan `old()` input, memakai `@csrf`, dan menampilkan error di dekat field. Field wajib memakai atribut `required` sebagai bantuan sisi klien; validasi server tetap utama.

### 4.3 Kartu

| Varian | Kelas | Contoh |
| --- | --- | --- |
| Kartu utama | `bg-paper border-2 border-ink shadow-hard p-5 sm:p-6` | Panel dasbor penyelenggara, kartu informasi event |
| Kartu daftar (dapat diklik) | `bg-white border-2 border-ink p-4 hover:bg-volt/20 shadow-hard-sm` | Kartu event di katalog dan dasbor |
| Kartu auth | `w-full max-w-md bg-paper border-2 border-ink shadow-hard-lg` + header `bg-ink text-paper` | Login, registrasi, ganti password |
| Kartu gelap | `bg-ink text-paper border-2 border-ink shadow-hard p-6` | Tiket digital peserta, panel timer check-in |
| Kartu statistik | `bg-white border-2 border-ink p-3.5` dengan angka `font-display text-3xl` dan label `font-mono text-[10px]` | Detail event: Peserta Terkonfirmasi, Sudah Check-in, Karya Masuk, Sudah Dinilai |
| Kartu error | `bg-paper border-2 border-ink shadow-hard-lg p-8 text-center max-w-lg` | 403/404/500 |

### 4.4 Tabel

- Pembungkus: `bg-paper border-2 border-ink shadow-hard overflow-x-auto`.
- Tabel: `w-full text-left text-xs`; monitoring dan daftar peserta memakai lebar minimum (`min-w-[760px]`–`min-w-[960px]`) agar tidak pecah dan tetap bisa discroll horizontal.
- Header: `bg-ink text-paper font-mono uppercase text-[10px]` dengan `th` berpadding `px-3 py-2`.
- Baris: `border-t border-ink/15` atau `border-t-2 border-ink/20`; hover lembut `hover:bg-volt/15`.
- Sel: `px-3 py-2 align-top`; URL memakai `font-mono text-[11px] break-all`.
- **Jangan** membungkus teks tanpa `overflow-x-auto` di mobile.

### 4.5 Badge dan Pill

| Varian | Kelas | Teks |
| --- | --- | --- |
| Netral gelap | `inline-block font-mono text-[10px] font-bold uppercase px-2 py-0.5 bg-ink text-volt border border-ink` | eyebrow hero, badge role `PENYELENGGARA`/`PESERTA` (latar volt) |
| Volt | `inline-block px-2 py-0.5 font-mono text-[10px] font-bold bg-volt border border-ink uppercase` | role, status aktif, kategori event |
| Warning | `inline-block px-2 py-0.5 font-mono text-[10px] font-bold bg-amber-400 border border-ink uppercase` | `TERLAMBAT`, badge `KOMPETISI` |
| Danger | `inline-block px-2 py-0.5 font-mono text-[10px] font-bold bg-rose-100 border border-rose-700 text-rose-800 uppercase` | `TERKUNCI`/aksi batal |
| Netral | `inline-block px-2 py-0.5 font-mono text-[10px] font-bold bg-stone-100 border border-ink uppercase` | status netral/selesai/draft |

### 4.6 Navigasi

Tidak ada sidebar. Navigasi memakai **header sticky**:

- Bar dalam kartu `bg-paper border-2 border-ink shadow-hard px-3.5 sm:px-5 py-2.5 flex flex-wrap items-center justify-between gap-3` di dalam `max-w-7xl mx-auto`.
- Kiri: wordmark `EVENT` + `RUANGCODING` (blok `bg-volt border border-ink`).
- Kanan (guest): `Katalog Event` + tombol `Masuk` (primary). Kanan (auth): `Katalog Event`, `Dashboard`, pill nama + badge peran, dan `Keluar` (dark).
- Footer: `border-t-2 border-ink/40 bg-kraft` dengan identitas, rumus skor karya, dan hak cipta.
- Di mobile header membungkus (`flex-wrap`); tidak ada drawer karena tidak ada sidebar.

### 4.7 Flash, Empty State, Modal

| Komponen | Implementasi |
| --- | --- |
| Flash sukses | `bg-volt border-2 border-ink shadow-hard-sm px-4 py-2.5 text-xs font-mono font-bold` di atas konten, dismiss otomatis 4 detik, tombol `✕` ber-`aria-label="Tutup notifikasi"` |
| Empty state | Panel `bg-paper border-2 border-ink border-dashed p-6 text-center` atau kartu `bg-ink text-paper` dengan CTA tegas (contoh: `Belum ada tiket aktif.` + `Lihat Katalog Event`; `Belum ada hasil yang dipublikasikan.` + `Cari Kompetisi`) |
| Modal konfirmasi logout | Overlay `fixed inset-0 z-50`, panel `max-w-sm bg-paper border-2 border-ink shadow-hard-lg`, header `bg-ink text-paper`, tombol `Batal` dan `Ya, keluar`, `role="dialog"`, `aria-modal="true"`, tutup dengan Escape/klik overlay |
| Konfirmasi destruktif lain | Memakai dialog bawaan browser (`onsubmit="return confirm(...)"`) untuk hapus event, batalkan pendaftaran, batalkan peserta |
| Pagination | **Belum diimplementasikan** (data event masih kecil); bila ditambahkan, gunakan gaya tombol `border-2 border-ink` dengan halaman aktif `bg-volt` |

## 5. Layout dan Spacing

| Aspek | Nilai |
| --- | --- |
| Container utama | `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` (dasbor/katalog/landing) atau `max-w-6xl mx-auto px-4 sm:px-6 lg:px-8` (tiket dan hasil) |
| Kartu auth | `max-w-md w-full` di tengah vertikal (`min-h-[60vh] flex items-center justify-center px-4 py-12`) |
| Padding kartu | `p-5 sm:p-6` untuk panel utama; `p-4` untuk kartu daftar; `p-3.5` untuk stat card |
| Jarak vertikal halaman | `py-6 space-y-6` (dasbor/katalog/tiket), `pt-8 pb-14` (landing) |
| Grid dasbor penyelenggara | `grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4` |
| Grid statistik | `grid grid-cols-2 lg:grid-cols-4 gap-3` |
| Grid landing | `grid grid-cols-1 lg:grid-cols-12 gap-10 items-center` (hero 5/12 + panel 7/12) |
| Grid detail event | `grid grid-cols-1 lg:grid-cols-12 gap-6 items-start` (konten 7/12 + panel pendaftaran 5/12) |
| Grid form | Satu kolom di dalam kartu; dua kolom hanya untuk baris field berdampingan (`grid sm:grid-cols-2 gap-3`) |
| Spacing skala | Kelipatan Tailwind 4 (`gap-2`–`gap-6`, `space-y-3`–`space-y-6`) |

## 6. Responsif

| Breakpoint | Perilaku |
| --- | --- |
| 375 px (mobile) | Header membungkus; semua grid satu kolom; kartu memenuhi lebar dengan `px-4`; tabel lebar discroll horizontal (`overflow-x-auto`), bukan dipecah menjadi kartu; tombol aksi penuh/`w-full` pada form auth dan aksi utama; timer tetap `text-4xl`; kode proyektor `text-5xl`. |
| 768 px (`sm`) | Kartu daftar event 2 kolom; stat card 2 kolom; tombol dan label membesar (`sm:text-sm`); kartu auth tetap `max-w-md`; header tidak lagi sempit. |
| 1280 px (`lg`) | Container `max-w-7xl`; kartu daftar event 3 kolom; stat card 4 kolom; landing 12 kolom (5+7); detail event 12 kolom (7+5); tiket digital memakai panel gelap; mode proyektor memakai kode `lg:text-8xl`. |

Aturan: **jangan** menyembunyikan informasi penting di mobile; **jangan** memakai lebar tetap pada kartu; **jangan** mengandalkan hover untuk aksi utama.

## 7. Aksesibilitas

- `lang="id"` pada `<html>`, Bahasa Indonesia di seluruh antarmuka.
- Skip link `Lewati ke konten utama` (terlihat saat fokus) menuju `main#konten`.
- Fokus keyboard global di `resources/css/app.css`: `outline: 3px solid #141210` + `outline-offset: 2px` + ring `box-shadow 0 0 0 5px #DDF216` pada `a, button, input, select, textarea, summary` saat `:focus-visible`.
- Modal logout: `role="dialog"`, `aria-modal="true"`, `aria-labelledby`, dapat ditutup dengan `Escape`.
- Tombol ikon `✕` flash memiliki `aria-label="Tutup notifikasi"`.
- Status selalu berteks, tidak hanya warna.
- Kontras warna utama lolos AA (lihat bagian 1.2).
- **Keterbatasan yang diketahui**: target sentuh beberapa tombol kecil di tabel belum 44×44 px; beberapa label form belum terhubung eksplisit via `for`/`id`; fokus belum dikelola (focus trap) di dalam modal logout; tabel lebar mengandalkan scroll horizontal. Perbaikan dicatat di rekomendasi laporan pengujian.
- Ikon tidak memakai pustaka eksternal; simbol teks (`✕`, `+`) selalu disertai teks atau `aria-label`.

## 8. Aturan "Jangan"

1. **Jangan** menambah warna di luar palet kraft/paper/ink/volt, amber-400 (warning), rose-700/800 (danger), dan netral stone/white untuk permukaan.
2. **Jangan** memakai radius sudut (`rounded-*`) pada komponen aplikasi.
3. **Jangan** memakai bayangan blur, gradasi, glassmorphism, atau efek neon; hanya hard shadow offset.
4. **Jangan** memakai `volt` pada lebih dari satu aksi utama per layar.
5. **Jangan** memakai Anton untuk teks panjang, paragraf, atau sel tabel.
6. **Jangan** memuat font, ikon, atau skrip dari CDN; semua aset lewat Vite/`@fontsource`.
7. **Jangan** menampilkan `scores.private_note` (catatan privat juri) di halaman peserta atau export.
8. **Jangan** menyembunyikan aksi penting hanya di balik hover atau warna.
9. **Jangan** memakai teks Inggris di UI (label teknis seperti `NPM`, `ZIP`, `URL`, `EXPORT` yang lazim dipertahankan).
10. **Jangan** mengubah token `kraft`, `kraftdark`, `paper`, `ink`, `volt` tanpa memperbarui dokumen ini dan wireframe.
11. **Jangan** memakai `{!! !!}` untuk input pengguna.
12. **Jangan** menambah sidebar; navigasi utama adalah header sticky + aksi kontekstual di halaman.

## 9. Checklist Implementasi

| Halaman / Komponen | Token & Gaya | Status |
| --- | --- | --- |
| Layout global (`layouts/app.blade.php`) | `bg-kraft`, `bg-paper`, `bg-ink`, `text-volt`, `shadow-hard`, skip link, fokus global | ✅ |
| Beranda (`landing.blade.php`) | Hero Anton, badge `bg-ink text-volt`, kartu alur event, CTA volt | ✅ |
| Login / Register / Ganti password | Kartu auth paper + header ink, input `border-2`, error rose, tombol volt | ✅ |
| Katalog event (`events/index.blade.php`) | Panel filter paper, kartu event 3 kolom, badge kategori/status, empty state | ✅ |
| Detail event (`events/show.blade.php`) | Hero event, panel pendaftaran gelap, info jadwal/kuota, papan peringkat published | ✅ |
| Dasbor penyelenggara | Kartu paper, tombol `+ Buat Event Baru`, kartu event `hover:bg-volt/20`, stat card | ✅ |
| Buat / Edit event | Form satu kolom, opsi kompetisi, info bobot skor, tombol primary + batal | ✅ |
| Detail event penyelenggara | Stat card, panel check-in gelap, badge status, tabel `overflow-x-auto`, aksi cepat | ✅ |
| Mode proyektor check-in | Panel `bg-ink`, kode `bg-volt` `font-mono`, timer besar, tombol rotasi/tambah/tutup | ✅ |
| Monitoring | Tabel lebar `overflow-x-auto`, badge kehadiran, form status/verifikasi, tautan karya & ZIP | ✅ |
| Form penilaian juri | Panel input 4 aspek, preview total Alpine, textarea catatan privat/umpan balik, tombol primary | ✅ |
| Dasbor peserta | Kartu tiket digital, badge kehadiran, aksi buka tiket/batal, rekomendasi event | ✅ |
| Tiket digital peserta | Panel gelap `bg-ink`, kode tiket `bg-paper`, form check-in, form karya, ringkasan skor published | ✅ |
| Hasil kompetisi | Kartu skor pribadi, umpan balik, papan peringkat published tanpa catatan privat | ✅ |
| Halaman error 403/404/500 | Kartu paper + badge `ERROR // kode`, CTA `Kembali ke Beranda` | ✅ |
| Flash message | Banner volt, auto-dismiss 4 detik, tombol tutup berlabel | ✅ |
| Modal konfirmasi logout | Overlay, panel paper, `role="dialog"`, tombol `Batal`/`Ya, keluar` | ✅ |
| Pagination | Belum diperlukan untuk skala data saat ini | — (belum ada) |
| Komponen Blade `x-*` | Markup masih berupa utility class berulang; refactor disarankan | — (rekomendasi) |
| Target sentuh 44 px & `for`/`id` label | Sebagian tombol tabel dan label belum memenuhi | — (rekomendasi) |
