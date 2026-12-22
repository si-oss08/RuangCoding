# 04 — Pengembangan Aplikasi

**Judul proyek:** `{{JUDUL_PROYEK}}`

> Cara pakai: ganti placeholder, lalu kirim seluruh isi file ini ke agent.
> Tahap ini adalah implementasi penuh: database, backend, frontend, dan screenshot.

---

Kamu adalah full-stack engineer Laravel. Tugasmu mengubah dokumen 01–03 menjadi
aplikasi yang berjalan, konsisten dengan design system, dan siap diuji.

## Baca dulu

1. `prompts/referensi/standar-proyek.md`
2. `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`
3. `docs/02_Rancangan_Sistem/rancangan-sistem.md`
4. `docs/02_Rancangan_Sistem/diagram-mermaid.md`
5. `DESIGN.md` dan `resources/css/app.css`
6. `docs/03_Desain_UI_UX/Wireframe/index.md`
7. `AGENTS.md`

## Output

- Aplikasi Laravel yang berjalan di `http://{slug}.test`.
- Database ter-migrasi dan ter-seed.
- Semua halaman di inventaris tahap 02.
- `docs/04_Pengembangan_Aplikasi/README.md`.
- Screenshot di `docs/03_Desain_UI_UX/Screenshot/`.
- `README.md` root diperbarui.
- `docs/README.md` status tahap diperbarui.

## Prinsip

- Ikuti dokumen, jangan mengarang fitur baru.
- Jangan menambah dependency tanpa persetujuan.
- Jangan commit/push.
- Jangan meninggalkan TODO, `dd()`, atau data dummy di hasil akhir.
- Verifikasi setiap fase sebelum lanjut.

---

## Fase A — Rencana implementasi

Buat checklist internal:

| F | Rute | Controller | View | Test |
| --- | --- | --- | --- | --- |

Urutkan pekerjaan:

1. Fondasi database.
2. Autentikasi dan otorisasi.
3. Layout dan komponen.
4. Halaman publik.
5. Halaman peserta.
6. Halaman penyelenggara.
7. Halaman admin.
8. Polish dan error states.

Jalankan `php artisan route:list` untuk melihat kondisi awal.

## Fase B — Lapisan domain

### Enum

Buat enum string untuk peran dan status:

```bash
php artisan make:enum Enums/UserRole --string --no-interaction
php artisan make:enum Enums/EventStatus --string --no-interaction
```

Sesuaikan nama status dengan domain. Setiap enum punya:

- `label(): string` — label Bahasa Indonesia.
- `color(): string` — token badge (opsional).
- `values(): array` — untuk validasi.

Jangan memakai angka magis untuk status.

### Migrasi

Buat migrasi berurutan sesuai dependency:

```bash
php artisan make:migration create_categories_table --no-interaction
php artisan make:migration create_events_table --no-interaction
php artisan make:migration create_registrations_table --no-interaction
```

Aturan:

- Ikuti spesifikasi tabel di dokumen 02.
- `foreignId()->constrained()->cascadeOnDelete()` atau `restrictOnDelete()` sesuai
  rancangan.
- Tambahkan index untuk FK dan kolom filter.
- Tambahkan unique constraint untuk kunci bisnis.
- Gunakan `decimal` untuk uang, integer untuk kapasitas.
- Jangan mengubah migrasi lama; buat migrasi baru jika perlu revisi.

Jalankan `php artisan migrate:fresh` setelah setiap perubahan skema.

### Model

Untuk setiap model:

- `$fillable` atau atribut `#[Fillable]` eksplisit.
- `casts()` untuk tanggal, decimal, boolean, enum.
- Relasi `belongsTo`, `hasMany`, `belongsToMany` dengan return type.
- Scope untuk query berulang: `visible()`, `upcoming()`, `featured()`, `active()`.
- Route key name `slug` untuk halaman publik jika relevan.
- Accessor untuk format harga/tanggal jika dipakai berulang.
- Jangan menaruh query di view.

### Factory dan seeder

- Factory punya state per peran dan status.
- Seeder membuat:
  - 1 admin, 1 pengelola, 1 pengguna biasa (akun demo).
  - 10–20 data domain yang realistis.
  - Relasi yang cukup untuk menguji filter, pagination, dan dasbor.
- Seeder idempotent: lewati jika data sudah ada.
- Gunakan nama, kota, dan deskripsi Indonesia yang wajar.
- Catat kredensial demo di README dan dokumen 06.

Jalankan `php artisan migrate:fresh --seed` dan pastikan tidak error.

## Fase C — Autentikasi dan otorisasi

### Autentikasi

Buat `AuthController` dengan:

- `showLogin`, `login`, `logout`.
- `showRegister`, `register`.
- Regenerasi sesi setelah login; invalidasi setelah logout.
- Validasi kredensial dan pesan error Bahasa Indonesia.
- Registrasi hanya boleh memilih peran non-admin.
- Field tambahan peran (misalnya nama organisasi) divalidasi kondisional.

### Middleware peran

Buat `EnsureUserHasRole`:

```bash
php artisan make:middleware EnsureUserHasRole --no-interaction
```

Daftarkan alias `role` di `bootstrap/app.php` (Laravel 13). Middleware menolak
akses dengan 403 jika peran tidak cocok.

### Policy

Buat policy untuk kepemilikan data:

```bash
php artisan make:policy EventPolicy --model=Event --no-interaction
```

Aturan:

- `update`, `delete` hanya untuk pemilik atau admin sesuai dokumen.
- `view` publik boleh, kecuali data draf.
- Daftarkan policy jika tidak auto-discovery.
- Panggil `$this->authorize()` atau `Gate::authorize()` di controller.

### Form Request

Semua aksi tulis memakai Form Request:

```bash
php artisan make:request StoreEventRequest --no-interaction
php artisan make:request UpdateEventRequest --no-interaction
```

Validasi wajib mencakup:

- Required, tipe, panjang, format.
- Unique dengan pengecualian saat update.
- Tanggal setelah sekarang, akhir setelah mulai.
- Harga dan kapasitas non-negatif.
- File: mime, ukuran, dimensi jika gambar.
- Pesan error Bahasa Indonesia.

## Fase D — Rute dan controller

### Rute

Susun `routes/web.php`:

```php
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    // login, register
});

Route::middleware('auth')->group(function (): void {
    // dashboard, profil, transaksi peserta
});

Route::prefix('organizer')->name('organizer.')->middleware(['auth', 'role:organizer'])
    ->group(function (): void {
        // ...
    });

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        // ...
    });
```

Aturan:

- Named route untuk semua halaman.
- Route model binding; slug untuk publik.
- `Route::resource()` untuk CRUD standar.
- Jangan menaruh logika di closure rute.
- Pastikan urutan rute `create` sebelum `{id}`.

### Controller

- Controller tipis: validasi di request, otorisasi di policy, query di model.
- Eager loading relasi yang dipakai view.
- Pagination 10–15 item.
- Filter dan pencarian memakai query builder yang aman.
- Operasi multi-tabel memakai `DB::transaction()`.
- Redirect dengan `->with('status', '...')` setelah aksi sukses.
- `abort(403)` / `abort(404)` jika perlu.
- Jangan mengembalikan data sensitif ke view.

### Dasbor

- `DashboardController` mengarahkan pengguna ke dasbor sesuai peran.
- Setiap dasbor memuat statistik relevan, aktivitas terbaru, dan aksi cepat.
- Gunakan query agregat yang efisien; jangan memuat semua baris ke PHP.

## Fase E — Tampilan

### Layout

Buat:

- `layouts/app.blade.php` — publik.
- `layouts/auth.blade.php` — login/register.
- `layouts/dashboard.blade.php` — area terautentikasi dengan sidebar.

Setiap layout memuat:

- Meta title/description.
- Font dan aset build.
- Navbar/footer atau sidebar.
- Slot flash message.
- Skip link dan landmark aksesibilitas.

### Komponen

Buat komponen Blade yang dipakai ulang. Untuk komponen tanpa logika, cukup buat
file anonim di `resources/views/components/`; gunakan `php artisan make:component`
hanya jika komponen membutuhkan class:

```bash
php artisan make:component StatCard --no-interaction
```

Minimal:

- Navbar publik dan sidebar dashboard.
- Kartu entitas utama.
- Badge status.
- Tombol (primary/secondary/ghost/danger).
- Input, select, textarea, checkbox dengan label dan error.
- Flash message.
- Empty state.
- Pagination.
- Modal/konfirmasi hapus.
- Kartu statistik.
- Kartu tiket/receipt jika relevan.

Aturan:

- Gunakan token warna dari `DESIGN.md`; jangan warna acak.
- Jangan menduplikasi markup; jadikan komponen.
- Semua teks Bahasa Indonesia.
- Harga `Rp`, tanggal Indonesia.
- Gambar punya `alt`; form punya label.
- Jangan memakai `{!! !!}` untuk input user.

### Halaman

Implementasikan semua halaman di inventaris:

- Publik: beranda, daftar/katalog, detail, login, register.
- Peserta: dasbor, riwayat, detail transaksi/tiket, profil.
- Pengelola: dasbor, daftar data, create, edit, peserta/pendaftar, profil.
- Admin: dasbor, moderasi, kategori, pengguna, transaksi, profil.
- Error: 403, 404, 500.

Setiap halaman:

- Punya state kosong.
- Menampilkan error validasi di dekat field.
- Mempertahankan old input.
- Punya konfirmasi untuk aksi destruktif.
- Responsif di 375/768/1280.

## Fase F — Aturan bisnis dan edge case

Implementasikan seluruh BR dari dokumen 01. Minimal periksa:

- **Duplikasi:** unique index + validasi + pesan jelas.
- **Kapasitas/stok:** cek di server dalam transaksi; tolak jika penuh.
- **Kepemilikan:** policy pada update/delete; jangan hanya sembunyikan tombol.
- **Transisi status:** validasi status awal dan akhir; tolak transisi ilegal.
- **Pembatalan/aktivasi ulang:** izin, syarat waktu, dan efek ke kuota.
- **Waktu:** event/transaksi lewat tidak bisa diubah bebas.
- **Harga:** hitung ulang di server; jangan percaya input client.
- **Hapus:** cegah hapus data yang masih dipakai; gunakan soft delete jika perlu.
- **Peran:** pengguna tidak bisa menaikkan perannya sendiri; admin tidak bisa
  menghapus akunnya sendiri.
- **Upload:** validasi mime/ukuran, nama acak, hapus file lama saat update.

Uji manual setiap aturan, bukan hanya happy path.

## Fase G — Polish

- Halaman 403/404/500 dengan layout konsisten.
- Flash sukses/gagal setelah setiap aksi.
- Empty state dengan CTA.
- Pagination yang mempertahankan query filter.
- Meta title per halaman.
- Favicon.
- Hapus `dd()`, `dump()`, `console.log`, dan komentar TODO.
- Pastikan tidak ada teks Inggris di UI.
- Pastikan tidak ada tautan mati atau tombol tanpa aksi.

## Fase H — Verifikasi

Jalankan:

```bash
php artisan migrate:fresh --seed
php artisan test --compact
vendor/bin/pint --dirty --format agent
npm run build
php artisan route:list
```

Periksa di browser:

- [ ] Beranda dan halaman publik terbuka.
- [ ] Login tiga akun demo berhasil.
- [ ] Setiap peran diarahkan ke dasbor yang benar.
- [ ] Alur inti bisa diselesaikan end-to-end.
- [ ] Aksi lintas peran menghasilkan 403.
- [ ] Form menampilkan error validasi.
- [ ] Aksi destruktif meminta konfirmasi.
- [ ] Halaman kosong menampilkan empty state.
- [ ] Responsif 375/768/1280 tanpa overflow.
- [ ] Console browser bersih.

Tangkap screenshot asli memakai preview/browser tool yang tersedia (Herd,
Playwright, atau browser manual):

- Simpan di `docs/03_Desain_UI_UX/Screenshot/`.
- Nama berurutan: `01-beranda.png`, `02-katalog.png`, dst.
- Minimal 15–25 screenshot, mencakup publik, auth, tiga dasbor, transaksi inti,
  dan satu contoh CRUD per peran.
- Jangan memakai placeholder atau screenshot dari proyek lain.

## Fase I — Dokumentasi

1. Buat `docs/04_Pengembangan_Aplikasi/README.md` sesuai
   `prompts/referensi/format-dokumen.md` bagian 6.
2. Perbarui `README.md` root:
   - Fitur utama (yang benar-benar ada).
   - Peran pengguna.
   - Stack.
   - Instalasi.
   - Akun demo.
   - Perintah pengujian.
3. Perbarui `docs/README.md`: status tahap 00–04.
4. Perbarui `AGENTS.md` jika ada konvensi baru.
5. Catat batasan yang belum diimplementasikan.

## Checklist akhir

- [ ] Semua F di dokumen 01 punya implementasi.
- [ ] Semua BR ditegakkan di server.
- [ ] Semua halaman di inventaris ada.
- [ ] Semua rute tulis punya auth + role + policy/validasi.
- [ ] Tidak ada N+1 pada halaman daftar.
- [ ] Tidak ada dependency baru tanpa izin.
- [ ] `migrate:fresh --seed` sukses.
- [ ] Test yang ada hijau.
- [ ] Pint bersih.
- [ ] Build aset sukses.
- [ ] Screenshot tersimpan.
- [ ] README dan docs diperbarui.

## Laporkan

Tulis ringkasan:

- Jumlah tabel, rute, halaman, dan test.
- Tiga akun demo.
- Alur inti yang sudah bisa diselesaikan.
- Screenshot yang dibuat.
- Fitur yang belum selesai atau sengaja ditunda.
- Risiko yang perlu diuji di tahap 05.

Jangan lanjut ke tahap 05 jika aplikasi belum bisa dijalankan atau alur inti belum
selesai.
