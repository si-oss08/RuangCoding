# Standar Proyek

Dokumen ini adalah acuan tetap untuk semua tahap. Agent wajib membacanya sebelum
menjalankan tahap `00` sampai `07`.

Jika ada konflik antara dokumen ini dan permintaan user, permintaan user menang.
Catat penyimpangan di bagian **Asumsi** dokumen tahap terkait.

---

## 1. Prinsip Kerja Agent

1. **Satu judul cukup.** Turunkan domain, peran, fitur, dan nama entitas dari judul.
   Jangan bertanya untuk hal yang bisa diputuskan dengan default di dokumen ini.
2. **Tulis asumsi.** Setiap keputusan yang diturunkan dari judul dicatat di dokumen
   analisis kebutuhan, bukan disembunyikan.
3. **Selesaikan berurutan.** Output tahap sebelumnya adalah input tahap berikutnya.
   Jangan melompati tahap atau membuat dokumen tahap 05 sebelum aplikasi ada.
4. **Verifikasi, jangan berasumsi.** Jalankan perintah, buka halaman, baca error,
   tangkap screenshot. Jangan menulis "sudah diuji" tanpa bukti.
5. **Konsisten.** Nama proyek, peran, istilah status, warna, dan penomoran requirement
   harus sama di seluruh kode dan dokumen.
6. **Jangan merusak pekerjaan user.** Sebelum menimpa file, baca isinya. Jika folder
   sudah berisi kode, audit dulu dan sesuaikan, jangan hapus.

---

## 2. Stack Baseline

| Lapisan | Teknologi |
| --- | --- |
| Bahasa | PHP 8.4 |
| Framework | Laravel 13.x |
| Tampilan | Blade + Tailwind CSS 4 |
| Basis data aplikasi | MySQL 8 (lokal via Herd) |
| Basis data pengujian | SQLite in-memory |
| Pengujian | PHPUnit 12 |
| Formatter | Laravel Pint |
| Build aset | Vite 8 atau script build proyek |
| Lokal | Laravel Herd, domain `http://{slug}.test` |

Aturan:

- Gunakan API sesuai versi package yang terpasang. Cek `composer show` sebelum
  memakai API yang tidak yakin.
- Jangan menambah package Composer/npm tanpa persetujuan user.
- Jangan memakai CDN untuk aset utama; build aset secara lokal.
- Jangan mengandalkan layanan eksternal (email, pembayaran, peta) kecuali diminta.

---

## 3. Identitas dan Lokalisasi

| Aspek | Default |
| --- | --- |
| Nama aplikasi | Judul proyek |
| Slug | Huruf kecil, tanpa spasi/tanda baca, contoh `event-sphere` |
| URL lokal | `http://{slug}.test` |
| Bahasa antarmuka | Indonesia |
| Bahasa dokumen | Indonesia |
| Zona waktu | `Asia/Jakarta` |
| Mata uang | Rupiah (`Rp`, tanpa desimal) |
| Format tanggal | `d M Y`, contoh `17 Nov 2026` |
| Locale | `id`, fallback `en` |
| Faker locale | `id_ID` |

Istilah teknis boleh tetap Inggris (controller, migration, policy), tetapi label
tombol, pesan validasi, status, dan judul halaman wajib Bahasa Indonesia.

---

## 4. Skala Standar

Gunakan skala **standar** secara default. Gunakan **ringkas** hanya jika user meminta
proyek sederhana.

| Artefak | Standar | Ringkas |
| --- | ---: | ---: |
| Kebutuhan fungsional (F) | 24–32 | 12–16 |
| Kebutuhan non-fungsional (NF) | 8–12 | 5–7 |
| Aturan bisnis (BR) | 10–15 | 6–8 |
| Entitas/tabel domain | 4–7 | 3–4 |
| Halaman aplikasi | 18–24 | 10–14 |
| Kelas feature test | 7 | 4 |
| Method test | 40–60 | 20–30 |
| Skenario black-box | 25–40 | 15–20 |
| Screenshot | 15–25 | 8–12 |

Setiap peran wajib memiliki dasbor, minimal satu alur CRUD, dan pembatasan akses
yang diuji. Jangan membuat aplikasi yang hanya menampilkan satu tabel tanpa alur.

---

## 5. Struktur Folder

```text
app/
  Enums/                      # UserRole, status domain
  Http/
    Controllers/
      Admin/
      Organizer/
      Participant/
    Middleware/EnsureUserHasRole.php
    Requests/
  Models/
  Policies/
database/
  factories/
  migrations/
  seeders/
resources/
  css/app.css                 # token desain Tailwind 4
  js/app.js
  views/
    layouts/
    components/
    auth/
    admin/
    organizer/
    participant/
    errors/
routes/web.php
tests/
  Feature/
  Unit/
docs/
  01_Analisis_Kebutuhan/
  02_Rancangan_Sistem/
  03_Desain_UI_UX/
  04_Pengembangan_Aplikasi/
  05_Pengujian_Sistem/
  06_Aplikasi_Final/
  07_Laporan_Akhir/
DESIGN.md
AGENTS.md
README.md
```

Untuk proyek akademik, folder `docs/` boleh diganti nama menjadi
`RPL2_<Tahun>_<Kelompok>_<NamaProyek>/` dengan tujuh subfolder yang sama.

---

## 6. Konvensi Kode

- Gunakan `php artisan make:* --no-interaction` untuk membuat file.
- Ikuti struktur dan gaya file sibling. Jangan mencampur dua gaya dalam satu proyek.
- Selalu gunakan type hint parameter dan return type.
- Gunakan kurung kurawal untuk semua struktur kontrol.
- Gunakan constructor property promotion untuk dependency injection.
- Gunakan PHPDoc untuk array shape; hindari komentar inline yang menjelaskan hal obvious.
- Nama variabel/metode deskriptif: `isRegisteredForEvent`, bukan `check()`.
- Controller tipis: validasi di Form Request, otorisasi di Policy, query kompleks di
  scope model, logika lintas entitas di service/action class bila perlu.
- Gunakan named route dan `route()`; jangan menulis URL manual di Blade.
- Gunakan route model binding; gunakan slug untuk halaman publik bila relevan.
- Gunakan enum untuk peran dan status. Label Bahasa Indonesia diletakkan di enum
  atau helper label, bukan tersebar di view.
- Gunakan `DB::transaction()` untuk operasi tulis lebih dari satu tabel.
- Eager loading relasi yang dipakai view; hindari N+1.
- Jangan memakai `env()` di luar folder `config/`.
- Jangan memakai raw SQL jika Eloquent/Query Builder cukup.
- Jangan menaruh logika bisnis di Blade.
- Jangan meninggalkan `dd()`, `dump()`, `var_dump()`, atau komentar TODO di hasil akhir.

---

## 7. Konvensi Basis Data

- Nama tabel plural snake_case: `events`, `registrations`.
- Foreign key `{singular}_id`: `event_id`, `organizer_id`.
- Selalu sertakan `timestamps()` kecuali tabel pivot.
- Foreign key wajib punya constraint dan index.
- Gunakan `cascadeOnDelete()` atau `restrictOnDelete()` secara sadar; jelaskan alasan
  di dokumen rancangan.
- Unique constraint untuk kunci bisnis: email, slug, kode tiket, pasangan
  `user_id + event_id`.
- Uang memakai `decimal(12,2)`; kapasitas/kuota memakai integer unsigned.
- Status memakai string/enum yang tervalidasi, bukan angka magis.
- Index kolom yang sering difilter: status, tanggal, kategori, kota.
- Factory wajib punya state per peran/status penting.
- Seeder hanya mengisi data jika database kosong, agar aman dijalankan berulang.
- Data demo harus realistis, berbahasa Indonesia, dan konsisten dengan domain.

---

## 8. UI/UX

- Satu design system per proyek, didokumentasikan di `DESIGN.md` dan diterapkan
  sebagai token di `resources/css/app.css`.
- Jangan memakai warna Tailwind di luar palet (`blue`, `purple`, `emerald`, dan
  sejenisnya) kecuali palet proyek memang memakainya.
- Reuse komponen Blade: navbar, footer, kartu, badge, tombol, input, flash, empty
  state, pagination, stat card, modal/konfirmasi.
- Setiap halaman wajib punya state: normal, kosong, error validasi, sukses.
- Responsif pada 375 px, 768 px, dan 1280 px. Tabel lebar harus bisa discroll atau
  berubah menjadi kartu di mobile.
- Aksesibilitas: label form, `alt` gambar, focus ring, kontras AA, target sentuh
  minimal 44 px, navigasi keyboard.
- Bahasa Indonesia, nada formal tetapi ramah. Jangan memakai lorem ipsum.
- Harga memakai `Rp`; tanggal memakai format Indonesia; angka besar memakai pemisah
  ribuan.
- Halaman error 403, 404, dan 500 wajib ada dan memakai layout yang konsisten.
- Jangan memakai glassmorphism, gradient neon, atau animasi berlebihan kecuali
  menjadi arah desain yang disepakati.

---

## 9. Keamanan

- Autentikasi berbasis sesi Laravel; kata sandi di-hash otomatis.
- Otorisasi berlapis:
  1. middleware `auth`;
  2. middleware `role:*`;
  3. Policy untuk kepemilikan data;
  4. validasi Form Request.
- Setiap aksi tulis (create/update/delete) wajib diperiksa otorisasinya.
- Cegah IDOR: jangan hanya mengandalkan ID dari URL; cek kepemilikan.
- CSRF aktif untuk semua form.
- Validasi tipe file, ukuran, dan nama acak untuk upload; simpan di disk publik
  hanya jika memang ditampilkan.
- Jangan menampilkan pesan debug di produksi.
- Jangan menyimpan secret di repository.
- Batasi percobaan login dan regenerasi sesi setelah login/logout.
- Escape output Blade; jangan memakai `{!! !!}` untuk input user.
- Lindungi mass assignment; gunakan `$fillable`/atribut `#[Fillable]` secara eksplisit.

---

## 10. Konvensi Dokumentasi

- Semua dokumen berbahasa Indonesia.
- Setiap dokumen punya tabel metadata: proyek, versi, tanggal, status, referensi.
- Gunakan penomoran bagian yang stabil (`## 1`, `### 1.1`) agar bisa dirujuk.
- Gunakan tabel untuk requirement, matriks akses, skenario uji, dan status.
- ID wajib unik dan konsisten: `F-01`, `NF-01`, `BR-01`, `TC-01`, `UAT-01`.
- Diagram memakai Mermaid di dalam Markdown; simpan sumbernya di repo.
- Keterlacakan wajib: F → rancangan → rute → tabel → test.
- Jangan mengarang URL, screenshot, atau hasil test. Semua bukti harus nyata.
- Tanggal memakai tanggal pengerjaan; versi dokumen dinaikkan saat revisi.
- Nama file kebab-case: `analisis-kebutuhan.md`, `laporan-pengujian.md`.

---

## 11. Pengujian

- Gunakan PHPUnit 12 dengan method `test_...`.
- Gunakan `RefreshDatabase` dan SQLite in-memory.
- Gunakan factory dan state, bukan data hardcoded berulang.
- Satu kelas feature test per modul; minimal:
  `PublicPagesTest`, `AuthenticationTest`, `RoleAccessTest`, `CoreTransactionTest`,
  `ManagementTest`, `AdminManagementTest`, `ProfileTest`.
- Setiap F punya minimal satu test; setiap BR punya minimal satu kasus negatif.
- Setiap batas peran punya test 403.
- Uji validasi, duplikasi, kuota, kepemilikan, dan transisi status.
- Jangan memakai network, `sleep`, atau data acak yang tidak deterministik.
- Perbaiki kode, bukan test, kecuali test memang salah.
- Jalankan test sempit dulu, lalu seluruh suite.
- Jalankan Pint sebelum menutup tahap.

---

## 12. Perintah Standar

```bash
composer install
php artisan migrate:fresh --seed
php artisan test --compact
vendor/bin/pint --dirty --format agent
npm install
npm run build
php artisan route:list
php artisan about
```

Jika muncul "Unable to locate file in Vite manifest", jalankan `npm run build`.

---

## 13. Definition of Done Global

- [ ] `php artisan migrate:fresh --seed` sukses.
- [ ] `php artisan test --compact` hijau.
- [ ] `vendor/bin/pint --dirty --format agent` tidak mengubah file.
- [ ] `npm run build` sukses.
- [ ] Semua halaman utama merespons 200; 403/404 benar.
- [ ] Login tiga peran demo berhasil.
- [ ] Alur inti bisa diselesaikan dari UI, bukan hanya test.
- [ ] Responsif di 375/768/1280 tanpa overflow.
- [ ] Console browser bersih dari error.
- [ ] Screenshot asli tersimpan di folder tahap 03.
- [ ] Dokumen 01–07 lengkap, saling merujuk, dan konsisten.
- [ ] Tidak ada TODO, lorem ipsum, data palsu, atau tautan mati.
- [ ] `README.md` memuat cara install, akun demo, dan ringkasan fitur.

---

## 14. Larangan

- Jangan commit, push, atau membuat PR kecuali diminta eksplisit.
- Jangan menambah dependency tanpa persetujuan.
- Jangan menyalin domain, nama, atau isi EventSphere mentah-mentah; tiru
  kedalaman, struktur, dan kerapiannya.
- Jangan menghapus atau menimpa pekerjaan user tanpa membaca dan mengonfirmasi.
- Jangan membuat dokumen palsu, hasil test palsu, atau screenshot placeholder.
- Jangan meninggalkan aplikasi dalam keadaan setengah jadi tanpa catatan.
- Jangan memakai Bahasa Inggris untuk antarmuka.
- Jangan menyimpan kredensial produksi di repository.
