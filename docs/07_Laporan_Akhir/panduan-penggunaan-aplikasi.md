# Panduan Penggunaan Aplikasi — RUANG NGODING

| Atribut | Keterangan |
| --- | --- |
| Judul | Panduan Penggunaan Aplikasi RUANG NGODING |
| Subjudul | Portal Ujian Akhir Praktik Ngoding per Kelas |
| Versi | `1.0` |
| Tanggal | 22 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`, `docs/02_Rancangan_Sistem/rancangan-sistem.md`, `docs/05_Pengujian_Sistem/laporan-pengujian.md`, `docs/06_Aplikasi_Final/README.md`, `DESIGN.md` |

> Panduan ini ditulis untuk pengguna: pengunjung, mahasiswa, dosen, dan operator teknis. Istilah teknis internal aplikasi sengaja tidak digunakan. Semua nama tombol dan menu mengikuti teks yang tampil di aplikasi.

## Daftar Isi

1. [Tentang Aplikasi](#1-tentang-aplikasi)
2. [Memulai](#2-memulai)
3. [Panduan Pengunjung Publik](#3-panduan-pengunjung-publik)
4. [Panduan Mahasiswa](#4-panduan-mahasiswa)
5. [Panduan Dosen](#5-panduan-dosen)
6. [Pengelolaan Administrator dan Operator Teknis](#6-pengelolaan-administrator-dan-operator-teknis)
7. [Pengelolaan Profil](#7-pengelolaan-profil)
8. [Arti Status dan Istilah](#8-arti-status-dan-istilah)
9. [Penanganan Masalah Umum](#9-penanganan-masalah-umum)
10. [Batasan dan Rekomendasi](#10-batasan-dan-rekomendasi)
11. [Lampiran](#11-lampiran)

---

## 1. Tentang Aplikasi

**RUANG NGODING** adalah portal ujian akhir praktik pemrograman untuk kelas. Aplikasi membantu dosen membuka sesi ujian dengan kode acak, menampilkan kode di proyektor kelas, memantau kehadiran, memberi tambahan waktu, menilai empat aspek, dan memublikasikan nilai. Mahasiswa mendaftar dengan NPM dan Kode Kelas, mulai ujian memakai Kode Ujian, mengirim tautan karya beserta ZIP opsional, lalu melihat nilai setelah dosen memublikasikannya.

### 1.1 Fitur Utama

- Pendaftaran mahasiswa memakai Nama Lengkap, NPM, Kode Kelas, dan password. Satu NPM hanya untuk satu akun.
- Login untuk dosen (email) dan mahasiswa (NPM), logout dengan konfirmasi, dan kewajiban ganti password sementara.
- Pengelolaan kelas oleh dosen: membuat, melihat detail, mengubah nama/mata kuliah, menyalin Kode Kelas, memublikasikan atau menarik publikasi nilai, dan menghapus kelas.
- Sesi ujian: membuka sesi dengan durasi pilihan, menampilkan Mode Proyektor, mengganti Kode Ujian, menambah 15 menit serentak, dan menutup ujian.
- Pemantauan ujian: kehadiran, verifikasi kehadiran, tambahan waktu per mahasiswa atau seluruh kelas, tautan karya, ZIP, dan nilai akhir.
- Penilaian rubrik empat aspek dengan bobot **Fungsionalitas 45%**, **Kualitas Kode 20%**, **UI/UX & Responsif 20%**, dan **Kreativitas 15%**.
- Pengumpulan karya mahasiswa berupa judul, tautan web, tautan repositori, dan ZIP kode opsional maksimal 10 MB.
- Daftar nilai mahasiswa: nilai pribadi dan daftar nilai teman sekelas setelah dosen memublikasikan nilai.
- Ekspor rekap nilai kelas per sesi ke berkas Excel (`.xlsx`).
- Halaman error 403, 404, dan 500 berbahasa Indonesia.

### 1.2 Peran dan Cakupan Akses

Aplikasi memiliki tiga aktor dengan dua peran yang perlu login. **Tidak ada peran administrator web terpisah**; tugas administratif terbagi antara dosen dan operator teknis.

| Aktor | Perlu login? | Yang dapat dilakukan | Yang tidak dapat dilakukan |
| --- | --- | --- | --- |
| Pengunjung Publik | Tidak | Membaca beranda, membuka halaman login dan pendaftaran mahasiswa | Masuk ke area dosen atau mahasiswa |
| Dosen | Ya, memakai email | Mengelola kelas dan sesi ujian, memantau, menilai, memublikasikan nilai, mengekspor Excel, mengelola akun mahasiswa di kelasnya | Membuka data dosen lain, membuat akun dosen dari aplikasi, atau mengubah nilai mahasiswa kelas lain |
| Mahasiswa | Ya, memakai NPM | Mendaftar akun, melihat lobby, mulai ujian dengan Kode Ujian, mengirim karya dan ZIP, melihat nilai setelah dipublikasikan | Masuk area dosen, melihat data kelas lain, atau mengubah nilai |

### 1.3 Kebutuhan Perangkat

| Kebutuhan | Keterangan |
| --- | --- |
| Perangkat | Komputer, laptop, tablet, atau ponsel dengan browser modern |
| Browser yang diuji | Microsoft Edge (Chromium) versi desktop dan mode perangkat mobile |
| Ukuran layar | Responsif mulai lebar 375 px; tabel lebar dapat digeser ke samping |
| Jaringan | Koneksi ke alamat aplikasi; web publik `https://ruang-coding.infinityfreeapp.com/`, lingkungan lokal `http://ruangcoding.test` |
| Peramban lain | Firefox, Safari, dan browser lama belum diuji pada tahap ini |
| Aplikasi tambahan | Tidak diperlukan untuk pengguna. Tidak ada aplikasi mobile native. |

---

## 2. Memulai

### 2.1 Membuka Aplikasi

1. Buka alamat aplikasi. Web publik tersedia di **<https://ruang-coding.infinityfreeapp.com/>**. Pada lingkungan lokal saat pengembangan, alamatnya adalah **`http://ruangcoding.test`** (lihat `docs/06_Aplikasi_Final/README.md`).
2. Tekan **Enter** atau tunggu halaman terbuka.
3. Hasil yang terlihat: halaman beranda dengan judul besar **UJIAN AKHIR PRAKTIK NGODING.**, tabel **EMPAT ASPEK PENILAIAN.**, langkah pengerjaan, dan tombol **Masuk ke Portal** serta **Daftar Mahasiswa**. Jika sudah login, tombol berubah menjadi **Buka Dashboard**.

Jika halaman tampil tanpa warna atau tanpa gaya, muat ulang halaman. Bila masih rusak, hubungi operator teknis.

### 2.2 Akun Demo Lokal

Akun berikut hanya untuk lingkungan lokal/pengujian. Jangan menggunakan password demo di lingkungan publik.

| Aktor | Kredensial | Nama | Keterangan |
| --- | --- | --- | --- |
| Dosen | `dosen@ruangngoding.test` / `dosen12345` | Dr. Hendra Wijaya | Mengakses area pengelolaan kelas |
| Mahasiswa | NPM `24105111001` / `mahasiswa123` | Mahasiswa Demo | Terdaftar di kelas 5.2 |

Data demo lokal juga memiliki kelas 5.2 (Pemrograman Web Lanjut) dan kelas 5.3 (RPL II). **Kode Kelas** kelas 5.2 pada data demo tanggal 22 Desember 2026 adalah `KLS-FBMSUZ`; kode dapat berbeda jika data demo dibuat ulang.

### 2.3 Masuk (Login)

1. Dari beranda, klik **Masuk ke Portal** atau tombol **Masuk** di pojok kanan atas.
2. Hasil yang terlihat: halaman **Masuk — RUANG NGODING** dengan dua kolom.
3. Isi **NPM (Mahasiswa) / Email (Dosen)**:
   - Dosen: alamat email, misalnya `dosen@ruangngoding.test`.
   - Mahasiswa: NPM, misalnya `24105111001`.
4. Isi **Password**.
5. Opsional: centang **Ingat saya** agar sesi login diingat browser.
6. Klik **Masuk ke RUANG NGODING**.
7. Hasil yang terlihat:
   - Dosen diarahkan ke halaman **MANAJEMEN KELAS & UJIAN**.
   - Mahasiswa diarahkan ke halaman mahasiswa, yaitu lobby ujian bila sesi tersedia atau dasbor menunggu bila belum ada sesi.
   - Jika password atau identitas salah, muncul pesan **Kredensial tidak valid.** tanpa memberi tahu apakah akun terdaftar.

![Gambar 2 — Halaman login](../03_Desain_UI_UX/Screenshot/02-login.png)

*Gambar 2. Halaman login dengan kolom NPM/Email dan password.*

> Peringatan: setelah beberapa percobaan login gagal berturut-turut, login dibatasi sementara. Tunggu sekitar satu menit sebelum mencoba lagi.

### 2.4 Keluar (Logout)

1. Klik tombol **Keluar** di pojok kanan atas header.
2. Hasil yang terlihat: muncul dialog **Keluar dari akun ini?** dengan tombol **Batal** dan **Ya, keluar**.
3. Klik **Ya, keluar** untuk keluar, atau **Batal** untuk tetap di halaman.
4. Hasil setelah keluar: halaman login tampil dan area dosen/mahasiswa tidak dapat dibuka lagi tanpa login ulang.

Jika tombol **Keluar** tidak terlihat, pastikan Anda sudah login dan halaman selesai dimuat.

### 2.5 Registrasi Mahasiswa

Mahasiswa mendaftar sendiri menggunakan **Kode Kelas** yang dibagikan dosen. Pendaftaran dosen tidak tersedia di halaman ini.

1. Dari beranda atau halaman login, klik **Daftar Mahasiswa** / **Daftar Akun Baru**.
2. Hasil yang terlihat: halaman **DAFTAR MAHASISWA** dengan lima kolom.
3. Isi **Nama Lengkap**.
4. Isi **NPM** (hanya angka, 6–20 digit, belum pernah terdaftar).
5. Isi **Kode Kelas (Dari Dosen)**, misalnya `KLS-FBMSUZ`. Kode tidak membedakan huruf besar/kecil.
6. Isi **Password** minimal 8 karakter, lalu ulangi di **Ulangi Password**.
7. Klik **Daftar & Masuk**.
8. Hasil yang terlihat bila berhasil: akun dibuat sebagai mahasiswa dan Anda langsung masuk ke halaman mahasiswa.
9. Jika gagal, pesan kesalahan tampil di bawah kolom yang bermasalah, misalnya **Kode kelas tidak ditemukan.** atau pesan NPM sudah digunakan. Perbaiki lalu kirim ulang.

![Gambar 3 — Halaman registrasi mahasiswa](../03_Desain_UI_UX/Screenshot/03-register.png)

*Gambar 3. Formulir pendaftaran mahasiswa dengan Kode Kelas.*

Jika sudah punya akun, klik **Sudah punya akun? Masuk** di bawah formulir.

### 2.6 Password Sementara dan Wajib Ganti Password

Dosen dapat mereset password mahasiswa di kelasnya. Aplikasi membuat password sementara dan meminta mahasiswa menggantinya saat login berikutnya.

1. Login dengan NPM dan password sementara yang diberikan dosen.
2. Hasil yang terlihat: halaman **WAJIB GANTI PASSWORD** dengan tiga kolom: **Password Saat Ini**, **Password Baru (min. 8)**, dan **Ulangi Password Baru**.
3. Isi password sementara di **Password Saat Ini**.
4. Isi password baru minimal 8 karakter di **Password Baru** dan ulangi di **Ulangi Password Baru**.
5. Klik **Simpan Password Baru**.
6. Hasil yang terlihat: muncul pesan **Password berhasil diganti.** dan Anda diarahkan ke halaman sesuai peran.
7. Jika password saat ini salah atau password baru tidak cocok, pesan kesalahan tampil di bawah kolom dan password tidak berubah.

---

## 3. Panduan Pengunjung Publik

Pengunjung publik dapat melihat informasi ujian tanpa akun. Tidak ada pencarian, filter, katalog publik, atau halaman detail publik pada aplikasi ini; seluruh data kelas dan nilai bersifat privat.

### 3.1 Beranda

1. Buka alamat aplikasi.
2. Hasil yang terlihat:
   - Judul besar **UJIAN AKHIR PRAKTIK NGODING.** dan penjelasan singkat ujian.
   - Tombol **Masuk ke Portal** dan **Daftar Mahasiswa** (atau **Buka Dashboard** bila sudah login).
   - Bagian **SATU NPM. SATU AKUN RESMI.** yang menjelaskan pendaftaran memakai Kode Kelas.
   - Bagian **EMPAT ASPEK PENILAIAN.** dengan bobot Fungsionalitas 45%, Kualitas Kode 20%, UI/UX 20%, dan Kreativitas 15%.
   - Bagian **MASUK. NGODING. KUMPULKAN.** berisi tiga langkah: daftar & login NPM, masukkan Kode Ujian, lalu hosting & kirim link.
   - Aturan ujian dan tombol ajakan di bagian bawah halaman.
3. Gulir ke bawah untuk membaca seluruh aturan sebelum memulai.

![Gambar 1 — Beranda publik](../03_Desain_UI_UX/Screenshot/01-beranda.png)

*Gambar 1. Beranda publik RUANG NGODING.*

### 3.2 Navigasi Pengunjung Publik

| Ingin melakukan | Klik | Hasil |
| --- | --- | --- |
| Masuk ke akun | **Masuk ke Portal** atau **Masuk** | Halaman login |
| Mendaftar sebagai mahasiswa | **Daftar Mahasiswa** atau **Daftar Akun Baru** | Halaman registrasi mahasiswa |
| Membaca ulang aturan | Gulir halaman beranda | Bagian aturan dan rubrik |
| Membuka area terproteksi tanpa login | Buka alamat area dosen/mahasiswa | Diarahkan ke halaman login |

### 3.3 Alur End-to-End Pengunjung Publik

1. Buka beranda dan pastikan informasi rubrik serta aturan terbaca.
2. Klik **Daftar Mahasiswa** untuk melihat formulir pendaftaran, atau **Masuk ke Portal** bila sudah punya akun.
3. Jika mendaftar: isi data dengan Kode Kelas dari dosen dan klik **Daftar & Masuk**.
4. Hasil akhir: Anda masuk sebagai mahasiswa dan siap mengikuti ujian pada bagian 4.

---

## 4. Panduan Mahasiswa

Bagian ini menjelaskan alur mahasiswa dari login sampai melihat nilai.

### 4.1 Dasbor Mahasiswa dan Menunggu Sesi

1. Login memakai NPM dan password.
2. Jika kelas belum memiliki sesi ujian, hasil yang terlihat adalah kartu identitas dengan badge **MAHASISWA**, NPM, kelas, lalu panel gelap bertuliskan **Belum ada sesi ujian untuk kelasmu.**
3. Klik **Refresh Status** untuk memuat ulang halaman setelah dosen membuka ujian.
4. Klik **Lihat Daftar Nilai Kelas →** untuk membuka halaman nilai.

![Gambar 9 — Lobby ujian](../03_Desain_UI_UX/Screenshot/09-lobby-ujian.png)

*Gambar 9. Lobby ujian mahasiswa dengan kolom Kode Ujian.*

### 4.2 Lobby Ujian

Jika kelas sudah memiliki sesi ujian terbuka, setelah login mahasiswa langsung melihat lobby ujian.

1. Perhatikan kode ujian yang ditampilkan dosen di layar proyektor kelas.
2. Pada panel **MASUKKAN KODE UJIAN**, ketik kode tersebut, misalnya `UAS-7K9MNP`. Kode tidak membedakan huruf besar/kecil.
3. Klik **Mulai Ujian Sekarang**.
4. Hasil yang terlihat bila berhasil: halaman berubah menjadi ruang ujian aktif dengan timer server, status kehadiran, dan **FORM PENGUMPULAN HASIL**.
5. Jika kode salah, muncul pesan **Kode ujian salah.** dan ujian tidak dimulai. Periksa kembali kode di proyektor.
6. Jika sesi sudah ditutup atau waktu habis, muncul pesan yang sesuai dan Anda tidak dapat memulai ujian.
7. Jika Anda mulai lebih dari 10 menit setelah sesi dibuka, status kehadiran tercatat **TERLAMBAT (>10 MNT)** dan Anda tetap mendapat sisa waktu yang tersedia.

> Peringatan: jangan membagikan Kode Ujian kepada mahasiswa kelas lain. Kode dapat diganti dosen kapan saja selama ujian berlangsung.

### 4.3 Ruang Ujian dan Timer Server

Setelah ujian dimulai, halaman **Ruang Ujian** menampilkan:

- Badge kelas, status kehadiran (**HADIR TEPAT WAKTU** atau **TERLAMBAT (>10 MNT)**), jam mulai, dan tambahan waktu bila ada (**+N MNT EXTRA**).
- **SISA WAKTU** dalam format jam:menit:detik. Waktu dihitung oleh server dan tetap berjalan meskipun halaman disegarkan.
- Tombol **Ruang Ujian** dan **Daftar Nilai** di bagian atas.
- **FORM PENGUMPULAN HASIL** untuk mengirim karya.

Jika waktu habis atau dosen menutup ujian, timer berubah menjadi **WAKTU HABIS / TERKUNCI**, kolom formulir dinonaktifkan, dan tombol kirim tidak tampil. Halaman akan memuat ulang status saat sesi ditutup.

![Gambar 10 — Ruang ujian aktif](../03_Desain_UI_UX/Screenshot/10-ruang-ujian-aktif.png)

*Gambar 10. Ruang ujian aktif dengan timer server dan formulir pengumpulan.*

### 4.4 Mengirim dan Memperbarui Karya

1. Pada **FORM PENGUMPULAN HASIL**, isi **Judul Web** (wajib).
2. Isi **Link Web Hosting** dengan alamat lengkap yang diawali `https://` atau `http://`, misalnya `https://proyek-saya.vercel.app`.
3. Isi **Link Repository** dengan alamat repositori yang diawali `https://` atau `http://`, misalnya `https://github.com/nama/repo`.
4. Opsional: pada **File ZIP Kode (Opsional — maks. 10 MB)**, pilih berkas berformat `.zip` berukuran maksimal 10 MB.
5. Klik **Kumpulkan / Perbarui**.
6. Hasil yang terlihat bila berhasil: banner hijau **BERHASIL TERKIRIM** menampilkan jam kirim terakhir, dan bila ZIP diunggah muncul tautan **ZIP tersimpan: nama-file.zip**.
7. Selama waktu masih tersisa, Anda dapat mengubah isi formulir dan klik **Kumpulkan / Perbarui** lagi untuk memperbarui kiriman. Jika tidak mengunggah ZIP baru, ZIP sebelumnya tetap tersimpan.
8. Jika tautan tidak diawali `http://` atau `https://`, berkas bukan ZIP, atau ukuran ZIP melebihi 10 MB, pesan kesalahan tampil dan kiriman tidak disimpan.

![Gambar 11 — Pengumpulan berhasil](../03_Desain_UI_UX/Screenshot/11-pengumpulan-berhasil.png)

*Gambar 11. Banner BERHASIL TERKIRIM setelah karya dan ZIP tersimpan.*

> Peringatan: semua tautan dan ZIP harus dikirim sebelum timer habis. Setelah waktu habis atau sesi ditutup, formulir terkunci dan tidak dapat diperbarui. ZIP disimpan secara privat dan hanya dapat diunduh oleh Anda dan dosen kelas.

### 4.5 Daftar Nilai Mahasiswa

1. Saat berada di Ruang Ujian, klik **Daftar Nilai**. Jika sedang di dasbor menunggu, klik **Lihat Daftar Nilai Kelas →**.
2. Sebelum dosen memublikasikan nilai, hasil yang terlihat adalah pesan **Nilai belum dipublikasikan oleh dosen.** Beserta penjelasan bahwa nilai akan tampil setelah dipublikasikan.
3. Setelah dosen menekan **Publikasikan Nilai Kelas**, buka kembali halaman **Daftar Nilai**.
4. Hasil yang terlihat:
   - Kartu **NILAI PRIBADI ANDA** berisi nama, NPM, kelas, **Nilai Akhir**, dan rincian empat komponen: Fungsionalitas, Kode, UI/UX, Kreativitas.
   - Komentar untuk mahasiswa bila dosen mengisinya.
   - Tabel **DAFTAR NILAI KELAS <nama kelas>** berisi No, Nama, NPM, dan Nilai Akhir teman sekelas.
5. Catatan dosen yang bersifat privat **tidak pernah ditampilkan** kepada mahasiswa.
6. Jika Anda belum mengirim karya atau dosen belum mengisi nilai, halaman menampilkan **Nilai Anda belum diinput oleh dosen.** dan tabel kelas tetap mengikuti data yang tersedia.

![Gambar 12 — Nilai terkunci](../03_Desain_UI_UX/Screenshot/12-nilai-terkunci.png)

*Gambar 12. Halaman nilai sebelum dosen memublikasikan nilai.*

![Gambar 19 — Nilai mahasiswa setelah publikasi](../03_Desain_UI_UX/Screenshot/19-nilai-mahasiswa.png)

*Gambar 19. Nilai pribadi dan daftar nilai kelas setelah publikasi.*

### 4.6 Alur End-to-End Mahasiswa

1. Daftar memakai Kode Kelas dari dosen, lalu login dengan NPM.
2. Tunggu dosen membuka sesi; klik **Refresh Status** di dasbor bila perlu.
3. Di lobby, ketik Kode Ujian dari proyektor dan klik **Mulai Ujian Sekarang**.
4. Selesaikan karya, lalu isi **Judul Web**, **Link Web Hosting**, **Link Repository**, dan bila perlu **File ZIP Kode**.
5. Klik **Kumpulkan / Perbarui** sampai muncul **BERHASIL TERKIRIM**.
6. Setelah dosen memublikasikan nilai, buka **Daftar Nilai** untuk melihat **NILAI PRIBADI ANDA** dan **DAFTAR NILAI KELAS**.

Pada tampilan ponsel, header, timer, dan formulir tersusun satu kolom dan tetap dapat digunakan.

![Gambar 23 — Tampilan mobile ruang ujian](../03_Desain_UI_UX/Screenshot/23-mobile-ruang-ujian.png)

*Gambar 23. Ruang ujian pada layar ponsel.*

---

## 5. Panduan Dosen

Bagian ini menjelaskan pengelolaan kelas, sesi ujian, pemantauan, penilaian, dan nilai.

### 5.1 Dasbor Dosen

1. Login memakai email dan password dosen.
2. Hasil yang terlihat: halaman **MANAJEMEN KELAS & UJIAN** dengan badge **// PANEL_KENDALI_DOSEN** dan tombol **+ Buat Kelas Baru**.
3. Kartu setiap kelas menampilkan **KELAS <nama>**, status **UJIAN OPEN** atau **TUTUP**, mata kuliah, **Kode Kelas**, jumlah mahasiswa, dan jumlah sesi.
4. Klik kartu kelas untuk membuka halaman detail kelas.
5. Jika belum ada kelas, tampil pesan **Belum ada kelas. Klik “Buat Kelas Baru”**.
6. Dosen hanya melihat kelas miliknya sendiri. Kelas dosen lain tidak tampil dan tidak dapat dibuka.

![Gambar 5 — Dasbor dosen](../03_Desain_UI_UX/Screenshot/05-dashboard-dosen.png)

*Gambar 5. Dasbor dosen dengan kartu kelas.*

### 5.2 Membuat Kelas Baru

1. Di dasbor, klik **+ Buat Kelas Baru**.
2. Hasil yang terlihat: halaman **BUAT KELAS BARU** dengan kolom **Nama Kelas** dan **Mata Kuliah**.
3. Isi **Nama Kelas**, misalnya `5.4`, dan **Mata Kuliah**, misalnya `Pemrograman Web Lanjut`.
4. Klik **Simpan Kelas**.
5. Hasil yang terlihat: Anda diarahkan ke halaman detail kelas baru dengan pesan **Kode Kelas** acak berformat `KLS-XXXXXX`; kelas juga tampil di dasbor. Kode ini yang dibagikan kepada mahasiswa untuk mendaftar.
6. Jika kolom wajib kosong, pesan kesalahan tampil dan kelas tidak dibuat.

![Gambar 6 — Buat kelas baru](../03_Desain_UI_UX/Screenshot/06-buat-kelas.png)

*Gambar 6. Formulir BUAT KELAS BARU.*

### 5.3 Detail Kelas, Ubah Kelas, dan Kode Kelas

1. Dari dasbor, klik kartu kelas.
2. Hasil yang terlihat: halaman **KELAS <nama>** berisi badge **KODE KELAS** dengan tombol **Salin**, empat kartu statistik (**Terdaftar**, **Sesi Ujian**, **Sesi Open**, **Nilai**), tombol **Ubah Kelas**, **Publikasikan Nilai Kelas** atau **Tarik Publikasi Nilai**, dan **Hapus Kelas**.
3. Klik **Salin** untuk menyalin Kode Kelas ke clipboard; gunakan untuk dibagikan ke mahasiswa.
4. Untuk mengubah nama atau mata kuliah, klik **Ubah Kelas**, ubah isian, lalu klik **Simpan**. Hasil: kembali ke detail kelas dengan data baru. Kode Kelas tidak berubah saat kelas diubah.
5. Untuk membatalkan perubahan, klik **Batal**.
6. Halaman ini juga memuat panel **BUKA UJIAN BARU**, tabel **RIWAYAT SESI UJIAN**, dan tabel **AKUN MAHASISWA**.

![Gambar 7 — Detail kelas 5.2](../03_Desain_UI_UX/Screenshot/07-detail-kelas-5-2.png)

*Gambar 7. Detail kelas sebelum nilai dipublikasikan.*

> Peringatan: tombol **Hapus Kelas** menghapus kelas beserta seluruh sesi, data ujian, dan nilai di dalamnya. Aplikasi meminta konfirmasi browser terlebih dahulu. Tindakan ini tidak dapat dibatalkan.

### 5.4 Membuka Sesi Ujian

1. Buka detail kelas yang diinginkan.
2. Pada panel **BUKA UJIAN BARU**, pilih **Durasi (menit)**: 60, 90 (bawaan), 120, atau 150 menit.
3. Klik **Buka Ujian Sekarang**.
4. Hasil yang terlihat: Anda diarahkan ke **Mode Proyektor** dengan pesan Kode Ujian acak `UAS-XXXXXX`. Di halaman detail kelas, panel berganti menampilkan **Sesi open:** beserta tombol **Mode Proyektor**, **Pantau Ujian**, dan **Tutup Ujian**; sesi baru juga muncul di **RIWAYAT SESI UJIAN**.
5. Satu kelas hanya boleh memiliki satu sesi yang terbuka. Jika masih ada sesi open, permintaan membuka sesi baru ditolak dengan pesan kesalahan.

### 5.5 Mode Proyektor

1. Dari panel sesi open di detail kelas, klik **Mode Proyektor**.
2. Hasil yang terlihat: layar gelap **PROJECTOR MODE**, nama kelas, Kode Ujian besar, **SISA WAKTU SERENTAK KELAS**, dan tombol **Ganti Kode Ujian**, **+15 Menit Serentak**, **Tutup Ujian**, serta **Tutup Layar**.
3. Tampilkan layar ini di proyektor agar mahasiswa dapat membaca Kode Ujian.
4. Klik **Ganti Kode Ujian** untuk membuat kode baru dan membatalkan kode lama. Hasil: kode di layar langsung berganti; kode lama tidak dapat dipakai lagi.
5. Klik **+15 Menit Serentak** untuk menambah 15 menit bagi seluruh peserta sesi. Hasil: durasi dan sisa waktu bertambah.
6. Klik **Tutup Ujian** untuk mengakhiri sesi. Hasil: sesi berstatus tertutup, Anda kembali ke detail kelas, dan mahasiswa tidak dapat memulai atau memperbarui kiriman.
7. Klik **Tutup Layar** untuk kembali ke detail kelas.

![Gambar 8 — Mode proyektor](../03_Desain_UI_UX/Screenshot/08-mode-proyektor.png)

*Gambar 8. Mode Proyektor dengan Kode Ujian dan timer serentak.*

### 5.6 Pemantauan Ujian, Kehadiran, dan Tambahan Waktu

1. Dari detail kelas atau mode proyektor, klik **Pantau Ujian** (di riwayat sesi tombolnya **Pantau**).
2. Hasil yang terlihat: halaman **PEMANTAUAN & PENILAIAN** dengan informasi **Sesi #**, **Kode**, **Status**, tombol **Export Excel (.xlsx)**, dan **+ Menit Semua**.
3. Tabel berisi kolom **Mahasiswa & NPM**, **Kehadiran**, **Jam Mulai**, **Pengumpulan**, **Extra Waktu**, **Nilai Akhir**, dan **Aksi**.
4. **Mengubah kehadiran:** pilih status pada daftar **Hadir**, **Terlambat**, **Tidak Hadir**, atau **Izin/Sakit**, lalu klik **Simpan** di baris mahasiswa. Hasil: status tersimpan dan tampil di kolom **Kehadiran**.
5. **Verifikasi kehadiran:** klik **Verifikasi** di bawah pilihan kehadiran. Hasil: tombol berubah menjadi **✓ Terverifikasi**. Verifikasi tidak mengubah status kehadiran yang dipilih.
6. **Tambah waktu per mahasiswa:** klik **+5**, **+10**, atau **+15** pada kolom **Extra Waktu**. Hasil: angka **+N mnt** bertambah meskipun mahasiswa belum mulai.
7. **Tambah waktu seluruh kelas:** isi angka menit pada kolom di samping **+ Menit Semua** (1–240), lalu klik **+ Menit Semua**. Hasil: tambahan waktu diberikan kepada seluruh peserta sesi, termasuk yang belum mulai.
8. **Melihat kiriman:** bila karya sudah dikumpulkan, kolom **Pengumpulan** menampilkan **SUDAH**, jam kirim, serta tautan **Live**, **Repo**, dan **ZIP** (jika ada). Klik tautan untuk membuka atau mengunduh.
9. Halaman memperbarui data secara berkala saat ujian berjalan.

![Gambar 13 — Monitoring sebelum penilaian](../03_Desain_UI_UX/Screenshot/13-monitoring.png)

*Gambar 13. Halaman PEMANTAUAN & PENILAIAN sebelum nilai diisi.*

### 5.7 Menilai Karya (Rubrik 45/20/20/15)

1. Pada halaman pemantauan, klik **Nilai** pada baris mahasiswa. Jika sudah ada nilai, tombolnya menjadi **Edit Nilai**.
2. Hasil yang terlihat: halaman **FORM_PENILAIAN_DOSEN** berisi nama dan NPM mahasiswa, judul kiriman, tautan **Live Web** dan **Repository**, empat komponen nilai, dua kolom catatan, dan panel **NILAI_AKHIR_OTOMATIS**.
3. Buka **Live Web** dan **Repository** untuk memeriksa karya.
4. Isi nilai 0–100 untuk setiap komponen:
   - **Fungsionalitas** — bobot 45%.
   - **Kualitas Kode** — bobot 20%.
   - **UI/UX & Responsif** — bobot 20%.
   - **Kreativitas** — bobot 15%.
5. Hasil yang terlihat: saat angka diisi, kontribusi tiap komponen dan **NILAI_AKHIR_OTOMATIS** berubah langsung.
6. Isi **Catatan Dosen (Privat)** bila perlu. Catatan ini hanya untuk dosen dan tidak pernah ditampilkan ke mahasiswa maupun dimasukkan ke rekap Excel.
7. Isi **Komentar untuk Mahasiswa** bila perlu. Komentar ini tampil di halaman nilai mahasiswa setelah publikasi.
8. Klik **Simpan Nilai**. Hasil: total dihitung ulang oleh server (bukan hanya tampilan), nilai tersimpan, dan Anda kembali ke halaman pemantauan dengan **Nilai Akhir** terisi.
9. Untuk membatalkan tanpa menyimpan, klik **Batal**.
10. Jika ada komponen kosong atau di luar 0–100, pesan kesalahan tampil dan nilai tidak tersimpan.

![Gambar 14 — Form penilaian](../03_Desain_UI_UX/Screenshot/14-form-penilaian.png)

*Gambar 14. Form penilaian dengan preview total 86.75.*

![Gambar 15 — Nilai tersimpan](../03_Desain_UI_UX/Screenshot/15-nilai-tersimpan.png)

*Gambar 15. Form penilaian setelah nilai tersimpan.*

### 5.8 Memublikasikan Nilai dan Export Excel

1. Buka detail kelas.
2. Klik **Publikasikan Nilai Kelas**. Hasil: tombol berubah menjadi **Tarik Publikasi Nilai** dan mahasiswa kelas dapat melihat nilai pribadi serta daftar nilai kelas.
3. Untuk menyembunyikan kembali nilai dari mahasiswa, klik **Tarik Publikasi Nilai**. Hasil: tombol kembali menjadi **Publikasikan Nilai Kelas** dan halaman nilai mahasiswa terkunci kembali.
4. Untuk mengunduh rekap nilai satu sesi, klik **Export Excel (.xlsx)** di halaman pemantauan atau **Export Excel** di tabel **RIWAYAT SESI UJIAN** pada detail kelas.
5. Hasil: berkas `.xlsx` terunduh ke perangkat. Rekap memuat data kelas dan nilai tanpa catatan privat dosen.

![Gambar 17 — Detail kelas setelah publikasi](../03_Desain_UI_UX/Screenshot/17-detail-kelas-dipublikasikan.png)

*Gambar 17. Detail kelas dengan tombol Tarik Publikasi Nilai.*

### 5.9 Mengelola Akun Mahasiswa di Kelas

1. Di detail kelas, gulir ke tabel **AKUN MAHASISWA** yang memuat **Nama**, **NPM**, dan **Aksi Akun**.
2. **Reset Password:** klik **Reset Password** pada baris mahasiswa. Hasil: pesan di atas halaman menampilkan password sementara untuk NPM tersebut dan mahasiswa wajib menggantinya saat login. Sampaikan password sementara itu secara langsung kepada mahasiswa yang bersangkutan.
3. **Hapus Akun:** klik **Hapus** pada baris mahasiswa, lalu setujui konfirmasi browser. Hasil: akun mahasiswa terhapus dari kelas dan tidak dapat login lagi.
4. Dosen hanya dapat mengelola akun mahasiswa di kelasnya sendiri. Mahasiswa kelas lain atau akun dosen lain akan ditolak.

> Peringatan: menghapus akun mahasiswa juga menghapus riwayat ujian dan nilainya. Pastikan data sudah diekspor sebelum menghapus.

### 5.10 Alur End-to-End Dosen

1. Login, lalu buat kelas dengan **+ Buat Kelas Baru** dan bagikan **Kode Kelas**.
2. Buka detail kelas, pilih durasi, lalu klik **Buka Ujian Sekarang**.
3. Buka **Mode Proyektor** dan tampilkan **Kode Ujian** ke mahasiswa. Gunakan **Ganti Kode Ujian** atau **+15 Menit Serentak** bila perlu.
4. Buka **Pantau Ujian** untuk memantau kehadiran, memberi **+5/+10/+15** atau **+ Menit Semua**, dan memverifikasi kehadiran.
5. Buka **Nilai** atau **Edit Nilai** pada mahasiswa, isi empat komponen, lalu klik **Simpan Nilai**.
6. Setelah ujian selesai, klik **Tutup Ujian** di mode proyektor atau detail kelas.
7. Klik **Publikasikan Nilai Kelas** agar mahasiswa dapat melihat nilai, lalu unduh **Export Excel (.xlsx)** untuk arsip.

---

## 6. Pengelolaan Administrator dan Operator Teknis

### 6.1 Tidak Ada Peran Administrator Web

Aplikasi ini **tidak memiliki halaman administrator web** dan tidak memiliki menu moderasi, kategori, atau laporan terpisah. Pembagian tugasnya:

| Kebutuhan pengelolaan | Dilakukan oleh | Cara |
| --- | --- | --- |
| Membuat, mengubah, menghapus kelas | Dosen pemilik kelas | Menu dosen |
| Melihat mahasiswa terdaftar, reset password, hapus akun mahasiswa | Dosen pemilik kelas | Detail kelas → **AKUN MAHASISWA** |
| Membuka/menutup sesi, memantau, menilai, publikasi nilai | Dosen pemilik kelas | Detail kelas dan **Pantau Ujian** |
| Membuat akun dosen baru | Operator teknis | Perintah di server, bukan menu aplikasi |
| Backup database dan berkas ZIP | Operator teknis | Pengaturan hosting/server |
| Melihat catatan audit tindakan penting | Operator teknis | Data audit di server (belum ada halaman web) |

### 6.2 Membuat Akun Dosen Baru

Akun dosen tidak dapat dibuat dari halaman publik. Operator teknis menjalankan perintah berikut di server atau komputer yang terhubung ke database aplikasi:

```powershell
php artisan app:make-dosen dosen@domain-anda "Nama Dosen"
```

1. Jalankan perintah di atas.
2. Saat diminta, ketik password minimal 8 karakter lalu konfirmasi. Hasil: akun dosen aktif dan dapat login di halaman **Masuk — RUANG NGODING**; akun mahasiswa tidak dapat mengubah dirinya menjadi dosen.
3. Jangan menjalankan data demo pada lingkungan produksi.

### 6.3 Hal yang Tidak Dilakukan Lewat Aplikasi

- Tidak ada form publik untuk membuat akun dosen atau administrator.
- Tidak ada halaman untuk mengubah peran akun.
- Tidak ada halaman audit log untuk pengguna.
- Tidak ada pencatatan otomatis pesan atau notifikasi di luar halaman.

---

## 7. Pengelolaan Profil

Aplikasi ini **tidak menyediakan halaman edit profil** (ubah nama, email, atau foto) dan tidak menyediakan reset password mandiri lewat email.

Yang dapat dilakukan pengguna:

| Kebutuhan | Mahasiswa | Dosen |
| --- | --- | --- |
| Melihat identitas | Nama, NPM, kelas tampil di dasbor dan ruang ujian | Nama dan badge peran **DOSEN** tampil di header |
| Mengganti password | Hanya saat menerima password sementara dari dosen, melalui halaman **WAJIB GANTI PASSWORD** dengan tombol **Simpan Password Baru** | Tidak ada halaman ganti password mandiri saat ini; operator perlu mengelola akun di server |
| Keluar dari perangkat | Klik **Keluar** lalu **Ya, keluar** | Klik **Keluar** lalu **Ya, keluar** |
| Lupa password | Minta dosen kelas untuk **Reset Password**, lalu login dengan password sementara dan ganti | Hubungi operator teknis |

> Peringatan: jangan bagikan password atau password sementara kepada orang lain. Setelah selesai memakai perangkat bersama, selalu klik **Keluar**.

---

## 8. Arti Status dan Istilah

### 8.1 Status Sesi Ujian

| Status yang tampil | Arti | Kapan terjadi |
| --- | --- | --- |
| **UJIAN OPEN** / **OPEN** pada sesi | Sesi sedang berlangsung dan menerima peserta | Dosen menekan **Buka Ujian Sekarang** |
| **TUTUP** / **CLOSED** pada sesi | Sesi sudah berakhir | Dosen menekan **Tutup Ujian**; tidak dapat dibuka kembali |
| **BELUM MULAI** | Mahasiswa belum memasukkan Kode Ujian | Sebelum klik **Mulai Ujian Sekarang** |
| **WAKTU HABIS / TERKUNCI** | Sisa waktu nol atau sesi ditutup | Timer berakhir atau dosen menutup sesi |

### 8.2 Status Kehadiran

| Status yang tampil | Arti | Kapan terjadi |
| --- | --- | --- |
| **HADIR TEPAT WAKTU** / **Hadir** | Mahasiswa mulai dalam 10 menit pertama sesi | Kode ujian benar dan belum lewat 10 menit |
| **TERLAMBAT (>10 MNT)** / **Terlambat** | Mahasiswa mulai lebih dari 10 menit setelah sesi dibuka | Kode ujian benar setelah ambang 10 menit; sisa waktu tetap dihitung server |
| **Tidak Hadir** | Dosen menandai mahasiswa tidak hadir | Dosen mengubah pilihan kehadiran lalu **Simpan** |
| **Izin/Sakit** | Dosen menandai mahasiswa berhalangan | Dosen mengubah pilihan kehadiran lalu **Simpan** |
| **✓ Terverifikasi** | Kehadiran sudah diperiksa dosen | Dosen menekan **Verifikasi**; tidak mengubah status kehadiran |

### 8.3 Status Pengumpulan dan Nilai

| Status yang tampil | Arti | Kapan terjadi |
| --- | --- | --- |
| **BELUM** | Mahasiswa belum mengirim karya | Belum ada kiriman pada baris pemantauan |
| **SUDAH** | Karya sudah dikirim | Mahasiswa menekan **Kumpulkan / Perbarui** |
| **BERHASIL TERKIRIM** | Kiriman tersimpan pada ruang ujian | Setelah pengumpulan berhasil |
| **Nilai belum dipublikasikan oleh dosen.** | Nilai masih terkunci bagi mahasiswa | Dosen belum menekan **Publikasikan Nilai Kelas** atau sudah menarik publikasi |
| **NILAI PRIBADI ANDA** | Nilai milik mahasiswa yang sedang login | Nilai sudah dipublikasikan dan dosen sudah mengisi nilai |
| **Nilai Anda belum diinput oleh dosen.** | Dosen belum mengisi nilai untuk mahasiswa tersebut | Nilai kelas sudah dipublikasikan tetapi nilai pribadi belum ada |

### 8.4 Daftar Istilah

| Istilah | Arti |
| --- | --- |
| **NPM** | Nomor Pokok Mahasiswa; dipakai sebagai identitas login mahasiswa dan unik untuk satu akun |
| **Kode Kelas** | Kode acak berformat `KLS-XXXXXX` yang dibuat saat kelas dibuat; dipakai mahasiswa saat mendaftar |
| **Kode Ujian** | Kode acak berformat `UAS-XXXXXX` yang tampil di **Mode Proyektor**; wajib dimasukkan untuk mulai ujian |
| **Mode Proyektor** | Tampilan layar gelap berisi Kode Ujian besar, timer serentak, dan tombol kendali sesi |
| **Extra Waktu** | Tambahan menit untuk mahasiswa tertentu atau seluruh kelas, termasuk sebelum mahasiswa mulai |
| **Rubrik 45/20/20/15** | Bobot penilaian: Fungsionalitas 45%, Kualitas Kode 20%, UI/UX & Responsif 20%, Kreativitas 15% |
| **NILAI_AKHIR_OTOMATIS** | Total nilai berbobot yang dihitung sistem dari empat komponen |
| **Catatan Dosen (Privat)** | Catatan internal dosen; tidak ditampilkan ke mahasiswa dan tidak masuk rekap mahasiswa |
| **Komentar untuk Mahasiswa** | Umpan balik dosen yang tampil di halaman nilai mahasiswa setelah publikasi |
| **ZIP privat** | Berkas `.zip` kiriman mahasiswa maksimal 10 MB yang hanya dapat diunduh oleh pemilik dan dosen kelas |
| **Publikasi Nilai** | Tindakan dosen membuka akses nilai kelas kepada mahasiswa; dapat ditarik kembali |
| **Export Excel (.xlsx)** | Unduhan rekap nilai kelas untuk satu sesi ujian |

---

## 9. Penanganan Masalah Umum

| No | Gejala | Kemungkinan penyebab | Solusi |
| ---: | --- | --- | --- |
| 1 | Muncul **Kredensial tidak valid.** saat login | NPM/email atau password salah; mahasiswa keliru memakai email | Periksa kembali identitas. Mahasiswa memakai NPM, dosen memakai email. Pastikan Caps Lock mati. |
| 2 | Login ditolak setelah beberapa kali mencoba | Terlalu banyak percobaan login gagal dalam waktu singkat | Tunggu sekitar satu menit, lalu coba lagi dengan kredensial benar. |
| 3 | Pendaftaran gagal dengan pesan **Kode kelas tidak ditemukan.** | Kode Kelas salah ketik atau belum dibuat dosen | Salin ulang Kode Kelas dari detail kelas dosen; perhatikan format `KLS-XXXXXX`. |
| 4 | Muncul pesan NPM sudah terdaftar saat mendaftar | NPM pernah dipakai membuat akun | Gunakan NPM lain atau masuk dengan akun yang sudah ada. Hubungi dosen bila NPM salah. |
| 5 | Mahasiswa melihat **Belum ada sesi ujian untuk kelasmu.** | Dosen belum membuka sesi atau sesi sudah ditutup | Tunggu arahan dosen, lalu klik **Refresh Status** di dasbor. |
| 6 | Muncul **Kode ujian salah.** saat mulai | Kode yang diketik berbeda dengan kode di proyektor, atau dosen sudah mengganti kode | Baca ulang Kode Ujian terbaru di **Mode Proyektor**; kode lama tidak berlaku setelah diganti. |
| 7 | Timer berubah menjadi **WAKTU HABIS / TERKUNCI** dan formulir tidak bisa diisi | Waktu ujian habis atau dosen menutup sesi | Pengumpulan tidak dapat dilanjutkan. Hubungi dosen untuk kebijakan lanjutan; dosen dapat memberi tambahan waktu sebelum sesi ditutup. |
| 8 | Pengumpulan ditolak saat memilih berkas ZIP | Berkas bukan `.zip` atau ukuran lebih dari 10 MB | Kompres ulang karya ke format `.zip` dengan ukuran maksimal 10 MB, lalu klik **Kumpulkan / Perbarui** lagi. |
| 9 | Muncul pesan kesalahan pada **Link Web Hosting** atau **Link Repository** | Tautan tidak diawali `http://` atau `https://` | Perbaiki tautan agar lengkap, misalnya `https://proyek.vercel.app`, lalu kirim ulang. |
| 10 | Halaman **Daftar Nilai** hanya menampilkan **Nilai belum dipublikasikan oleh dosen.** | Dosen belum memublikasikan nilai kelas atau sudah menarik publikasi | Tunggu dosen menekan **Publikasikan Nilai Kelas**, lalu muat ulang halaman. |
| 11 | Muncul halaman **AKSES DITOLAK** (403) | Membuka area atau data milik peran/kelas lain | Kembali ke halaman sesuai peran: dosen ke dasbor dosen, mahasiswa ke ruang ujian/daftar nilai sendiri. |
| 12 | Muncul halaman **TIDAK DITEMUKAN** (404) | Alamat salah ketik atau data sudah dihapus | Periksa alamat atau kembali ke beranda melalui tombol **Kembali ke Beranda**. |
| 13 | Muncul **GANGGUAN SERVER** (500) atau halaman tampil tanpa warna | Gangguan sementara atau aset halaman gagal dimuat | Muat ulang halaman. Jika masih terjadi, hubungi operator teknis dan periksa log server. |
| 14 | Mahasiswa lupa password | Tidak ada reset mandiri lewat email | Minta dosen kelas menekan **Reset Password** di tabel **AKUN MAHASISWA**, lalu login dengan password sementara dan ganti melalui **WAJIB GANTI PASSWORD**. |
| 15 | Tombol **Simpan Nilai** ditolak | Ada komponen nilai kosong atau di luar 0–100 | Isi semua komponen dengan bilangan bulat 0–100, lalu klik **Simpan Nilai** lagi. |
| 16 | Mahasiswa tidak dapat mengunduh ZIP mahasiswa lain | ZIP bersifat privat | Hanya pemilik kiriman dan dosen kelas yang dapat mengunduh ZIP. |

---

## 10. Batasan dan Rekomendasi

### 10.1 Batasan Saat Ini

- Aplikasi sudah dideploy di InfinityFree (`https://ruang-coding.infinityfreeapp.com/`), sementara verifikasi lokal tetap dijalankan di `http://ruangcoding.test`; smoke test produksi menyeluruh belum dicatat ulang.
- Hanya ada dua peran login (Dosen dan Mahasiswa). Tidak ada administrator web, halaman moderasi, kategori, atau laporan terpisah.
- Tidak ada halaman ubah profil, ganti password mandiri untuk dosen, atau reset password lewat email.
- Komentar dan nilai hanya dapat diubah melalui halaman dosen; mahasiswa tidak dapat mengajukan banding di aplikasi.
- ZIP tidak dipindai antivirus dan disimpan di penyimpanan lokal server, bukan layanan penyimpanan objek.
- Tabel lebar harus digeser ke samping pada layar kecil.
- Halaman audit hanya tersedia di data server, belum ada tampilan web.
- Data dan akun demo hanya untuk lokal/pengujian.

### 10.2 Rekomendasi

1. Sebelum ujian nyata, lakukan uji coba di dua perangkat berbeda jaringan dan pastikan koneksi kelas stabil.
2. Ganti password demo dan jangan menjalankan data demo di lingkungan publik.
3. Siapkan backup database dan folder ZIP secara berkala di sisi operator.
4. Setelah aplikasi dideploy, lakukan pemeriksaan produksi sesuai checklist di `docs/06_Aplikasi_Final/README.md`.
5. Pertimbangkan penambahan halaman audit, ubah profil, dan reset password mandiri pada pengembangan berikutnya.

---

## 11. Lampiran

### A. Daftar Screenshot Bernomor

Seluruh screenshot asli diambil dari aplikasi berjalan di `http://ruangcoding.test` pada 22 Desember 2026 dan tersimpan di [`docs/03_Desain_UI_UX/Screenshot/`](../03_Desain_UI_UX/Screenshot/).

| No | Berkas | Caption |
| ---: | --- | --- |
| 1 | [`01-beranda.png`](../03_Desain_UI_UX/Screenshot/01-beranda.png) | Beranda publik RUANG NGODING dengan hero, rubrik, dan tombol masuk/daftar |
| 2 | [`02-login.png`](../03_Desain_UI_UX/Screenshot/02-login.png) | Halaman login dengan kolom NPM/Email dan password |
| 3 | [`03-register.png`](../03_Desain_UI_UX/Screenshot/03-register.png) | Formulir pendaftaran mahasiswa dengan Kode Kelas |
| 4 | [`04-login-gagal.png`](../03_Desain_UI_UX/Screenshot/04-login-gagal.png) | Pesan kesalahan login tanpa membocorkan data akun |
| 5 | [`05-dashboard-dosen.png`](../03_Desain_UI_UX/Screenshot/05-dashboard-dosen.png) | Dasbor dosen dengan kartu kelas dan Kode Kelas |
| 6 | [`06-buat-kelas.png`](../03_Desain_UI_UX/Screenshot/06-buat-kelas.png) | Formulir BUAT KELAS BARU |
| 7 | [`07-detail-kelas-5-2.png`](../03_Desain_UI_UX/Screenshot/07-detail-kelas-5-2.png) | Detail kelas sebelum nilai dipublikasikan |
| 8 | [`08-mode-proyektor.png`](../03_Desain_UI_UX/Screenshot/08-mode-proyektor.png) | Mode Proyektor dengan Kode Ujian dan timer serentak |
| 9 | [`09-lobby-ujian.png`](../03_Desain_UI_UX/Screenshot/09-lobby-ujian.png) | Lobby ujian mahasiswa dengan kolom Kode Ujian |
| 10 | [`10-ruang-ujian-aktif.png`](../03_Desain_UI_UX/Screenshot/10-ruang-ujian-aktif.png) | Ruang ujian aktif dengan timer server dan formulir pengumpulan |
| 11 | [`11-pengumpulan-berhasil.png`](../03_Desain_UI_UX/Screenshot/11-pengumpulan-berhasil.png) | Banner BERHASIL TERKIRIM setelah karya dan ZIP tersimpan |
| 12 | [`12-nilai-terkunci.png`](../03_Desain_UI_UX/Screenshot/12-nilai-terkunci.png) | Halaman nilai mahasiswa sebelum publikasi |
| 13 | [`13-monitoring.png`](../03_Desain_UI_UX/Screenshot/13-monitoring.png) | Halaman PEMANTAUAN & PENILAIAN sebelum penilaian |
| 14 | [`14-form-penilaian.png`](../03_Desain_UI_UX/Screenshot/14-form-penilaian.png) | Form penilaian dengan preview total 86.75 |
| 15 | [`15-nilai-tersimpan.png`](../03_Desain_UI_UX/Screenshot/15-nilai-tersimpan.png) | Form penilaian setelah nilai tersimpan |
| 16 | [`16-monitoring-setelah-nilai.png`](../03_Desain_UI_UX/Screenshot/16-monitoring-setelah-nilai.png) | Pemantauan setelah nilai akhir terisi |
| 17 | [`17-detail-kelas-dipublikasikan.png`](../03_Desain_UI_UX/Screenshot/17-detail-kelas-dipublikasikan.png) | Detail kelas dengan tombol Tarik Publikasi Nilai |
| 18 | [`18-detail-kelas-5-3.png`](../03_Desain_UI_UX/Screenshot/18-detail-kelas-5-3.png) | Detail kelas 5.3 dengan riwayat sesi tertutup |
| 19 | [`19-nilai-mahasiswa.png`](../03_Desain_UI_UX/Screenshot/19-nilai-mahasiswa.png) | Nilai pribadi dan daftar nilai kelas setelah publikasi |
| 20 | [`20-error-403.png`](../03_Desain_UI_UX/Screenshot/20-error-403.png) | Halaman AKSES DITOLAK (403) |
| 21 | [`21-error-404.png`](../03_Desain_UI_UX/Screenshot/21-error-404.png) | Halaman TIDAK DITEMUKAN (404) |
| 22 | [`22-mobile-beranda.png`](../03_Desain_UI_UX/Screenshot/22-mobile-beranda.png) | Beranda pada tampilan ponsel |
| 23 | [`23-mobile-ruang-ujian.png`](../03_Desain_UI_UX/Screenshot/23-mobile-ruang-ujian.png) | Ruang ujian pada tampilan ponsel |

### B. Daftar Wireframe

Wireframe low-fidelity berformat SVG tersedia di [`docs/03_Desain_UI_UX/Wireframe/`](../03_Desain_UI_UX/Wireframe/index.md):

| No | Berkas | Halaman |
| ---: | --- | --- |
| 1 | `01-beranda.svg` | Beranda publik |
| 2 | `02-login.svg` | Login |
| 3 | `03-register.svg` | Registrasi mahasiswa |
| 4 | `04-ganti-password.svg` | Ganti password wajib |
| 5 | `05-dashboard-dosen.svg` | Dasbor dosen |
| 6 | `06-buat-kelas.svg` | Buat kelas |
| 7 | `07-edit-kelas.svg` | Edit kelas |
| 8 | `08-detail-kelas.svg` | Detail kelas |
| 9 | `09-mode-proyektor.svg` | Mode proyektor |
| 10 | `10-monitoring.svg` | Pemantauan & penilaian |
| 11 | `11-form-nilai.svg` | Form penilaian |
| 12 | `12-dashboard-mahasiswa.svg` | Dasbor mahasiswa menunggu |
| 13 | `13-lobby-ujian.svg` | Lobby ujian |
| 14 | `14-ruang-ujian.svg` | Ruang ujian |
| 15 | `15-daftar-nilai.svg` | Daftar nilai (terkunci/terbuka) |
| 16 | `16-error-403-404.svg` | Error 403/404/500 |
| 17 | `17-tampilan-mobile.svg` | Tampilan mobile |

### C. Peta Menu per Peran

| Peran | Menu / tombol utama | Halaman tujuan |
| --- | --- | --- |
| Pengunjung Publik | **Masuk ke Portal**, **Daftar Mahasiswa** | Login, registrasi |
| Mahasiswa | **Ruang Ujian**, **Daftar Nilai**, **Refresh Status**, **Lihat Daftar Nilai Kelas →** | Lobby/ruang ujian, daftar nilai, dasbor menunggu |
| Dosen | **+ Buat Kelas Baru**, kartu kelas, **Ubah Kelas**, **Mode Proyektor**, **Pantau Ujian**, **Tutup Ujian**, **Export Excel (.xlsx)**, **Nilai**/**Edit Nilai** | Dasbor, detail kelas, proyektor, pemantauan, form nilai |
| Semua pengguna login | **Keluar** (konfirmasi **Ya, keluar** / **Batal**) | Halaman login |

### D. Tautan Dokumen Terkait

| Dokumen | Tautan |
| --- | --- |
| README root (instalasi & ringkasan) | [`../../README.md`](../../README.md) |
| Analisis kebutuhan | [`../01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md) |
| Rancangan sistem | [`../02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md) |
| Diagram Mermaid | [`../02_Rancangan_Sistem/diagram-mermaid.md`](../02_Rancangan_Sistem/diagram-mermaid.md) |
| Desain UI/UX | [`../03_Desain_UI_UX/README.md`](../03_Desain_UI_UX/README.md) |
| Design system | [`../../DESIGN.md`](../../DESIGN.md) |
| Pengembangan aplikasi | [`../04_Pengembangan_Aplikasi/README.md`](../04_Pengembangan_Aplikasi/README.md) |
| Laporan pengujian | [`../05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md) |
| Aplikasi final & deployment | [`../06_Aplikasi_Final/README.md`](../06_Aplikasi_Final/README.md) |
| Indeks dokumentasi | [`../README.md`](../README.md) |

### E. Bantuan dan Kontak

- **Mahasiswa:** hubungi dosen pengampu kelas untuk kendala Kode Kelas, Kode Ujian, reset password, perpanjangan waktu, atau nilai.
- **Dosen:** hubungi operator teknis untuk pembuatan akun dosen, kendala server, atau pemulihan data.
- **Operator teknis:** periksa log aplikasi dan dokumentasi deployment di `docs/06_Aplikasi_Final/README.md`.
