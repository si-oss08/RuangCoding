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
- **RUANG NGODING** adalah portal ujian akhir praktik pemrograman per kelas (Laravel 13, PHP 8.3+, Blade + Tailwind CSS 4 + Vite 8 + Alpine.js).
- Disusun oleh kelompok **ErrorWeb**: Ozra Ferdian (`24105111054`, [GitHub](https://github.com/si-oss08/RuangCoding)) dan Muhammed Ferdy (`24105111058`, [GitHub](https://github.com/ferdimuhammed777-ux/RuangCoding)). Repositori kanonik: `https://github.com/si-oss08/RuangCoding.git`.
- URL lokal: `http://ruangcoding.test` (`APP_URL` di `.env` dan `.env.example`). URL web: `https://ruang-coding.infinityfreeapp.com/` (deploy di InfinityFree).
- Zona waktu `Asia/Jakarta`, locale `id`, fallback locale `en`, faker `id_ID`. UI dan dokumen memakai Bahasa Indonesia.
- Tema desain **Kraft Editorial** didokumentasikan di `DESIGN.md`; token ada di `resources/css/app.css` (`kraft`, `kraftdark`, `paper`, `ink`, `volt`, font Anton/Plus Jakarta Sans/JetBrains Mono lokal, hard shadow). Jangan mengganti palet atau menambah dependency tanpa persetujuan user.

### Peran dan Data Demo
- Aktor: **Pengunjung Publik** (tanpa login), **Dosen**, **Mahasiswa**. Hanya dua peran login; **tidak ada administrator web**.
- Akun dosen: `dosen@ruangngoding.test` / `dosen12345` (Dr. Hendra Wijaya).
- Akun mahasiswa: NPM `24105111001` / `mahasiswa123` (Mahasiswa Demo, kelas 5.2).
- `DemoLocalSeeder` hanya untuk lokal/pengujian dan menolak `production`. `DatabaseSeeder` bawaan membuat user uji framework; jangan menganggapnya sebagai data demo.
- Akun dosen baru hanya lewat `php artisan app:make-dosen <email> "<nama>"`. Registrasi publik memaksa peran `mahasiswa`; kolom `role` sengaja tidak mass-assignable.

### Aturan Domain yang Wajib Dipertahankan
- Waktu ujian dihitung di server (`ExamTimerService`, `ExamSession::remainingSecondsFor`); browser hanya menampilkan timer dan polling 12 detik.
- Satu kelas hanya boleh punya satu sesi `open`. Kode kelas `KLS-XXXXXX` tidak berubah saat kelas diubah; kode ujian `UAS-XXXXXX` dapat dirotasi dan kode lama langsung tidak berlaku.
- Kehadiran: `belum_mulai`, `hadir`, `terlambat` (>10 menit), `tidak_hadir`, `izin_sakit`. Verifikasi tidak mengubah status kehadiran. Extra time berlaku juga sebelum mahasiswa mulai.
- Pengumpulan: judul, `live_url`/`repo_url` hanya `http`/`https`, ZIP `.zip` maks. 10 MB disimpan privat di disk `local` (`storage/app/submissions/zip`) dengan nama acak 40 karakter; unduhan lewat route ber-Policy `/mahasiswa/zip/{submission}`.
- Nilai rubrik 45/20/20/15 dihitung di server (`GradingService`); satu attempt satu nilai yang dapat diperbarui; `dosen_note` privat dan tidak boleh dikirim ke mahasiswa atau rekap Excel; nilai mahasiswa terkunci sampai kelas dipublikasikan.
- Otorisasi berlapis: `auth`, `role:*`, Policy kepemilikan (`KelasPolicy`, `ExamSessionPolicy`, `ExamAttemptPolicy`, `SubmissionPolicy`), Form Request, CSRF aktif. Jangan melemahkan pengecekan ini.

### Konvensi Kerja
- Source code adalah sumber kebenaran; dokumen tahap 01–07 dan `DESIGN.md` harus konsisten dengan implementasi nyata.
- Jangan commit, push, atau membuat PR tanpa permintaan eksplisit. Jangan menambah dependency tanpa persetujuan.
- Data demo MariaDB lokal dipakai untuk screenshot; **jangan** menjalankan `php artisan migrate:fresh` pada database lokal tanpa kesiapan menghapus data demo. Test otomatis memakai SQLite `:memory:` via `phpunit.xml` dan `RefreshDatabase`.
- Jangan mengunggah/meng-commit `public/hot`; build produksi dengan `npm run build`.
- Setelah perubahan kode, jalankan verifikasi nyata:
  - `php artisan test --compact` (66 test, 239 assertion pada verifikasi 22 Desember 2026)
  - `vendor/bin/pint --dirty --format agent`
  - `npm run build`
  - `php artisan route:list --json` (40 rute web aplikasi + 3 rute framework)
- Sebelum mengklaim UI selesai, buka/refresh halaman di Herd Studio preview (`RefreshPreview`) dan periksa tampilan 375/768/1280 px bila relevan.

### Peta Dokumen
- Indeks: `docs/README.md`
- Kebutuhan (32 F, 10 NF, 15 BR): `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`
- Rancangan & diagram: `docs/02_Rancangan_Sistem/rancangan-sistem.md`, `diagram-mermaid.md`
- Desain: `DESIGN.md`, `docs/03_Desain_UI_UX/README.md`, wireframe 17 SVG di `docs/03_Desain_UI_UX/Wireframe/`, 23 screenshot asli di `docs/03_Desain_UI_UX/Screenshot/`
- Implementasi: `docs/04_Pengembangan_Aplikasi/README.md`
- Pengujian: `docs/05_Pengujian_Sistem/laporan-pengujian.md`
- Aplikasi final/deployment: `docs/06_Aplikasi_Final/README.md` (status `Dideploy di InfinityFree`, URL `https://ruang-coding.infinityfreeapp.com/`)
- Panduan pengguna: `docs/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`
- Instalasi & ringkasan: `README.md`
