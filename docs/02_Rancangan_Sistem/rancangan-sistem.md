# Rancangan Sistem — RUANG NGODING

| Atribut | Keterangan |
| --- | --- |
| Proyek | RUANG NGODING |
| Versi dokumen | `1.0` |
| Tanggal | 22 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`, `docs/02_Rancangan_Sistem/diagram-mermaid.md`, `DESIGN.md` |

## 1. Pendahuluan

### 1.1 Tujuan Dokumen

Dokumen ini menerjemahkan kebutuhan pada dokumen 01 menjadi rancangan teknis yang sesuai dengan source code: arsitektur, modul, basis data, rute, proses, antarmuka, keamanan, dan deployment. Rancangan menjadi acuan implementasi tahap 04 dan pengujian tahap 05.

### 1.2 Ruang Lingkup

| Aspek | Cakupan |
| --- | --- |
| Arsitektur | Monolitik modular, server-side rendering (Blade), tanpa API publik terpisah |
| Modul | Autentikasi & akses, kelas, sesi ujian, ujian & kehadiran, pengumpulan karya, penilaian & nilai, audit & error |
| Basis data | 7 tabel domain: `users` (diperluas), `kelas`, `exam_sessions`, `exam_attempts`, `submissions`, `grades`, `audit_logs`; ditambah tabel framework Laravel |
| Antarmuka | 19 halaman/state utama yang responsif; tidak memakai sidebar, navigasi melalui header |
| Keamanan | Sesi Laravel, middleware peran, Policy kepemilikan, Form Request, CSRF, rate limit, header keamanan, upload privat |
| Deployment | Lokal via Laravel Herd (`http://ruangcoding.test`); web publik di InfinityFree (`https://ruang-coding.infinityfreeapp.com/`) |

Tidak dirancang: API publik terpisah, aplikasi mobile, payment gateway, email transaksional, chat, dan antarmuka admin web.

### 1.3 Dokumen Terkait

- `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md` — kebutuhan F/NF/BR dan aktor.
- `docs/02_Rancangan_Sistem/diagram-mermaid.md` — delapan diagram Mermaid.
- `DESIGN.md` — token dan aturan desain.
- `docs/03_Desain_UI_UX/Wireframe/index.md` — daftar wireframe.

## 2. Arsitektur Sistem

### 2.1 Gaya Arsitektur

Aplikasi memakai **monolitik modular dengan server-side rendering**. Seluruh halaman dirender Blade di server dan berkomunikasi lewat HTTP form submit, dengan dua endpoint JSON ringan untuk polling status ujian. Alasan: domain bersifat transaksional dan terbatas, tidak membutuhkan SPA/API terpisah; Blade membantu mencegah XSS secara default; otorisasi dan waktu ditegakkan dekat dengan data; biaya operasional shared hosting tetap rendah. Alpine.js hanya dipakai untuk interaksi lokal (modal logout, preview nilai, dismiss flash) dan polling 12 detik di `resources/js/app.js`.

### 2.2 Diagram Arsitektur

```mermaid
flowchart LR
    B[Browser<br/>Blade + Alpine.js] --> R[Laravel Router<br/>routes/web.php]
    R --> W[Middleware Web<br/>CSRF, SecurityHeaders, EnsurePasswordChanged]
    W --> M[Middleware Auth / Role / Guest]
    M --> C[Controller<br/>Auth, Dosen, Mahasiswa]
    C --> FR[Form Request<br/>Validasi input]
    C --> P[Policy / Gate<br/>Kepemilikan & peran]
    C --> S[Service<br/>ExamTimerService, GradingService, ExamCodeService]
    C --> MD[Model Eloquent]
    S --> MD
    P --> MD
    MD --> DB[(MySQL / MariaDB<br/>ruang_ngoding)]
    MD --> FS[(Disk privat local<br/>submissions/zip)]
    C --> V[Blade View + Vite Assets<br/>Tailwind CSS 4, Alpine.js]
    V --> B
    C --> X[Export Excel<br/>maatwebsite/excel]
```

### 2.3 Komponen Utama

| Komponen | Lokasi | Tanggung jawab |
| --- | --- | --- |
| Routing | `routes/web.php`, `routes/console.php` | Mendefinisikan 40 rute web bernama dan rute perintah Artisan |
| Middleware peran | `app/Http/Middleware/EnsureRole.php` | Menolak akses lintas peran dengan 403; guest diarahkan ke login |
| Middleware keamanan | `SecurityHeaders.php`, `EnsurePasswordChanged.php` | Menambahkan header keamanan/CSP dan memaksa ganti password sementara |
| Autentikasi | `app/Http/Controllers/Auth/` + `app/Http/Requests/Auth/` | Login NPM/email, registrasi mahasiswa dengan Kode Kelas, logout, ganti password |
| Controller Dosen | `app/Http/Controllers/Dosen/` | Dasbor, kelas, sesi, monitoring, penilaian, akun mahasiswa, export |
| Controller Mahasiswa | `app/Http/Controllers/Mahasiswa/` | Dasbor/lobi, ujian, pengumpulan, unduh ZIP, nilai |
| Form Request | `app/Http/Requests/` | Validasi input dan aturan khusus (URL aman, ZIP, NPM unik, kode ujian) |
| Policy | `app/Policies/` | `KelasPolicy`, `ExamSessionPolicy`, `ExamAttemptPolicy`, `GradePolicy`, `SubmissionPolicy` |
| Service domain | `app/Services/` | `ExamTimerService` (mulai/kirim/extra), `GradingService` (bobot 45/20/20/15), `ExamCodeService` (kode acak) |
| Model | `app/Models/` | `User`, `Kelas`, `ExamSession`, `ExamAttempt`, `Submission`, `Grade`, `AuditLog` |
| Export | `app/Exports/RekapKelasExport.php` | Rekap nilai `.xlsx` per sesi |
| Perintah Artisan | `app/Console/Commands/MakeDosen.php` | Membuat akun dosen tanpa rute publik |
| Aset & tampilan | `resources/css/app.css`, `resources/js/app.js`, `resources/views/` | Token desain, build Vite, layout, komponen UI |

### 2.4 Alur Request

Contoh `GET /dosen/sesi/{session}/monitoring`:

1. Browser mengirim request melewati middleware global `web` (session, CSRF cookie) lalu `SecurityHeaders` dan `EnsurePasswordChanged`.
2. Router mencocokkan rute `dosen.monitoring.index` dan menjalankan middleware `auth` lalu `role:dosen`.
3. `Dosen\MonitoringController@index` memanggil `Gate::authorize('manage', $session)` yang dipetakan ke `ExamSessionPolicy@manage`.
4. Controller memuat relasi `kelas`, `attempts.user`, `attempts.submission`, `attempts.grade` secara eager lalu merender `dosen.monitoring.index`.
5. Blade memakai layout `layouts.app`, Vite manifest `public/build/manifest.json`, dan mengembalikan HTML; middleware menambahkan header keamanan.
6. Jika Policy menolak, terjadi `403` dan dirender `resources/views/errors/403.blade.php` dengan layout yang sama.

### 2.5 Lingkungan Runtime

| Komponen | Nilai aktual |
| --- | --- |
| PHP | 8.4.29 (kube `composer.json` mensyaratkan `^8.3`) |
| Framework | Laravel 13.48.0 |
| Basis data aplikasi | MySQL/MariaDB `10.4.32-MariaDB` lewat Herd, database `ruang_ngoding` |
| Basis data test | SQLite in-memory (lihat `phpunit.xml`) |
| Build aset | Node.js v26.12.1, npm 11.20.0, Vite 8.4.4, Tailwind CSS 4 |
| Formatter & test | Laravel Pint, PHPUnit 12.5.50 |
| Lokal | Laravel Herd, URL `http://ruangcoding.test` |
| Zona waktu / locale | `Asia/Jakarta`, `id`, fallback `en` |

## 3. Rancangan Modul

### 3.1 Peta Modul

| Modul | Fitur utama | Kebutuhan |
| --- | --- | --- |
| Autentikasi & Akses | Beranda, registrasi, login, logout, ganti password, pembatasan peran | F-01–F-06, F-31 |
| Kelas | Dasbor dosen, CRUD kelas, statistik, publikasi nilai | F-07–F-11, F-27 |
| Akun Mahasiswa | Reset password sementara, hapus akun mahasiswa | F-12, F-13 |
| Sesi Ujian | Buka sesi, mode proyektor, rotasi kode, perpanjangan, tutup, pantau | F-14–F-17 |
| Ujian & Kehadiran | Lobby, mulai dengan kode, timer server, kehadiran, verifikasi, extra time | F-18–F-21 |
| Pengumpulan | Tautan karya, ZIP privat, unduh ZIP | F-22–F-24 |
| Penilaian & Nilai | Form rubrik, hitung total, simpan nilai, publikasi, tampilan nilai mahasiswa | F-25–F-29 |
| Audit & Administrasi Teknis | Audit log, halaman error, pembuatan dosen via Artisan | F-30–F-32 |

### 3.2 Matriks Hak Akses

| Aksi | Pengunjung Publik | Dosen | Mahasiswa |
| --- | :---: | :---: | :---: |
| Lihat beranda, login, registrasi | ✓ | — (dialihkan) | — (dialihkan) |
| Registrasi mahasiswa | ✓ | — | — |
| Logout / ganti password | — | ✓ | ✓ |
| Lihat dasbor kelas | — | ✓ (miliknya) | — |
| Buat kelas | — | ✓ | — |
| Lihat / ubah / hapus kelas | — | ✓ (pemilik) | — |
| Buka / proyektor / kelola sesi | — | ✓ (pemilik kelas) | — |
| Pantau, ubah kehadiran, verifikasi, extra time | — | ✓ (pemilik kelas) | — |
| Reset / hapus akun mahasiswa | — | ✓ (mahasiswa kelasnya) | — |
| Lihat sesi & mulai ujian | — | — | ✓ (kelasnya) |
| Kirim karya & unggah ZIP | — | — | ✓ (attempt sendiri, sesi open, waktu tersisa) |
| Unduh ZIP | — | ✓ (kelasnya) | ✓ (miliknya) |
| Nilai attempt | — | ✓ (pemilik kelas) | — |
| Publikasi nilai kelas | — | ✓ (pemilik kelas) | — |
| Lihat nilai | — | — | ✓ (kelasnya, setelah publikasi) |
| Export Excel | — | ✓ (pemilik kelas) | — |

### 3.3 Rancangan Rute dan Middleware

Semua rute berada di `routes/web.php` (40 rute). Rute tulis menggunakan `POST`/`PUT`/`PATCH`/`DELETE` dengan CSRF middleware `web`; otorisasi tambahan ada di Policy.

| Method | Path | Nama | Controller / Closure | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/` | `home` | Closure `view('landing')` | `web` |
| GET | `/login` | `login` | `Auth\LoginController@show` | `web`, `guest` |
| POST | `/login` | `login.store` | `Auth\LoginController@store` | `web`, `guest` |
| GET | `/register` | `register` | `Auth\RegisterController@show` | `web`, `guest` |
| POST | `/register` | `register.store` | `Auth\RegisterController@store` | `web`, `guest` |
| POST | `/logout` | `logout` | `Auth\LoginController@destroy` | `web`, `auth` |
| GET | `/dashboard` | `dashboard` | Closure redirect sesuai peran | `web`, `auth` |
| GET | `/password/ganti` | `password.change` | `Auth\PasswordChangeController@show` | `web`, `auth` |
| POST | `/password/ganti` | `password.change.store` | `Auth\PasswordChangeController@store` | `web`, `auth` |
| GET | `/mahasiswa/zip/{submission}` | `mahasiswa.zip.download` | `Mahasiswa\PengumpulanController@downloadZip` | `web`, `auth` |
| GET | `/dosen` | `dosen.dashboard` | `Dosen\DashboardController@index` | `web`, `auth`, `role:dosen` |
| GET | `/dosen/kelas/create` | `dosen.kelas.create` | `Dosen\KelasController@create` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/kelas` | `dosen.kelas.store` | `Dosen\KelasController@store` | `web`, `auth`, `role:dosen` |
| GET | `/dosen/kelas/{kelas}` | `dosen.kelas.show` | `Dosen\KelasController@show` | `web`, `auth`, `role:dosen` |
| GET | `/dosen/kelas/{kelas}/edit` | `dosen.kelas.edit` | `Dosen\KelasController@edit` | `web`, `auth`, `role:dosen` |
| PUT | `/dosen/kelas/{kelas}` | `dosen.kelas.update` | `Dosen\KelasController@update` | `web`, `auth`, `role:dosen` |
| DELETE | `/dosen/kelas/{kelas}` | `dosen.kelas.destroy` | `Dosen\KelasController@destroy` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/kelas/{kelas}/publish` | `dosen.kelas.publish` | `Dosen\KelasController@publish` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/kelas/{kelas}/sesi` | `dosen.sesi.open` | `Dosen\SessionController@open` | `web`, `auth`, `role:dosen` |
| GET | `/dosen/sesi/{session}/projector` | `dosen.sesi.projector` | `Dosen\SessionController@projector` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/sesi/{session}/rotate` | `dosen.sesi.rotate` | `Dosen\SessionController@rotate` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/sesi/{session}/extend` | `dosen.sesi.extend` | `Dosen\SessionController@extend` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/sesi/{session}/close` | `dosen.sesi.close` | `Dosen\SessionController@close` | `web`, `auth`, `role:dosen` |
| GET | `/dosen/sesi/{session}/status` | `dosen.sesi.status` | `Dosen\MonitoringController@status` | `web`, `auth`, `role:dosen` |
| GET | `/dosen/sesi/{session}/monitoring` | `dosen.monitoring.index` | `Dosen\MonitoringController@index` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/sesi/{session}/extra-time` | `dosen.monitoring.extra-class` | `Dosen\MonitoringController@extraTimeClass` | `web`, `auth`, `role:dosen` |
| PATCH | `/dosen/attempt/{attempt}/attendance` | `dosen.attempt.attendance` | `Dosen\MonitoringController@setAttendance` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/attempt/{attempt}/verify` | `dosen.attempt.verify` | `Dosen\MonitoringController@verify` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/attempt/{attempt}/extra-time` | `dosen.attempt.extra` | `Dosen\MonitoringController@extraTime` | `web`, `auth`, `role:dosen` |
| GET | `/dosen/attempt/{attempt}/nilai` | `dosen.nilai.create` | `Dosen\NilaiController@create` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/attempt/{attempt}/nilai` | `dosen.nilai.store` | `Dosen\NilaiController@store` | `web`, `auth`, `role:dosen` |
| POST | `/dosen/mahasiswa/{user}/reset-password` | `dosen.akun.reset` | `Dosen\AkunController@resetPassword` | `web`, `auth`, `role:dosen` |
| DELETE | `/dosen/mahasiswa/{user}` | `dosen.akun.destroy` | `Dosen\AkunController@destroy` | `web`, `auth`, `role:dosen` |
| GET | `/dosen/sesi/{session}/export.xlsx` | `dosen.export.xlsx` | `Dosen\ExportController@export` | `web`, `auth`, `role:dosen` |
| GET | `/mahasiswa` | `mahasiswa.dashboard` | `Mahasiswa\DashboardController@index` | `web`, `auth`, `role:mahasiswa` |
| GET | `/mahasiswa/ujian/{session}` | `mahasiswa.ujian.show` | `Mahasiswa\UjianController@show` | `web`, `auth`, `role:mahasiswa` |
| POST | `/mahasiswa/ujian/{session}/start` | `mahasiswa.ujian.start` | `Mahasiswa\UjianController@start` | `web`, `auth`, `role:mahasiswa` |
| GET | `/mahasiswa/ujian/{session}/status` | `mahasiswa.ujian.status` | `Mahasiswa\UjianController@status` | `web`, `auth`, `role:mahasiswa` |
| POST | `/mahasiswa/pengumpulan/{attempt}` | `mahasiswa.pengumpulan.store` | `Mahasiswa\PengumpulanController@store` | `web`, `auth`, `role:mahasiswa` |
| GET | `/mahasiswa/nilai` | `mahasiswa.nilai.index` | `Mahasiswa\NilaiController@index` | `web`, `auth`, `role:mahasiswa` |

Catatan: route `mahasiswa.zip.download` sengaja berada di grup `auth` tanpa `role:mahasiswa` karena Policy mengizinkan pemilik (mahasiswa) atau dosen pengampu; peran lain ditolak 403. Rute `dashboard` juga dipakai sebagai target redirect setelah login.

### 3.4 Navigasi per Peran

| Peran | Navigasi / aksi | Halaman tujuan |
| --- | --- | --- |
| Pengunjung Publik | `Masuk`, `Daftar Mahasiswa`, `Masuk ke Portal`, `Daftar Akun Baru` | `login`, `register`, `home` |
| Dosen | Header: nama + badge DOSEN + `Keluar`; dasbor: `+ Buat Kelas Baru`, kartu kelas | `dosen.dashboard`, `dosen.kelas.create`, `dosen.kelas.show` |
| Dosen di detail kelas | `Ubah Kelas`, `Publikasikan Nilai Kelas`/`Tarik Publikasi Nilai`, `Hapus Kelas`, `Mode Proyektor`, `Pantau Ujian`, `Tutup Ujian`, `Buka Ujian Sekarang`, `Pantau`, `Export Excel` | `dosen.kelas.edit`, `dosen.kelas.publish`, `dosen.kelas.destroy`, `dosen.sesi.projector`, `dosen.monitoring.index`, `dosen.sesi.close`, `dosen.sesi.open`, `dosen.export.xlsx` |
| Dosen di monitoring | `Export Excel (.xlsx)`, `+ Menit Semua`, aksi `Nilai`/`Edit Nilai`, tautan `Live`, `Repo`, `ZIP` | `dosen.nilai.create`, `mahasiswa.zip.download` |
| Mahasiswa | Header: nama + badge MHS + `Keluar`; ruang ujian: `Ruang Ujian`, `Daftar Nilai`; dasbor kosong: `Refresh Status`, `Lihat Daftar Nilai Kelas` | `mahasiswa.ujian.show`, `mahasiswa.nilai.index`, `mahasiswa.dashboard` |
| Semua (error) | `Kembali ke Beranda` | `home` |

Tidak ada sidebar; navigasi utama memakai header sticky dan aksi di dalam halaman sesuai domain.

## 4. Rancangan Basis Data

### 4.1 Prinsip Perancangan

- Tabel domain dinamai sesuai migrasi yang sudah ada: `users` diperluas, `kelas` (tetap Bahasa Indonesia), `exam_sessions`, `exam_attempts`, `submissions`, `grades`, `audit_logs`. Nama tabel singular `kelas` dipertahankan agar tidak merusak source code yang sudah dibuat; tabel lainnya plural snake_case.
- Foreign key memakai constraint dengan `cascadeOnDelete()` untuk data anak yang bergantung pada kelas/sesi/attempt, dan `nullOnDelete()` untuk `users.kelas_id` serta `audit_logs.actor_id` agar riwayat tidak hilang.
- Kunci bisnis unik: `users.email`, `users.npm`, `kelas.class_code`, pasangan `(exam_session_id, user_id)` pada attempts, `exam_attempt_id` pada submissions dan grades.
- Status disimpan sebagai string tervalidasi (bukan angka magis) dan nilai enum/label dipetakan di model atau Form Request.
- Index ditambahkan pada kolom filter: `(dosen_id, name)` kelas, `(kelas_id, status)` sessions, `(user_id, attendance_status)` attempts, `(auditable_type, auditable_id)` audit logs.

### 4.2 Relasi Antar Entitas

```mermaid
erDiagram
    USERS ||--o{ KELAS : "mengampu (dosen_id)"
    USERS ||--o{ USERS : "anggota kelas (kelas_id)"
    KELAS ||--o{ USERS : "memiliki mahasiswa"
    KELAS ||--o{ EXAM_SESSIONS : "memiliki sesi"
    EXAM_SESSIONS ||--o{ EXAM_ATTEMPTS : "mencatat attempt"
    USERS ||--o{ EXAM_ATTEMPTS : "mengerjakan"
    EXAM_ATTEMPTS ||--o| SUBMISSIONS : "memiliki kiriman"
    EXAM_ATTEMPTS ||--o| GRADES : "dinilai"
    USERS ||--o{ GRADES : "menilai (graded_by)"
    USERS ||--o{ AUDIT_LOGS : "melakukan (actor_id)"

    USERS {
        bigint id PK
        string name
        string email UK "nullable"
        string npm UK "nullable"
        string role "dosen|mahasiswa"
        bigint kelas_id FK "nullable"
        string password
        boolean must_change_password
    }
    KELAS {
        bigint id PK
        bigint dosen_id FK
        string name
        string subject
        string class_code UK
        boolean is_published
    }
    EXAM_SESSIONS {
        bigint id PK
        bigint kelas_id FK
        string exam_code
        int duration_minutes
        string status "draft|open|closed"
        timestamp opened_at
        timestamp ends_at
        int late_threshold_minutes
    }
    EXAM_ATTEMPTS {
        bigint id PK
        bigint exam_session_id FK
        bigint user_id FK
        timestamp started_at
        string attendance_status
        timestamp attendance_verified_at
        int extra_minutes
    }
    SUBMISSIONS {
        bigint id PK
        bigint exam_attempt_id FK "UK"
        string title
        string live_url
        string repo_url
        string zip_path "nullable"
        string zip_original_name "nullable"
        int zip_size "nullable"
        timestamp submitted_at
    }
    GRADES {
        bigint id PK
        bigint exam_attempt_id FK "UK"
        int fungsi
        int kode
        int uiux
        int kreatif
        decimal total
        text dosen_note "privat"
        text student_comment "nullable"
        bigint graded_by FK
    }
    AUDIT_LOGS {
        bigint id PK
        bigint actor_id FK "nullable"
        string action
        string auditable_type "nullable"
        bigint auditable_id "nullable"
        json meta "nullable"
    }
```

Catatan: relasi `USERS ||--o{ USERS` pada diagram di atas mewakili `kelas_id` (mahasiswa menunjuk kelas, kelas menunjuk dosen); untuk kejelasan penuh lihat cardinality di bagian 4.4. Diagram kelas UML ada di dokumen diagram.

### 4.3 Spesifikasi Tabel

#### `users` (bawaan Laravel + migrasi `2026_12_18_092630_add_exam_fields_to_users_table`)

| Kolom | Tipe | Null | Default | Constraint |
| --- | --- | :---: | --- | --- |
| `id` | bigint unsigned | tidak | auto | PK |
| `name` | varchar(255) | tidak | — | — |
| `email` | varchar(255) | ya | null | unique (diubah nullable) |
| `npm` | varchar(30) | ya | null | unique |
| `role` | varchar(20) | tidak | `mahasiswa` | nilai aplikasi: `dosen`, `mahasiswa` |
| `kelas_id` | bigint unsigned | ya | null | FK `kelas.id`, `nullOnDelete` |
| `email_verified_at` | timestamp | ya | null | — |
| `password` | varchar(255) | tidak | — | hash |
| `must_change_password` | boolean | tidak | false | — |
| `remember_token` | varchar(100) | ya | null | — |
| `created_at`, `updated_at` | timestamp | ya | null | — |

Index tambahan: unique `email`, unique `npm`, index FK `kelas_id` (dibuat oleh `foreignId`).

#### `kelas` (migrasi `2026_12_18_092629_create_kelas_table`)

| Kolom | Tipe | Null | Default | Constraint |
| --- | --- | :---: | --- | --- |
| `id` | bigint unsigned | tidak | auto | PK |
| `dosen_id` | bigint unsigned | tidak | — | FK `users.id`, `cascadeOnDelete` |
| `name` | varchar(100) | tidak | — | — |
| `subject` | varchar(150) | tidak | — | — |
| `class_code` | varchar(16) | tidak | — | unique |
| `is_published` | boolean | tidak | false | — |
| `created_at`, `updated_at` | timestamp | ya | null | — |

Index: `(dosen_id, name)`. Alasan `cascadeOnDelete` dosen: kelas tidak bermakna tanpa dosen pengampu; penghapusan dosen (jarang, via DB/Artisan) akan menghapus kelas beserta turunannya.

#### `exam_sessions` (migrasi `2026_12_18_092631_create_exam_sessions_table`)

| Kolom | Tipe | Null | Default | Constraint |
| --- | --- | :---: | --- | --- |
| `id` | bigint unsigned | tidak | auto | PK |
| `kelas_id` | bigint unsigned | tidak | — | FK `kelas.id`, `cascadeOnDelete` |
| `exam_code` | varchar(16) | tidak | — | format `UAS-XXXXXX` (dibuat aplikasi) |
| `duration_minutes` | smallint unsigned | tidak | — | 1–1440 |
| `status` | varchar(20) | tidak | `draft` | `draft` / `open` / `closed` |
| `opened_at` | timestamp | ya | null | — |
| `ends_at` | timestamp | ya | null | — |
| `late_threshold_minutes` | tinyint unsigned | tidak | 10 | — |
| `created_at`, `updated_at` | timestamp | ya | null | — |

Index: `(kelas_id, status)`. Aturan satu sesi open per kelas ditegakkan di `SessionController::open` (tidak memakai partial unique index karena portabilitas SQLite/MySQL).

#### `exam_attempts` (migrasi `2026_12_18_092632_create_exam_attempts_table`)

| Kolom | Tipe | Null | Default | Constraint |
| --- | --- | :---: | --- | --- |
| `id` | bigint unsigned | tidak | auto | PK |
| `exam_session_id` | bigint unsigned | tidak | — | FK `exam_sessions.id`, `cascadeOnDelete` |
| `user_id` | bigint unsigned | tidak | — | FK `users.id`, `cascadeOnDelete` |
| `started_at` | timestamp | ya | null | — |
| `attendance_status` | varchar(30) | tidak | `belum_mulai` | `belum_mulai`, `hadir`, `terlambat`, `tidak_hadir`, `izin_sakit` |
| `attendance_verified_at` | timestamp | ya | null | — |
| `extra_minutes` | smallint unsigned | tidak | 0 | 0–track |
| `created_at`, `updated_at` | timestamp | ya | null | — |

Constraint: unique `(exam_session_id, user_id)`; index `(user_id, attendance_status)`.

#### `submissions` (migrasi `2026_12_18_092633_create_submissions_table`)

| Kolom | Tipe | Null | Default | Constraint |
| --- | --- | :---: | --- | --- |
| `id` | bigint unsigned | tidak | auto | PK |
| `exam_attempt_id` | bigint unsigned | tidak | — | FK `exam_attempts.id`, `cascadeOnDelete`, unique |
| `title` | varchar(150) | tidak | — | — |
| `live_url` | varchar(500) | tidak | — | `http`/`https` |
| `repo_url` | varchar(500) | tidak | — | `http`/`https` |
| `zip_path` | varchar(255) | ya | null | path disk privat |
| `zip_original_name` | varchar(255) | ya | null | — |
| `zip_size` | int unsigned | ya | null | byte, maks 10 MB divalidasi aplikasi |
| `submitted_at` | timestamp | tidak | — | — |
| `created_at`, `updated_at` | timestamp | ya | null | — |

#### `grades` (migrasi `2026_12_18_092634_create_grades_table`)

| Kolom | Tipe | Null | Default | Constraint |
| --- | --- | :---: | --- | --- |
| `id` | bigint unsigned | tidak | auto | PK |
| `exam_attempt_id` | bigint unsigned | tidak | — | FK `exam_attempts.id`, `cascadeOnDelete`, unique |
| `fungsi` | tinyint unsigned | tidak | — | 0–100 (validasi) |
| `kode` | tinyint unsigned | tidak | — | 0–100 (validasi) |
| `uiux` | tinyint unsigned | tidak | — | 0–100 (validasi) |
| `kreatif` | tinyint unsigned | tidak | — | 0–100 (validasi) |
| `total` | decimal(5,2) | tidak | — | hasil hitung server |
| `dosen_note` | text | ya | null | privat |
| `student_comment` | text | ya | null | tampil ke mahasiswa |
| `graded_by` | bigint unsigned | tidak | — | FK `users.id`, `cascadeOnDelete` |
| `created_at`, `updated_at` | timestamp | ya | null | — |

#### `audit_logs` (migrasi `2026_12_18_092635_create_audit_logs_table`)

| Kolom | Tipe | Null | Default | Constraint |
| --- | --- | :---: | --- | --- |
| `id` | bigint unsigned | tidak | auto | PK |
| `actor_id` | bigint unsigned | ya | null | FK `users.id`, `nullOnDelete` |
| `action` | varchar(100) | tidak | — | — |
| `auditable_type` | varchar(150) | ya | null | — |
| `auditable_id` | bigint unsigned | ya | null | — |
| `meta` | json | ya | null | — |
| `created_at`, `updated_at` | timestamp | ya | null | — |

Index: `(auditable_type, auditable_id)`.

Tabel framework yang ikut migrasi tetapi bukan tabel domain: `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `sessions`, `password_reset_tokens`, `migrations`.

### 4.4 Kardinalitas Relasi

| Relasi | Kardinalitas | Penjelasan |
| --- | --- | --- |
| User (dosen) → Kelas | 1 : N | `kelas.dosen_id`; satu dosen mengampu banyak kelas, satu kelas satu dosen |
| Kelas → User (mahasiswa) | 1 : N | `users.kelas_id`; satu kelas banyak mahasiswa, satu mahasiswa terdaftar pada satu kelas |
| Kelas → ExamSession | 1 : N | satu kelas memiliki riwayat banyak sesi ujian; hanya satu yang boleh `open` |
| ExamSession → ExamAttempt | 1 : N | satu sesi banyak attempt; setiap mahasiswa maksimal satu attempt per sesi |
| User (mahasiswa) → ExamAttempt | 1 : N | satu mahasiswa memiliki attempt di banyak sesi |
| ExamAttempt → Submission | 1 : 0..1 | `exam_attempt_id` unik; attempt punya paling banyak satu kiriman yang dapat diperbarui |
| ExamAttempt → Grade | 1 : 0..1 | `exam_attempt_id` unik; attempt punya paling banyak satu nilai |
| User (dosen) → Grade | 1 : N | `grades.graded_by`; satu dosen menilai banyak attempt |
| User → AuditLog | 1 : N | `audit_logs.actor_id`; aktor dapat terhapus (`nullOnDelete`), log tetap ada |

### 4.5 Enum dan Nilai Status

| Domain | Nilai | Label / Arti | Transisi yang diizinkan |
| --- | --- | --- | --- |
| `users.role` | `dosen` | Dosen | Dibuat via Artisan/seeder; tidak dapat diubah dari form |
| `users.role` | `mahasiswa` | Mahasiswa | Dibuat via register publik; tidak dapat diubah dari form |
| `exam_sessions.status` | `draft` | Draf (default DB; alur UI langsung membuat `open`) | Tidak dipakai di UI saat ini |
| `exam_sessions.status` | `open` | Sesi ujian dibuka | `open` → `closed` melalui **Tutup Ujian**; rotasi/perpanjangan hanya saat `open` |
| `exam_sessions.status` | `closed` | Sesi ujian ditutup | Final; tidak ada rute untuk membuka kembali sesi yang sudah ditutup |
| `exam_attempts.attendance_status` | `belum_mulai` | Belum Mulai | `belum_mulai` → `hadir`/`terlambat` saat mulai; dosen dapat mengubah eksplisit ke `hadir`, `terlambat`, `tidak_hadir`, `izin_sakit` |
| `exam_attempts.attendance_status` | `hadir` | Hadir | Diubah dosen ke status eksplisit lain |
| `exam_attempts.attendance_status` | `terlambat` | Terlambat | Diubah dosen ke status eksplisit lain |
| `exam_attempts.attendance_status` | `tidak_hadir` | Tidak Hadir | Diubah dosen ke status eksplisit lain |
| `exam_attempts.attendance_status` | `izin_sakit` | Izin/Sakit | Diubah dosen ke status eksplisit lain |
| `kelas.is_published` | `false` / `true` | Nilai belum / sudah dipublikasikan | Dosen dapat menyalakan dan menarik kembali kapan saja |

## 5. Rancangan Proses

### 5.1 Alur Autentikasi dan Pengalihan Dasbor

1. Guest mengakses `/login` atau `/register`; jika sudah login, middleware `guest` mengalihkan ke `/dashboard`.
2. Login: `LoginRequest` memvalidasi `identifier` dan `password`, mengecek RateLimiter (5 percobaan/60 detik), menentukan field `email` atau `npm` berdasarkan format email, lalu `Auth::login` dan `session()->regenerate()`.
3. Jika `must_change_password=true`, redirect ke `password.change`; middleware `EnsurePasswordChanged` menahan halaman lain sampai password diganti.
4. `/dashboard` mengarahkan dosen ke `/dosen` dan mahasiswa ke `/mahasiswa`.
5. Logout: `auth()->logout()`, `session()->invalidate()`, `session()->regenerateToken()`, redirect ke login dengan `auth` middleware dan konfirmasi Alpine.

Kegagalan: kredensial salah → error validasi `identifier`; terlalu banyak percobaan → `trans('auth.throttle')`; guest ke area terproteksi → redirect `login`; peran salah → 403.

### 5.2 Alur Transaksi Inti (Mulai Ujian → Pengumpulan)

1. Mahasiswa membuka `/mahasiswa`; jika kelas punya sesi (prioritas `open` terbaru, lalu sesi terbaru), diarahkan ke `/mahasiswa/ujian/{session}`.
2. `UjianController@show` memeriksa `ExamSessionPolicy@view` (kelas sama), memuat attempt milik pengguna, dan menampilkan state lobi/aktif/terkunci.
3. `POST /mahasiswa/ujian/{session}/start`: `StartExamRequest` memeriksa role, format `exam_code`, dan RateLimiter 5 percobaan/60 detik. `ExamTimerService::start` memeriksa sesi open, `hash_equals` kode, dan sisa waktu > 0. Dalam transaksi, attempt `firstOrCreate` lalu diisi `started_at` dan status `hadir`/`terlambat` (idempoten bila sudah mulai).
4. Halaman aktif menampilkan timer dari `remainingSecondsFor($attempt)` dan form pengumpulan.
5. `POST /mahasiswa/pengumpulan/{attempt}`: `SubmissionRequest` memvalidasi judul, URL `http`/`https`, ZIP `.zip` maks 10 MB; Policy `updateOwn` memeriksa pemilik dan sesi open; controller mengecek ulang `started_at`, sesi open, dan sisa waktu > 0 sebelum menyimpan file. File disimpan privat dengan nama acak. `ExamTimerService::submit` melakukan `updateOrCreate` submission di transaksi.
6. Kegagalan: kode salah/sesi tutup/waktu habis → 422 dengan pesan; URL tidak aman/file salah → error validasi; attempt milik orang lain → 403.

### 5.3 Alur Pengelolaan dan Verifikasi Dosen

1. Dosen membuat kelas (`KelasController@store`): `dosen_id` diambil dari auth, kode kelas dari `ExamCodeService::classesCode()` (format `KLS-XXXXXX`).
2. Dosen membuka sesi (`SessionController@open`): Policy `update` kelas, cek tidak ada sesi open, buat `exam_sessions` + AuditLog `session.open`, redirect ke mode proyektor.
3. Dosen memantau (`MonitoringController@index`) dan memberi extra time per attempt/kelas; mengubah kehadiran lewat `setAttendance`; verifikasi lewat `verify`; setiap aksi memeriksa Policy `manage` dan mencatat status.
4. Dosen menilai (`NilaiController@store`): Policy `manage` attempt, `GradeRequest` 0–100, `GradingService::calculate`, `Grade::updateOrCreate`, flash total.
5. Dosen memublikasikan nilai (`KelasController@publish`) untuk membuka tampilan nilai mahasiswa; export Excel memakai `RekapKelasExport`.
6. Kegagalan: dosen bukan pemilik → 403; sesi ganda → error `session`; nilai di luar rentang → error validasi; export/unduh milik orang lain → 403.

### 5.4 Transisi Status Sesi dan Attempt

| Status awal | Aksi | Status akhir | Aktor | Syarat |
| --- | --- | --- | --- | --- |
| (baru) | Buka Ujian Sekarang | `exam_sessions.status=open` | Dosen pemilik | Tidak ada sesi open di kelas; durasi 1–1440 |
| `open` | Ganti Kode Ujian | `open` (kode berubah) | Dosen pemilik | Sesi masih open |
| `open` | +15 Menit / perpanjangan | `open` (`duration_minutes`, `ends_at` bertambah) | Dosen pemilik | Sesi masih open |
| `open` | Tutup Ujian | `closed` | Dosen pemilik | — |
| `closed` | Mulai ujian / kirim karya | Ditolak 422 | Mahasiswa | Sesi tidak open |
| (belum ada attempt) | Mulai dengan kode benar | Attempt baru `hadir` atau `terlambat` | Mahasiswa kelas | Sesi open, kode cocok, sisa waktu > 0 |
| Attempt ada tanpa `started_at` | Mulai dengan kode benar | `started_at` terisi; extra time dipertahankan | Mahasiswa kelas | Sesi open, kode cocok, sisa waktu efektif > 0 |
| `belum_mulai`/`hadir`/`terlambat`/`tidak_hadir`/`izin_sakit` | Dosen menyimpan status | Status sesuai pilihan | Dosen pemilik | Status termasuk daftar valid |
| `belum_mulai`/status lain | Verifikasi | Status tidak berubah; `attendance_verified_at` diisi/dikosongkan | Dosen pemilik | Attempt ada |
| `open` | Waktu habis / sesi ditutup | Form pengumpulan terkunci | Sistem | `remainingSecondsFor <= 0` atau status bukan open |

### 5.5 Transisi Nilai dan Publikasi

| Status awal | Aksi | Status akhir | Aktor | Syarat |
| --- | --- | --- | --- | --- |
| Belum ada Grade | Simpan Nilai | Grade dibuat, `graded_by` = dosen | Dosen pemilik | Empat aspek valid 0–100 |
| Grade ada | Simpan Nilai | Grade diperbarui (tetap satu baris) | Dosen pemilik | Empat aspek valid 0–100 |
| `kelas.is_published=false` | Publikasikan Nilai Kelas | `true` | Dosen pemilik | — |
| `kelas.is_published=true` | Tarik Publikasi Nilai | `false` | Dosen pemilik | — |

### 5.6 Penegakan Aturan Bisnis

| BR | Aturan | Ditegakkan di | Konsekuensi jika dilanggar |
| --- | --- | --- | --- |
| BR-01 | Satu NPM satu akun | Unique index `users.npm`; `RegisterRequest` rule `unique` | Error validasi `npm` |
| BR-02 | Register publik hanya mahasiswa; role tidak mass-assignable | `User::$fillable` (tanpa `role`), `RegisterRequest::registerUser` forceFill, `MakeDosen` | Role tetap `mahasiswa`; akun dosen tidak bisa dibuat via form |
| BR-03 | Kode Kelas valid & unik | `RegisterRequest::withValidator`; unique index `kelas.class_code` | Error `Kode kelas tidak ditemukan.` |
| BR-04 | Kode Kelas tidak berubah saat edit | `KelasController::update` hanya `name`, `subject` | Kode lama tetap |
| BR-05 | Satu sesi open per kelas | `SessionController::open` cek `where('status','open')->exists()` | Error `session`; sesi baru tidak dibuat |
| BR-06 | Kode ujian cocok & rotasi berlaku | `ExamTimerService::start` (`hash_equals`), `SessionController::rotate` | 422 `Kode ujian salah.`; kode lama ditolak |
| BR-07 | Waktu dihitung server; pengumpulan terkunci | `ExamSession::remainingSecondsFor`, `ExamTimerService`, `ExamAttemptPolicy`, controller | 422 `Waktu ujian sudah habis...`; tombol nonaktif |
| BR-08 | Terlambat > 10 menit | `ExamSession::isLateNow`, `ExamTimerService::start` | Status `terlambat` |
| BR-09 | Extra time per attempt/kelas, termasuk sebelum mulai | `MonitoringController::extraTime`, `extraTimeClass`; `ExamTimerService::start` tidak mereset extra | Sisa waktu efektif bertambah |
| BR-10 | Verifikasi tidak mengubah status | `MonitoringController::verify` | Status tetap; hanya `attendance_verified_at` berubah |
| BR-11 | Otorisasi kepemilikan/lintas kelas | `KelasPolicy`, `ExamSessionPolicy`, `ExamAttemptPolicy`, `SubmissionPolicy`, `GradePolicy`; cek manual kelas di `AkunController`, `MonitoringController` | 403 `Akses ditolak.` / halaman 403 |
| BR-12 | Batasan pengumpulan dan upload | `SubmissionRequest`, `PengumpulanController`, `ExamTimerService::submit` | Error validasi / 422; file tidak disimpan |
| BR-13 | Nilai dihitung server & satu nilai per attempt | `GradeRequest`, `GradingService`, `Grade::updateOrCreate`, unique `grades.exam_attempt_id` | Error validasi; total dihitung ulang server |
| BR-14 | Privasi catatan dosen & publikasi nilai | `Kelas::is_published`, query kolom eksplisit `Mahasiswa\NilaiController`, `RekapKelasExport` | Halaman terkunci; `dosen_note` tidak muncul di respons/export |
| BR-15 | Reset password & aksi destruktif + audit | `AkunController`, `EnsurePasswordChanged`, `AuditLog`, FK cascade/nullOnDelete | Password sementara + flag wajib ganti; audit tercatat; akses dosen lain 403 |

## 6. Rancangan Antarmuka

### 6.1 Arah Design System

| Aspek | Isi |
| --- | --- |
| Nama tema | **KRAFT EDITORIAL** |
| Mood | tegas, editorial, praktis |
| Mode | Terang berkertas (kraft/paper) dengan panel gelap kontras untuk proyektor, timer, dan CTA |
| Palet utama | `kraft #C4A57B`, `kraftdark #A68459`, `paper #F7F5F0`, `ink #141210`, `volt #DDF216` |
| Tipografi | Display **Anton** (uppercase, rapat), body **Plus Jakarta Sans**, label/data **JetBrains Mono** (semua di-bundle lokal) |
| Inspirasi | Poster tipografi kampus, papan tulis praktikum, tiket/label teknis |
| Alasan | Kontras tinggi untuk layar proyektor dan kelas, terasa seperti alat kerja praktikum, tidak generik |

Detail token, komponen, aturan "jangan", dan checklist ada di `DESIGN.md`.

### 6.2 Layout dan Komponen

- **Layout publik/umum** (`resources/views/layouts/app.blade.php`): header sticky berisi logo `RUANG NGODING`, nama + badge peran, tombol `Keluar`/`Masuk`; flash message `session('status')` dengan dismiss otomatis 3 detik; `main#konten`; footer identitas dan rumus rubrik. Layout ini dipakai semua halaman (publik, auth, dosen, mahasiswa, error).
- **Kartu auth**: kartu `bg-paper border-2 border-ink shadow-hard-lg` di tengah, header gelap/volt, form satu kolom.
- **Dasbor dosen**: header panel + tombol `+ Buat Kelas Baru`, grid kartu kelas 1–3 kolom.
- **Detail kelas**: kartu ringkasan + 4 stat card (Terdaftar, Sesi Ujian, Sesi Open, Nilai), panel aksi, tabel riwayat sesi dan akun mahasiswa dengan `overflow-x-auto`.
- **Monitoring**: tabel lebar `min-w-[960px]` dalam `overflow-x-auto`, kolom aksi dan nilai; polling 12 detik.
- **Ruang ujian**: kartu identitas, panel timer gelap, banner sukses kirim, form pengumpulan.
- **Mode proyektor**: panel gelap penuh, kode besar, timer besar, tombol aksi.
- **Komponen berulang saat ini** berupa kelas utilitas (belum semua diekstrak menjadi komponen Blade): tombol primer `bg-volt border-2 border-ink shadow-hard-sm`, tombol sekunder `bg-white border-2 border-ink`, tombol gelap `bg-ink text-paper`, badge `font-mono text-[10px] px-2 py-0.5 border border-ink`, input `bg-white border-2 border-ink`, kartu `bg-paper border-2 border-ink shadow-hard`, flash `bg-volt border-2 border-ink shadow-hard-sm`. Inventaris komponen yang disarankan untuk refactor berikutnya dicatat di tahap 03.

### 6.3 Inventaris Halaman

| No | Halaman | Rute | Peran | Komponen kunci |
| ---: | --- | --- | --- | --- |
| 1 | Beranda publik | `GET /` (`home`) | Pengunjung publik | Hero tipografi, 3 kartu informasi, tabel rubrik 4 aspek, langkah 1-2-3, aturan ujian, CTA |
| 2 | Login | `GET /login` (`login`) | Guest | Kartu auth, input identifier/password, remember, error validasi |
| 3 | Registrasi mahasiswa | `GET /register` (`register`) | Guest | Kartu auth, 5 field, error validasi, tautan login |
| 4 | Ganti password wajib | `GET /password/ganti` (`password.change`) | Dosen/Mahasiswa | Kartu auth, peringatan, 3 field password |
| 5 | Dasbor dosen | `GET /dosen` (`dosen.dashboard`) | Dosen | Header panel, tombol buat kelas, kartu kelas, state kosong |
| 6 | Form buat kelas | `GET /dosen/kelas/create` (`dosen.kelas.create`) | Dosen | Form 2 field, info kode otomatis |
| 7 | Form edit kelas | `GET /dosen/kelas/{kelas}/edit` (`dosen.kelas.edit`) | Dosen pemilik | Form 2 field, tombol Batal/Simpan |
| 8 | Detail kelas | `GET /dosen/kelas/{kelas}` (`dosen.kelas.show`) | Dosen pemilik | Kartu kelas + salin kode, 4 stat card, aksi kelas, panel buka sesi, 2 tabel |
| 9 | Mode proyektor | `GET /dosen/sesi/{session}/projector` (`dosen.sesi.projector`) | Dosen pemilik | Kode ujian besar, timer server, tombol ganti kode/+15/tutup |
| 10 | Pemantauan & penilaian | `GET /dosen/sesi/{session}/monitoring` (`dosen.monitoring.index`) | Dosen pemilik | Tabel mahasiswa, kehadiran, pengumpulan, extra time, nilai, aksi |
| 11 | Form penilaian | `GET /dosen/attempt/{attempt}/nilai` (`dosen.nilai.create`) | Dosen pemilik | Info kiriman, 4 input aspek, preview total Alpine, 2 textarea, simpan |
| 12 | Dasbor mahasiswa (menunggu) | `GET /mahasiswa` (`mahasiswa.dashboard`) | Mahasiswa | Kartu identitas, panel gelap menunggu ujian, tautan nilai |
| 13 | Lobby ujian (belum mulai / sesi tutup) | `GET /mahasiswa/ujian/{session}` (`mahasiswa.ujian.show`) | Mahasiswa kelas | Kartu identitas, form kode ujian, state belum dibuka/ditutup |
| 14 | Ruang ujian aktif / terkunci | `GET /mahasiswa/ujian/{session}` (state setelah mulai) | Mahasiswa kelas | Badge kehadiran, timer server, banner kirim, form judul/URL/ZIP |
| 15 | Daftar nilai terkunci | `GET /mahasiswa/nilai` (`mahasiswa.nilai.index`) | Mahasiswa kelas | Kartu pesan "Nilai belum dipublikasikan oleh dosen." |
| 16 | Daftar nilai dipublikasikan | `GET /mahasiswa/nilai` (state `is_published=true`) | Mahasiswa kelas | Kartu nilai pribadi, 4 komponen, komentar, tabel teman sekelas |
| 17 | Halaman 403 | error view 403 | Semua | Kartu error, badge `ERROR // 403`, pesan, CTA beranda |
| 18 | Halaman 404 | error view 404 | Semua | Kartu error, badge `ERROR // 404`, pesan, CTA beranda |
| 19 | Halaman 500 | error view 500 | Semua | Kartu error, badge `ERROR // 500`, pesan, CTA beranda |

### 6.4 Responsif dan Aksesibilitas

| Lebar | Perilaku |
| --- | --- |
| 375 px | Satu kolom; header membungkus nama/badge/tombol; padding `px-4`; form satu kolom; tabel lebar discroll horizontal (`overflow-x-auto`); kartu dan tombol tetap dapat disentuh |
| 768 px | Grid 2 kolom untuk kartu dasbor/landing; kartu auth tetap terpusat; tabel lebar discroll bila perlu |
| 1280 px | Container `max-w-7xl`; grid 3–4 kolom; tabel monitoring/sesi tampil penuh; mode proyektor memakai teks besar |

Aksesibilitas yang diterapkan: `lang="id"`, skip link "Lewati ke konten utama", `main#konten`, fokus keyboard terlihat melalui `:focus-visible` (outline ink + ring volt), tombol logout memiliki dialog `role="dialog"` + `aria-modal`, tombol tutup flash berlabel, teks status tidak hanya bergantung pada warna (badge berteks `HADIR`, `TERLAMBAT`, `SUDAH`, `BELUM`, `TUTUP`, `UJIAN OPEN`). Catatan keterbatasan: sebagian kecil tombol aksi di tabel memiliki tinggi di bawah 44 px dan beberapa label form belum memakai atribut `for`/`id` eksplisit; hal ini dicatat sebagai rekomendasi perbaikan di laporan pengujian.

## 7. Rancangan Keamanan

| Lapisan | Implementasi | Yang dilindungi |
| --- | --- | --- |
| Autentikasi | Session Laravel, `Auth::login`, regenerasi sesi, hash bcrypt | Akun dan sesi pengguna |
| Otorisasi peran | Middleware `role:dosen` / `role:mahasiswa` via `EnsureRole` | Area dosen dan area mahasiswa |
| Kepemilikan | Policy: `KelasPolicy`, `ExamSessionPolicy`, `ExamAttemptPolicy`, `SubmissionPolicy`, `GradePolicy`; cek manual di `AkunController` dan `MonitoringController` | Data kelas, sesi, attempt, ZIP, nilai, akun mahasiswa |
| Validasi | Form Request untuk login, register, ganti password, kelas, buka sesi, kehadiran, extra time, mulai ujian, pengumpulan, nilai, reset password | Input pengguna dan aturan domain |
| Rate limit | Login 5 percobaan/60 detik per identifier+IP; kode ujian 5 percobaan/60 detik per user+IP | Brute force kredensial dan kode ujian |
| CSRF | Middleware `web` + `@csrf` pada semua form | Form write |
| Upload | Validasi `mimes:zip`, `max:10240`, penyimpanan disk privat `local`, nama acak 40 karakter, unduh via Policy | File ZIP dan akses file |
| Mass assignment | `$fillable` eksplisit; `role` tidak fillable; `dosen_id`, `graded_by`, `actor_id` dari auth | Eskalasi peran dan manipulasi pemilik |
| Header keamanan | `SecurityHeaders`: CSP, XFO `SAMEORIGIN`, XCTO `nosniff`, Referrer-Policy, HSTS saat HTTPS | Clickjacking, MIME sniffing, injeksi script, referrer bocor |
| Output escaping | Blade `{{ }}`; URL eksternal memakai `rel="noopener noreferrer"`; tidak ada `{!! !!}` untuk input user | XSS dan tabnabbing |
| Privasi | Query kolom eksplisit pada nilai mahasiswa, `dosen_note` tidak diekspor, halaman nilai terkunci sebelum publikasi | Kebocoran catatan privat dan nilai |

Risiko dan mitigasi: **IDOR** → Policy + cek kepemilikan pada setiap aksi tulis/unduh; **XSS** → escaping Blade dan validasi URL; **SQL injection** → Eloquent/Query Builder dengan binding; **eskalasi peran** → `role` non-fillable dan register memaksa `mahasiswa`; **kebocoran file** → disk privat dan route ber-Policy; **debug info** → `APP_DEBUG=false` di produksi; **secret** → `.env` tidak di-commit dan `.env.example` tanpa nilai rahasia.

## 8. Rancangan Deployment

### 8.1 Topologi Lokal

- Laravel Herd melayani `http://ruangcoding.test` dengan PHP 8.4.29.
- MySQL/MariaDB lokal database `ruang_ngoding`, user `ruang_ngoding_user`.
- Aset dibangun dengan `npm run build` ke `public/build`; tidak memakai CDN.
- Data demo lokal dibuat dengan `php artisan db:seed --class=DemoLocalSeeder --force` (menolak `production`).
- Akun dosen dapat dibuat dengan `php artisan app:make-dosen email "Nama"`.

### 8.2 Topologi Produksi

Produksi saat ini dideploy pada **shared hosting InfinityFree** di <https://ruang-coding.infinityfreeapp.com/>. Panduan **Laravel Cloud** dan **shared hosting** tetap tersedia di `README.md` dan tahap 06. Topologi produksi: web server → `public/` sebagai document root → PHP 8.3+ → MySQL → storage privat; opsi queue/scheduler hanya jika nanti diperlukan (saat ini pengujian tidak memakai job).

### 8.3 Kebutuhan Deployment

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
DB_CONNECTION=mysql
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
```

Langkah: `composer install --no-dev --optimize-autoloader`, `npm ci`, `npm run build`, `php artisan migrate --force`, `php artisan app:make-dosen ...` (jangan jalankan `DemoLocalSeeder` di production), `php artisan optimize`, pastikan `storage/` dan `bootstrap/cache/` writable, HTTPS aktif, `SESSION_SECURE_COOKIE=true`, backup database dan folder `storage/app/submissions/zip`. Jika filesystem produksi sementara, pindahkan ZIP ke object storage privat. Cron/queue belum wajib untuk fitur saat ini.

## 9. Keterlacakan ke Analisis Kebutuhan

| F | Modul | Rute | Tabel | Test yang direncanakan / aktual |
| --- | --- | --- | --- | --- |
| F-01 | Beranda publik | `home` | — | `PublicPagesTest::test_beranda_publik_tampil_dengan_informasi_ujian` |
| F-02 | Registrasi mahasiswa | `register.store` | `users`, `kelas` | `AuthTest::test_register_creates_mahasiswa_and_ignores_role_input`, `test_npm_unique_divalidasi` |
| F-03 | Login | `login.store` | `users` | `AuthTest::test_login_dengan_npm_dan_session_regenerasi`, `test_login_rate_limited` |
| F-04 | Logout | `logout` | `users` | Manual/black-box (session invalidate); `AuthTest` login |
| F-05 | Ganti password wajib | `password.change*` | `users` | `SecurityTest::test_password_sementara_memaksa_ganti_password`, `test_password_sementara_dapat_diganti_...` |
| F-06 | Pembatasan akses | semua area | — | `PublicPagesTest::test_guest_diarahkan...`, `test_pengguna_terautentikasi...`, `test_halaman_403...`; `DosenTest::test_mahasiswa_tidak_bisa_masuk_halaman_dosen`; `SecurityTest` |
| F-07 | Dasbor dosen | `dosen.dashboard` | `kelas`, `users`, `exam_sessions` | `DosenTest` (kelas), black-box dasbor |
| F-08 | Buat kelas | `dosen.kelas.store` | `kelas` | `DosenTest::test_dosen_buat_kelas_dan_kode_otomatis`; `ManagementTest::test_validasi_form_kelas...` |
| F-09 | Detail kelas | `dosen.kelas.show` | `kelas`, `exam_sessions`, `users` | `DosenTest::test_halaman_monitoring_dan_proyektor...`, `test_dosen_lain_tidak_bisa_melihat_kelas` |
| F-10 | Ubah kelas | `dosen.kelas.update` | `kelas` | `ManagementTest::test_dosen_mengubah_nama_dan_mata_kuliah...`, `test_dosen_tidak_dapat_mengubah...` |
| F-11 | Hapus kelas | `dosen.kelas.destroy` | `kelas` (cascade) | `ManagementTest::test_dosen_menghapus_kelas_miliknya` |
| F-12 | Reset password mahasiswa | `dosen.akun.reset` | `users`, `audit_logs` | `ManagementTest::test_reset_password_mahasiswa...`; `SecurityTest::test_password_sementara_memaksa_ganti_password` |
| F-13 | Hapus akun mahasiswa | `dosen.akun.destroy` | `users`, `audit_logs` | `ManagementTest::test_dosen_menghapus_akun_mahasiswa...`, `test_dosen_tidak_dapat_mereset...` |
| F-14 | Buka sesi ujian | `dosen.sesi.open` | `exam_sessions`, `audit_logs` | `DosenTest::test_buka_sesi_membuat_kode_ujian_acak`; `MonitoringTest::test_sesi_open_ganda...` |
| F-15 | Mode proyektor | `dosen.sesi.projector` | `exam_sessions` | `DosenTest::test_halaman_monitoring_dan_proyektor...` |
| F-16 | Rotasi/perpanjang/tutup | `dosen.sesi.rotate`, `extend`, `close` | `exam_sessions`, `audit_logs` | `MonitoringTest::test_perpanjang_durasi_sesi...`, `test_rotasi_kode_ujian...`, `test_tutup_sesi...` |
| F-17 | Pemantauan ujian | `dosen.monitoring.index`, `dosen.sesi.status` | `exam_attempts`, `submissions`, `grades` | `MonitoringTest::test_polling_status_sesi...`, `test_dosen_lain_tidak_dapat_mengelola_sesi...` |
| F-18 | Mulai ujian | `mahasiswa.ujian.start` | `exam_attempts` | `MahasiswaTest::test_mahasiswa_mulai_dengan_kode_benar`, `test_tidak_bisa_mulai_setelah_waktu_habis`, `test_terlambat_tetap_bisa_mulai...` |
| F-19 | Lobby & timer server | `mahasiswa.ujian.show`, `status` | `exam_sessions`, `exam_attempts` | `MahasiswaTest::test_status_polling_tampilkan_sisa_waktu_server` |
| F-20 | Kelola kehadiran | `dosen.attempt.attendance`, `verify` | `exam_attempts` | `MahasiswaTest::test_verifikasi_tidak_mengubah_status_kehadiran`; `MonitoringTest::test_dosen_mengubah_kehadiran...` |
| F-21 | Extra time | `dosen.attempt.extra`, `dosen.monitoring.extra-class` | `exam_attempts` | `MahasiswaTest::test_extra_time_sebelum_mulai_tidak_hilang`; `MonitoringTest::test_tambah_extra_time_untuk_seluruh_kelas...` |
| F-22 | Kirim/perbarui tautan | `mahasiswa.pengumpulan.store` | `submissions` | `MahasiswaTest::test_pengumpulan_berhasil...`, `test_zip_bukan_archive_dan_url_tidak_aman_ditolak`, `test_pengumpulan_ditolak_setelah_waktu_habis` |
| F-23 | Unggah ZIP privat | `mahasiswa.pengumpulan.store` | `submissions` (disk privat) | `MahasiswaTest::test_pengumpulan_berhasil...`, `test_zip_bukan_archive...` |
| F-24 | Unduh ZIP | `mahasiswa.zip.download` | `submissions` | `GradingTest::test_zip_dapat_diunduh...`; `MahasiswaTest::test_idor_zip_mahasiswa_lain_ditolak` |
| F-25 | Form penilaian | `dosen.nilai.create` | `exam_attempts`, `submissions`, `grades` | `GradingTest::test_form_penilaian_hanya_dapat_dibuka_dosen_pemilik`, `test_validasi_komponen_nilai...` |
| F-26 | Simpan nilai | `dosen.nilai.store` | `grades` | `GradingTest::test_nilai_dihitung_server_dan_update_menimpa_nilai_lama`; `DosenTest::test_penilaian_dihitung_server...` |
| F-27 | Publikasi nilai | `dosen.kelas.publish` | `kelas` | `GradingTest::test_publikasi_nilai_kelas_dapat_dinyalakan_dan_ditarik`, `test_mahasiswa_melihat_halaman_terkunci...` |
| F-28 | Lihat nilai mahasiswa | `mahasiswa.nilai.index` | `kelas`, `grades`, `users` | `GradingTest::test_mahasiswa_melihat_nilai_pribadi...`; `MahasiswaTest::test_mahasiswa_tidak_bisa_melihat_catatan_privat_dosen` |
| F-29 | Export Excel | `dosen.export.xlsx` | `exam_attempts`, `submissions`, `grades` | `GradingTest::test_export_excel_dapat_diunduh_dosen_pemilik`; `SecurityTest::test_dosen_tidak_bisa_monitoring_kelas_dosen_lain` |
| F-30 | Audit log | (server-side) | `audit_logs` | `MonitoringTest::test_rotasi_kode_ujian...`, `test_tutup_sesi...`; `ManagementTest::test_reset_password...`, `test_dosen_menghapus_akun...` |
| F-31 | Halaman error | error views | — | `PublicPagesTest::test_halaman_tidak_dikenal_menampilkan_404`, `test_halaman_403_memiliki_tampilan_konsisten` |
| F-32 | Buat dosen Artisan | `app:make-dosen` | `users` | `ManagementTest::test_akun_dosen_hanya_dapat_dibuat_lewat_perintah_artisan` |

## 10. Penutup

Rancangan ini konsisten dengan source code dan kebutuhan dokumen 01: 7 entitas domain, 40 rute web, 19 halaman/state, 32 kebutuhan fungsional, 10 non-fungsional, dan 15 aturan bisnis. Seluruh tabel, rute, dan halaman saling terhubung; deviasi utama (dua peran terautentikasi dan tiga font lokal) telah dicatat di dokumen 01 dan `DESIGN.md`.
