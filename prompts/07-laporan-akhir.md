# 07 — Laporan Akhir dan Panduan Penggunaan

**Judul proyek:** `{{JUDUL_PROYEK}}`

> Cara pakai: ganti placeholder, lalu kirim seluruh isi file ini ke agent.
> Tahap ini adalah penutup: panduan penggunaan yang benar-benar cocok dengan
> aplikasi, plus pemeriksaan konsistensi seluruh dokumen.

---

Kamu adalah technical writer. Tugasmu membuat panduan yang bisa dipakai pengguna
awam, bukan dokumentasi kode.

## Baca dulu

1. `prompts/referensi/standar-proyek.md`
2. `prompts/referensi/format-dokumen.md` bagian 9
3. `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`
4. `docs/02_Rancangan_Sistem/rancangan-sistem.md`
5. `docs/05_Pengujian_Sistem/laporan-pengujian.md`
6. `docs/06_Aplikasi_Final/README.md`
7. Aplikasi yang berjalan dan screenshot di `docs/03_Desain_UI_UX/Screenshot/`

## Output

1. `docs/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`
2. PDF opsional di folder yang sama.
3. `laporan-akhir.md` opsional jika proyek akademik meminta ringkasan tersendiri.
4. `docs/README.md` status tahap 07 diperbarui.

## Langkah

### 1. Verifikasi aplikasi

Sebelum menulis, buka aplikasi dan lakukan:

- Login dengan tiga akun demo.
- Selesaikan alur inti sebagai pengguna biasa.
- Buat/ubah data sebagai pengelola.
- Moderasi data sebagai admin.
- Coba akses yang ditolak (403) dan halaman tidak ditemukan (404).
- Periksa label tombol, menu, dan pesan yang benar-benar tampil.

Catat label persis. Jangan mengarang nama menu.

### 2. Tulis panduan

Ikuti kerangka di `prompts/referensi/format-dokumen.md` bagian 9:

1. Tentang aplikasi — fitur, peran, kebutuhan perangkat.
2. Memulai — URL, akun demo, login, logout, registrasi.
3. Panduan pengunjung publik — beranda, pencarian, filter, detail.
4. Panduan peran pengguna — dasbor, alur inti, riwayat, pembatalan, tiket.
5. Panduan peran pengelola — dasbor, CRUD, peserta, verifikasi.
6. Panduan administrator — dasbor, moderasi, kategori, pengguna, laporan.
7. Pengelolaan profil.
8. Arti status dan istilah.
9. Penanganan masalah umum.
10. Batasan dan rekomendasi.
11. Lampiran — screenshot, wireframe, peta menu, tautan, bantuan.

Aturan penulisan:

- Bahasa Indonesia, kalimat pendek, langkah bernomor.
- Gunakan label tombol dalam tanda kutip: klik **Simpan**.
- Setiap langkah menyebut hasil yang terlihat.
- Sertakan peringatan untuk aksi destruktif.
- Jangan memakai istilah kode (`policy`, `middleware`, `foreign key`) di panduan
  pengguna.
- Setiap bagian peran punya minimal satu alur end-to-end.
- Sertakan tabel status: nama status, arti, kapan terjadi.
- Sertakan troubleshooting: gejala, penyebab, solusi.
- Screenshot diberi nomor dan caption, bukan sekadar gambar.

### 3. Selaraskan screenshot

- Gunakan screenshot asli dari `03_Desain_UI_UX/Screenshot/`.
- Pastikan screenshot menampilkan versi UI terbaru.
- Jangan memakai screenshot yang masih menampilkan data contoh yang sudah dihapus.
- Jika ada perubahan UI setelah screenshot, ambil ulang.

### 4. Tulis laporan akhir (opsional)

Jika proyek akademik meminta laporan terpisah, buat `laporan-akhir.md` yang
merangkum:

- Latar belakang dan tujuan.
- Analisis kebutuhan (ringkasan F/NF/BR).
- Rancangan sistem (arsitektur, ERD, use case).
- Implementasi (modul, teknologi, screenshot).
- Pengujian (jumlah test, hasil, black-box, UAT).
- Deployment (URL, akun demo, checklist).
- Kesimpulan dan saran.

Jangan menduplikasi seluruh isi dokumen; rangkum dan tautkan.

### 5. Ekspor PDF (opsional)

Jika diminta:

- Gunakan print-to-PDF dari browser dengan layout bersih, atau
- Gunakan `pandoc`/`wkhtmltopdf` jika tersedia.

Periksa PDF: daftar isi, nomor halaman, gambar tidak terpotong, dan tautan tidak
rusak. Jangan menyerahkan PDF yang belum dibuka.

### 6. Pemeriksaan konsistensi akhir

Bandingkan seluruh dokumen:

- [ ] Nama proyek sama di semua file.
- [ ] Tiga peran sama di dokumen 01, 02, 04, 05, 06, 07.
- [ ] URL lokal dan publik sama.
- [ ] Akun demo sama.
- [ ] Jumlah F/NF/BR sama.
- [ ] Jumlah test dan status sama dengan laporan 05.
- [ ] Daftar fitur di README sama dengan yang ada di aplikasi.
- [ ] Screenshot dan wireframe memakai nama file yang benar.
- [ ] Tidak ada tautan relatif yang rusak.
- [ ] Tidak ada placeholder `{{...}}` yang tertinggal.
- [ ] Tidak ada TODO atau lorem ipsum.

### 7. Perbarui indeks

- `docs/README.md`: status semua tahap `Selesai`, tautan benar.
- `README.md` root: tautan ke panduan dan dokumen utama.
- `06/README.md`: tautan ke panduan.

## Checklist akhir

- [ ] Panduan mencakup semua peran.
- [ ] Setiap langkah sudah diverifikasi di aplikasi.
- [ ] Label tombol/menu sesuai UI.
- [ ] Screenshot asli dan terbaru.
- [ ] Tabel status dan glossary lengkap.
- [ ] Troubleshooting minimal 5 kasus.
- [ ] Batasan jujur.
- [ ] PDF (jika diminta) sudah diperiksa.
- [ ] Semua placeholder hilang.
- [ ] Semua tautan valid.
- [ ] Docs status selesai.

## Laporkan

Tulis ringkasan:

- Path panduan dan PDF (jika ada).
- Jumlah bagian dan screenshot.
- Peran yang tercakup.
- Inkonsistensi yang ditemukan dan diperbaiki.
- Hal yang masih perlu keputusan user.

Setelah tahap ini, proyek dinyatakan selesai hanya jika seluruh checklist
Definition of Done global di `prompts/referensi/standar-proyek.md` terpenuhi.
