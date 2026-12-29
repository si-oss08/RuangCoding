# Rancangan Sistem — EventRuangCoding

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventRuangCoding |
| Versi dokumen | `2.0` |
| Tanggal | 23 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`, `docs/02_Rancangan_Sistem/diagram-mermaid.md`, `DESIGN.md`, `routes/web.php`, `app/`, `database/migrations/2026_12_23_000001_convert_to_event_domain.php` |

## 1. Pendahuluan

### 1.1 Tujuan Dokumen

Dokumen ini menerjemahkan kebutuhan **F-01–F-32**, **NF-01–NF-10**, dan **BR-01–BR-15** pada dokumen analisis kebutuhan menjadi rancangan teknis yang sesuai dengan source code nyata: arsitektur, modul, rute, basis data, proses, antarmuka, keamanan, dan deployment.

### 1.2 Ruang Lingkup

| Aspek | Cakupan |
| --- | --- |
| Arsitektur | Monolitik modular Laravel 13, server-side rendering Blade, Alpine.js untuk interaksi ringan, tanpa API publik terpisah |
| Modul | Publik & akun, manajemen event, pendaftaran & tiket, check-in kehadiran, pemantauan & akun peserta, karya kompetisi, penilaian & hasil, export & audit |
| Basis data | Enam tabel domain aplikasi: `users`, `events`, `event_registrations`, `submissions`, `scores`, `audit_logs`; ditambah tabel framework Laravel |
| Rute | 43 rute web aplikasi bernama + 3 rute framework = 46 rute terdaftar |
| Antarmuka | 19 halaman/state utama (16 halaman fungsional + 3 halaman error) dengan tema **Kraft Editorial** |
| Keamanan | Sesi Laravel, middleware peran, Policy kepemilikan, Form Request, CSRF, rate limit, header keamanan, ZIP privat, pemilihan kolom eksplisit |
| Deployment | Lokal via Laravel Herd (`http://ruangcoding.test`); URL publik sebelumnya <https://ruang-coding.infinityfreeapp.com/> dan versi event perlu diunggah ulang |

Tidak dirancang: API publik terpisah, aplikasi mobile native, payment gateway, email transaksional, chat, atau antarmuka administrator web.

### 1.3 Dokumen Terkait

- `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md` — kebutuhan F/NF/BR, aktor, entitas, alur.
- `docs/02_Rancangan_Sistem/diagram-mermaid.md` — DFD, ERD, use case, class, activity, sequence, dan state diagram.
- `DESIGN.md` — sistem desain **Kraft Editorial** dan checklist implementasi.

## 2. Arsitektur Sistem

### 2.1 Gaya Arsitektur

Aplikasi memakai **monolitik modular dengan server-side rendering**. Seluruh halaman dirender Blade di server dan berinteraksi melalui form HTTP (POST/PUT/PATCH/DELETE dengan CSRF), ditambah dua endpoint JSON ringan untuk polling status (tiket peserta dan monitoring penyelenggara) setiap 12 detik. Alasan pemilihan: domain transaksional dan terbatas, tidak membutuhkan SPA/API terpisah; Blade meng-escape output secara default; aturan waktu dan otorisasi ditegakkan dekat dengan data; biaya operasional shared hosting rendah.

Alpine.js hanya dipakai untuk interaksi lokal (modal konfirmasi logout, dismiss flash, pratinjau total skor, salin kode) dan polling status. Seluruh keputusan waktu dan transisi status dihitung di server.

### 2.2 Diagram Arsitektur

```mermaid
flowchart LR
    B["Browser<br/>Blade + Alpine.js"] --> R["Router<br/>routes/web.php"]
    R --> W["Middleware Web<br/>CSRF, SecurityHeaders, EnsurePasswordChanged"]
    W --> M["Middleware Auth / Role / Guest"]
    M --> C["Controller<br/>Public, Auth, Penyelenggara, Peserta"]
    C --> FR["Form Request<br/>validasi & rate limit"]
    C --> P["Policy / Gate<br/>kepemilikan & peran"]
    C --> S["Service<br/>Code, Checkin, EventRegistration, Submission, Scoring"]
    C --> MD["Model Eloquent"]
    S --> MD
    P --> MD
    MD --> DB[("MySQL / MariaDB<br/>ruang_ngoding")]
    MD --> FS[("Disk privat local<br/>storage/app/private/submissions/zip")]
    C --> V["Blade View + Vite Assets<br/>Tailwind CSS 4, Alpine.js"]
    V --> B
    C --> X["Export Excel<br/>maatwebsite/excel"]
```

### 2.3 Komponen Utama

| Komponen | Lokasi | Tanggung Jawab |
| --- | --- | --- |
| Routing | `routes/web.php` | Mendefinisikan 43 rute web aplikasi; 3 rute framework (`storage` GET/PUT dan `/up`) berasal dari Laravel |
| Middleware peran | `app/Http/Middleware/EnsureRole.php` | Menolak peran tidak sesuai dengan 403; guest diarahkan ke `login` |
| Middleware password | `app/Http/Middleware/EnsurePasswordChanged.php` | Mengarahkan pengguna dengan `must_change_password` ke `/password/ganti` kecuali rute ganti password dan logout |
| Middleware keamanan | `app/Http/Middleware/SecurityHeaders.php` | Menambahkan CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, dan HSTS saat HTTPS |
| Autentikasi | `app/Http/Controllers/Auth/` + `app/Http/Requests/Auth/` | Login NPM/email, registrasi peserta, logout, ganti password |
| Publik | `app/Http/Controllers/PublicEventController.php` | Beranda, katalog, detail event, papan peringkat terpublikasi |
| Controller Penyelenggara | `app/Http/Controllers/Penyelenggara/` | Dasbor, event, check-in, monitoring, penilaian, reset password peserta, export |
| Controller Peserta | `app/Http/Controllers/Peserta/` | Dasbor, pendaftaran, tiket/check-in, karya, unduh ZIP, hasil |
| Form Request | `app/Http/Requests/` | Validasi input, aturan URL aman, batas ZIP, rentang skor, rate limit check-in |
| Policy | `app/Policies/` | `EventPolicy`, `EventRegistrationPolicy`, `SubmissionPolicy`, `ScorePolicy` |
| Service domain | `app/Services/` | `CodeService`, `CheckinService`, `EventRegistrationService`, `SubmissionService`, `ScoringService` |
| Export | `app/Exports/RekapEventExport.php` | Rekap `.xlsx` per event tanpa `private_note` |
| Perintah Artisan | `app/Console/Commands/MakePenyelenggara.php` | Membuat akun penyelenggara di luar form publik |
| Model | `app/Models/` | `User`, `Event`, `EventRegistration`, `Submission`, `Score`, `AuditLog` |

### 2.4 Alur Request

1. Request masuk melalui `routes/web.php`, melewati middleware `web` (session, CSRF, `SecurityHeaders`, `EnsurePasswordChanged`).
2. Middleware `guest`, `auth`, dan `role:penyelenggara`/`role:peserta` menentukan akses awal.
3. Form Request memvalidasi input (dan rate limit untuk login/check-in) sebelum controller berjalan.
4. Controller memanggil `Gate::authorize` dengan Policy terkait kepemilikan data.
5. Operasi bisnis dijalankan Service/Model dalam transaksi bila perlu (pendaftaran, check-in, penyimpanan karya).
6. Controller mengembalikan redirect dengan flash/error atau view Blade/JSON dengan `Cache-Control: no-store`.

### 2.5 Lingkungan Runtime

| Aspek | Nilai |
| --- | --- |
| Framework | Laravel 13 |
| PHP | `^8.3` |
| Basis data aplikasi | MySQL/MariaDB, database lokal `ruang_ngoding` |
| Basis data tes | SQLite in-memory (`phpunit.xml`), `RefreshDatabase` |
| Frontend | Blade, Tailwind CSS 4, Alpine.js 3, Vite 8; font lokal Anton, Plus Jakarta Sans, JetBrains Mono |
| Export | `maatwebsite/excel` 4.x |
| Zona waktu / locale | `Asia/Jakarta`, locale `id`, fallback `en`, faker `id_ID` |
| URL lokal | `http://ruangcoding.test` |

## 3. Rancangan Modul

### 3.1 Peta Modul

| Modul | Kebutuhan | Controller / Service | Model |
| --- | --- | --- | --- |
| Publik & katalog | F-01–F-03 | `PublicEventController` | `Event`, `EventRegistration` |
| Akun & autentikasi | F-04–F-06 | `Auth\LoginController`, `Auth\RegisterController`, `Auth\PasswordChangeController`; `MakePenyelenggara` | `User` |
| Manajemen event | F-08–F-12 | `Penyelenggara\DashboardController`, `Penyelenggara\EventController`; `CodeService` | `Event` |
| Pendaftaran & tiket | F-13–F-15 | `Peserta\DashboardController`, `Peserta\RegistrationController`, `Peserta\TicketController`; `EventRegistrationService`, `CodeService` | `EventRegistration` |
| Check-in kehadiran | F-16–F-20 | `Penyelenggara\CheckinController`, `Peserta\TicketController`; `CheckinService`, `CodeService` | `Event`, `EventRegistration` |
| Pemantauan & akun peserta | F-21–F-25 | `Penyelenggara\MonitoringController`, `Penyelenggara\AkunController` | `EventRegistration`, `AuditLog`, `User` |
| Karya kompetisi | F-26–F-27 | `Peserta\SubmissionController`; `SubmissionService` | `Submission` |
| Penilaian, hasil, export | F-28–F-31 | `Penyelenggara\ScoreController`, `Peserta\HasilController`, `Penyelenggara\ExportController`; `ScoringService`, `RekapEventExport` | `Score`, `EventRegistration` |
| Audit & keamanan | F-32, NF-01–NF-06 | `SecurityHeaders`, `EnsurePasswordChanged`, `EnsureRole`, Policy, Form Request | `AuditLog` |

### 3.2 Matriks Hak Akses

| Aksi | Pengunjung | Penyelenggara | Peserta | Penegakan |
| --- | :---: | :---: | :---: | --- |
| Lihat beranda/katalog/detail publik | ✅ | ✅ | ✅ | Scope `publiclyVisible`; detail 404 bila tidak publik |
| Lihat papan peringkat terpublikasi | ✅ | ✅ | ✅ | `is_competition && is_result_published`; kolom skor terbatas |
| Registrasi publik | ✅ | — | — | `guest`; role dipaksa `peserta` |
| Login/logout/ganti password | — | ✅ | ✅ | `auth`/`guest`; `EnsurePasswordChanged` |
| Kelola event | — | ✅ (milik sendiri) | — | `role:penyelenggara` + `EventPolicy` |
| Buka/rotasi/perpanjang/tutup check-in | — | ✅ (milik sendiri) | — | `role:penyelenggara` + `EventPolicy::manage` |
| Check-in peserta | — | — | ✅ (tiket sendiri) | `role:peserta` + `EventRegistrationPolicy::updateOwn` |
| Monitoring/ubah kehadiran/verifikasi/batal pendaftaran | — | ✅ (milik sendiri) | — | `role:penyelenggara` + `EventRegistrationPolicy::manage` |
| Reset password peserta | — | ✅ (event miliknya) | — | `role:penyelenggara` + cek pendaftaran pada event miliknya |
| Kirim karya/perbarui karya | — | — | ✅ (pendaftaran sendiri) | `role:peserta` + `EventRegistrationPolicy::updateOwn` |
| Unduh ZIP | — | ✅ (event miliknya) | ✅ (karya sendiri) | `auth` + `SubmissionPolicy::downloadZip` |
| Nilai karya | — | ✅ (event miliknya) | — | `role:penyelenggara` + `EventRegistrationPolicy::manage` |
| Lihat hasil peserta | — | ✅ (monitoring) | ✅ (setelah publikasi) | `role:peserta`; query `is_result_published = true`; tanpa `private_note` |
| Export `.xlsx` | — | ✅ (milik sendiri) | — | `role:penyelenggara` + `EventPolicy::export` |

### 3.3 Rancangan Rute dan Middleware

Rute aplikasi berjumlah **43** (seluruhnya di `routes/web.php`) ditambah **3 rute framework** (`GET|HEAD /storage/{path}`, `PUT /storage/{path}`, `GET|HEAD /up`) sehingga total **46 rute** pada `php artisan route:list --json`.

| # | Method | URI | Nama | Handler | Middleware |
| ---: | --- | --- | --- | --- | --- |
| 1 | GET | `/` | `home` | `PublicEventController@home` | `web` |
| 2 | GET | `/events` | `events.index` | `PublicEventController@index` | `web` |
| 3 | GET | `/events/{event:slug}` | `events.show` | `PublicEventController@show` | `web` |
| 4 | GET | `/login` | `login` | `Auth\LoginController@show` | `web`, `guest` |
| 5 | POST | `/login` | `login.store` | `Auth\LoginController@store` | `web`, `guest` |
| 6 | GET | `/register` | `register` | `Auth\RegisterController@show` | `web`, `guest` |
| 7 | POST | `/register` | `register.store` | `Auth\RegisterController@store` | `web`, `guest` |
| 8 | POST | `/logout` | `logout` | `Auth\LoginController@destroy` | `web`, `auth` |
| 9 | GET | `/dashboard` | `dashboard` | Closure pengalih peran | `web`, `auth` |
| 10 | GET | `/password/ganti` | `password.change` | `Auth\PasswordChangeController@show` | `web`, `auth` |
| 11 | POST | `/password/ganti` | `password.change.store` | `Auth\PasswordChangeController@store` | `web`, `auth` |
| 12 | GET | `/peserta/zip/{submission}` | `peserta.zip.download` | `Peserta\SubmissionController@downloadZip` | `web`, `auth` |
| 13 | GET | `/penyelenggara` | `penyelenggara.dashboard` | `Penyelenggara\DashboardController@index` | `web`, `auth`, `role:penyelenggara` |
| 14 | GET | `/penyelenggara/event/create` | `penyelenggara.event.create` | `Penyelenggara\EventController@create` | `web`, `auth`, `role:penyelenggara` |
| 15 | POST | `/penyelenggara/event` | `penyelenggara.event.store` | `Penyelenggara\EventController@store` | `web`, `auth`, `role:penyelenggara` |
| 16 | GET | `/penyelenggara/event/{event}` | `penyelenggara.event.show` | `Penyelenggara\EventController@show` | `web`, `auth`, `role:penyelenggara` |
| 17 | GET | `/penyelenggara/event/{event}/edit` | `penyelenggara.event.edit` | `Penyelenggara\EventController@edit` | `web`, `auth`, `role:penyelenggara` |
| 18 | PUT | `/penyelenggara/event/{event}` | `penyelenggara.event.update` | `Penyelenggara\EventController@update` | `web`, `auth`, `role:penyelenggara` |
| 19 | DELETE | `/penyelenggara/event/{event}` | `penyelenggara.event.destroy` | `Penyelenggara\EventController@destroy` | `web`, `auth`, `role:penyelenggara` |
| 20 | POST | `/penyelenggara/event/{event}/publish` | `penyelenggara.event.publish` | `Penyelenggara\EventController@togglePublish` | `web`, `auth`, `role:penyelenggara` |
| 21 | POST | `/penyelenggara/event/{event}/publish-result` | `penyelenggara.event.publish-result` | `Penyelenggara\EventController@publishResult` | `web`, `auth`, `role:penyelenggara` |
| 22 | POST | `/penyelenggara/event/{event}/checkin/open` | `penyelenggara.checkin.open` | `Penyelenggara\CheckinController@open` | `web`, `auth`, `role:penyelenggara` |
| 23 | GET | `/penyelenggara/event/{event}/projector` | `penyelenggara.checkin.projector` | `Penyelenggara\CheckinController@projector` | `web`, `auth`, `role:penyelenggara` |
| 24 | POST | `/penyelenggara/event/{event}/checkin/rotate` | `penyelenggara.checkin.rotate` | `Penyelenggara\CheckinController@rotate` | `web`, `auth`, `role:penyelenggara` |
| 25 | POST | `/penyelenggara/event/{event}/checkin/extend` | `penyelenggara.checkin.extend` | `Penyelenggara\CheckinController@extend` | `web`, `auth`, `role:penyelenggara` |
| 26 | POST | `/penyelenggara/event/{event}/checkin/close` | `penyelenggara.checkin.close` | `Penyelenggara\CheckinController@close` | `web`, `auth`, `role:penyelenggara` |
| 27 | GET | `/penyelenggara/event/{event}/status` | `penyelenggara.event.status` | `Penyelenggara\MonitoringController@status` | `web`, `auth`, `role:penyelenggara` |
| 28 | GET | `/penyelenggara/event/{event}/monitoring` | `penyelenggara.monitoring.index` | `Penyelenggara\MonitoringController@index` | `web`, `auth`, `role:penyelenggara` |
| 29 | PATCH | `/penyelenggara/registrasi/{registration}/kehadiran` | `penyelenggara.registration.attendance` | `Penyelenggara\MonitoringController@setAttendance` | `web`, `auth`, `role:penyelenggara` |
| 30 | POST | `/penyelenggara/registrasi/{registration}/verifikasi` | `penyelenggara.registration.verify` | `Penyelenggara\MonitoringController@verify` | `web`, `auth`, `role:penyelenggara` |
| 31 | DELETE | `/penyelenggara/registrasi/{registration}` | `penyelenggara.registration.remove` | `Penyelenggara\MonitoringController@removeRegistration` | `web`, `auth`, `role:penyelenggara` |
| 32 | GET | `/penyelenggara/registrasi/{registration}/skor` | `penyelenggara.skor.create` | `Penyelenggara\ScoreController@create` | `web`, `auth`, `role:penyelenggara` |
| 33 | POST | `/penyelenggara/registrasi/{registration}/skor` | `penyelenggara.skor.store` | `Penyelenggara\ScoreController@store` | `web`, `auth`, `role:penyelenggara` |
| 34 | POST | `/penyelenggara/peserta/{user}/reset-password` | `penyelenggara.akun.reset` | `Penyelenggara\AkunController@resetPassword` | `web`, `auth`, `role:penyelenggara` |
| 35 | GET | `/penyelenggara/event/{event}/export.xlsx` | `penyelenggara.export.xlsx` | `Penyelenggara\ExportController@export` | `web`, `auth`, `role:penyelenggara` |
| 36 | GET | `/peserta` | `peserta.dashboard` | `Peserta\DashboardController@index` | `web`, `auth`, `role:peserta` |
| 37 | POST | `/peserta/event/{event}/daftar` | `peserta.event.register` | `Peserta\RegistrationController@register` | `web`, `auth`, `role:peserta` |
| 38 | DELETE | `/peserta/registrasi/{registration}/batal` | `peserta.registration.cancel` | `Peserta\RegistrationController@cancel` | `web`, `auth`, `role:peserta` |
| 39 | GET | `/peserta/tiket/{registration}` | `peserta.tiket.show` | `Peserta\TicketController@show` | `web`, `auth`, `role:peserta` |
| 40 | GET | `/peserta/tiket/{registration}/status` | `peserta.tiket.status` | `Peserta\TicketController@status` | `web`, `auth`, `role:peserta` |
| 41 | POST | `/peserta/tiket/{registration}/checkin` | `peserta.tiket.checkin` | `Peserta\TicketController@checkIn` | `web`, `auth`, `role:peserta` |
| 42 | POST | `/peserta/karya/{registration}` | `peserta.karya.store` | `Peserta\SubmissionController@store` | `web`, `auth`, `role:peserta` |
| 43 | GET | `/peserta/hasil` | `peserta.hasil.index` | `Peserta\HasilController@index` | `web`, `auth`, `role:peserta` |

Rute framework (3): `GET|HEAD /storage/{path}` (`storage.local`), `PUT /storage/{path}` (`storage.local.upload`), dan `GET|HEAD /up` (health check Laravel).

Catatan otorisasi: route bernomor 12 hanya memakai `auth`; otorisasi unduhan dilakukan di controller melalui `SubmissionPolicy::downloadZip`. Route penyelenggara/peserta selalu memanggil `Gate::authorize` sesuai kepemilikan data.

### 3.4 Navigasi per Peran

- **Publik/guest:** header sticky berisi wordmark `EVENT RuangCoding`, tautan katalog, dan tombol `Masuk`; halaman registrasi tersedia dari halaman login.
- **Penyelenggara:** header dengan nama + badge peran + `Keluar`; navigasi melalui dasbor event dan aksi kontekstual pada detail event (edit, monitoring, proyektor, export, publikasi hasil).
- **Peserta:** header dengan nama + badge peran + `Keluar`; dasbor menampilkan tiket aktif, rekomendasi event, tautan hasil.
- Tidak ada sidebar; seluruh navigasi memakai header dan tombol aksi di halaman.

## 4. Rancangan Basis Data

### 4.1 Prinsip Perancangan

1. Tabel domain event berdiri setelah migrasi `2026_12_23_000001_convert_to_event_domain.php`; skema domain lama dihapus dan peran lama dipetakan ke `penyelenggara`/`peserta`.
2. Setiap pendaftaran unik per `event_id + user_id`; setiap karya dan skor unik per `event_registration_id`.
3. Kode publik (`event_code`, `ticket_code`, `checkin_code`) memakai alfabet tanpa karakter ambigu `ABCDEFGHJKLMNPQRSTUVWXYZ23456789`; `event_code` dan `ticket_code` unik di kolomnya.
4. Relasi memakai foreign key dengan cascade delete pada data turunan; `audit_logs.actor_id` memakai `nullOnDelete` agar jejak audit tetap ada.
5. Data sensitif (`scores.private_note`, `zip_path`) tidak pernah dikirim ke pihak yang tidak berhak.

### 4.2 Relasi Antar Entitas

```mermaid
erDiagram
    USERS ||--o{ EVENTS : "menyelenggarakan"
    USERS ||--o{ EVENT_REGISTRATIONS : "mendaftar"
    EVENTS ||--o{ EVENT_REGISTRATIONS : "memiliki"
    EVENT_REGISTRATIONS ||--o| SUBMISSIONS : "mengirim"
    EVENT_REGISTRATIONS ||--o| SCORES : "dinilai"
    USERS ||--o{ SCORES : "scored_by"
    USERS ||--o{ AUDIT_LOGS : "actor_id"
```

### 4.3 Spesifikasi Tabel

#### 4.3.1 `users`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint unsigned | PK, auto increment |
| `name` | varchar | wajib |
| `email` | varchar | unik, nullable setelah migrasi; dipakai login penyelenggara |
| `npm` | varchar(30) | unik, nullable; dipakai login peserta dan identitas peserta |
| `role` | varchar(20) | default `peserta`; nilai `penyelenggara`/`peserta`; **tidak mass-assignable** |
| `password` | varchar | hash bcrypt |
| `must_change_password` | boolean | default `false`; memaksa ganti password |
| `email_verified_at`, `remember_token`, `created_at`, `updated_at` | timestamps/string | bawaan Laravel |

#### 4.3.2 `events`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint unsigned | PK |
| `penyelenggara_id` | bigint unsigned | FK `users.id`, cascade delete; dipaksa dari auth saat create |
| `title` | varchar(150) | wajib |
| `slug` | varchar(180) | unik; dibuat dari judul dan tidak berubah saat update |
| `category` | varchar(40) | `Seminar`, `Workshop`, `Hackathon`, `Kompetisi`, `Bootcamp`, `Meetup` |
| `description` | text | wajib, maks. 5000 |
| `venue` | varchar(200) | wajib |
| `mode` | varchar(20) | default `offline`; `offline`, `online`, `hybrid` |
| `starts_at`, `ends_at` | datetime | wajib; `ends_at` setelah `starts_at` |
| `registration_deadline` | datetime | wajib; sebelum atau sama dengan `starts_at` |
| `quota` | unsigned integer | nullable; min 1, maks 100000 |
| `status` | varchar(20) | default `draft`; `draft`, `published`, `ongoing`, `completed`, `cancelled` |
| `event_code` | varchar(16) | unik; format `EVT-XXXXXX`; tidak berubah saat update |
| `is_competition` | boolean | default `false` |
| `submission_deadline` | timestamp | nullable; wajib bila `is_competition = true`; >= `starts_at` |
| `is_result_published` | boolean | default `false`; dapat ditoggle untuk event kompetisi |
| `checkin_code` | varchar(16) | nullable; format `CHK-XXXXXX` |
| `checkin_opened_at`, `checkin_closes_at` | timestamp | nullable; acuan terlambat dan batas check-in |
| `late_threshold_minutes` | unsigned smallint | default 15; 1–240 |
| `created_at`, `updated_at` | timestamps | bawaan |

Indeks: `penyelenggara_id + status`, `status + starts_at`.

#### 4.3.3 `event_registrations`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint unsigned | PK |
| `event_id` | bigint unsigned | FK `events.id`, cascade delete |
| `user_id` | bigint unsigned | FK `users.id`, cascade delete |
| `ticket_code` | varchar(20) | unik; format `TIX-XXXXXXXX` |
| `status` | varchar(20) | default `confirmed`; `confirmed`, `cancelled` |
| `registered_at` | datetime | waktu daftar |
| `cancelled_at` | timestamp | nullable |
| `checked_in_at` | timestamp | nullable; diisi saat check-in atau status `hadir`/`terlambat` |
| `attendance_status` | varchar(30) | default `belum_hadir`; `belum_hadir`, `hadir`, `terlambat`, `tidak_hadir`, `izin` |
| `attendance_verified_at` | timestamp | nullable; hanya diubah endpoint verifikasi |
| `created_at`, `updated_at` | timestamps | bawaan |

Constraint: unik `event_id + user_id`; indeks `user_id + status` dan `event_id + status`.

#### 4.3.4 `submissions`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint unsigned | PK |
| `event_registration_id` | bigint unsigned | FK `event_registrations.id`, unik, cascade delete |
| `title` | varchar(150) | wajib |
| `description` | text | nullable, maks. 1000 |
| `live_url` | varchar(500) | wajib `http://`/`https://` |
| `repo_url` | varchar(500) | wajib `http://`/`https://` |
| `zip_path` | varchar | nullable; path relatif di disk `local` |
| `zip_original_name` | varchar | nullable; nama asli berkas |
| `zip_size` | unsigned integer | nullable; ukuran byte, maks. 10 MB |
| `submitted_at` | datetime | waktu kirim/perbarui |
| `created_at`, `updated_at` | timestamps | bawaan |

#### 4.3.5 `scores`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint unsigned | PK |
| `event_registration_id` | bigint unsigned | FK `event_registrations.id`, unik, cascade delete |
| `innovation` | unsigned tinyint | 0–100 (bobot 25%) |
| `functionality` | unsigned tinyint | 0–100 (bobot 35%) |
| `code_quality` | unsigned tinyint | 0–100 (bobot 20%) |
| `presentation` | unsigned tinyint | 0–100 (bobot 20%) |
| `total` | decimal(5,2) | dihitung server |
| `private_note` | text | nullable; **privat penilai** |
| `participant_feedback` | text | nullable; boleh tampil setelah publikasi |
| `scored_by` | bigint unsigned | FK `users.id`, cascade delete |
| `created_at`, `updated_at` | timestamps | bawaan |

#### 4.3.6 `audit_logs`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint unsigned | PK |
| `actor_id` | bigint unsigned | FK `users.id`, nullable, `nullOnDelete` |
| `action` | varchar(100) | mis. `checkin.opened`, `checkin.code_rotated`, `checkin.extended`, `checkin.closed`, `account.password_reset` |
| `auditable_type` | varchar(150) | nama model target |
| `auditable_id` | bigint unsigned | id target |
| `meta` | json | nullable; metadata tindakan |
| `created_at`, `updated_at` | timestamps | bawaan |

Indeks: `auditable_type + auditable_id`.

### 4.4 Kardinalitas Relasi

| Relasi | Kardinalitas | Catatan |
| --- | --- | --- |
| `users` → `events` | 1 : N | Satu penyelenggara memiliki banyak event |
| `users` → `event_registrations` | 1 : N | Satu peserta banyak pendaftaran; unik per event |
| `events` → `event_registrations` | 1 : N | Satu event banyak pendaftaran |
| `event_registrations` → `submissions` | 1 : 0..1 | Satu pendaftaran maksimal satu karya |
| `event_registrations` → `scores` | 1 : 0..1 | Satu pendaftaran maksimal satu skor |
| `users` → `scores` | 1 : N | Satu penyelenggara dapat memberi banyak skor (`scored_by`) |
| `users` → `audit_logs` | 1 : N | Satu aktor memiliki banyak catatan audit |

### 4.5 Enum dan Nilai Status

| Kolom | Nilai |
| --- | --- |
| `users.role` | `penyelenggara`, `peserta` |
| `events.mode` | `offline`, `online`, `hybrid` |
| `events.status` | `draft`, `published`, `ongoing`, `completed`, `cancelled` |
| `events.category` | `Seminar`, `Workshop`, `Hackathon`, `Kompetisi`, `Bootcamp`, `Meetup` |
| `event_registrations.status` | `confirmed`, `cancelled` |
| `event_registrations.attendance_status` | `belum_hadir`, `hadir`, `terlambat`, `tidak_hadir`, `izin` |

## 5. Rancangan Proses

### 5.1 Autentikasi dan Pengalihan Dasbor

1. `LoginRequest` menentukan field login: email bila identifier valid sebagai email, selain itu `npm`. Rate limit 5 percobaan/60 detik per `identifier|ip`.
2. Kredensial valid → `Auth::login` + sesi diregenerasi → bila `must_change_password` diarahkan ke ganti password, selain itu ke `/dashboard`.
3. `/dashboard` mengarahkan penyelenggara ke `/penyelenggara` dan peserta ke `/peserta`.
4. Logout memanggil `guard('web')->logout()`, menginvalidasi sesi, dan meregenerasi token CSRF.
5. Registrasi publik memvalidasi email unik serta password (min. 8, konfirmasi), membuat ID Peserta (NPM) otomatis yang unik, membuat user, lalu `forceFill(['role' => 'peserta', 'must_change_password' => false])`.

### 5.2 Pendaftaran Event dan Tiket

1. `EventRegistrationService::register` memeriksa `registrationOpen()` (`status = published` dan `now <= registration_deadline`).
2. Memeriksa kuota: `activeRegistrations()->count() >= quota` ditolak bila kuota tidak null.
3. Bila ada baris pendaftaran lama untuk `event_id + user_id` dan masih `confirmed`, ditolak; bila `cancelled`, baris diaktifkan ulang dengan `ticket_code` baru, `registered_at = now()`, data check-in/kehadiran direset.
4. `CodeService::ticketCode()` menghasilkan `TIX-XXXXXXXX` unik; transaksi basis data menjaga konsistensi.
5. `cancel` hanya mengizinkan pembatalan bila pendaftaran aktif, belum check-in, `now < starts_at`, dan status event bukan `ongoing`/`completed`/`cancelled`.

### 5.3 Check-in Kehadiran

1. `CheckinService::open` mensyaratkan status event `published`/`ongoing` dan check-in belum terbuka; membuat kode `CHK-XXXXXX` unik, mengisi `checkin_opened_at = now()`, `checkin_closes_at = now() + duration`, `late_threshold_minutes`, dan status event `ongoing`; dicatat di audit `checkin.opened`.
2. `CheckinService::checkIn` memeriksa pendaftaran aktif, check-in terbuka, dan kode cocok (`hash_equals`, case-insensitive). Bila sudah check-in, kembalikan data tanpa perubahan. Bila belum, dalam transaksi mengisi `checked_in_at = now()` dan `attendance_status = terlambat` bila `now > checkin_opened_at + late_threshold_minutes`, selain itu `hadir`.
3. `rotate` hanya saat check-in terbuka; kode baru unik dibuat dan kode lama langsung tidak berlaku; audit `checkin.code_rotated`.
4. `extend` menambah `checkin_closes_at` (1–240 menit per aksi); audit `checkin.extended`.
5. `close` mengosongkan `checkin_code` dan mengisi `checkin_closes_at = now()`; audit `checkin.closed`.
6. Rate limit check-in 5 percobaan/60 detik per `user_id|ip` sebelum service dipanggil.

### 5.4 Pemantauan dan Kehadiran

- `MonitoringController::index` memuat pendaftaran `confirmed` beserta `user`, `submission`, `score`.
- `MonitoringController::status` mengembalikan JSON status event, `checkin_open`, `closed`, `remaining_seconds`, dan `counts` (`registered`, `checked_in`, `submitted`, `scored`) dengan `Cache-Control: no-store`.
- `setAttendance` menetapkan `attendance_status` valid dan menyinkronkan `checked_in_at` (diisi untuk `hadir`/`terlambat`, dikosongkan untuk status lain).
- `verify` hanya membalik `attendance_verified_at` tanpa menyentuh `attendance_status`.
- `removeRegistration` mengubah status menjadi `cancelled` dan mengisi `cancelled_at`.

### 5.5 Pengumpulan Karya Kompetisi

1. `SubmissionController::store` memeriksa `EventRegistrationPolicy::updateOwn`, lalu memastikan pendaftaran aktif, event kompetisi, dan `canAcceptSubmission()` sebelum menyimpan file.
2. `SubmissionRequest` memvalidasi judul, deskripsi, URL `http`/`https`, dan berkas `mimes:zip, max:10240` (10 MB).
3. Bila ada ZIP, file disimpan dengan `storeAs('submissions/zip', Str::random(40).'.zip', 'local')` — nama acak 40 karakter di disk privat.
4. `SubmissionService::store` menjalankan `updateOrCreate` per `event_registration_id` sehingga pengiriman ulang memperbarui karya tanpa duplikat.
5. Unduhan ZIP melalui `SubmissionController::downloadZip` dengan `SubmissionPolicy::downloadZip` (hanya ada ZIP dan pengguna berhak melihat karya).

### 5.6 Penilaian, Publikasi Hasil, dan Export

1. `ScoreController::store` meminta `ScoreRequest` (empat komponen 0–100, catatan/umpan balik opsional), menghitung total dengan `ScoringService::calculate` (klamp 0–100, bobot 25/35/20/20, `round(..., 2)`), lalu `Score::updateOrCreate` per pendaftaran dengan `scored_by = auth id`.
2. `publishResult` hanya untuk event kompetisi; toggle `is_result_published` dan menolak event nonkompetisi.
3. `TicketController::show` memuat skor dengan kolom eksplisit tanpa `private_note` hanya bila kompetisi dan hasil sudah dipublikasikan.
4. `HasilController::index` memilih pendaftaran `confirmed` pada event kompetisi `is_result_published = true`, memuat skor tanpa `private_note`, dan menyusun papan peringkat hanya dari kolom `total` + identitas peserta.
5. `RekapEventExport` mengekspor pendaftaran `confirmed` dengan kolom nama, NPM/ID, email, kode tiket, status pendaftaran, kehadiran, waktu check-in, verifikasi, status karya, judul/URL karya, empat komponen skor, total, dan umpan balik peserta; `private_note` tidak diekspor.

### 5.7 Reset Password Peserta

`AkunController::resetPassword` memvalidasi `ResetPasswordRequest` (`npm` wajib ada), memeriksa target adalah `peserta` yang memiliki pendaftaran pada event milik penyelenggara, membuat password sementara acak, menyimpan hash, menandai `must_change_password = true`, mencatat audit `account.password_reset`, dan mengembalikan pesan berisi password sementara.

### 5.8 Transisi Status Event

```mermaid
stateDiagram-v2
    [*] --> draft
    draft --> published : terbitkan
    published --> draft : tarik ke draft
    published --> ongoing : buka check-in
    ongoing --> completed : selesaikan via edit event
    published --> cancelled : batalkan via edit event
    ongoing --> cancelled : batalkan via edit event
    completed --> [*]
    cancelled --> [*]
```

Catatan: `togglePublish` hanya mengizinkan `draft` ↔ `published`; `CheckinService::open` mengubah status menjadi `ongoing`; form edit event mengizinkan status `Event::STATUSES` untuk event yang sudah ada. Event `ongoing`/`completed`/`cancelled` tidak dapat dikembalikan ke `draft` melalui toggle publish.

## 6. Rancangan Antarmuka

### 6.1 Arah Design System

Tema **Kraft Editorial**: permukaan kertas kraft/paper, panel gelap `ink`, satu aksen `volt` untuk fokus utama, hard shadow offset tanpa blur, sudut tanpa radius, tipografi display Anton, body Plus Jakarta Sans, dan mono JetBrains Mono. Token di `resources/css/app.css`:

| Token | Nilai | Pemakaian |
| --- | --- | --- |
| `kraft` | `#C4A57B` | Latar halaman |
| `kraftdark` | `#A68459` | Aksen permukaan kraft gelap |
| `paper` | `#F7F5F0` | Kartu, panel konten, header |
| `ink` | `#141210` | Teks, border, panel gelap proyektor/timer |
| `volt` | `#DDF216` | Aksen utama, tombol primer, fokus, highlight |
| `shadow-hard` | `4px 4px 0 #141210` | Kartu utama |
| `shadow-hard-sm` | `2px 2px 0 #141210` | Tombol dan flash |
| `shadow-hard-lg` | `6px 6px 0 #141210` | Kartu auth, modal, kode proyektor |

Aturan: tanpa `rounded-*`, tanpa gradient/blur shadow, tanpa CDN (font via `@fontsource`), status selalu berteks, `bg-volt` hanya satu aksi utama per layar, danger hanya untuk aksi destruktif/error.

### 6.2 Layout dan Komponen

- Header sticky dengan wordmark `EVENT RuangCoding`, pill pengguna, badge peran, tombol keluar; tanpa sidebar.
- Kartu utama `bg-paper border-2 border-ink shadow-hard`, kartu auth dengan header `bg-ink text-paper`, tabel dibungkus `overflow-x-auto`, form dengan label mono uppercase, input `border-2 border-ink`, pesan error `text-rose-700`.
- Flash message `bg-volt` auto-dismiss 3 detik dengan tombol tutup berlabel; modal konfirmasi logout `role="dialog"`, `aria-modal="true"`.
- Mode proyektor memakai panel `bg-ink` dengan kode check-in besar `font-mono`, timer server, dan statistik peserta.
- Halaman error 403/404/500 memakai kartu paper dengan badge kode error dan CTA kembali ke beranda.

### 6.3 Inventaris Halaman

| # | Halaman | File Blade | Aktor | Isi Utama |
| ---: | --- | --- | --- | --- |
| 1 | Beranda | `landing.blade.php` | Publik | Hero, statistik, event unggulan, CTA masuk/daftar |
| 2 | Katalog event | `events/index.blade.php` | Publik | Filter `q`/kategori, kartu event, jumlah peserta |
| 3 | Detail event | `events/show.blade.php` | Publik/Peserta | Info event, pendaftaran, papan peringkat terpublikasi |
| 4 | Login | `auth/login.blade.php` | Guest | Identifier NPM/email + password |
| 5 | Registrasi peserta | `auth/register.blade.php` | Guest | Nama, email, password; ID Peserta dibuat otomatis |
| 6 | Ganti password | `auth/password-change.blade.php` | Auth | Password saat ini, password baru + konfirmasi |
| 7 | Dasbor penyelenggara | `penyelenggara/dashboard.blade.php` | Penyelenggara | Daftar event miliknya, statistik, CTA buat event |
| 8 | Buat event | `penyelenggara/event/create.blade.php` | Penyelenggara | Form event + opsi kompetisi |
| 9 | Edit event | `penyelenggara/event/edit.blade.php` | Penyelenggara | Form ubah event (slug/kode tetap) |
| 10 | Detail event penyelenggara | `penyelenggara/event/show.blade.php` | Penyelenggara | Statistik, kontrol publikasi, check-in, monitoring, export, daftar peserta |
| 11 | Proyektor check-in | `penyelenggara/checkin/projector.blade.php` | Penyelenggara | Kode `CHK-XXXXXX`, timer server, statistik, kontrol rotasi/perpanjang/tutup |
| 12 | Monitoring peserta | `penyelenggara/monitoring/index.blade.php` | Penyelenggara | Tabel peserta, kehadiran, verifikasi, karya, ZIP, aksi |
| 13 | Form penilaian | `penyelenggara/skor/form.blade.php` | Penyelenggara | Empat komponen skor, preview total, catatan privat, umpan balik |
| 14 | Dasbor peserta | `peserta/dashboard.blade.php` | Peserta | Tiket aktif, rekomendasi event, tautan hasil |
| 15 | Tiket digital | `peserta/tiket/show.blade.php` | Peserta | Kode tiket, status, check-in, form karya, hasil terpublikasi |
| 16 | Hasil peserta | `peserta/hasil/index.blade.php` | Peserta | Skor pribadi, umpan balik, papan peringkat tanpa catatan privat |
| 17 | Error 403 | `errors/403.blade.php` | Semua | Akses ditolak |
| 18 | Error 404 | `errors/404.blade.php` | Semua | Halaman tidak ditemukan |
| 19 | Error 500 | `errors/500.blade.php` | Semua | Gangguan server |

### 6.4 Responsif dan Aksesibilitas

- Breakpoint 375 px: header membungkus, grid satu kolom, tabel discroll horizontal (`overflow-x-auto`), tombol form penuh.
- Breakpoint 768 px (`sm`): kartu dasbor 2 kolom, label/tombol membesar.
- Breakpoint 1280 px (`lg`): container `max-w-7xl`, kartu 3–4 kolom, kode proyektor membesar.
- `lang="id"`, skip link `Lewati ke konten utama`, fokus keyboard terlihat (`outline 3px ink + ring volt`), status berteks, modal logout dapat ditutup `Escape`, tombol ikon memiliki `aria-label`.

## 7. Rancangan Keamanan

### 7.1 Lapisan Otorisasi

| Lapisan | Implementasi |
| --- | --- |
| Autentikasi | Session guard Laravel; `auth` pada rute terlindungi; `guest` pada login/registrasi |
| Peran | Middleware `role:penyelenggara` / `role:peserta` (`EnsureRole`) → 403 bila peran tidak sesuai |
| Kepemilikan event | `EventPolicy::view/update/delete/manage/publishResult/export` memeriksa `penyelenggara_id === user->id` |
| Kepemilikan pendaftaran | `EventRegistrationPolicy::view/manage/updateOwn` memeriksa event milik penyelenggara atau user pemilik pendaftaran |
| Karya & ZIP | `SubmissionPolicy::view/downloadZip/updateOwn`; hanya pemilik atau penyelenggara event terkait |
| Skor & catatan privat | `ScorePolicy::viewPrivate/manage/create`; data peserta memakai query kolom eksplisit tanpa `private_note` |
| Form Request | `authorize()` memeriksa peran; validasi input dan pesan Bahasa Indonesia |
| CSRF | Token aktif pada seluruh form web |

### 7.2 Rate Limit dan Sesi

| Aksi | Batas | Kunci | Respons |
| --- | --- | --- | --- |
| Login | 5 percobaan / 60 detik | `identifier|ip` (transliterasi lowercase) | Pesan throttle Bahasa Indonesia pada field identifier |
| Check-in | 5 percobaan / 60 detik | `checkin-code:user_id|ip` | Pesan tunggu sisa detik pada field `checkin_code` |

Sesi diregenerasi setelah login/registrasi, diinvalidasi dan token CSRF diregenerasi saat logout. Login dengan `must_change_password` diarahkan ke halaman ganti password sebelum mengakses rute lain (kecuali logout dan rute ganti password).

### 7.3 Privasi Data dan Berkas

- `scores.private_note` tidak dimuat di `TicketController::show`, `HasilController::index`, papan peringkat publik (`PublicEventController`), dashboard peserta, maupun `RekapEventExport`.
- ZIP disimpan di disk `local` (`storage/app/private/submissions/zip`) dengan nama acak 40 karakter; tidak ada akses langsung dari `public/`; unduhan hanya via `/peserta/zip/{submission}` ber-Policy dan nama unduhan memakai `zip_original_name`.
- Validasi file: `mimes:zip`, maksimal `10240` KB (10 MB). Pemeriksaan batas waktu dilakukan sebelum menyimpan file.
- URL karya hanya `http`/`https`; output Blade di-escape.

### 7.4 Header Keamanan

`SecurityHeaders` menetapkan:

- `Content-Security-Policy`: `default-src 'self'`; `script-src 'self' 'unsafe-inline' 'unsafe-eval'` (+ host Vite lokal saat environment `local`); `style-src 'self' 'unsafe-inline'` (+ Vite lokal); `img-src 'self' data: https:`; `font-src 'self' data:` (+ Vite lokal); `connect-src 'self'` (+ Vite lokal); `frame-ancestors 'self'`; `base-uri 'self'`; `form-action 'self'`.
- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Strict-Transport-Security: max-age=31536000; includeSubDomains` saat request HTTPS.

## 8. Rancangan Deployment

### 8.1 Lingkungan Lokal

- Situs dilayani Laravel Herd di `http://ruangcoding.test`.
- `.env` lokal: `APP_NAME="EventRuangCoding"`, `APP_ENV=local`, `APP_DEBUG=false`, `APP_URL=http://ruangcoding.test`, `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=en`, `APP_FAKER_LOCALE=id_ID`, koneksi MySQL/MariaDB database `ruang_ngoding`, `FILESYSTEM_DISK=local`.
- Data demo lokal dibuat dengan `php artisan db:seed --class=DemoLocalSeeder --force`; seeder menolak berjalan di `production`.
- Akun penyelenggara tambahan dibuat dengan `php artisan app:make-penyelenggara <email> "<nama>"` (password minimal 8 karakter).
- Aset dikembangkan dengan `npm run dev` atau dibangun dengan `npm run build`; `public/hot` tidak boleh diunggah.

### 8.2 Lingkungan Produksi (URL Sebelumnya)

URL deployment sebelumnya: <https://ruang-coding.infinityfreeapp.com/>. Versi EventRuangCoding **belum diklaim** telah diunggah ulang ke hosting tersebut; status final adalah perlu redeploy mengikuti checklist. Aplikasi terverifikasi lokal di `http://ruangcoding.test`.

Checklist ringkas shared hosting (InfinityFree):

1. Siapkan database MySQL dan kredensial dari panel hosting.
2. Pastikan PHP 8.3+ dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `zip`.
3. Dari lokal: `composer install --no-dev --optimize-autoloader`, `npm ci`, `npm run build`; pastikan `public/hot` tidak ikut terunggah.
4. Siapkan `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, `SESSION_DRIVER=database`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, `FILESYSTEM_DISK=local`, `LOG_LEVEL=error`) dan `APP_KEY` yang dibuat lokal.
5. Jalankan migrasi ke database hosting (`php artisan migrate --force` dengan `.env` terhubung), termasuk migrasi konversi domain event. Jangan menjalankan `DemoLocalSeeder` di produksi.
6. Buat akun penyelenggara dengan perintah Artisan saat terhubung ke database hosting.
7. Unggah proyek kecuali `node_modules`, `.git`, `storage/framework/views/*`, `bootstrap/cache/*.php`; arahkan document root ke `public/`.
8. Pastikan folder `storage/framework/{cache,sessions,views}`, `storage/logs`, dan `storage/app/private/submissions/zip` writable.
9. Aktifkan HTTPS dan cookie aman (`SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`).
10. Verifikasi alur: registrasi peserta, login penyelenggara, buat/terbitkan event, daftar, buka check-in, check-in, kirim karya + ZIP, nilai, publikasi hasil, export, halaman 403/404.

## 9. Keterlacakan ke Analisis Kebutuhan

| Kebutuhan | Modul / Implementasi | Bukti Rute / Berkas |
| --- | --- | --- |
| F-01 | Beranda publik, statistik, 3 event unggulan | `GET /`, `PublicEventController@home` |
| F-02 | Katalog + filter `q`/kategori | `GET /events`, `PublicEventController@index` |
| F-03 | Detail per slug + 404 + leaderboard | `GET /events/{event:slug}`, `PublicEventController@show` |
| F-04 | Registrasi publik + Artisan penyelenggara | `POST /register`, `RegisterRequest`, `MakePenyelenggara` |
| F-05 | Login NPM/email, logout | `GET|POST /login`, `POST /logout`, `LoginRequest` |
| F-06 | Wajib ganti password & form ganti password | `EnsurePasswordChanged`, `PasswordChangeController` |
| F-07 | Halaman error 403/404/500 | `resources/views/errors/` |
| F-08 | Dasbor penyelenggara | `GET /penyelenggara`, `DashboardController` |
| F-09 | Buat event + slug + kode | `POST /penyelenggara/event`, `EventRequest`, `EventController@store` |
| F-10 | Ubah/hapus event, slug/kode stabil | `PUT|DELETE /penyelenggara/event/{event}` |
| F-11 | Terbitkan/tarik event | `POST /penyelenggara/event/{event}/publish` |
| F-12 | Atur kompetisi & publikasi hasil | `POST /penyelenggara/event/{event}/publish-result`, `EventRequest` |
| F-13 | Daftar event + tiket unik | `POST /peserta/event/{event}/daftar`, `EventRegistrationService` |
| F-14 | Batal & daftar ulang | `DELETE /peserta/registrasi/{registration}/batal` |
| F-15 | Tiket + polling 12 detik | `GET /peserta/tiket/{registration}`, `GET .../status`, `resources/js/app.js` |
| F-16 | Buka check-in | `POST /penyelenggara/event/{event}/checkin/open`, `CheckinService@open` |
| F-17 | Proyektor check-in | `GET /penyelenggara/event/{event}/projector` |
| F-18 | Rotasi kode | `POST /penyelenggara/event/{event}/checkin/rotate` |
| F-19 | Perpanjang & tutup check-in | `POST .../checkin/extend`, `POST .../checkin/close` |
| F-20 | Check-in peserta server-side | `POST /peserta/tiket/{registration}/checkin`, `CheckinService@checkIn` |
| F-21 | Monitoring + polling status | `GET /penyelenggara/event/{event}/monitoring`, `GET .../status` |
| F-22 | Ubah status kehadiran | `PATCH /penyelenggara/registrasi/{registration}/kehadiran` |
| F-23 | Verifikasi tanpa ubah status | `POST /penyelenggara/registrasi/{registration}/verifikasi` |
| F-24 | Batalkan pendaftaran oleh penyelenggara | `DELETE /penyelenggara/registrasi/{registration}` |
| F-25 | Reset password peserta | `POST /penyelenggara/peserta/{user}/reset-password`, `AkunController` |
| F-26 | Kirim/perbarui karya + ZIP privat | `POST /peserta/karya/{registration}`, `SubmissionRequest`, `SubmissionService` |
| F-27 | Unduh ZIP ber-Policy | `GET /peserta/zip/{submission}`, `SubmissionPolicy::downloadZip` |
| F-28 | Form & simpan skor 25/35/20/20 | `GET|POST /penyelenggara/registrasi/{registration}/skor`, `ScoringService` |
| F-29 | Hasil terkunci & tanpa catatan privat | `HasilController`, `TicketController`; filter `is_result_published = true` dan kolom tanpa `private_note` |
| F-30 | Papan peringkat terpublikasi | `PublicEventController@show`, `HasilController` |
| F-31 | Export `.xlsx` tanpa `private_note` | `GET /penyelenggara/event/{event}/export.xlsx`, `RekapEventExport` |
| F-32 | Audit tindakan penting | `AuditLog`, `CheckinController`, `AkunController` |
| NF-01–NF-06 | Middleware, Policy, Form Request, header keamanan, privasi | `app/Http/Middleware`, `app/Policies`, `app/Http/Requests`, `SecurityHeaders` |
| NF-07–NF-08 | Eager loading, polling ringan, stack teknologi | `resources/js/app.js`, `composer.json`, `package.json`, `.env.example` |
| NF-09 | Responsif & aksesibilitas | `DESIGN.md`, `resources/css/app.css`, view Blade |
| NF-10 | Verifikasi otomatis | `tests/Feature/` (66 tes, 339 assertion), `php artisan route:list --json` (46 rute) |
| BR-01–BR-15 | Penegakan aturan bisnis | Service, Policy, validasi, dan query terfilter sesuai bagian 4–5 |

## 10. Penutup

Rancangan ini mencerminkan implementasi EventRuangCoding per 23 Desember 2026. Seluruh rute, tabel, modul, alur, dan aturan bisnis di atas dapat ditelusuri langsung ke source code (`routes/web.php`, `app/`, `database/migrations/2026_12_23_000001_convert_to_event_domain.php`, `resources/`, `tests/Feature/`). Verifikasi nyata: `php artisan test --compact` menghasilkan **66 tes lulus, 339 assertion**; `vendor/bin/pint --dirty --format agent` bersih; `npm run build` sukses; `php artisan route:list --json` mencatat **46 rute** (43 rute web aplikasi + 3 rute framework).
