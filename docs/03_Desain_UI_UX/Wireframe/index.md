# Wireframe — RUANG NGODING

| Atribut | Keterangan |
| --- | --- |
| Proyek | RUANG NGODING |
| Versi dokumen | `1.0` |
| Tanggal | 22 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `docs/02_Rancangan_Sistem/rancangan-sistem.md` bagian 6.3, `DESIGN.md` |

Wireframe low-fidelity berformat **SVG grayscale** (tanpa warna final) dibuat untuk seluruh halaman/state utama pada inventaris tahap 02. Setiap file memuat judul halaman, peran, rute, viewport, blok konten, tombol utama, dan state penting. Ukuran desktop 1440×900 dan mobile 390×844. File SVG dapat dibuka langsung di browser atau ditampilkan di Markdown:

```markdown
![Beranda](01-beranda.svg)
```

## Daftar Wireframe

| No | File | Halaman | Peran | Rute | Viewport | Catatan / State |
| ---: | --- | --- | --- | --- | --- | --- |
| 01 | [`01-beranda.svg`](01-beranda.svg) | Beranda publik | Pengunjung Publik | `GET /` (`home`) | Desktop 1440×900 | Hero, badge praktikum, 3 kartu info, tabel rubrik 45/20/20/15, langkah 1-2-3, aturan, CTA `Masuk`/`Daftar Mahasiswa` |
| 02 | [`02-login.svg`](02-login.svg) | Login | Pengunjung Publik | `GET /login` (`login`) | Desktop 1440×900 | Kartu auth, input identifier + password, `Ingat saya`, tombol `Masuk ke RUANG NGODING`, error validasi & rate limit |
| 03 | [`03-register.svg`](03-register.svg) | Registrasi mahasiswa | Pengunjung Publik | `GET /register` (`register`) | Desktop 1440×900 | 5 field (nama, NPM, Kode Kelas, password, konfirmasi), error validasi, tautan ke login |
| 04 | [`04-ganti-password.svg`](04-ganti-password.svg) | Ganti password wajib | Dosen, Mahasiswa | `GET /password/ganti` (`password.change`) | Desktop 1440×900 | Peringatan wajib ganti, 3 field password, error validasi |
| 05 | [`05-dashboard-dosen.svg`](05-dashboard-dosen.svg) | Dasbor dosen | Dosen | `GET /dosen` (`dosen.dashboard`) | Desktop 1440×900 | Header panel, tombol `+ Buat Kelas Baru`, grid kartu kelas (status sesi, Kode Kelas, jumlah mahasiswa/sesi), state kosong |
| 06 | [`06-buat-kelas.svg`](06-buat-kelas.svg) | Buat kelas | Dosen | `GET /dosen/kelas/create` (`dosen.kelas.create`) | Desktop 1440×900 | Form nama + mata kuliah, info Kode Kelas otomatis `KLS-XXXXXX`, tombol simpan/batal, error validasi |
| 07 | [`07-edit-kelas.svg`](07-edit-kelas.svg) | Edit kelas | Dosen pemilik | `GET /dosen/kelas/{kelas}/edit` (`dosen.kelas.edit`) | Desktop 1440×900 | Pola sama dengan buat kelas; Kode Kelas ditampilkan tetapi tidak diubah, old input, error validasi |
| 08 | [`08-detail-kelas.svg`](08-detail-kelas.svg) | Detail kelas | Dosen pemilik | `GET /dosen/kelas/{kelas}` (`dosen.kelas.show`) | Desktop 1440×900 | Kartu kelas + salin Kode Kelas, 4 stat card, aksi `Ubah Kelas`/`Publikasikan Nilai Kelas`/`Hapus Kelas`, panel `Buka Ujian Sekarang` (durasi) atau sesi open, 2 tabel riwayat sesi & mahasiswa |
| 09 | [`09-mode-proyektor.svg`](09-mode-proyektor.svg) | Mode proyektor | Dosen pemilik | `GET /dosen/sesi/{session}/projector` (`dosen.sesi.projector`) | Desktop 1440×900 | Panel gelap penuh, kode `UAS-XXXXXX` besar, timer serentak, tombol `Ganti Kode Ujian`, `+15 Menit Serentak`, `Tutup Ujian`, `Tutup Layar` |
| 10 | [`10-monitoring.svg`](10-monitoring.svg) | Pemantauan ujian | Dosen pemilik | `GET /dosen/sesi/{session}/monitoring` (`dosen.monitoring.index`) | Desktop 1440×900 | Tabel lebar (`overflow-x-auto`), kehadiran, mulai, kiriman, extra time, nilai, aksi `Nilai`/`Live`/`Repo`/`ZIP`; form inline kehadiran, tambah menit, verifikasi, extra seluruh kelas, `Export Excel (.xlsx)` |
| 11 | [`11-form-nilai.svg`](11-form-nilai.svg) | Form penilaian rubrik | Dosen pemilik | `GET /dosen/attempt/{attempt}/nilai` (`dosen.nilai.create`) | Desktop 1440×900 | Info mahasiswa + tautan kiriman, 4 input aspek (Fungsi, Kode, UI/UX, Kreatif), preview total berbobot Alpine, catatan privat dosen, komentar mahasiswa, tombol `Simpan Nilai`/`Batal`, error validasi |
| 12 | [`12-dashboard-mahasiswa.svg`](12-dashboard-mahasiswa.svg) | Dasbor mahasiswa (menunggu) | Mahasiswa | `GET /mahasiswa` (`mahasiswa.dashboard`) | Desktop 1440×900 | Kartu identitas (nama, NPM, kelas), panel gelap `Belum ada sesi ujian untuk kelasmu.`, tombol `Refresh Status`, tautan `Lihat Daftar Nilai Kelas` |
| 13 | [`13-lobby-ujian.svg`](13-lobby-ujian.svg) | Lobby ujian | Mahasiswa kelas | `GET /mahasiswa/ujian/{session}` (`mahasiswa.ujian.show`) | Desktop 1440×900 | Kartu identitas, form `Masukkan Kode Ujian` + tombol `Mulai Ujian Sekarang`, state sesi belum mulai/tertutup, error kode salah/waktu habis |
| 14 | [`14-ruang-ujian.svg`](14-ruang-ujian.svg) | Ruang ujian aktif / terkunci | Mahasiswa kelas | `GET /mahasiswa/ujian/{session}` (state setelah mulai) | Desktop 1440×900 | Badge kehadiran (`HADIR`/`TERLAMBAT`), panel gelap timer server, banner sukses kirim, form `Judul Web`, `Link Web Hosting`, `Link Repository`, `File ZIP Kode` (opsional, maks 10 MB), tombol `Kumpulkan / Perbarui`; state terkunci saat waktu habis |
| 15 | [`15-daftar-nilai.svg`](15-daftar-nilai.svg) | Daftar nilai mahasiswa | Mahasiswa kelas | `GET /mahasiswa/nilai` (`mahasiswa.nilai.index`) | Desktop 1440×900 | State terkunci (`Nilai belum dipublikasikan oleh dosen.`) dan state terbuka: kartu nilai pribadi + 4 komponen + komentar dosen, tabel teman sekelas tanpa catatan privat |
| 16 | [`16-error-403-404.svg`](16-error-403-404.svg) | Halaman error 403 / 404 / 500 | Semua | Any / error view | Desktop 1440×900 | Kartu error dengan badge `ERROR // 403`, `ERROR // 404`, `ERROR // 500`, pesan Bahasa Indonesia, tombol `Kembali ke Beranda` |
| 17 | [`17-tampilan-mobile.svg`](17-tampilan-mobile.svg) | Tampilan mobile (contoh beranda, dasbor, ruang ujian) | Semua | Gabungan rute utama | Mobile 390×844 | Header membungkus, grid satu kolom, tombol penuh, kartu bertumpuk, tabel lebar discroll horizontal |

## Cakupan Halaman terhadap Inventaris Tahap 02

| Halaman inventaris | Wireframe |
| --- | --- |
| 1. Beranda publik | `01-beranda.svg`, `17-tampilan-mobile.svg` |
| 2. Login | `02-login.svg` |
| 3. Registrasi mahasiswa | `03-register.svg` |
| 4. Ganti password wajib | `04-ganti-password.svg` |
| 5. Dasbor dosen | `05-dashboard-dosen.svg` |
| 6. Form buat kelas | `06-buat-kelas.svg` |
| 7. Form edit kelas | `07-edit-kelas.svg` |
| 8. Detail kelas | `08-detail-kelas.svg` |
| 9. Mode proyektor | `09-mode-proyektor.svg` |
| 10. Pemantauan & penilaian | `10-monitoring.svg` |
| 11. Form penilaian | `11-form-nilai.svg` |
| 12. Dasbor mahasiswa (menunggu) | `12-dashboard-mahasiswa.svg` |
| 13. Lobby ujian | `13-lobby-ujian.svg` |
| 14. Ruang ujian aktif/terkunci | `14-ruang-ujian.svg` |
| 15. Daftar nilai terkunci | `15-daftar-nilai.svg` |
| 16. Daftar nilai dipublikasikan | `15-daftar-nilai.svg` (state terbuka) |
| 17–19. Error 403/404/500 | `16-error-403-404.svg` |

Seluruh 19 halaman/state pada inventaris tahap 02 tercakup oleh 17 file wireframe; halaman dengan pola sama (403/404/500, nilai terkunci/terbuka) memakai satu wireframe dengan catatan variasi pada tabel di atas. Screenshot asli hasil implementasi disimpan di [`../Screenshot/`](../Screenshot/).
