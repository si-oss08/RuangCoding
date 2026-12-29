# Analisis Kebutuhan — EventRuangCoding

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventRuangCoding |
| Versi dokumen | `2.0` |
| Tanggal | 23 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `README.md`, `AGENTS.md`, `routes/web.php`, `app/`, `database/migrations/2026_12_23_000001_convert_to_event_domain.php`, `DESIGN.md` |

> Dokumen ini disusun berdasarkan source code domain event yang berjalan saat ini. Seluruh istilah, aktor, entitas, aturan, dan alur mengikuti implementasi **EventRuangCoding** (platform manajemen event dan kompetisi coding), bukan domain aplikasi sebelumnya.

## 1. Pendahuluan

### 1.1 Latar Belakang

Penyelenggaraan event teknologi kampus (seminar, workshop, hackathon, kompetisi coding, bootcamp, dan meetup) membutuhkan satu kanal untuk menerbitkan informasi acara, membuka pendaftaran berkuota, mengelola kehadiran saat acara berlangsung, mengumpulkan karya peserta kompetisi, menilai karya secara seragam, serta memublikasikan hasil dan merekap datanya. Proses manual melalui pesan, spreadsheet, dan formulir terpisah rawan data ganda, tiket tidak terkontrol, kehadiran tidak sinkron, tautan karya tersebar, serta catatan internal penilai bocor ke peserta.

**EventRuangCoding** adalah platform web manajemen event dan kompetisi coding. Penyelenggara membuat event, menerbitkannya ke katalog publik, membuka pendaftaran dengan kuota dan batas waktu, membuka check-in memakai kode acak `CHK-XXXXXX`, memantau peserta, menilai karya kompetisi dengan komposisi **25% Inovasi, 35% Fungsionalitas, 20% Kualitas Kode, 20% Presentasi**, lalu memublikasikan hasil. Peserta mendaftar untuk memperoleh tiket digital `TIX-XXXXXXXX`, check-in saat acara, mengirim karya (judul, tautan demo, tautan repository, dan ZIP opsional privat), serta melihat skor dan papan peringkat setelah hasil dipublikasikan. Pengunjung publik dapat melihat katalog dan detail event tanpa login.

Solusi web monolitik dipilih karena seluruh aturan waktu (batas pendaftaran, check-in, keterlambatan, batas karya) dan otorisasi kepemilikan data dapat ditegakkan di server, sementara antarmuka Blade + Tailwind CSS 4 + Alpine.js + Vite 8 cukup ringan untuk lokal maupun shared hosting.

### 1.2 Identifikasi Masalah

| No | Masalah | Dampak | Kebutuhan terkait |
| ---: | --- | --- | --- |
| 1 | Informasi event tersebar dan pendaftaran manual | Peserta kesulitan menemukan event; panitia mencatat pendaftar berulang | F-01, F-02, F-03, F-13 |
| 2 | Data pendaftar ganda dan kuota tidak terkontrol | Kapasitas acara terlampaui dan tiket tidak unik | F-13, F-14, BR-04 |
| 3 | Kehadiran dicatat di kertas atau aplikasi terpisah | Rekap kehadiran tidak sinkron dengan tiket dan waktu acara | F-15, F-16, F-20, F-21, BR-06, BR-07 |
| 4 | Kode check-in mudah bocor dan tidak dapat diganti saat acara | Peserta lain dapat memakai kode lama atau menyebarkannya | F-16, F-17, F-18, BR-06, BR-07 |
| 5 | Karya kompetisi dikirim lewat pesan dan tautan tanpa validasi | Berkas ZIP terekspos publik, tautan tidak aman, versi karya ganda | F-26, F-27, BR-09, BR-10 |
| 6 | Penilaian dihitung manual dengan empat komponen berbobot | Selisih hitung dan proses penilaian lambat | F-28, BR-11 |
| 7 | Catatan internal penilai dan hasil kompetisi terlihat sebelum waktunya | Privasi penilaian bocor dan peserta membandingkan skor dini | F-29, F-30, F-31, BR-12, BR-13 |
| 8 | Akses lintas peran atau lintas pemilik event tidak dibatasi | Pengguna dapat membuka atau mengubah data event/peserta lain | F-22, F-23, F-24, F-25, NF-01, BR-01, BR-14 |
| 9 | Tindakan penting tidak tercatat | Pembukaan/rotasi check-in dan reset password sulit ditelusuri | F-32, BR-15 |

### 1.3 Tujuan

1. Menyediakan katalog event publik yang jelas untuk tiga aktor: Pengunjung Publik, Penyelenggara, dan Peserta.
2. Membatasi pengelolaan event dan peserta hanya untuk penyelenggara pemilik event melalui middleware peran, Policy, dan Form Request.
3. Menegakkan seluruh aturan waktu di server: batas pendaftaran, pembukaan/penutupan check-in, ambang terlambat, perpanjangan, dan batas pengumpulan karya.
4. Menyediakan tiket digital `TIX-XXXXXXXX` dan check-in dengan kode `CHK-XXXXXX` yang dapat dirotasi, diperpanjang, dan ditutup.
5. Menyimpan karya kompetisi beserta ZIP privat berukuran maksimal 10 MB dengan nama acak 40 karakter.
6. Menghitung total skor kompetisi di server dengan bobot **25/35/20/20** dan menjaga catatan privat penilai (`scores.private_note`) tetap privat.
7. Menyediakan publikasi hasil, papan peringkat, export rekap `.xlsx` tanpa catatan privat, audit log, serta verifikasi otomatis.

### 1.4 Manfaat

| Aktor | Manfaat |
| --- | --- |
| Pengunjung Publik | Melihat beranda, katalog event dengan filter, detail event, dan papan peringkat kompetisi yang sudah dipublikasikan tanpa akun |
| Penyelenggara | Membuat dan menerbitkan event, mengelola kuota dan pendaftar, membuka/mengatur check-in, menilai karya, memublikasikan hasil, mereset password peserta, dan mengekspor rekap |
| Peserta | Mendaftar event, memperoleh tiket digital, check-in dengan kode acara, mengirim karya kompetisi, dan melihat skor pribadi serta peringkat setelah hasil dipublikasikan |
| Penyelenggara event | Memiliki arsip data event, audit tindakan penting, dan rekap Excel yang konsisten |

### 1.5 Ruang Lingkup

| Termasuk | Tidak termasuk |
| --- | --- |
| Beranda publik, katalog event (`/events`), detail event per slug, papan peringkat kompetisi terpublikasi | API publik terpisah, aplikasi mobile native, dan integrasi pihak ketiga |
| Registrasi peserta publik (role dipaksa `peserta`), login NPM/email, logout, ganti password wajib | Administrator web, manajemen pengguna lintas peran melalui antarmuka, dan login sosial |
| Manajemen event oleh penyelenggara: buat, ubah, hapus, terbitkan/tarik, atur kompetisi | Pembayaran, invoice, dan gateway pembayaran |
| Tiket digital `TIX-XXXXXXXX`, pembatalan sebelum event mulai, pendaftaran ulang | Email transaksional, verifikasi email, dan pemulihan password lewat email |
| Check-in `CHK-XXXXXX` dengan pembukaan, mode proyektor, rotasi, perpanjangan, penutupan, dan polling 12 detik | Alat pemindai QR/NFC dan perangkat keras absensi |
| Pemantauan peserta, perubahan status kehadiran, verifikasi kehadiran, pembatalan oleh penyelenggara | Forum diskusi, chat, dan siaran langsung |
| Pengumpulan karya kompetisi dan unduhan ZIP privat | Pemindaian antivirus eksternal, transcoding, dan object storage cloud |
| Penilaian 25/35/20/20, publikasi hasil, papan peringkat, export `.xlsx`, audit log | Analitik lanjutan dan integrasi sistem akademik |
| Halaman error 403/404/500 dan header keamanan | Antarmuka administrasi teknis berbasis web |

### 1.6 Gambaran Umum Sistem

EventRuangCoding adalah aplikasi web monolitik **Laravel 13** (PHP 8.3+) dengan **Blade + Tailwind CSS 4 + Alpine.js + Vite 8**, basis data **MySQL/MariaDB** (lokal `ruang_ngoding`) dan **SQLite in-memory** untuk tes otomatis. UI berbahasa Indonesia, zona waktu `Asia/Jakarta`, locale `id`, fallback `en`, faker `id_ID`. Tema visual **Kraft Editorial** (token `kraft`, `kraftdark`, `paper`, `ink`, `volt`; font lokal Anton, Plus Jakarta Sans, JetBrains Mono).

Tiga aktor:

1. **Pengunjung Publik** — tanpa login; mengakses beranda, katalog, detail event, dan papan peringkat yang dipublikasikan.
2. **Penyelenggara** — akun dengan `role = penyelenggara`; dibuat hanya melalui perintah Artisan `php artisan app:make-penyelenggara <email> "<nama>"`, tidak melalui registrasi publik.
3. **Peserta** — akun dengan `role = peserta`; registrasi publik selalu memaksa peran ini dan kolom `role` sengaja tidak mass-assignable.

Tidak ada peran administrator web. Akun demo lokal (`DemoLocalSeeder`, menolak `production`): penyelenggara `penyelenggara@eventruangcoding.test` / `penyelenggara123` (Hendra Wijaya), peserta NPM `24105111001` / `peserta123` (Peserta Demo) atau `peserta@eventruangcoding.test`, serta peserta kedua NPM `24105111002` / `peserta123` (Rani Pratama).

### 1.7 Pernyataan Kebutuhan (SRS)

| Jenis | Jumlah | Rentang ID |
| --- | ---: | --- |
| Kebutuhan fungsional (F) | 32 | `F-01`–`F-32` |
| Kebutuhan non-fungsional (NF) | 10 | `NF-01`–`NF-10` |
| Aturan bisnis (BR) | 15 | `BR-01`–`BR-15` |

Rincian setiap kebutuhan ada pada bagian 3–5 dan digunakan secara konsisten di `rancangan-sistem.md` serta `diagram-mermaid.md`.

## 2. Aktor dan Hak Akses

| Aktor | Autentikasi | Peran (`role`) | Hak Akses Utama |
| --- | --- | --- | --- |
| Pengunjung Publik | Tidak | — | Beranda, katalog event, detail event berstatus `published`/`ongoing`/`completed`, papan peringkat kompetisi terpublikasi, halaman login/registrasi |
| Penyelenggara | Ya | `penyelenggara` | Dasbor event miliknya; buat/ubah/hapus event miliknya; terbitkan/tarik event; atur kompetisi dan publikasi hasil; buka/proyektor/rotasi/perpanjang/tutup check-in; monitoring, ubah kehadiran, verifikasi, batalkan pendaftaran; nilai karya; reset password peserta terkait event miliknya; export `.xlsx` event miliknya |
| Peserta | Ya | `peserta` | Dasbor peserta; daftar event dan membatalkan pendaftaran sebelum event mulai; tiket digital dan check-in; kirim/perbarui karya pada event kompetisi; unduh ZIP karya sendiri; lihat hasil dan papan peringkat setelah dipublikasikan |

Pembatasan lintas peran:

- Middleware `auth` melindungi area login; `role:penyelenggara` dan `role:peserta` menolak peran lain dengan **403**.
- `EventPolicy` membatasi lihat/ubah/hapus/kelola/publikasi hasil/export hanya untuk penyelenggara pemilik `events.penyelenggara_id`.
- `EventRegistrationPolicy` membatasi kepemilikan pendaftaran peserta dan pengelolaan oleh penyelenggara event terkait.
- `SubmissionPolicy` membatasi unduhan ZIP dan perubahan karya sesuai pemilik pendaftaran dan penyelenggara event terkait.
- `ScorePolicy` membatasi pembuatan/pengelolaan skor dan akses catatan privat hanya oleh penyelenggara event terkait.
- Reset password peserta oleh penyelenggara hanya berlaku untuk akun `peserta` yang memiliki pendaftaran pada event milik penyelenggara tersebut (`AkunController::authorizePeserta`).

## 3. Kebutuhan Fungsional

### 3.1 Modul Publik dan Akun

| ID | Kebutuhan | Aktor | Prioritas |
| --- | --- | --- | --- |
| F-01 | Beranda publik menampilkan branding **EVENT RuangCoding**, ringkasan statistik (jumlah event publik, peserta terkonfirmasi, event kompetisi publik), maksimal 3 event unggulan berstatus publik, dan ajakan masuk/daftar | Pengunjung Publik | Tinggi |
| F-02 | Katalog `/events` menampilkan hanya event berstatus `published`, `ongoing`, atau `completed`, dengan filter pencarian `q` (judul/lokasi/kategori), filter kategori (`Seminar`, `Workshop`, `Hackathon`, `Kompetisi`, `Bootcamp`, `Meetup`), dan urutan `ongoing` → `published` → `completed` lalu waktu mulai | Pengunjung Publik | Tinggi |
| F-03 | Detail event `/events/{slug}` hanya dapat diakses untuk event publik; event `draft`/`cancelled` mengembalikan 404; menampilkan data event, penyelenggara, jumlah peserta aktif, tiket/status pendaftaran peserta yang login, dan papan peringkat kompetisi hanya bila `is_result_published = true` | Pengunjung Publik, Peserta | Tinggi |
| F-04 | Registrasi publik membuat akun peserta dengan validasi nama, email unik, dan password minimal 8 karakter beserta konfirmasi; ID Peserta (NPM) dibuat otomatis unik oleh server dan kolom `role` dipaksa `peserta`. Akun penyelenggara hanya dibuat melalui perintah Artisan `app:make-penyelenggara` | Pengunjung Publik, Operator teknis | Tinggi |
| F-05 | Login memakai NPM (peserta) atau email (penyelenggara), mendukung `remember`, meregenerasi sesi, menolak kredensial salah dengan pesan Bahasa Indonesia, dan logout menginvalidasi sesi serta token CSRF | Pengunjung Publik, Penyelenggara, Peserta | Tinggi |
| F-06 | Akun dengan `must_change_password = true` wajib diarahkan ke halaman ganti password setelah login; pengguna terautentikasi dapat mengganti password dengan verifikasi password saat ini dan password baru minimal 8 karakter | Penyelenggara, Peserta | Tinggi |
| F-07 | Halaman error 403, 404, dan 500 ditampilkan konsisten berbahasa Indonesia dengan tombol kembali ke beranda | Semua aktor | Sedang |

### 3.2 Modul Manajemen Event oleh Penyelenggara

| ID | Kebutuhan | Aktor | Prioritas |
| --- | --- | --- | --- |
| F-08 | Dasbor penyelenggara menampilkan daftar event miliknya beserta jumlah peserta aktif, jumlah check-in, dan jumlah karya, diurutkan dari waktu mulai terbaru | Penyelenggara | Tinggi |
| F-09 | Penyelenggara membuat event dengan judul, kategori, mode (`offline|online|hybrid`), lokasi/platform, deskripsi, waktu mulai, waktu selesai, batas pendaftaran, kuota opsional, status awal (`draft`/`published`), penanda kompetisi, dan batas pengumpulan karya untuk kompetisi; server membuat `slug` unik dan `event_code` `EVT-XXXXXX` unik | Penyelenggara | Tinggi |
| F-10 | Penyelenggara mengubah atau menghapus event miliknya; `slug` dan `event_code` tidak berubah saat event diubah; menghapus event menghapus data terkait melalui cascade | Penyelenggara | Tinggi |
| F-11 | Penyelenggara menerbitkan event `draft` ke `published` atau menariknya kembali ke `draft`; event berstatus `ongoing`/`completed`/`cancelled` tidak dapat dikembalikan ke `draft` | Penyelenggara | Tinggi |
| F-12 | Untuk event kompetisi, penyelenggara mengatur `submission_deadline` dan memublikasikan/menarik `is_result_published`; event nonkompetisi tidak dapat memublikasikan hasil | Penyelenggara | Tinggi |

### 3.3 Modul Pendaftaran dan Tiket Digital

| ID | Kebutuhan | Aktor | Prioritas |
| --- | --- | --- | --- |
| F-13 | Peserta mendaftar event yang berstatus `published` dan belum melewati `registration_deadline`, selama kuota belum penuh; server membuat `ticket_code` `TIX-XXXXXXXX` unik dan status `confirmed`; pendaftaran ganda aktif ditolak | Peserta | Tinggi |
| F-14 | Peserta dapat membatalkan pendaftaran sebelum `events.starts_at`, sebelum check-in, dan selama event belum `ongoing`/`completed`/`cancelled`; pendaftaran batal dapat diaktifkan ulang dengan tiket baru selama syarat pendaftaran terpenuhi | Peserta | Tinggi |
| F-15 | Halaman tiket peserta menampilkan kode tiket, status pendaftaran/kehadiran, data event, aksi check-in (bila terbuka), form karya (bila kompetisi dan terbuka), serta hasil pribadi bila sudah dipublikasikan; endpoint status JSON dipolling 12 detik | Peserta | Tinggi |

### 3.4 Modul Check-in Kehadiran

| ID | Kebutuhan | Aktor | Prioritas |
| --- | --- | --- | --- |
| F-16 | Penyelenggara membuka check-in untuk event `published`/`ongoing` dengan durasi 5–1440 menit dan ambang terlambat 1–240 menit (default 15); server membuat kode `CHK-XXXXXX` unik, mengisi `checkin_opened_at` dan `checkin_closes_at`, serta mengubah status event menjadi `ongoing`; membuka ulang saat masih terbuka ditolak | Penyelenggara | Tinggi |
| F-17 | Layar proyektor penyelenggara menampilkan kode check-in aktif, sisa waktu dari server, jumlah peserta aktif, dan jumlah yang sudah check-in | Penyelenggara | Tinggi |
| F-18 | Penyelenggara dapat merotasi kode check-in saat masih terbuka; kode lama langsung tidak berlaku dan percobaan memakainya ditolak | Penyelenggara | Tinggi |
| F-19 | Penyelenggara dapat memperpanjang waktu check-in (1–240 menit per aksi) dan menutup check-in; penutupan mengosongkan kode dan mengisi `checkin_closes_at = now()` | Penyelenggara | Tinggi |
| F-20 | Peserta check-in pada tiketnya dengan kode `CHK-XXXXXX`; server membandingkan kode secara aman, menolak bila pendaftaran tidak aktif atau check-in tidak terbuka, menetapkan `hadir` atau `terlambat` berdasarkan `checkin_opened_at + late_threshold_minutes`, dan bersifat idempoten untuk peserta yang sudah check-in | Peserta | Tinggi |

### 3.5 Modul Pemantauan, Kehadiran, dan Akun Peserta

| ID | Kebutuhan | Aktor | Prioritas |
| --- | --- | --- | --- |
| F-21 | Halaman monitoring penyelenggara menampilkan daftar peserta `confirmed` beserta status kehadiran, verifikasi, karya, skor, dan tautan ZIP; endpoint status JSON menyediakan status event, status check-in, sisa detik, dan ringkasan jumlah untuk polling 12 detik | Penyelenggara | Tinggi |
| F-22 | Penyelenggara dapat menetapkan `attendance_status` (`belum_hadir`, `hadir`, `terlambat`, `tidak_hadir`, `izin`); status `hadir`/`terlambat` mengisi `checked_in_at` bila kosong, status lain mengosongkan `checked_in_at` | Penyelenggara | Tinggi |
| F-23 | Verifikasi kehadiran hanya mengubah `attendance_verified_at` (toggle terisi/kosong) dan tidak pernah mengubah `attendance_status` | Penyelenggara | Tinggi |
| F-24 | Penyelenggara dapat membatalkan pendaftaran peserta pada event miliknya dengan mengisi `status = cancelled` dan `cancelled_at = now()` | Penyelenggara | Sedang |
| F-25 | Penyelenggara dapat mereset password peserta yang terdaftar pada event miliknya; server menghasilkan password sementara acak, menyimpan hash, mengisi `must_change_password = true`, mencatat audit, dan menampilkan password sementara kepada penyelenggara | Penyelenggara | Tinggi |

### 3.6 Modul Karya Kompetisi

| ID | Kebutuhan | Aktor | Prioritas |
| --- | --- | --- | --- |
| F-26 | Peserta mengirim atau memperbarui satu karya per pendaftaran pada event kompetisi selama pendaftaran `confirmed`, status event `published`/`ongoing`, dan `submission_deadline` belum lewat; data: judul (maks. 150), deskripsi opsional (maks. 1000), `live_url` dan `repo_url` wajib `http://`/`https://` (maks. 500), ZIP opsional `.zip` maksimal 10 MB | Peserta | Tinggi |
| F-27 | ZIP disimpan privat di disk `local` (`storage/app/private/submissions/zip`) dengan nama acak 40 karakter + `.zip`; unduhan hanya melalui route `/peserta/zip/{submission}` yang diotorisasi `SubmissionPolicy::downloadZip` bagi pemilik atau penyelenggara event terkait | Peserta, Penyelenggara | Tinggi |

### 3.7 Modul Penilaian, Hasil, Export, dan Audit

| ID | Kebutuhan | Aktor | Prioritas |
| --- | --- | --- | --- |
| F-28 | Penyelenggara membuka form penilaian untuk pendaftaran event kompetisi miliknya dan menyimpan atau memperbarui satu skor per pendaftaran: Inovasi, Fungsionalitas, Kualitas Kode, Presentasi (masing-masing 0–100), total dihitung server, `private_note` dan `participant_feedback` opsional, serta `scored_by` diisi dari pengguna yang login | Penyelenggara | Tinggi |
| F-29 | Halaman hasil peserta hanya memuat event kompetisi `confirmed` dengan `is_result_published = true`; skor yang dimuat memakai pemilihan kolom eksplisit tanpa `private_note`; sebelum publikasi, hasil terkunci | Peserta | Tinggi |
| F-30 | Papan peringkat kompetisi terpublikasi ditampilkan di detail event publik dan halaman hasil peserta, diurutkan menurun berdasarkan `total`, memuat nama/NPM peserta dan total skor tanpa catatan privat | Pengunjung Publik, Peserta | Tinggi |
| F-31 | Penyelenggara mengunduh rekap `.xlsx` per event miliknya berisi data peserta `confirmed`, tiket, status pendaftaran/kehadiran, waktu check-in, verifikasi, karya, empat komponen skor, total skor, dan umpan balik peserta **tanpa** `private_note` | Penyelenggara | Tinggi |
| F-32 | Sistem mencatat `audit_logs` untuk tindakan penting: check-in dibuka, kode dirotasi, check-in diperpanjang, check-in ditutup, dan reset password peserta | Sistem | Sedang |

## 4. Kebutuhan Non-Fungsional

| ID | Kategori | Kebutuhan |
| --- | --- | --- |
| NF-01 | Keamanan otorisasi | Semua area terlindungi memakai kombinasi `auth`, middleware peran (`role:penyelenggara` / `role:peserta`), Policy kepemilikan (`EventPolicy`, `EventRegistrationPolicy`, `SubmissionPolicy`, `ScorePolicy`), Form Request, dan CSRF; akses lintas peran/pemilik ditolak 403 |
| NF-02 | Autentikasi dan sesi | Login dibatasi 5 percobaan per 60 detik per identifier+IP; check-in dibatasi 5 percobaan per 60 detik per pengguna+IP; sesi diregenerasi saat login, diinvalidasi saat logout, password minimal 8 karakter, password sementara memaksa pergantian; `role` tidak mass-assignable |
| NF-03 | Integritas waktu server | Seluruh perhitungan waktu (`registrationOpen`, `isCheckinOpen`, `remainingCheckinSeconds`, `isLateNow`, `canAcceptSubmission`, `canBeCancelled`) dihitung di server dengan zona waktu `Asia/Jakarta`; browser hanya menampilkan hitung mundur lokal dan polling status 12 detik |
| NF-04 | Privasi data | `scores.private_note` hanya dapat diakses/dikelola penyelenggara terkait; tidak pernah dikirim ke halaman peserta, endpoint publik, maupun rekap `.xlsx`; unduhan ZIP hanya lewat route ber-Policy; kolom skor peserta dipilih eksplisit |
| NF-05 | Header keamanan | Middleware `SecurityHeaders` menambahkan CSP (`default-src 'self'`, `frame-ancestors 'self'`, `base-uri 'self'`, `form-action 'self'`, pengecualian aset lokal/Vite saat environment `local`), `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, dan `Strict-Transport-Security` saat HTTPS |
| NF-06 | Validasi dan escaping | Semua input divalidasi Form Request dengan pesan Bahasa Indonesia; output Blade di-escape; URL karya hanya `http`/`https` dan dirender dengan `rel="noopener noreferrer"`; tidak memakai `{!! !!}` untuk input pengguna |
| NF-07 | Kinerja | Query daftar memakai eager loading dan `withCount`; polling JSON ringan memakai `Cache-Control: no-store`; aplikasi dapat berjalan pada shared hosting tanpa worker berat |
| NF-08 | Kompatibilitas | Laravel 13, PHP 8.3+, MySQL/MariaDB untuk aplikasi, SQLite in-memory untuk tes, Vite 8 untuk aset, `maatwebsite/excel` untuk `.xlsx`; font Anton, Plus Jakarta Sans, JetBrains Mono dibundel lokal tanpa CDN |
| NF-09 | Responsif dan aksesibilitas | Tampilan diuji untuk lebar 375, 768, dan 1280 px; tema **Kraft Editorial**; status selalu disertai teks (tidak hanya warna); fokus keyboard terlihat; modal logout `role="dialog"` dan dapat ditutup `Escape`; label Bahasa Indonesia |
| NF-10 | Pemeliharaan dan verifikasi | 66 tes feature lulus dengan 339 assertion (`php artisan test --compact`), format bersih dengan `vendor/bin/pint --dirty --format agent`, aset sukses dibangun dengan `npm run build`, serta 46 rute terdaftar (43 rute web aplikasi + 3 rute framework) |

## 5. Aturan Bisnis

| ID | Aturan Bisnis |
| --- | --- |
| BR-01 | Hanya ada tiga aktor: Pengunjung Publik, Penyelenggara, Peserta. Tidak ada administrator web. Registrasi publik selalu memaksa `role = peserta`; `role` bukan atribut mass-assignable. Akun penyelenggara hanya dibuat lewat `php artisan app:make-penyelenggara <email> "<nama>"`. |
| BR-02 | Event hanya terlihat publik bila `status` bernilai `published`, `ongoing`, atau `completed`; event `draft`/`cancelled` mengembalikan 404 pada detail publik dan tidak muncul di katalog/beranda. |
| BR-03 | Status event: `draft`, `published`, `ongoing`, `completed`, `cancelled`. `events.slug` dan `events.event_code` (`EVT-XXXXXX`) unik dan tidak berubah saat event diubah. `event_code` dan `ticket_code`/`checkin_code` memakai alfabet tanpa karakter ambigu (`ABCDEFGHJKLMNPQRSTUVWXYZ23456789`). |
| BR-04 | Pendaftaran hanya bila event berstatus `published`, `registration_deadline` belum lewat, kuota null atau jumlah pendaftaran `confirmed` masih di bawah kuota, dan peserta belum memiliki pendaftaran aktif pada event tersebut. Satu pengguna hanya satu baris pendaftaran per event (unik `event_id + user_id`). |
| BR-05 | Pembatalan pendaftaran oleh peserta hanya sebelum `events.starts_at`, belum check-in, pendaftaran masih `confirmed`, dan event belum `ongoing`/`completed`/`cancelled`. Pendaftaran ulang atas baris yang sama menghasilkan `ticket_code` baru dan mereset data check-in/kehadiran. |
| BR-06 | Check-in hanya dapat dibuka untuk event `published`/`ongoing` ketika tidak sedang terbuka. Durasi 5–1440 menit; ambang terlambat 1–240 menit (default 15). Check-in dianggap terbuka bila `checkin_code` ada, `checkin_closes_at` belum lewat, dan status event bukan `draft`/`cancelled`/`completed`. |
| BR-07 | Check-in peserta mensyaratkan pendaftaran `confirmed`, check-in terbuka, dan kode cocok (`hash_equals` case-insensitive). Status kehadiran ditetapkan server: `terlambat` bila waktu check-in melewati `checkin_opened_at + late_threshold_minutes`, selain itu `hadir`. Check-in berulang mengembalikan data tanpa mengubah status. Rotasi kode langsung membatalkan kode lama. |
| BR-08 | Penyelenggara boleh menetapkan `attendance_status` secara eksplisit (`belum_hadir`, `hadir`, `terlambat`, `tidak_hadir`, `izin`) dengan sinkronisasi `checked_in_at`; endpoint verifikasi hanya membalik `attendance_verified_at` dan tidak mengubah status kehadiran. |
| BR-09 | Pengumpulan karya hanya untuk event `is_competition = true`, pendaftaran `confirmed`, status event `published`/`ongoing`, dan `submission_deadline` belum lewat. Satu pendaftaran hanya punya satu karya (unik `event_registration_id`); pengiriman ulang memperbarui karya. ZIP maksimal 10 MB, hanya `.zip`, disimpan privat di disk `local` dengan nama acak 40 karakter. |
| BR-10 | `title` karya wajib maksimal 150 karakter; `description` opsional maksimal 1000 karakter; `live_url` dan `repo_url` wajib maksimal 500 karakter dan diawali `http://` atau `https://`. |
| BR-11 | Skor memiliki empat komponen bulat 0–100: `innovation` 25%, `functionality` 35%, `code_quality` 20%, `presentation` 20%. Total dihitung server dengan pembulatan 2 desimal, tidak pernah diambil dari input browser. Satu pendaftaran hanya punya satu skor yang dapat diperbarui. |
| BR-12 | Hasil kompetisi terkunci sampai `events.is_result_published = true`. Publikasi hasil hanya untuk event kompetisi dan dapat ditarik kembali. `scores.private_note` tidak boleh tampil di halaman peserta, papan peringkat, maupun rekap `.xlsx`; `participant_feedback` boleh tampil setelah publikasi. |
| BR-13 | Export `.xlsx` hanya dapat diunduh penyelenggara pemilik event; isi rekap memuat pendaftaran `confirmed` dan tidak pernah memuat `private_note`. |
| BR-14 | Reset password peserta oleh penyelenggara hanya untuk akun `peserta` yang memiliki pendaftaran pada minimal satu event milik penyelenggara tersebut. Password sementara dibuat acak, `must_change_password` diset `true`, dan tindakan dicatat di audit log. |
| BR-15 | Audit log mencatat pembukaan check-in, rotasi kode, perpanjangan, penutupan, dan reset password (aktor, aksi, objek, metadata). Endpoint polling status bersifat baca saja dan mengembalikan `Cache-Control: no-store`. |

## 6. Entitas Data dan Relasi

| Entitas | Tabel | Atribut Kunci | Relasi |
| --- | --- | --- | --- |
| Pengguna | `users` | `id`, `name`, `email` unik, `npm` unik opsional, `role` (`penyelenggara`/`peserta`, default `peserta`), `password`, `must_change_password` | HasMany `events` (sebagai penyelenggara), HasMany `event_registrations`, HasMany `scores` (`scored_by`), HasMany `audit_logs` (`actor_id`) |
| Event | `events` | `id`, `penyelenggara_id`, `title`, `slug` unik, `category`, `description`, `venue`, `mode`, `starts_at`, `ends_at`, `registration_deadline`, `quota`, `status`, `event_code` unik, `is_competition`, `submission_deadline`, `is_result_published`, `checkin_code`, `checkin_opened_at`, `checkin_closes_at`, `late_threshold_minutes` | BelongsTo `users`; HasMany `event_registrations`; HasMany `activeRegistrations` (`status = confirmed`) |
| Pendaftaran Event | `event_registrations` | `id`, `event_id`, `user_id`, `ticket_code` unik, `status`, `registered_at`, `cancelled_at`, `checked_in_at`, `attendance_status`, `attendance_verified_at`; unik `event_id + user_id` | BelongsTo `events`; BelongsTo `users`; HasOne `submissions`; HasOne `scores` |
| Karya | `submissions` | `id`, `event_registration_id` unik, `title`, `description`, `live_url`, `repo_url`, `zip_path`, `zip_original_name`, `zip_size`, `submitted_at` | BelongsTo `event_registrations` |
| Skor | `scores` | `id`, `event_registration_id` unik, `innovation`, `functionality`, `code_quality`, `presentation`, `total` decimal(5,2), `private_note`, `participant_feedback`, `scored_by` | BelongsTo `event_registrations`; BelongsTo `users` (penilai) |
| Audit Log | `audit_logs` | `id`, `actor_id`, `action`, `auditable_type`, `auditable_id`, `meta` JSON, timestamps | BelongsTo `users` (aktor) |

Tabel framework Laravel yang menyertai: `sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`. Migrasi konversi domain event (`2026_12_23_000001_convert_to_event_domain.php`) menghapus skema domain lama, memetakan peran lama ke `penyelenggara`/`peserta`, lalu membuat tabel `events`, `event_registrations`, `submissions`, dan `scores`.

## 7. Alur Proses Utama

### 7.1 Registrasi, Login, dan Pengalihan

1. Pengunjung membuka `/register`, mengisi nama, email, dan password.
2. Server memvalidasi keunikan email dan panjang password, membuat pengguna dengan ID Peserta (NPM) otomatis yang unik, memaksa `role = peserta`, lalu login otomatis dan meregenerasi sesi.
3. Login berikutnya memakai identifier email atau NPM. Setelah berhasil, bila `must_change_password = true`, pengguna diarahkan ke `/password/ganti`; selain itu ke `/dashboard` yang mengarahkan penyelenggara ke `/penyelenggara` dan peserta ke `/peserta`.

### 7.2 Pendaftaran Event, Tiket, dan Check-in

1. Penyelenggara membuat event (status `draft`/`published`), lalu menerbitkannya ke katalog publik.
2. Peserta membuka detail event dan menekan daftar; server memeriksa status event, batas pendaftaran, kuota, dan duplikasi, lalu membuat `event_registrations` `confirmed` dengan `ticket_code` `TIX-XXXXXXXX`.
3. Peserta membuka tiket `/peserta/tiket/{registration}`; halaman melakukan polling status setiap 12 detik.
4. Saat acara, penyelenggara membuka check-in; server membuat `checkin_code` `CHK-XXXXXX`, mengubah status event menjadi `ongoing`, dan menampilkan layar proyektor.
5. Peserta memasukkan kode check-in; server memeriksa kode, waktu, dan status lalu menetapkan `hadir` atau `terlambat`. Penyelenggara dapat merotasi kode, memperpanjang, atau menutup check-in; setiap tindakan tercatat di audit log.
6. Penyelenggara dapat mengubah status kehadiran, memverifikasi kehadiran (tanpa mengubah status), atau membatalkan pendaftaran.

### 7.3 Pengumpulan Karya, Penilaian, dan Publikasi Hasil

1. Untuk event kompetisi, peserta mengirim karya sebelum `submission_deadline`. Validasi memeriksa URL `http`/`https` dan ZIP `.zip` maksimal 10 MB; ZIP disimpan privat dengan nama acak 40 karakter.
2. Penyelenggara membuka form skor per pendaftaran, mengisi empat komponen 0–100, catatan privat, dan umpan balik; server menghitung total berbobot 25/35/20/20 dan menyimpan/memperbarui skor.
3. Penyelenggara memublikasikan hasil (`is_result_published = true`); papan peringkat tampil di detail event publik dan halaman hasil peserta.
4. Peserta melihat skor pribadi dan umpan balik tanpa `private_note`; penyelenggara dapat mengunduh rekap `.xlsx` tanpa `private_note`.

### 7.4 Reset Password Peserta dan Audit

Penyelenggara memicu reset password untuk peserta yang terdaftar pada event miliknya. Server membuat password sementara acak, memperbarui hash, menandai `must_change_password = true`, mencatat audit `account.password_reset`, dan menampilkan password sementara. Peserta wajib menggantinya saat login berikutnya.

## 8. Matriks Aktor terhadap Fitur

| Fitur | Pengunjung Publik | Penyelenggara | Peserta |
| --- | :---: | :---: | :---: |
| Beranda, katalog, detail event publik | ✅ | ✅ | ✅ |
| Papan peringkat kompetisi terpublikasi | ✅ | ✅ | ✅ |
| Registrasi akun peserta | ✅ | — | — |
| Login, logout, ganti password | — | ✅ | ✅ |
| Buat/ubah/hapus event miliknya | — | ✅ | — |
| Terbitkan/tarik event dan publikasi hasil | — | ✅ | — |
| Daftar event, tiket digital, batalkan pendaftaran | — | — | ✅ |
| Buka, proyektor, rotasi, perpanjang, tutup check-in | — | ✅ | — |
| Check-in dengan kode acara | — | — | ✅ |
| Monitoring, ubah kehadiran, verifikasi | — | ✅ | — |
| Kirim/perbarui karya kompetisi | — | — | ✅ |
| Unduh ZIP karya | — | ✅ (event miliknya) | ✅ (karya sendiri) |
| Form dan simpan skor | — | ✅ (event miliknya) | — |
| Lihat hasil dan umpan balik pribadi | — | ✅ (monitoring) | ✅ (setelah publikasi) |
| Export rekap `.xlsx` | — | ✅ (event miliknya) | — |
| Reset password peserta terkait | — | ✅ | — |

## 9. Asumsi, Batasan, dan Rekomendasi

### 9.1 Asumsi

- Setiap event diselenggarakan oleh tepat satu akun penyelenggara.
- Satu peserta hanya memiliki satu pendaftaran aktif per event, dan satu karya/skor per pendaftaran.
- Waktu server dianggap benar dan konsisten dengan zona `Asia/Jakarta`.
- Akun penyelenggara dibuat oleh operator teknis melalui Artisan; tidak ada pendaftaran penyelenggara dari web publik.
- Demo lokal memakai `DemoLocalSeeder` yang menolak berjalan di `production`.

### 9.2 Batasan yang Diketahui

- Belum ada pagination pada katalog, monitoring, dan daftar event; skala data saat ini masih kecil.
- Beberapa target sentuh tombol tabel dan label form belum memenuhi 44 px/atribut `for`/`id` (dicatat di `DESIGN.md`).
- `public/hot` tidak boleh diunggah; aset produksi harus dibangun dengan `npm run build`.
- URL deployment sebelumnya <https://ruang-coding.infinityfreeapp.com/> masih menampilkan versi lama; versi EventRuangCoding perlu diunggah ulang mengikuti checklist deployment.
- Shared hosting tanpa SSH/Composer/Node.js memerlukan persiapan build dan dependensi dari lokal.

### 9.3 Rekomendasi Lanjutan

1. Tambahkan pagination dan pencarian pada monitoring bila jumlah peserta per event membesar.
2. Tambahkan notifikasi email opsional (misalnya tiket dan pengingat check-in) sebagai modul terpisah.
3. Tingkatkan aksesibilitas target sentuh dan asosiasi label form.
4. Siapkan jadwal backup basis data dan folder `storage/app/private/submissions/zip`.

## 10. Ringkasan Prioritas

| Prioritas | Cakupan |
| --- | --- |
| Tinggi (inti MVP) | F-01–F-06, F-08–F-14, F-16–F-23, F-25–F-31, seluruh NF-01–NF-06, BR-01–BR-13 |
| Sedang | F-07, F-15 (polling sudah tersedia), F-24, F-32, NF-07–NF-10, BR-14–BR-15 |
| Lanjutan | Pagination, notifikasi email, perbaikan aksesibilitas, backup terjadwal, redeploy hosting |

> Catatan verifikasi: per 23 Desember 2026, `php artisan test --compact` menghasilkan **66 tes lulus, 339 assertion**; `vendor/bin/pint --dirty --format agent` bersih; `npm run build` sukses; `php artisan route:list --json` mencatat **46 rute** (43 rute web aplikasi + 3 rute framework).
