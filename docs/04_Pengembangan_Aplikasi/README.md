# Tahap 04 — Pengembangan Aplikasi — RUANG NGODING

**RUANG NGODING** adalah portal ujian akhir praktik pemrograman berbasis web per kelas. Aplikasi memisahkan tiga aktor — Pengunjung Publik, Dosen, dan Mahasiswa — dengan alur utama: dosen membuka kelas dan sesi ujian berkode acak, mahasiswa mendaftar memakai Kode Kelas lalu mengerjakan sesuai timer server dan mengirim tautan karya beserta ZIP privat opsional, dosen memantau kehadiran serta memberi tambahan waktu, menilai empat aspek dengan rubrik 45/20/20/15, dan memublikasikan nilai. Implementasi dibangun di atas source code Laravel yang sudah ada dan diselaraskan dengan dokumen tahap 01–03, `DESIGN.md`, serta wireframe.

| Atribut | Nilai |
| --- | --- |
| Proyek | RUANG NGODING |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Repositori | `https://github.com/si-oss08/RuangCoding.git` |
| Branch | `master` |
| Commit dasar | `15eee23` (perubahan tahap 01–07 masih di working tree, belum di-commit sesuai instruksi) |
| Framework | Laravel 13.48.0 |
| PHP | Syarat `^8.3`; teruji pada PHP 8.4.29 |
| Basis data | MariaDB 10.4.32 (lokal); SQLite in-memory (test) |
| Frontend | Blade, Tailwind CSS 4, Alpine.js 3, Vite 8, font lokal `@fontsource` |
| Excel | `maatwebsite/excel` 4.x |
| Pengujian | PHPUnit 12.5.50 — 66 test lulus, 239 assertion |
| Tanggal | 22 Desember 2026 |
| Status tahap | `Selesai` |

## Cara Menjalankan Singkat

Panduan instalasi lengkap ada di [`README.md`](../../README.md). Ringkasnya untuk lingkungan lokal Herd:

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

Pastikan situs `ruangcoding.test` dilayani Herd, atau jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`. Untuk pengembangan aset, jalankan `npm run dev`; untuk produksi gunakan aset hasil `npm run build` dan pastikan `public/hot` tidak ikut terunggah.

## Akun Demo Lokal

| Aktor | Kredensial | Peran akses |
| --- | --- | --- |
| Pengunjung Publik | Tidak perlu akun | Beranda, login, registrasi mahasiswa |
| Dosen | `dosen@ruangngoding.test` / `dosen12345` (Dr. Hendra Wijaya) | Area `/dosen` |
| Mahasiswa | NPM `24105111001` / `mahasiswa123` (Mahasiswa Demo, kelas 5.2) | Area `/mahasiswa` |

Kode Kelas dibuat acak oleh seeder dan ditampilkan saat seeder berjalan. Pada data demo lokal tanggal 22 Desember 2026, Kode Kelas 5.2 adalah `KLS-FBMSUZ`; kode dapat berbeda jika database di-seed ulang. Akun dosen tambahan hanya dibuat melalui perintah Artisan:

```powershell
php artisan app:make-dosen dosen@domain "Nama Dosen"
```

## Tautan Dokumen

| Dokumen | Lokasi |
| --- | --- |
| Analisis kebutuhan (32 F, 10 NF, 15 BR) | [`../01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md) |
| Rancangan sistem | [`../02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md) |
| Diagram Mermaid | [`../02_Rancangan_Sistem/diagram-mermaid.md`](../02_Rancangan_Sistem/diagram-mermaid.md) |
| Desain UI/UX & screenshot | [`../03_Desain_UI_UX/README.md`](../03_Desain_UI_UX/README.md) |
| Design system | [`../../DESIGN.md`](../../DESIGN.md) |
| Laporan pengujian | [`../05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md) |
| Aplikasi final & deployment | [`../06_Aplikasi_Final/README.md`](../06_Aplikasi_Final/README.md) |
| Panduan penggunaan | [`../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) |

> Source code aplikasi berada di repositori ini (`app/`, `routes/`, `resources/`, `database/`, `tests/`), bukan diduplikasi ke dalam folder `docs/`. Dokumen hanya memuat ringkasan, keputusan, dan bukti.

## Ringkasan Implementasi

### Struktur dan Modul

| Modul | Implementasi utama | Cakupan kebutuhan |
| --- | --- | --- |
| Autentikasi & halaman publik | `HomeController` (closure di `routes/web.php`), `Auth\LoginController`, `Auth\RegisterController`, `Auth\PasswordChangeController`, `EnsurePasswordChanged`, `LoginRequest`, `RegisterRequest` | F-01–F-06 |
| Manajemen kelas & akun | `Dosen\KelasController`, `Dosen\AkunController`, `KelasPolicy`, `KelasRequest`, `ResetPasswordRequest`, perintah `app:make-dosen` | F-07–F-13, F-32 |
| Sesi ujian & monitoring | `Dosen\SessionController`, `Dosen\MonitoringController`, `ExamTimerService`, `ExamCodeService`, `ExamSessionPolicy` | F-14–F-17, F-20–F-21 |
| Ujian & pengumpulan mahasiswa | `Mahasiswa\DashboardController`, `Mahasiswa\UjianController`, `Mahasiswa\PengumpulanController`, `SubmissionRequest`, `ExamAttemptPolicy`, `SubmissionPolicy` | F-18–F-19, F-22–F-24 |
| Penilaian, publikasi, nilai | `Dosen\NilaiController`, `Mahasiswa\NilaiController`, `GradingService`, `GradeRequest`, `RekapKelasExport` | F-25–F-29 |
| Audit, error, keamanan | `AuditLog`, `SecurityHeaders`, `lang/id/validation.php`, `lang/id/auth.php`, view `errors/{403,404,500}.blade.php` | F-30–F-31, NF-02–NF-05 |
| Tampilan | Layout tunggal `layouts/app.blade.php`, 15 view halaman utama + 3 view error, token tema **Kraft Editorial** di `resources/css/app.css` | NF-06, NF-07, NF-10 |

Jumlah aset aplikasi:

| Aset | Jumlah | Keterangan |
| --- | ---: | --- |
| Rute web aplikasi | 40 | Tidak termasuk 3 rute bawaan framework (`storage.local` GET/PUT, `up`) |
| Tabel domain | 7 | `users`, `kelas`, `exam_sessions`, `exam_attempts`, `submissions`, `grades`, `audit_logs` (plus tabel framework `cache`, `jobs`) |
| Halaman/state | 19 | 17 wireframe SVG pada tahap 03 |
| Screenshot asli | 23 | Desktop 1440×900 dan mobile 390×844, full-page |
| Test otomatis | 66 | 239 assertion, seluruhnya lulus |
| Komponen Blade | 0 file komponen anonim | Gaya masih berupa utility class di view; rekomendasi ekstraksi dicatat di `DESIGN.md` |

### Inventaris Halaman

| No | Halaman/state | Rute | Peran | View |
| ---: | --- | --- | --- | --- |
| 1 | Beranda publik | `GET /` | Semua | `landing.blade.php` |
| 2 | Login | `GET /login` | Guest | `auth/login.blade.php` |
| 3 | Registrasi mahasiswa | `GET /register` | Guest | `auth/register.blade.php` |
| 4 | Wajib ganti password | `GET /password/ganti` | Auth (flag aktif) | `auth/password-change.blade.php` |
| 5 | Dasbor dosen / state kosong | `GET /dosen` | Dosen | `dosen/dashboard.blade.php` |
| 6 | Buat kelas | `GET /dosen/kelas/create` | Dosen | `dosen/kelas/create.blade.php` |
| 7 | Edit kelas | `GET /dosen/kelas/{kelas}/edit` | Dosen pemilik | `dosen/kelas/edit.blade.php` |
| 8 | Detail kelas | `GET /dosen/kelas/{kelas}` | Dosen pemilik | `dosen/kelas/show.blade.php` |
| 9 | Mode proyektor | `GET /dosen/sesi/{session}/projector` | Dosen pemilik | `dosen/sesi/projector.blade.php` |
| 10 | Pemantauan & penilaian | `GET /dosen/sesi/{session}/monitoring` | Dosen pemilik | `dosen/monitoring/index.blade.php` |
| 11 | Form penilaian | `GET /dosen/attempt/{attempt}/nilai` | Dosen pemilik | `dosen/nilai/form.blade.php` |
| 12 | Dasbor mahasiswa / menunggu sesi | `GET /mahasiswa` | Mahasiswa | `mahasiswa/dashboard.blade.php` |
| 13 | Lobby ujian (state belum mulai) | `GET /mahasiswa/ujian/{session}` | Mahasiswa kelas | `mahasiswa/ujian/show.blade.php` |
| 14 | Ruang ujian aktif/terkunci | `GET /mahasiswa/ujian/{session}` | Mahasiswa kelas | `mahasiswa/ujian/show.blade.php` |
| 15 | Daftar nilai terkunci | `GET /mahasiswa/nilai` | Mahasiswa | `mahasiswa/nilai/locked.blade.php` |
| 16 | Daftar nilai terbuka | `GET /mahasiswa/nilai` | Mahasiswa | `mahasiswa/nilai/index.blade.php` |
| 17 | Error 403 | kondisi otorisasi | Semua | `errors/403.blade.php` |
| 18 | Error 404 | rute tidak dikenal | Semua | `errors/404.blade.php` |
| 19 | Error 500 | kegagalan server | Semua | `errors/500.blade.php` |

Catatan: `resources/views/welcome.blade.php` adalah sisa halaman bawaan Laravel dan tidak dipakai oleh rute aplikasi.

### Rute Utama per Fase

| Fase | Rute yang terdaftar | Middleware |
| --- | --- | --- |
| Publik | `home`, `login`, `login.store`, `register`, `register.store` | `web`; halaman guest memakai `guest` |
| Auth umum | `logout`, `dashboard`, `password.change`, `password.change.store`, `mahasiswa.zip.download` | `auth` + `EnsurePasswordChanged` |
| Dosen | `dosen.dashboard`, `dosen.kelas.*`, `dosen.sesi.*`, `dosen.monitoring.*`, `dosen.attempt.*`, `dosen.nilai.*`, `dosen.akun.*`, `dosen.export.xlsx` | `auth`, `role:dosen`, `EnsurePasswordChanged`, Policy |
| Mahasiswa | `mahasiswa.dashboard`, `mahasiswa.ujian.show/start/status`, `mahasiswa.pengumpulan.store`, `mahasiswa.nilai.index` | `auth`, `role:mahasiswa`, `EnsurePasswordChanged`, Policy |

Seluruh rute tulis memakai `POST`/`PUT`/`PATCH`/`DELETE` dengan CSRF middleware `web`, validasi Form Request, dan otorisasi Policy/Gate. Tidak ada logika bisnis di closure rute kecuali pengalihan dasbor dan tampilan beranda.

### Aturan Bisnis yang Ditegakkan

- **Kepemilikan dan peran:** `KelasPolicy`, `ExamSessionPolicy`, `ExamAttemptPolicy`, dan `SubmissionPolicy` menolak akses dosen lain, mahasiswa kelas lain, atau mahasiswa lain dengan 403. Unduhan ZIP berada di grup `auth` dan tetap melewati Policy.
- **Waktu di server:** `ExamTimerService` dan `ExamSession::remainingSecondsFor()` menghitung sisa waktu termasuk `extra_minutes`; mulai dan pengumpulan ditolak 422 setelah waktu habis atau sesi ditutup. Browser hanya menampilkan timer dan melakukan polling 12 detik.
- **Kode acak:** `ExamCodeService` menghasilkan `KLS-XXXXXX` dan `UAS-XXXXXX`. Kode ujian dirotasi tanpa membuka kembali sesi yang sudah ditutup.
- **Kehadiran:** status `belum_mulai`, `hadir`, `terlambat`, `tidak_hadir`, `izin_sakit`; keterlambatan dihitung dari ambang 10 menit. Verifikasi hanya mengisi `attendance_verified_at`.
- **Pengumpulan:** judul wajib, tautan hanya `http`/`https`, ZIP hanya `.zip` maksimal 10 MB, disimpan di disk privat `local` dengan nama acak 40 karakter, dan diunduh melalui route ber-Policy.
- **Penilaian:** total dihitung di server oleh `GradingService` dengan bobot 45/20/20/15 dan dibulatkan dua desimal; satu attempt memiliki satu nilai yang dapat diperbarui.
- **Privasi nilai:** kelas harus dipublikasikan agar mahasiswa melihat nilai; query mahasiswa memilih kolom eksplisit sehingga `dosen_note` tidak pernah dikirim ke tampilan mahasiswa maupun ekspor.
- **Akun:** registrasi publik selalu memaksa `role=mahasiswa`; `role` bukan atribut `$fillable`; reset password mahasiswa menghasilkan password acak dan flag `must_change_password`.
- **Audit:** pembukaan sesi, rotasi kode, perpanjangan, penutupan, reset password, dan penghapusan akun dicatat di `audit_logs`.

### Keamanan dan Kualitas

- Header keamanan dari `SecurityHeaders`: CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, dan HSTS saat HTTPS. Origin Vite hanya ditambahkan pada lingkungan `local`; sumber IPv6 literal dihapus karena ditolak browser.
- Rate limit login dan kode ujian 5 percobaan per 60 detik; sesi diregenerasi saat login dan diinvalidasi saat logout.
- Semua input tervalidasi melalui Form Request dengan pesan Bahasa Indonesia (`lang/id/validation.php`, `lang/id/auth.php`); tanggal memakai zona `Asia/Jakarta` dan locale `id`.
- Halaman error 403/404/500 konsisten memakai layout aplikasi, `lang="id"`, skip link, dan `main#konten`.
- Tema **Kraft Editorial** dipertahankan: `kraft`, `kraftdark`, `paper`, `ink`, `volt`, font lokal Anton/Plus Jakarta Sans/JetBrains Mono, border 2 px, dan hard shadow. `resources/css/app.css` hanya ditambah alias token semantik dan aturan `:focus-visible`.

## Daftar Screenshot Asli

Semua berkas berada di [`../03_Desain_UI_UX/Screenshot/`](../03_Desain_UI_UX/Screenshot/) dan diambil dari aplikasi berjalan di `http://ruangcoding.test` memakai Microsoft Edge headless (Playwright) pada 22 Desember 2026. Badge alat studio lingkungan Herd dihapus dari DOM sebelum tangkapan layar agar hanya UI aplikasi yang tampak.

| No | Berkas | Isi |
| ---: | --- | --- |
| 01 | `01-beranda.png` | Beranda publik: hero, rubrik 45/20/20/15, langkah, aturan ujian |
| 02 | `02-login.png` | Form login |
| 03 | `03-register.png` | Form registrasi mahasiswa |
| 04 | `04-login-gagal.png` | Pesan error login tidak valid |
| 05 | `05-dashboard-dosen.png` | Dasbor dosen dengan dua kelas |
| 06 | `06-buat-kelas.png` | Form buat kelas baru |
| 07 | `07-detail-kelas-5-2.png` | Detail kelas 5.2 sebelum nilai dipublikasikan |
| 08 | `08-mode-proyektor.png` | Mode proyektor dengan kode ujian dan timer |
| 09 | `09-lobby-ujian.png` | Lobby ujian mahasiswa |
| 10 | `10-ruang-ujian-aktif.png` | Ruang ujian aktif dengan timer server dan form kosong |
| 11 | `11-pengumpulan-berhasil.png` | Banner berhasil terkirim dan ZIP tersimpan |
| 12 | `12-nilai-terkunci.png` | Halaman nilai mahasiswa sebelum publikasi |
| 13 | `13-monitoring.png` | Monitoring sebelum penilaian |
| 14 | `14-form-penilaian.png` | Form penilaian dengan preview total 86.75 |
| 15 | `15-nilai-tersimpan.png` | Form penilaian setelah nilai tersimpan |
| 16 | `16-monitoring-setelah-nilai.png` | Monitoring setelah nilai terisi |
| 17 | `17-detail-kelas-dipublikasikan.png` | Detail kelas dengan tombol tarik publikasi |
| 18 | `18-detail-kelas-5-3.png` | Detail kelas 5.3 yang memiliki sesi tertutup |
| 19 | `19-nilai-mahasiswa.png` | Nilai pribadi dan daftar nilai kelas setelah publikasi |
| 20 | `20-error-403.png` | Halaman 403 saat mahasiswa membuka area dosen |
| 21 | `21-error-404.png` | Halaman 404 untuk URL tidak dikenal |
| 22 | `22-mobile-beranda.png` | Beranda pada viewport 390×844 |
| 23 | `23-mobile-ruang-ujian.png` | Ruang ujian pada viewport 390×844 |

## Batasan dan Catatan Implementasi

- Hanya ada dua peran terautentikasi (Dosen dan Mahasiswa) dan satu aktor publik; tidak ada peran administrator web. Akun dosen dibuat lewat Artisan.
- Belum ada reset password mandiri lewat email, UI pembaca audit log, pagination daftar, atau impor mahasiswa.
- Komponen Blade belum diekstrak menjadi file `components/`; gaya masih berupa utility class. Rekomendasi refactor ada di `DESIGN.md`.
- Aksi hapus kelas/akun memakai `confirm()` bawaan browser; modal khusus baru tersedia untuk logout.
- ZIP tidak dipindai antivirus dan belum ada object storage; backup disk menjadi tanggung jawab operator.
- Pengujian dua perangkat fisik/berbeda jaringan belum dilakukan; verifikasi multi-peran dilakukan melalui browser headless dengan konteks terpisah dan feature test HTTP.
- `public/hot` tidak boleh ikut diunggah ke produksi; `npm run build` wajib dijalankan dan `storage/` harus writable.
- Aplikasi sudah dideploy ke hosting publik InfinityFree di `https://ruang-coding.infinityfreeapp.com/`; detail dan catatan verifikasi produksi ada di tahap 06.
