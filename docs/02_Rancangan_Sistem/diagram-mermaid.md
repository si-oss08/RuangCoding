# Diagram Mermaid — RUANG NGODING

| Atribut | Keterangan |
| --- | --- |
| Proyek | RUANG NGODING |
| Versi dokumen | `1.0` |
| Tanggal | 22 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`, `docs/02_Rancangan_Sistem/rancangan-sistem.md` |

> Seluruh diagram di bawah ini adalah sumber utama dan ditulis dalam blok `mermaid`. Ekspor SVG/PNG ke folder `Diagram/` **belum dilakukan** karena tool `mmdc` tidak terpasang di lingkungan pengembangan; sintaks divalidasi secara manual dan mengikuti fitur Mermaid yang didukung GitHub/Mermaid Live.

## 1. DFD Diagram Konteks

Diagram konteks menunjukkan batas sistem RUANG NGODING serta arus data utama antara tiga aktor (Pengunjung Publik, Dosen, Mahasiswa) dan sistem. Pengunjung Publik hanya berinteraksi dengan beranda dan formulir registrasi; Dosen mengelola kelas, sesi, kehadiran, dan nilai; Mahasiswa menerima kode ujian, mengirim karya, dan melihat nilai setelah publikasi.

```mermaid
flowchart LR
    P((Pengunjung Publik))
    D((Dosen))
    M((Mahasiswa))

    SISTEM[RUANG NGODING<br/>Portal Ujian Akhir Praktik Ngoding]

    P -->|"Pilih menu daftar / login"| SISTEM
    SISTEM -->|"Informasi rubrik, aturan, dan CTA"| P

    D -->|"Data kelas, durasi sesi, kode akses, nilai rubrik, catatan dosen, extra time"| SISTEM
    SISTEM -->|"Kode ujian, status kehadiran, status pengumpulan, rekap nilai .xlsx"| D

    M -->|"Nama, NPM, Kode Kelas, kode ujian, judul, link hosting, link repo, file ZIP"| SISTEM
    SISTEM -->|"Sisa waktu server, status pengumpulan, nilai pribadi, daftar nilai kelas"| M

    SISTEM -->|"Audit tindakan penting"| LOG[(Audit Log)]
    SISTEM -->|"File ZIP privat"| STOR[(Penyimpanan privat)]
```

## 2. DFD Level 0

DFD level 0 memecah sistem menjadi tujuh proses utama: autentikasi & akses, manajemen kelas, pengelolaan sesi ujian, pemantauan & kehadiran, pengumpulan karya, penilaian & publikasi nilai, serta rekap & audit. Setiap proses membaca/menulis ke penyimpanan data (`D1`–`D7`).

```mermaid
flowchart TB
    P((Pengunjung Publik))
    D((Dosen))
    M((Mahasiswa))

    P1[1.0 Autentikasi & Akses<br/>login, register, ganti password]
    P2[2.0 Manajemen Kelas<br/>buat, ubah, hapus, publikasi nilai]
    P3[3.0 Pengelolaan Sesi Ujian<br/>buka, proyektor, rotasi kode, perpanjang, tutup]
    P4[4.0 Pemantauan & Kehadiran<br/>monitoring, status, kehadiran, verifikasi, extra time]
    P5[5.0 Pengumpulan Karya<br/>tautan dan ZIP privat]
    P6[6.0 Penilaian & Publikasi Nilai<br/>rubrik 45/20/20/15]
    P7[7.0 Rekap & Audit<br/>export .xlsx dan audit log]

    D1[(D1 users)]
    D2[(D2 kelas)]
    D3[(D3 exam_sessions)]
    D4[(D4 exam_attempts)]
    D5[(D5 submissions)]
    D6[(D6 grades)]
    D7[(D7 audit_logs)]

    P -->|"Kredensial / data registrasi"| P1
    P1 -->|"Sesi & peran"| D1
    P1 -->|"Akun mahasiswa baru"| D2

    D -->|"Data kelas, publikasi nilai"| P2
    P2 -->|"Kelas baru / perubahan"| D2
    P2 -->|"Status publikasi"| D2

    D -->|"Durasi, rotasi, perpanjangan, tutup"| P3
    P3 -->|"Sesi ujian & kode acak"| D3
    P3 -->|"Kode ujian"| M

    D -->|"Kehadiran, verifikasi, extra time"| P4
    M -->|"Kode ujian untuk mulai"| P4
    P4 -->|"Attempt & status kehadiran"| D4
    P4 -->|"Ringkasan status"| D
    P4 -->|"Timer & status"| M

    M -->|"Judul, tautan, file ZIP"| P5
    P5 -->|"Data kiriman"| D5
    P5 -->|"File ZIP"| STOR[(Penyimpanan privat)]

    D -->|"Empat aspek nilai, catatan, komentar"| P6
    P6 -->|"Grade & total"| D6
    P6 -->|"Nilai (setelah publikasi)"| M

    D -->|"Permintaan export"| P7
    P2 -->|"Data kelas & mahasiswa"| P7
    P4 -->|"Data kehadiran"| P7
    P5 -->|"Data kiriman"| P7
    P6 -->|"Data nilai"| P7
    P7 -->|"Rekap .xlsx"| D
    P2 -->|"Aksi penting"| D7
    P3 -->|"Aksi penting"| D7
    P4 -->|"Reset/hapus akun"| D7
```

## 3. ERD

ERD menggambarkan tujuh entitas domain: `users`, `kelas`, `exam_sessions`, `exam_attempts`, `submissions`, `grades`, dan `audit_logs`. Satu dosen mengampu banyak kelas; satu kelas memiliki banyak mahasiswa dan banyak sesi; satu sesi memiliki banyak attempt; setiap attempt memiliki paling banyak satu submission dan satu grade.

```mermaid
erDiagram
    USERS ||--o{ KELAS : "mengampu sebagai dosen"
    KELAS ||--o{ USERS : "menampung mahasiswa"
    KELAS ||--o{ EXAM_SESSIONS : "mengadakan"
    EXAM_SESSIONS ||--o{ EXAM_ATTEMPTS : "diikuti melalui"
    USERS ||--o{ EXAM_ATTEMPTS : "mengerjakan"
    EXAM_ATTEMPTS ||--o| SUBMISSIONS : "memiliki kiriman"
    EXAM_ATTEMPTS ||--o| GRADES : "dinilai melalui"
    USERS ||--o{ GRADES : "menilai sebagai dosen"
    USERS ||--o{ AUDIT_LOGS : "melakukan aksi"

    USERS {
        bigint id PK
        string name
        string email UK "nullable"
        string npm UK "nullable"
        string role "dosen atau mahasiswa"
        bigint kelas_id FK "nullable, nullOnDelete"
        string password
        boolean must_change_password
    }
    KELAS {
        bigint id PK
        bigint dosen_id FK "cascadeOnDelete"
        string name
        string subject
        string class_code UK
        boolean is_published
    }
    EXAM_SESSIONS {
        bigint id PK
        bigint kelas_id FK "cascadeOnDelete"
        string exam_code "format UAS-XXXXXX"
        smallint duration_minutes
        string status "draft, open, closed"
        timestamp opened_at
        timestamp ends_at
        tinyint late_threshold_minutes
    }
    EXAM_ATTEMPTS {
        bigint id PK
        bigint exam_session_id FK "cascadeOnDelete"
        bigint user_id FK "cascadeOnDelete"
        timestamp started_at
        string attendance_status
        timestamp attendance_verified_at
        smallint extra_minutes
    }
    SUBMISSIONS {
        bigint id PK
        bigint exam_attempt_id FK "unique, cascadeOnDelete"
        string title
        string live_url
        string repo_url
        string zip_path "nullable, disk privat"
        string zip_original_name "nullable"
        int zip_size "nullable"
        timestamp submitted_at
    }
    GRADES {
        bigint id PK
        bigint exam_attempt_id FK "unique, cascadeOnDelete"
        tinyint fungsi
        tinyint kode
        tinyint uiux
        tinyint kreatif
        decimal total
        text dosen_note "privat"
        text student_comment "nullable"
        bigint graded_by FK "cascadeOnDelete"
    }
    AUDIT_LOGS {
        bigint id PK
        bigint actor_id FK "nullable, nullOnDelete"
        string action
        string auditable_type "nullable"
        bigint auditable_id "nullable"
        json meta "nullable"
    }
```

Constraint unik tambahan: `exam_attempts(exam_session_id, user_id)`, `submissions(exam_attempt_id)`, `grades(exam_attempt_id)`, `users.email`, `users.npm`, `kelas.class_code`.

## 4. UML Use Case Diagram

Diagram use case memetakan interaksi tiga aktor terhadap batas sistem. Pengunjung Publik dapat melihat beranda serta mendaftar dan login; Dosen memiliki use case pengelolaan kelas, sesi, pemantauan, penilaian, export, dan akun mahasiswa; Mahasiswa memiliki use case mulai ujian, mengirim karya, mengunduh ZIP, dan melihat nilai.

```mermaid
flowchart LR
    subgraph AKTOR["Aktor"]
        P[Pengunjung Publik]
        D[Dosen]
        M[Mahasiswa]
    end

    subgraph BATAS["Batas Sistem: RUANG NGODING"]
        UC1([Melihat beranda publik])
        UC2([Registrasi mahasiswa dengan Kode Kelas])
        UC3([Login NPM / email])
        UC4([Logout])
        UC5([Ganti password wajib])
        UC6([Mengelola kelas])
        UC7([Membuka dan mengelola sesi ujian])
        UC8([Melihat mode proyektor])
        UC9([Memantau ujian])
        UC10([Mengatur kehadiran dan verifikasi])
        UC11([Memberi extra time])
        UC12([Menilai karya dengan rubrik])
        UC13([Memublikasikan nilai kelas])
        UC14([Export rekap Excel])
        UC15([Reset / hapus akun mahasiswa])
        UC16([Melihat ruang ujian dan timer server])
        UC17([Mulai ujian dengan kode])
        UC18([Mengirim tautan karya dan ZIP])
        UC19([Mengunduh ZIP miliknya])
        UC20([Melihat nilai setelah publikasi])
    end

    P --> UC1
    P --> UC2
    P --> UC3

    D --> UC3
    D --> UC4
    D --> UC5
    D --> UC6
    D --> UC7
    D --> UC9
    D --> UC10
    D --> UC11
    D --> UC12
    D --> UC13
    D --> UC14
    D --> UC15
    UC8 -.->|"include"| UC7

    M --> UC3
    M --> UC4
    M --> UC5
    M --> UC16
    M --> UC17
    M --> UC18
    M --> UC19
    M --> UC20
```

## 5. UML Class Diagram

Diagram kelas menyederhanakan model domain Eloquent beserta service utama. Relasi mengikuti foreign key pada ERD; method kunci menggambarkan perilaku yang dipakai controller (bukan seluruh method bawaan framework).

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string npm
        +string role
        +int kelas_id
        +string password
        +bool must_change_password
        +kelas() BelongsTo
        +attempts() HasMany
    }

    class Kelas {
        +int id
        +int dosen_id
        +string name
        +string subject
        +string class_code
        +bool is_published
        +dosen() BelongsTo
        +mahasiswa() HasMany
        +sessions() HasMany
    }

    class ExamSession {
        +int id
        +int kelas_id
        +string exam_code
        +int duration_minutes
        +string status
        +datetime opened_at
        +datetime ends_at
        +int late_threshold_minutes
        +kelas() BelongsTo
        +attempts() HasMany
        +remainingSecondsFor(attempt) int
        +isLateNow() bool
    }

    class ExamAttempt {
        +int id
        +int exam_session_id
        +int user_id
        +datetime started_at
        +string attendance_status
        +datetime attendance_verified_at
        +int extra_minutes
        +session() BelongsTo
        +user() BelongsTo
        +submission() HasOne
        +grade() HasOne
    }

    class Submission {
        +int id
        +int exam_attempt_id
        +string title
        +string live_url
        +string repo_url
        +string zip_path
        +string zip_original_name
        +int zip_size
        +datetime submitted_at
        +attempt() BelongsTo
    }

    class Grade {
        +int id
        +int exam_attempt_id
        +int fungsi
        +int kode
        +int uiux
        +int kreatif
        +decimal total
        +string dosen_note
        +string student_comment
        +int graded_by
        +attempt() BelongsTo
    }

    class AuditLog {
        +int id
        +int actor_id
        +string action
        +string auditable_type
        +int auditable_id
        +json meta
        +record(...)
    }

    class ExamTimerService {
        +start(session, user, code) ExamAttempt
        +submit(attempt, data) Submission
        +extraTime(attempt, minutes) void
    }

    class GradingService {
        +calculate(fungsi, kode, uiux, kreatif) float
    }

    class ExamCodeService {
        +classCode() string
        +examCode() string
    }

    User "1" --> "0..*" Kelas : dosen_id
    Kelas "1" --> "0..*" User : kelas_id
    Kelas "1" --> "0..*" ExamSession : kelas_id
    ExamSession "1" --> "0..*" ExamAttempt : exam_session_id
    User "1" --> "0..*" ExamAttempt : user_id
    ExamAttempt "1" --> "0..1" Submission : exam_attempt_id
    ExamAttempt "1" --> "0..1" Grade : exam_attempt_id
    Grade "*" --> "1" User : graded_by
    User "0..1" --> "0..*" AuditLog : actor_id
    ExamTimerService ..> ExamAttempt : mengelola
    ExamTimerService ..> Submission : mengelola
    GradingService ..> Grade : menghitung total
    ExamCodeService ..> Kelas : membuat class_code
    ExamCodeService ..> ExamSession : membuat exam_code
```

## 6. Activity Diagram — Alur Transaksi Inti

Diagram aktivitas ini memperlihatkan alur inti mahasiswa: memasukkan kode ujian, mengerjakan sesuai timer server, lalu mengirim tautan karya dan ZIP opsional sebelum waktu habis. Jalur gagal (kode salah, sesi tutup, waktu habis, validasi gagal) ditandai sebagai cabang keputusan.

```mermaid
flowchart TD
    A([Mulai]) --> B[Mahasiswa login dan membuka ruang ujian kelasnya]
    B --> C{Apakah sesi ujian open?}
    C -- Tidak --> C1[Tampilkan status menunggu / sesi ditutup] --> Z([Selesai])
    C -- Ya --> D[Mahasiswa memasukkan kode ujian]
    D --> E{Kode cocok dan waktu tersisa > 0?}
    E -- Tidak --> E1[Tampilkan error kode salah / waktu habis] --> D
    E -- Ya --> F[Server membuat atau memakai attempt<br/>status hadir atau terlambat]
    F --> G[Server menampilkan sisa waktu efektif]
    G --> H[Mahasiswa mengisi judul, link hosting, link repository, ZIP opsional]
    H --> I{Masih dalam waktu dan sesi open?}
    I -- Tidak --> I1[Form terkunci, pengumpulan ditolak] --> Z
    I -- Ya --> J{Validasi URL dan file lolos?}
    J -- Tidak --> J1[Tampilkan error validasi di field] --> H
    J -- Ya --> K[Server menyimpan kiriman dan file ZIP privat]
    K --> L[Tampilkan banner berhasil dikumpulkan]
    L --> M{Mahasiswa memperbarui kiriman?}
    M -- Ya --> H
    M -- Tidak --> N[Timer habis atau dosen menutup sesi]
    N --> Z
```

## 7. Activity Diagram — Alur Pengelolaan Data

Diagram aktivitas ini memperlihatkan alur dosen mengelola kelas dan sesi ujian, mulai dari membuat kelas, membuka sesi dengan kode acak, hingga memantau kehadiran dan memberi extra time. Cabang gagal mencakup sesi ganda, akses dosen lain, dan validasi input.

```mermaid
flowchart TD
    A([Mulai]) --> B[Dosen login dan membuka dasbor]
    B --> C[Dosen memilih + Buat Kelas Baru]
    C --> D[Isi nama dan mata kuliah]
    D --> E{Validasi lolos?}
    E -- Tidak --> E1[Tampilkan error validasi] --> D
    E -- Ya --> F[Server membuat kelas dengan Kode Kelas acak KLS-XXXXXX]
    F --> G[Dosen membuka detail kelas dan membagikan Kode Kelas]
    G --> H[Dosen memilih Buka Ujian Sekarang dan durasi]
    H --> I{Masih ada sesi open di kelas?}
    I -- Ya --> I1[Tolak dan tampilkan pesan sesi masih berjalan] --> H
    I -- Tidak --> J[Server membuat sesi open dengan kode UAS-XXXXXX]
    J --> K[Mode Proyektor menampilkan kode dan sisa waktu]
    K --> L[Dosen membuka halaman Pantau Ujian]
    L --> M[Dosen dapat mengubah kehadiran, verifikasi, memberi extra time,<br/>merotasi kode, memperpanjang, atau menutup sesi]
    M --> N{Request valid oleh dosen pemilik?}
    N -- Tidak --> N1[Respons 403 / validasi ditolak] --> L
    N -- Ya --> O[Status dan audit log diperbarui]
    O --> P{Sesi ditutup?}
    P -- Tidak --> L
    P -- Ya --> Z([Selesai])
```

## 8. Activity Diagram — Alur Verifikasi / Administrasi

Diagram aktivitas ini memperlihatkan alur penilaian, publikasi nilai, export rekap, dan administrasi akun. Dosen menilai empat aspek, server menghitung total berbobot, nilai hanya terlihat mahasiswa setelah publikasi, dan reset/hapus akun tercatat di audit log.

```mermaid
flowchart TD
    A([Mulai]) --> B[Dosen membuka pemantauan sesi]
    B --> C[Dosen memilih aksi Nilai pada attempt mahasiswa]
    C --> D[Isi empat aspek 0-100, catatan privat dosen, komentar mahasiswa]
    D --> E{Validasi 0-100 dan dosen pemilik?}
    E -- Tidak --> E1[Tampilkan error validasi atau 403] --> D
    E -- Ya --> F[Server menghitung total: 45% fungsi + 20% kode + 20% UI/UX + 15% kreatif]
    F --> G[Server menyimpan atau memperbarui Grade]
    G --> H{Publikasikan nilai kelas?}
    H -- Belum --> I[Mahasiswa melihat halaman nilai terkunci]
    H -- Ya --> J[Mahasiswa melihat nilai pribadi dan daftar nilai kelas<br/>tanpa catatan privat dosen]
    I --> K[Dosen memilih Export Excel per sesi]
    J --> K
    K --> L{Request valid oleh dosen pemilik?}
    L -- Tidak --> L1[Respons 403] --> Z([Selesai])
    L -- Ya --> M[Server menyusun rekap .xlsx tanpa dosen_note lalu mengunduhkan]
    M --> N{Dosen melakukan reset password atau hapus akun mahasiswa?}
    N -- Ya --> O[Server memproses aksi dan mencatat audit_logs]
    N -- Tidak --> Z
    O --> Z
```

## Catatan Ekspor

- Seluruh diagram di atas dapat dirender di Mermaid Live Editor, GitHub, VS Code (ekstensi Mermaid), atau VS Code preview Markdown.
- Folder `docs/02_Rancangan_Sistem/Diagram/` sengaja dibiarkan kosong (belum ada ekspor SVG/PNG) karena `mmdc`/Mermaid CLI tidak tersedia di lingkungan ini. Mermaid di Markdown adalah sumber utama dan tidak ada diagram yang dikarang terpisah dari source code.
