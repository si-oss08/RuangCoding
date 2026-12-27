# Panduan Penggunaan Aplikasi — EventRuangCoding

| Atribut | Keterangan |
| --- | --- |
| Judul | Panduan Penggunaan Aplikasi EventRuangCoding |
| Subjudul | Platform Event dan Kompetisi Coding |
| Versi | `1.0` |
| Tanggal | 23 Desember 2026 |
| Status | Panduan pengguna versi EventRuangCoding |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `routes/web.php`, `app/Models/`, `app/Services/`, `app/Http/Controllers/`, `resources/views/`, `docs/05_Pengujian_Sistem/laporan-pengujian.md`, `docs/06_Aplikasi_Final/README.md`, `DESIGN.md` |

> Panduan ini ditulis untuk tiga aktor aplikasi: **Pengunjung Publik**, **Peserta**, dan **Penyelenggara**, serta operator teknis yang menyiapkan akun penyelenggara. Semua nama tombol, label kolom, dan pesan mengikuti teks yang tampil di aplikasi. Aplikasi berbahasa Indonesia dengan zona waktu `Asia/Jakarta` (WIB).

## Daftar Isi

1. [Tentang Aplikasi](#1-tentang-aplikasi)
2. [Memulai](#2-memulai)
3. [Panduan Pengunjung Publik](#3-panduan-pengunjung-publik)
4. [Panduan Peserta](#4-panduan-peserta)
5. [Panduan Penyelenggara](#5-panduan-penyelenggara)
6. [Alur Ringkas Event](#6-alur-ringkas-event)
7. [Penyelesaian Masalah](#7-penyelesaian-masalah)
8. [Keamanan dan Privasi Data](#8-keamanan-dan-privasi-data)
9. [Glosarium](#9-glosarium)
10. [Menjalankan Aplikasi di Lokal](#10-menjalankan-aplikasi-di-lokal)
11. [Referensi](#11-referensi)

## 1. Tentang Aplikasi

EventRuangCoding mempertemukan peserta dengan seminar, workshop, hackathon, kompetisi, bootcamp, dan meetup coding. Penyelenggara membuat dan menerbitkan event, peserta mendaftar untuk mendapat tiket digital, melakukan check-in saat acara, mengirim karya untuk event kompetisi, dan melihat hasil setelah penyelenggara mempublikasikannya.

### 1.1 Tiga Aktor

| Aktor | Perlu login? | Yang dapat dilakukan |
| --- | --- | --- |
| **Pengunjung Publik** | Tidak | Membuka beranda, katalog event, detail event, papan peringkat yang sudah dipublikasikan, halaman masuk, dan pendaftaran peserta |
| **Peserta** | Ya (email atau NPM) | Mendaftar event, membuka tiket digital, check-in, membatalkan pendaftaran sebelum event dimulai, mengirim karya kompetisi, melihat hasil yang dipublikasikan |
| **Penyelenggara** | Ya (email) | Membuat/mengubah/menerbitkan/menghapus event miliknya, membuka dan mengelola check-in, memantau peserta, menilai karya, mempublikasikan hasil, mengekspor rekap, mereset password peserta eventnya |

Hanya dua peran yang dapat login: **Penyelenggara** dan **Peserta**. Tidak ada peran administrator web. Akun penyelenggara baru dibuat oleh operator teknis melalui perintah Artisan (lihat bagian 5.15).

### 1.2 Kategori dan Mode Event

| Kategori | Cocok untuk |
| --- | --- |
| `Seminar` | Berbagi wawasan dan tren teknologi |
| `Workshop` | Belajar praktik langsung bersama mentor |
| `Hackathon` | Membangun solusi dalam waktu terbatas |
| `Kompetisi` | Mengadu karya terbaik di hadapan juri |
| `Bootcamp` | Pelatihan intensif dengan materi terarah |
| `Meetup` | Bertemu dan berjejaring dengan komunitas |

| Mode pelaksanaan | Label di aplikasi |
| --- | --- |
| `offline` | Offline |
| `online` | Online |
| `hybrid` | Hybrid |

### 1.3 Status Event

| Nilai status | Label di halaman | Kapan tampil di katalog publik? | Pendaftaran dibuka? |
| --- | --- | --- | --- |
| `draft` | Draft | Tidak | Tidak |
| `published` | Pendaftaran Dibuka | Ya | Ya, selama batas pendaftaran belum lewat |
| `ongoing` | Sedang Berlangsung | Ya | Tidak (kecuali diubah kembali ke `published` lewat edit) |
| `completed` | Selesai | Ya | Tidak |
| `cancelled` | Dibatalkan | Tidak | Tidak |

Catatan status:

- Halaman detail event memakai filter status; event berstatus `draft` dan `cancelled` menghasilkan respons 404 bila dibuka lewat URL langsung.
- Tombol `Terbitkan ke Katalog` / `Tarik ke Draft` di panel event hanya untuk event berstatus `draft` atau `published`. Event `ongoing`, `completed`, atau `cancelled` menampilkan tombol `Status Terkunci` dan status tidak dapat diubah lewat tombol tersebut.
- Membuka check-in otomatis mengubah status event menjadi `ongoing`.
- Status `completed` dan `cancelled` dapat dipilih lewat form Edit Event.

### 1.4 Status Kehadiran

| Nilai | Label | Dipicu oleh |
| --- | --- | --- |
| `belum_hadir` | Belum Hadir | Awal pendaftaran |
| `hadir` | Hadir | Check-in peserta sebelum batas terlambat |
| `terlambat` | Terlambat | Check-in peserta setelah batas terlambat |
| `tidak_hadir` | Tidak Hadir | Diubah manual oleh penyelenggara |
| `izin` | Izin | Diubah manual oleh penyelenggara |

Status kehadiran dan verifikasi adalah dua hal terpisah. Tombol `Verifikasi` / `Terverifikasi` hanya menandai `attendance_verified_at` dan **tidak mengubah** status kehadiran.

### 1.5 Kode dan Format

| Jenis kode | Format | Kapan dibuat | Sifat |
| --- | --- | --- | --- |
| Kode event | `EVT-XXXXXX` | Saat event dibuat | Tetap; tidak berubah saat event diubah |
| Kode tiket | `TIX-XXXXXXXX` | Saat peserta mendaftar event | Unik per event+peserta |
| Kode check-in | `CHK-XXXXXX` | Saat penyelenggara membuka check-in | Dapat dirotasi; kode lama langsung tidak berlaku |
| Password sementara | Pola `S9!XXXX#NN` | Saat penyelenggara mereset password peserta | Ditampilkan sekali; wajib diganti saat login |

Semua kode memakai alfabet tanpa karakter ambigu `O`, `I`, `0`, `1` (`ABCDEFGHJKLMNPQRSTUVWXYZ23456789`). Slug event dibuat dari judul dan tetap stabil saat event diubah.

### 1.6 Rumus Skor Kompetisi

Skor hanya untuk event kompetisi. Juri mengisi empat komponen bilangan bulat 0–100:

| Komponen | Bobot | Label di form penilaian |
| --- | ---: | --- |
| Inovasi | 25% | `Inovasi (25%)` |
| Fungsionalitas | 35% | `Fungsionalitas (35%)` |
| Kualitas Kode | 20% | `Kualitas Kode (20%)` |
| Presentasi | 20% | `Presentasi & Dampak (20%)` |

Total dihitung **di server**:

```text
Total = (Inovasi × 0.25) + (Fungsionalitas × 0.35) + (Kualitas Kode × 0.20) + (Presentasi × 0.20)
```

Nilai komponen dibatasi 0–100, total dibulatkan dua desimal. Satu pendaftaran hanya memiliki satu skor; menyimpan ulang akan menimpa skor lama.

## 2. Memulai

### 2.1 Alamat Aplikasi

| Lingkungan | Alamat |
| --- | --- |
| Lokal | `http://ruangcoding.test` (atau `http://127.0.0.1:8000` bila memakai `php artisan serve`) |
| Hosting sebelumnya | <https://ruang-coding.infinityfreeapp.com/> (versi domain lama; versi event perlu redeploy) |

Gunakan peramban modern (Chrome, Edge, Firefox, atau Safari terbaru) dengan JavaScript aktif. Saat pertama kali membuka aplikasi dalam satu sesi peramban, layar splash branding tampil singkat lalu masuk ke halaman. Splash hanya tampil sekali per sesi.

### 2.2 Akun Demo Lokal

Akun demo hanya tersedia di lingkungan lokal/pengujian melalui `DemoLocalSeeder` (seeder menolak berjalan di `production`).

| Aktor | Nama | Kredensial |
| --- | --- | --- |
| Penyelenggara | Hendra Wijaya | Email `penyelenggara@eventruangcoding.test` · Password `penyelenggara123` |
| Peserta | Peserta Demo | NPM `24105111001` atau email `peserta@eventruangcoding.test` · Password `peserta123` |
| Peserta kedua | Rani Pratama | NPM `24105111002` · Password `peserta123` |

### 2.3 Mendaftar sebagai Peserta

Akun peserta dapat dibuat sendiri dari halaman publik. Satu akun dapat dipakai untuk banyak event.

1. Klik `Masuk` di header atau `Daftar Peserta` di beranda.
2. Pada halaman `DAFTAR PESERTA`, isi:
   - `Nama Lengkap *`
   - `Email *` — harus unik
   - `NPM / ID Peserta (Opsional)` — 6–20 digit angka, harus unik bila diisi
   - `Password * (min. 8 karakter)`
   - `Ulangi Password *`
3. Klik `Daftar & Masuk`.
4. Akun langsung masuk sebagai **Peserta** dan diarahkan ke `Dashboard Peserta` dengan pesan `Pendaftaran berhasil. Selamat datang di EventRuangCoding.`

Catatan:

- Peran selalu dipaksa menjadi peserta; tidak ada pilihan peran di form.
- Email atau NPM yang sudah terdaftar akan ditolak dengan pesan validasi.
- NPM yang bukan 6–20 digit angka akan ditolak.

### 2.4 Masuk

1. Klik `Masuk` di header atau buka `/login`.
2. Isi `Email / NPM (Peserta) *`:
   - Penyelenggara: gunakan email.
   - Peserta: gunakan email atau NPM.
3. Isi `Password *`. Centang `Ingat saya` bila ingin sesi diingat di peramban ini.
4. Klik `Masuk ke EventRuangCoding`.
5. Aplikasi mengarahkan ke dashboard sesuai peran:
   - Penyelenggara → `Dashboard Penyelenggara`
   - Peserta → `Dashboard Peserta`

Aturan keamanan login:

- Kredensial salah menampilkan `Kredensial tidak valid.`
- Setelah **5 percobaan gagal** dalam satu menit, percobaan berikutnya dibatasi sementara dan menampilkan pesan tunggu.
- Peserta yang baru direset penyelenggara akan langsung diarahkan ke halaman `WAJIB GANTI PASSWORD` setelah login.

### 2.5 Ganti Password

Halaman `GANTI PASSWORD` (`WAJIB GANTI PASSWORD`) dipakai bila akun memiliki password sementara.

1. Isi `Password Saat Ini *`.
2. Isi `Password Baru * (min. 8)` dan `Ulangi Password Baru *`.
3. Klik `Simpan Password Baru`.
4. Bila berhasil, muncul pesan `Password berhasil diganti.` dan Anda diarahkan ke dashboard.

Selama password sementara belum diganti, semua halaman lain akan mengarahkan kembali ke halaman ganti password.

### 2.6 Keluar

1. Klik tombol `Keluar` di header.
2. Pada dialog `Keluar dari akun ini?`, klik `Ya, keluar` (atau `Batal` untuk tetap masuk).
3. Sesi berakhir dan Anda diarahkan ke halaman login. Halaman terproteksi tidak dapat dibuka kembali tanpa login.

### 2.7 Navigasi Utama

| Kondisi | Elemen header |
| --- | --- |
| Belum masuk | Logo `EVENT RUANGCODING`, `Katalog Event`, `Masuk` |
| Sudah masuk | Logo, `Katalog Event`, `Dashboard`, nama pengguna + badge peran (`PENYELENGGARA`/`PESERTA`), `Keluar` |

Pesan status (flash message) tampil di bawah header dengan latar kuning-volt dan hilang otomatis setelah beberapa detik.

## 3. Panduan Pengunjung Publik

Pengunjung publik dapat menjelajah tanpa akun.

### 3.1 Beranda

Buka `/`. Beranda menampilkan:

- Label `EVENT // CODING COMMUNITY` dan judul `TEMUKAN EVENT CODINGMU.`
- Tombol `Jelajahi Katalog Event` serta `Daftar Peserta` (atau `Buka Dashboard` bila sudah masuk)
- Statistik publik: `Event Publik`, `Peserta Aktif`, `Kompetisi`
- Bagian penjelasan katalog, tiket digital, dan kompetisi karya
- `EVENT UNGGULAN` berisi maksimal tiga event publik terdekat; klik kartu untuk membuka detail
- `KATEGORI EVENT` dengan 6 jenis kategori
- Ajakan `SIAP IKUT EVENT BERIKUTNYA?` dengan tombol `Lihat Katalog Event`

Bila belum ada event publik, bagian unggulan menampilkan `Belum ada event yang dipublikasikan.`

### 3.2 Katalog Event

1. Buka `/events` atau klik `Katalog Event` / `Jelajahi Katalog Event`.
2. Gunakan form filter:
   - `Cari Event / Lokasi` — mencari pada judul, lokasi, atau kategori
   - `Kategori` — pilih `Semua Kategori` atau salah satu dari 6 kategori
3. Klik `Terapkan Filter`.
4. Jumlah hasil tampil sebagai `{n} event ditemukan`. Bila filter aktif, klik `Reset` untuk mengembalikan daftar.
5. Klik `Lihat Detail →` pada kartu event.

Aturan tampilan katalog:

- Hanya event dengan status `published`, `ongoing`, atau `completed` yang tampil.
- Urutan menampilkan `ongoing` lebih dulu, lalu `published`, lalu `completed`, kemudian berdasarkan waktu mulai.
- Kartu event menampilkan kategori, status, judul, ringkasan deskripsi, jadwal, lokasi/mode, jumlah peserta terdaftar (dan kuota bila ada), serta nama penyelenggara.
- Bila tidak ada hasil, tampil `Event tidak ditemukan.` dengan tombol `Lihat Semua Event`.

### 3.3 Detail Event

Halaman detail menampilkan:

- Kategori, status, badge `Event Kompetisi` (bila kompetisi), dan mode (bila bukan offline)
- Judul, deskripsi, `KODE EVENT`, dan `PENYELENGGARA`
- `INFORMASI EVENT`: `Mulai`, `Selesai`, `Lokasi`, `Batas Pendaftaran`, `Kuota Peserta`, dan `Batas Pengumpulan Karya` (khusus kompetisi)
- Kotak `// PENDAFTARAN` — `AMBIL KURSI EVENT INI.` dengan tombol sesuai kondisi:
  - Pengunjung belum masuk: `Masuk` dan `Daftar Peserta`
  - Peserta sudah terdaftar aktif: badge `TERDAFTAR`, kode tiket, tombol `Buka Tiket Digital →`
  - Peserta belum terdaftar dan pendaftaran dibuka: `Daftar Event Sekarang` (atau `Daftar Ulang Sekarang` bila pernah dibatalkan)
  - Pendaftaran ditutup: teks `Pendaftaran event ini sudah ditutup.`
  - Penyelenggara yang masuk: teks arahan dan tombol `Buka Dashboard`
- `// CATATAN_PESERTA` berisi pengingat akun, tiket digital, dan kompetisi

Papan peringkat:

- Bagian `Papan Peringkat` dengan label `HASIL RESMI` hanya tampil pada event kompetisi yang hasilnya sudah dipublikasikan (`is_result_published`).
- Tabel menampilkan `Rank`, `Peserta`, `Karya`, dan `Skor Akhir`. Bila belum ada skor, tampil `Belum ada karya yang dinilai.`
- Catatan privat juri tidak pernah tampil di halaman publik.

Event berstatus `draft` atau `cancelled` tidak dapat dibuka publik (404).

### 3.4 Halaman Error

| Kode | Judul | Kapan muncul |
| ---: | --- | --- |
| 403 | `AKSES DITOLAK` | Membuka halaman/data milik peran atau pengguna lain |
| 404 | `TIDAK DITEMUKAN` | URL tidak dikenal atau event tidak publik |
| 500 | `GANGGUAN SERVER` | Terjadi kesalahan server |

Setiap halaman error menyediakan tombol `Kembali ke Beranda`.

## 4. Panduan Peserta

### 4.1 Dashboard Peserta

Setelah login sebagai peserta, halaman `/peserta` menampilkan:

- Label `// DASHBOARD_PESERTA` dan sapaan `HALO, {Nama}`
- Tombol `Cari Event Baru` dan `Hasil Kompetisi`
- Bagian `Tiket & Event Saya`:
  - Kartu tiap pendaftaran aktif menampilkan kategori, status event, judul, jadwal, lokasi/mode, `Kode Tiket`, badge kehadiran, kode tiket, status karya (untuk kompetisi), tombol `Buka Tiket`, badge `Check-in Dibuka` (bila sesi check-in sedang buka dan Anda belum check-in), dan tombol `Batalkan` (bila masih dapat dibatalkan)
  - Bila kosong: `Belum ada tiket aktif.` dengan tombol `Lihat Katalog Event`
- `Riwayat Pembatalan` (bila ada pendaftaran yang dibatalkan) berisi judul event, waktu `Dibatalkan ...`, dan tombol `Daftar Ulang` bila pendaftaran event masih dibuka
- `Rekomendasi Event` berisi maksimal tiga event `published` yang belum Anda ikuti, dengan tombol `Detail` dan `Daftar`

### 4.2 Mendaftar Event

1. Buka katalog dan pilih satu event, atau klik `Daftar` pada kartu `Rekomendasi Event`.
2. Di halaman detail event, klik `Daftar Event Sekarang` (atau `Daftar Ulang Sekarang`).
3. Bila berhasil, Anda diarahkan ke halaman tiket digital dengan pesan `Pendaftaran berhasil. Tiket digitalmu aktif: TIX-XXXXXXXX`.

Syarat dan penolakan pendaftaran:

| Kondisi | Pesan yang muncul |
| --- | --- |
| Event belum/tidak berstatus `published` atau batas pendaftaran lewat | `Pendaftaran event sudah ditutup.` |
| Jumlah pendaftar aktif sudah mencapai kuota | `Kuota peserta event sudah penuh.` |
| Anda sudah terdaftar aktif di event yang sama | `Kamu sudah terdaftar di event ini.` |

Catatan: satu event hanya memiliki satu pendaftaran per peserta. Bila pendaftaran sebelumnya sudah dibatalkan, mendaftar ulang akan mengaktifkan kembali pendaftaran tersebut dengan kode tiket baru, selama pendaftaran masih dibuka, kuota tersedia, dan belum check-in.

### 4.3 Tiket Digital Peserta

Buka lewat tombol `Buka Tiket` di dashboard atau `Buka Tiket Digital →` di halaman event. Halaman tiket menampilkan:

- Header `TIKET DIGITAL PESERTA` dengan kategori, status event, judul, jadwal WIB, lokasi/mode, penyelenggara, badge status pendaftaran (`Terkonfirmasi`/`Dibatalkan`), badge kehadiran, dan badge `Kompetisi` bila relevan
- Kotak `Kode Tiket` berisi kode `TIX-XXXXXXXX` dan tombol `Salin Kode`
- Bagian `Check-in Kehadiran`
- Bagian `Pengumpulan Karya` (khusus event kompetisi)
- Aside `Hasil Penilaian Juri` atau `HASIL MASIH TERKUNCI` (khusus event kompetisi)
- `Informasi Event` berisi deskripsi, `Kode Event`, tombol `Halaman Publik Event`, dan tombol `Batalkan Pendaftaran` bila memenuhi syarat

### 4.4 Check-in Kehadiran

Check-in dilakukan dari halaman tiket saat penyelenggara membuka sesi.

Kondisi halaman:

| Kondisi | Tampilan |
| --- | --- |
| Sesi check-in belum dibuka | `Check-in Belum Dibuka` |
| Sesi dibuka dan Anda belum check-in | Label `DIBUKA · {timer}`, input `Kode Check-in` (placeholder `CHK-XXXXXX`), tombol `Check-in Sekarang` |
| Sudah check-in | `CHECK-IN BERHASIL` dengan status kehadiran dan waktu check-in |

Langkah check-in:

1. Lihat kode `CHK-XXXXXX` pada layar proyektor penyelenggara.
2. Buka tiket digital, ketik kode pada kolom `Kode Check-in` (huruf besar/kecil tidak dibedakan).
3. Klik `Check-in Sekarang`.
4. Bila berhasil, muncul pesan `Check-in berhasil. Selamat menikmati event!` dan panel berubah menjadi `CHECK-IN BERHASIL`.

Aturan penting:

- Kode hanya berlaku saat sesi check-in terbuka; setelah sesi ditutup atau kode dirotasi, kode lama ditolak.
- Status `Hadir` atau `Terlambat` ditentukan **server** berdasarkan selisih waktu check-in dengan waktu sesi dibuka dan `Batas Terlambat` yang diatur penyelenggara — bukan waktu mulai event.
- Bila melewati batas terlambat, status otomatis `Terlambat`.
- Kode salah menampilkan `Kode check-in salah.`
- Sesi tutup menampilkan `Check-in belum dibuka atau sudah ditutup.`
- Percobaan kode dibatasi 5 kali per 60 detik per pengguna/IP; setelah itu muncul pesan tunggu dalam detik.
- Timer pada halaman diperbarui otomatis dari server setiap 12 detik.
- Peserta yang belum aktif (pendaftaran dibatalkan) tidak dapat check-in dan diminta mendaftar ulang.

### 4.5 Membatalkan Pendaftaran

Peserta dapat membatalkan dari dashboard (`Batalkan`) atau halaman tiket (`Batalkan Pendaftaran`), lalu konfirmasi dialog `Batalkan pendaftaran event ini?`.

Pembatalan hanya dapat dilakukan bila:

- Pendaftaran masih aktif (`Terkonfirmasi`)
- Belum check-in
- Belum melewati waktu mulai event
- Status event belum `ongoing`, `completed`, atau `cancelled`

Bila berhasil, muncul `Pendaftaran event dibatalkan.`, pendaftaran pindah ke `Riwayat Pembatalan`. Bila tidak memenuhi syarat, muncul pesan penolakan (misalnya `Pendaftaran tidak dapat dibatalkan setelah check-in.` atau `Pembatalan hanya dapat dilakukan sebelum event dimulai.`).

### 4.6 Pengumpulan Karya (Event Kompetisi)

Bagian `Pengumpulan Karya` pada halaman tiket menampilkan batas waktu `Batas: ... WIB`.

#### Mengirim karya pertama kali

1. Pastikan pendaftaran aktif dan waktu masih sebelum `submission_deadline`, serta status event `published` atau `ongoing`.
2. Pada form `Kirim Karya Baru`, isi:
   - `Judul Karya *` — maksimal 150 karakter
   - `Deskripsi Singkat` — opsional, maksimal 1000 karakter
   - `Link Demo *` — wajib diawali `http://` atau `https://`
   - `Link Repository *` — wajib diawali `http://` atau `https://`
   - `File ZIP Karya (Opsional, maks. 10 MB)` — hanya berkas `.zip`
3. Klik `Kirim Karya`.
4. Bila berhasil, muncul pesan `Karya berhasil terkirim.` dan kartu karya tampil dengan badge `TERKIRIM`, tautan demo/repo, serta tombol `Unduh ZIP (...)` bila ZIP diunggah.

#### Memperbarui karya

Selama batas waktu belum lewat, form berubah menjadi `Perbarui Karya`. Ubah data yang perlu lalu klik `Simpan Perubahan Karya`. Pengiriman ulang memperbarui karya yang sama (tidak membuat duplikat). Bila mengunggah ZIP baru, ZIP akan diganti; bila tidak mengunggah ZIP, ZIP sebelumnya dipertahankan.

#### Validasi dan penguncian

| Kondisi | Hasil |
| --- | --- |
| Setelah batas waktu atau event belum/tidak menerima karya | Kotak `Pengumpulan karya terkunci.`; tidak ada form |
| Event non-kompetisi | Bagian pengumpulan karya tidak tampil |
| Tautan bukan `http://`/`https://` | Ditolak: `Link demo harus diawali http:// atau https://.` atau `Link repository harus diawali http:// atau https://.` |
| Berkas bukan `.zip` | Ditolak: `File harus berformat .zip.` |
| Berkas lebih dari 10 MB | Ditolak: `Ukuran ZIP maksimal 10 MB.` |
| Pendaftaran dibatalkan | Karya tidak dapat dikirim |

Penyimpanan ZIP bersifat privat dengan nama acak 40 karakter di disk `local` (`storage/app/private/submissions/zip`). Unduhan ZIP hanya dapat dilakukan oleh pemilik karya dan penyelenggara event terkait; pengguna lain mendapat 403.

### 4.7 Hasil Penilaian dan Papan Peringkat

#### Di halaman tiket

- Sebelum penyelenggara mempublikasikan hasil, untuk event kompetisi muncul `HASIL MASIH TERKUNCI` dengan keterangan bahwa skor tampil setelah publikasi.
- Setelah dipublikasikan dan Anda memiliki skor, tampil `Hasil Penilaian Juri`: `Skor Akhir`, empat komponen (`Inovasi (25%)`, `Fungsionalitas (35%)`, `Kualitas Kode (20%)`, `Presentasi (20%)`), `Umpan Balik Juri` (bila ada), dan tombol `Lihat Papan Peringkat →`.
- Catatan privat juri tidak pernah ditampilkan.

#### Halaman `Hasil Kompetisi`

Buka lewat tombol `Hasil Kompetisi` di dashboard peserta atau tombol `Lihat Papan Peringkat →`.

- Header `// HASIL_KOMPETISI` dan judul `SKOR & PAPAN PERINGKAT`.
- Bila belum ada hasil yang dipublikasikan: `Belum ada hasil yang dipublikasikan.` dengan tombol `Cari Kompetisi`.
- Untuk tiap kompetisi yang Anda ikuti dan sudah dipublikasikan:
  - Kartu `Skor Kamu` berisi total, badge `PERINGKAT #`, empat komponen (`Inovasi`, `Fungsi`, `Kode`, `Presentasi`), dan `Umpan Balik Juri`
  - Bila karya belum dinilai: `Karya kamu belum dinilai oleh juri untuk kompetisi ini.`
  - `Papan Peringkat` dengan label `HASIL RESMI`: kolom `Rank`, `Peserta`, `Skor Akhir`; baris Anda ditandai badge `ANDA`
  - Klik `Halaman Event` untuk membuka halaman publik event
- Papan peringkat diurutkan menurun berdasarkan skor akhir; bila belum ada skor tampil `Belum ada karya yang dinilai.`

Guru besar skor tidak ditampilkan di halaman peserta. Bila penyelenggara menarik publikasi hasil, halaman kembali terkunci.

## 5. Panduan Penyelenggara

### 5.1 Dashboard Penyelenggara

Setelah login sebagai penyelenggara, halaman `/penyelenggara` menampilkan:

- Label `// PANEL_PENYELENGGARA`, judul `KELOLA EVENT & PESERTA`, dan tombol `+ Buat Event Baru`
- Kartu statistik: `Total Event`, `Peserta Terdaftar`, `Sudah Check-in`, `Check-in Aktif`
- Bagian `EVENT SAYA` berisi kartu event milik Anda: kategori, status, judul, jadwal, mode, `Kode Event`, jumlah peserta/check-in/karya, dan badge `CHECK-IN OPEN` bila sesi check-in sedang terbuka
- Tautan `Lihat katalog publik →` dan `Dashboard` di header

Kartu event hanya menampilkan event milik akun Anda; penyelenggara lain tidak dapat membuka atau mengelola event Anda (403).

### 5.2 Membuat Event Baru

1. Klik `+ Buat Event Baru`.
2. Pada halaman `BUAT EVENT BARU`, lengkapi:
   - `Judul Event *` — maksimal 150 karakter
   - `Kategori *` — Seminar/Workshop/Hackathon/Kompetisi/Bootcamp/Meetup
   - `Mode Pelaksanaan *` — Offline/Online/Hybrid
   - `Lokasi / Platform *` — maksimal 200 karakter
   - `Deskripsi Event *` — maksimal 5000 karakter
   - `Waktu Mulai *`
   - `Waktu Selesai *` — harus setelah waktu mulai
   - `Batas Pendaftaran *` — harus sebelum atau sama dengan waktu mulai
   - `Kuota Peserta (Opsional)` — 1–100000; kosongkan untuk tanpa batas
   - `Status Event *` — saat membuat hanya `Draft (belum tampil di katalog)` atau `Published (pendaftaran dibuka)`
   - Centang `Event kompetisi / hackathon` bila event menerima karya dan penilaian juri; lalu isi `Batas Pengumpulan Karya *` (wajib untuk kompetisi dan tidak boleh sebelum waktu mulai)
3. Klik `Simpan Event`.
4. Bila berhasil, muncul pesan `Event dibuat. Kode event: EVT-XXXXXX` dan Anda diarahkan ke panel `Kelola Event`.

Catatan:

- Slug dan kode `EVT-XXXXXX` dibuat otomatis saat disimpan.
- Batas pengumpulan karya wajib untuk event kompetisi; bila kosong muncul `Batas pengumpulan karya wajib diisi untuk event kompetisi.`
- Event non-kompetisi tidak menyimpan `submission_deadline` dan publikasi hasil selalu `false`.

### 5.3 Mengubah Event

1. Dari panel `Kelola Event` atau `EVENT SAYA`, klik `Edit Event`.
2. Pada halaman `EDIT EVENT`, ubah field yang diperlukan. Saat edit, pilihan `Status Event *` mencakup kelima status: `Draft (belum tampil di katalog)`, `Published (pendaftaran dibuka)`, `Ongoing (sedang berlangsung)`, `Completed (selesai)`, `Cancelled (dibatalkan)`.
3. Klik `Simpan Perubahan`.

Yang **tidak** berubah saat edit:

- Slug event
- Kode event `EVT-XXXXXX`
- Riwayat pendaftaran dan tiket peserta

Bila Anda menghapus centang `Event kompetisi / hackathon`, status publikasi hasil otomatis dinonaktifkan dan batas pengumpulan karya dikosongkan.

Pesan berhasil: `Event diperbarui.`

### 5.4 Menerbitkan dan Menarik Event

Dari panel `Kelola Event`:

| Status saat ini | Tombol | Hasil |
| --- | --- | --- |
| `draft` | `Terbitkan ke Katalog` | Status menjadi `published`; pesan `Event diterbitkan dan tampil di katalog publik.` |
| `published` | `Tarik ke Draft` | Status menjadi `draft`; pesan `Event dikembalikan ke draft.` |
| `ongoing`/`completed`/`cancelled` | `Status Terkunci` | Tidak dapat diubah lewat tombol; muncul pesan bahwa event yang berlangsung/selesai tidak dapat dikembalikan ke draft |

Tombol `Lihat Halaman Publik` hanya tampil bila event berstatus publik.

### 5.5 Panel `Kelola Event`

Panel event menampilkan statistik (`Peserta Terkonfirmasi`, `Sudah Check-in`, `Karya Masuk`, `Sudah Dinilai`), panel check-in, `Aksi Cepat`, dan tabel `Peserta Terdaftar (n)`.

#### 5.5.1 Membuka Check-in

Saat check-in belum terbuka (badge `CLOSED`):

1. Isi `Durasi (menit)` — minimal 5, maksimal 1440, default 30.
2. Isi `Batas Terlambat` — minimal 1, maksimal 240 menit, default 15 (atau nilai terakhir event).
3. Klik `Buka Check-in`.

Aturan:

- Check-in hanya dapat dibuka untuk event berstatus `published` atau `ongoing`. Event `draft`/`completed`/`cancelled` ditolak dengan pesan `Check-in hanya dapat dibuka untuk event yang sudah diterbitkan.`
- Bila sesi masih terbuka, buka ulang ditolak: `Check-in event ini masih terbuka. Tutup terlebih dahulu sebelum membuka ulang.`
- Membuka check-in membuat kode `CHK-XXXXXX`, mengubah status event menjadi `ongoing`, dan mencatat audit log `checkin.opened`.
- Pesan berhasil: `Check-in dibuka. Kode: CHK-XXXXXX` dan Anda diarahkan ke `Layar Check-in` (proyektor).

Saat check-in terbuka (badge `OPEN`), panel menampilkan:

- `Kode Check-in` besar dan `Sisa Waktu Check-in` (timer dari server)
- Keterangan waktu dibuka, ditutup, dan batas terlambat
- Tombol `Buka Layar Proyektor`, `Monitoring`, `Ganti Kode`, `+15 Menit`, dan `Tutup Check-in Sekarang`

Fungsi tombol:

| Tombol | Efek | Pesan |
| --- | --- | --- |
| `Ganti Kode` | Membuat kode `CHK-XXXXXX` baru; kode lama langsung tidak berlaku | `Kode check-in diganti menjadi CHK-XXXXXX` |
| `+15 Menit` | Menambah waktu tutup check-in 15 menit | `Waktu check-in ditambah 15 menit.` |
| `Tutup Check-in Sekarang` | Mengosongkan kode dan menutup sesi | `Check-in ditutup.` |

Ketiga aksi tercatat di audit log (`checkin.code_rotated`, `checkin.extended`, `checkin.closed`).

#### 5.5.2 Tabel Peserta Terdaftar

Tabel menampilkan peserta terkonfirmasi dengan kolom `Peserta`, `Tiket`, `Kehadiran`, `Verifikasi`, `Karya / Skor`, dan `Aksi`:

- `Kehadiran`: pilih status (`Belum Hadir`, `Hadir`, `Terlambat`, `Tidak Hadir`, `Izin`) lalu klik `Simpan`; di bawahnya tampil `Check-in dd/mm HH:ii` atau `Belum check-in`
- `Verifikasi`: klik `Verifikasi` atau `Terverifikasi` untuk memasang/melepas tanda verifikasi tanpa mengubah status kehadiran
- `Karya / Skor`: judul karya dan waktu kirim, badge `Skor x`, atau `Belum kirim karya` / `Event non-kompetisi`
- `Aksi`:
  - `Beri Skor` / `Edit Skor` (khusus event kompetisi)
  - `Reset Password`
  - `Batalkan` (konfirmasi `Batalkan pendaftaran peserta ini?`)
- Tautan `Buka Monitoring →` menuju halaman monitoring lengkap

### 5.6 Layar Proyektor Check-in

Buka lewat tombol `Buka Layar Proyektor` di panel event. Halaman `Layar Check-in` (label `// LAYAR_CHECK_IN`) menampilkan:

- Judul event, lokasi, dan jadwal
- Saat sesi terbuka: instruksi `Masukkan kode berikut di halaman tiket digitalmu`, kode `CHK-XXXXXX` berukuran besar, `Sisa waktu` dengan timer, dan informasi batas terlambat
- Jumlah `Peserta Terdaftar` dan `Sudah Check-in`
- Tombol `Ganti Kode`, `Tambah 15 Menit`, dan `Tutup Check-in`
- Saat sesi tertutup: `CHECK-IN DITUTUP` dengan tombol `Buka Panel Check-in`
- Tautan `← Kembali ke Kelola Event`

Halaman proyektor dan monitoring memperbarui timer/status dari server setiap 12 detik, sehingga perubahan kode atau penutupan terlihat otomatis tanpa memuat ulang manual.

### 5.7 Monitoring Kehadiran dan Karya

Buka lewat `Monitoring Kehadiran & Karya` / `Monitoring` / `Buka Monitoring →`. Halaman `Monitoring` (label `// MONITORING_EVENT`) menampilkan:

- Jumlah peserta terkonfirmasi dan (bila terbuka) jam tutup check-in serta `Sisa {timer}`
- Tombol `Unduh Excel` dan `Panel Event`
- Tabel `Daftar Kehadiran & Karya` dengan catatan `Verifikasi hanya menandai, tidak mengubah status kehadiran`
- Kolom: `Peserta`, `Tiket`, `Kehadiran`, `Check-in`, `Verifikasi`, `Karya`, `Aksi`
- Pada kolom `Kehadiran`: pilih status lalu klik `Set`
- Pada kolom `Aksi`: `Beri Skor`/`Edit Skor` (kompetisi), `Unduh ZIP` (bila peserta mengunggah ZIP), dan `Batalkan`

Pesan setelah aksi: `Kehadiran peserta diperbarui.`, `Status verifikasi diperbarui.`, `Pendaftaran peserta dibatalkan.`

### 5.8 Mengubah Kehadiran dan Verifikasi

- **Mengubah status kehadiran:** pilih status lalu klik `Simpan` (panel event) atau `Set` (monitoring). Bila status diubah ke `Hadir` atau `Terlambat`, waktu check-in diisi bila belum ada. Bila diubah ke `Belum Hadir`, `Tidak Hadir`, atau `Izin`, waktu check-in dikosongkan. Status kehadiran tidak otomatis dianggap terverifikasi.
- **Verifikasi kehadiran:** klik `Verifikasi`; tombol berubah menjadi `Terverifikasi`. Klik ulang untuk mencabut tanda verifikasi. Verifikasi tidak pernah mengubah status kehadiran.
- Kolom `Check-in` di monitoring menampilkan waktu check-in aktual atau `-`.

### 5.9 Menilai Karya Kompetisi

1. Dari tabel peserta, klik `Beri Skor` (atau `Edit Skor` bila sudah ada skor).
2. Halaman `Penilaian Karya` (label `// PENILAIAN_JURI`) menampilkan identitas peserta (nama, NPM/email, kode tiket, kehadiran) dan `Karya Peserta`:
   - `Judul Karya`, `Deskripsi`, `Link Demo`, `Repository`, `Unduh ZIP Karya` (bila ada ZIP beserta nama dan ukuran), dan waktu `Dikirim ...`
   - Bila peserta belum mengirim karya: `Peserta belum mengirim karya. Penilaian tetap dapat disimpan, tetapi pastikan karya sudah diverifikasi.`
3. Pada `Form Skor`, isi empat komponen bilangan bulat 0–100:
   - `Inovasi (25%)`
   - `Fungsionalitas (35%)`
   - `Kualitas Kode (20%)`
   - `Presentasi & Dampak (20%)`
4. Isi `Umpan Balik untuk Peserta` (opsional, tampil ke peserta setelah hasil dipublikasikan) dan `Catatan Privat Juri (tidak dikirim ke peserta)` (opsional, maksimal 2000 karakter).
5. Klik `Simpan Skor`.

Hasil:

- Pesan `Skor karya tersimpan: {total}`.
- Total dihitung server; badge `SKOR SAAT INI: {total}` tampil di form saat membuka ulang.
- Satu pendaftaran hanya punya satu skor; menyimpan ulang menimpa skor sebelumnya.
- Kolom `Catatan Privat Juri` tidak pernah dikirim ke halaman peserta maupun rekap Excel.
- Halaman penilaian hanya dapat dibuka penyelenggara pemilik event dan hanya untuk pendaftaran pada event kompetisi.

### 5.10 Mempublikasikan Hasil Kompetisi

Di `Aksi Cepat` panel event:

1. Klik `Publikasikan Hasil Kompetisi`.
2. Konfirmasi teks di bawah tombol berubah menjadi `Hasil dan papan peringkat sudah terlihat oleh peserta.` dan pesan `Hasil kompetisi dipublikasikan ke peserta.`
3. Untuk menarik publikasi, klik `Tarik Publikasi Hasil`; muncul `Publikasi hasil kompetisi ditarik.` dan hasil kembali terkunci.

Aturan:

- Hanya event kompetisi yang dapat dipublikasikan hasilnya; tombol tidak tampil pada event non-kompetisi.
- Sebelum publikasi, peserta melihat `HASIL MASIH TERKUNCI`, halaman publik tidak menampilkan papan peringkat, dan halaman `Hasil Kompetisi` peserta tidak memuat event tersebut.
- Setelah publikasi, peserta melihat skor pribadi, umpan balik, peringkat, dan papan peringkat; halaman publik event menampilkan papan peringkat; catatan privat tetap tersembunyi.

### 5.11 Mengekspor Rekap Excel

1. Klik `Unduh Rekap Excel` di panel event atau `Unduh Excel` di monitoring.
2. Berkas terunduh dengan nama `Rekap-Event-{slug}-{id}.xlsx`.
3. Berkas berisi pendaftaran berstatus `confirmed`, diurutkan berdasarkan waktu daftar, dengan kolom:
   - `Nama`, `NPM / ID`, `Email`, `Kode Tiket`, `Status Pendaftaran`, `Kehadiran`, `Waktu Check-in`, `Verifikasi`, `Pengumpulan Karya`, `Judul Karya`, `Link Demo`, `Link Repository`, `Inovasi (25%)`, `Fungsionalitas (35%)`, `Kualitas Kode (20%)`, `Presentasi (20%)`, `Skor Akhir`, `Umpan Balik Peserta`
4. Kolom catatan privat juri **tidak** ikut diekspor.

### 5.12 Mereset Password Peserta

Dipakai bila peserta lupa password atau akunnya perlu dipulihkan.

1. Buka panel `Kelola Event` (halaman event milik Anda), lalu pada baris peserta di tabel `Peserta Terdaftar` klik `Reset Password`. Tombol ini tersedia di panel event, bukan di halaman monitoring.
2. Bila berhasil, muncul pesan berisi NPM dan password sementara acak, misalnya `Password sementara {npm}: {password} (wajib diganti saat login).` Pesan ini hanya tampil sekali, jadi catat dan sampaikan ke peserta.
3. Peserta login memakai password sementara, lalu langsung diarahkan ke halaman `WAJIB GANTI PASSWORD` dan harus membuat password baru sebelum melanjutkan.
4. Aksi tercatat di audit log (`account.password_reset`).

Batasan:

- Hanya untuk peserta yang terdaftar pada minimal satu event milik penyelenggara yang sedang login.
- Penyelenggara tidak dapat mereset password pengguna dengan peran penyelenggara atau peserta yang tidak terdaftar di eventnya (403).

### 5.13 Membatalkan Pendaftaran Peserta

Dari tabel peserta (panel event atau monitoring), klik `Batalkan` pada baris peserta lalu konfirmasi `Batalkan pendaftaran peserta ini?`.

- Status pendaftaran menjadi `cancelled` dengan waktu pembatalan tercatat.
- Peserta tidak lagi muncul di daftar peserta terkonfirmasi.
- Peserta dapat mendaftar ulang selama pendaftaran event masih dibuka dan kuota tersedia; pendaftaran lama akan diaktifkan kembali dengan kode tiket baru.

### 5.14 Menghapus Event

1. Pada `Aksi Cepat` panel event, klik `Hapus Event`.
2. Konfirmasi dialog `Hapus event beserta seluruh pendaftaran dan karya?`
3. Bila berhasil, muncul `Event dihapus.` dan Anda diarahkan ke dashboard penyelenggara.

Tindakan ini menghapus event beserta data terkait dan tidak dapat dibatalkan dari aplikasi.

### 5.15 Membuat Akun Penyelenggara Baru

Akun penyelenggara tidak dapat dibuat dari halaman publik. Operator teknis menjalankan perintah Artisan dari akar proyek:

```powershell
php artisan app:make-penyelenggara penyelenggara@domain-anda "Nama Penyelenggara"
```

Perintah akan meminta password minimal 8 karakter secara interaktif. Aturan:

- Email yang sudah terdaftar ditolak.
- Password minimal 8 karakter; bila kurang, perintah gagal.
- Akun dibuat dengan peran `penyelenggara`.

## 6. Alur Ringkas Event

### 6.1 Event Non-Kompetisi (Seminar, Workshop, Meetup, Bootcamp)

1. **Penyelenggara:** login → `+ Buat Event Baru` → isi data → `Simpan Event` → `Terbitkan ke Katalog`.
2. **Pengunjung:** membuka katalog dan detail event; klik `Masuk`/`Daftar Peserta` bila belum punya akun.
3. **Peserta:** klik `Daftar Event Sekarang` → menerima tiket `TIX-XXXXXXXX`.
4. **Hari acara:** penyelenggara membuka `Buka Check-in` (durasi dan batas terlambat) → kode `CHK-XXXXXX` tampil di layar proyektor.
5. **Peserta:** membuka `Buka Tiket` → memasukkan kode → status `Hadir`/`Terlambat`.
6. **Penyelenggara:** memantau kehadiran di `Monitoring Kehadiran & Karya`, memverifikasi bila perlu, lalu `Unduh Rekap Excel`.
7. Setelah acara, penyelenggara dapat mengubah status event menjadi `Selesai` lewat `Edit Event`.

### 6.2 Event Kompetisi / Hackathon

1. **Penyelenggara:** buat event dengan centang `Event kompetisi / hackathon`, isi `Batas Pengumpulan Karya`, terbitkan ke katalog.
2. **Peserta:** mendaftar → tiket digital aktif.
3. **Peserta:** sebelum batas waktu, buka tiket → `Pengumpulan Karya` → isi judul, tautan demo, tautan repository, deskripsi opsional, ZIP opsional → `Kirim Karya`. Dapat diperbarui dengan `Simpan Perubahan Karya`.
4. **Penyelenggara:** memeriksa karya di panel/monitoring, mengunduh ZIP bila perlu, lalu `Beri Skor` → isi empat komponen 0–100, umpan balik, catatan privat → `Simpan Skor`.
5. **Penyelenggara:** klik `Publikasikan Hasil Kompetisi` setelah penilaian selesai.
6. **Peserta:** melihat `Hasil Penilaian Juri` di tiket dan `SKOR & PAPAN PERINGKAT` di `Hasil Kompetisi`.
7. **Penyelenggara:** `Unduh Rekap Excel` untuk arsip (tanpa catatan privat).
8. Bila ada koreksi, penyelenggara dapat mengubah skor (selama publikasi masih aktif atau sebelum publikasi) dan menarik publikasi hasil bila diperlukan.

## 7. Penyelesaian Masalah

| Gejala | Penyebab yang mungkin | Solusi |
| --- | --- | --- |
| Tombol `Daftar Event Sekarang` tidak muncul | Belum login sebagai peserta, atau pendaftaran sudah ditutup, atau Anda masuk sebagai penyelenggara | Login sebagai peserta; periksa status dan batas pendaftaran event |
| Muncul `Kamu sudah terdaftar di event ini.` | Sudah ada pendaftaran aktif di event yang sama | Buka tiket digital dari dashboard |
| Pendaftaran ditolak dengan `Kuota peserta event sudah penuh.` | Jumlah peserta aktif mencapai kuota | Tunggu pembatalan atau pilih event lain |
| Tombol `Batalkan` tidak tampil / pembatalan ditolak | Event sudah dimulai/berlangsung, sudah check-in, atau status event sudah selesai/dibatalkan | Pembatalan hanya sebelum event dimulai dan sebelum check-in |
| Form check-in tidak muncul di tiket | Penyelenggara belum membuka sesi check-in | Tunggu info pembukaan; halaman menyegarkan status otomatis setiap 12 detik |
| `Kode check-in salah.` | Salah ketik atau kode sudah dirotasi | Ambil kode terbaru dari layar proyektor |
| `Check-in belum dibuka atau sudah ditutup.` | Sesi tutup/kedaluwarsa | Minta penyelenggara membuka/extend sesi |
| `Terlalu banyak percobaan kode. Tunggu N detik.` | Lebih dari 5 percobaan kode dalam 60 detik | Tunggu sesuai detik yang disebutkan |
| Status check-in `Terlambat` | Check-in dilakukan setelah `Batas Terlambat` dari waktu sesi dibuka | Status ditetapkan server; hubungi penyelenggara bila perlu koreksi manual |
| Form pengumpulan karya tidak tampil / `Pengumpulan karya terkunci.` | Event non-kompetisi, batas waktu lewat, status event tidak menerima karya, atau pendaftaran tidak aktif | Pastikan event kompetisi dan kirim sebelum batas waktu |
| `Link demo/repository harus diawali http:// atau https://.` | Tautan tidak memakai skema http/https | Gunakan tautan lengkap diawali `https://` atau `http://` |
| `File harus berformat .zip.` atau `Ukuran ZIP maksimal 10 MB.` | Berkas bukan ZIP atau terlalu besar | Kompres ke `.zip` dan pastikan ukuran ≤ 10 MB |
| `Hasil masih terkunci` / `Belum ada hasil yang dipublikasikan.` | Penyelenggara belum mempublikasikan hasil | Tunggu pengumuman penyelenggara |
| Lupa password | Tidak ada fitur reset mandiri lewat email | Hubungi penyelenggara event tempat Anda terdaftar untuk `Reset Password`; setelah login, ganti password sementara |
| Diminta ganti password saat login | Akun memakai password sementara hasil reset penyelenggara | Isi halaman `WAJIB GANTI PASSWORD` dengan password saat ini dan password baru |
| Login gagal berulang kali lalu muncul pesan tunggu | Terkena batas 5 percobaan per menit | Tunggu satu menit lalu coba lagi dengan kredensial benar |
| Tidak bisa membuat event / membuka halaman penyelenggara | Masuk sebagai peserta atau akun belum berperan penyelenggara | Login dengan akun penyelenggara; akun penyelenggara dibuat lewat `php artisan app:make-penyelenggara` |
| Halaman 403 `AKSES DITOLAK` | Membuka data milik pengguna/penyelenggara lain atau area peran lain | Kembali ke dashboard peran Anda; gunakan akun yang berhak |
| Halaman 404 `TIDAK DITEMUKAN` | Event masih draft/dibatalkan atau URL salah | Periksa tautan atau minta penyelenggara menerbitkan event ke katalog |
| Halaman 500 `GANGGUAN SERVER` | Gangguan server/konfigurasi | Muat ulang beberapa saat lagi; hubungi operator teknis dan periksa log server |
| Timer terlihat berhenti sesaat | polling berjalan tiap 12 detik | Tunggu pembaruan berikutnya; muat ulang bila perlu |

## 8. Keamanan dan Privasi Data

Yang perlu diketahui pengguna:

- **Peran terkunci:** pendaftaran publik selalu membuat akun peserta. Akun penyelenggara hanya dibuat operator melalui Artisan.
- **Kepemilikan data:** penyelenggara hanya dapat mengelola event miliknya; peserta hanya dapat membuka tiket, check-in, membatalkan, mengirim karya, dan mengunduh ZIP miliknya sendiri. Akses lain ditolak 403.
- **Waktu dihitung server:** batas pendaftaran, status check-in, keterlambatan, batas karya, dan sisa waktu ditentukan server. Halaman hanya menampilkan timer dan polling 12 detik.
- **Kode check-in:** kode lama langsung tidak berlaku setelah `Ganti Kode` atau `Tutup Check-in`. Perlakukan kode sebagai rahasia acara.
- **Tiket digital:** kode `TIX-XXXXXXXX` digunakan untuk verifikasi kehadiran; jangan bagikan ke orang lain.
- **Karya dan ZIP:** tautan karya dibuka di tab baru dengan `noopener noreferrer`. ZIP disimpan privat dengan nama acak dan hanya dapat diunduh pemilik atau penyelenggara event terkait.
- **Catatan privat juri:** hanya terlihat oleh penyelenggara dan tidak pernah tampil ke peserta, halaman publik, maupun rekap Excel.
- **Hasil terkunci:** skor dan umpan balik peserta tidak ditampilkan sebelum `Publikasi Hasil Kompetisi` diaktifkan.
- **Password:** tersimpan dalam bentuk hash. Password sementara hasil reset wajib diganti saat login dan ditampilkan sekali.
- **Sesi:** sesi diregenerasi saat login dan diinvalidasi saat logout. Form dilindungi CSRF.
- **Privasi browser:** splash screen memakai `sessionStorage` hanya untuk menandai sudah tampil; bila penyimpanan diblokir, splash tetap tampil.
- **Jangan bagikan** kredensial demo lokal di lingkungan publik. Untuk produksi, gunakan akun penyelenggara dan password yang kuat.

## 9. Glosarium

| Istilah | Arti |
| --- | --- |
| **Pengunjung Publik** | Pengguna tanpa akun yang hanya dapat melihat halaman publik |
| **Peserta** | Pengguna berperan peserta yang dapat mendaftar event, check-in, mengirim karya, dan melihat hasil |
| **Penyelenggara** | Pengguna berperan penyelenggara yang membuat event dan mengelola peserta, check-in, karya, dan hasil |
| **Katalog Event** | Daftar event publik di `/events` yang dapat dicari dan difilter |
| **Kode Event (`EVT-XXXXXX`)** | Identitas event yang dibuat otomatis dan tidak berubah saat event diubah |
| **Tiket Digital** | Halaman peserta berisi kode tiket `TIX-XXXXXXXX`, status kehadiran, akses check-in, dan pengumpulan karya |
| **Check-in** | Proses peserta menandai kehadiran dengan memasukkan kode `CHK-XXXXXX` saat sesi dibuka |
| **Kode Check-in (`CHK-XXXXXX`)** | Kode acak yang ditampilkan penyelenggara di layar proyektor dan dapat dirotasi |
| **Batas Terlambat** | Jumlah menit setelah sesi check-in dibuka; check-in setelah batas ini berstatus `Terlambat` |
| **Layar Proyektor** | Halaman layar besar penyelenggara yang menampilkan kode check-in, timer, dan tombol kendali |
| **Monitoring** | Halaman penyelenggara untuk memantau kehadiran, verifikasi, karya, skor, unduhan ZIP, dan pembatalan |
| **Karya** | Data kompetisi berisi judul, deskripsi, tautan demo, tautan repository, dan ZIP opsional |
| **Penilaian Juri** | Pemberian skor empat komponen 0–100 oleh penyelenggara untuk karya peserta kompetisi |
| **Skor Akhir** | Total berbobot dari empat komponen yang dihitung server |
| **Catatan Privat Juri** | Catatan internal penyelenggara yang tidak pernah dikirim ke peserta atau ekspor Excel |
| **Umpan Balik Peserta** | Pesan juri yang tampil ke peserta setelah hasil dipublikasikan |
| **Publikasi Hasil** | Pengaktifan tampilan skor, umpan balik, dan papan peringkat kepada peserta dan publik |
| **Papan Peringkat** | Daftar peserta terkonfirmasi yang memiliki skor, diurutkan menurun berdasarkan skor akhir |
| **ZIP Karya** | Berkas `.zip` opsional maks. 10 MB yang disimpan privat dengan nama acak 40 karakter |
| **Rekap Excel** | Berkas `.xlsx` berisi data pendaftaran, kehadiran, karya, dan skor event tanpa catatan privat |
| **Password Sementara** | Password acak hasil reset penyelenggara yang wajib diganti saat login |

## 10. Menjalankan Aplikasi di Lokal

Prasyarat: PHP 8.3+, Composer, Node.js/npm, dan MySQL/MariaDB (dapat memakai Laravel Herd).

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Sesuaikan `.env` lokal:

```env
APP_NAME="EventRuangCoding"
APP_ENV=local
APP_DEBUG=false
APP_URL=http://ruangcoding.test
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ruang_ngoding
DB_USERNAME=...
DB_PASSWORD=...
```

Siapkan basis data, data demo, dan aset:

```powershell
php artisan migrate --force
php artisan db:seed --class=DemoLocalSeeder --force
npm run build
```

Buka `http://ruangcoding.test` melalui Herd, atau jalankan `php artisan serve` dan buka `http://127.0.0.1:8000` (pastikan `APP_URL` sesuai).

Peringatan penting:

- **Jangan** menjalankan `php artisan migrate:fresh` pada basis data lokal tanpa kesiapan menghapus seluruh data demo. `migrate:fresh` bersifat destruktif.
- `DemoLocalSeeder` hanya berjalan di lokal/pengujian dan menolak `production`.
- `DatabaseSeeder` bawaan framework bukan data demo aplikasi.
- Untuk pengembangan aset gunakan `npm run dev`; jangan mengunggah `public/hot` ke produksi. Bila muncul `Unable to locate file in Vite manifest`, jalankan `npm run build`.
- Verifikasi otomatis memakai SQLite in-memory:

```powershell
php artisan test --compact
```

- Migrasi konversi domain event bersifat destruktif terhadap data domain lama; baca `docs/06_Aplikasi_Final/README.md` sebelum menjalankannya pada basis data lama.

## 11. Referensi

| Dokumen | Isi |
| --- | --- |
| [`README.md`](../../README.md) | Ringkasan proyek, fitur, instalasi, akun, keamanan, ringkasan deployment |
| [`AGENTS.md`](../../AGENTS.md) | Konteks proyek dan aturan domain yang wajib dipertahankan |
| [`DESIGN.md`](../../DESIGN.md) | Sistem desain Kraft Editorial |
| [`docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md) | Kebutuhan fungsional/non-fungsional, aturan bisnis, alur |
| [`docs/02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md) | Rancangan arsitektur, modul, rute, tabel, keamanan |
| [`docs/04_Pengembangan_Aplikasi/README.md`](../04_Pengembangan_Aplikasi/README.md) | Ringkasan implementasi nyata |
| [`docs/05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md) | Hasil pengujian otomatis dan checklist verifikasi manual |
| [`docs/06_Aplikasi_Final/README.md`](../06_Aplikasi_Final/README.md) | Status deployment, konfigurasi produksi, checklist redeploy dan verifikasi pasca-deploy |
