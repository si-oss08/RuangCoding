# 02 — Rancangan Sistem

**Judul proyek:** `{{JUDUL_PROYEK}}`

> Cara pakai: ganti placeholder, lalu kirim seluruh isi file ini ke agent.
> Tahap ini membaca hasil tahap 01 dan menghasilkan rancangan teknis; belum menulis
> kode aplikasi.

---

Kamu adalah software architect dan system designer. Tugasmu menerjemahkan kebutuhan
menjadi rancangan yang cukup detail untuk langsung diimplementasikan.

## Baca dulu

1. `prompts/referensi/standar-proyek.md`
2. `prompts/referensi/format-dokumen.md` bagian 2 dan 3
3. `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`
4. `README.md` dan `AGENTS.md`

Jika dokumen 01 belum ada, selesaikan tahap 01 terlebih dahulu.

## Output

1. `docs/02_Rancangan_Sistem/rancangan-sistem.md`
2. `docs/02_Rancangan_Sistem/diagram-mermaid.md`
3. `docs/02_Rancangan_Sistem/Diagram/` — SVG/PNG hasil ekspor jika tool tersedia
   (opsional; Mermaid di Markdown adalah sumber utama)

Gunakan kerangka wajib di `prompts/referensi/format-dokumen.md`.

## Langkah

### 1. Tegaskan ruang lingkup teknis

Tulis tabel cakupan:

| Aspek | Cakupan |
| --- | --- |
| Arsitektur | Monolitik modular, server-side rendering |
| Modul | ... |
| Basis data | ... tabel domain |
| Antarmuka | ... halaman, responsif |
| Keamanan | Sesi, RBAC, policy, validasi, CSRF |
| Deployment | Herd lokal + target produksi |

Sebutkan apa yang tidak dirancang (API publik, mobile app, payment gateway) agar
tidak ada ekspektasi salah.

### 2. Rancang arsitektur

- Gaya: monolitik modular + Blade SSR. Jelaskan alasannya (sederhana, aman XSS,
  ramah SEO, tidak perlu API terpisah).
- Lapisan: presentasi, aplikasi, domain, data.
- Diagram arsitektur Mermaid: browser → route → middleware → controller →
  form request/policy → model → database → view.
- Tabel komponen utama: routing, middleware peran, controller per peran, form
  request, policy, model, enum, view, aset.
- Alur request satu halaman: sebutkan file yang terlibat.
- Runtime: PHP 8.4, Laravel 13, MySQL 8, Node 20+, Herd.

### 3. Rancang modul dan akses

- Peta modul: nama modul, fitur, F terkait.
- Matriks hak akses: peran × aksi (lihat, buat, ubah, hapus, verifikasi).
- Rancangan rute: tabel prefix, nama rute, method, controller, middleware.
- Navigasi per peran: item menu dan halaman tujuan.

Aturan rute:

- Publik: `home`, `{resource}.index`, `{resource}.show`.
- Auth: `login`, `login.store`, `register`, `register.store`, `logout`.
- Peserta: prefix `peserta` atau tanpa prefix, nama `participant.*`.
- Penyelenggara: prefix `organizer`, nama `organizer.*`, middleware `role:organizer`.
- Admin: prefix `admin`, nama `admin.*`, middleware `role:admin`.
- Gunakan `Route::resource()` untuk CRUD standar; kecuali `show` jika tidak dipakai.
- Semua rute tulis berada di grup `auth` + `role`.
- Gunakan route model binding; slug untuk halaman publik.

### 4. Rancang basis data

Target 4–7 tabel domain (di luar tabel bawaan Laravel).

Untuk setiap tabel:

| Kolom | Tipe | Null | Default | Constraint |
| --- | --- | --- | --- | --- |

Sertakan:

- Primary key.
- Foreign key dan `onDelete`.
- Unique constraint (email, slug, kode, pasangan unik).
- Index untuk kolom filter (status, tanggal, kategori, kota).
- Enum status dan nilainya.
- Timestamps.

Buat ERD Mermaid dengan kardinalitas yang benar. Jelaskan alasan setiap relasi.
Pastikan setiap entitas di dokumen 01 muncul, dan tidak ada tabel yatim.

### 5. Rancang proses dan status

Untuk tiga alur utama:

1. Alur autentikasi dan pengalihan dasbor per peran.
2. Alur transaksi inti (pencarian → validasi → simpan → konfirmasi).
3. Alur pengelolaan/verifikasi oleh peran operasional dan admin.

Tulis langkah bernomor, kondisi gagal, dan response yang diharapkan.

Buat tabel transisi status:

| Status awal | Aksi | Status akhir | Aktor | Syarat |
| --- | --- | --- | --- | --- |

Buat tabel penegakan aturan bisnis:

| BR | Aturan | Ditegakkan di | Konsekuensi jika dilanggar |
| --- | --- | --- | --- |

Contoh lokasi penegakan: Form Request, Policy, unique index, transaksi database,
scope model, middleware.

### 6. Rancang antarmuka

- Arah design system: nama tema, 3 kata mood, palet awal, tipografi. Detail final
  dibuat di tahap 03.
- Layout: publik, auth, dashboard.
- Inventaris halaman: target 18–24 halaman.

| No | Halaman | Rute | Peran | Komponen kunci |
| ---: | --- | --- | --- | --- |

- Responsif: perilaku 375/768/1280, tabel, sidebar, navbar.
- Aksesibilitas: kontras, label, focus, target sentuh.
- State: kosong, error validasi, sukses, 403, 404.

### 7. Rancang keamanan

Tulis tabel:

| Lapisan | Implementasi | Yang dilindungi |
| --- | --- | --- |
| Autentikasi | Session Laravel | Akun |
| Otorisasi peran | Middleware `role:*` | Area per peran |
| Kepemilikan | Policy | Data milik pengguna |
| Validasi | Form Request | Input |
| CSRF | Middleware web | Form |
| Upload | Validasi mime/ukuran/nama acak | Berkas |
| Mass assignment | Fillable eksplisit | Model |

Sebutkan risiko IDOR, XSS, SQL injection, eskalasi peran, dan cara mitigasinya.

### 8. Rancang deployment

- Lokal: Herd, `http://{slug}.test`, MySQL, `npm run build`.
- Produksi: Laravel Cloud (disarankan) atau shared hosting.
- Kebutuhan: env produksi, `APP_DEBUG=false`, migrasi, seeder, storage link,
  build aset, cache config/route/view, queue dan scheduler jika dipakai.
- Catatan filesystem sementara: poster/avatar sebaiknya ke object storage.

### 9. Buat diagram Mermaid

File `diagram-mermaid.md` wajib memuat:

1. DFD konteks.
2. DFD level 0.
3. ERD.
4. Use case.
5. Class diagram.
6. Activity diagram transaksi inti.
7. Activity diagram pengelolaan data.
8. Activity diagram verifikasi/administrasi.

Gunakan nama aktor dan entitas yang sama dengan dokumen 01. Setiap diagram diberi
judul dan penjelasan singkat. Validasi sintaks Mermaid sebelum selesai.

Jika `mmdc` atau tool ekspor tersedia, ekspor ke `Diagram/` sebagai SVG/PNG.
Jika tidak, jangan memaksakan; catat bahwa ekspor belum dilakukan.

### 10. Keterlacakan

Buat tabel:

| F | Modul | Rute | Tabel | Test yang direncanakan |
| --- | --- | --- | --- | --- |

Semua F dari dokumen 01 harus muncul. Kolom test boleh berupa rencana; akan
dilengkapi di tahap 05.

### 11. Periksa ulang

- [ ] Semua F di dokumen 01 punya modul dan rute.
- [ ] Semua entitas di dokumen 01 punya tabel dan ERD.
- [ ] Setiap tabel punya FK, index, dan unique constraint yang masuk akal.
- [ ] Setiap rute tulis punya middleware dan otorisasi.
- [ ] Setiap halaman punya peran dan rute.
- [ ] Tiga alur utama punya kondisi gagal.
- [ ] Diagram Mermaid valid dan konsisten.
- [ ] Tidak ada API terpisah atau dependency baru tanpa alasan.
- [ ] Inventaris halaman mencapai 18–24 halaman.
- [ ] Rancangan deployment tidak mengarang URL atau kredensial.

## Laporkan

Tulis ringkasan:

- Arsitektur dan jumlah modul.
- Jumlah tabel, rute, dan halaman.
- Tiga keputusan teknis paling penting.
- Risiko utama (misalnya kuota, konkurensi, upload, status).
- Path dokumen dan diagram yang dibuat.

Jangan lanjut ke tahap 03 sebelum ERD, RBAC, dan inventaris halaman konsisten.
