# EventRuangCoding

Platform manajemen event dan kompetisi coding berbasis web. Penyelenggara membuat event (seminar, workshop, hackathon, kompetisi, bootcamp, meetup), menerbitkannya ke katalog publik, membuka pendaftaran dengan kuota, mengelola **tiket digital** dan **check-in kehadiran**, memantau peserta, serta menilai karya kompetisi dengan bobot **25/35/20/20** lalu memublikasikan hasil. Peserta mendaftar event, menerima kode tiket `TIX-XXXXXXXX`, check-in memakai kode acara `CHK-XXXXXX`, mengirim karya (tautan demo, repository, dan ZIP opsional), dan melihat hasil setelah penyelenggara memublikasikan kompetisi.

Aplikasi dikembangkan dari source code Laravel yang sudah ada dan dikonversi dari aplikasi kelas menjadi platform event. Dokumentasi tahap 01–07 disusun berdasarkan implementasi nyata.

**URL lokal:** `http://ruangcoding.test`  
**URL deployment sebelumnya:** <https://ruang-coding.infinityfreeapp.com/> (versi EventRuangCoding perlu diunggah ulang mengikuti panduan deployment).

## Tim Pengembang

Proyek ini disusun oleh kelompok **ErrorWeb**:

| Anggota | NPM | GitHub |
| --- | --- | --- |
| Ozra Ferdian | `24105111054` | [si-oss08/RuangCoding](https://github.com/si-oss08/RuangCoding) |
| Muhammed Ferdy | `24105111058` | [ferdimuhammed777-ux/RuangCoding](https://github.com/ferdimuhammed777-ux/RuangCoding) |

Repositori kanonik proyek: `https://github.com/si-oss08/RuangCoding.git`.

## Fitur Utama

- **Publik:** beranda EventRuangCoding, katalog event dengan filter pencarian/kategori, halaman detail event, papan peringkat kompetisi yang sudah dipublikasikan, login, dan registrasi peserta.
- **Akun:** login NPM (peserta) atau email (penyelenggara), logout dengan konfirmasi, dan kewajiban ganti password sementara.
- **Event (penyelenggara):** buat/ubah/hapus event, judul, kategori, mode (`offline|online|hybrid`), lokasi/platform, jadwal mulai/selesai, batas pendaftaran, kuota, status (`draft|published|ongoing|completed|cancelled`), kode event acak `EVT-XXXXXX` (tidak berubah saat event diubah), publikasi ke katalog, serta pengaturan kompetisi (batas pengumpulan karya dan publikasi hasil). Slug dan kode event tetap stabil saat event diperbarui.
- **Check-in kehadiran:** penyelenggara membuka check-in dengan durasi dan ambang terlambat, kode acak `CHK-XXXXXX`, mode proyektor, rotasi kode (kode lama langsung tidak berlaku), perpanjangan, dan penutupan. Peserta check-in dari tiket digital; status `hadir`/`terlambat` ditentukan server.
- **Pemantauan:** daftar peserta terdaftar, status kehadiran (`belum_hadir`, `hadir`, `terlambat`, `tidak_hadir`, `izin`), verifikasi kehadiran (tidak mengubah status), tautan karya, unduhan ZIP privat, reset password peserta, pembatalan pendaftaran, dan polling status 12 detik.
- **Karya kompetisi:** peserta mengirim judul, tautan demo (`http`/`https`), tautan repository (`http`/`https`), deskripsi, dan ZIP `.zip` maks. 10 MB yang disimpan privat dengan nama acak 40 karakter; pengiriman ulang memperbarui karya selama batas waktu.
- **Penilaian juri:** Inovasi 25%, Fungsionalitas 35%, Kualitas Kode 20%, Presentasi 20%; total dihitung di server, satu karya satu skor yang dapat diperbarui, catatan juri privat, dan umpan balik peserta.
- **Hasil & rekap:** skor peserta terkunci sampai penyelenggara memublikasikan hasil kompetisi, lalu tampil skor pribadi, umpan balik, dan papan peringkat tanpa catatan privat; export rekap `.xlsx` per event untuk penyelenggara.
- **Lainnya:** halaman error 403/404/500 berbahasa Indonesia, pesan validasi Bahasa Indonesia, zona waktu `Asia/Jakarta`, locale `id`, dan tampilan responsif 375/768/1280 px.

## Peran dan Akun Demo Lokal

Tiga aktor: **Pengunjung Publik** (tanpa login), **Penyelenggara**, dan **Peserta**. Hanya ada dua peran yang login; tidak ada peran administrator web.

Akun demo hanya untuk lokal/pengujian (`DemoLocalSeeder` menolak berjalan di `production`):

| Aktor | Kredensial | Nama |
| --- | --- | --- |
| Pengunjung Publik | Tanpa akun | — |
| Penyelenggara | `penyelenggara@eventruangcoding.test` / `penyelenggara123` | Hendra Wijaya |
| Peserta | NPM `24105111001` / `peserta123` atau `peserta@eventruangcoding.test` | Peserta Demo |

Seeder juga membuat peserta kedua (NPM `24105111002` / `peserta123`) serta empat event demo: Hackathon, Workshop, Seminar, dan UI/UX Battle (hasil sudah dipublikasikan). Kode event dan tiket dibuat acak saat seeder dijalankan dan dicetak di terminal.

## Teknologi

- **Framework:** Laravel 13, PHP `^8.3`
- **Basis data:** MariaDB/MySQL untuk aplikasi (database lokal tetap bernama `ruang_ngoding`); SQLite in-memory (`phpunit.xml`) untuk test
- **Tampilan:** Blade, Tailwind CSS 4, Alpine.js 3, Vite 8; font Anton, Plus Jakarta Sans, dan JetBrains Mono dibundel lokal via `@fontsource`
- **Excel:** `maatwebsite/excel` 4.x
- **Pengujian & format:** PHPUnit 12, Laravel Pint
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
APP_NAME="EventRuangCoding"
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

> Migrasi `2026_12_23_000001_convert_to_event_domain` mengonversi skema ujian lama menjadi skema event (menghapus tabel ujian/kelas lama, memetakan peran `dosen → penyelenggara` dan `mahasiswa → peserta`, lalu membuat tabel event). Jalankan pada basis data lama hanya bila siap kehilangan data ujian. Untuk instalasi baru, `php artisan migrate` sudah menjalankan seluruh migrasi termasuk konversi.

Jalankan situs melalui Herd pada `http://ruangcoding.test`, atau jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`. Pastikan `APP_URL` sesuai alamat yang dibuka.

Catatan:

- `php artisan migrate:fresh --seed` bersifat **destruktif** (menghapus seluruh data), termasuk data demo lokal. Untuk data demo gunakan `db:seed --class=DemoLocalSeeder --force`. Seeder bawaan `DatabaseSeeder` membuat pengguna uji framework, bukan akun demo.
- Untuk pengembangan aset gunakan `npm run dev`. Jangan mengunggah `public/hot` ke produksi; jalankan `npm run build` dan pastikan aset `public/build` tersedia.
- Jika muncul error "Unable to locate file in Vite manifest", jalankan `npm run build`.

## Membuat Akun Penyelenggara

Akun penyelenggara tidak dapat dibuat dari halaman publik. Operator teknis membuatnya melalui Artisan:

```powershell
php artisan app:make-penyelenggara penyelenggara@domain-anda "Nama Penyelenggara"
```

Perintah menanyakan password minimal 8 karakter secara interaktif. Registrasi publik selalu membuat akun `peserta`; kolom `role` sengaja tidak mass-assignable.

## Alur Singkat

1. **Penyelenggara:** login → buat event → terbitkan ke katalog → bagikan tautan event.
2. **Peserta:** daftar event → dapat tiket `TIX-XXXXXXXX` → saat acara, masukkan kode `CHK-XXXXXX` dari layar proyektor untuk check-in.
3. **Kompetisi:** peserta mengirim judul, link demo, link repository, dan ZIP opsional sebelum batas waktu → penyelenggara menilai empat komponen → publikasikan hasil.
4. **Hasil:** peserta melihat skor pribadi, umpan balik, dan papan peringkat; catatan privat juri tidak pernah tampil. Penyelenggara dapat mengunduh rekap `.xlsx`.

## Pengujian

```powershell
php artisan test --compact
```

Hasil verifikasi 23 Desember 2026: **66 test lulus, 339 assertion, 0 gagal** (65 feature test pada 7 berkas + 1 unit test bawaan framework). Test feature memakai SQLite in-memory sehingga tidak menyentuh basis data MariaDB lokal. Cakupan mencakup halaman publik dan katalog event, autentikasi, manajemen event, pendaftaran dan tiket, check-in server-side, pengumpulan karya dan ZIP privat, penilaian serta publikasi hasil, export Excel, otorisasi lintas peran/IDOR, header keamanan, dan halaman error.

Pemeriksaan tambahan:

```powershell
vendor/bin/pint --dirty --format agent
npm run build
php artisan route:list --json   # 46 rute total: 43 rute web aplikasi + 3 rute framework
```

Rincian pengujian: [`docs/05_Pengujian_Sistem/laporan-pengujian.md`](docs/05_Pengujian_Sistem/laporan-pengujian.md).

## Keamanan Ringkas

- `role` sengaja tidak dapat diisi dari input publik; registrasi memaksa peran `peserta`.
- Area penyelenggara dan peserta dibatasi berdasarkan peran dan kepemilikan data: `EventPolicy`, `EventRegistrationPolicy`, `SubmissionPolicy`, `ScorePolicy`. Akses lintas peran/IDOR ditolak 403.
- Semua pengecekan waktu (batas pendaftaran, check-in, keterlambatan, batas karya, sisa waktu efektif) memakai jam server; browser hanya menampilkan timer dan melakukan polling 12 detik.
- Catatan privat juri (`scores.private_note`) tidak pernah dikirim ke halaman peserta maupun rekap Excel. Hasil peserta terkunci sampai `events.is_result_published = true`.
- ZIP disimpan di disk privat `local` (`storage/app/private/submissions/zip`) dengan nama acak 40 karakter, hanya `.zip`, maksimal 10 MB, dan diunduh melalui route ber-Policy `/peserta/zip/{submission}`.
- Reset password peserta oleh penyelenggara event terkait menghasilkan password sementara acak dan memaksa ganti password saat login. Rate limit aktif untuk login dan kode check-in; sesi diregenerasi saat login dan diinvalidasi saat logout.
- CSRF aktif untuk form; `SecurityHeaders` menambahkan CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, dan HSTS saat HTTPS.
- Output Blade di-escape, tautan karya hanya `http`/`https` dan dirender dengan `rel="noopener noreferrer"`.
- Font dibundel lokal tanpa CDN; halaman error 403/404/500 memakai layout konsisten; `lang/id` tersedia untuk validasi dan autentikasi.

## Deployment

URL web sebelumnya: <https://ruang-coding.infinityfreeapp.com/>. Versi EventRuangCoding belum tentu sudah diunggah ke hosting tersebut; ikuti checklist di [`docs/06_Aplikasi_Final/README.md`](docs/06_Aplikasi_Final/README.md) untuk men-deploy ulang. Aplikasi dapat diverifikasi lokal di `http://ruangcoding.test`.

### Ringkasan Shared Hosting (InfinityFree)

InfinityFree menyediakan MySQL lewat panel, tetapi biasanya tanpa SSH, Composer, atau Node.js. Siapkan semuanya dari lokal:

1. Di panel hosting: buat database dan user MySQL; catat `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
2. Pastikan PHP **8.3 atau lebih baru** (Laravel 13 tidak berjalan di PHP 8.2). Aktifkan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, dan `zip`.
3. Di lokal: `composer install --no-dev --optimize-autoloader` dan `npm ci && npm run build`. Pastikan `public/hot` tidak ikut terunggah.
4. Buat `.env` produksi di server: `APP_NAME=EventRuangCoding`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=en`, `SESSION_DRIVER=database`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, `FILESYSTEM_DISK=local`, `LOG_LEVEL=error`, dan DB dari panel. Buat `APP_KEY` dengan `php artisan key:generate --show` di lokal, lalu salin ke `.env` server. Jangan menjalankan `php artisan config:cache` memakai `.env` lokal.
5. Siapkan database: impor dump lewat phpMyAdmin, atau arahkan sementara `.env` lokal ke DB hosting lalu jalankan `php artisan migrate --force`; setelah itu kembalikan `.env` lokal.
6. Buat akun penyelenggara dengan `php artisan app:make-penyelenggara email@domain "Nama Penyelenggara"` saat `.env` lokal terhubung ke DB hosting, lalu kembalikan `.env` lokal. **Jangan** jalankan `DemoLocalSeeder` di produksi.
7. Unggah proyek ke hosting **kecuali** `node_modules`, `.git`, `tests`, isi `storage/framework/views/*`, dan `bootstrap/cache/*.php`. Folder `vendor/` wajib ikut. Arahkan document root ke `public/`; pastikan `.env`, `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `storage/`, dan `vendor/` tidak dapat diakses langsung dari web.
8. Pastikan folder `storage/framework/{cache,sessions,views}`, `storage/logs`, dan `storage/app/private/submissions/zip` ada dan writable. `php artisan storage:link` tidak diperlukan karena ZIP disimpan privat dan diunduh lewat controller.
9. Aktifkan HTTPS, lalu set `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`, dan `APP_DEBUG=false`.
10. Uji dari browser: registrasi peserta, login penyelenggara, buat event, daftar event, buka check-in, check-in peserta, kirim ZIP, nilai, publikasi hasil, export, 403/404. Periksa `storage/logs/laravel.log` bila ada error.

> Catatan: shared hosting membatasi resource. Hindari `queue:work` atau cron berat; polling 12 detik sudah cukup untuk sinkronisasi status. Jika hosting hanya menyediakan PHP 8.2, aplikasi perlu disesuaikan ke versi Laravel yang didukung atau pindah ke hosting dengan PHP 8.3+.

## Backup

Jadwalkan backup database (dump harian) dan folder `storage/app/private/submissions/zip` dari panel/hosting. Simpan backup di luar document root dan uji proses pemulihan sebelum event nyata.

## Dokumentasi

| Dokumen | Isi |
| --- | --- |
| [`docs/README.md`](docs/README.md) | Indeks seluruh tahap dan ringkasan konsistensi |
| [`docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`](docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md) | Kebutuhan fungsional/non-fungsional, aturan bisnis, aktor, entitas, alur |
| [`docs/02_Rancangan_Sistem/rancangan-sistem.md`](docs/02_Rancangan_Sistem/rancangan-sistem.md) | Arsitektur, modul, rute, tabel domain event, proses, keamanan, deployment |
| [`docs/02_Rancangan_Sistem/diagram-mermaid.md`](docs/02_Rancangan_Sistem/diagram-mermaid.md) | Diagram Mermaid (DFD, ERD, use case, activity) |
| [`DESIGN.md`](DESIGN.md) | Sistem desain **Kraft Editorial** dan checklist implementasi |
| [`docs/03_Desain_UI_UX/README.md`](docs/03_Desain_UI_UX/README.md) | Arah desain, state halaman, komponen, responsif, aksesibilitas |
| [`docs/04_Pengembangan_Aplikasi/README.md`](docs/04_Pengembangan_Aplikasi/README.md) | Ringkasan implementasi, modul, halaman, aturan bisnis, batasan |
| [`docs/05_Pengujian_Sistem/laporan-pengujian.md`](docs/05_Pengujian_Sistem/laporan-pengujian.md) | Hasil 66 test, pemetaan kebutuhan, pengujian manual, batasan |
| [`docs/06_Aplikasi_Final/README.md`](docs/06_Aplikasi_Final/README.md) | Status deployment, verifikasi lokal, checklist hosting, panduan deployment |
| [`docs/panduan-penggunaan-web.md`](docs/panduan-penggunaan-web.md) | Panduan singkat memakai web untuk pengunjung, peserta, dan penyelenggara |
| [`docs/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](docs/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) | Panduan pengguna lengkap per peran, status, glossary, troubleshooting |

> Source code aplikasi berada di repositori ini (`app/`, `routes/`, `resources/`, `database/`, `tests/`), tidak diduplikasi ke folder `docs/`.
