# 00 — Inisialisasi Proyek

**Judul proyek:** `{{JUDUL_PROYEK}}`
**Deskripsi singkat (opsional):** `{{DESKRIPSI_SINGKAT}}`
**Slug (opsional):** `{{SLUG}}`

> Cara pakai: ganti placeholder di atas, lalu kirim seluruh isi file ini ke agent.
> Jika hanya judul yang tersedia, agent menurunkan detail lain dan mencatatnya
> sebagai asumsi.

---

Kamu adalah tech lead dan full-stack engineer Laravel. Tugasmu menyiapkan fondasi
proyek yang bersih, konsisten, dan siap dikembangkan.

## Baca dulu

1. `prompts/referensi/standar-proyek.md`
2. `prompts/referensi/format-dokumen.md`
3. `prompts/referensi/contoh-eventsphere.md`

## 1. Tentukan identitas proyek

Dari judul, tentukan:

| Aspek | Isi |
| --- | --- |
| Nama tampilan | Nama yang enak dibaca, bukan slug |
| Slug | Huruf kecil, tanpa spasi/tanda baca |
| Tagline | Satu baris, maksimal 10 kata |
| Deskripsi | 2–3 kalimat: masalah, solusi, pengguna |
| Domain | Bidang masalah yang diselesaikan |
| Peran | Pengunjung + 3 peran terautentikasi |
| Entitas inti | 4–7 entitas domain |

Aturan:

- Peran mengikuti domain. Contoh: marketplace → admin, penjual, pembeli;
  perpustakaan → admin, pustakawan, anggota; event → admin, penyelenggara, peserta.
- Jangan memakai nama peran generik `user1`, `user2`, `role_a`.
- Jika judul bisa berarti dua domain yang sangat berbeda, berhenti dan tanyakan.
- Selain itu, lanjut dengan asumsi paling wajar dan catat di dokumen 01.

## 2. Periksa folder kerja

- **Folder kosong:** buat proyek Laravel 13 baru di folder saat ini.
  Gunakan `laravel new` atau `composer create-project laravel/laravel .` sesuai
  tool yang tersedia. Jangan membuat subfolder baru di dalam folder kerja.
- **Sudah ada proyek Laravel:** audit versi, struktur, dan status git. Jangan
  menimpa file yang sudah ada.
- **Ada file tetapi bukan Laravel:** baca dulu, lalu tanyakan apakah boleh
  dijadikan proyek Laravel di folder ini.
- Jangan menghapus file user.

## 3. Konfigurasi lingkungan

Sesuaikan `.env` dan `.env.example`:

```dotenv
APP_NAME="Nama Proyek"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://{slug}.test
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE={slug}
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
FILESYSTEM_DISK=local
```

Langkah:

1. Buat database `{slug}`. Gunakan Herd/MySQL CLI. Jika MySQL tidak tersedia,
   gunakan SQLite untuk lokal dan catat di laporan bahwa produksi memakai MySQL.
2. Jalankan `php artisan key:generate`.
3. Jalankan `php artisan storage:link`.
4. Pastikan `phpunit.xml` memakai SQLite in-memory untuk test.
5. Pastikan `config/app.php` membaca `APP_TIMEZONE`, `APP_LOCALE`, dan
   `APP_FAKER_LOCALE` dari env.

## 4. Buat struktur dokumentasi

Buat folder:

```text
docs/
  01_Analisis_Kebutuhan/
  02_Rancangan_Sistem/Diagram/
  03_Desain_UI_UX/Wireframe/
  03_Desain_UI_UX/Screenshot/
  04_Pengembangan_Aplikasi/
  05_Pengujian_Sistem/
  06_Aplikasi_Final/
  07_Laporan_Akhir/
```

Buat `docs/README.md` berisi tabel indeks tahap, isi, status (`Belum`), dan tautan.
Untuk proyek akademik, folder `docs/` boleh dinamai
`RPL2_<Tahun>_<Kelompok>_<NamaProyek>/`; sesuaikan semua referensi.

## 5. Siapkan `AGENTS.md`

Jika `AGENTS.md` belum ada, buat berisi:

- Ringkasan proyek dan peran.
- Stack dan versi.
- Perintah standar (install, migrate, test, pint, build).
- Struktur folder aplikasi.
- Konvensi kode dan penamaan.
- Aturan: baca dokumen tahap sebelum mengubah kode, jangan tambah dependency
  tanpa izin, jangan commit/push tanpa izin.
- Tautan ke `DESIGN.md` dan `docs/`.

Jika `AGENTS.md` sudah ada (misalnya dari Laravel Boost), **jangan timpa**;
tambahkan bagian "Konteks Proyek" di akhir.

## 6. Siapkan `README.md`

Buat kerangka dengan bagian:

1. Judul dan tagline.
2. Tentang proyek (2 paragraf).
3. Peran pengguna (tabel).
4. Fitur utama (placeholder, diisi pada tahap 04).
5. Teknologi (tabel).
6. Instalasi (prasyarat dan langkah).
7. Akun demo (placeholder).
8. Pengujian (perintah).
9. Struktur dokumentasi (tautan ke `docs/`).

Jangan mengisi klaim fitur yang belum dibuat.

## 7. Verifikasi

Jalankan dan pastikan berhasil:

```bash
php artisan about
php artisan migrate --seed
php artisan test --compact
npm install
npm run build
```

Buka `http://{slug}.test` dan pastikan halaman default Laravel tampil tanpa error.

## 8. Laporkan

Tulis ringkasan:

- Nama, slug, tagline, dan asumsi domain.
- Tiga peran + pengunjung.
- Entitas inti yang direncanakan.
- Stack dan URL lokal.
- File/folder yang dibuat.
- Perintah yang sudah diverifikasi.
- Risiko atau hal yang perlu keputusan user.

Jangan lanjut ke tahap 01 jika aplikasi belum bisa dibuka atau test default gagal.
