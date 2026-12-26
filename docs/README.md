# Indeks Dokumentasi — EventRuangCoding

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventRuangCoding |
| Versi dokumen | `2.0` |
| Tanggal | 23 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| URL lokal | `http://ruangcoding.test` |
| URL deployment sebelumnya | <https://ruang-coding.infinityfreeapp.com/> (perlu redeploy untuk versi event) |
| Referensi | `README.md`, `AGENTS.md`, `DESIGN.md` |

Dokumentasi proyek mengikuti alur tujuh tahap pada folder `prompts/`. Proyek dikonversi dari aplikasi pengelolaan kelas menjadi platform event **EventRuangCoding**; seluruh dokumen diturunkan dari source code dan hasil verifikasi nyata di lingkungan lokal. Tahap 00 dijalankan sebagai audit dan penyesuaian fondasi tanpa menimpa source code yang sudah berfungsi.

## Indeks Tahap

| Tahap | Folder | Isi | Status | Tautan |
| ---: | --- | --- | --- | --- |
| 00 | Root proyek | Audit source code, konfigurasi `.env.example`, `config/app.php`, README, dan konteks proyek di `AGENTS.md` | Selesai | [`../README.md`](../README.md) · [`../AGENTS.md`](../AGENTS.md) |
| 01 | `01_Analisis_Kebutuhan` | Analisis kebutuhan: aktor, kebutuhan fungsional/non-fungsional, aturan bisnis, entitas data, alur, asumsi | Selesai | [`01_Analisis_Kebutuhan/analisis-kebutuhan.md`](01_Analisis_Kebutuhan/analisis-kebutuhan.md) |
| 02 | `02_Rancangan_Sistem` | Rancangan arsitektur, modul, 46 rute (43 rute aplikasi + 3 framework), tabel domain event, proses, antarmuka, keamanan, deployment, diagram Mermaid | Selesai | [`02_Rancangan_Sistem/rancangan-sistem.md`](02_Rancangan_Sistem/rancangan-sistem.md) · [`diagram-mermaid.md`](02_Rancangan_Sistem/diagram-mermaid.md) |
| 03 | `03_Desain_UI_UX` | Design system **Kraft Editorial** di `DESIGN.md`, dokumentasi UI/UX, wireframe, dan screenshot | Selesai | [`03_Desain_UI_UX/README.md`](03_Desain_UI_UX/README.md) · [`../DESIGN.md`](../DESIGN.md) · [`Wireframe/index.md`](03_Desain_UI_UX/Wireframe/index.md) |
| 04 | `04_Pengembangan_Aplikasi` | Ringkasan implementasi aplikasi, struktur modul, inventaris halaman, aturan bisnis, keamanan, dan batasan | Selesai | [`04_Pengembangan_Aplikasi/README.md`](04_Pengembangan_Aplikasi/README.md) |
| 05 | `05_Pengujian_Sistem` | Laporan pengujian: 66 test otomatis lulus (339 assertion), pemetaan kebutuhan, checklist verifikasi manual, batasan | Selesai | [`05_Pengujian_Sistem/laporan-pengujian.md`](05_Pengujian_Sistem/laporan-pengujian.md) |
| 06 | `06_Aplikasi_Final` | Status deployment sebelumnya, verifikasi lokal, checklist hosting, panduan deployment, batasan produksi | Selesai | [`06_Aplikasi_Final/README.md`](06_Aplikasi_Final/README.md) |
| 07 | `07_Laporan_Akhir` | Panduan penggunaan aplikasi berbahasa Indonesia untuk Pengunjung Publik, Peserta, Penyelenggara, dan operator teknis | Selesai | [`07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) |

## Dokumen Pendukung

| Dokumen | Isi | Tautan |
| --- | --- | --- |
| `panduan-penggunaan-web.md` | Panduan singkat memakai web untuk pengunjung, peserta, dan penyelenggara | [`panduan-penggunaan-web.md`](panduan-penggunaan-web.md) |
| `README.md` root | Ringkasan aplikasi, teknologi, instalasi, akun demo, fitur, keamanan, deployment, tautan dokumen | [`../README.md`](../README.md) |
| `DESIGN.md` | Sistem desain **Kraft Editorial**: token warna, tipografi, bentuk, komponen, layout, responsif, aksesibilitas, checklist | [`../DESIGN.md`](../DESIGN.md) |
| `AGENTS.md` | Panduan konteks proyek untuk agen pengembang | [`../AGENTS.md`](../AGENTS.md) |
| `panduan-favicon-splash.md` | Panduan aset favicon dan animasi splash | [`panduan-favicon-splash.md`](panduan-favicon-splash.md) |

## Ringkasan Konsistensi

| Aspek | Nilai yang dipakai di seluruh dokumen |
| --- | --- |
| Nama proyek | EventRuangCoding |
| Aktor | Pengunjung Publik, Penyelenggara, Peserta (dua peran login; tidak ada administrator web) |
| URL lokal | `http://ruangcoding.test` |
| URL deployment sebelumnya | <https://ruang-coding.infinityfreeapp.com/> (versi event perlu redeploy) |
| Repositori / branch | `https://github.com/si-oss08/RuangCoding.git` / `master` |
| Akun penyelenggara demo | `penyelenggara@eventruangcoding.test` / `penyelenggara123` |
| Akun peserta demo | NPM `24105111001` / `peserta123` (atau `peserta@eventruangcoding.test`) |
| Pengujian | 66 test lulus, 339 assertion, 0 gagal |
| Desain | **Kraft Editorial** — `kraft #C4A57B`, `paper #F7F5F0`, `ink #141210`, `volt #DDF216` |
| Tanggal konversi & verifikasi | 23 Desember 2026 |

## Status Tahap

Seluruh tahap 00–07 berstatus **Selesai**. Versi EventRuangCoding sudah diverifikasi di lingkungan lokal (test otomatis, Pint, build aset, preview halaman utama). Deployment sebelumnya di InfinityFree dicatat pada [`06_Aplikasi_Final/README.md`](06_Aplikasi_Final/README.md); versi event perlu diunggah ulang mengikuti checklist. Tidak ada commit, push, atau PR yang dibuat tanpa permintaan eksplisit.
