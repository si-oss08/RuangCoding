# Panduan Menggunakan Web — RUANG NGODING

| Atribut | Keterangan |
| --- | --- |
| Proyek | RUANG NGODING |
| Versi dokumen | `1.0` |
| Tanggal | 22 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| URL web | <https://ruang-coding.infinityfreeapp.com/> |

> Panduan singkat ini ditujukan untuk pengguna web RUANG NGODING: pengunjung, mahasiswa, dan dosen. Panduan lengkap per fitur tersedia di [`07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](07_Laporan_Akhir/panduan-penggunaan-aplikasi.md).

## 1. Membuka Web

1. Buka browser (disarankan Microsoft Edge, Chrome, atau Firefox versi terbaru).
2. Kunjungi alamat **<https://ruang-coding.infinityfreeapp.com/>**.
3. Halaman beranda menampilkan judul **UJIAN AKHIR PRAKTIK NGODING.**, informasi rubrik, aturan ujian, serta tombol **Masuk ke Portal** dan **Daftar Mahasiswa**.

![Beranda RUANG NGODING](03_Desain_UI_UX/Screenshot/01-beranda.png)

*Beranda publik RUANG NGODING.*

Aplikasi dapat dibuka di laptop, tablet, atau ponsel. Tabel yang lebar dapat digeser ke samping pada layar kecil.

## 2. Peran dan Akun

| Peran | Login memakai | Yang dapat dilakukan |
| --- | --- | --- |
| Pengunjung Publik | Tidak perlu login | Melihat beranda, membuka halaman login dan pendaftaran mahasiswa |
| Mahasiswa | NPM dan password | Mendaftar dengan Kode Kelas, mengikuti ujian, mengirim karya, melihat nilai setelah dipublikasikan |
| Dosen | Email dan password | Mengelola kelas dan sesi ujian, memantau kehadiran, menilai, memublikasikan nilai, mengekspor Excel |

Tidak ada peran administrator web. Akun dosen dibuat oleh operator teknis, sedangkan akun mahasiswa dibuat melalui pendaftaran.

## 3. Panduan Singkat Mahasiswa

### 3.1 Mendaftar

1. Dari beranda, klik **Daftar Mahasiswa**.
2. Isi **Nama Lengkap**, **NPM**, **Kode Kelas (Dari Dosen)**, **Password**, dan **Ulangi Password**.
3. Klik **Daftar & Masuk**. Jika berhasil, Anda langsung masuk sebagai mahasiswa.

Kode Kelas berformat `KLS-XXXXXX` dan dibagikan oleh dosen. Jika kode salah, muncul pesan **Kode kelas tidak ditemukan.**

![Halaman registrasi mahasiswa](03_Desain_UI_UX/Screenshot/03-register.png)

*Formulir pendaftaran mahasiswa memakai Kode Kelas.*

### 3.2 Masuk dan Menunggu Sesi

1. Klik **Masuk ke Portal**, isi **NPM (Mahasiswa) / Email (Dosen)** dengan NPM Anda dan **Password**, lalu klik **Masuk ke RUANG NGODING**.
2. Jika dosen belum membuka sesi, dasbor menampilkan **Belum ada sesi ujian untuk kelasmu.** Klik **Refresh Status** setelah dosen membuka ujian.
3. Jika sesi sudah terbuka, Anda masuk ke lobi ujian.

### 3.3 Mulai Ujian

1. Perhatikan **Kode Ujian** berformat `UAS-XXXXXX` yang ditampilkan dosen di layar proyektor.
2. Di lobi, ketik kode tersebut pada panel **MASUKKAN KODE UJIAN**.
3. Klik **Mulai Ujian Sekarang**.
4. Timer **SISA WAKTU** dihitung di server dan tetap berjalan meskipun halaman disegarkan. Jika mulai lebih dari 10 menit setelah sesi dibuka, kehadiran tercatat **TERLAMBAT (>10 MNT)**.

### 3.4 Mengirim Karya

1. Pada **FORM PENGUMPULAN HASIL**, isi **Judul Web**, **Link Web Hosting**, dan **Link Repository**.
2. Tautan wajib diawali `http://` atau `https://`.
3. Opsional: pilih **File ZIP Kode** berformat `.zip` dengan ukuran maksimal 10 MB.
4. Klik **Kumpulkan / Perbarui**. Jika berhasil, muncul banner **BERHASIL TERKIRIM**.
5. Selama waktu masih tersisa, kiriman dapat diperbarui dengan mengubah isian lalu klik **Kumpulkan / Perbarui** lagi. Jika tidak mengunggah ZIP baru, ZIP sebelumnya tetap tersimpan.

![Ruang ujian aktif](03_Desain_UI_UX/Screenshot/10-ruang-ujian-aktif.png)

*Ruang ujian dengan timer server dan formulir pengumpulan.*

Setelah waktu habis atau dosen menutup ujian, formulir terkunci dan tidak dapat diperbarui.

### 3.5 Melihat Nilai

1. Klik **Daftar Nilai** dari ruang ujian atau dasbor mahasiswa.
2. Sebelum dosen memublikasikan nilai, halaman menampilkan **Nilai belum dipublikasikan oleh dosen.**
3. Setelah dipublikasikan, halaman menampilkan **NILAI PRIBADI ANDA** (Nilai Akhir dan empat komponen) beserta tabel **DAFTAR NILAI KELAS**.

![Nilai mahasiswa setelah publikasi](03_Desain_UI_UX/Screenshot/19-nilai-mahasiswa.png)

*Nilai pribadi dan daftar nilai kelas setelah dosen memublikasikan nilai.*

## 4. Panduan Singkat Dosen

### 4.1 Masuk dan Membuat Kelas

1. Klik **Masuk ke Portal**, isi email dosen dan password, lalu klik **Masuk ke RUANG NGODING**.
2. Di halaman **MANAJEMEN KELAS & UJIAN**, klik **+ Buat Kelas Baru**.
3. Isi **Nama Kelas** dan **Mata Kuliah**, lalu klik **Simpan Kelas**.
4. Bagikan **Kode Kelas** (`KLS-XXXXXX`) kepada mahasiswa. Kode dapat disalin dengan tombol **Salin**.

### 4.2 Membuka Sesi Ujian

1. Buka kartu kelas yang diinginkan.
2. Pada panel **BUKA UJIAN BARU**, pilih **Durasi (menit)**: 60, 90, 120, atau 150.
3. Klik **Buka Ujian Sekarang**. Anda diarahkan ke **Mode Proyektor** dengan **Kode Ujian** (`UAS-XXXXXX`) dan timer serentak kelas.
4. Tampilkan **Mode Proyektor** di proyektor kelas. Gunakan **Ganti Kode Ujian** untuk merotasi kode (kode lama langsung tidak berlaku), **+15 Menit Serentak** untuk menambah waktu seluruh kelas, dan **Tutup Ujian** untuk mengakhiri sesi.

Satu kelas hanya dapat memiliki satu sesi terbuka pada satu waktu.

![Mode Proyektor](03_Desain_UI_UX/Screenshot/08-mode-proyektor.png)

*Mode Proyektor menampilkan Kode Ujian dan sisa waktu serentak.*

### 4.3 Memantau Kehadiran dan Kiriman

1. Klik **Pantau Ujian** dari detail kelas atau mode proyektor.
2. Halaman **PEMANTAUAN & PENILAIAN** menampilkan daftar mahasiswa, status kehadiran, jam mulai, status pengumpulan, extra waktu, dan nilai akhir.
3. Ubah status kehadiran melalui pilihan **Hadir**, **Terlambat**, **Tidak Hadir**, atau **Izin/Sakit**, lalu klik **Simpan**. Klik **Verifikasi** untuk menandai kehadiran sudah diperiksa; verifikasi tidak mengubah status kehadiran.
4. Tambahkan waktu per mahasiswa dengan tombol **+5**, **+10**, atau **+15**, atau tambahkan untuk seluruh kelas melalui **+ Menit Semua**.
5. Tautan **Live**, **Repo**, dan **ZIP** pada kolom **Pengumpulan** dapat dibuka atau diunduh oleh dosen kelas.

### 4.4 Menilai Karya

1. Pada baris mahasiswa di halaman pemantauan, klik **Nilai** atau **Edit Nilai**.
2. Periksa **Live Web** dan **Repository**, lalu isi empat komponen nilai 0–100:
   - **Fungsionalitas** — 45%
   - **Kualitas Kode** — 20%
   - **UI/UX & Responsif** — 20%
   - **Kreativitas** — 15%
3. Nilai akhir dihitung otomatis oleh server. Isi **Catatan Dosen (Privat)** bila perlu (tidak pernah tampil ke mahasiswa dan tidak masuk rekap Excel) dan **Komentar untuk Mahasiswa** untuk umpan balik.
4. Klik **Simpan Nilai**.

![Form penilaian dosen](03_Desain_UI_UX/Screenshot/14-form-penilaian.png)

*Form penilaian dengan empat komponen rubrik dan preview nilai akhir.*

### 4.5 Memublikasikan Nilai dan Ekspor

1. Buka detail kelas, lalu klik **Publikasikan Nilai Kelas**. Mahasiswa dapat melihat nilai setelah publikasi; klik **Tarik Publikasi Nilai** untuk menyembunyikannya kembali.
2. Klik **Export Excel (.xlsx)** di halaman pemantauan atau **Export Excel** pada riwayat sesi untuk mengunduh rekap nilai.

## 5. Status yang Perlu Diketahui

| Status | Arti |
| --- | --- |
| **UJIAN OPEN** | Sesi sedang terbuka dan dapat diikuti mahasiswa |
| **TUTUP** | Sesi sudah ditutup dan tidak dapat dibuka kembali |
| **HADIR TEPAT WAKTU** | Mahasiswa mulai dalam 10 menit pertama sesi |
| **TERLAMBAT (>10 MNT)** | Mahasiswa mulai lebih dari 10 menit setelah sesi dibuka |
| **WAKTU HABIS / TERKUNCI** | Waktu ujian habis atau sesi ditutup |
| **BERHASIL TERKIRIM** | Karya mahasiswa berhasil disimpan |
| **Nilai belum dipublikasikan oleh dosen.** | Nilai masih terkunci bagi mahasiswa |

## 6. Kendala Umum

| Kendala | Solusi |
| --- | --- |
| **Kredensial tidak valid.** | Periksa NPM/email dan password. Mahasiswa memakai NPM; dosen memakai email. |
| Login ditolak sementara | Terlalu banyak percobaan gagal. Tunggu sekitar satu menit lalu coba lagi. |
| **Kode kelas tidak ditemukan.** | Periksa kembali Kode Kelas `KLS-XXXXXX` dari dosen. |
| **Kode ujian salah.** | Baca ulang Kode Ujian terbaru di Mode Proyektor; kode lama tidak berlaku setelah diganti. |
| **Belum ada sesi ujian untuk kelasmu.** | Tunggu dosen membuka sesi, lalu klik **Refresh Status**. |
| ZIP ditolak | Pastikan berkas `.zip` dan ukuran maksimal 10 MB. |
| Tautan ditolak | Pastikan alamat diawali `http://` atau `https://`. |
| Lupa password mahasiswa | Minta dosen kelas melakukan **Reset Password**, lalu login dengan password sementara dan ganti melalui **WAJIB GANTI PASSWORD**. |
| Nilai belum tampil | Tunggu dosen memublikasikan nilai, lalu muat ulang halaman **Daftar Nilai**. |

## 7. Tautan Terkait

| Dokumen | Tautan |
| --- | --- |
| Panduan lengkap per fitur | [`07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) |
| Status dan deployment | [`06_Aplikasi_Final/README.md`](06_Aplikasi_Final/README.md) |
| Indeks dokumentasi | [`README.md`](README.md) |
| README proyek | [`../README.md`](../README.md) |
