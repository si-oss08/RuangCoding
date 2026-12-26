# Diagram Mermaid — EventRuangCoding

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventRuangCoding |
| Versi dokumen | `2.0` |
| Tanggal | 23 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`, `docs/02_Rancangan_Sistem/rancangan-sistem.md`, `routes/web.php`, `app/Models/`, `app/Services/` |

> Seluruh diagram berikut ditulis dalam blok `mermaid` dan mengikuti model domain event aktual: `users`, `events`, `event_registrations`, `submissions`, `scores`, dan `audit_logs`. Ekspor SVG/PNG belum dilakukan karena tool `mmdc` tidak terpasang; sintaks menggunakan fitur standar Mermaid yang didukung GitHub dan Mermaid Live.

## 1. DFD Diagram Konteks

Diagram konteks menunjukkan batas sistem **EventRuangCoding** serta arus data utama antara tiga aktor (Pengunjung Publik, Penyelenggara, Peserta), penyimpanan audit, dan penyimpanan ZIP privat.

```mermaid
flowchart LR
    P(("Pengunjung Publik"))
    O(("Penyelenggara"))
    S(("Peserta"))

    SYS["EventRuangCoding<br/>Platform Event dan Kompetisi Coding"]
    LOG[("Audit Log")]
    FS[("Penyimpanan Privat ZIP")]

    P -->|"Lihat beranda, katalog, detail, peringkat"| SYS
    SYS -->|"Informasi event publik"| P

    S -->|"Registrasi akun, daftar event, kode check-in, karya"| SYS
    SYS -->|"Tiket, status check-in, skor pribadi, peringkat"| S

    O -->|"Data event, kontrol check-in, kehadiran, skor, reset password"| SYS
    SYS -->|"Kode check-in, daftar peserta, rekap, export"| O

    SYS -->|"Catatan tindakan penting"| LOG
    SYS -->|"Berkas ZIP privat"| FS
```

## 2. DFD Level 0

DFD level 0 memecah sistem menjadi tujuh proses utama: akun & autentikasi, katalog & event publik, manajemen event, pendaftaran & tiket, check-in & kehadiran, karya & penilaian, serta hasil, export & audit. Setiap proses membaca/menulis ke penyimpanan data `D1`–`D7`.

```mermaid
flowchart TB
    PUB(("Pengunjung Publik"))
    ORG(("Penyelenggara"))
    PST(("Peserta"))

    P1["1.0 Akun dan Autentikasi"]
    P2["2.0 Katalog dan Event Publik"]
    P3["3.0 Manajemen Event"]
    P4["4.0 Pendaftaran dan Tiket"]
    P5["5.0 Check-in dan Kehadiran"]
    P6["6.0 Karya dan Penilaian"]
    P7["7.0 Hasil, Export, dan Audit"]

    D1[("D1 users")]
    D2[("D2 events")]
    D3[("D3 event_registrations")]
    D4[("D4 submissions")]
    D5[("D5 scores")]
    D6[("D6 audit_logs")]
    D7[("D7 berkas ZIP privat")]

    PUB --> P2
    ORG --> P1
    PST --> P1
    P1 --> D1

    P2 --> D2
    P2 --> D3

    ORG --> P3
    P3 --> D2

    PST --> P4
    P4 --> D2
    P4 --> D3

    ORG --> P5
    PST --> P5
    P5 --> D2
    P5 --> D3
    P5 --> D6

    PST --> P6
    ORG --> P6
    P6 --> D4
    P6 --> D5
    P6 --> D6
    P6 --> D7

    ORG --> P7
    PST --> P7
    P7 --> D3
    P7 --> D5
    P7 --> D6
```

## 3. ERD

ERD berikut memuat enam entitas domain utama beserta kunci dan relasinya. Satu pengguna hanya boleh memiliki satu pendaftaran per event (unik `event_id + user_id`), satu pendaftaran maksimal satu karya, dan satu pendaftaran maksimal satu skor.

```mermaid
erDiagram
    USERS ||--o{ EVENTS : "menyelenggarakan"
    USERS ||--o{ EVENT_REGISTRATIONS : "mendaftar"
    EVENTS ||--o{ EVENT_REGISTRATIONS : "memiliki"
    EVENT_REGISTRATIONS ||--o| SUBMISSIONS : "mengirim"
    EVENT_REGISTRATIONS ||--o| SCORES : "dinilai"
    USERS ||--o{ SCORES : "scored_by"
    USERS ||--o{ AUDIT_LOGS : "actor_id"

    USERS {
        int id PK
        string name
        string email
        string npm
        string role
        string password
        boolean must_change_password
    }

    EVENTS {
        int id PK
        int penyelenggara_id FK
        string title
        string slug
        string category
        text description
        string venue
        string mode
        datetime starts_at
        datetime ends_at
        datetime registration_deadline
        int quota
        string status
        string event_code
        boolean is_competition
        datetime submission_deadline
        boolean is_result_published
        string checkin_code
        datetime checkin_opened_at
        datetime checkin_closes_at
        int late_threshold_minutes
    }

    EVENT_REGISTRATIONS {
        int id PK
        int event_id FK
        int user_id FK
        string ticket_code
        string status
        datetime registered_at
        datetime cancelled_at
        datetime checked_in_at
        string attendance_status
        datetime attendance_verified_at
    }

    SUBMISSIONS {
        int id PK
        int event_registration_id FK
        string title
        text description
        string live_url
        string repo_url
        string zip_path
        string zip_original_name
        int zip_size
        datetime submitted_at
    }

    SCORES {
        int id PK
        int event_registration_id FK
        int innovation
        int functionality
        int code_quality
        int presentation
        decimal total
        text private_note
        text participant_feedback
        int scored_by FK
    }

    AUDIT_LOGS {
        int id PK
        int actor_id FK
        string action
        string auditable_type
        int auditable_id
        json meta
    }
```

## 4. Use Case Diagram

Use case utama dikelompokkan per aktor. Pengunjung Publik hanya mengakses fitur baca publik; Penyelenggara mengelola event, check-in, peserta, penilaian, hasil, dan export; Peserta mengelola pendaftaran, tiket, check-in, serta karya. Seluruh aksi pengelolaan dibatasi kepemilikan event/pendaftaran.

```mermaid
flowchart LR
    PUB(("Pengunjung Publik"))
    ORG(("Penyelenggara"))
    PST(("Peserta"))

    subgraph SISTEM["Sistem EventRuangCoding"]
        UC01["Lihat beranda dan statistik"]
        UC02["Lihat katalog dan filter event"]
        UC03["Lihat detail event dan peringkat"]
        UC04["Registrasi akun peserta"]
        UC05["Login dan logout"]
        UC06["Ganti password"]
        UC07["Kelola event miliknya"]
        UC08["Terbitkan atau tarik event"]
        UC09["Atur kompetisi dan publikasi hasil"]
        UC10["Daftar event dan dapatkan tiket"]
        UC11["Batalkan pendaftaran"]
        UC12["Buka, rotasi, perpanjang, tutup check-in"]
        UC13["Lihat layar proyektor check-in"]
        UC14["Check-in dengan kode acara"]
        UC15["Pantau peserta dan status event"]
        UC16["Ubah kehadiran dan verifikasi"]
        UC17["Batalkan pendaftaran peserta"]
        UC18["Reset password peserta terkait"]
        UC19["Kirim atau perbarui karya kompetisi"]
        UC20["Unduh ZIP karya privat"]
        UC21["Simpan atau perbarui skor"]
        UC22["Lihat hasil dan umpan balik pribadi"]
        UC23["Export rekap xlsx tanpa catatan privat"]
    end

    PUB --> UC01
    PUB --> UC02
    PUB --> UC03
    PUB --> UC04
    PUB --> UC05

    PST --> UC05
    PST --> UC06
    PST --> UC10
    PST --> UC11
    PST --> UC14
    PST --> UC19
    PST --> UC20
    PST --> UC22
    PST --> UC03

    ORG --> UC05
    ORG --> UC06
    ORG --> UC07
    ORG --> UC08
    ORG --> UC09
    ORG --> UC12
    ORG --> UC13
    ORG --> UC15
    ORG --> UC16
    ORG --> UC17
    ORG --> UC18
    ORG --> UC20
    ORG --> UC21
    ORG --> UC23
    ORG --> UC03
```

## 5. Class Diagram

Class diagram memetakan model Eloquent, service domain, dan relasi ketergantungan utama. Method bisnis kritis berada di service (`CheckinService`, `EventRegistrationService`, `SubmissionService`, `ScoringService`, `CodeService`), sedangkan aturan kepemilikan berada di Policy.

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string npm
        +string role
        +isPenyelenggara() bool
        +isPeserta() bool
    }

    class Event {
        +int id
        +int penyelenggara_id
        +string title
        +string slug
        +string category
        +string mode
        +string status
        +string event_code
        +bool is_competition
        +bool is_result_published
        +datetime starts_at
        +datetime ends_at
        +datetime registration_deadline
        +datetime submission_deadline
        +int late_threshold_minutes
        +registrationOpen() bool
        +isCheckinOpen() bool
        +remainingCheckinSeconds() int
        +isLateNow() bool
        +canAcceptSubmission() bool
    }

    class EventRegistration {
        +int id
        +int event_id
        +int user_id
        +string ticket_code
        +string status
        +string attendance_status
        +datetime registered_at
        +datetime cancelled_at
        +datetime checked_in_at
        +datetime attendance_verified_at
        +isActive() bool
        +isCheckedIn() bool
        +canBeCancelled() bool
    }

    class Submission {
        +int id
        +int event_registration_id
        +string title
        +text description
        +string live_url
        +string repo_url
        +string zip_path
        +string zip_original_name
        +int zip_size
        +datetime submitted_at
    }

    class Score {
        +int id
        +int event_registration_id
        +int innovation
        +int functionality
        +int code_quality
        +int presentation
        +decimal total
        +text private_note
        +text participant_feedback
        +int scored_by
    }

    class AuditLog {
        +int id
        +int actor_id
        +string action
        +string auditable_type
        +int auditable_id
        +json meta
    }

    class CodeService {
        +eventCode() string
        +checkinCode() string
        +ticketCode() string
    }

    class CheckinService {
        +open(event, duration, threshold) Event
        +checkIn(registration, code) EventRegistration
        +extend(event, minutes) Event
        +rotate(event) Event
        +close(event) Event
    }

    class EventRegistrationService {
        +register(event, user) EventRegistration
        +cancel(registration) void
    }

    class SubmissionService {
        +store(registration, data, zipPath) void
    }

    class ScoringService {
        +calculate(innovation, functionality, quality, presentation) float
        +breakdown(innovation, functionality, quality, presentation) array
    }

    User "1" --> "0..*" Event : menyelenggarakan
    User "1" --> "0..*" EventRegistration : mendaftar
    Event "1" --> "0..*" EventRegistration : memiliki
    EventRegistration "1" --> "0..1" Submission : mengirim
    EventRegistration "1" --> "0..1" Score : dinilai
    User "1" --> "0..*" Score : scored_by
    User "1" --> "0..*" AuditLog : actor_id

    CheckinService ..> Event
    CheckinService ..> EventRegistration
    CheckinService ..> CodeService
    EventRegistrationService ..> Event
    EventRegistrationService ..> EventRegistration
    EventRegistrationService ..> CodeService
    SubmissionService ..> EventRegistration
    SubmissionService ..> Submission
    ScoringService ..> Score
```

## 6. Activity Diagram — Pendaftaran dan Check-in

Activity diagram ini menggambarkan alur peserta mendaftar event, memperoleh tiket `TIX-XXXXXXXX`, lalu check-in dengan kode `CHK-XXXXXX`. Semua keputusan waktu dan validasi kode dijalankan di server.

```mermaid
flowchart TD
    A([Mulai]) --> B["Peserta membuka detail event"]
    B --> C{"Event publik dan pendaftaran dibuka?"}
    C -- Tidak --> X["Tampilkan pesan pendaftaran ditutup"]
    C -- Ya --> D{"Kuota tersedia dan belum terdaftar aktif?"}
    D -- Tidak --> Y["Tolak pendaftaran"]
    D -- Ya --> E["Buat event_registrations confirmed dengan ticket_code TIX-XXXXXXXX"]
    E --> F["Tampilkan tiket digital peserta"]
    F --> G["Penyelenggara membuka check-in: CHK-XXXXXX, status event ongoing"]
    G --> H["Peserta memasukkan kode check-in"]
    H --> I{"Pendaftaran aktif dan check-in terbuka?"}
    I -- Tidak --> Z["Tolak check-in"]
    I -- Ya --> J{"Kode cocok?"}
    J -- Tidak --> Z
    J -- Ya --> K{"Sudah check-in?"}
    K -- Ya --> L["Kembalikan data tanpa perubahan"]
    K -- Tidak --> M{"Waktu check-in lewat late_threshold_minutes?"}
    M -- Ya --> N["attendance_status = terlambat dan checked_in_at = now"]
    M -- Tidak --> O["attendance_status = hadir dan checked_in_at = now"]
    N --> P([Selesai])
    O --> P
    L --> P
    X --> P
    Y --> P
    Z --> P
```

## 7. Activity Diagram — Karya Kompetisi, Penilaian, dan Hasil

Activity diagram ini mencakup pengumpulan karya (validasi URL `http`/`https` dan ZIP `.zip` maksimal 10 MB), penyimpanan ZIP privat, penilaian empat komponen 25/35/20/20 di server, publikasi hasil, dan export `.xlsx` tanpa `private_note`.

```mermaid
flowchart TD
    A([Mulai]) --> B{"Event kompetisi, pendaftaran confirmed, batas karya belum lewat?"}
    B -- Tidak --> X["Tolak pengumpulan karya"]
    B -- Ya --> C["Peserta mengisi judul, deskripsi, live_url, repo_url, ZIP opsional"]
    C --> D{"URL http/https dan ZIP .zip maks 10 MB valid?"}
    D -- Tidak --> Y["Tampilkan error validasi"]
    D -- Ya --> E{"Ada ZIP?"}
    E -- Ya --> F["Simpan ZIP privat dengan nama acak 40 karakter di disk local"]
    E -- Tidak --> G["Simpan atau perbarui Submission per pendaftaran"]
    F --> G
    G --> H["Penyelenggara mengisi empat komponen skor 0-100, catatan privat, umpan balik"]
    H --> I["Server menghitung total 25/35/20/20 dan menyimpan Score"]
    I --> J{"Hasil dipublikasikan?"}
    J -- Belum --> K["Hasil terkunci untuk peserta"]
    J -- Ya --> L["Hasil peserta dan papan peringkat tampil tanpa private_note"]
    L --> M["Penyelenggara export rekap .xlsx tanpa private_note"]
    K --> N([Selesai])
    M --> N
    X --> N
    Y --> N
```

## 8. Sequence Diagram — Check-in Peserta

Sequence diagram check-in menunjukkan validasi berlapis: `CheckinRequest` (validasi input + rate limit 5 percobaan/60 detik), `EventRegistrationPolicy::updateOwn`, dan `CheckinService` (status pendaftaran, status check-in, kecocokan kode, penentuan `hadir`/`terlambat`).

```mermaid
sequenceDiagram
    autonumber
    actor Peserta
    participant UI as Halaman Tiket
    participant Req as CheckinRequest
    participant Ctrl as TicketController
    participant Gate as EventRegistrationPolicy
    participant Svc as CheckinService
    participant DB as Basis Data

    Peserta->>UI: Isi kode CHK-XXXXXX dan submit
    UI->>Req: POST /peserta/tiket/{registration}/checkin
    Req->>Req: Validasi kode dan rate limit 5 percobaan per 60 detik
    Req->>Ctrl: checkIn(request, registration)
    Ctrl->>Gate: authorize updateOwn
    Gate-->>Ctrl: izin atau 403
    Ctrl->>Svc: checkIn(registration, kode)
    Svc->>DB: Ambil event dan pendaftaran
    Svc->>Svc: Cek pendaftaran aktif, check-in terbuka, hash_equals kode
    alt Kode salah atau check-in tertutup
        Svc-->>Ctrl: 422 pesan error
        Ctrl-->>UI: Redirect dengan error validasi
    else Kode benar dan sudah check-in
        Svc-->>Ctrl: registration tanpa perubahan
        Ctrl-->>UI: Redirect flash berhasil
    else Kode benar dan belum check-in
        Svc->>Svc: Tentukan hadir atau terlambat via isLateNow()
        Svc->>DB: Update checked_in_at dan attendance_status
        Svc-->>Ctrl: registration terbaru
        Ctrl-->>UI: Redirect flash berhasil
    end
    UI-->>Peserta: Tampilkan status kehadiran terbaru
```

## 9. Sequence Diagram — Karya, Penilaian, dan Privasi Skor

Sequence diagram ini menunjukkan alur pengiriman karya beserta ZIP privat, penyimpanan skor oleh penyelenggara, dan penjagaan `private_note` agar tidak pernah dikirim ke peserta atau export.

```mermaid
sequenceDiagram
    autonumber
    actor Peserta
    actor Penyelenggara
    participant Submit as SubmissionController
    participant SReq as SubmissionRequest
    participant SSvc as SubmissionService
    participant FS as Disk local
    participant ScoreCtrl as ScoreController
    participant Scoring as ScoringService
    participant DB as Basis Data

    Peserta->>Submit: POST /peserta/karya/{registration}
    Submit->>Submit: authorize updateOwn dan cek batas waktu karya
    Submit->>SReq: Validasi judul, URL http/https, ZIP .zip maks 10 MB
    alt Ada ZIP
        SReq->>FS: storeAs submissions/zip/random40.zip
        FS-->>SReq: zip_path tersimpan privat
    end
    SReq->>SSvc: store(registration, data, zipPath)
    SSvc->>DB: updateOrCreate Submission per event_registration_id
    SSvc-->>Submit: karya tersimpan
    Submit-->>Peserta: Redirect flash karya berhasil terkirim

    Penyelenggara->>ScoreCtrl: POST /penyelenggara/registrasi/{registration}/skor
    ScoreCtrl->>ScoreCtrl: authorize manage dan cek is_competition
    ScoreCtrl->>Scoring: calculate(innovation, functionality, code_quality, presentation)
    Scoring-->>ScoreCtrl: total dibulatkan 2 desimal
    ScoreCtrl->>DB: updateOrCreate Score termasuk private_note dan scored_by
    ScoreCtrl-->>Penyelenggara: Redirect flash total skor

    Note over DB,Peserta: Halaman hasil peserta memilih kolom tanpa private_note dan hanya setelah is_result_published = true
```

## 10. State Diagram — Status Event

Status event mengikuti alur `draft → published → ongoing → completed/cancelled`. `togglePublish` hanya mengizinkan `draft` ↔ `published`; pembukaan check-in mengubah status menjadi `ongoing`; form edit event dapat menetapkan status lanjutan untuk event yang sudah ada.

```mermaid
stateDiagram-v2
    [*] --> draft
    draft --> published : terbitkan
    published --> draft : tarik ke draft
    published --> ongoing : buka check-in
    ongoing --> completed : selesai via edit event
    published --> cancelled : batalkan via edit event
    ongoing --> cancelled : batalkan via edit event
    completed --> [*]
    cancelled --> [*]
```

## 11. Pemetaan Diagram ke Kebutuhan

| Diagram | Kebutuhan / Aturan Terkait |
| --- | --- |
| DFD Konteks & Level 0 | F-01–F-32, BR-01, BR-15 |
| ERD | F-09, F-13, F-25–F-28, BR-03, BR-04, BR-09, BR-11 |
| Use Case | F-01–F-32, NF-01 |
| Class Diagram | F-09, F-13–F-20, F-26–F-28, BR-06, BR-07, BR-11 |
| Activity Pendaftaran & Check-in | F-13–F-20, BR-04–BR-08 |
| Activity Karya & Penilaian | F-26–F-31, BR-09–BR-13 |
| Sequence Check-in | F-16–F-20, NF-02, NF-03, BR-06, BR-07 |
| Sequence Karya, Penilaian, Privasi | F-26–F-31, NF-04, NF-06, BR-09–BR-13 |
| State Diagram Event | F-11, F-12, F-16, BR-02, BR-03 |
