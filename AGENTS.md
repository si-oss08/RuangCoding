<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

## Konteks Proyek

### Identitas
- **EventRuangCoding** adalah platform manajemen event dan kompetisi coding (Laravel 13, PHP 8.3+, Blade + Tailwind CSS 4 + Vite 8 + Alpine.js). Branding UI: `EVENT` + volt `RUANGCODING`.
- Disusun oleh kelompok **ErrorWeb**: Ozra Ferdian (`24105111054`, [GitHub](https://github.com/si-oss08/RuangCoding)) dan Muhammed Ferdy (`24105111058`, [GitHub](https://github.com/ferdimuhammed777-ux/RuangCoding)). Repositori kanonik: `https://github.com/si-oss08/RuangCoding.git`.
- URL lokal: `http://ruangcoding.test` (`APP_URL` di `.env` dan `.env.example`). URL deployment sebelumnya: `https://ruang-coding.infinityfreeapp.com/` (perlu redeploy untuk versi event).
- Zona waktu `Asia/Jakarta`, locale `id`, fallback locale `en`, faker `id_ID`. UI dan dokumen memakai Bahasa Indonesia.
- Tema desain **Kraft Editorial** didokumentasikan di `DESIGN.md`; token ada di `resources/css/app.css` (`kraft`, `kraftdark`, `paper`, `ink`, `volt`, font Anton/Plus Jakarta Sans/JetBrains Mono lokal, hard shadow). Jangan mengganti palet atau menambah dependency tanpa persetujuan user.

### Peran dan Data Demo
- Aktor: **Pengunjung Publik** (tanpa login), **Penyelenggara**, **Peserta**. Hanya dua peran login; **tidak ada administrator web**.
- Akun penyelenggara: `penyelenggara@eventruangcoding.test` / `penyelenggara123` (Hendra Wijaya).
- Akun peserta: NPM `24105111001` / `peserta123` (Peserta Demo) atau `peserta@eventruangcoding.test`; peserta kedua NPM `24105111002` / `peserta123`.
- `DemoLocalSeeder` hanya untuk lokal/pengujian dan menolak `production`. `DatabaseSeeder` bawaan membuat user uji framework; jangan menganggapnya sebagai data demo.
- Akun penyelenggara baru hanya lewat `php artisan app:make-penyelenggara <email> "<nama>"`. Registrasi publik memaksa peran `peserta`; kolom `role` sengaja tidak mass-assignable.

### Aturan Domain yang Wajib Dipertahankan
- Semua waktu event dihitung di server (`Event::remainingCheckinSeconds`, `Event::canAcceptSubmission`, `CheckinService`); browser hanya menampilkan timer dan polling 12 detik. Status event: `draft`, `published`, `ongoing`, `completed`, `cancelled`.
- Event memiliki `event_code` `EVT-XXXXXX` dan slug yang tidak berubah saat event diubah; pendaftaran menghasilkan `ticket_code` `TIX-XXXXXXXX` (unik per event+user); check-in memakai `CHK-XXXXXX` yang dapat dirotasi dan kode lama langsung tidak berlaku.
- Kehadiran: `belum_hadir`, `hadir`, `terlambat` (melewati `late_threshold_minutes`), `tidak_hadir`, `izin`. Verifikasi kehadiran hanya mengisi `attendance_verified_at` dan tidak mengubah status.
- Pendaftaran mengikuti batas `registration_deadline`, kuota, dan status event; pembatalan hanya sebelum event dimulai dan sebelum check-in. Pendaftaran ganda dan pendaftaran saat kuota penuh ditolak.
- Pengumpulan karya hanya untuk event kompetisi: judul, `live_url`/`repo_url` hanya `http`/`https`, ZIP `.zip` maks. 10 MB disimpan privat di disk `local` (`storage/app/private/submissions/zip`) dengan nama acak 40 karakter; unduhan lewat route ber-Policy `/peserta/zip/{submission}`.
- Skor kompetisi 25/35/20/20 (Inovasi, Fungsionalitas, Kualitas Kode, Presentasi) dihitung di server (`ScoringService`); satu pendaftaran satu skor yang dapat diperbarui; `scores.private_note` privat dan tidak boleh dikirim ke peserta atau rekap Excel; hasil peserta terkunci sampai `events.is_result_published`.
- Otorisasi berlapis: `auth`, `role:*`, Policy kepemilikan (`EventPolicy`, `EventRegistrationPolicy`, `SubmissionPolicy`, `ScorePolicy`), Form Request, CSRF aktif. Jangan melemahkan pengecekan ini.

### Konvensi Kerja
- Source code adalah sumber kebenaran; dokumen tahap 01–07 dan `DESIGN.md` harus konsisten dengan implementasi nyata.
- Jangan commit, push, atau membuat PR tanpa permintaan eksplisit. Jangan menambah dependency tanpa persetujuan.
- Data demo MariaDB lokal dipakai untuk screenshot; **jangan** menjalankan `php artisan migrate:fresh` pada database lokal tanpa kesiapan menghapus data demo. Test otomatis memakai SQLite `:memory:` via `phpunit.xml` dan `RefreshDatabase`.
- Jangan mengunggah/meng-commit `public/hot`; build produksi dengan `npm run build`.
- Setelah perubahan kode, jalankan verifikasi nyata:
  - `php artisan test --compact` (66 test, 339 assertion pada verifikasi 23 Desember 2026)
  - `vendor/bin/pint --dirty --format agent`
  - `npm run build`
  - `php artisan route:list --json` (43 rute web aplikasi + 3 rute framework = 46 total)
- Sebelum mengklaim UI selesai, buka/refresh halaman di Herd Studio preview (`RefreshPreview`) dan periksa tampilan 375/768/1280 px bila relevan.

### Peta Dokumen
- Indeks: `docs/README.md`
- Kebutuhan (32 F, 10 NF, 15 BR): `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`
- Rancangan & diagram: `docs/02_Rancangan_Sistem/rancangan-sistem.md`, `diagram-mermaid.md`
- Desain: `DESIGN.md`, `docs/03_Desain_UI_UX/README.md`, wireframe 17 SVG di `docs/03_Desain_UI_UX/Wireframe/`, 23 screenshot asli di `docs/03_Desain_UI_UX/Screenshot/`
- Implementasi: `docs/04_Pengembangan_Aplikasi/README.md`
- Pengujian: `docs/05_Pengujian_Sistem/laporan-pengujian.md`
- Aplikasi final/deployment: `docs/06_Aplikasi_Final/README.md` (URL deployment sebelumnya `https://ruang-coding.infinityfreeapp.com/`; versi event perlu redeploy)
- Panduan pengguna: `docs/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`
- Instalasi & ringkasan: `README.md`
