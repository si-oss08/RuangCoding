# Tahap 06 — Aplikasi Final dan Deployment — RUANG NGODING

**Status: Dideploy di InfinityFree — <https://ruang-coding.infinityfreeapp.com/>**

Aplikasi RUANG NGODING telah dideploy ke shared hosting **InfinityFree** pada URL <https://ruang-coding.infinityfreeapp.com/> dan tetap dapat dijalankan serta diverifikasi di lingkungan lokal (`http://ruangcoding.test`). Dokumen ini mencatat metadata, akun demo, hasil verifikasi lokal, checklist hosting, panduan deployment, dan batasan produksi. Catatan: smoke test produksi belum dicatat ulang dari lingkungan pengembangan, sehingga tabel Verifikasi Hosting Produksi di bawah masih berstatus belum diverifikasi.

## Metadata

| Atribut | Nilai |
| --- | --- |
| Nama aplikasi | RUANG NGODING |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Status deployment | **Dideploy di InfinityFree** |
| URL lokal | `http://ruangcoding.test` |
| URL web / publik | <https://ruang-coding.infinityfreeapp.com/> |
| Hosting | InfinityFree (shared hosting) |
| Repositori | `https://github.com/si-oss08/RuangCoding.git` |
| Branch | `master` |
| Commit dasar | `15eee23` (perubahan tahap 01–07 belum di-commit) |
| Versi aplikasi | 1.0 (dokumen) / Laravel 13.48.0 |
| Tanggal | 22 Desember 2026 |
| Target rekomendasi | Laravel Cloud; alternatif shared hosting (mis. InfinityFree) |
| PHP | Syarat `^8.3`; teruji 8.4.29 |
| Basis data | MariaDB 10.4.32 (lokal); SQLite in-memory (test) |

## Akun Demo

Hanya untuk lingkungan lokal/pengujian. **Jangan memakai password demo di lingkungan publik.** Seeder demo menolak berjalan saat `APP_ENV=production`.

| Aktor | Nama | Kredensial | Peran |
| --- | --- | --- | --- |
| Pengunjung Publik | — | Tanpa akun | Melihat beranda, login, registrasi |
| Dosen | Dr. Hendra Wijaya | `dosen@ruangngoding.test` / `dosen12345` | Mengelola kelas, sesi, monitoring, nilai, export |
| Mahasiswa | Mahasiswa Demo | NPM `24105111001` / `mahasiswa123` | Mengikuti ujian, mengirim karya, melihat nilai |

Kode Kelas demo 5.2 pada database lokal saat pengujian: `KLS-FBMSUZ` (dapat berubah bila di-seed ulang). Untuk produksi, buat akun dosen dengan:

```powershell
php artisan app:make-dosen dosen@domain-anda "Nama Dosen"
```

## Verifikasi Lokal (Pra-deploy)

Verifikasi berikut benar-benar dijalankan pada aplikasi lokal tanggal 22 Desember 2026. Tabel ini **bukan** verifikasi hosting produksi.

| Pemeriksaan | Hasil | Bukti |
| --- | --- | --- |
| Beranda publik | OK | HTTP 200, 0,51 detik; screenshot `01-beranda.png` |
| Halaman login & registrasi | OK | HTTP 200; screenshot `02-login.png`, `03-register.png` |
| Login Dosen | OK | Diarahkan ke `/dosen`; screenshot `05-dashboard-dosen.png` |
| Login Mahasiswa | OK | Diarahkan ke ruang ujian kelas; screenshot `09-lobby-ujian.png` |
| Login pengunjung publik | Tidak berlaku (tanpa akun) | Halaman publik dapat diakses guest |
| Alur inti end-to-end | OK | Mulai ujian → kirim tautan + ZIP → nilai 86.75 → publikasi → mahasiswa lihat nilai; screenshot 08–19 |
| Aset CSS/JS dan font lokal | OK | Build Vite sukses; 0 failed request dan 0 error console pada sesi screenshot |
| Database & migrasi | OK | MariaDB lokal termigrasi; 7 tabel domain; 66 test SQLite in-memory lulus |
| Halaman 403/404 | OK | Screenshot `20-error-403.png`, `21-error-404.png`; view 500 diuji di feature test |
| Responsif | OK | 27 kombinasi halaman × lebar (375/768/1280 px) tanpa overflow; screenshot 1440×900 dan 390×844 |
| Header keamanan | OK | CSP, XCTO, XFO, Referrer-Policy terpasang; CSP lokal bersih dari sumber tidak valid |
| HTTPS | Belum diuji | Lokal memakai HTTP; middleware menyiapkan HSTS saat HTTPS |
| Pesan debug | Tidak tampil di UI; halaman error kustom terverifikasi | `.env.example` memakai `APP_DEBUG=false`; `.env` lokal pengembangan memakai `true`, pastikan `.env` produksi memakai `false` |

## Verifikasi Hosting Produksi

Hosting produksi berada di InfinityFree dengan URL <https://ruang-coding.infinityfreeapp.com/>. Seluruh baris di bawah berstatus **Belum diverifikasi ulang** karena smoke test produksi belum dicatat ulang dari lingkungan pengembangan.

| Pemeriksaan Produksi | Hasil |
| --- | --- |
| Beranda di domain publik | Belum diverifikasi ulang |
| Login Dosen | Belum diverifikasi ulang |
| Login Mahasiswa | Belum diverifikasi ulang |
| Alur inti end-to-end | Belum diverifikasi ulang |
| Aset CSS/JS dan font | Belum diverifikasi ulang |
| Database produksi | Belum diverifikasi ulang |
| HTTPS dan cookie aman | Belum diverifikasi ulang |
| Halaman 403/404/500 tanpa pesan debug | Belum diverifikasi ulang |

## Checklist Hosting

Status di bawah menunjukkan kesiapan langkah, bukan status eksekusi di hosting.

| Langkah | Perintah / Nilai | Status |
| --- | --- | --- |
| Pilih hosting & siapkan database | Laravel Cloud (disarankan) atau shared hosting dengan document root `public/`; catat kredensial MySQL | Belum (menunggu keputusan/akun user) |
| Siapkan `.env` produksi | `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=en`, `DB_*` produksi, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, `FILESYSTEM_DISK=local`, `LOG_LEVEL=error` | Siap (contoh nilai tersedia) |
| Buat `APP_KEY` di server | `php artisan key:generate --show` lalu salin ke `.env` server; jangan commit `.env` | Siap (langkah manual) |
| Pasang dependency produksi | `composer install --no-dev --optimize-autoloader` | Siap (langkah manual) |
| Build aset | `npm ci && npm run build`; pastikan `public/hot` tidak ikut terunggah | Siap (langkah manual; build lokal sukses) |
| Migrasi database | `php artisan migrate --force` | Siap (langkah manual) |
| Akun dosen pertama | `php artisan app:make-dosen dosen@domain "Nama Dosen"` | Siap (langkah manual) |
| Seeder demo | **Jangan** jalankan `DemoLocalSeeder` di production | Siap (seeder menolak production) |
| Storage | Pastikan `storage/` dan `bootstrap/cache/` writable; ZIP disimpan di disk privat `local` (`storage/app/submissions/zip`), tidak perlu `storage:link` | Siap (langkah manual) |
| Optimasi | `php artisan optimize` (config/route/view cache) setelah `.env` produksi benar | Siap (langkah manual) |
| HTTPS & cookie | Aktifkan TLS; set `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`; pastikan HSTS aktif | Siap (langkah manual) |
| Keamanan produksi | Password demo tidak dipakai; rate limit login/kode ujian aktif; CSRF aktif; backup database + folder ZIP dijadwalkan; log tidak memuat data sensitif | Siap (langkah manual) |
| Smoke test produksi | Buka beranda, login dosen/mahasiswa, buat kelas, buka sesi, mulai ujian, kirim ZIP, nilai, publikasi, export, 403/404 | Belum (setelah deploy) |

## Panduan Deployment

### Opsi A — Laravel Cloud (disarankan)

1. Buat application dan environment di Laravel Cloud, hubungkan repositori `si-oss08/RuangCoding` branch produksi (mis. `main`/`master`).
2. Tambahkan database MySQL dan storage yang diperlukan; set seluruh variabel lingkungan produksi pada tabel checklist (termasuk `APP_KEY`).
3. Pastikan build command menjalankan `npm ci && npm run build` dan release command menjalankan `php artisan migrate --force` (serta `php artisan optimize` bila tersedia).
4. Jika belum ada akun dosen, jalankan `php artisan app:make-dosen` melalui akses CLI/one-off command yang disediakan hosting. Jangan jalankan `DemoLocalSeeder`.
5. Deploy, lalu lakukan smoke test pada URL HTTPS yang diberikan dan isi tabel Verifikasi Hosting Produksi di dokumen ini.

### Opsi B — Shared Hosting (contoh InfinityFree, tanpa SSH/Composer)

1. Buat database dan user MySQL di panel; catat `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. Pastikan PHP **8.3 atau lebih baru** dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `zip`.
2. Di lokal siapkan `composer install --no-dev --optimize-autoloader` dan `npm ci && npm run build`. Hapus/ jangan unggah `public/hot`, `node_modules`, `.git`, `tests`, isi `storage/framework/views/*`, dan `bootstrap/cache/*.php`. Folder `vendor/` wajib ikut karena server tidak punya Composer.
3. Arahkan document root domain ke folder `public/`; pastikan `.env`, `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `storage/`, dan `vendor/` tidak dapat diakses langsung dari web.
4. Buat `.env` produksi di server (jangan hasil `config:cache` lokal). Buat `APP_KEY` dengan `php artisan key:generate --show` di lokal, lalu salin ke `.env` server.
5. Impor skema database lewat phpMyAdmin (dump dari lokal) atau jalankan `php artisan migrate --force` dari lokal dengan `.env` yang diarahkan sementara ke DB produksi. Setelah itu kembalikan `.env` lokal.
6. Buat akun dosen dengan `php artisan app:make-dosen dosen@domain "Nama Dosen"` saat `.env` lokal terhubung ke DB produksi, lalu kembalikan `.env` lokal.
7. Buat/pastikan folder `storage/framework/{cache,sessions,views}`, `storage/logs`, dan `storage/app/submissions/zip` ada serta writable. `php artisan storage:link` tidak diperlukan karena ZIP berada di disk privat dan diunduh lewat controller.
8. Aktifkan HTTPS, set cookie aman, lalu uji dari browser dan isi tabel verifikasi produksi. Jika ada error, periksa `storage/logs/laravel.log` dan aktifkan `APP_DEBUG=false` tetap dipertahankan.

### Setelah Deployment

- URL publik dan status deployment di dokumen ini sudah diisi: **Dideploy di InfinityFree** (`https://ruang-coding.infinityfreeapp.com/`). Lengkapi tabel Verifikasi Hosting Produksi setelah smoke test produksi dijalankan.
- Tambahkan catatan verifikasi produksi di `docs/05_Pengujian_Sistem/laporan-pengujian.md` bila diperlukan.
- Siapkan backup harian database dan `storage/app/submissions/zip` di luar document root.

## Batasan Produksi

- Aplikasi sudah dideploy di InfinityFree (`https://ruang-coding.infinityfreeapp.com/`); smoke test produksi menyeluruh belum dicatat ulang dari lingkungan pengembangan.
- Kredensial demo (`dosen12345` / `mahasiswa123`) hanya untuk lokal/pengujian dan harus dihindari di publik.
- Belum ada reset password mandiri lewat email; reset password mahasiswa dilakukan dosen dan pembuatan akun dosen lewat Artisan.
- Tidak ada peran administrator web. Pengelolaan akun dosen sepenuhnya lewat CLI.
- ZIP disimpan di disk lokal privat tanpa antivirus/object storage; pastikan kapasitas dan backup hosting memadai.
- Polling 12 detik dipilih agar ringan di shared hosting; belum ada WebSocket/queue worker khusus.
- Belum ada halaman audit log untuk pengguna; audit hanya tercatat di database.
- Shared hosting tanpa SSH membatasi perintah Artisan; siapkan migrasi dan akun dosen lewat koneksi DB sementara dari lokal atau panel yang tersedia.

## Tautan Terkait

| Dokumen | Tautan |
| --- | --- |
| Source code / README root | [`../../README.md`](../../README.md) |
| Analisis kebutuhan | [`../01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md) |
| Rancangan sistem | [`../02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md) |
| Pengembangan aplikasi | [`../04_Pengembangan_Aplikasi/README.md`](../04_Pengembangan_Aplikasi/README.md) |
| Laporan pengujian | [`../05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md) |
| Panduan penggunaan | [`../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) |
| Panduan singkat web publik | [`../panduan-penggunaan-web.md`](../panduan-penggunaan-web.md) |
| Design system | [`../../DESIGN.md`](../../DESIGN.md) |
| Indeks dokumentasi | [`../README.md`](../README.md) |
