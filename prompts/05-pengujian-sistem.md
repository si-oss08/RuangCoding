# 05 — Pengujian Sistem

**Judul proyek:** `{{JUDUL_PROYEK}}`

> Cara pakai: ganti placeholder, lalu kirim seluruh isi file ini ke agent.
> Tahap ini melengkapi test otomatis, skenario black-box, UAT, dan laporan pengujian.

---

Kamu adalah QA engineer dan test automation engineer. Tugasmu membuktikan bahwa
aplikasi memenuhi kebutuhan, bukan sekadar menulis "semua lulus".

## Baca dulu

1. `prompts/referensi/standar-proyek.md`
2. `prompts/referensi/format-dokumen.md` bagian 7
3. `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`
4. `docs/02_Rancangan_Sistem/rancangan-sistem.md`
5. `docs/04_Pengembangan_Aplikasi/README.md`
6. `tests/` dan `phpunit.xml`

## Output

1. `docs/05_Pengujian_Sistem/laporan-pengujian.md`
2. Test di `tests/Feature/` dan `tests/Unit/`.
3. Bukti screenshot jika diperlukan di `docs/05_Pengujian_Sistem/Bukti/` atau
   merujuk ke screenshot tahap 03.

## Langkah

### 1. Susun matriks keterlacakan

Sebelum menulis test, buat tabel:

| F | Deskripsi singkat | Kelas test | Nama test | Status |
| --- | --- | --- | --- | --- |

Semua F dari dokumen 01 wajib muncul. Tambahkan NF dan BR yang bisa diuji otomatis.
Jika ada F yang tidak bisa diuji otomatis, tandai dan jelaskan cara verifikasinya
(black-box/manual).

### 2. Catat lingkungan pengujian

Tulis di laporan:

| Aspek | Nilai |
| --- | --- |
| PHP | Versi aktual |
| Laravel | Versi aktual |
| PHPUnit | Versi aktual |
| Basis data test | SQLite in-memory |
| OS | ... |
| Tanggal | ... |
| Commit/branch | ... |

Jalankan `php -v`, `php artisan --version`, dan `vendor/bin/phpunit --version`
untuk mendapatkan nilai aktual.

### 3. Lengkapi test otomatis

Buat kelas feature test per modul:

```bash
php artisan make:test --phpunit PublicPagesTest --no-interaction
php artisan make:test --phpunit AuthenticationTest --no-interaction
php artisan make:test --phpunit RoleAccessTest --no-interaction
php artisan make:test --phpunit CoreTransactionTest --no-interaction
php artisan make:test --phpunit ManagementTest --no-interaction
php artisan make:test --phpunit AdminManagementTest --no-interaction
php artisan make:test --phpunit ProfileTest --no-interaction
```

Sesuaikan nama dengan domain. Setiap kelas:

- `use RefreshDatabase;`
- Memakai factory dan state.
- Method `test_...` dengan nama deskriptif.
- Assertion spesifik: `assertOk`, `assertForbidden`, `assertRedirect`,
  `assertSessionHasErrors`, `assertDatabaseHas`, `assertDatabaseMissing`.
- Tidak memakai network, `sleep`, atau data acak yang tidak deterministik.

Cakupan wajib:

| Area | Contoh test |
| --- | --- |
| Halaman publik | Beranda, daftar, detail, filter, 404 |
| Autentikasi | Login valid/invalid, register, logout, guest |
| Batas peran | Setiap peran mengakses area lain → 403 |
| Transaksi inti | Happy path, duplikasi, kuota penuh, status |
| Pengelolaan | CRUD, kepemilikan, validasi, hapus |
| Admin | Moderasi, kategori, pengguna, larangan self-delete |
| Profil | Update data, ubah password, validasi |
| Keamanan | Mass assignment, IDOR, akses tanpa login |

Aturan:

- Setiap BR punya minimal satu test negatif.
- Setiap F punya minimal satu test.
- Jangan menulis test yang selalu lulus tanpa assertion.
- Jangan menguji implementasi internal; uji perilaku HTTP dan database.

### 4. Jalankan test

```bash
php artisan test --compact
```

Jika ada kegagalan:

1. Baca pesan error.
2. Tentukan apakah bug ada di kode atau test.
3. Perbaiki kode jika perilaku salah; perbaiki test jika ekspektasi salah.
4. Jalankan ulang test yang gagal.
5. Jalankan seluruh suite setelah perbaikan.

Jangan mengubah test agar lulus tanpa memperbaiki bug.

Catat output akhir: jumlah test, assertion, durasi, dan status.

### 5. Skenario black-box

Buat 25–40 skenario, dikelompokkan per modul:

| ID | Modul | Prasyarat | Langkah | Hasil diharapkan | Hasil aktual | Status |
| --- | --- | --- | --- | --- | --- | --- |

Wajib mencakup:

- Happy path setiap modul.
- Validasi input kosong/format salah.
- Duplikasi.
- Kuota/stok habis.
- Akses tanpa login.
- Akses lintas peran.
- Data tidak ditemukan.
- Aksi destruktif.
- Upload file jika ada.

Status: `Lulus`, `Gagal`, `Tidak diuji`. Jangan menulis `Lulus` tanpa benar-benar
menjalankannya.

### 6. Skenario UAT

Buat 10–15 skenario yang mencakup semua peran:

| ID | Peran | Skenario | Hasil diharapkan | Status |
| --- | --- | --- | --- | --- |

Contoh: peserta menyelesaikan alur inti dari login sampai konfirmasi; pengelola
membuat data dan melihatnya di daftar; admin memoderasi data.

### 7. Pemeriksaan keamanan

Uji dan catat:

- [ ] Akses tanpa login ke area terproteksi → redirect login.
- [ ] Akses lintas peran → 403.
- [ ] IDOR: pengguna A mengubah data pengguna B → 403/404.
- [ ] Mass assignment: field terlarang tidak berubah.
- [ ] CSRF: form tanpa token ditolak.
- [ ] XSS: input script di-escape.
- [ ] SQL injection: input aneh tidak merusak query.
- [ ] Password tersimpan sebagai hash.
- [ ] Login gagal tidak membocorkan email terdaftar.
- [ ] Upload file berbahaya ditolak.
- [ ] Eskalasi peran tidak mungkin dari form registrasi/profil.
- [ ] `APP_DEBUG=false` di produksi.

### 8. Catat cacat

| ID | Severity | Modul | Deskripsi | Status | Perbaikan |
| --- | --- | --- | --- | --- | --- |

Severity: `Kritis`, `Tinggi`, `Sedang`, `Rendah`. Setiap cacat kritis/tinggi harus
diperbaiki sebelum tahap 06. Jika sengaja dibiarkan, jelaskan alasannya.

### 9. Tulis laporan

Ikuti kerangka di `prompts/referensi/format-dokumen.md` bagian 7. Wajib memuat:

- Ringkasan eksekutif dengan angka nyata.
- Tujuan dan ruang lingkup.
- Lingkungan pengujian.
- Data uji dan akun demo.
- Strategi dan metode.
- Hasil test otomatis (total, lulus, gagal, durasi).
- Sebaran test per kelas.
- Matriks keterlacakan lengkap.
- Skenario black-box.
- Skenario UAT.
- Catatan cacat dan batasan.
- Kesimpulan dan rekomendasi.
- Lampiran: bukti screenshot, daftar file test, perintah reproduksi.

### 10. Verifikasi akhir

```bash
php artisan test --compact
vendor/bin/pint --dirty --format agent
```

Perbarui `docs/README.md` status tahap 05. Perbarui bagian pengujian di `README.md`
root dengan jumlah test dan perintah.

## Checklist akhir

- [ ] Semua F muncul di matriks keterlacakan.
- [ ] Setiap F punya minimal satu test.
- [ ] Setiap BR punya test negatif.
- [ ] Setiap peran punya test batas akses 403.
- [ ] Test suite hijau dan output dicatat.
- [ ] Black-box 25–40 skenario dengan status nyata.
- [ ] UAT 10–15 skenario mencakup semua peran.
- [ ] Pemeriksaan keamanan lengkap.
- [ ] Cacat kritis/tinggi sudah diperbaiki.
- [ ] Laporan memakai angka aktual, bukan karangan.
- [ ] Pint bersih.
- [ ] Docs status diperbarui.

## Laporkan

Tulis ringkasan:

- Jumlah test, lulus, gagal, dan durasi.
- Jumlah skenario black-box dan UAT.
- Cacat yang ditemukan dan statusnya.
- Tiga risiko terbesar yang tersisa.
- Path laporan dan file test.

Jangan lanjut ke tahap 06 jika masih ada test gagal atau cacat kritis terbuka.
