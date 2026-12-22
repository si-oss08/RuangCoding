# RUANG NGODING

Portal ujian akhir praktik pemrograman berbasis web per kelas. Dosen membuka sesi ujian dengan kode acak, menampilkan kode di **Mode Proyektor**, memantau kehadiran dan pengumpulan, memberi tambahan waktu, menilai empat aspek dengan rubrik **45/20/20/15**, lalu memublikasikan nilai. Mahasiswa mendaftar memakai NPM dan **Kode Kelas**, mulai ujian dengan **Kode Ujian**, mengirim tautan karya beserta ZIP opsional, dan melihat nilai setelah dipublikasikan.

Aplikasi ini adalah pengembangan dari source code Laravel yang sudah ada; dokumentasi tahap 01–07 disusun berdasarkan audit dan verifikasi aplikasi yang berjalan.

**URL web:** <https://ruang-coding.infinityfreeapp.com/>

## Tim Pengembang

Proyek ini disusun oleh kelompok **ErrorWeb**:

| Anggota | NPM | GitHub |
| --- | --- | --- |
| Ozra Ferdian | `24105111054` | [si-oss08/RuangCoding](https://github.com/si-oss08/RuangCoding) |
| Muhammed Ferdy | `24105111058` | [ferdimuhammed777-ux/RuangCoding](https://github.com/ferdimuhammed777-ux/RuangCoding) |

Repositori kanonik proyek: `https://github.com/si-oss08/RuangCoding.git`.

## Fitur Utama

- **Publik:** beranda informasi ujian, login, dan registrasi mahasiswa memakai Kode Kelas.
- **Akun:** login NPM (mahasiswa) atau email (dosen), logout dengan konfirmasi, dan kewajiban ganti password sementara.
- **Kelas (dosen):** buat kelas dengan Kode Kelas acak `KLS-XXXXXX`, lihat detail, ubah nama/mata kuliah tanpa mengubah Kode Kelas, salin Kode Kelas, publikasikan/tarik publikasi nilai, dan hapus kelas.
- **Sesi ujian:** buka sesi dengan durasi 60/90/120/150 menit, satu sesi terbuka per kelas, Mode Proyektor, rotasi Kode Ujian `UAS-XXXXXX`, tambah 15 menit serentak, dan tutup ujian.
- **Pemantauan:** kehadiran (`hadir`, `terlambat`, `tidak_hadir`, `izin_sakit`), verifikasi kehadiran, tambahan waktu per mahasiswa (`+5/+10/+15`) atau seluruh kelas, tautan karya, unduhan ZIP, dan nilai akhir.
- **Ujian mahasiswa:** lobby dengan Kode Ujian, timer server yang tetap berjalan saat halaman disegarkan, status terlambat lebih dari 10 menit, pengumpulan judul + tautan hosting + tautan repositori + ZIP `.zip` maks. 10 MB, serta pembaruan kiriman selama waktu tersisa.
- **Penilaian:** rubrik Fungsionalitas 45%, Kualitas Kode 20%, UI/UX & Responsif 20%, Kreativitas 15%; total dihitung di server; catatan dosen privat; komentar untuk mahasiswa.
- **Nilai & rekap:** daftar nilai mahasiswa terkunci sebelum publikasi, lalu menampilkan nilai pribadi dan daftar nilai teman sekelas tanpa catatan privat; export rekap `.xlsx` per sesi untuk dosen.
- **Lainnya:** halaman error 403/404/500 berbahasa Indonesia, pesan validasi Bahasa Indonesia, zona waktu `Asia/Jakarta`, dan tampilan responsif 375/768/1280 px.

## Peran dan Akun Demo Lokal

Tiga aktor: **Pengunjung Publik** (tanpa login), **Dosen**, dan **Mahasiswa**. Hanya ada dua peran yang login; tidak ada peran administrator web.

Akun demo hanya untuk lokal/pengujian (`DemoLocalSeeder` menolak berjalan di `production`):

| Aktor | Kredensial | Nama / kelas |
| --- | --- | --- |
| Pengunjung Publik | Tanpa akun | — |
| Dosen | `dosen@ruangngoding.test` / `dosen12345` | Dr. Hendra Wijaya |
| Mahasiswa | NPM `24105111001` / `mahasiswa123` | Mahasiswa Demo, kelas 5.2 |

Kode Kelas demo acak dan dicetak saat seeder dijalankan. Pada data demo lokal tanggal 22 Desember 2026, kelas 5.2 memiliki Kode Kelas `KLS-FBMSUZ` dan kelas 5.3 `KLS-X26RNJ`; kode dapat berbeda bila database dibuat ulang.

## Teknologi

- **Framework:** Laravel 13.48.0, PHP `^8.3` (teruji pada PHP 8.4.29)
- **Basis data:** MariaDB 10.4.32 / MySQL untuk aplikasi; SQLite in-memory (`phpunit.xml`) untuk test
- **Tampilan:** Blade, Tailwind CSS 4, Alpine.js 3, Vite 8; font Anton, Plus Jakarta Sans, dan JetBrains Mono dibundel lokal via `@fontsource`
- **Excel:** `maatwebsite/excel` 4.x
- **Pengujian & format:** PHPUnit 12.5.50, Laravel Pint
- **Desain:** tema **Kraft Editorial** — lihat [`DESIGN.md`](DESIGN.md)

## Instalasi Lokal

Prasyarat: PHP 8.3+, Composer, Node.js/npm, dan MySQL/MariaDB (lokal dapat memakai Laravel Herd).

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Sesuaikan `.env`:

```env
APP_NAME="RUANG NGODING"
APP_ENV=local
APP_DEBUG=false
APP_URL=http://ruangcoding.test
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ruang_ngoding
DB_USERNAME=...
DB_PASSWORD=...
```

Siapkan basis data dan aset:

```powershell
php artisan migrate --force
php artisan db:seed --class=DemoLocalSeeder --force
npm run build
```

Jalankan situs melalui Herd pada `http://ruangcoding.test`, atau jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`. Pastikan `APP_URL` sesuai alamat yang dibuka.

Catatan:

- `php artisan migrate:fresh --seed` bersifat **destruktif** (menghapus seluruh data). Untuk data demo, gunakan `db:seed --class=DemoLocalSeeder --force`. Seeder bawaan `DatabaseSeeder` membuat pengguna uji framework, bukan akun demo.
- Untuk pengembangan aset gunakan `npm run dev`. Jangan mengunggah `public/hot` ke produksi; jalankan `npm run build` dan pastikan aset `public/build` tersedia.
- Jika muncul error "Unable to locate file in Vite manifest", jalankan `npm run build`.

## Membuat Akun Dosen

Akun dosen tidak dapat dibuat dari halaman publik. Operator teknis membuatnya melalui Artisan:

```powershell
php artisan app:make-dosen dosen@domain-anda "Nama Dosen"
```

Perintah menanyakan password minimal 8 karakter secara interaktif. Registrasi publik selalu membuat akun `mahasiswa`.

## Alur Singkat

1. **Dosen:** login → buat kelas → bagikan Kode Kelas → buka ujian → tampilkan Kode Ujian di **Mode Proyektor**.
2. **Mahasiswa:** daftar/login dengan NPM → masukkan Kode Ujian → kerjakan sesuai timer server → kirim judul, link hosting, link repository, dan ZIP opsional sebelum waktu habis.
3. **Dosen:** pantau kehadiran, beri tambahan waktu, verifikasi kehadiran, nilai empat aspek, lalu ekspor rekap bila perlu.
4. **Publikasi:** dosen menekan **Publikasikan Nilai Kelas** → mahasiswa melihat nilai pribadi dan daftar nilai kelas tanpa catatan privat dosen.

## Pengujian

```powershell
php artisan test --compact
```

Hasil verifikasi 22 Desember 2026: **66 test lulus, 239 assertion, 0 gagal** (8 kelas feature aplikasi, 1 feature bawaan, 1 unit). Test memakai `RefreshDatabase` dengan SQLite in-memory sehingga tidak menyentuh basis data MariaDB lokal. Cakupan mencakup halaman publik, autentikasi, registrasi, manajemen kelas/akun, sesi dan monitoring, timer server, pengumpulan dan ZIP privat, penilaian, publikasi, export Excel, otorisasi lintas peran/IDOR, header keamanan, serta halaman error.

Pemeriksaan tambahan:

```powershell
vendor/bin/pint --dirty --format agent
npm run build
php artisan route:list --json   # 43 rute total: 40 rute web aplikasi + 3 rute framework
```

Laporan lengkap (66 test, matriks 32 F / 10 NF / 15 BR, 40 skenario black-box, 14 skenario UAT, cacat dan perbaikannya): [`docs/05_Pengujian_Sistem/laporan-pengujian.md`](docs/05_Pengujian_Sistem/laporan-pengujian.md).

## Keamanan Ringkas

- `role` sengaja tidak dapat diisi dari input publik; registrasi memaksa peran `mahasiswa`.
- Area dosen dan mahasiswa dibatasi berdasarkan peran dan kepemilikan data; dosen hanya kelasnya, mahasiswa hanya kelasnya sendiri. Akses lintas peran/IDOR ditolak 403.
- Semua pengecekan waktu memakai jam server; browser hanya menampilkan timer dan melakukan polling 12 detik.
- Catatan dosen privat tidak pernah dikirim ke halaman mahasiswa maupun rekap Excel.
- ZIP disimpan di disk privat `local` (`storage/app/submissions/zip`) dengan nama acak, hanya `.zip`, maksimal 10 MB, dan diunduh melalui route ber-otorisasi.
- Reset password oleh dosen menghasilkan password sementara acak dan memaksa ganti password saat login. Rate limit aktif untuk login dan kode ujian; sesi diregenerasi saat login dan diinvalidasi saat logout.
- CSRF aktif untuk form; `SecurityHeaders` menambahkan CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, dan HSTS saat HTTPS. Pada lingkungan lokal CSP hanya menambahkan origin Vite `localhost`/`127.0.0.1` yang valid.
- Output Blade di-escape, tautan kiriman hanya `http`/`https` dan dirender dengan `rel="noopener noreferrer"`.
- Font dibundel lokal tanpa CDN; halaman error 403/404/500 memakai layout konsisten; `lang/id` tersedia untuk validasi dan autentikasi.

## Deployment

**Status: Dideploy di InfinityFree.** URL web: <https://ruang-coding.infinityfreeapp.com/>. Aplikasi tetap dapat dijalankan dan diverifikasi di lingkungan lokal `http://ruangcoding.test`. Panduan lengkap, checklist hosting, dan verifikasi pasca-deploy ada di [`docs/06_Aplikasi_Final/README.md`](docs/06_Aplikasi_Final/README.md).

### Ringkasan Shared Hosting (InfinityFree)

InfinityFree menyediakan MySQL lewat panel, tetapi biasanya tanpa SSH, Composer, atau Node.js. Siapkan semuanya dari lokal:

1. Di panel hosting: buat database dan user MySQL; catat `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
2. Pastikan PHP **8.3 atau lebih baru** (Laravel 13 tidak berjalan di PHP 8.2). Aktifkan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, dan `zip`.
3. Di lokal: `composer install --no-dev --optimize-autoloader` dan `npm ci && npm run build`. Pastikan `public/hot` tidak ikut terunggah.
4. Buat `.env` produksi di server: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=en`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, `FILESYSTEM_DISK=local`, `LOG_LEVEL=error`, dan DB dari panel. Buat `APP_KEY` dengan `php artisan key:generate --show` di lokal, lalu salin ke `.env` server. Jangan menjalankan `php artisan config:cache` memakai `.env` lokal.
5. Siapkan database: impor dump lewat phpMyAdmin, atau arahkan sementara `.env` lokal ke DB hosting lalu jalankan `php artisan migrate --force`; setelah itu kembalikan `.env` lokal.
6. Buat akun dosen dengan `php artisan app:make-dosen dosen@domain "Nama Dosen"` saat `.env` lokal terhubung ke DB hosting, lalu kembalikan `.env` lokal. **Jangan** jalankan `DemoLocalSeeder` di produksi.
7. Unggah proyek ke hosting **kecuali** `node_modules`, `.git`, `tests`, isi `storage/framework/views/*`, dan `bootstrap/cache/*.php`. Folder `vendor/` wajib ikut. Arahkan document root ke `public/`; pastikan `.env`, `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `storage/`, dan `vendor/` tidak dapat diakses langsung dari web.
8. Buat/pastikan folder `storage/framework/{cache,sessions,views}`, `storage/logs`, dan `storage/app/submissions/zip` ada dan writable. `php artisan storage:link` tidak diperlukan karena ZIP disimpan privat dan diunduh lewat controller.
9. Aktifkan HTTPS, lalu set `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`, dan `APP_DEBUG=false`.
10. Uji dari browser: daftar mahasiswa, login dosen, buka ujian, mulai dari perangkat lain, kirim ZIP, nilai, publikasi, export, 403/404. Periksa `storage/logs/laravel.log` bila ada error.

> Catatan: shared hosting membatasi resource. Hindari `queue:work` atau cron berat; polling 12 detik sudah cukup untuk sinkronisasi status. Jika hosting hanya menyediakan PHP 8.2, aplikasi perlu disesuaikan ke versi Laravel yang didukung atau pindah ke hosting dengan PHP 8.3+.

## Backup

Jadwalkan backup database (dump harian) dan folder `storage/app/submissions/zip` dari panel/hosting. Simpan backup di luar document root dan uji proses pemulihan sebelum ujian nyata.

## Dokumentasi

| Dokumen | Isi |
| --- | --- |
| [`docs/README.md`](docs/README.md) | Indeks seluruh tahap 00–07 dan ringkasan konsistensi |
| [`docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`](docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md) | 32 F, 10 NF, 15 BR, aktor, entitas, alur, asumsi |
| [`docs/02_Rancangan_Sistem/rancangan-sistem.md`](docs/02_Rancangan_Sistem/rancangan-sistem.md) | Arsitektur, modul, 40 rute, 7 tabel domain, proses, UI, keamanan, deployment |
| [`docs/02_Rancangan_Sistem/diagram-mermaid.md`](docs/02_Rancangan_Sistem/diagram-mermaid.md) | 8 diagram Mermaid (DFD, ERD, use case, class, activity) |
| [`DESIGN.md`](DESIGN.md) | Sistem desain **Kraft Editorial** dan checklist implementasi |
| [`docs/03_Desain_UI_UX/README.md`](docs/03_Desain_UI_UX/README.md) | Arah desain, state halaman, komponen, responsif, aksesibilitas |
| [`docs/03_Desain_UI_UX/Wireframe/index.md`](docs/03_Desain_UI_UX/Wireframe/index.md) | 17 wireframe SVG grayscale dan pemetaan halaman |
| [`docs/03_Desain_UI_UX/Screenshot/`](docs/03_Desain_UI_UX/Screenshot/) | 23 screenshot asli aplikasi (desktop dan mobile) |
| [`docs/04_Pengembangan_Aplikasi/README.md`](docs/04_Pengembangan_Aplikasi/README.md) | Ringkasan implementasi, modul, halaman, aturan bisnis, screenshot, batasan |
| [`docs/05_Pengujian_Sistem/laporan-pengujian.md`](docs/05_Pengujian_Sistem/laporan-pengujian.md) | Hasil 66 test, matriks kebutuhan, black-box, UAT, cacat, lampiran |
| [`docs/06_Aplikasi_Final/README.md`](docs/06_Aplikasi_Final/README.md) | Status **Dideploy di InfinityFree** (`https://ruang-coding.infinityfreeapp.com/`), verifikasi lokal, checklist hosting, panduan deployment |
| [`docs/panduan-penggunaan-web.md`](docs/panduan-penggunaan-web.md) | Panduan singkat menggunakan web publik `https://ruang-coding.infinityfreeapp.com/` |
| [`docs/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](docs/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) | Panduan pengguna lengkap per peran, status, glossary, troubleshooting, lampiran |

> Source code aplikasi berada di repositori ini (`app/`, `routes/`, `resources/`, `database/`, `tests/`), tidak diduplikasi ke folder `docs/`.
