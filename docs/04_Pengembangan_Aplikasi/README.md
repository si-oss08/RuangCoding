# Tahap 04 — Pengembangan Aplikasi — EventRuangCoding

**EventRuangCoding** adalah platform manajemen event dan kompetisi coding berbasis web. Aplikasi memisahkan tiga aktor — **Pengunjung Publik**, **Penyelenggara**, dan **Peserta** — dengan alur utama: penyelenggara membuat event, menerbitkannya ke katalog publik, membuka pendaftaran berkuota, mengelola tiket digital dan check-in kehadiran berkode acak, memantau peserta, menilai karya kompetisi dengan bobot **25/35/20/20**, lalu memublikasikan hasil; peserta mendaftar event, menerima tiket `TIX-XXXXXXXX`, check-in memakai kode `CHK-XXXXXX`, mengirim karya (judul, tautan demo, repository, ZIP opsional), dan melihat hasil setelah dipublikasikan.

Implementasi dibangun di atas source code Laravel yang sudah ada dan dikonversi dari domain lama menjadi domain event melalui migrasi `2026_12_23_000001_convert_to_event_domain`. Dokumen ini diringkas dari source code aktual dan verifikasi nyata.

| Atribut | Nilai |
| --- | --- |
| Proyek | **EventRuangCoding** |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Repositori | `https://github.com/si-oss08/RuangCoding.git` |
| Branch | `master` |
| Framework | Laravel 13 |
| PHP | Syarat `^8.3` |
| Basis data | MariaDB/MySQL (lokal `ruang_ngoding`); SQLite in-memory untuk test |
| Frontend | Blade, Tailwind CSS 4, Alpine.js 3, Vite 8, font lokal `@fontsource` |
| Excel | `maatwebsite/excel` 4.x |
| Verifikasi otomatis | PHPUnit 12 — **66 test lulus, 339 assertion, 0 gagal** |
| Rute | **46 total** (43 rute aplikasi + 3 rute framework: `storage.local`, `storage.local.upload`, `up`) |
| Tanggal verifikasi | 23 Desember 2026 |
| Status tahap | `Selesai` |

## Cara Menjalankan Singkat

Panduan instalasi lengkap ada di [`README.md`](../../README.md). Ringkas untuk lingkungan lokal Herd:

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
# sesuaikan kredensial DB di .env; APP_URL=http://ruangcoding.test
php artisan migrate --force
php artisan db:seed --class=DemoLocalSeeder --force
npm run build
```

Pastikan situs `ruangcoding.test` dilayani Herd, atau jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`. Untuk pengembangan aset jalankan `npm run dev`; untuk produksi jalankan `npm run build` dan pastikan `public/build` tersedia serta `public/hot` tidak ikut terunggah.

> `php artisan migrate:fresh` bersifat destruktif dan menghapus data demo lokal. Jangan menjalankannya tanpa kesiapan kehilangan data. Test otomatis memakai SQLite `:memory:` (`phpunit.xml`) dengan `RefreshDatabase`.

## Akun Demo Lokal

`DemoLocalSeeder` hanya berjalan di luar `production` dan menolak dijalankan saat `APP_ENV=production`.

| Aktor | Kredensial | Nama | Area |
| --- | --- | --- | --- |
| Pengunjung Publik | Tanpa akun | — | `/`, `/events`, `/events/{slug}`, login, registrasi |
| Penyelenggara | `penyelenggara@eventruangcoding.test` / `penyelenggara123` | Hendra Wijaya | `/penyelenggara` |
| Peserta | NPM `24105111001` / `peserta123` atau `peserta@eventruangcoding.test` | Peserta Demo | `/peserta` |
| Peserta kedua | NPM `24105111002` / `peserta123` | Rani Pratama | `/peserta` |

Seeder membuat empat event demo: Hackathon RuangCoding 2026 (kompetisi, published), Workshop Laravel 13 & Alpine.js (published), Tech Talk: Karier Developer 2026 (selesai), dan UI/UX Battle 2026 (kompetisi, selesai, hasil sudah dipublikasikan beserta karya dan skor dua peserta). Kode event, kode tiket, dan kode check-in dibuat acak saat seeder dijalankan.

Akun penyelenggara baru hanya dibuat melalui Artisan (registrasi publik selalu memaksa peran `peserta` dan kolom `role` sengaja bukan `$fillable`):

```powershell
php artisan app:make-penyelenggara penyelenggara@domain-anda "Nama Penyelenggara"
```

Perintah menanyakan password minimal 8 karakter secara interaktif (opsi `--password=` tersedia).

## Tautan Dokumen

| Dokumen | Lokasi |
| --- | --- |
| Analisis kebutuhan | [`../01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md) |
| Rancangan sistem | [`../02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md) |
| Diagram Mermaid | [`../02_Rancangan_Sistem/diagram-mermaid.md`](../02_Rancangan_Sistem/diagram-mermaid.md) |
| Desain UI/UX | [`../03_Desain_UI_UX/README.md`](../03_Desain_UI_UX/README.md) |
| Wireframe (indeks & status arsip) | [`../03_Desain_UI_UX/Wireframe/index.md`](../03_Desain_UI_UX/Wireframe/index.md) |
| Design system | [`../../DESIGN.md`](../../DESIGN.md) |
| Laporan verifikasi sistem | Dokumen laporan verifikasi pada folder tahap 05 (lihat indeks `docs/README.md`) |
| Aplikasi final & deployment | [`../06_Aplikasi_Final/README.md`](../06_Aplikasi_Final/README.md) |
| Panduan penggunaan | [`../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) |

> Source code aplikasi berada di repositori ini (`app/`, `routes/`, `resources/`, `database/`, `tests/`), tidak diduplikasi ke dalam folder `docs/`.

## Ringkasan Implementasi

### Struktur dan Modul

| Modul | Implementasi utama | Cakupan |
| --- | --- | --- |
| Halaman publik & katalog | `PublicEventController` (`home`, `index`, `show`), view `landing.blade.php`, `events/index.blade.php`, `events/show.blade.php` | Beranda, filter `q`/`category`, detail event, pendaftaran, papan peringkat |
| Autentikasi & akun | `Auth\LoginController`, `Auth\RegisterController`, `Auth\PasswordChangeController`, `LoginRequest`, `RegisterRequest`, `PasswordChangeRequest`, `ResetPasswordRequest`, middleware `EnsurePasswordChanged`, `EnsureRole` | Login email/NPM, registrasi peserta, ganti password wajib, logout, reset password peserta |
| Manajemen event | `Penyelenggara\EventController`, `EventRequest`, `EventPolicy`, `DashboardController`, view `penyelenggara/dashboard.blade.php`, `penyelenggara/event/*` | CRUD event, publikasi katalog, publikasi hasil, statistik |
| Tiket & check-in | `Peserta\RegistrationController`, `TicketController`, `Penyelenggara\CheckinController`, `EventRegistrationService`, `CheckinService`, `CodeService`, `EventRegistrationPolicy` | Pendaftaran, tiket `TIX-XXXXXXXX`, buka/rotasi/perpanjang/tutup check-in, check-in `CHK-XXXXXX`, layar proyektor |
| Pemantauan & akun peserta | `Penyelenggara\MonitoringController`, `AkunController`, `AttendanceRequest`, `OpenCheckinRequest`, view `monitoring/index.blade.php` | Daftar peserta, status kehadiran, verifikasi, batal pendaftaran, reset password peserta, polling status |
| Karya kompetisi | `Peserta\SubmissionController`, `SubmissionService`, `SubmissionRequest`, `SubmissionPolicy` | Kirim/perbarui karya, ZIP privat `.zip` maks. 10 MB, unduh via route ber-Policy |
| Penilaian & hasil | `Penyelenggara\ScoreController`, `ScoreRequest`, `ScoringService`, `ScorePolicy`, `Peserta\HasilController`, `RekapEventExport`, `ExportController` | Skor 25/35/20/20, catatan privat, publikasi hasil, hasil peserta, export `.xlsx` |
| Audit, error, keamanan | `AuditLog`, `SecurityHeaders`, middleware global, view `errors/{403,404,500}.blade.php` | Header keamanan, audit aksi check-in & reset password, halaman error konsisten |
| Tampilan & aset | Layout tunggal `layouts/app.blade.php`, `partials/splash.blade.php`, token **Kraft Editorial** di `resources/css/app.css`, interaksi di `resources/js/app.js` | UI responsif, polling 12 detik, timer server, salin kode |

Jumlah aset aplikasi:

| Aset | Jumlah | Keterangan |
| --- | ---: | --- |
| Rute aplikasi | 43 | Di luar 3 rute framework (`storage.local`, `storage.local.upload`, `up`) |
| Rute total | 46 | `php artisan route:list --json` |
| Tabel inti domain | 4 tabel baru + 2 tabel pendukung | `events`, `event_registrations`, `submissions`, `scores`; `users` (kolom `role`, `npm`, `must_change_password`) dan `audit_logs`; plus tabel framework `cache`, `jobs` |
| View halaman utama | 17 | 3 publik (beranda, katalog, detail event), 3 auth, 8 penyelenggara (dasbor, create/edit/show event, parsial form, proyektor, monitoring, skor), 3 peserta (dasbor, tiket, hasil); ditambah 1 parsial splash dan 3 view error |
| View error | 3 | `errors/403`, `errors/404`, `errors/500` |
| Komponen Blade anonim | 0 | Folder `resources/views/components/` kosong; gaya masih utility class |
| Test otomatis | 66 | 339 assertion, seluruhnya lulus |
| Wireframe event | 0 | 17 SVG di folder `Wireframe/` adalah arsip sebelum konversi dan belum digambar ulang |
| Screenshot event | 0 | 23 PNG di folder `Screenshot/` adalah arsip sebelum konversi dan belum diperbarui |

### Inventaris Halaman

| No | Halaman/state | Rute | Peran | View |
| ---: | --- | --- | --- | --- |
| 1 | Beranda publik | `GET /` (`home`) | Semua | `landing.blade.php` |
| 2 | Katalog event + filter | `GET /events` (`events.index`) | Semua | `events/index.blade.php` |
| 3 | Detail event + pendaftaran + papan peringkat | `GET /events/{event:slug}` (`events.show`) | Semua | `events/show.blade.php` |
| 4 | Login | `GET /login` (`login`) | Guest | `auth/login.blade.php` |
| 5 | Registrasi peserta | `GET /register` (`register`) | Guest | `auth/register.blade.php` |
| 6 | Ganti password wajib | `GET /password/ganti` (`password.change`) | Auth | `auth/password-change.blade.php` |
| 7 | Dasbor penyelenggara | `GET /penyelenggara` (`penyelenggara.dashboard`) | Penyelenggara | `penyelenggara/dashboard.blade.php` |
| 8 | Buat event | `GET /penyelenggara/event/create` (`penyelenggara.event.create`) | Penyelenggara | `penyelenggara/event/create.blade.php` + `_form.blade.php` |
| 9 | Edit event | `GET /penyelenggara/event/{event}/edit` (`penyelenggara.event.edit`) | Penyelenggara pemilik | `penyelenggara/event/edit.blade.php` + `_form.blade.php` |
| 10 | Kelola event / detail penyelenggara | `GET /penyelenggara/event/{event}` (`penyelenggara.event.show`) | Penyelenggara pemilik | `penyelenggara/event/show.blade.php` |
| 11 | Layar proyektor check-in | `GET /penyelenggara/event/{event}/projector` (`penyelenggara.checkin.projector`) | Penyelenggara pemilik | `penyelenggara/checkin/projector.blade.php` |
| 12 | Monitoring kehadiran & karya | `GET /penyelenggara/event/{event}/monitoring` (`penyelenggara.monitoring.index`) | Penyelenggara pemilik | `penyelenggara/monitoring/index.blade.php` |
| 13 | Form skor juri | `GET /penyelenggara/registrasi/{registration}/skor` (`penyelenggara.skor.create`) | Penyelenggara pemilik | `penyelenggara/skor/form.blade.php` |
| 14 | Dasbor peserta / tiket aktif | `GET /peserta` (`peserta.dashboard`) | Peserta | `peserta/dashboard.blade.php` |
| 15 | Tiket digital, check-in, karya, hasil pribadi | `GET /peserta/tiket/{registration}` (`peserta.tiket.show`) | Peserta pemilik | `peserta/tiket/show.blade.php` |
| 16 | Hasil kompetisi & papan peringkat | `GET /peserta/hasil` (`peserta.hasil.index`) | Peserta | `peserta/hasil/index.blade.php` |
| 17 | Error 403 | kondisi otorisasi | Semua | `errors/403.blade.php` |
| 18 | Error 404 | rute/data tidak ditemukan | Semua | `errors/404.blade.php` |
| 19 | Error 500 | kegagalan server | Semua | `errors/500.blade.php` |

Catatan: `resources/views/welcome.blade.php` adalah sisa bawaan Laravel dan tidak dirutekan. Splash global dimuat dari `partials/splash.blade.php` di semua halaman.

### Rute per Fase

| Fase | Rute yang terdaftar | Middleware & otorisasi |
| --- | --- | --- |
| Publik | `home`, `events.index`, `events.show` | `web`; detail event mengembalikan 404 bila event tidak berstatus publik (`published`/`ongoing`/`completed`) |
| Guest | `login`, `login.store`, `register`, `register.store` | `guest` |
| Auth umum | `logout`, `dashboard` (redirect sesuai peran), `password.change`, `password.change.store`, `peserta.zip.download` | `auth`; `EnsurePasswordChanged` global; unduhan ZIP memakai `SubmissionPolicy` |
| Penyelenggara | `penyelenggara.dashboard`, `penyelenggara.event.create/store/show/edit/update/destroy/publish/publish-result`, `penyelenggara.checkin.open/projector/rotate/extend/close`, `penyelenggara.event.status`, `penyelenggara.monitoring.index`, `penyelenggara.registration.attendance/verify/remove`, `penyelenggara.skor.create/store`, `penyelenggara.akun.reset`, `penyelenggara.export.xlsx` | `auth`, `role:penyelenggara`, `EnsurePasswordChanged`, `EventPolicy`/`EventRegistrationPolicy`/`ScorePolicy`/`SubmissionPolicy`, Form Request |
| Peserta | `peserta.dashboard`, `peserta.event.register`, `peserta.registration.cancel`, `peserta.tiket.show/status/checkin`, `peserta.karya.store`, `peserta.hasil.index` | `auth`, `role:peserta`, `EnsurePasswordChanged`, `EventRegistrationPolicy`/`SubmissionPolicy`, Form Request |
| Framework | `storage.local`, `storage.local.upload`, `up` | Bawaan Laravel/Framework |

Seluruh rute tulis memakai `POST`/`PUT`/`PATCH`/`DELETE` dengan CSRF middleware `web`, validasi Form Request, dan otorisasi Policy/Gate. Closure rute hanya dipakai untuk pengalihan `/dashboard` sesuai peran.

### Aturan Bisnis yang Ditegakkan

- **Kepemilikan dan peran:** `EventPolicy` membatasi area penyelenggara hanya untuk event miliknya (`view`, `update`, `delete`, `manage`, `publishResult`, `export`); `EventRegistrationPolicy` membatasi tiket/pembatalan milik peserta dan pengelolaan pendaftaran oleh penyelenggara event terkait; `SubmissionPolicy` mengatur unduhan ZIP pemilik/penyelenggara; `ScorePolicy` menjaga skor dan catatan privat. Akses lintas peran/IDOR ditolak 403.
- **Waktu di server:** `Event::registrationOpen()`, `Event::isCheckinOpen()`, `Event::remainingCheckinSeconds()`, `Event::isLateNow()`, `Event::canAcceptSubmission()`, dan `CheckinService` menghitung semua batas waktu berdasarkan jam server. Browser hanya menampilkan timer dan polling 12 detik. `data-on-close="reload"` didukung JS tetapi tidak dipasang di view saat ini.
- **Status event:** `draft`, `published`, `ongoing`, `completed`, `cancelled`. Event tampil publik hanya saat `published`/`ongoing`/`completed`; pendaftaran hanya saat `published` dan sebelum `registration_deadline`; check-in ditolak untuk status `draft`/`cancelled`/`completed`.
- **Kode acak:** `CodeService` memakai alfabet tanpa karakter ambigu menghasilkan `EVT-XXXXXX` (event, unik, tidak berubah saat update), `TIX-XXXXXXXX` (tiket, unik per event+user, dibuat ulang saat daftar ulang setelah batal), dan `CHK-XXXXXX` (check-in, unik; rotasi langsung membatalkan kode lama; `checkin_code` di-null-kan saat ditutup).
- **Pendaftaran:** `EventRegistrationService` menolak pendaftaran saat pendaftaran tutup, kuota penuh (`quota` nullable berarti tanpa batas), atau sudah terdaftar aktif; satu kombinasi event+user unik. Pendaftaran ulang setelah pembatalan memakai baris yang sama dan menghasilkan `ticket_code` baru. Pembatalan hanya sebelum event mulai, sebelum check-in, dan status event belum berjalan/selesai/dibatalkan.
- **Check-in & kehadiran:** `CheckinService::open()` hanya untuk event `published`/`ongoing`, menolak bila masih terbuka, mengisi kode, waktu buka/tutup, ambang terlambat, dan mengubah status ke `ongoing`. Check-in peserta memeriksa pendaftaran aktif, sesi terbuka, kecocokan kode (`hash_equals`, case-insensitive), idempoten bila sudah check-in, lalu mengisi `checked_in_at` dan status `hadir`/`terlambat` berdasarkan `isLateNow()`. Status kehadiran: `belum_hadir`, `hadir`, `terlambat`, `tidak_hadir`, `izin`. Verifikasi (`registration.verify`) hanya mengisi/menghapus `attendance_verified_at` dan **tidak** mengubah status kehadiran. Penyelenggara dapat mengubah status kehadiran secara eksplisit; `hadir`/`terlambat` mengisi `checked_in_at` bila kosong, status lain mengosongkannya.
- **Pengumpulan karya:** hanya event `is_competition` dan selama `submission_deadline` serta status `published`/`ongoing`. Field: judul (wajib, maks. 150), deskripsi (opsional, maks. 1000), `live_url` & `repo_url` wajib `http`/`https` (maks. 500), ZIP opsional `.zip` maks. 10 MB (10240 KB). ZIP disimpan di disk privat `local` (`storage/app/private/submissions/zip`) dengan nama acak 40 karakter + `.zip`; saat update tanpa file baru, ZIP lama dipertahankan. Pengiriman ulang memperbarui karya yang sama (`updateOrCreate` per pendaftaran). Unduhan melalui `/peserta/zip/{submission}` dengan `SubmissionPolicy::downloadZip` dan `404` bila file hilang.
- **Penilaian:** `ScoringService` menghitung total di server dengan bobot **Inovasi 25%, Fungsionalitas 35%, Kualitas Kode 20%, Presentasi 20%**, nilai 0–100 dibulatkan dua desimal. Satu pendaftaran memiliki satu skor (`updateOrCreate`), `scored_by` diisi penyelenggara yang menyimpan, `private_note` dan `participant_feedback` masing-masing maks. 2000 karakter. Halaman skor mengembalikan 404 untuk event non-kompetisi.
- **Privasi hasil:** hasil peserta terkunci sampai `events.is_result_published = true`. Query peserta (`HasilController`, `TicketController`, `DashboardController`) memilih kolom skor secara eksplisit tanpa `private_note`; rekap Excel juga tidak mengekspor `private_note`. Papan peringkat publik di detail event hanya tampil bila hasil kompetisi sudah dipublikasikan.
- **Akun:** registrasi publik memaksa `role=peserta`; `role` bukan atribut `$fillable`; `must_change_password` memaksa ganti password lewat middleware global. Reset password peserta oleh penyelenggara hanya untuk peserta yang terdaftar pada event miliknya, menghasilkan password sementara acak (`S9!XXXX#NN`), menyetel `must_change_password=true`, dan dicatat di audit log. Reset mandiri lewat email belum tersedia.
- **Audit:** `AuditLog` mencatat `checkin.opened`, `checkin.code_rotated`, `checkin.extended`, `checkin.closed`, dan `account.password_reset` beserta aktor, objek, dan metadata.
- **Export:** `RekapEventExport` mengekspor peserta terkonfirmasi ke `.xlsx` dengan kolom nama, NPM/ID, email, kode tiket, status pendaftaran, kehadiran, waktu check-in, verifikasi, status pengumpulan, judul karya, link demo, link repository, empat komponen skor, skor akhir, dan umpan balik peserta — tanpa catatan privat.

### Keamanan dan Kualitas

- **Header keamanan:** `SecurityHeaders` (middleware global `web`) menambahkan `Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, dan HSTS saat HTTPS. Sumber dev Vite (`localhost`/`127.0.0.1` port 5173–5175) hanya ditambahkan di lingkungan `local`.
- **Rate limit & sesi:** login dibatasi 5 percobaan per 60 detik per identifier+IP; kode check-in dibatasi 5 percobaan per 60 detik per user+IP. Sesi diregenerasi saat login/registrasi dan diinvalidasi saat logout; token CSRF diregenerasi saat logout.
- **Validasi & lokalisasi:** seluruh input melalui Form Request dengan pesan Bahasa Indonesia (`lang/id/validation.php`, `lang/id/auth.php`), zona waktu `Asia/Jakarta`, locale `id`, fallback `en`.
- **Output aman:** Blade meng-escape output; tautan karya hanya `http`/`https` dan dirender dengan `rel="noopener noreferrer"`; tidak ada `{!! !!}` untuk input pengguna.
- **Halaman error:** 403/404/500 memakai layout aplikasi, `lang="id"`, skip link, dan `main#konten`.
- **Tema:** token **Kraft Editorial** (`kraft`, `kraftdark`, `paper`, `ink`, `volt`), font lokal Anton/Plus Jakarta Sans/JetBrains Mono, border 2 px, hard shadow, dan aturan `:focus-visible` di `resources/css/app.css`.

## Verifikasi Nyata

Dijalankan pada 23 Desember 2026 di lingkungan lokal:

```powershell
php artisan test --compact
# 66 test lulus, 339 assertion, 0 gagal

vendor/bin/pint --dirty --format agent
# bersih

npm run build
# sukses; aset hasil build tersedia di public/build

php artisan route:list --json
# 46 rute total: 43 rute aplikasi + 3 rute framework
```

Test memakai SQLite in-memory dan tidak menyentuh basis data lokal. Cakupan feature test mencakup halaman publik dan katalog event, autentikasi, manajemen event, pendaftaran dan tiket, check-in server-side, pengumpulan karya dan ZIP privat, penilaian serta publikasi hasil, export Excel, otorisasi lintas peran/IDOR, header keamanan, dan halaman error.

## Artefak Visual (Status Jujur)

- Folder [`../03_Desain_UI_UX/Wireframe/`](../03_Desain_UI_UX/Wireframe/) berisi 17 SVG dan indeksnya; SVG tersebut adalah **arsip sebelum konversi** dan belum digambar ulang untuk domain event. Lihat keterangan dan pemetaan historis di [`Wireframe/index.md`](../03_Desain_UI_UX/Wireframe/index.md).
- Folder [`../03_Desain_UI_UX/Screenshot/`](../03_Desain_UI_UX/Screenshot/) berisi 23 PNG **arsip sebelum konversi** dan belum diperbarui. Screenshot event baru perlu diambil ulang dari aplikasi berjalan sebelum dijadikan bukti UI.

## Batasan dan Catatan Implementasi

- Hanya dua peran terautentikasi (**Penyelenggara**, **Peserta**) dan satu aktor publik; tidak ada administrator web. Akun penyelenggara dibuat lewat Artisan.
- Belum ada reset password mandiri lewat email, UI pembaca audit log, pagination daftar, fitur pencarian di tabel monitoring, atau impor peserta massal.
- Komponen Blade belum diekstrak menjadi file `components/`; gaya masih utility class. Rekomendasi refactor ada di `docs/03_Desain_UI_UX/README.md`.
- Aksi destruktif (hapus event, batal pendaftaran) masih memakai `confirm()` bawaan browser; modal khusus baru tersedia untuk logout.
- ZIP tidak dipindai antivirus dan belum memakai object storage; backup disk `storage/app/private/submissions/zip` menjadi tanggung jawab operator.
- `data-on-close="reload"` didukung JS tetapi belum dipasang pada view, sehingga perubahan status check-in tidak memicu reload otomatis.
- Satu badge kategori di dasbor penyelenggara masih membawa utilitas sisa `bg-violet-100` yang tertimpa `bg-kraft/40`; pembersihan utilitas tersebut disarankan agar konsisten dengan aturan palet.
- `DESIGN.md` masih memuat contoh komponen beristilah domain lama dan perlu diselaraskan terpisah; token aktual tetap mengacu ke `resources/css/app.css`.
- Verifikasi pada dua perangkat fisik/berbeda jaringan belum dilakukan; pengecekan multi-peran dilakukan melalui feature test HTTP.
- `public/hot` tidak boleh ikut diunggah ke produksi; `npm run build` wajib dijalankan dan folder `storage/` harus writable.
- URL deployment sebelumnya adalah `https://ruang-coding.infinityfreeapp.com/`; versi event perlu diunggah ulang mengikuti checklist di [`../06_Aplikasi_Final/README.md`](../06_Aplikasi_Final/README.md). URL lokal `http://ruangcoding.test`.
