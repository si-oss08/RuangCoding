# Tahap 06 — Aplikasi Final dan Deployment — EventRuangCoding

> **Status jujur:** versi EventRuangCoding sudah diverifikasi di lingkungan lokal (`http://ruangcoding.test`) pada 23 Desember 2026. URL hosting sebelumnya, <https://ruang-coding.infinityfreeapp.com/>, menjalankan versi domain lama sebelum konversi ke domain event. **Versi EventRuangCoding belum diklaim sudah diunggah ulang atau diverifikasi di hosting.** Checklist redeploy di bagian 7 disediakan untuk dijalankan; jangan menandai deployment selesai sebelum setiap langkah benar-benar dikerjakan.

Dokumen ini mencatat metadata aplikasi final, status tiap lingkungan, bukti verifikasi lokal, akun demo lokal, konfigurasi produksi, checklist redeploy shared hosting, verifikasi pasca-deploy, keamanan, backup, dan batasan.

## Metadata

| Atribut | Nilai |
| --- | --- |
| Nama aplikasi | EventRuangCoding |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Repositori kanonik | `https://github.com/si-oss08/RuangCoding.git` |
| URL lokal terverifikasi | `http://ruangcoding.test` |
| URL hosting sebelumnya | <https://ruang-coding.infinityfreeapp.com/> (versi domain lama; perlu redeploy) |
| Framework / PHP | Laravel 13 / PHP `^8.3` |
| Basis data aplikasi | MariaDB/MySQL; nama basis data lokal tetap `ruang_ngoding` |
| Basis data test | SQLite in-memory melalui `phpunit.xml` + `RefreshDatabase` |
| Zona waktu / locale | `Asia/Jakarta`, locale `id`, fallback `en`, faker `id_ID` |
| Tanggal verifikasi lokal | 23 Desember 2026 |
| Status aplikasi | Final untuk lingkungan lokal; redeploy hosting belum dilakukan |

## 1. Ringkasan Aplikasi Final

EventRuangCoding adalah platform manajemen event dan kompetisi coding dengan tiga aktor: **Pengunjung Publik** (tanpa login), **Penyelenggara**, dan **Peserta**. Hanya dua peran yang login; tidak ada administrator web.

| Area | Kapabilitas final |
| --- | --- |
| Publik | Beranda, katalog event dengan pencarian dan filter kategori, halaman detail event, papan peringkat kompetisi yang hasilnya sudah dipublikasikan, login, dan registrasi peserta |
| Akun | Login memakai email (penyelenggara/peserta) atau NPM (peserta), logout dengan dialog konfirmasi, ganti password, kewajiban ganti password sementara |
| Penyelenggara | Membuat, mengubah, menerbitkan/menarik, memublikasikan/menarik hasil, dan menghapus event miliknya; mengatur kuota, batas pendaftaran, jadwal, mode, kategori, status, serta pengaturan kompetisi |
| Registrasi | Tiket digital unik `TIX-XXXXXXXX` per event per peserta, kuota, batas pendaftaran, pembatalan sebelum event dimulai dan sebelum check-in, pendaftaran ulang setelah pembatalan |
| Check-in | Kode acak `CHK-XXXXXX`, buka/tutup sesi, mode proyektor, rotasi kode, perpanjangan waktu, status hadir/terlambat dihitung server, polling status 12 detik |
| Pemantauan | Daftar peserta terkonfirmasi, ubah status kehadiran, verifikasi kehadiran tanpa mengubah status, polling status, unduhan ZIP karya ber-Policy |
| Karya kompetisi | Judul, deskripsi opsional, tautan demo dan repository `http`/`https`, ZIP `.zip` opsional maks. 10 MB disimpan privat di `storage/app/private/submissions/zip` dengan nama acak 40 karakter |
| Penilaian | Empat komponen 0–100 dengan bobot **Inovasi 25% · Fungsionalitas 35% · Kualitas Kode 20% · Presentasi 20%**; total dihitung di server; satu pendaftaran satu skor yang dapat diperbarui; umpan balik peserta dan catatan privat juri |
| Hasil & rekap | Hasil peserta terkunci sampai `is_result_published`; papan peringkat publik dan peserta; export `.xlsx` per event tanpa catatan privat |
| Pendukung | Halaman error 403/404/500 berbahasa Indonesia, pesan validasi Bahasa Indonesia, header keamanan, tema Kraft Editorial, font lokal tanpa CDN, tampilan responsif 375/768/1280 px |

## 2. Status Lingkungan

| Lingkungan | Alamat | Status | Catatan |
| --- | --- | --- | --- |
| Lokal (Herd) | `http://ruangcoding.test` | **Terverifikasi 23 Des 2026** | Skema event sudah dimigrasikan di MariaDB lokal; 66 test otomatis lulus; build aset sukses |
| Test otomatis | SQLite in-memory | **Lulus** | `php artisan test --compact`: 66 lulus, 339 assertion, 0 gagal; tidak menyentuh basis data lokal |
| Hosting sebelumnya | <https://ruang-coding.infinityfreeapp.com/> | **Versi domain lama** | Belum diunggah ulang untuk versi event; status produksi belum diverifikasi dari lingkungan pengembangan |
| Hosting tujuan redeploy | Domain InfinityFree/shared hosting yang dipilih | **Belum dideploy** | Ikuti checklist bagian 7 dan catat hasilnya di bagian 8 |

## 3. Bukti Verifikasi Lokal (23 Desember 2026)

| Pemeriksaan | Perintah | Hasil |
| --- | --- | --- |
| Test otomatis | `php artisan test --compact` | 66 test lulus, 339 assertion, 0 gagal, 0 dilewati |
| Gaya kode | `vendor/bin/pint --dirty --format agent` | Bersih, tanpa temuan |
| Build aset produksi | `npm run build` | Sukses, aset `public/build` terbentuk |
| Daftar rute | `php artisan route:list --json` | 46 rute total: 43 rute web aplikasi + 3 rute framework |
| Migrasi lokal | `php artisan migrate --force` | Berhasil pada MariaDB lokal `ruang_ngoding` |

Sebaran test: 65 test pada 7 berkas feature (`ExampleTest` 1, `AuthTest` 7, `PublicPagesTest` 10, `EventManagementTest` 12, `RegistrationCheckinTest` 14, `SubmissionScoringTest` 13, `SecurityTest` 8) ditambah 1 test unit bawaan framework (`tests/Unit/ExampleTest.php`). Rincian lengkap, pemetaan aturan domain, dan checklist verifikasi manual ada di [`docs/05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md).

> Verifikasi lokal ini **tidak** termasuk pengujian manual browser, UAT, atau smoke test hosting. Bagian 8 adalah checklist yang harus dijalankan dan diisi setelah redeploy.

## 4. Akun Demo Lokal dan Data Seeder

`DemoLocalSeeder` hanya untuk lingkungan lokal/pengujian dan **melempar `RuntimeException` bila dijalankan di `production`**. `DatabaseSeeder` bawaan framework membuat pengguna uji framework, bukan data demo aplikasi.

| Aktor | Kredensial | Nama | Keterangan |
| --- | --- | --- | --- |
| Pengunjung Publik | Tanpa akun | — | Beranda, katalog, detail event, login, registrasi |
| Penyelenggara | `penyelenggara@eventruangcoding.test` / `penyelenggara123` | Hendra Wijaya | Dibuat `DemoLocalSeeder` |
| Peserta | NPM `24105111001` / `peserta123` atau email `peserta@eventruangcoding.test` | Peserta Demo | Dibuat `DemoLocalSeeder` |
| Peserta kedua | NPM `24105111002` / `peserta123` (email `rani@eventruangcoding.test`) | Rani Pratama | Dibuat `DemoLocalSeeder` |

Seeder demo juga membuat empat event:

| Event | Kategori | Mode | Status | Kompetisi | Catatan |
| --- | --- | --- | --- | --- | --- |
| Hackathon RuangCoding 2026 | Hackathon | Hybrid | `published` | Ya | Peserta Demo terdaftar, belum kirim karya, hasil belum dipublikasikan |
| Workshop Laravel 13 & Alpine.js | Workshop | Offline | `published` | Tidak | Peserta Demo terdaftar dengan status `hadir` |
| Tech Talk: Karier Developer 2026 | Seminar | Online | `completed` | Tidak | Event selesai |
| UI/UX Battle 2026 | Kompetisi | Online | `completed` | Ya | Dua karya dinilai, skor 88,90 dan 85,50, hasil sudah dipublikasikan |

Kode event `EVT-XXXXXX` dan tiket `TIX-XXXXXXXX` dibuat acak saat seeder dijalankan dan dicetak di terminal. Kode check-in `CHK-XXXXXX` dibuat saat penyelenggara membuka sesi check-in.

### Akun Penyelenggara Baru

Akun penyelenggara tidak dapat dibuat dari halaman publik. Registrasi publik selalu memaksa peran `peserta`; kolom `role` sengaja tidak mass-assignable. Operator teknis menjalankan:

```powershell
php artisan app:make-penyelenggara penyelenggara@domain-anda "Nama Penyelenggara"
```

Perintah menanyakan password minimal 8 karakter secara interaktif (atau dapat memakai opsi `--password=` bila diperlukan). Email yang sudah terdaftar akan ditolak.

## 5. Basis Data dan Migrasi

- Nama basis data lokal **tetap** `ruang_ngoding`; tidak perlu mengganti nama basis data agar sesuai branding.
- Migrasi `2026_12_23_000001_convert_to_event_domain` mengonversi skema domain lama ke skema event: menghapus tabel domain lama, memetakan peran ke `penyelenggara`/`peserta`, lalu membuat tabel event, pendaftaran event, karya, skor, dan audit log. Instalasi baru cukup menjalankan `php artisan migrate`.
- Pada basis data yang masih berisi data domain lama, migrasi konversi bersifat **destruktif** terhadap data lama. Jalankan hanya bila sudah siap kehilangan data lama dan sudah punya backup.
- Paket deploy demo di `storage/app/deploy/eventruangcoding/eventruangcoding.sql` menyertakan skema + data demo resmi (3 akun demo, 4 event, 4 pendaftaran, 2 karya, 2 skor) agar hosting menampilkan data yang sama dengan lokal. Untuk produksi nyata tanpa akun demo, siapkan dump skema bersih terpisah dan jangan impor data demo.
- **Jangan** menjalankan `php artisan migrate:fresh` pada basis data lokal tanpa kesiapan menghapus seluruh data demo. Untuk menyiapkan data demo gunakan:

```powershell
php artisan migrate --force
php artisan db:seed --class=DemoLocalSeeder --force
```

## 6. Konfigurasi Produksi

### 6.1 Prasyarat Hosting

| Kebutuhan | Nilai |
| --- | --- |
| PHP | **8.3 atau lebih baru** (Laravel 13 tidak berjalan di PHP 8.2) |
| Ekstensi PHP | `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `zip` |
| Basis data | MySQL/MariaDB dari panel hosting |
| Document root | Diarahkan ke folder `public/` |
| HTTPS | Aktif dengan sertifikat valid |
| Akses | Panel hosting + phpMyAdmin; tidak memerlukan SSH/Composer/Node.js di server bila semuanya disiapkan dari lokal |

### 6.2 Nilai `.env` Produksi

```env
APP_NAME=EventRuangCoding
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
LOG_LEVEL=error
```

Buat `APP_KEY` dari lokal dengan `php artisan key:generate --show`, lalu salin nilainya ke `.env` server. Jangan menjalankan `php artisan config:cache` di lokal memakai `.env` lokal untuk diunggah ke produksi. Jika hosting menyediakan terminal/Artisan terbatas, cache konfigurasi dan rute boleh dibuat setelah `.env` produksi benar-benar terpasang di server.

### 6.3 Folder Wajib dan Izin Tulis

Pastikan folder berikut ada dan writable di server:

- `storage/framework/cache`
- `storage/framework/sessions`
- `storage/framework/views`
- `storage/logs`
- `storage/app/private/submissions/zip` (penyimpanan ZIP karya privat)
- `bootstrap/cache`

`php artisan storage:link` tidak diperlukan karena ZIP karya disimpan di disk privat `local` dan diunduh melalui route ber-Policy `/peserta/zip/{submission}`.

## 7. Checklist Redeploy ke Shared Hosting (InfinityFree)

Checklist ini mengikuti README proyek. Jangan mencentang langkah sebelum benar-benar dijalankan dan diamati.

| No | Langkah | Hasil yang diharapkan | Status |
| ---: | --- | --- | --- |
| 1 | Di panel hosting, buat basis data dan user MySQL; catat `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Kredensial basis data tersedia | Belum dijalankan |
| 2 | Pastikan PHP hosting **8.3+** dan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `zip` aktif | Cek info PHP di panel menunjukkan versi dan ekstensi yang dibutuhkan | Belum dijalankan |
| 3 | Di lokal jalankan `composer install --no-dev --optimize-autoloader`, `npm ci`, lalu `npm run build`; pastikan `public/hot` tidak ikut terunggah | Folder `vendor/` dan `public/build` siap; tidak ada `public/hot` | Belum dijalankan |
| 4 | Buat `.env` produksi di server sesuai bagian 6.2, termasuk `APP_KEY` dari `php artisan key:generate --show` di lokal | `.env` lengkap dan `APP_DEBUG=false` | Belum dijalankan |
| 5 | Siapkan basis data hosting: impor dump lewat phpMyAdmin, atau arahkan sementara `.env` lokal ke basis data hosting lalu jalankan `php artisan migrate --force` dan kembalikan `.env` lokal | Tabel skema event terbentuk di basis data hosting | Belum dijalankan |
| 6 | Buat akun penyelenggara produksi dengan `php artisan app:make-penyelenggara email@domain "Nama Penyelenggara"` saat `.env` lokal terhubung ke basis data hosting, lalu kembalikan `.env` lokal. **Jangan jalankan `DemoLocalSeeder` di produksi.** | Akun penyelenggara ada di basis data hosting; tidak ada akun demo lokal | Belum dijalankan |
| 7 | Unggah proyek ke hosting **kecuali** `node_modules`, `.git`, `tests`, isi `storage/framework/views/*`, dan `bootstrap/cache/*.php`. Folder `vendor/` wajib ikut. Arahkan document root ke `public/`; pastikan `.env`, `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `storage/`, dan `vendor/` tidak dapat diakses langsung dari web | Aplikasi terunggah; file sensitif tidak dapat dibuka lewat URL | Belum dijalankan |
| 8 | Pastikan folder pada bagian 6.3 ada dan writable | Tidak muncul error izin tulis/500 saat halaman dibuka | Belum dijalankan |
| 9 | Aktifkan HTTPS, lalu set `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`, dan `APP_DEBUG=false` | Cookie sesi `Secure`/`HttpOnly`; HTTP diarahkan ke HTTPS bila tersedia | Belum dijalankan |
| 10 | Buka beranda dan katalog di browser; periksa aset CSS/JS termuat dan tidak ada error konsol | Beranda `EVENT RUANGCODING` dan katalog tampil normal | Belum dijalankan |
| 11 | Jalankan checklist verifikasi pasca-deploy bagian 8 (registrasi peserta, login penyelenggara, buat event, daftar event, buka check-in, check-in peserta, kirim karya/ZIP, nilai, publikasi hasil, export, 403/404) | Seluruh alur inti berjalan di hosting | Belum dijalankan |
| 12 | Periksa `storage/logs/laravel.log` dan log panel hosting setelah pengujian; pastikan tidak ada error kritis | Log bersih atau error sudah ditangani | Belum dijalankan |

> Catatan shared hosting: hindari `queue:work` atau cron berat. Polling 12 detik sudah cukup untuk sinkronisasi status check-in. Jika hosting hanya menyediakan PHP 8.2, aplikasi perlu disesuaikan ke versi framework yang didukung atau dipindahkan ke hosting dengan PHP 8.3+.

## 8. Checklist Verifikasi Pasca-Deploy

Bagian ini belum dijalankan untuk versi EventRuangCoding di hosting. Isi kolom status hanya setelah langkah benar-benar diuji di URL produksi.

| ID | Pemeriksaan | Langkah singkat | Hasil yang diharapkan | Status |
| --- | --- | --- | --- | --- |
| P-01 | Beranda & aset | Buka `https://domain-anda` | Branding `EVENT RUANGCODING`, hero `TEMUKAN EVENT CODINGMU.`, aset termuat tanpa error konsol | Belum diverifikasi |
| P-02 | Katalog & detail | Buka `/events`, filter kategori, buka detail event | Hanya event `published`/`ongoing`/`completed` tampil; detail dapat dibuka; event draft 404 | Belum diverifikasi |
| P-03 | Registrasi peserta | Daftar akun peserta baru lalu login dengan NPM/email | Akun masuk sebagai peserta; tidak dapat memilih peran penyelenggara | Belum diverifikasi |
| P-04 | Login penyelenggara | Login dengan akun hasil `app:make-penyelenggara` | Masuk ke dashboard penyelenggara; badge `PENYELENGGARA` | Belum diverifikasi |
| P-05 | Manajemen event | Buat event, terbitkan ke katalog, edit event | Kode `EVT-XXXXXX` dan slug terbentuk otomatis; slug/kode tidak berubah saat edit; event tampil di katalog | Belum diverifikasi |
| P-06 | Registrasi & tiket | Peserta daftar event, buka tiket | Tiket `TIX-XXXXXXXX` tampil; pendaftaran ganda ditolak | Belum diverifikasi |
| P-07 | Check-in | Penyelenggara buka check-in, peserta memasukkan kode dari layar proyektor | Kode `CHK-XXXXXX` tampil; peserta status `Hadir`/`Terlambat`; timer disegarkan server | Belum diverifikasi |
| P-08 | Karya & ZIP | Peserta kompetisi kirim karya dengan ZIP `.zip` ≤ 10 MB; penyelenggara unduh ZIP | Karya tampil `TERKIRIM`; ZIP terunduh oleh pemilik/penyelenggara terkait; pihak lain 403 | Belum diverifikasi |
| P-09 | Penilaian & hasil | Penyelenggara beri skor, publikasikan hasil, peserta buka tiket dan `Hasil Kompetisi` | Total sesuai rumus 25/35/20/20; sebelum publikasi `HASIL MASIH TERKUNCI`; setelah publikasi skor dan papan peringkat tampil tanpa catatan privat | Belum diverifikasi |
| P-10 | Export Excel | Klik `Unduh Rekap Excel` / `Unduh Excel`, buka berkas | Berkas `Rekap-Event-{slug}-{id}.xlsx` terunduh dan tidak memuat catatan privat | Belum diverifikasi |
| P-11 | Reset password | Penyelenggara klik `Reset Password` untuk peserta terdaftar | Password sementara tampil sekali; peserta dipaksa ke halaman `WAJIB GANTI PASSWORD` | Belum diverifikasi |
| P-12 | Otorisasi & error | Peserta buka `/penyelenggara`, penyelenggara buka `/peserta`, buka URL tidak dikenal | Area lintas peran 403 `AKSES DITOLAK`; URL tidak dikenal 404 `TIDAK DITEMUKAN` | Belum diverifikasi |
| P-13 | Header & HTTPS | Periksa respons di developer tools | HTTPS aktif; `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, CSP, dan HSTS terpasang; cookie sesi `Secure`/`HttpOnly` | Belum diverifikasi |

## 9. Keamanan Produksi

| Aspek | Implementasi di source code |
| --- | --- |
| Peran | Registrasi publik selalu `peserta`; `role` tidak mass-assignable; penyelenggara hanya lewat perintah Artisan |
| Otorisasi | Middleware `auth` dan `role:*`, Policy `EventPolicy`, `EventRegistrationPolicy`, `SubmissionPolicy`, `ScorePolicy`; akses lintas peran/IDOR 403 |
| Waktu | Semua batas waktu dihitung server (`Event::remainingCheckinSeconds`, `Event::isLateNow`, `Event::canAcceptSubmission`, `CheckinService`, `SubmissionService`); browser hanya menampilkan timer dan polling 12 detik |
| Data privat | `scores.private_note` tidak pernah dikirim ke halaman peserta maupun export; hasil terkunci sampai `events.is_result_published` |
| Berkas | ZIP hanya `.zip`, maks. 10 MB, disimpan di disk privat `local` dengan nama acak 40 karakter, diunduh lewat route ber-Policy `/peserta/zip/{submission}` |
| Password | Hash, password sementara acak `S9!XXXX#NN` dengan `must_change_password = true`, rate limit login dan kode check-in |
| Sesi & form | Sesi diregenerasi saat login, diinvalidasi saat logout, CSRF aktif pada seluruh form |
| Header | `SecurityHeaders`: CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, HSTS saat HTTPS |
| Output | Blade meng-escape `{{ }}`; tautan karya hanya `http`/`https` dan memakai `rel="noopener noreferrer"` |

Untuk produksi: pastikan `APP_DEBUG=false`, `APP_ENV=production`, HTTPS aktif, file `.env` tidak berada di dalam document root yang dapat diakses publik, kredensial demo lokal tidak pernah dibuat, dan password akun penyelenggara produksi kuat.

## 10. Backup dan Pemulihan

| Objek | Frekuensi disarankan | Catatan |
| --- | --- | --- |
| Basis data MySQL/MariaDB | Harian (dump) atau sebelum event besar | Simpan di luar document root |
| Folder `storage/app/private/submissions/zip` | Harian atau setelah batas pengumpulan karya | Berisi ZIP karya peserta dengan nama acak |
| `.env` produksi | Saat konfigurasi berubah | Simpan terenkripsi; jangan di-commit |
| Berkas aplikasi / rilis | Setiap rilis | Simpan arsip rilis yang diketahui berjalan |

Uji proses pemulihan sebelum event nyata: impor dump ke basis data uji, pulihkan folder ZIP, lalu periksa unduhan ZIP dan data pendaftaran.

## 11. Troubleshooting

| Gejala | Kemungkinan penyebab | Tindakan |
| --- | --- | --- |
| `Unable to locate file in Vite manifest` | Aset belum dibangun atau `public/build` tidak terunggah | Jalankan `npm run build`, unggah `public/build`, pastikan `public/hot` tidak ada |
| Halaman 500 setelah unggah | `APP_KEY` kosong, `.env` salah, folder `storage` tidak writable, ekstensi PHP kurang | Periksa `storage/logs/laravel.log`, cek `.env`, izin folder, versi/ekstensi PHP |
| Error koneksi basis data | Kredensial DB hosting salah atau host tidak mengizinkan koneksi eksternal | Cocokkan dengan panel hosting; impor dump lewat phpMyAdmin bila koneksi eksternal ditolak |
| 419 saat submit form | Sesi kedaluwarsa atau cookie tidak terkirim | Pastikan `APP_URL`, HTTPS, `SESSION_SECURE_COOKIE`, dan domain cookie benar; muat ulang form |
| Tabel tidak ditemukan | Migrasi belum dijalankan di basis data hosting | Jalankan `php artisan migrate --force` dengan `.env` yang terhubung ke DB hosting |
| Parameter unable to get local issuer dsb. | Konfigurasi CA/HTTPS di hosting | Aktifkan HTTPS hosting atau arahkan opsi CA di panel bila tersedia |
| Ikon/font tidak tampil | Aset `public/build` atau folder font lokal tidak terunggah lengkap | Unggah ulang `public/build`; font dibundel lokal tanpa CDN |
| ZIP karya gagal diunduh | File tidak ada di `storage/app/private/submissions/zip` atau folder tidak writable | Periksa izin folder dan isi penyimpanan; pastikan upload tidak terpotong batas hosting |

## 12. Batasan dan Catatan Jujur

- Verifikasi 23 Desember 2026 dilakukan di lingkungan lokal dan test otomatis SQLite in-memory; tidak ada klaim smoke test hosting untuk versi event.
- URL <https://ruang-coding.infinityfreeapp.com/> adalah deployment sebelumnya untuk domain lama; versi EventRuangCoding belum diunggah ulang.
- Shared hosting tanpa SSH/Composer/Node.js membutuhkan persiapan build dan `vendor/` dari lokal.
- Batas unggah hosting dapat lebih kecil dari batas validasi aplikasi 10 MB; sesuaikan bila perlu dan uji unggah ZIP di hosting.
- Halaman error 500 diuji dalam suite lokal dengan merender view, bukan dengan memicu gangguan server nyata.
- Pengujian manual browser dan UAT belum dijalankan sebagai bagian dari verifikasi 23 Desember 2026; checklist bagian 7 dan 8 disediakan untuk direproduksi.
- `DemoLocalSeeder` menolak `production`; jangan pernah menjalankannya di hosting. Akun demo pada bagian 4 hanya untuk lokal/pengujian.

## 13. Referensi

| Dokumen | Isi |
| --- | --- |
| [`README.md`](../../README.md) | Ringkasan proyek, instalasi, akun, keamanan, ringkasan deployment |
| [`AGENTS.md`](../../AGENTS.md) | Konteks proyek dan aturan domain yang wajib dipertahankan |
| [`docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md) | Kebutuhan fungsional/non-fungsional dan aturan bisnis |
| [`docs/02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md) | Rancangan arsitektur, modul, rute, tabel, keamanan, deployment |
| [`docs/04_Pengembangan_Aplikasi/README.md`](../04_Pengembangan_Aplikasi/README.md) | Ringkasan implementasi nyata |
| [`docs/05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md) | Hasil test, pemetaan aturan domain, checklist verifikasi manual |
| [`docs/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) | Panduan pengguna lengkap per peran |
| [`DESIGN.md`](../../DESIGN.md) | Sistem desain Kraft Editorial |
