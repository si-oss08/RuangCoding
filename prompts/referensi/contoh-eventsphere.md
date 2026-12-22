# Contoh Acuan — EventSphere

Dokumen ini adalah potret proyek acuan. Gunakan untuk mengkalibrasi kedalaman,
bukan untuk menyalin domain.

---

## Identitas

| Aspek | Nilai |
| --- | --- |
| Nama | EventSphere |
| Tagline | Sistem Informasi Penyelenggaraan Event Berbasis Web |
| Domain | Katalog event, pendaftaran, tiket digital, pengelolaan event |
| Stack | Laravel 13.40, PHP 8.4, MySQL, Blade, Tailwind CSS 4 |
| URL lokal | `http://eventsphere.test` |
| Bahasa | Indonesia |
| Tema | Gelap premium "Midnight Gold" |

---

## Peran

| Peran | Hak akses inti |
| --- | --- |
| Pengunjung | Beranda, katalog, filter, detail event, registrasi, login |
| Peserta | Mendaftar event, tiket digital, riwayat, pembatalan, profil |
| Penyelenggara | CRUD event miliknya, daftar pendaftar, verifikasi kehadiran, pendapatan |
| Administrator | Moderasi event, kategori, pengguna, seluruh pendaftaran, statistik |

Pola yang bisa ditiru: satu pengunjung publik + tiga peran terautentikasi, dengan
dasbor dan batas akses yang jelas.

---

## Modul dan Fitur

1. **Autentikasi dan profil** — registrasi peserta/penyelenggara, login, logout,
   edit profil, ubah kata sandi.
2. **Katalog publik** — pencarian, filter kategori/kota, pengurutan, detail event,
   rekomendasi.
3. **Pendaftaran** — cegah duplikasi, cek kuota, kode tiket unik, pembatalan,
   aktivasi ulang, verifikasi kehadiran.
4. **Pengelolaan event** — CRUD, poster, status draf/terbit/selesai/dibatalkan,
   daftar pendaftar, pendapatan.
5. **Administrasi** — kategori, moderasi event, pengguna dan peran, seluruh
   pendaftaran, statistik global.
6. **Dasbor** — statistik per peran, aktivitas terbaru, event mendatang.

---

## Model Data

| Tabel | Fungsi | Relasi kunci |
| --- | --- | --- |
| `users` | Akun dan peran | hasMany events, registrations |
| `categories` | Kategori event | hasMany events |
| `events` | Data event | belongsTo organizer, category; hasMany registrations |
| `registrations` | Pendaftaran dan tiket | belongsTo user, event; unique user+event |

Pola yang bisa ditiru: 4–7 tabel domain, foreign key jelas, unique constraint untuk
kunci bisnis, enum status, factory state per peran/status.

---

## Skala Dokumen

| Artefak | Jumlah |
| --- | ---: |
| Kebutuhan fungsional | 32 |
| Kebutuhan non-fungsional | 11 |
| Aturan bisnis | 14 |
| Halaman aplikasi | 24 |
| Wireframe | 24 |
| Kelas feature test | 7 |
| Akun demo | 3 |

---

## Halaman Utama

- Publik: beranda, katalog, detail event, login, register, 403, 404.
- Peserta: dasbor, tiket saya, detail tiket, profil.
- Penyelenggara: dasbor, event saya, buat event, edit event, daftar peserta, profil.
- Admin: dasbor, kelola event, detail event, kategori (index/create/edit), pengguna,
  pendaftaran, profil.

Pola yang bisa ditiru: setiap peran punya dasbor, setiap entitas punya index + form,
dan halaman error memakai layout yang sama.

---

## Aturan Bisnis Contoh

- Satu pengguna hanya boleh mendaftar satu kali pada event yang sama.
- Pendaftaran ditolak jika kuota penuh atau event sudah dimulai.
- Peserta hanya bisa membatalkan pendaftarannya sendiri.
- Penyelenggara hanya bisa mengubah event miliknya.
- Event yang sudah dimulai tidak bisa diedit bebas.
- Status pendaftaran mengikuti transisi: pending → confirmed → attended, atau
  cancelled.
- Kode tiket unik dan tidak bisa diubah peserta.
- Admin tidak bisa menghapus akunnya sendiri.

Pola yang bisa ditiru: aturan bisnis yang spesifik, bisa diuji, dan punya kasus
negatif.

---

## Design System

- Nama: **Midnight Gold**.
- Permukaan: hitam pekat, panel arang, border tipis.
- Aksen: emas untuk aksi utama dan status penting; crimson hanya untuk destruktif.
- Tipografi: Montserrat untuk display, Inter untuk body.
- Bentuk: radius kecil, border 1px, tanpa glassmorphism dan shadow besar.
- Komponen: tombol primer/sekunder/ghost/danger, input, kartu event, badge status,
  sidebar, tiket, stat card, flash, pagination.

Pola yang bisa ditiru: satu tema dengan aturan "jangan" yang eksplisit, token warna
di `resources/css/app.css`, dan komponen yang dipakai ulang.

---

## Pengujian

Kelas feature test acuan:

- `PublicPagesTest`
- `AuthenticationTest`
- `RoleAccessTest`
- `EventRegistrationTest`
- `OrganizerEventManagementTest`
- `AdminManagementTest`
- `ProfileTest`

Cakupan: halaman publik, login/registrasi, batas peran 403, pendaftaran ganda,
kuota, pembatalan, kepemilikan event, moderasi admin, validasi, profil.

Pola yang bisa ditiru: satu kelas per modul, test negatif untuk setiap aturan bisnis,
dan matriks F → test di laporan pengujian.

---

## Yang Ditiru

- Kedalaman analisis: masalah, aktor, F/NF/BR, matriks, alur.
- Keterlacakan: requirement → rancangan → rute → tabel → test.
- Konsistensi istilah dan status di kode, dokumen, dan UI.
- Satu design system yang diterapkan disiplin.
- Dokumentasi yang saling merujuk dan memakai tabel.
- Screenshot asli dan akun demo yang benar-benar bisa dipakai.

## Yang Tidak Ditiru

- Domain event, nama EventSphere, nama orang, dan isi cerita.
- Palet Midnight Gold jika domain baru tidak cocok.
- Jumlah fitur yang dipaksakan; sesuaikan dengan domain, tetap penuh.
- Kode yang tidak relevan; tulis ulang sesuai kebutuhan.
