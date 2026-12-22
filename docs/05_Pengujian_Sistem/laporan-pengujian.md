# Laporan Pengujian Sistem — RUANG NGODING

| Atribut | Keterangan |
| --- | --- |
| Proyek | RUANG NGODING |
| Versi dokumen | `1.0` |
| Tanggal pengujian | 22 Desember 2026 |
| Status | `Selesai` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`, `docs/02_Rancangan_Sistem/rancangan-sistem.md`, `docs/04_Pengembangan_Aplikasi/README.md`, `tests/` |

## 1. Ringkasan Eksekutif

Pengujian tahap 05 mencakup 66 test otomatis pada 10 kelas (8 kelas feature, 1 kelas feature bawaan, 1 kelas unit) dengan total **239 assertion**. Seluruh test **lulus** (66 lulus, 0 gagal, 0 dilewati) dengan durasi **7.501 ms** pada run verifikasi `php artisan test --compact`. Verifikasi pelengkap mencakup 40 skenario black-box, 14 skenario UAT, 12 butir pemeriksaan keamanan, 27 kombinasi halaman × lebar layar (375/768/1280 px) tanpa overflow horizontal, serta 23 screenshot asli aplikasi.

Seluruh 32 kebutuhan fungsional (F-01–F-32), 10 kebutuhan non-fungsional (NF-01–NF-10), dan 15 aturan bisnis (BR-01–BR-15) pada dokumen 01 telah ditelusuri ke bukti uji. Tidak ada cacat berstatus terbuka dengan severity Kritis atau Tinggi. Enam cacat yang ditemukan selama pengujian/verifikasi (satu Tinggi, dua Sedang, tiga Rendah) sudah diperbaiki dan diverifikasi ulang. Kesimpulan: aplikasi memenuhi kebutuhan tahap 01–04 pada lingkungan lokal dan siap dilanjutkan ke tahap 06, dengan catatan batasan yang dijelaskan di bagian 10–11.

> Catatan cakupan: aplikasi memiliki tiga aktor (Pengunjung Publik, Dosen, Mahasiswa) tetapi hanya dua peran terautentikasi (Dosen dan Mahasiswa). Tidak ada peran administrator web pada source code.

## 2. Tujuan dan Ruang Lingkup

### 2.1 Tujuan

1. Membuktikan bahwa perilaku HTTP, otorisasi, validasi, aturan waktu, pengumpulan, penilaian, dan privasi data sesuai kebutuhan dokumen 01 dan rancangan dokumen 02.
2. Memastikan setiap F memiliki bukti uji, setiap BR memiliki minimal satu test negatif, dan setiap peran memiliki batas akses yang teruji.
3. Mendokumentasikan lingkungan, data uji, hasil aktual, cacat, dan batasan secara jujur.

### 2.2 Lingkup

| Diuji | Tidak diuji / di luar lingkup |
| --- | --- |
| Halaman publik, login, registrasi, logout, ganti password paksa | Beban tinggi, uji penetrasi eksternal, dan audit malware |
| Manajemen kelas, akun mahasiswa, reset password, pembuatan dosen Artisan | Integrasi email, SSO, SIAKAD, atau pembayaran |
| Sesi ujian, mode proyektor, rotasi kode, perpanjangan, penutupan | Aplikasi mobile native dan API publik terpisah |
| Monitoring, kehadiran, verifikasi, extra time | Notifikasi real-time di luar polling 12 detik |
| Mulai ujian, timer server, pengumpulan tautan dan ZIP privat | Pemindaian antivirus dan object storage |
| Penilaian rubrik, publikasi nilai, daftar nilai, privasi catatan dosen | Backup otomatis dan pemulihan bencana |
| Export Excel, audit log, halaman error, header keamanan | Uji aksesibilitas screen reader menyeluruh |
| Responsif 375/768/1280 px dan tampilan visual | Pengujian browser lama (IE/Safari lama) dan dua perangkat fisik berbeda jaringan |

## 3. Lingkungan Pengujian

| Aspek | Nilai |
| --- | --- |
| PHP | 8.4.29 (CLI, NTS Visual C++ 2022 x64) |
| Laravel | 13.48.0 |
| PHPUnit | 12.5.50 |
| Basis data test | SQLite in-memory (`phpunit.xml`) |
| Basis data aplikasi lokal | MariaDB 10.4.32 (Herd) |
| OS | Microsoft Windows NT 10.0.26300.0 |
| Node.js / npm | v26.12.1 / 11.20.0 |
| Browser pengujian | Microsoft Edge (Chromium) headless melalui Playwright |
| Tanggal | 22 Desember 2026 |
| Branch / commit | `master` / `15eee23` (perubahan tahap 01–07 belum di-commit) |
| URL lokal | `http://ruangcoding.test` |
| URL web | <https://ruang-coding.infinityfreeapp.com/> |

## 4. Data Uji

### 4.1 Akun Demo

| Aktor | Kredensial | Nama / kelas | Keterangan |
| --- | --- | --- | --- |
| Pengunjung Publik | Tidak perlu akun | — | Beranda, login, registrasi |
| Dosen | `dosen@ruangngoding.test` / `dosen12345` | Dr. Hendra Wijaya | Dibuat `DemoLocalSeeder`; hanya untuk lokal/pengujian |
| Mahasiswa | NPM `24105111001` / `mahasiswa123` | Mahasiswa Demo, kelas 5.2 | Dibuat `DemoLocalSeeder` |
| Operator teknis | — | — | `php artisan app:make-dosen <email> "<nama>"` |

Data lokal pendukung saat pengujian browser tanggal 22 Desember 2026:

| Data | Nilai |
| --- | --- |
| Kelas 5.2 (Pemrograman Web Lanjut) | Kode Kelas `KLS-FBMSUZ` |
| Kelas 5.3 (RPL II) | Kode Kelas `KLS-X26RNJ` |
| Sesi ujian aktif kelas 5.2 | ID 3, kode `UAS-7K9MNP`, durasi 90 menit |
| Sesi tertutup kelas 5.3 | ID 2, kode `UAS-LELFPK` |
| Kiriman uji E2E | Judul "Biodata Interaktif", ZIP `proyek-demo.zip`, total nilai 86.75 |

Kode kelas dan kode ujian dibuat acak sehingga dapat berbeda bila database di-seed ulang atau sesi baru dibuka.

### 4.2 Isolasi Data

- Seluruh feature test memakai `RefreshDatabase` dengan koneksi SQLite `:memory:` sesuai `phpunit.xml`, sehingga tidak menyentuh MariaDB lokal.
- Setiap test membuat datanya sendiri melalui model (`User`, `Kelas`, `ExamSession`, `ExamAttempt`, `Submission`, `Grade`) dan `forceFill` untuk kolom `role` yang sengaja tidak mass-assignable. Belum ada factory state khusus domain.
- Test yang memakai file memakai `Storage::fake('local')` dan `UploadedFile::fake()` sehingga tidak menulis ke `storage/app` nyata.
- Pengujian browser E2E memakai MariaDB lokal dan data demo; database lokal direset sebagian sebelum penangkapan screenshot (attempt mahasiswa demo dihapus, publikasi kelas 5.2 ditarik) lalu dijalankan ulang secara utuh.

## 5. Strategi dan Metode

| Metode | Pelaksanaan | Bukti |
| --- | --- | --- |
| Test otomatis | PHPUnit feature test per modul, assertion HTTP dan database, `RefreshDatabase`, tanpa network/sleep | 66 test, 239 assertion, bagian 6 |
| Black-box | Skenario HTTP/UI per modul dengan langkah, hasil diharapkan, dan hasil aktual; digabung dengan bukti test dan browser | 40 skenario, bagian 8 |
| UAT | Alur end-to-end per aktor menggunakan browser headless dan test HTTP | 14 skenario, bagian 9 |
| Keamanan | Pemeriksaan otorisasi, IDOR, mass assignment, upload, sesi, header, dan kebijakan framework | Checklist bagian 7.4 dan tabel 7.3 |
| Regresi | `php artisan test --compact`, `vendor/bin/pint`, `npm run build`, pemeriksaan console browser dan overflow | Bagian 6 dan 12.3 |

## 6. Hasil Pengujian Otomatis

### 6.1 Ringkasan

| Metrik | Hasil |
| --- | ---: |
| Total test | 66 |
| Lulus | 66 |
| Gagal | 0 |
| Dilewati | 0 |
| Assertion | 239 |
| Durasi | 7.501 ms |
| Perintah | `php artisan test --compact` |
| Status | **Lulus** |

Output ringkas runner:

```json
{"tool":"phpunit","result":"passed","tests":66,"passed":66,"assertions":239,"duration_ms":7501}
```

Pemeriksaan pendukung:

- `vendor/bin/pint --dirty --format agent` → `passed` (tidak ada pelanggaran gaya pada perubahan).
- `npm run build` → aset Vite berhasil dibangun; screenshot diambil dari halaman yang berjalan normal.
- Pemeriksaan console browser: 0 error JavaScript/halaman pada 23 sesi tangkapan layar; 2 catatan console berupa status HTTP 403 dan 404 memang disengaja untuk screenshot halaman error.
- Pemeriksaan overflow: 27 kombinasi halaman × lebar (375, 768, 1280 px) → 0 overflow horizontal.

### 6.2 Sebaran Test per Kelas

| Kelas test | Jumlah | Cakupan |
| --- | ---: | --- |
| `Tests\Feature\PublicPagesTest` | 7 | Beranda, login/register guest, redirect guest, redirect pengguna terautentikasi, 404, 403, view 500 |
| `Tests\Feature\AuthTest` | 6 | Registrasi + role diabaikan, NPM unik, kode kelas/password salah, login NPM + regenerasi sesi, rate limit login, logout |
| `Tests\Feature\DosenTest` | 7 | Dasbor hanya kelas sendiri, buat kelas + kode otomatis, kelas dosen lain 403, mahasiswa ke area dosen 403, buka sesi + kode acak, monitoring/proyektor, perhitungan nilai server |
| `Tests\Feature\ManagementTest` | 9 | Ubah kelas tanpa ganti kode, larangan dosen lain, hapus kelas, validasi form kelas, reset password + audit, larangan lintas kelas/dosen, hapus akun + audit, `app:make-dosen` |
| `Tests\Feature\MonitoringTest` | 8 | Sesi open ganda ditolak, perpanjangan, rotasi + audit, tutup sesi, kehadiran/verifikasi, extra time kelas, polling status, larangan dosen lain |
| `Tests\Feature\MahasiswaTest` | 13 | Mulai dengan kode benar/salah, waktu habis, extra time sebelum mulai, terlambat, pengumpulan ditolak setelah habis, verifikasi tidak ubah status, privasi catatan, IDOR ZIP, polling, pengumpulan + ZIP privat, ZIP >10 MB, URL/ZIP tidak aman |
| `Tests\Feature\GradingTest` | 8 | Form nilai hanya pemilik, validasi 0–100, total server + update, toggle publikasi, halaman terkunci, nilai pribadi + teman tanpa catatan privat, export `.xlsx`, unduh ZIP pemilik/dosen vs mahasiswa lain |
| `Tests\Feature\SecurityTest` | 6 | Dosen lain monitoring/export 403, mahasiswa kelas lain 403, mahasiswa menulis nilai 403, paksa ganti password, header keamanan, ganti password sementara |
| `Tests\Feature\ExampleTest` | 1 | Smoke test `GET /` merespons 200 |
| `Tests\Unit\ExampleTest` | 1 | Smoke test unit bawaan Laravel |
| **Total** | **66** | |

### 6.3 Test Baru pada Tahap Ini

| Kategori | Jumlah | Rincian |
| --- | ---: | --- |
| Kelas feature baru | 32 | `PublicPagesTest` (7), `MonitoringTest` (8), `GradingTest` (8), `ManagementTest` (9) |
| Tambahan pada kelas lama | 8 | `AuthTest` +2 (logout, validasi kode kelas/password), `DosenTest` +1 (dasbor kepemilikan), `MahasiswaTest` +4 (kode ujian salah, pengumpulan + ZIP privat, ZIP >10 MB, URL/ZIP tidak aman), `SecurityTest` +1 (ganti password sementara) |
| **Total test baru** | **40** | Baseline 26 test → 66 test |

## 7. Matriks Keterlacakan Kebutuhan

### 7.1 Kebutuhan Fungsional

| F | Deskripsi singkat | Kelas test | Nama test | Status |
| --- | --- | --- | --- | --- |
| F-01 | Beranda publik | `PublicPagesTest` | `test_beranda_publik_tampil_dengan_informasi_ujian` | Lulus |
| F-02 | Registrasi mahasiswa dengan Kode Kelas | `AuthTest` | `test_register_creates_mahasiswa_and_ignores_role_input`, `test_npm_unique_divalidasi`, `test_register_menolak_kode_kelas_salah_dan_password_tidak_cocok` | Lulus |
| F-03 | Login NPM/email | `AuthTest` | `test_login_dengan_npm_dan_session_regenerasi`, `test_login_rate_limited` | Lulus |
| F-04 | Logout | `AuthTest` | `test_logout_menginvalidasi_sesi_dan_mengarahkan_ke_login` | Lulus |
| F-05 | Wajib ganti password sementara | `SecurityTest` | `test_password_sementara_memaksa_ganti_password`, `test_password_sementara_dapat_diganti_dengan_password_saat_ini_yang_benar` | Lulus |
| F-06 | Pembatasan akses berbasis peran | `DosenTest`, `SecurityTest` | `test_mahasiswa_tidak_bisa_masuk_halaman_dosen`, `test_dosen_tidak_bisa_monitoring_kelas_dosen_lain`, `test_mahasiswa_tidak_bisa_melihat_sesi_kelas_lain` | Lulus |
| F-07 | Dasbor kelas dosen | `DosenTest` | `test_dashboard_dosen_hanya_menampilkan_kelas_miliknya` | Lulus |
| F-08 | Buat kelas | `DosenTest` | `test_dosen_buat_kelas_dan_kode_otomatis` | Lulus |
| F-09 | Detail kelas | `DosenTest` | `test_halaman_monitoring_dan_proyektor_tampil_untuk_dosen_pemilik`, `test_dosen_lain_tidak_bisa_melihat_kelas` | Lulus |
| F-10 | Ubah kelas | `ManagementTest` | `test_dosen_mengubah_nama_dan_mata_kuliah_tanpa_mengubah_kode_kelas` | Lulus |
| F-11 | Hapus kelas | `ManagementTest` | `test_dosen_menghapus_kelas_miliknya`, `test_dosen_tidak_dapat_mengubah_menghapus_atau_memublikasikan_kelas_dosen_lain` | Lulus |
| F-12 | Reset password mahasiswa | `ManagementTest` | `test_reset_password_mahasiswa_menghasilkan_password_acak_dan_wajib_ganti`, `test_dosen_tidak_dapat_mereset_atau_menghapus_mahasiswa_kelas_lain` | Lulus |
| F-13 | Hapus akun mahasiswa | `ManagementTest` | `test_dosen_menghapus_akun_mahasiswa_di_kelasnya_dan_mencatat_audit`, `test_dosen_tidak_dapat_menghapus_akun_dosen_lain` | Lulus |
| F-14 | Buka sesi ujian | `DosenTest`, `MonitoringTest` | `test_buka_sesi_membuat_kode_ujian_acak`, `test_sesi_open_ganda_pada_kelas_yang_sama_ditolak` | Lulus |
| F-15 | Mode proyektor | `DosenTest` | `test_halaman_monitoring_dan_proyektor_tampil_untuk_dosen_pemilik` | Lulus |
| F-16 | Rotasi, perpanjangan, penutupan sesi | `MonitoringTest` | `test_rotasi_kode_ujian_mengganti_kode_dan_mencatat_audit`, `test_perpanjang_durasi_sesi_menambah_menit_dan_ends_at`, `test_tutup_sesi_mengubah_status_menjadi_closed` | Lulus |
| F-17 | Pemantauan ujian | `MonitoringTest`, `DosenTest` | `test_polling_status_sesi_menampilkan_jumlah_mulai_kirim_dan_nilai`, `test_halaman_monitoring_dan_proyektor_tampil_untuk_dosen_pemilik`, `test_dosen_tidak_bisa_monitoring_kelas_dosen_lain` | Lulus |
| F-18 | Mulai ujian dengan kode | `MahasiswaTest` | `test_mahasiswa_mulai_dengan_kode_benar`, `test_kode_ujian_salah_ditolak`, `test_tidak_bisa_mulai_setelah_waktu_habis`, `test_terlambat_tetap_bisa_mulai_dan_ditandai_terlambat` | Lulus |
| F-19 | Lobby dan timer server | `MahasiswaTest` | `test_status_polling_tampilkan_sisa_waktu_server`, `test_pengumpulan_ditolak_setelah_waktu_habis` | Lulus |
| F-20 | Kelola kehadiran | `MonitoringTest`, `MahasiswaTest` | `test_dosen_mengubah_kehadiran_dan_verifikasi_tidak_mengubah_status`, `test_verifikasi_tidak_mengubah_status_kehadiran` | Lulus |
| F-21 | Tambah extra time | `MahasiswaTest`, `MonitoringTest` | `test_extra_time_sebelum_mulai_tidak_hilang`, `test_tambah_extra_time_untuk_seluruh_kelas_termasuk_belum_mulai` | Lulus |
| F-22 | Kirim/perbarui tautan karya | `MahasiswaTest` | `test_pengumpulan_berhasil_dan_zip_disimpan_privat_dengan_nama_acak`, `test_pengumpulan_ditolak_setelah_waktu_habis`, `test_zip_bukan_archive_dan_url_tidak_aman_ditolak` | Lulus |
| F-23 | Unggah ZIP opsional privat | `MahasiswaTest` | `test_pengumpulan_berhasil_dan_zip_disimpan_privat_dengan_nama_acak`, `test_zip_bukan_archive_dan_url_tidak_aman_ditolak`, `test_zip_lebih_dari_sepuluh_mb_ditolak` | Lulus |
| F-24 | Unduh ZIP privat | `GradingTest`, `MahasiswaTest` | `test_zip_dapat_diunduh_pemilik_dan_dosen_kelas_tetapi_bukan_mahasiswa_lain`, `test_idor_zip_mahasiswa_lain_ditolak` | Lulus |
| F-25 | Form penilaian rubrik | `GradingTest` | `test_form_penilaian_hanya_dapat_dibuka_dosen_pemilik` | Lulus |
| F-26 | Simpan/perbarui nilai | `GradingTest`, `DosenTest` | `test_validasi_komponen_nilai_wajib_dan_rentang_nol_sampai_seratus`, `test_nilai_dihitung_server_dan_update_menimpa_nilai_lama`, `test_penilaian_dihitung_server_dan_catatan_privat_tidak_keluar` | Lulus |
| F-27 | Publikasi nilai kelas | `GradingTest` | `test_publikasi_nilai_kelas_dapat_dinyalakan_dan_ditarik`, `test_mahasiswa_melihat_halaman_terkunci_sebelum_nilai_dipublikasikan` | Lulus |
| F-28 | Lihat nilai mahasiswa | `GradingTest`, `MahasiswaTest` | `test_mahasiswa_melihat_nilai_pribadi_dan_daftar_kelas_tanpa_catatan_privat`, `test_mahasiswa_tidak_bisa_melihat_catatan_privat_dosen` | Lulus |
| F-29 | Export rekap Excel | `GradingTest`, `SecurityTest` | `test_export_excel_dapat_diunduh_dosen_pemilik`, `test_dosen_tidak_bisa_monitoring_kelas_dosen_lain` (export 403) | Lulus |
| F-30 | Audit log tindakan penting | `MonitoringTest`, `ManagementTest` | `test_rotasi_kode_ujian_mengganti_kode_dan_mencatat_audit`, `test_tutup_sesi_mengubah_status_menjadi_closed`, `test_reset_password_mahasiswa_menghasilkan_password_acak_dan_wajib_ganti`, `test_dosen_menghapus_akun_mahasiswa_di_kelasnya_dan_mencatat_audit` | Lulus |
| F-31 | Halaman error konsisten | `PublicPagesTest` | `test_halaman_403_memiliki_tampilan_konsisten`, `test_halaman_tidak_dikenal_menampilkan_404`, `test_halaman_error_500_memiliki_tampilan_konsisten` | Lulus |
| F-32 | Buat akun dosen via Artisan | `ManagementTest` | `test_akun_dosen_hanya_dapat_dibuat_lewat_perintah_artisan` | Lulus |

Catatan: F-01, F-09, F-15, F-17, F-19, F-25, F-27, F-28, dan F-31 juga diverifikasi visual melalui screenshot asli (bagian 12.1). F-30 untuk `session.open` dan `session.extended` dicatat oleh controller dan diverifikasi melalui inspeksi kode/audit lokal; assertion test langsung tersedia untuk rotasi, penutupan, reset password, dan penghapusan akun.

### 7.2 Kebutuhan Non-Fungsional

| NF | Kategori | Bukti verifikasi | Status |
| --- | --- | --- | --- |
| NF-01 | Performa | `curl` lokal: `GET /` 200 dalam 0,51 detik dan `GET /login` 200 dalam 0,26 detik; relasi dimuat eager; polling status 12 detik | Lulus (lokal, tanpa uji beban) |
| NF-02 | Keamanan autentikasi | `AuthTest` (hash password, regenerasi sesi, rate limit 5×/menit), `SecurityTest` (header, ganti password); sesi diinvalidasi saat logout | Lulus |
| NF-03 | Otorisasi & privasi | `DosenTest`, `SecurityTest`, `GradingTest`, `MahasiswaTest` memuat 403 lintas peran/IDOR dan `assertDontSee('RAHASIA_DOSEN')` | Lulus |
| NF-04 | Validasi & upload | `AuthTest`, `ManagementTest`, `MahasiswaTest` (URL `javascript:`, file non-ZIP, ZIP >10 MB, nama acak, disk privat) | Lulus |
| NF-05 | Header keamanan | `SecurityTest::test_header_keamanan_terpasang`; pemeriksaan browser: CSP bersih tanpa sumber IPv6 tidak valid | Lulus |
| NF-06 | Usability | Browser E2E login → mulai → kirim → nilai; flash sukses tampil; konfirmasi hapus/logout; pesan error Bahasa Indonesia | Lulus |
| NF-07 | Kompatibilitas & responsif | 27 kombinasi halaman × lebar (375/768/1280 px) tanpa overflow horizontal; screenshot desktop 1440×900 dan mobile 390×844 | Lulus (Edge/Chromium) |
| NF-08 | Reliabilitas & konsistensi | Unique index NPM dan attempt; transaksi DB pada mulai/pengumpulan; `DemoLocalSeeder` menolak production | Lulus (guard seeder via inspeksi kode) |
| NF-09 | Maintainability & testability | 66 test lulus, Pint bersih, `npm run build` sukses, named route, Form Request/Policy/Service terpisah | Lulus |
| NF-10 | Aksesibilitas & lokalisasi | `lang="id"`, locale `id`, zona `Asia/Jakarta`, pesan validasi Indonesia, skip link, `:focus-visible`, kontras tema | Lulus (audit screen reader belum dilakukan) |

### 7.3 Aturan Bisnis

| BR | Aturan | Test negatif / bukti | Status |
| --- | --- | --- | --- |
| BR-01 | Satu NPM satu akun | `AuthTest::test_npm_unique_divalidasi` (error `npm`, count tetap 1) | Lulus |
| BR-02 | Registrasi selalu `mahasiswa`; dosen lewat Artisan | `AuthTest::test_register_creates_mahasiswa_and_ignores_role_input` (kirim `role=dosen`), `ManagementTest::test_akun_dosen_hanya_dapat_dibuat_lewat_perintah_artisan` | Lulus |
| BR-03 | Kode Kelas harus valid, acak, unik | `AuthTest::test_register_menolak_kode_kelas_salah_dan_password_tidak_cocok`, `DosenTest::test_dosen_buat_kelas_dan_kode_otomatis` | Lulus |
| BR-04 | Kode Kelas tidak berubah saat kelas diubah | `ManagementTest::test_dosen_mengubah_nama_dan_mata_kuliah_tanpa_mengubah_kode_kelas` | Lulus |
| BR-05 | Satu kelas hanya satu sesi open | `MonitoringTest::test_sesi_open_ganda_pada_kelas_yang_sama_ditolak` | Lulus |
| BR-06 | Kode ujian cocok, acak, lama tidak berlaku setelah rotasi | `MahasiswaTest::test_kode_ujian_salah_ditolak`, `MonitoringTest::test_rotasi_kode_ujian_mengganti_kode_dan_mencatat_audit` | Lulus |
| BR-07 | Semua batas waktu di server; mulai/kirim ditolak saat habis | `MahasiswaTest::test_tidak_bisa_mulai_setelah_waktu_habis`, `test_pengumpulan_ditolak_setelah_waktu_habis` | Lulus |
| BR-08 | Terlambat >10 menit ditandai `terlambat` dan tetap dapat sisa waktu | `MahasiswaTest::test_terlambat_tetap_bisa_mulai_dan_ditandai_terlambat` | Lulus |
| BR-09 | Extra time per mahasiswa/kelas, termasuk sebelum mulai, tidak hilang | `MahasiswaTest::test_extra_time_sebelum_mulai_tidak_hilang`, `MonitoringTest::test_tambah_extra_time_untuk_seluruh_kelas_termasuk_belum_mulai` | Lulus |
| BR-10 | Verifikasi tidak mengubah status kehadiran | `MonitoringTest::test_dosen_mengubah_kehadiran_dan_verifikasi_tidak_mengubah_status`, `MahasiswaTest::test_verifikasi_tidak_mengubah_status_kehadiran` | Lulus |
| BR-11 | Dosen hanya data miliknya; mahasiswa hanya kelasnya; ZIP hanya pemilik/dosen kelas | `ManagementTest::test_dosen_tidak_dapat_mengubah_menghapus_atau_memublikasikan_kelas_dosen_lain`, `SecurityTest::test_mahasiswa_tidak_bisa_melihat_sesi_kelas_lain`, `GradingTest::test_zip_dapat_diunduh_pemilik_dan_dosen_kelas_tetapi_bukan_mahasiswa_lain`, `MahasiswaTest::test_idor_zip_mahasiswa_lain_ditolak` | Lulus |
| BR-12 | Pengumpulan hanya saat open dan tersisa; URL http/https; ZIP `.zip` maks 10 MB privat | `MahasiswaTest::test_pengumpulan_ditolak_setelah_waktu_habis`, `test_zip_bukan_archive_dan_url_tidak_aman_ditolak`, `test_zip_lebih_dari_sepuluh_mb_ditolak` | Lulus |
| BR-13 | Nilai dihitung server 45/20/20/15; satu nilai per attempt, dapat diperbarui | `GradingTest::test_validasi_komponen_nilai_wajib_dan_rentang_nol_sampai_seratus`, `test_nilai_dihitung_server_dan_update_menimpa_nilai_lama` | Lulus |
| BR-14 | Nilai terkunci sebelum publikasi; `dosen_note` privat | `GradingTest::test_mahasiswa_melihat_halaman_terkunci_sebelum_nilai_dipublikasikan`, `test_mahasiswa_melihat_nilai_pribadi_dan_daftar_kelas_tanpa_catatan_privat`, `MahasiswaTest::test_mahasiswa_tidak_bisa_melihat_catatan_privat_dosen` | Lulus |
| BR-15 | Reset password acak wajib ganti; hapus berdampak dan tercatat; dosen tidak dapat hapus sesama dosen | `SecurityTest::test_password_sementara_memaksa_ganti_password`, `ManagementTest::test_dosen_menghapus_akun_mahasiswa_di_kelasnya_dan_mencatat_audit`, `test_dosen_tidak_dapat_menghapus_akun_dosen_lain` | Lulus |

### 7.4 Checklist Keamanan

| No | Pemeriksaan | Bukti | Status |
| ---: | --- | --- | --- |
| 1 | Akses tanpa login ke area terproteksi diarahkan ke login | `PublicPagesTest::test_guest_diarahkan_ke_login_dari_area_terproteksi` | Lulus |
| 2 | Akses lintas peran → 403 | `DosenTest`, `SecurityTest`, screenshot `20-error-403.png` | Lulus |
| 3 | IDOR: pengguna A mengubah/mengunduh data pengguna B → 403 | `SecurityTest`, `ManagementTest`, `GradingTest`, `MahasiswaTest` | Lulus |
| 4 | Mass assignment: `role` dari request tidak mengubah peran | `AuthTest::test_register_creates_mahasiswa_and_ignores_role_input`; `role` bukan `$fillable` | Lulus |
| 5 | CSRF: form tanpa token ditolak | Middleware `web` Laravel aktif dan seluruh form memuat `@csrf`; belum ada test negatif khusus tanpa token | Sesuai (inspeksi) |
| 6 | XSS: input pengguna di-escape | Seluruh output memakai `{{ }}`; URL dibatasi `http`/`https`; `rel="noopener noreferrer"`; belum ada test payload XSS khusus | Sesuai (inspeksi) |
| 7 | SQL injection: input aneh tidak merusak query | Query memakai Eloquent/query builder dan binding; tidak ada SQL mentah dari input pengguna | Sesuai (inspeksi) |
| 8 | Password tersimpan sebagai hash | `AuthTest::test_register_creates_mahasiswa_and_ignores_role_input` (`Hash::check` benar, nilai tersimpan ≠ plaintext) | Lulus |
| 9 | Login gagal tidak membocorkan akun terdaftar | Pesan umum "Kredensial tidak valid." untuk identifier tidak dikenal maupun password salah; screenshot `04-login-gagal.png` | Lulus |
| 10 | Upload file berbahaya ditolak | `MahasiswaTest::test_zip_bukan_archive_dan_url_tidak_aman_ditolak`, `test_zip_lebih_dari_sepuluh_mb_ditolak` | Lulus |
| 11 | Eskalasi peran tidak mungkin dari registrasi/profil | `AuthTest` (role diabaikan); tidak ada form/route ubah peran | Lulus |
| 12 | `APP_DEBUG=false` di produksi | `.env.example` memakai `APP_DEBUG=false`; panduan deployment tahap 06 menegaskan nilai produksi | Siap (deploy InfinityFree; smoke test produksi belum dicatat ulang) |

## 8. Skenario Black-Box

Semua skenario di bawah dijalankan melalui feature test HTTP dan/atau browser headless pada lingkungan lokal. Status `Lulus` berarti hasil aktual sesuai harapan berdasarkan test/browser yang benar-benar dijalankan.

| ID | Modul | Prasyarat | Langkah | Hasil diharapkan | Hasil aktual | Status |
| --- | --- | --- | --- | --- | --- | --- |
| BB-01 | Publik | Guest | Buka `/` | 200, teks RUANG NGODING, EMPAT ASPEK, Masuk ke Portal | Sesuai; `PublicPagesTest`, screenshot 01 | Lulus |
| BB-02 | Publik | Guest | Buka `/login` dan `/register` | Kedua halaman 200 dengan form | Sesuai; `PublicPagesTest`, screenshot 02–03 | Lulus |
| BB-03 | Akses | Guest | Buka `/dosen`, `/mahasiswa`, `/dashboard` | Dialihkan ke `/login` | Sesuai; `PublicPagesTest` | Lulus |
| BB-04 | Auth | Guest | Login dengan password salah | Pesan umum "Kredensial tidak valid." tanpa bocor akun | Sesuai; browser screenshot 04 | Lulus |
| BB-05 | Auth | Akun dosen/mahasiswa demo | Login kredensial benar | Sesi diregenerasi, diarahkan ke dasbor peran | Sesuai; `AuthTest`, browser | Lulus |
| BB-06 | Auth | Guest | 6 percobaan login salah berturut-turut | Percobaan berikutnya dibatasi, error identifier | Sesuai; `AuthTest::test_login_rate_limited` | Lulus |
| BB-07 | Registrasi | Kode Kelas valid | Daftar dengan `role=dosen` disisipkan | Akun dibuat `role=mahasiswa`, password ter-hash, redirect dashboard | Sesuai; `AuthTest` | Lulus |
| BB-08 | Registrasi | NPM sudah terdaftar | Daftar dengan NPM sama | Error `npm`, data lama tidak berubah | Sesuai; `AuthTest::test_npm_unique_divalidasi` | Lulus |
| BB-09 | Registrasi | Guest | Daftar dengan Kode Kelas salah dan konfirmasi password berbeda | Error `class_code` dan `password`, akun tidak dibuat | Sesuai; `AuthTest` | Lulus |
| BB-10 | Auth | Mahasiswa login | Kirim `POST /logout` | Sesi diinvalidasi, redirect `/login`, area terproteksi menolak | Sesuai; `AuthTest` | Lulus |
| BB-11 | Auth | Mahasiswa dengan password sementara | Akses area mahasiswa lalu ganti password dengan password salah/benar | Wajib diarahkan ke ganti password; password salah ditolak; password benar membuka akses | Sesuai; `SecurityTest` | Lulus |
| BB-12 | Otorisasi | Mahasiswa login | Buka `/dosen` | 403 dengan teks "AKSES DITOLAK" | Sesuai; `PublicPagesTest`, screenshot 20 | Lulus |
| BB-13 | Error | Guest | Buka URL tidak dikenal; render view 500 | 404 "TIDAK DITEMUKAN"; view 500 memuat "GANGGUAN SERVER" | Sesuai; `PublicPagesTest`, screenshot 21 | Lulus |
| BB-14 | Kelas | Dua dosen dengan kelas berbeda | Dosen A buka dasbor | Hanya kelas miliknya tampil; kelas dosen B tidak tampil | Sesuai; `DosenTest`, screenshot 05 | Lulus |
| BB-15 | Kelas | Dosen login | Buat kelas nama "5.3" dan mata kuliah valid | Tersimpan, `dosen_id` benar, kode `KLS-XXXXXX` unik | Sesuai; `DosenTest`, screenshot 06 | Lulus |
| BB-16 | Kelas | Dosen login | Submit form kosong | Error validasi `name` dan `subject` | Sesuai; `ManagementTest` | Lulus |
| BB-17 | Kelas | Kelas milik dosen | Ubah nama dan mata kuliah | Tersimpan; `class_code` tidak berubah | Sesuai; `ManagementTest` | Lulus |
| BB-18 | Kelas | Dosen lain | Ubah, hapus, dan publikasikan kelas dosen A | Semua 403; data kelas tetap | Sesuai; `ManagementTest` | Lulus |
| BB-19 | Kelas | Dosen pemilik | Hapus kelas | Redirect dasbor, kelas hilang dari DB | Sesuai; `ManagementTest` | Lulus |
| BB-20 | Akun | Mahasiswa di kelas dosen | Reset password mahasiswa | Password berubah acak, `must_change_password=true`, audit tercatat | Sesuai; `ManagementTest`, `SecurityTest` | Lulus |
| BB-21 | Akun | Dosen lain / kelas lain | Reset/hapus mahasiswa kelas lain atau hapus sesama dosen | 403, data tetap | Sesuai; `ManagementTest` | Lulus |
| BB-22 | Akun | Mahasiswa di kelas dosen | Hapus akun mahasiswa | Redirect, akun hilang, audit `account.deleted` tercatat | Sesuai; `ManagementTest` | Lulus |
| BB-23 | Akun | Operator | Jalankan `php artisan app:make-dosen` dengan email/nama valid | Akun `role=dosen` dibuat; tidak ada rute publik pembuatan dosen | Sesuai; `ManagementTest` | Lulus |
| BB-24 | Sesi | Dosen pemilik kelas | Buka sesi durasi 90 menit | Sesi open, kode `UAS-XXXXXX`, `ends_at` terisi, timer > 0 | Sesuai; `DosenTest`, screenshot 08 | Lulus |
| BB-25 | Sesi | Masih ada sesi open | Buka sesi baru di kelas sama | Error `session`, jumlah sesi open tetap 1 | Sesuai; `MonitoringTest` | Lulus |
| BB-26 | Sesi | Sesi open | Rotasi kode ujian | Kode berubah format `UAS-XXXXXX`, audit `session.code_rotated` | Sesuai; `MonitoringTest` | Lulus |
| BB-27 | Sesi | Sesi open | Tambah 15 menit | `duration_minutes` dan `ends_at` bertambah 15 menit | Sesuai; `MonitoringTest` | Lulus |
| BB-28 | Sesi | Sesi open | Tutup sesi | Status `closed`, redirect detail kelas, audit `session.closed` | Sesuai; `MonitoringTest` | Lulus |
| BB-29 | Sesi | Dosen lain | Akses monitoring, proyektor, export, extend, close, status | Semua 403 | Sesuai; `SecurityTest`, `MonitoringTest` | Lulus |
| BB-30 | Monitoring | Dosen pemilik + attempt | Buka monitoring dan proyektor; polling status | 200, data mahasiswa/kode tampil; JSON counts dan `Cache-Control: no-store` | Sesuai; `DosenTest`, `MonitoringTest`, screenshot 08/13 | Lulus |
| BB-31 | Kehadiran | Attempt ada | Ubah status ke `izin_sakit`, lalu verifikasi | Status berubah; verifikasi hanya mengisi `attendance_verified_at` | Sesuai; `MonitoringTest`, `MahasiswaTest` | Lulus |
| BB-32 | Extra time | Attempt belum mulai dan sudah mulai | Tambah extra per attempt dan seluruh kelas | `extra_minutes` bertambah, tidak hilang saat mulai | Sesuai; `MahasiswaTest`, `MonitoringTest` | Lulus |
| BB-33 | Ujian | Sesi open + mahasiswa kelas | Mulai dengan kode benar; ulangi dengan kode salah | Kode benar membuat attempt `hadir`; kode salah 422 tanpa attempt | Sesuai; `MahasiswaTest`, screenshot 09–10 | Lulus |
| BB-34 | Ujian | Sesi waktu habis / sudah lewat 10 menit | Mulai setelah habis; mulai terlambat | Habis 422; terlambat tetap mulai dengan status `terlambat` | Sesuai; `MahasiswaTest` | Lulus |
| BB-35 | Ujian | Mahasiswa login | Polling endpoint status ujian | JSON status open, `remaining_seconds`, `started`/`submitted` | Sesuai; `MahasiswaTest` | Lulus |
| BB-36 | Pengumpulan | Attempt aktif | Kirim judul, URL http/https, ZIP valid | Tersimpan; ZIP di `submissions/zip/` nama acak; banner berhasil | Sesuai; `MahasiswaTest`, screenshot 11 | Lulus |
| BB-37 | Pengumpulan | Waktu habis / input tidak aman | Kirim setelah habis; URL `javascript:`; file non-ZIP; ZIP >10 MB | Semua ditolak; tidak ada data/file tersimpan | Sesuai; `MahasiswaTest` | Lulus |
| BB-38 | ZIP | Submission ber-ZIP | Unduh sebagai pemilik, dosen kelas, mahasiswa lain | Pemilik/dosen 200; mahasiswa lain 403 | Sesuai; `GradingTest`, `MahasiswaTest` | Lulus |
| BB-39 | Penilaian | Attempt mahasiswa | Buka form sebagai dosen lain; input 101; input lengkap 90/88/92/85 lalu perbarui | Dosen lain 403; 101 ditolak; total server 89.25; update menimpa satu nilai | Sesuai; `GradingTest`, `DosenTest`, screenshot 14–15 | Lulus |
| BB-40 | Nilai | Kelas belum/sudah dipublikasikan | Mahasiswa buka nilai sebelum dan sesudah publikasi; dosen tarik publikasi; export | Terkunci lalu tampil nilai pribadi + teman tanpa `dosen_note`; toggle berfungsi; export `.xlsx` 200 untuk pemilik | Sesuai; `GradingTest`, `MahasiswaTest`, screenshot 12, 17, 19 | Lulus |

## 9. Skenario UAT

| ID | Peran | Skenario | Hasil yang diharapkan | Status |
| --- | --- | --- | --- | --- |
| UAT-01 | Pengunjung Publik | Membuka beranda, login, dan halaman registrasi | Ketiga halaman tampil dengan navigasi jelas dan tanpa error console | Lulus |
| UAT-02 | Pengunjung Publik | Mendaftar mahasiswa memakai Kode Kelas valid lalu login | Akun masuk sebagai mahasiswa dan diarahkan ke area mahasiswa | Lulus |
| UAT-03 | Mahasiswa | Login, melihat lobby, memasukkan kode dari proyektor, menekan "Mulai Ujian Sekarang" | Timer server tampil dan status menjadi hadir | Lulus |
| UAT-04 | Mahasiswa | Mengisi "Judul Web", "Link Web Hosting", "Link Repository", mengunggah ZIP, menekan "Kumpulkan / Perbarui" | Banner "BERHASIL TERKIRIM" dan tautan ZIP tersimpan tampil | Lulus |
| UAT-05 | Mahasiswa | Membuka "Daftar Nilai" sebelum dosen memublikasikan | Halaman terkunci "Nilai belum dipublikasikan oleh dosen." tampil | Lulus |
| UAT-06 | Dosen | Login, membuka dasbor, membuat kelas baru | Kelas baru tampil di dasbor dengan Kode Kelas otomatis | Lulus |
| UAT-07 | Dosen | Membuka ujian, membuka mode proyektor, mengganti kode, menambah 15 menit, menutup ujian | Kode dan timer tampil; aksi tercatat; sesi tertutup | Lulus |
| UAT-08 | Dosen | Membuka "Pantau Ujian", mengubah kehadiran, verifikasi, memberi extra time | Perubahan tersimpan dan tampil di tabel monitoring | Lulus |
| UAT-09 | Dosen | Membuka form penilaian, mengisi 88/82/90/85 dan komentar, menekan "Simpan Nilai" | Preview dan total tersimpan 86.75; monitoring menampilkan nilai dan status sudah dinilai | Lulus |
| UAT-10 | Dosen | Menekan "Publikasikan Nilai Kelas", mahasiswa membuka daftar nilai | Tombol berubah menjadi "Tarik Publikasi Nilai"; mahasiswa melihat nilai pribadi dan daftar kelas | Lulus |
| UAT-11 | Dosen | Mengunduh "Export Excel (.xlsx)" dan ZIP kiriman mahasiswa | File `.xlsx` terunduh; ZIP dapat diunduh dosen; mahasiswa lain ditolak 403 | Lulus |
| UAT-12 | Dosen | Mereset password mahasiswa; mahasiswa login lalu mengganti password sementara | Password sementara ditampilkan sekali; mahasiswa wajib mengganti sebelum lanjut | Lulus |
| UAT-13 | Mahasiswa | Membuka area dosen dan URL yang tidak ada | Halaman 403 "AKSES DITOLAK" dan 404 "TIDAK DITEMUKAN" tampil konsisten | Lulus |
| UAT-14 | Operator teknis | Membuat akun dosen lewat `app:make-dosen` lalu login | Akun dosen dapat login dan tidak ada form publik pembuatan dosen | Lulus |

## 10. Catatan Cacat dan Batasan

### 10.1 Cacat yang Ditemukan dan Diperbaiki

| ID | Severity | Modul | Deskripsi | Status | Perbaikan |
| --- | --- | --- | --- | --- | --- |
| BUG-01 | Tinggi | Keamanan ZIP | Route unduhan ZIP lama (`/zip/{submission}`) berada di luar grup `auth` dan belum diuji lintas mahasiswa | Selesai | Dipindahkan ke `/mahasiswa/zip/{submission}` dalam grup `auth` dengan `SubmissionPolicy`; diuji pemilik/dosen 200 dan mahasiswa lain 403 |
| BUG-02 | Sedang | Keamanan / CSP | Header CSP lingkungan lokal memuat sumber IPv6 literal (`http://[::1]:5173` dst.) yang ditolak browser dan menimbulkan error console | Selesai | `SecurityHeaders` hanya menambahkan host `localhost` dan `127.0.0.1`; console browser bersih dan header diverifikasi |
| BUG-03 | Sedang | Error & lokalisasi | Belum ada halaman error kustom 403/404/500 dan pesan validasi/auth Bahasa Indonesia | Selesai | Ditambahkan view `errors/{403,404,500}.blade.php`, `lang/id/validation.php`, `lang/id/auth.php`, serta test tampilan error |
| BUG-04 | Rendah | Aksesibilitas | Layout belum memiliki skip link dan gaya fokus keyboard global | Selesai | Ditambahkan skip link "Lewati ke konten utama", `main#konten`, aturan `:focus-visible` di `app.css` |
| BUG-05 | Rendah | Cakupan pengujian | Belum ada test otomatis untuk halaman publik, monitoring, penilaian, manajemen kelas/akun, logout, kode ujian salah, ZIP >10 MB, dan view 500 | Selesai | Ditambahkan 32 test pada kelas baru dan 8 test pada kelas lama (total 40 test baru); suite 66 test lulus |
| BUG-06 | Rendah | Dokumentasi | README root masih memakai URL `ruangngoding.test` dan status pengujian tidak aktual | Selesai | README root diperbarui pada tahap 07 dengan URL `http://ruangcoding.test`, jumlah test, dan tautan dokumen |

Tidak ada cacat Kritis atau Tinggi yang masih terbuka.

### 10.2 Batasan Pengujian

- Halaman error 500 diuji dengan merender view `errors.500`; error server nyata tidak dipicu di browser produksi.
- CSRF, XSS, dan SQL injection diverifikasi melalui mekanisme framework dan inspeksi kode, belum melalui payload serangan khusus.
- Belum ada pengujian beban/konkurensi puluhan mahasiswa serentak atau pengujian pada dua perangkat fisik berbeda jaringan; verifikasi dilakukan dengan feature test dan browser headless.
- Uji aksesibilitas belum mencakup screen reader dan focus trap modal logout.
- Browser yang diuji baru Microsoft Edge (Chromium) headless; Firefox/Safari belum diuji.
- Nilai dan kode ujian dalam screenshot adalah data demo lokal, bukan data produksi.

## 11. Kesimpulan dan Rekomendasi

### 11.1 Kesimpulan

1. Seluruh 66 test otomatis lulus (239 assertion, 0 gagal) dan 40 skenario black-box serta 14 skenario UAT terpenuhi.
2. Seluruh 32 F, 10 NF, dan 15 BR telah ditelusuri dengan bukti uji; tidak ada cacat Kritis/Tinggi yang terbuka.
3. Alur inti lintas peran berjalan end-to-end: dosen membuka sesi dan menilai, mahasiswa mulai sesuai timer server dan mengumpulkan karya/ZIP, dosen memublikasikan nilai, mahasiswa melihat nilai tanpa catatan privat.
4. Otorisasi dan privasi data terbukti pada test negatif lintas peran, lintas kepemilikan, IDOR ZIP, dan catatan dosen.

### 11.2 Rekomendasi

1. Lakukan uji manual dua perangkat fisik sebelum ujian nyata dan siapkan prosedur cadangan bila jaringan kelas bermasalah.
2. Tambahkan pemindaian malware/ZIP dan backup otomatis bila aplikasi dipakai di luar kelas demo.
3. Tambahkan test khusus CSRF/XSS, uji Firefox/Safari, dan audit aksesibilitas keyboard/screen reader.
4. Selesaikan deployment produksi sesuai tahap 06 dan ganti password demo sebelum dipublikasikan.
5. Pertimbangkan ekstraksi komponen Blade, halaman audit log, dan pemulihan password mandiri pada iterasi berikutnya.

## 12. Lampiran

### 12.1 Bukti Tangkapan Layar

Seluruh screenshot berada di [`../03_Desain_UI_UX/Screenshot/`](../03_Desain_UI_UX/Screenshot/) dan dijelaskan di `docs/04_Pengembangan_Aplikasi/README.md`.

| Kebutuhan/skenario | Screenshot |
| --- | --- |
| F-01, BB-01 | `01-beranda.png`, `22-mobile-beranda.png` |
| F-03, BB-04/05 | `02-login.png`, `04-login-gagal.png` |
| F-02, BB-02 | `03-register.png` |
| F-07, F-08, BB-14/15 | `05-dashboard-dosen.png`, `06-buat-kelas.png` |
| F-09, F-11, BB-17–19, F-27 | `07-detail-kelas-5-2.png`, `17-detail-kelas-dipublikasikan.png`, `18-detail-kelas-5-3.png` |
| F-15, F-16, BB-24 | `08-mode-proyektor.png` |
| F-18, F-19, BB-33 | `09-lobby-ujian.png`, `10-ruang-ujian-aktif.png`, `23-mobile-ruang-ujian.png` |
| F-22, F-23, BB-36 | `11-pengumpulan-berhasil.png` |
| F-28, BB-40 | `12-nilai-terkunci.png`, `19-nilai-mahasiswa.png` |
| F-17, F-20, F-21, BB-30/31 | `13-monitoring.png`, `16-monitoring-setelah-nilai.png` |
| F-25, F-26, BB-39 | `14-form-penilaian.png`, `15-nilai-tersimpan.png` |
| F-31, BB-12/13 | `20-error-403.png`, `21-error-404.png` |

### 12.2 Berkas Test

| Berkas | Jumlah test |
| --- | ---: |
| `tests/Feature/AuthTest.php` | 6 |
| `tests/Feature/DosenTest.php` | 7 |
| `tests/Feature/GradingTest.php` | 8 |
| `tests/Feature/MahasiswaTest.php` | 13 |
| `tests/Feature/ManagementTest.php` | 9 |
| `tests/Feature/MonitoringTest.php` | 8 |
| `tests/Feature/PublicPagesTest.php` | 7 |
| `tests/Feature/SecurityTest.php` | 6 |
| `tests/Feature/ExampleTest.php` | 1 |
| `tests/Unit/ExampleTest.php` | 1 |
| **Total** | **66** |

### 12.3 Perintah Reproduksi

```powershell
# Seluruh test otomatis (SQLite in-memory)
php artisan test --compact

# Daftar test tanpa menjalankan
vendor/bin/phpunit --list-tests

# Gaya kode
vendor/bin/pint --dirty --format agent

# Build aset produksi
npm run build

# Daftar rute aplikasi (40 rute web + 3 rute framework)
php artisan route:list --except-vendor --json
php artisan route:list --json

# Verifikasi instalasi bersih pada basis data SQLite sementara (tidak menyentuh MariaDB demo)
# $env:DB_CONNECTION='sqlite'; $env:DB_DATABASE='C:\path\sementara.sqlite'
# php artisan migrate:fresh --seed --force
# php artisan db:seed --class=DemoLocalSeeder --force

# Jalankan lokal
php artisan migrate --force
php artisan db:seed --class=DemoLocalSeeder --force
```

Untuk mengulang penangkapan screenshot dan pemeriksaan browser, gunakan browser Chromium (Edge) dengan Playwright terhadap `http://ruangcoding.test` pada viewport 1440×900 dan 390×844; skrip bantu tidak disimpan di repositori karena merupakan alat verifikasi sementara.
