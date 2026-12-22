# Format Dokumen

Kerangka wajib untuk setiap artefak. Agent boleh menambah subbagian, tetapi tidak
boleh menghilangkan bagian yang diminta.

Semua dokumen memakai tabel metadata di awal:

| Atribut | Keterangan |
| --- | --- |
| Proyek | Nama proyek |
| Versi dokumen | `1.0` |
| Tanggal | Tanggal pengerjaan |
| Status | `Draf` / `Final` |
| Penyusun | Nama/kelompok (opsional) |
| Referensi | Dokumen terkait |

---

## 1. `01_Analisis_Kebutuhan/analisis-kebutuhan.md`

1. **Pendahuluan**
   - 1.1 Latar Belakang — masalah nyata, siapa yang terdampak, proses manual saat ini.
   - 1.2 Identifikasi Masalah — tabel: no, masalah, dampak, kebutuhan terkait.
   - 1.3 Tujuan — 4–5 tujuan terukur.
   - 1.4 Manfaat — tabel per aktor.
   - 1.5 Ruang Lingkup — tabel "termasuk" dan "tidak termasuk".
   - 1.6 Gambaran Umum Sistem — ringkasan solusi, jenis aplikasi, teknologi, bahasa.
   - 1.7 Pernyataan Kebutuhan (SRS) — ringkasan jumlah F/NF/BR dan rentang ID.
2. **Aktor dan Hak Akses** — tabel aktor, deskripsi, hak akses utama.
3. **Kebutuhan Fungsional** — dikelompokkan per modul; setiap baris: ID, kebutuhan,
   aktor, deskripsi, kriteria penerimaan yang bisa diuji.
4. **Kebutuhan Non-Fungsional** — performa, keamanan, usability, kompatibilitas,
   reliabilitas, maintainability, aksesibilitas, lokalisasi.
5. **Aturan Bisnis** — ID, aturan, alasan, modul yang menegakkan.
6. **Entitas Data dan Relasi** — entitas konseptual, atribut kunci, relasi, kardinalitas.
7. **Alur Proses Utama** — minimal tiga alur: autentikasi, transaksi inti, pengelolaan.
8. **Matriks Aktor terhadap Fitur** — tabel aktor × modul/fitur.
9. **Kesenjangan dan Rekomendasi** — hal di luar cakupan dan rencana berikutnya.
10. **Ringkasan Prioritas** — MoSCoW atau prioritas tinggi/sedang/rendah.
11. **Asumsi dan Pertanyaan Terbuka** — keputusan yang diturunkan dari judul.

Aturan:

- Setiap F wajib punya aktor dan kriteria penerimaan.
- Setiap BR wajib merujuk minimal satu F.
- Jangan menulis solusi UI detail di tahap ini; fokus pada kebutuhan.
- Jangan memasukkan pembayaran, email, atau mobile app kecuali diminta.

---

## 2. `02_Rancangan_Sistem/rancangan-sistem.md`

1. **Pendahuluan**
   - 1.1 Tujuan Dokumen
   - 1.2 Ruang Lingkup — tabel cakupan arsitektur, modul, basis data, antarmuka,
     keamanan, deployment.
   - 1.3 Dokumen Terkait
2. **Arsitektur Sistem**
   - 2.1 Gaya Arsitektur — monolitik modular, server-side rendering, alasan.
   - 2.2 Diagram Arsitektur — Mermaid.
   - 2.3 Komponen Utama — tabel komponen, lokasi, tanggung jawab.
   - 2.4 Alur Request — dari browser sampai response.
   - 2.5 Lingkungan Runtime — PHP, Laravel, MySQL, Node, Herd.
3. **Rancangan Modul**
   - 3.1 Peta Modul — modul dan fitur.
   - 3.2 Matriks Hak Akses — peran × aksi.
   - 3.3 Rancangan Rute dan Middleware — prefix, nama rute, middleware, controller.
   - 3.4 Navigasi per Peran — menu sidebar/navbar.
4. **Rancangan Basis Data**
   - 4.1 Prinsip Perancangan
   - 4.2 Relasi Antar Entitas — Mermaid ERD.
   - 4.3 Spesifikasi Tabel — kolom, tipe, nullable, default, constraint, index.
   - 4.4 Kardinalitas Relasi
   - 4.5 Enum dan Nilai Status — nilai, label, transisi yang diizinkan.
5. **Rancangan Proses**
   - 5.1–5.5 Alur utama dan transisi status.
   - 5.6 Penegakan Aturan Bisnis — tabel BR → lokasi penegakan (Form Request,
     Policy, service, unique index, transaksi).
6. **Rancangan Antarmuka**
   - 6.1 Arah Design System — nama tema, mood, palet awal.
   - 6.2 Layout dan Komponen — layout publik, auth, dashboard.
   - 6.3 Inventaris Halaman — tabel: no, halaman, rute, peran, komponen kunci.
   - 6.4 Responsif dan Aksesibilitas.
7. **Rancangan Keamanan** — autentikasi, RBAC, policy, validasi, CSRF, upload, IDOR.
8. **Rancangan Deployment**
   - 8.1 Topologi Lokal
   - 8.2 Topologi Produksi
   - 8.3 Kebutuhan Deployment — env, storage, queue, cron, backup.
9. **Keterlacakan ke Analisis Kebutuhan** — tabel F → modul → rute → tabel → test.
10. **Penutup**

Aturan:

- Setiap tabel di analisis harus muncul di ERD dan spesifikasi tabel.
- Setiap halaman di inventaris harus punya rute dan peran.
- Setiap rute tulis harus punya middleware dan otorisasi.
- Jangan merancang API terpisah jika aplikasi cukup server-side rendering.

---

## 3. `02_Rancangan_Sistem/diagram-mermaid.md`

Urutan wajib:

1. DFD Diagram Konteks
2. DFD Level 0
3. ERD
4. UML Use Case Diagram
5. UML Class Diagram
6. Activity Diagram — alur transaksi inti
7. Activity Diagram — alur pengelolaan data
8. Activity Diagram — alur verifikasi/administrasi

Setiap diagram:

- Mermaid valid di dalam blok kode dengan bahasa `mermaid`.
- Judul dan satu paragraf penjelasan.
- Nama aktor/entitas konsisten dengan dokumen 01 dan 02.
- Tidak ada node yatim atau relasi tanpa label yang jelas.

Ekspor SVG/PNG ke `Diagram/` jika tool tersedia. Jika tidak, Mermaid di Markdown
menjadi sumber utama; catat bahwa ekspor belum dilakukan.

---

## 4. `DESIGN.md` (root proyek)

1. **Warna**
   - Permukaan (canvas, surface, surface-2, raised, line, line-strong).
   - Teks (ink, muted, faint).
   - Aksen (accent, accent-hover, accent-soft, danger).
   - Aturan mutlak: warna terlarang, satu aksen per layar, makna status.
2. **Tipografi** — font display/body, ukuran, berat, aturan judul/eyebrow/paragraf.
3. **Bentuk dan Elevation** — radius, border, shadow, pemisah.
4. **Komponen** — tombol, form, kartu, tabel, badge, sidebar, empty state,
   pagination, modal/konfirmasi, tiket/receipt jika relevan.
5. **Layout dan Spacing** — container, grid, jarak section, padding kartu.
6. **Responsif** — perilaku di 375/768/1280, tabel, navigasi.
7. **Aksesibilitas** — kontras, focus, label, target sentuh.
8. **Checklist Implementasi** — daftar halaman/komponen yang sudah memakai token.

Aturan:

- Setiap warna punya token dan hex.
- Setiap komponen punya kelas/utility yang dipakai konsisten.
- Tidak ada warna di luar palet.
- Tulis aturan "jangan" secara eksplisit, bukan hanya contoh yang benar.

---

## 5. `03_Desain_UI_UX/Wireframe/`

- Format SVG low-fidelity (grayscale), satu file per halaman utama.
- Nama: `01-beranda.svg`, `02-katalog.svg`, `03-detail.svg`, dst.
- Setiap wireframe memuat: judul halaman, peran, rute, viewport, blok konten,
  tombol utama, dan state penting (kosong/error).
- Halaman CRUD yang polanya sama boleh memakai satu wireframe dengan catatan variasi.
- Sertakan `index.md` berisi tabel: file, halaman, peran, rute, status.

Screenshot asli **tidak** dibuat di tahap ini. Screenshot diambil pada tahap
pengembangan setelah UI jadi, lalu disimpan di `03_Desain_UI_UX/Screenshot/`.

---

## 6. `04_Pengembangan_Aplikasi/README.md`

- Judul proyek dan ringkasan satu paragraf.
- Tabel: repositori, branch, framework, PHP, basis data, pengujian.
- Cara menjalankan singkat (link ke `README.md` root).
- Tautan ke dokumen 01, 02, 05, 06, 07.
- Catatan bahwa source code ada di repository, bukan diduplikasi di folder dokumen.

---

## 7. `05_Pengujian_Sistem/laporan-pengujian.md`

1. **Ringkasan Eksekutif** — jumlah test, lulus/gagal, cakupan, kesimpulan singkat.
2. **Tujuan dan Ruang Lingkup**
   - 2.1 Tujuan
   - 2.2 Lingkup — apa yang diuji dan tidak diuji.
3. **Lingkungan Pengujian** — PHP, Laravel, PHPUnit, DB, OS, tanggal, commit.
4. **Data Uji**
   - 4.1 Akun Demo — tabel peran, email, kata sandi.
   - 4.2 Isolasi Data — `RefreshDatabase`, SQLite in-memory, factory.
5. **Strategi dan Metode** — otomatis, black-box, UAT, keamanan, regresi.
6. **Hasil Pengujian Otomatis**
   - 6.1 Ringkasan — total, lulus, gagal, durasi.
   - 6.2 Sebaran Test per Kelas — tabel kelas, jumlah, cakupan.
   - 6.3 Test Baru pada Tahap Ini.
7. **Matriks Keterlacakan Kebutuhan** — F/NF/BR → test → status.
8. **Skenario Black-Box** — per modul; kolom: ID, prasyarat, langkah, hasil yang
   diharapkan, hasil aktual, status.
9. **Skenario UAT** — per peran; kolom: ID, peran, skenario, hasil, status.
10. **Catatan Cacat dan Batasan** — ID, severity, deskripsi, status, perbaikan.
11. **Kesimpulan dan Rekomendasi**
    - 11.1 Kesimpulan
    - 11.2 Rekomendasi
12. **Lampiran**
    - 12.1 Bukti Tangkapan Layar
    - 12.2 Berkas Test
    - 12.3 Perintah Reproduksi

Aturan:

- Jangan menulis "semua lulus" tanpa output test yang mendukung.
- Setiap F wajib muncul di matriks keterlacakan.
- Setiap bug yang ditemukan wajib punya status dan tindakan.
- Skenario negatif dan batas peran wajib ada.

---

## 8. `06_Aplikasi_Final/README.md`

- Metadata: status, URL lokal, URL publik, repositori, branch, versi, tanggal.
- **Akun Demo** — tabel peran, email, kata sandi.
- **Verifikasi Hosting** — tabel pemeriksaan dan hasil (beranda, katalog, login
  tiap peran, aset, database).
- **Checklist Hosting** — langkah, perintah/nilai, status.
- **Batasan** — hal yang belum tersedia di produksi.
- **Tautan Terkait** — aplikasi, repo, laporan pengujian, panduan penggunaan.

Jika deployment belum dilakukan, tulis status `Belum dideploy` dan sertakan panduan
langkahnya. Jangan mengarang URL publik.

---

## 9. `07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`

- Sampul: judul, subjudul, versi, tanggal.
- Daftar isi.
1. **Tentang Aplikasi** — fitur utama, peran, kebutuhan perangkat.
2. **Memulai** — membuka aplikasi, akun demo, login, logout, registrasi.
3. **Panduan Pengunjung Publik** — beranda, katalog, filter, detail.
4. **Panduan Peserta** — dasbor, transaksi inti, riwayat, pembatalan, tiket.
5. **Panduan Penyelenggara** — dasbor, membuat/mengubah data, peserta, verifikasi.
6. **Panduan Administrator** — dasbor, moderasi, kategori, pengguna, laporan.
7. **Pengelolaan Profil**.
8. **Arti Status dan Istilah** — tabel status dan glossary.
9. **Penanganan Masalah Umum** — gejala, penyebab, solusi.
10. **Batasan dan Rekomendasi**.
- Lampiran: daftar screenshot, wireframe, peta menu per peran, tautan, bantuan.

Aturan:

- Setiap langkah memakai label tombol/menu yang benar-benar ada di aplikasi.
- Setiap bagian peran memuat minimal satu alur end-to-end.
- Screenshot diberi nomor dan caption.
- Jangan memakai istilah internal kode di panduan pengguna.

---

## 10. `docs/README.md`

Tabel indeks:

| Tahap | Folder | Isi | Status | Tautan |
| --- | --- | --- | --- | --- |
| 01 | `01_Analisis_Kebutuhan` | ... | Selesai | ... |
| ... | ... | ... | ... | ... |

Status: `Belum`, `Draf`, `Selesai`, `Revisi`.

---

## 11. Aturan Penomoran

| Artefak | Format | Contoh |
| --- | --- | --- |
| Kebutuhan fungsional | `F-01` | `F-01` |
| Kebutuhan non-fungsional | `NF-01` | `NF-01` |
| Aturan bisnis | `BR-01` | `BR-01` |
| Skenario black-box | `BB-01` | `BB-01` |
| Skenario UAT | `UAT-01` | `UAT-01` |
| Cacat | `BUG-01` | `BUG-01` |
| Halaman wireframe | `01-beranda.svg` | `01-beranda.svg` |

Jangan mengubah ID setelah dokumen dirujuk tahap lain. Jika requirement dihapus,
tandai `Dibatalkan`, jangan pakai ulang ID-nya.
