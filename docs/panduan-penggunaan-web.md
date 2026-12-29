# Panduan Menggunakan Web — EventRuangCoding

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventRuangCoding |
| URL lokal | `http://ruangcoding.test` |
| Panduan lengkap | [`07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) |

> Panduan singkat ini ditujukan untuk pengguna EventRuangCoding: pengunjung publik, peserta, dan penyelenggara.

## Peran

| Peran | Kredensial | Kegunaan utama |
| --- | --- | --- |
| Pengunjung Publik | Tanpa login | Melihat beranda, katalog event, detail event, dan papan peringkat yang sudah dipublikasikan |
| Peserta | NPM atau email + password | Daftar event, membuka tiket digital, check-in, mengirim karya kompetisi, melihat hasil |
| Penyelenggara | Email + password | Membuat event, membuka check-in, memantau peserta, menilai karya, memublikasikan hasil, ekspor rekap |

Tidak ada peran administrator web. Akun penyelenggara dibuat oleh operator teknis dengan `php artisan app:make-penyelenggara <email> "<nama>"`; akun peserta dibuat melalui registrasi publik.

Akun demo lokal: penyelenggara `penyelenggara@eventruangcoding.test` / `penyelenggara123`; peserta NPM `24105111001` / `peserta123`.

## Untuk Pengunjung Publik

1. Buka `http://ruangcoding.test` untuk melihat beranda berisi ringkasan alur event dan event unggulan.
2. Klik **Katalog Event** atau **Jelajahi Katalog Event** untuk membuka `/events`.
3. Gunakan kolom **Cari Event / Lokasi** dan pilihan **Kategori** lalu klik **Terapkan Filter** untuk menyaring event.
4. Klik **Lihat Detail** pada kartu event untuk melihat jadwal, lokasi, mode, kuota, batas pendaftaran, dan batas pengumpulan karya (jika kompetisi).
5. Jika event kompetisi sudah memublikasikan hasil, papan peringkat tampil di halaman detail tanpa catatan privat juri.

## Untuk Peserta

### 1. Registrasi dan Login

1. Klik **Daftar Peserta** di beranda atau halaman login.
2. Isi nama, email, password minimal 8 karakter, dan konfirmasi password, lalu kirim. ID Peserta (NPM) dibuat otomatis dan ditampilkan setelah mendaftar.
3. Setelah berhasil, Anda langsung masuk sebagai peserta dan diarahkan ke dashboard `/peserta`.
4. Untuk masuk kembali, buka **Masuk**, isi **EMAIL / NPM (PESERTA)** dan password, lalu klik **Masuk ke EventRuangCoding**.

### 2. Mendaftar Event dan Membuka Tiket

1. Buka katalog atau halaman detail event.
2. Klik **Daftar Event Ini** / **Daftar Sekarang** (tombol daftar). Pendaftaran mengikuti batas `registration_deadline`, kuota, dan status event.
3. Buka **Dashboard** untuk melihat kartu **TIKET & EVENT SAYA**. Setiap pendaftaran memiliki kode tiket unik `TIX-XXXXXXXX`.
4. Klik **Buka Tiket** untuk membuka tiket digital. Anda dapat menyalin kode tiket dengan tombol **Salin Kode**.
5. Selama event belum dimulai dan belum check-in, pendaftaran dapat dibatalkan melalui tombol **Batalkan Pendaftaran** / **Batalkan**.

### 3. Check-in Kehadiran

1. Saat acara berlangsung, penyelenggara membuka check-in dan menampilkan kode `CHK-XXXXXX` di layar proyektor.
2. Buka halaman tiket digital Anda. Jika check-in dibuka, formulir **Check-in Kehadiran** tampil.
3. Masukkan kode check-in lalu klik **Check-in Sekarang**.
4. Status kehadiran ditentukan server: **Hadir** atau **Terlambat** jika melewati ambang terlambat yang ditetapkan penyelenggara. Kode yang salah, kedaluwarsa, atau sudah dirotasi akan ditolak.
5. Jika check-in belum dibuka, halaman tiket akan memperbarui status otomatis melalui polling 12 detik.

### 4. Mengirim Karya Kompetisi

1. Pada event kompetisi, bagian **Pengumpulan Karya** tampil di halaman tiket.
2. Isi **Judul Karya**, **Deskripsi Singkat** (opsional), **Link Demo** (`http://`/`https://`), dan **Link Repository** (`http://`/`https://`).
3. Unggah **File ZIP Karya** opsional berformat `.zip` maksimal 10 MB.
4. Klik **Kirim Karya**. Selama batas waktu belum lewat, tombol **Simpan Perubahan Karya** dapat digunakan untuk memperbarui kiriman tanpa membuat duplikat.
5. Setelah batas waktu lewat, formulir terkunci.

### 5. Melihat Hasil Kompetisi

1. Buka **Hasil Kompetisi** dari dashboard atau tautan di tiket digital.
2. Sebelum penyelenggara memublikasikan hasil, halaman menampilkan status **HASIL MASIH TERKUNCI**.
3. Setelah dipublikasikan, Anda melihat skor pribadi (Inovasi 25%, Fungsionalitas 35%, Kualitas Kode 20%, Presentasi 20%), umpan balik juri, serta papan peringkat peserta. Catatan privat juri tidak pernah ditampilkan.

## Untuk Penyelenggara

### 1. Login

Buka **Masuk**, isi email penyelenggara dan password, lalu klik **Masuk ke EventRuangCoding**. Anda diarahkan ke `/penyelenggara`.

### 2. Membuat dan Mengelola Event

1. Di dashboard **KELOLA EVENT & PESERTA**, klik **+ Buat Event Baru**.
2. Isi **Judul Event**, **Kategori** (Seminar/Workshop/Hackathon/Kompetisi/Bootcamp/Meetup), **Mode Pelaksanaan** (Offline/Online/Hybrid), **Lokasi / Platform**, **Deskripsi**, **Waktu Mulai**, **Waktu Selesai**, **Batas Pendaftaran**, dan **Kuota Peserta** (opsional).
3. Pilih status awal (`draft` atau `published`). Aktifkan **Event kompetisi / hackathon** bila ingin mengaktifkan pengumpulan karya dan penilaian juri, lalu isi **Batas Pengumpulan Karya**.
4. Simpan. Sistem membuat slug dan kode event acak `EVT-XXXXXX`.
5. Dari detail event Anda dapat mengubah event (slug dan kode event tidak berubah), menerbitkan/menarik event ke katalog, menghapus event, mengunduh rekap Excel, serta membuka monitoring.

### 3. Membuka Check-in dan Mode Proyektor

1. Di detail event, panel **CHECK-IN PESERTA** berisi **Durasi (Menit)** dan **Batas Terlambat**.
2. Klik **Buka Check-in**. Anda diarahkan ke mode proyektor yang menampilkan kode `CHK-XXXXXX` besar dan hitung mundur server.
3. Gunakan **Rotasi Kode** untuk mengganti kode (kode lama langsung tidak berlaku), **Tambah Waktu** untuk memperpanjang, dan **Tutup Check-in** untuk mengakhiri.
4. Bagikan tampilan proyektor atau kode check-in kepada peserta.

### 4. Memantau Peserta

1. Buka **Monitoring** dari detail event.
2. Halaman **MONITORING_EVENT** menampilkan daftar peserta beserta tiket, status kehadiran, status verifikasi, karya, tautan demo/repository, dan tombol beri/edit skor.
3. Anda dapat mengubah status kehadiran secara eksplisit (`belum_hadir`, `hadir`, `terlambat`, `tidak_hadir`, `izin`). Tombol **Verifikasi** hanya menandai `attendance_verified_at` dan tidak mengubah status kehadiran.
4. Tautan **Demo**, **Repo**, dan **ZIP** dapat dibuka/diunduh oleh penyelenggara pemilik event; ZIP disimpan privat dan dilindungi Policy.
5. Anda dapat mereset password peserta pada event milik Anda (password sementara acak dan wajib diganti), atau membatalkan pendaftaran peserta.

### 5. Menilai Karya dan Memublikasikan Hasil

1. Pada baris peserta kompetisi, klik **Beri Skor** atau **Edit Skor**.
2. Isi empat komponen 0–100: **Inovasi (25%)**, **Fungsionalitas (35%)**, **Kualitas Kode (20%)**, dan **Presentasi (20%)**. Total dihitung oleh server.
3. Isi **Catatan Privat Juri** (tidak pernah tampil ke peserta dan tidak ikut export) dan **Umpan Balik untuk Peserta** bila perlu, lalu simpan.
4. Di detail event, klik **Publikasikan Hasil Kompetisi** agar peserta dan publik dapat melihat skor serta papan peringkat. Klik **Tarik Publikasi Hasil** untuk menyembunyikannya kembali.
5. Klik **Unduh Rekap Excel** untuk mengunduh `.xlsx` peserta, kehadiran, karya, skor, dan umpan balik tanpa catatan privat.

## Status Penting

| Status | Arti |
| --- | --- |
| **PENDAFTARAN DIBUKA** | Event published/ongoing dan batas pendaftaran belum lewat |
| **SELESAI** | Event berstatus completed |
| **TERKONFIRMASI** | Pendaftaran peserta aktif dan memiliki tiket |
| **BELUM HADIR / HADIR / TERLAMBAT / TIDAK HADIR / IZIN** | Status kehadiran peserta |
| **TERVERIFIKASI** | Kehadiran sudah dicek petugas |
| **TERKIRIM** | Karya kompetisi sudah dikirim peserta |
| **HASIL MASIH TERKUNCI** | Hasil kompetisi belum dipublikasikan |
| **DIBUKA** | Check-in sedang terbuka dan timer berjalan |

## Troubleshooting Singkat

| Masalah | Solusi |
| --- | --- |
| **Kredensial tidak valid.** | Periksa NPM/email dan password. Peserta dapat memakai NPM atau email; penyelenggara memakai email. |
| **Kode check-in salah atau belum dibuka.** | Ambil kode terbaru dari layar proyektor; kode lama tidak berlaku setelah rotasi. |
| **Pendaftaran ditolak.** | Periksa batas pendaftaran, kuota, status event, atau apakah Anda sudah terdaftar. |
| **Formulir karya terkunci.** | Batas pengumpulan sudah lewat, event bukan kompetisi, atau pendaftaran tidak aktif. |
| **ZIP gagal diunggah.** | Pastikan file `.zip` dan ukurannya maksimal 10 MB. |
| **Hasil belum tampil.** | Tunggu penyelenggara memublikasikan hasil kompetisi. |
| Lupa password peserta | Minta penyelenggara event terkait melakukan **Reset Password**, lalu login dengan password sementara dan ganti melalui halaman **Ganti Password**. |
