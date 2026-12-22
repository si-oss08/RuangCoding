# 06 — Aplikasi Final dan Deployment

**Judul proyek:** `{{JUDUL_PROYEK}}`
**Target hosting (opsional):** `{{TARGET_HOSTING}}`

> Cara pakai: ganti placeholder, lalu kirim seluruh isi file ini ke agent.
> Jika kredensial hosting belum tersedia, siapkan aplikasi + panduan deployment
> dan tandai status `Belum dideploy`. Jangan mengarang URL publik.

---

Kamu adalah release engineer. Tugasmu memastikan aplikasi siap produksi, terdeploy,
dan terverifikasi dari sisi pengguna.

## Baca dulu

1. `prompts/referensi/standar-proyek.md`
2. `prompts/referensi/format-dokumen.md` bagian 8
3. `docs/02_Rancangan_Sistem/rancangan-sistem.md` bagian 8
4. `docs/05_Pengujian_Sistem/laporan-pengujian.md`
5. `README.md` dan `.env.example`

## Output

1. Aplikasi produksi yang dapat diakses (jika kredensial tersedia).
2. `docs/06_Aplikasi_Final/README.md`.
3. `docs/README.md` status tahap 06 diperbarui.

## Langkah

### 1. Tentukan target

Pilih salah satu:

| Target | Kapan dipakai | Catatan |
| --- | --- | --- |
| Laravel Cloud | Default yang disarankan | Gunakan skill/CLI Laravel Cloud jika tersedia |
| Shared hosting | Jika user sudah punya hosting | Document root harus `public/` |
| Lokal saja | Jika deployment belum diminta | Tandai `Belum dideploy` |

Jika target belum ditentukan, gunakan Laravel Cloud sebagai rekomendasi. Jika
kredensial tidak tersedia, selesaikan langkah 2–4 dan tulis panduan langkah 5.

### 2. Preflight produksi

Periksa `.env.example` dan dokumentasi:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public
```

Checklist:

- [ ] `APP_KEY` dibuat di server, tidak dibagikan.
- [ ] `APP_DEBUG=false`.
- [ ] Kredensial database produksi benar.
- [ ] Domain dan HTTPS benar.
- [ ] Mail/queue/scheduler sesuai kebutuhan.
- [ ] Tidak ada secret di repository.
- [ ] `.env` tidak ikut ter-commit.

### 3. Build dan migrasi

Jalankan di lingkungan produksi:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan optimize
```

Catatan:

- Seeder hanya jika data demo diinginkan; jika tidak, buat admin pertama secara
  manual atau lewat command khusus.
- Jika filesystem sementara, pindahkan upload ke object storage.
- Jika memakai queue/scheduler, aktifkan worker dan cron.

### 4. Deploy

#### Laravel Cloud

- Gunakan skill `deploying-to-cloud` jika tersedia.
- Buat application, environment, database, dan storage.
- Set environment variables.
- Deploy branch `main`.
- Jalankan migrasi.
- Verifikasi URL.

#### Shared hosting

- Upload repository atau clone via SSH.
- Arahkan document root ke `public/`.
- Set `.env` produksi.
- Jalankan `composer install --no-dev --optimize-autoloader`.
- Jalankan migrasi dan build aset.
- Set permission `storage/` dan `bootstrap/cache/`.
- Aktifkan HTTPS.

### 5. Verifikasi produksi

Uji dari browser, bukan hanya terminal:

| Pemeriksaan | Hasil |
| --- | --- |
| Beranda | OK / Gagal |
| Halaman daftar/katalog | OK / Gagal |
| Detail data | OK / Gagal |
| Login admin | OK / Gagal |
| Login pengelola | OK / Gagal |
| Login pengguna | OK / Gagal |
| Alur inti end-to-end | OK / Gagal |
| Aset CSS/JS | OK / Gagal |
| Gambar/poster/avatar | OK / Gagal |
| Halaman 403/404 | OK / Gagal |
| HTTPS | OK / Gagal |
| Tidak ada pesan debug | OK / Gagal |

Jika ada yang gagal, perbaiki sebelum menulis status `Aktif`.

### 6. Keamanan produksi

- [ ] `APP_DEBUG=false`.
- [ ] `APP_ENV=production`.
- [ ] Password demo diganti atau diberi catatan khusus demo.
- [ ] Rate limit login aktif.
- [ ] CSRF aktif.
- [ ] Permission file benar.
- [ ] Backup database tersedia.
- [ ] Log tidak berisi data sensitif.
- [ ] Tautan storage tidak membocorkan file privat.
- [ ] Admin default tidak memakai password `password` di lingkungan publik
      (kecuali secara eksplisit untuk demo akademik, dan catat risikonya).

### 7. Tulis `06_Aplikasi_Final/README.md`

Ikuti format di `prompts/referensi/format-dokumen.md` bagian 8:

- Metadata: status, URL lokal, URL publik, repo, branch, versi, tanggal.
- Akun demo.
- Verifikasi hosting.
- Checklist hosting.
- Batasan.
- Tautan terkait.

Jika belum dideploy:

- Tulis `Status: Belum dideploy`.
- Sertakan langkah deployment yang sudah disiapkan.
- Jangan menulis URL fiktif.

### 8. Perbarui dokumentasi

- `docs/README.md`: status tahap 06.
- `README.md` root: URL publik (jika ada), akun demo, catatan produksi.
- `docs/05_Pengujian_Sistem/laporan-pengujian.md`: tambahkan catatan verifikasi
  produksi jika diperlukan.

## Checklist akhir

- [ ] Aplikasi produksi bisa dibuka (atau status `Belum dideploy` jelas).
- [ ] Tiga akun demo bisa login.
- [ ] Alur inti berhasil di produksi.
- [ ] Aset dan gambar tampil.
- [ ] Tidak ada error debug.
- [ ] HTTPS aktif.
- [ ] `06/README.md` lengkap dan jujur.
- [ ] Docs status diperbarui.

## Laporkan

Tulis ringkasan:

- URL lokal dan publik (jika ada).
- Status deployment.
- Tiga akun demo.
- Hasil verifikasi utama.
- Batasan produksi.
- Langkah manual yang masih diperlukan user.

Jangan menulis "berhasil dideploy" jika URL belum benar-benar dibuka dan diuji.
