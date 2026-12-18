# RUANG NGODING

Web ujian akhir praktik ngoding yang benar-benar multi-perangkat. Menggantikan prototipe `localStorage` dengan Laravel + MySQL, auth NPM, role Dosen/Mahasiswa, timer server-side, pengumpulan + ZIP privat, penilaian rubrik 45/20/20/15, dan export Excel.

## Teknologi

- Laravel 13.x, PHP 8.3+ (Laravel 13 **memerlukan** PHP 8.3; PHP 8.2 tidak cukup)
- MySQL / MariaDB
- Blade + Tailwind CSS 4 (di-build dengan Vite), Alpine.js
- `maatwebsite/excel` untuk export `.xlsx`
- PHPUnit untuk test

## Instalasi lokal (Herd / PHP 8.3+)

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Sesuaikan `.env` (MySQL lokal atau Herd service):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ruang_ngoding
DB_USERNAME=...
DB_PASSWORD=...
APP_URL=http://ruangngoding.test
```

Lalu:

```powershell
php artisan migrate --force
npm run build
php artisan serve
```

Akses `http://ruangngoding.test/` (Herd) atau `http://127.0.0.1:8000/`.

## Membuat akun dosen

```powershell
php artisan app:make-dosen dosen@ruangngoding.id "Dr. Hendra Wijaya"
```

Perintah menanyakan password (min. 8 karakter) secara interaktif. **Tidak ada** tombol/route publik untuk membuat dosen.

Mahasiswa mendaftar sendiri di `/register` memakai **Kode Kelas** yang dibuat dosen saat membuat kelas. Satu NPM hanya satu akun (unique di DB + validasi FormRequest).

## Data demo lokal

Hanya untuk lokal/pengujian (seeder menolak berjalan di `production`):

```powershell
php artisan db:seed --class=DemoLocalSeeder --force
```

- Dosen: `dosen@ruangngoding.test` / `dosen12345`
- Mahasiswa: NPM `24105111001` / `mahasiswa123`
- Kelas `5.2` dengan Kode Kelas acak yang dicetak seeder.

Jangan jalankan seeder ini di InfinityFree; buat akun dosen asli dengan `app:make-dosen` dan mahasiswa mendaftar sendiri.

## Alur singkat

1. Dosen: buat kelas → bagikan Kode Kelas → buka ujian (durasi bebas) → tampilkan kode di mode proyektor.
2. Mahasiswa: daftar/login NPM → masukkan Kode Ujian → mengerjakan → kirim judul, link hosting, link repo, ZIP opsional.
3. Dosen: pantau kehadiran, beri extra time (per mahasiswa / per kelas, juga sebelum mahasiswa mulai), verifikasi kehadiran, nilai 4 aspek.
4. Dosen: publikasikan nilai → mahasiswa melihat nilai pribadi + daftar nilai sekelas. Export Excel per kelas per sesi tersedia untuk dosen.

## Keamanan (ringkas)

- `role` sengaja tidak ada di `$fillable`; register publik memaksa `mahasiswa`.
- Middleware `role` + Policy pada setiap aksi; dosen hanya kelas miliknya, mahasiswa hanya data sendiri/teman sekelas.
- Semua pengecekan waktu di server (`ExamTimerService`, `ExamSession::remainingSecondsFor`). Browser hanya menampilkan timer.
- `catatan dosen` tidak pernah dikirim ke mahasiswa (query memilih kolom eksplisit).
- ZIP disimpan di disk privat `local` dengan nama acak, maks. 10 MB, hanya `.zip`, diunduh lewat route ber-Policy.
- Reset password dosen menghasilkan password acak dan memaksa ganti saat login berikutnya (`must_change_password`).
- Rate limiting login & kode ujian; session regenerated saat login; CSRF aktif; middleware header keamanan (CSP, XFO, XCTO, Referrer-Policy, HSTS saat HTTPS).
- Font Anton, Plus Jakarta Sans, dan JetBrains Mono di-bundle lokal lewat `@fontsource` + Vite (tanpa Google Fonts/CDN).
- CSP produksi hanya mengizinkan `'self'` (tanpa origin lokal). Origin Vite (`localhost:5173`–`5175` + WebSocket HMR) hanya ditambahkan saat `APP_ENV=local`. `'unsafe-eval'` disertakan karena build standar Alpine.js mengevaluasi ekspresi `x-data`.
- Link kiriman hanya `http`/`https`, render via `{{ }}`, tautan eksternal `rel="noopener noreferrer"`.

## Deploy ke InfinityFree (shared hosting, tanpa SSH/Composer)

InfinityFree menyediakan MySQL lewat panel, namun **tidak ada SSH, Composer, atau Node.js** di server. Siapkan semuanya dari lokal:

1. Di panel InfinityFree: buat database + user, catat `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
2. Pastikan versi PHP di panel **8.3 atau lebih baru** (Laravel 13 tidak berjalan di PHP 8.2). Jika InfinityFree hanya menyediakan PHP 8.2, aplikasi harus diturunkan ke Laravel 12 terlebih dahulu. Aktifkan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `zip`.
3. Di lokal: `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`. Pastikan `public/hot` tidak ikut ter-upload (file itu hanya dibuat `npm run dev` dan membuat Laravel mencari dev server, bukan aset `public/build`).
4. Buat `.env` produksi di server (bukan hasil `config:cache` lokal): `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, DB dari panel. Buat `APP_KEY` dengan `php artisan key:generate --show` di lokal, lalu salin nilainya ke `.env` server. Jangan jalankan `php artisan config:cache` memakai `.env` lokal, karena nilai lokal akan ikut ter-bake.
5. Siapkan database: buat database + user di panel, lalu impor skema lewat phpMyAdmin. Dari lokal, arahkan sementara `.env` ke DB InfinityFree lalu jalankan `php artisan migrate --force`; atau buat dump `mysqldump -h HOST -u USER -p DB > dump.sql` dan impor lewat phpMyAdmin.
6. Buat akun dosen dengan `php artisan app:make-dosen dosen@domain "Nama Dosen"` saat `.env` lokal masih terhubung ke DB produksi. Setelah selesai, kembalikan `.env` lokal.
7. Upload seluruh project ke `htdocs` **kecuali** `node_modules`, `.git`, `tests`, `storage/framework/views/*`, dan `bootstrap/cache/*.php`. Folder `vendor/` wajib ikut karena server tidak punya Composer. Pastikan **document root diarahkan ke `public/`**; `.env` dan folder `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `storage/`, `vendor/` tidak boleh bisa diakses langsung dari web.
8. Buat folder `storage/framework/{cache,sessions,views}` dan `storage/logs` serta pastikan writable (chmod 775/777 lewat File Manager). `php artisan storage:link` tidak diperlukan karena ZIP disimpan di disk privat `local` dan diunduh lewat controller.
9. Aktifkan HTTPS lalu set di `.env` produksi: `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`, `APP_DEBUG=false`, `LOG_LEVEL=error`.
10. Uji: daftar mahasiswa, login dosen, buka ujian, mulai ujian dari perangkat lain, kirim ZIP, nilai, export, lalu cek `storage/logs/laravel.log` jika ada error.

> Catatan: InfinityFree membatasi resource. Hindari `queue:work` / cron berat; polling ringan 12 detik sudah cukup untuk sinkronisasi status.

## Backup

Jadwalkan backup MySQL (dump harian) dan folder `storage/app/submissions/zip` dari panel/hosting. Simpan backup di luar document root.

## Test

```powershell
php artisan test
```

Test yang tersedia mencakup: register/login NPM, role tidak bisa di-escalate, NPM unik, CRUD kelas & otorisasi dosen, kode ujian acak, timer server (mulai/pengumpulan ditolak setelah habis), extra time sebelum mulai, status terlambat, verifikasi kehadiran tidak mengubah status, perhitungan nilai server, privasi catatan dosen, IDOR (kelas/sesi/ZIP lain), paksa ganti password, dan header keamanan.

## Status pengujian

Lihat laporan di akhir respons asisten untuk hasil terbaru (`php artisan test`) dan item yang masih perlu diuji manual di dua perangkat.
