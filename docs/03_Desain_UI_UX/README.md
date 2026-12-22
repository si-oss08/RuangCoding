# Tahap 03 — Desain UI/UX — RUANG NGODING

| Atribut | Keterangan |
| --- | --- |
| Proyek | RUANG NGODING |
| Versi dokumen | `1.0` |
| Tanggal | 22 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `DESIGN.md`, `docs/03_Desain_UI_UX/Wireframe/index.md`, `docs/03_Desain_UI_UX/Screenshot/` |

## Ringkasan Arah Desain

| Aspek | Isi |
| --- | --- |
| Nama tema | **Kraft Editorial** |
| Mood | tegas, editorial, praktis |
| Palet utama | `kraft #C4A57B`, `paper #F7F5F0`, `ink #141210`, `volt #DDF216`, `kraftdark #A68459` |
| Semantik | sukses = `volt #DDF216`, peringatan = `amber-400 #FBBF24`, bahaya = `rose-700 #BE123C` |
| Font | Display **Anton**, body **Plus Jakarta Sans**, mono **JetBrains Mono** (semua lokal via `@fontsource`) |
| Bentuk | Sudut tajam (radius 0), border 2px `ink`, hard shadow offset 2/4/6px |
| Navigasi | Header sticky tanpa sidebar; aksi kontekstual di dalam halaman |

Arah ini dipilih dari domain ujian praktik: tampilan harus terbaca jelas di proyektor kelas, kontras tinggi antara kertas kraft dan tinta, serta aksen volt tunggal untuk fokus (kode ujian, timer, tombol primer). Detail lengkap token, komponen, aturan "jangan", dan checklist ada di [`DESIGN.md`](../../DESIGN.md).

## Artefak Tahap 03

| Artefak | Lokasi | Keterangan |
| --- | --- | --- |
| Design system | [`DESIGN.md`](../../DESIGN.md) | Warna, tipografi, bentuk, komponen, layout, responsif, aksesibilitas, checklist |
| Token Tailwind | [`resources/css/app.css`](../../resources/css/app.css) | `@theme` berisi `--font-*`, `--color-kraft/kraftdark/paper/ink/volt`, alias semantik `--color-success/warning/danger/surface`, `--shadow-hard*`; aturan fokus global |
| Wireframe | [`Wireframe/`](Wireframe/) | 17 file SVG grayscale low-fidelity + [`index.md`](Wireframe/index.md) |
| Screenshot asli | [`Screenshot/`](Screenshot/) | Diambil pada tahap 04 dari aplikasi yang berjalan (lihat daftar di laporan pengujian) |

## State yang Dirancang

| Halaman | Normal | Kosong | Error validasi | Sukses | Loading / async | 403 / 404 |
| --- | --- | --- | --- | --- | --- | --- |
| Beranda | Hero + rubrik + langkah + aturan | — | — | — | — | — |
| Login / Register / Ganti password | Form satu kolom | — | Error di bawah field (rose-700) | Redirect + flash | — | — |
| Dasbor dosen | Grid kartu kelas | `Belum ada kelas.` + `+ Buat Kelas Baru` | — | Flash kode kelas dibuat | — | 403 lintas peran/dosen lain |
| Detail kelas | Statistik + aksi + 2 tabel | State kosong sesi (`Belum ada sesi.`) dan mahasiswa (`Belum ada mahasiswa.`) | Error durasi/sesi ganda | Flash aksi | — | 403 dosen lain |
| Mode proyektor | Kode besar + timer + tombol | — | — | — | Polling status 12 detik; reload saat sesi ditutup | 403 |
| Monitoring | Tabel mahasiswa + aksi | Tabel kosong dengan pesan | Error validasi form inline | Flash tersimpan | Polling 12 detik, indikator diperbarui | 403 |
| Form penilaian | 4 input + preview total + 2 textarea | — | Komponen wajib 0–100 | Flash total tersimpan | Preview Alpine lokal | 403 |
| Ruang ujian mahasiswa | Lobby kode → aktif timer → form | State menunggu (`Belum ada sesi ujian...`) | Kode salah / waktu habis / validasi URL & ZIP | Banner berhasil dikumpulkan | Polling 12 detik; auto-submit saat waktu habis; form terkunci | 403 kelas lain |
| Daftar nilai | Terkunci atau nilai pribadi + tabel teman | Tabel kelas kosong | — | — | — | 403 |
| Error | Kartu pesan + CTA | — | — | — | — | 403/404/500 konsisten |

## Inventaris Komponen

Aplikasi yang sudah ada menerapkan gaya melalui utility class berulang di Blade. Tabel berikut mencatat komponen yang **benar-benar ada** dan komponen yang **disarankan** diekstrak pada refactor berikutnya (tidak dibuat pada pengerjaan ini agar perilaku UI tidak berubah).

| Komponen | Dipakai di | Varian aktual | Status |
| --- | --- | --- | --- |
| Header sticky (`layouts/app.blade.php`) | Semua halaman | Guest (`Masuk`), Auth (pill nama + badge peran + `Keluar`) | Ada (inline layout) |
| Footer | Semua halaman | Identitas + rumus rubrik + copyright | Ada |
| Skip link & `main#konten` | Semua halaman | Difokuskan saat keyboard | Ada (ditambahkan tahap ini) |
| Kartu | Dasbor, auth, detail kelas, monitoring, mahasiswa, error | Paper utama, kartu daftar, kartu auth, kartu gelap, stat card | Ada (utility class) |
| Tombol | Semua halaman | Primary (volt), secondary (paper), dark (ink), ghost (stone), danger (rose-700) | Ada (utility class) |
| Badge status | Detail kelas, monitoring, ruang ujian, proyektor | Netral, volt, warning (amber), danger (rose) | Ada (utility class) |
| Form field | Auth, kelas, sesi, monitoring, penilaian, pengumpulan | Input, URL, password, textarea, select, file | Ada (utility class) |
| Flash message | Layout global | Banner volt auto-dismiss 3 detik | Ada (inline layout) |
| Modal konfirmasi | Logout | Dialog `role="dialog"` + overlay | Ada (inline layout) |
| Konfirmasi browser | Hapus kelas, hapus akun, tutup ujian | `confirm()` bawaan | Ada |
| Empty state | Dasbor dosen, detail kelas, monitoring, dasbor mahasiswa | Kartu paper/ink + CTA | Ada (inline) |
| `x-navbar`, `x-card`, `x-btn`, `x-badge`, `x-input`, `x-flash` | — | — | **Rekomendasi refactor** (belum ada file komponen) |
| `x-pagination` | — | — | Belum diperlukan (data kecil) |

## Responsif dan Aksesibilitas

| Lebar | Perilaku utama |
| --- | --- |
| 375 px | Satu kolom, header membungkus, tabel lebar discroll horizontal, tombol utama penuh pada form |
| 768 px | Kartu dasbor 2 kolom, stat card 2 kolom, tipografi naik (`sm:`) |
| 1280 px | Container `max-w-7xl`, kartu dasbor 3 kolom, stat card 4 kolom, landing 12 kolom, monitoring penuh |

Aksesibilitas: `lang="id"`, skip link, fokus keyboard terlihat (outline ink + ring volt), modal logout `role="dialog"`/`aria-modal`, tombol tutup flash berlabel, status berteks tidak hanya warna, kontras AA. Keterbatasan yang dicatat: target sentuh beberapa tombol tabel <44 px, sebagian label belum terhubung via `for`/`id`, belum ada focus trap di modal logout. Detail di `DESIGN.md` bagian 7 dan laporan pengujian.

## Tautan

- Design system: [`DESIGN.md`](../../DESIGN.md)
- Wireframe: [`Wireframe/index.md`](Wireframe/index.md)
- Screenshot: [`Screenshot/`](Screenshot/) — diisi pada tahap 04
- Kebutuhan: [`docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md)
- Rancangan: [`docs/02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md)
