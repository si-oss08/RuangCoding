# Indeks Dokumentasi — RUANG NGODING

| Atribut | Keterangan |
| --- | --- |
| Proyek | RUANG NGODING |
| Versi dokumen | `1.0` |
| Tanggal | 22 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| URL web | <https://ruang-coding.infinityfreeapp.com/> |
| Referensi | `README.md`, `AGENTS.md`, `DESIGN.md`, `prompts/referensi/format-dokumen.md` |

Dokumentasi proyek mengikuti alur tujuh tahap pada folder `prompts/`. Karena proyek sudah ada sebelum prompt diterapkan, tahap 00 dijalankan sebagai audit dan penyesuaian fondasi tanpa menimpa source code yang sudah berfungsi. Seluruh dokumen diturunkan dari source code dan hasil verifikasi nyata di lingkungan lokal.

## Indeks Tahap

| Tahap | Folder | Isi | Status | Tautan |
| ---: | --- | --- | --- | --- |
| 00 | Root proyek | Audit source code existing, konfigurasi `.env.example`, `config/app.php`, README, dan konteks proyek di `AGENTS.md` | Selesai | [`../README.md`](../README.md) · [`../AGENTS.md`](../AGENTS.md) |
| 01 | `01_Analisis_Kebutuhan` | Analisis kebutuhan: 32 F (F-01–F-32), 10 NF (NF-01–NF-10), 15 BR (BR-01–BR-15), aktor, entitas, alur, matriks, asumsi | Selesai | [`01_Analisis_Kebutuhan/analisis-kebutuhan.md`](01_Analisis_Kebutuhan/analisis-kebutuhan.md) |
| 02 | `02_Rancangan_Sistem` | Rancangan arsitektur, modul, 40 rute web, 7 tabel domain, proses, antarmuka, keamanan, deployment, keterlacakan; 8 diagram Mermaid | Selesai | [`02_Rancangan_Sistem/rancangan-sistem.md`](02_Rancangan_Sistem/rancangan-sistem.md) · [`diagram-mermaid.md`](02_Rancangan_Sistem/diagram-mermaid.md) |
| 03 | `03_Desain_UI_UX` | Design system **Kraft Editorial** di `DESIGN.md`, 17 wireframe SVG grayscale, dokumentasi UI/UX, dan 23 screenshot asli | Selesai | [`03_Desain_UI_UX/README.md`](03_Desain_UI_UX/README.md) · [`../DESIGN.md`](../DESIGN.md) · [`Wireframe/index.md`](03_Desain_UI_UX/Wireframe/index.md) |
| 04 | `04_Pengembangan_Aplikasi` | Ringkasan implementasi aplikasi, struktur modul, inventaris halaman, aturan bisnis, keamanan, daftar screenshot, dan batasan | Selesai | [`04_Pengembangan_Aplikasi/README.md`](04_Pengembangan_Aplikasi/README.md) |
| 05 | `05_Pengujian_Sistem` | Laporan pengujian: 66 test otomatis lulus, matriks F/NF/BR, 40 skenario black-box, 14 skenario UAT, cacat dan perbaikannya, lampiran | Selesai | [`05_Pengujian_Sistem/laporan-pengujian.md`](05_Pengujian_Sistem/laporan-pengujian.md) |
| 06 | `06_Aplikasi_Final` | Status **Dideploy di InfinityFree** (`https://ruang-coding.infinityfreeapp.com/`), akun demo, verifikasi lokal pra-deploy, checklist hosting, panduan deployment Laravel Cloud/shared hosting, batasan produksi | Selesai | [`06_Aplikasi_Final/README.md`](06_Aplikasi_Final/README.md) |
| 07 | `07_Laporan_Akhir` | Panduan penggunaan aplikasi berbahasa Indonesia untuk Pengunjung Publik, Mahasiswa, Dosen, dan operator; status, glossary, troubleshooting, lampiran screenshot/wireframe/menu | Selesai | [`07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) |

## Dokumen Pendukung

| Dokumen | Isi | Tautan |
| --- | --- | --- |
| `panduan-penggunaan-web.md` | Panduan singkat memakai web publik `https://ruang-coding.infinityfreeapp.com/` untuk pengunjung, mahasiswa, dan dosen | [`panduan-penggunaan-web.md`](panduan-penggunaan-web.md) |
| `README.md` root | Ringkasan aplikasi, teknologi, instalasi, akun demo, fitur, keamanan, deployment, tautan dokumen | [`../README.md`](../README.md) |
| `DESIGN.md` | Sistem desain **Kraft Editorial**: token warna, tipografi, bentuk, komponen, layout, responsif, aksesibilitas, checklist | [`../DESIGN.md`](../DESIGN.md) |
| `AGENTS.md` | Panduan konteks proyek untuk agen pengembang | [`../AGENTS.md`](../AGENTS.md) |
| Screenshot asli | 23 screenshot PNG berjalan di `http://ruangcoding.test` | [`03_Desain_UI_UX/Screenshot/`](03_Desain_UI_UX/Screenshot/) |
| Wireframe | 17 wireframe SVG grayscale dan indeksnya | [`03_Desain_UI_UX/Wireframe/index.md`](03_Desain_UI_UX/Wireframe/index.md) |

## Ringkasan Konsistensi

| Aspek | Nilai yang dipakai di seluruh dokumen |
| --- | --- |
| Nama proyek | RUANG NGODING |
| Aktor | Pengunjung Publik, Dosen, Mahasiswa (dua peran login; tidak ada administrator web) |
| URL lokal | `http://ruangcoding.test` |
| URL publik | <https://ruang-coding.infinityfreeapp.com/> (InfinityFree) |
| Repositori / branch | `https://github.com/si-oss08/RuangCoding.git` / `master` |
| Akun dosen demo | `dosen@ruangngoding.test` / `dosen12345` |
| Akun mahasiswa demo | NPM `24105111001` / `mahasiswa123` (kelas 5.2) |
| Kebutuhan | 32 F, 10 NF, 15 BR |
| Pengujian | 66 test lulus, 239 assertion; 40 skenario black-box; 14 skenario UAT |
| Desain | **Kraft Editorial** — `kraft #C4A57B`, `paper #F7F5F0`, `ink #141210`, `volt #DDF216` |
| Tanggal pengerjaan | 22 Desember 2026 |

## Status Tahap

Seluruh tahap 00–07 berstatus **Selesai**. Tahap 06 mencatat status deployment **Dideploy di InfinityFree** pada URL <https://ruang-coding.infinityfreeapp.com/>; detail verifikasi lokal dan catatan pasca-deploy ada di [`06_Aplikasi_Final/README.md`](06_Aplikasi_Final/README.md). Tidak ada commit, push, atau PR yang dibuat tanpa permintaan eksplisit.
