# Laporan Pengujian Sistem — EventRuangCoding

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventRuangCoding |
| Versi dokumen | `1.0` |
| Tanggal verifikasi | 23 Desember 2026 |
| Status | Verifikasi otomatis lokal selesai; verifikasi hosting belum dilakukan |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `routes/web.php`, `app/Models/`, `app/Services/`, `app/Policies/`, `app/Http/Controllers/`, `app/Http/Requests/`, `database/migrations/2026_12_23_000001_convert_to_event_domain.php`, `tests/Feature/`, `tests/Concerns/EventFixtures.php`, `README.md`, `AGENTS.md` |

## 1. Ringkasan Eksekutif

Verifikasi otomatis aplikasi EventRuangCoding dijalankan pada lingkungan lokal tanggal 23 Desember 2026 dengan perintah `php artisan test --compact`. Hasilnya: **66 test lulus, 339 assertion, 0 gagal, 0 dilewati**. Rinciannya adalah 65 test pada 7 berkas feature (`ExampleTest`, `AuthTest`, `PublicPagesTest`, `EventManagementTest`, `RegistrationCheckinTest`, `SubmissionScoringTest`, `SecurityTest`) ditambah 1 smoke test unit bawaan framework pada `tests/Unit/ExampleTest.php`. Seluruh test memakai SQLite in-memory melalui `phpunit.xml` dan `RefreshDatabase`, sehingga tidak menyentuh basis data MariaDB lokal.

Pemeriksaan pendukung yang dijalankan pada tanggal yang sama:

| Pemeriksaan | Hasil |
| --- | --- |
| `php artisan test --compact` | 66 test lulus, 339 assertion, 0 gagal |
| `vendor/bin/pint --dirty --format agent` | Bersih, tidak ada temuan gaya |
| `npm run build` | Aset Vite berhasil dibangun |
| `php artisan route:list --json` | 46 rute total: 43 rute web aplikasi + 3 rute framework |
| Migrasi basis data lokal MariaDB | Berhasil menerapkan skema event |

Laporan ini **tidak mengklaim** hasil pengujian manual, UAT, atau pengujian browser yang tidak benar-benar dijalankan pada verifikasi 23 Desember 2026. Bagian pengujian manual di bawah ditulis sebagai **checklist verifikasi yang dapat direproduksi**, bukan sebagai klaim kelulusan. Deployment hosting juga belum diverifikasi untuk versi EventRuangCoding; lihat `docs/06_Aplikasi_Final/README.md`.

Aktor aplikasi ada tiga: **Pengunjung Publik** (tanpa login), **Penyelenggara**, dan **Peserta**. Hanya dua peran yang login; tidak ada peran administrator web pada source code.

## 2. Tujuan dan Ruang Lingkup

### 2.1 Tujuan

1. Memverifikasi perilaku aplikasi sesuai source code domain event: katalog publik, autentikasi, manajemen event, registrasi dan pembatalan, tiket digital, check-in server-side, monitoring kehadiran, pengumpulan karya dan ZIP privat, penilaian juri 25/35/20/20, publikasi hasil, export `.xlsx`, reset password, serta otorisasi lintas peran kepemilikan.
2. Memastikan aturan waktu dan aturan domain dihitung di server, bukan di browser.
3. Mendokumentasikan bukti verifikasi otomatis yang nyata, batasan, dan langkah verifikasi manual yang dapat diulang.

### 2.2 Lingkup

| Dicakup verifikasi otomatis | Di luar verifikasi otomatis |
| --- | --- |
| Halaman publik, katalog dan filter event, detail event, papan peringkat publik | Uji beban, uji penetrasi eksternal, audit malware |
| Registrasi peserta, login NPM/email, logout, rate limit, paksa ganti password | Layanan email, notifikasi eksternal, pembayaran |
| Manajemen event, publikasi ke katalog, publikasi hasil, hapus event, Akun penyelenggara via Artisan | Pengujian browser end-to-end yang direkam otomatis |
| Registrasi event, kuota, batas pendaftaran, pembatalan, tiket unik | Verifikasi langsung pada hosting produksi |
| Buka check-in, kode `CHK-XXXXXX`, rotasi, perpanjangan, penutupan, mode proyektor | WebSocket/real-time di luar polling 12 detik |
| Check-in peserta, status terlambat, penolakan kode salah/sesi tutup | Pemindaian antivirus untuk berkas ZIP |
| Monitoring kehadiran, verifikasi tanpa mengubah status, polling JSON | Uji aksesibilitas screen reader menyeluruh |
| Pengumpulan karya, validasi tautan dan ZIP, penyimpanan privat, unduhan ber-Policy | Backup otomatis dan pemulihan bencana |
| Penilaian empat komponen, total server, catatan privat, penguncian hasil | Pengujian browser lama di luar Chromium/Edge modern |
| Export `.xlsx` tanpa catatan privat, reset password peserta, audit log | Verifikasi hosting produksi versi event |

## 3. Lingkungan Verifikasi

| Aspek | Nilai |
| --- | --- |
| Framework | Laravel 13 |
| PHP | `^8.3` |
| Basis data test | SQLite in-memory (`phpunit.xml`) dengan `RefreshDatabase` |
| Basis data aplikasi lokal | MariaDB; nama basis data lokal tetap `ruang_ngoding` |
| URL lokal | `http://ruangcoding.test` |
| URL deployment sebelumnya | <https://ruang-coding.infinityfreeapp.com/> (versi EventRuangCoding belum diklaim dideploy ulang) |
| Zona waktu / locale | `Asia/Jakarta`, locale `id`, fallback `en` |
| Tanggal verifikasi | 23 Desember 2026 |
| Perintah utama | `php artisan test --compact` |

## 4. Data Uji

### 4.1 Akun Demo Lokal

`DemoLocalSeeder` hanya untuk lingkungan lokal/pengujian dan menolak berjalan pada `production`. `DatabaseSeeder` bawaan framework bukan data demo aplikasi.

| Aktor | Kredensial | Nama | Keterangan |
| --- | --- | --- | --- |
| Pengunjung Publik | Tanpa akun | — | Beranda, katalog, detail event, login, registrasi |
| Penyelenggara | `penyelenggara@eventruangcoding.test` / `penyelenggara123` | Hendra Wijaya | Dibuat `DemoLocalSeeder` |
| Peserta | NPM `24105111001` / `peserta123` atau email `peserta@eventruangcoding.test` | Peserta Demo | Dibuat `DemoLocalSeeder` |
| Peserta kedua | NPM `24105111002` / `peserta123` | Rani Pratama | Dibuat `DemoLocalSeeder` |

Seeder demo juga membuat empat event: Hackathon RuangCoding 2026 (kompetisi, pendaftaran dibuka), Workshop Laravel 13 & Alpine.js, Tech Talk: Karier Developer 2026 (selesai), dan UI/UX Battle 2026 (kompetisi selesai, hasil sudah dipublikasikan). Kode event `EVT-XXXXXX` dan tiket `TIX-XXXXXXXX` dibuat acak saat seeder dijalankan dan dicetak di terminal.

Akun penyelenggara baru tidak dibuat dari halaman publik. Operator teknis menjalankan:

```powershell
php artisan app:make-penyelenggara penyelenggara@domain-anda "Nama Penyelenggara"
```

### 4.2 Isolasi Data Test

- Seluruh feature test memakai trait `EventFixtures` (`tests/Concerns/EventFixtures.php`) untuk membuat pengguna, event, dan pendaftaran melalui model, dengan `forceFill` untuk kolom `role` yang sengaja tidak mass-assignable.
- Test yang melibatkan unggahan memakai `Storage::fake('local')` dan `UploadedFile::fake()` sehingga tidak menulis berkas ke `storage/app` nyata.
- `RefreshDatabase` dengan SQLite in-memory memastikan basis data MariaDB lokal `ruang_ngoding` tidak berubah oleh test otomatis.
- Peringatan: `php artisan migrate:fresh` bersifat destruktif dan menghapus seluruh data lokal, termasuk data demo. Jangan menjalankannya pada basis data lokal tanpa kesiapan kehilangan data.

## 5. Strategi Verifikasi

| Metode | Pelaksanaan | Bukti |
| --- | --- | --- |
| Test otomatis | PHPUnit feature/unit test per modul, assertion HTTP, basis data, storage, header, dan audit log; tanpa sleep/network | 66 test, 339 assertion, bagian 6 |
| Pemeriksaan statis dan build | Laravel Pint untuk gaya kode, Vite build aset produksi, daftar rute | Bagian 6.4 |
| Migrasi lokal | `php artisan migrate --force` pada MariaDB lokal untuk skema event | Bagian 6.4 |
| Checklist manual | Daftar langkah yang dapat direproduksi untuk verifikasi UI dan alur nyata saat rilis | Bagian 7 (bukan klaim hasil) |
| Checklist keamanan | Penelusuran test negatif, middleware, Policy, Form Request, dan source code | Bagian 8 |

## 6. Hasil Verifikasi Otomatis

### 6.1 Ringkasan

| Metrik | Hasil |
| --- | ---: |
| Total test | 66 |
| Lulus | 66 |
| Gagal | 0 |
| Dilewati | 0 |
| Assertion | 339 |
| Perintah | `php artisan test --compact` |
| Tanggal | 23 Desember 2026 |
| Status | **Lulus** |

Sebaran: 7 berkas feature berisi 65 test dan 1 berkas unit bawaan framework berisi 1 test. Total 66 test.

### 6.2 Sebaran per Berkas Test

| Berkas test | Jumlah | Cakupan utama |
| --- | ---: | --- |
| `tests/Feature/PublicPagesTest.php` | 10 | Branding beranda event, halaman login/register, katalog publik dan filter, detail event, papan peringkat hanya setelah publikasi, draft 404, redirect guest/terautentikasi, halaman 404/403/500 |
| `tests/Feature/AuthTest.php` | 7 | Registrasi memaksa peran peserta, ID Peserta otomatis unik, email unik, validasi password/email, login NPM dan email, rate limit 5 percobaan, logout invalidasi sesi |
| `tests/Feature/EventManagementTest.php` | 12 | Dasbor milik sendiri, buat event dengan slug/kode otomatis, validasi event dan batas karya, update tanpa ubah slug/kode, larangan penyelenggara lain, toggle publikasi, larangan ongoing ke draft, toggle publikasi hasil, hapus event, export `.xlsx` tanpa catatan privat, reset password, perintah Artisan penyelenggara |
| `tests/Feature/RegistrationCheckinTest.php` | 14 | Registrasi dan tiket `TIX-XXXXXXXX`, pendaftaran ganda, batas pendaftaran/kuota, pembatalan sebelum mulai dan penolakan setelah mulai/check-in, buka check-in + audit + tolak buka ganda, kode benar/salah, terlambat, sesi tutup, rotasi kode + audit, perpanjangan dan penutupan, ubah kehadiran dan verifikasi tidak mengubah status, monitoring/proyektor/polling JSON, larangan penyelenggara lain |
| `tests/Feature/SubmissionScoringTest.php` | 13 | Pengumpulan karya + ZIP privat nama acak 40 karakter, pengiriman ulang tanpa duplikat, penolakan setelah batas waktu dan event nonkompetisi, ZIP >10 MB/bukan ZIP/URL tidak aman, larangan peserta lain dan unduhan ZIP ber-Policy, form penilaian hanya pemilik, validasi komponen 0–100, total dihitung server dan update menimpa, hasil terkunci + catatan privat tidak bocor, papan peringkat terurut setelah publikasi, polling tiket dan kemampuan kirim karya |
| `tests/Feature/SecurityTest.php` | 8 | Larangan lintas area peran, IDOR tiket/check-in/pembatalan, larangan peserta memberi skor, `role` tidak mass-assignable, password sementara memaksa ganti, ganti password dengan password saat ini yang benar, header keamanan, larangan penyelenggara lain membuka check-in |
| `tests/Feature/ExampleTest.php` | 1 | Smoke test `GET /` merespons 200 |
| `tests/Unit/ExampleTest.php` | 1 | Smoke test unit bawaan framework |
| **Total** | **66** | |

### 6.3 Cakupan Aturan Domain yang Teruji

| Aturan bisnis dari source code | Bukti test otomatis |
| --- | --- |
| Registrasi publik selalu menghasilkan `role=peserta`; `role` bukan `$fillable`; penyelenggara hanya lewat Artisan | `AuthTest::test_register_membuat_peserta_dan_mengabaikan_role_dari_input`, `SecurityTest::test_kolom_role_tidak_mass_assignable`, `EventManagementTest::test_akun_penyelenggara_hanya_dibuat_lewat_perintah_artisan` |
| Event memiliki slug unik dan `event_code` `EVT-XXXXXX` yang tetap saat event diubah | `EventManagementTest::test_penyelenggara_membuat_event_dengan_slug_dan_kode_otomatis`, `test_update_event_tidak_mengubah_slug_dan_kode_event` |
| Status event: `draft`, `published`, `ongoing`, `completed`, `cancelled`; event berlangsung tidak dapat dikembalikan ke draft lewat toggle | `EventManagementTest::test_penyelenggara_menerbitkan_dan_menarik_event_dari_katalog`, `test_event_berlangsung_tidak_dapat_dikembalikan_ke_draft` |
| Validasi jadwal: selesai setelah mulai, batas pendaftaran sebelum/sama dengan mulai, batas karya wajib untuk kompetisi | `EventManagementTest::test_validasi_event_wajib_dan_batas_pengumpulan_untuk_kompetisi` |
| Pendaftaran mengikuti status terbuka, batas pendaftaran, kuota, dan menolak pendaftaran ganda/kuota penuh | `RegistrationCheckinTest::test_peserta_mendaftar_event_dan_mendapat_tiket_unik`, `test_pendaftaran_ganda_event_yang_sama_ditolak`, `test_pendaftaran_ditolak_saat_ditutup_atau_kuota_penuh` |
| Pembatalan hanya sebelum event dimulai, sebelum check-in, dan pendaftaran masih aktif | `RegistrationCheckinTest::test_peserta_dapat_membatalkan_sebelum_event_dimulai`, `test_pembatalan_ditolak_setelah_event_dimulai_atau_setelah_checkin` |
| Buka check-in membuat `CHK-XXXXXX`, mengubah status menjadi `ongoing`, mencatat audit, dan menolak buka ganda | `RegistrationCheckinTest::test_buka_checkin_membuat_kode_dan_audit_serta_menolak_buka_ganda` |
| Check-in memakai kode server-side, tidak peka huruf besar/kecil, kode salah ditolak, sesi tutup ditolak | `RegistrationCheckinTest::test_checkin_kode_benar_menandai_hadir_dan_kode_salah_ditolak`, `test_checkin_ditolak_setelah_ditutup_atau_terlambat` |
| Status `terlambat` ditentukan setelah `late_threshold_minutes` sejak check-in dibuka | `RegistrationCheckinTest::test_checkin_setelah_batas_terlambat_ditandai_terlambat` |
| Rotasi kode membatalkan kode lama dan tercatat di audit; perpanjangan menambah `checkin_closes_at`; penutupan mengosongkan kode | `RegistrationCheckinTest::test_rotasi_kode_membuat_kode_lama_tidak_berlaku_dan_tercatat_di_audit`, `test_perpanjang_dan_tutup_checkin` |
| Verifikasi kehadiran hanya mengisi/mengosongkan `attendance_verified_at` dan tidak mengubah status | `RegistrationCheckinTest::test_penyelenggara_mengubah_kehadiran_dan_verifikasi_tidak_mengubah_status` |
| Pengumpulan karya hanya event kompetisi, dalam batas waktu, tautan hanya `http`/`https`, ZIP `.zip` maks 10 MB | `SubmissionScoringTest::test_peserta_mengirim_karya_dan_zip_disimpan_privat_dengan_nama_acak`, `test_pengumpulan_ditolak_setelah_batas_waktu`, `test_pengumpulan_ditolak_untuk_event_nonkompetisi`, `test_zip_lebih_dari_sepuluh_mb_dan_bukan_zip_ditolak` |
| ZIP disimpan privat dengan nama acak 40 karakter di disk `local` dan diunduh lewat route ber-Policy | `SubmissionScoringTest::test_peserta_mengirim_karya_dan_zip_disimpan_privat_dengan_nama_acak`, `test_peserta_lain_tidak_dapat_mengirim_karya_atau_mengunduh_zip`, `test_zip_dapat_diunduh_penyelenggara_pemilik_tetapi_bukan_penyelenggara_lain` |
| Skor 25/35/20/20 dihitung server, satu pendaftaran satu skor yang dapat diperbarui, komponen 0–100 | `SubmissionScoringTest::test_validasi_komponen_skor_wajib_dan_rentang_nol_sampai_seratus`, `test_skor_dihitung_server_dan_update_menimpa_skor_lama` |
| `private_note` tidak tampil ke peserta maupun export; hasil terkunci sampai `is_result_published` | `SubmissionScoringTest::test_hasil_peserta_terkunci_sebelum_dipublikasikan_dan_catatan_privat_tidak_bocor`, `test_papan_peringkat_publik_terurut_menurun_setelah_hasil_dipublikasikan`, `EventManagementTest::test_export_excel_milik_sendiri_tidak_memuat_catatan_privat`, `PublicPagesTest::test_detail_event_publik_dan_leaderboard_hanya_setelah_hasil_dipublikasikan` |
| Otorisasi berlapis dan kepemilikan: penyelenggara lain dan peserta lain mendapat 403 | `SecurityTest`, `EventManagementTest::test_penyelenggara_lain_tidak_dapat_mengelola_event`, `RegistrationCheckinTest::test_penyelenggara_lain_tidak_dapat_mengelola_checkin_dan_peserta`, `SubmissionScoringTest::test_form_penilaian_hanya_dapat_dibuka_penyelenggara_pemilik` |
| Reset password peserta oleh penyelenggara event terkait, password sementara acak, wajib ganti, audit tercatat | `EventManagementTest::test_reset_password_peserta_pada_event_miliknya_dan_tolak_event_lain`, `SecurityTest::test_password_sementara_memaksa_ganti_password`, `test_password_sementara_dapat_diganti_dengan_password_saat_ini_yang_benar` |
| Rate limit login 5 percobaan per menit | `AuthTest::test_login_rate_limited_setelah_lima_percobaan` |
| Polling status 12 detik memakai JSON server tanpa cache (`Cache-Control: no-store` pada respons status) | `RegistrationCheckinTest::test_monitoring_dan_polling_status_checkin`, `SubmissionScoringTest::test_tiket_polling_menampilkan_status_dan_kemampuan_kirim_karya` |
| Header keamanan `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` | `SecurityTest::test_header_keamanan_terpasang` |
| Halaman error 403/404/500 konsisten dan berbahasa Indonesia | `PublicPagesTest::test_halaman_403_memiliki_tampilan_konsisten`, `test_halaman_tidak_dikenal_menampilkan_404`, `test_halaman_error_500_memiliki_tampilan_konsisten` |

### 6.4 Pemeriksaan Pendukung

| Pemeriksaan | Perintah | Hasil 23 Desember 2026 |
| --- | --- | --- |
| Gaya kode | `vendor/bin/pint --dirty --format agent` | Bersih |
| Build aset produksi | `npm run build` | Sukses |
| Daftar rute | `php artisan route:list --json` | 46 total: 43 rute web aplikasi + 3 rute framework |
| Migrasi basis data lokal | `php artisan migrate --force` | Berhasil; skema event aktif di MariaDB lokal `ruang_ngoding` |

Catatan rute: 43 rute web aplikasi mencakup 3 rute publik, 4 rute guest (login/register GET/POST), 1 logout, 1 dashboard, 2 ganti password, 1 unduhan ZIP, 21 rute penyelenggara, dan 10 rute peserta. Tiga rute framework adalah rute bawaan framework yang terdaftar (misalnya terkait storage/health sesuai konfigurasi aplikasi).

## 7. Panduan Verifikasi Manual (Dapat Direproduksi)

Bagian ini adalah **checklist yang disarankan untuk dijalankan ulang saat verifikasi rilis**. Status di kolom terakhir sengaja tidak diisi hasil karena langkah manual ini **tidak dijalankan sebagai bagian dari verifikasi otomatis 23 Desember 2026** dan tidak boleh dianggap sudah lulus. Isi kolom status hanya setelah langkah benar-benar dijalankan dan diamati.

Prasyarat lokal:

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
# sesuaikan DB_DATABASE=ruang_ngoding dan kredensial MySQL/MariaDB di .env
php artisan migrate --force
php artisan db:seed --class=DemoLocalSeeder --force
npm run build
```

> Jangan menjalankan `php artisan migrate:fresh` pada basis data lokal tanpa kesiapan menghapus data demo. Untuk menyiapkan data demo gunakan `db:seed --class=DemoLocalSeeder --force`.

| ID | Area | Langkah yang dapat direproduksi | Hasil yang diharapkan | Status |
| --- | --- | --- | --- | --- |
| M-01 | Instalasi | Buka `http://ruangcoding.test` setelah build aset | Beranda tampil dengan branding `EVENT RUANGCODING`, hero `TEMUKAN EVENT CODINGMU.`, statistik publik, dan tombol `Jelajahi Katalog Event` | Belum dijalankan |
| M-02 | Katalog | Buka `/events`, isi `Cari Event / Lokasi` dan pilih `Kategori`, klik `Terapkan Filter` | Hanya event berstatus `published`/`ongoing`/`completed` yang tampil; draft dan cancelled tidak tampil; filter bekerja; `Reset` mengembalikan daftar | Belum dijalankan |
| M-03 | Detail event | Buka halaman detail event draft via URL langsung | Respons 404 `TIDAK DITEMUKAN` | Belum dijalankan |
| M-04 | Detail event | Buka detail kompetisi `UI/UX Battle 2026` (hasil sudah dipublikasikan) dan `Hackathon RuangCoding 2026` (belum dipublikasikan) | Papan peringkat hanya tampil pada event yang `is_result_published`; catatan privat tidak tampil di mana pun | Belum dijalankan |
| M-05 | Registrasi akun | Daftar akun peserta baru dengan nama, email, dan password min. 8 karakter; ID Peserta muncul otomatis di dashboard; coba sisipkan `role=penyelenggara` lewat alat pengembang | Akun masuk sebagai peserta; badge header `PESERTA`; email ganda ditolak | Belum dijalankan |
| M-06 | Login/logout | Login dengan NPM peserta dan email penyelenggara; klik `Keluar` lalu `Ya, keluar` | Diarahkan ke dashboard sesuai peran; dialog konfirmasi logout berfungsi; sesi berakhir dan area terproteksi mengarah ke login | Belum dijalankan |
| M-07 | Rate limit login | Coba login dengan password salah lebih dari 5 kali berturut-turut | Percobaan dibatasi sementara dengan pesan kesalahan pada kolom identitas | Belum dijalankan |
| M-08 | Buat event | Login penyelenggara, klik `+ Buat Event Baru`, isi seluruh field wajib, simpan sebagai draft | Event tersimpan dengan slug dan kode `EVT-XXXXXX`, status `Draft`, tampil di `EVENT SAYA` | Belum dijalankan |
| M-09 | Edit event | Ubah judul event lalu simpan; terbitkan ke katalog lalu tarik kembali ke draft | Slug dan kode event tidak berubah; status berpindah `Publish`/`Draft` sesuai tombol | Belum dijalankan |
| M-10 | Event kompetisi | Buat event dengan centang `Event kompetisi / hackathon` tanpa mengisi batas pengumpulan; lalu isi batas dan simpan | Validasi menolak batas kosong; setelah diisi event kompetisi menyimpan `submission_deadline` | Belum dijalankan |
| M-11 | Registrasi event | Sebagai peserta buka detail event terbuka lalu klik `Daftar Event Sekarang` | Diarahkan ke halaman tiket digital dengan kode `TIX-XXXXXXXX` dan badge `Terkonfirmasi`; pendaftaran ulang ditolak | Belum dijalankan |
| M-12 | Kuota & batas | Isi kuota 1 pada event, daftarkan satu peserta, lalu coba daftar peserta lain; coba daftar setelah batas pendaftaran lewat | Pendaftaran ditolak dengan pesan kuota penuh / pendaftaran ditutup | Belum dijalankan |
| M-13 | Pembatalan | Sebagai peserta klik `Batalkan` pada kartu event sebelum event dimulai (konfirmasi browser), lalu coba batalkan setelah check-in | Sebelum mulai berhasil dan pindah ke `Riwayat Pembatalan`; setelah check-in/mulai ditolak | Belum dijalankan |
| M-14 | Buka check-in | Di halaman kelola event, isi `Durasi (menit)` dan `Batas Terlambat`, klik `Buka Check-in` | Diarahkan ke `// LAYAR_CHECK_IN` dengan kode `CHK-XXXXXX`, timer, tombol `Ganti Kode`, `Tambah 15 Menit`, `Tutup Check-in`; status event menjadi `Sedang Berlangsung` | Belum dijalankan |
| M-15 | Proyektor & rotasi | Dari layar proyektor klik `Ganti Kode`, lalu coba check-in dengan kode lama; klik `Tambah 15 Menit`; klik `Tutup Check-in` | Kode lama ditolak; sisa waktu bertambah 15 menit; setelah ditutup kode hilang dan halaman proyektor menampilkan `CHECK-IN DITUTUP` | Belum dijalankan |
| M-16 | Check-in peserta | Saat check-in dibuka, buka tiket peserta, masukkan kode salah lalu kode benar | Kode salah menghasilkan pesan kesalahan; kode benar menampilkan `CHECK-IN BERHASIL` dan status `Hadir`; bila melewati batas terlambat status menjadi `Terlambat` | Belum dijalankan |
| M-17 | Polling | Biarkan halaman tiket, monitoring, atau proyektor terbuka saat check-in aktif | Timer dan status disegarkan dari server setiap 12 detik; tidak ada perhitungan waktu di browser selain tampilan hitung mundur | Belum dijalankan |
| M-18 | Monitoring | Buka `Monitoring Kehadiran & Karya`; ubah status kehadiran ke `Izin` lalu klik `Set`; klik `Verifikasi` | Status berubah menjadi `Izin`; tombol verifikasi berubah `Terverifikasi` tanpa mengubah status; klik ulang mencabut verifikasi | Belum dijalankan |
| M-19 | Karya kompetisi | Pada tiket event kompetisi yang masih dalam batas waktu, isi `Judul Karya *`, `Link Demo *`, `Link Repository *`, opsional deskripsi dan ZIP `.zip` ≤ 10 MB, klik `Kirim Karya`; lalu ubah dan klik `Simpan Perubahan Karya` | Karya tampil dengan badge `TERKIRIM`; tautan dapat diklik; resubmission memperbarui karya yang sama; ZIP dapat diunduh pemilik dan penyelenggara event | Belum dijalankan |
| M-20 | Validasi karya | Coba kirim tautan `javascript:alert(1)`, berkas bukan `.zip`, berkas ZIP > 10 MB, dan kirim setelah batas waktu | Semua ditolak dengan pesan validasi atau pesan terkunci; tidak ada data/berkas tersimpan | Belum dijalankan |
| M-21 | Privasi ZIP | Sebagai peserta lain dan penyelenggara lain coba akses URL `/peserta/zip/{submission}` milik peserta pemilik | Respons 403 `AKSES DITOLAK`; pemilik dan penyelenggara event terkait mendapat berkas | Belum dijalankan |
| M-22 | Penilaian | Sebagai penyelenggara pemilik buka `Beri Skor`, isi empat komponen 0–100, umpan balik, dan catatan privat, klik `Simpan Skor`; ulangi untuk mengubah skor | Total dihitung server dan sesuai rumus 25/35/20/20; hanya ada satu skor per pendaftaran; skor diperbarui saat disimpan ulang | Belum dijalankan |
| M-23 | Publikasi hasil | Sebelum publikasi, cek halaman tiket dan `Hasil Kompetisi` peserta; lalu klik `Publikasikan Hasil Kompetisi`, cek ulang, lalu coba `Tarik Publikasi Hasil` | Sebelum publikasi tampil `HASIL MASIH TERKUNCI` / `Belum ada hasil yang dipublikasikan.`; setelah publikasi skor, umpan balik, peringkat, dan papan peringkat tampil tanpa catatan privat; menarik publikasi mengunci kembali | Belum dijalankan |
| M-24 | Export Excel | Dari halaman event atau monitoring klik `Unduh Rekap Excel` / `Unduh Excel`; buka berkas `.xlsx` | Berkas terunduh dengan kolom rekap event dan tidak memuat catatan privat juri | Belum dijalankan |
| M-25 | Reset password | Di tabel peserta event milik penyelenggara klik `Reset Password`; login peserta memakai password sementara di flash message | Password sementara acak ditampilkan sekali, peserta dipaksa ke `WAJIB GANTI PASSWORD`, lalu diarahkan ke dashboard setelah simpan password baru; penyelenggara event lain mendapat 403 | Belum dijalankan |
| M-26 | Otorisasi | Sebagai peserta buka `/penyelenggara`; sebagai penyelenggara buka `/peserta`; akses tiket peserta lain; akses event penyelenggara lain | Semua ditolak 403 dengan halaman `AKSES DITOLAK` | Belum dijalankan |
| M-27 | Halaman error & header | Buka URL tidak dikenal; periksa developer tools untuk header respons | Halaman 404 `TIDAK DITEMUKAN`; header `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, dan CSP terpasang | Belum dijalankan |
| M-28 | Responsif | Buka beranda, katalog, detail event, tiket, monitoring, dan proyektor pada lebar 375, 768, dan 1280 px | Konten dapat dibaca dan dioperasikan; tabel lebar dapat digeser horizontal tanpa memotong aksi utama | Belum dijalankan |

## 8. Checklist Keamanan

| No | Pemeriksaan | Bukti di source code / test | Status |
| ---: | --- | --- | --- |
| 1 | Akses tanpa login ke area terproteksi diarahkan ke login | `PublicPagesTest::test_guest_diarahkan_ke_login_dari_area_terproteksi`, middleware `auth` | Lulus (test) |
| 2 | Akses lintas peran ditolak 403 | `SecurityTest::test_peserta_tidak_bisa_masuk_area_penyelenggara_dan_sebaliknya`, `PublicPagesTest::test_halaman_403_memiliki_tampilan_konsisten`, middleware `role:*` | Lulus (test) |
| 3 | IDOR data peserta/penyelenggara lain ditolak 403 | `SecurityTest`, `EventManagementTest`, `RegistrationCheckinTest`, `SubmissionScoringTest`; Policy `EventPolicy`, `EventRegistrationPolicy`, `SubmissionPolicy`, `ScorePolicy` | Lulus (test) |
| 4 | `role` tidak dapat diisi lewat input publik / mass assignment | `AuthTest::test_register_membuat_peserta_dan_mengabaikan_role_dari_input`, `SecurityTest::test_kolom_role_tidak_mass_assignable`; `role` tidak ada di `$fillable` | Lulus (test) |
| 5 | Password tersimpan sebagai hash | `AuthTest::test_register_membuat_peserta_dan_mengabaikan_role_dari_input` (`Hash::check` benar, nilai tersimpan ≠ plaintext) | Lulus (test) |
| 6 | Password sementara acak dan memaksa ganti password | `ResetPasswordRequest::temporaryPassword()`, `EnsurePasswordChanged`, `SecurityTest::test_password_sementara_memaksa_ganti_password`, `test_password_sementara_dapat_diganti_dengan_password_saat_ini_yang_benar` | Lulus (test) |
| 7 | Rate limit login 5 percobaan per menit dan rate limit kode check-in 5 percobaan per 60 detik | `LoginRequest`, `CheckinRequest`, `AuthTest::test_login_rate_limited_setelah_lima_percobaan`; pembatasan kode check-in ada di `CheckinRequest::ensureNotTooManyAttempts()` (inspeksi kode) | Lulus (login via test; check-in via inspeksi) |
| 8 | Validasi URL karya hanya `http`/`https`; berkas hanya `.zip` maks 10 MB | `SubmissionRequest`, `SubmissionScoringTest::test_zip_lebih_dari_sepuluh_mb_dan_bukan_zip_ditolak` | Lulus (test) |
| 9 | ZIP disimpan privat di disk `local`, nama acak 40 karakter, akses lewat route ber-Policy | `SubmissionController`, `SubmissionService`, `SubmissionPolicy`, `SubmissionScoringTest::test_peserta_mengirim_karya_dan_zip_disimpan_privat_dengan_nama_acak`, `test_peserta_lain_tidak_dapat_mengirim_karya_atau_mengunduh_zip`, `test_zip_dapat_diunduh_penyelenggara_pemilik_tetapi_bukan_penyelenggara_lain` | Lulus (test) |
| 10 | Catatan privat juri (`scores.private_note`) tidak dikirim ke peserta maupun export | Query kolom eksplisit di `TicketController`, `HasilController`, `Peserta\DashboardController`; `RekapEventExport`; test `SubmissionScoringTest::test_hasil_peserta_terkunci_sebelum_dipublikasikan_dan_catatan_privat_tidak_bocor`, `EventManagementTest::test_export_excel_milik_sendiri_tidak_memuat_catatan_privat` | Lulus (test) |
| 11 | Hasil peserta terkunci sampai `is_result_published` | `TicketController`, `HasilController`, `PublicEventController`; test terkait hasil | Lulus (test) |
| 12 | Semua batas waktu dihitung server; browser hanya menampilkan timer dan polling 12 detik | `Event::remainingCheckinSeconds`, `Event::isLateNow`, `Event::canAcceptSubmission`, `CheckinService`, `SubmissionService`; `resources/js/app.js` polling 12000 ms | Sesuai (inspeksi + test terkait) |
| 13 | Sesi diregenerasi saat login dan diinvalidasi saat logout; CSRF aktif pada seluruh form | `LoginController`, `RegisterController`, middleware `web`, `@csrf` di view; `AuthTest::test_login_dengan_npm_dan_session_regenerasi`, `test_logout_menginvalidasi_sesi_dan_mengarahkan_ke_login` | Lulus (test) |
| 14 | Header keamanan terpasang | `SecurityHeaders`: CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, HSTS saat HTTPS; `SecurityTest::test_header_keamanan_terpasang` | Lulus (test) |
| 15 | Output Blade di-escape dan tautan eksternal memakai `rel="noopener noreferrer"` | View memakai `{{ }}`; tautan karya di view memakai `target="_blank" rel="noopener noreferrer"` | Sesuai (inspeksi; belum ada test payload XSS khusus) |
| 16 | CSRF, SQL injection, dan XSS diuji dengan payload khusus | Belum ada test khusus; perlindungan mengandalkan middleware/query builder/escape Blade | Belum dijalankan sebagai test khusus |

## 9. Catatan Cacat dan Batasan

### 9.1 Catatan Verifikasi

Tidak ada laporan cacat terbuka yang tercatat pada verifikasi otomatis 23 Desember 2026. Laporan ini tidak memuat daftar cacat historis yang tidak dapat ditelusuri ke source code saat ini.

### 9.2 Batasan

- Verifikasi otomatis berjalan di SQLite in-memory; migrasi basis data lokal MariaDB sudah dijalankan terpisah dan berhasil, tetapi suite test tidak berjalan di MariaDB.
- Halaman error 500 diuji dengan merender view `errors.500`; gangguan server nyata tidak dipicu di browser.
- CSRF, XSS, dan SQL injection diverifikasi lewat mekanisme framework dan inspeksi kode, belum melalui payload serangan khusus.
- Belum ada uji beban/konkurensi atau pengujian pada dua perangkat fisik berbeda jaringan.
- Belum ada audit screen reader dan pengujian browser Firefox/Safari pada verifikasi ini.
- Checklist manual bagian 7 belum dijalankan pada verifikasi 23 Desember 2026; checklist tersebut disediakan untuk direproduksi.
- Hosting `https://ruang-coding.infinityfreeapp.com/` adalah deployment sebelumnya; versi EventRuangCoding belum diklaim sudah dideploy ulang atau diverifikasi di hosting.
- `DemoLocalSeeder` hanya untuk lokal/pengujian dan menolak `production`; guard ini diverifikasi melalui inspeksi source code, bukan dengan menjalankannya di production.

## 10. Kesimpulan dan Rekomendasi

### 10.1 Kesimpulan

1. Seluruh 66 test otomatis lulus dengan 339 assertion dan 0 kegagalan pada verifikasi 23 Desember 2026.
2. Alur inti domain event tercakup oleh test: katalog publik, autentikasi, manajemen event, registrasi dan pembatalan, tiket dan check-in server-side, monitoring kehadiran, pengumpulan karya dan ZIP privat, penilaian 25/35/20/20, publikasi hasil, export `.xlsx`, reset password, otorisasi lintas peran, header keamanan, dan halaman error.
3. Pemeriksaan pendukung (`pint`, `npm run build`, `route:list`, migrasi MariaDB lokal) berhasil.
4. Pengujian manual dan verifikasi hosting produksi versi event belum dilakukan dan harus dicatat terpisah setelah dijalankan.

### 10.2 Rekomendasi

1. Jalankan checklist manual bagian 7 pada lingkungan lokal dan isi status hasilnya sebelum rilis.
2. Lakukan smoke test setelah redeploy versi EventRuangCoding ke hosting sesuai checklist di `docs/06_Aplikasi_Final/README.md`.
3. Tambahkan test khusus CSRF/XSS, uji browser lintas mesin, dan uji beban ringan untuk check-in serentak.
4. Pertahankan `DemoLocalSeeder` hanya di lokal/pengujian dan ganti seluruh kredensial demo sebelum publikasi.
5. Siapkan backup rutin basis data dan folder `storage/app/private/submissions/zip`.

## 11. Lampiran

### 11.1 Daftar Test Aktual per Berkas

**`tests/Feature/PublicPagesTest.php` (10)**

- `test_beranda_publik_tampil_dengan_branding_event`
- `test_halaman_login_dan_register_dapat_diakses_guest`
- `test_katalog_hanya_menampilkan_event_publik_dan_bisa_difilter`
- `test_detail_event_publik_dan_leaderboard_hanya_setelah_hasil_dipublikasikan`
- `test_event_draft_tidak_bisa_diakses_publik`
- `test_guest_diarahkan_ke_login_dari_area_terproteksi`
- `test_pengguna_terautentikasi_dialihkan_dari_halaman_guest`
- `test_halaman_tidak_dikenal_menampilkan_404`
- `test_halaman_403_memiliki_tampilan_konsisten`
- `test_halaman_error_500_memiliki_tampilan_konsisten`

**`tests/Feature/AuthTest.php` (7)**

- `test_register_membuat_peserta_dan_mengabaikan_role_dari_input`
- `test_email_dan_npm_harus_unik_saat_register`
- `test_register_menolak_password_tidak_cocok_dan_email_tidak_valid`
- `test_login_dengan_npm_dan_session_regenerasi`
- `test_login_dengan_email_penyelenggara`
- `test_login_rate_limited_setelah_lima_percobaan`
- `test_logout_menginvalidasi_sesi_dan_mengarahkan_ke_login`

**`tests/Feature/EventManagementTest.php` (12)**

- `test_dashboard_penyelenggara_hanya_menampilkan_event_miliknya`
- `test_penyelenggara_membuat_event_dengan_slug_dan_kode_otomatis`
- `test_validasi_event_wajib_dan_batas_pengumpulan_untuk_kompetisi`
- `test_update_event_tidak_mengubah_slug_dan_kode_event`
- `test_penyelenggara_lain_tidak_dapat_mengelola_event`
- `test_penyelenggara_menerbitkan_dan_menarik_event_dari_katalog`
- `test_event_berlangsung_tidak_dapat_dikembalikan_ke_draft`
- `test_publikasi_hasil_kompetisi_dapat_dinyalakan_dan_ditarik`
- `test_penyelenggara_menghapus_event_miliknya`
- `test_export_excel_milik_sendiri_tidak_memuat_catatan_privat`
- `test_reset_password_peserta_pada_event_miliknya_dan_tolak_event_lain`
- `test_akun_penyelenggara_hanya_dibuat_lewat_perintah_artisan`

**`tests/Feature/RegistrationCheckinTest.php` (14)**

- `test_peserta_mendaftar_event_dan_mendapat_tiket_unik`
- `test_pendaftaran_ganda_event_yang_sama_ditolak`
- `test_pendaftaran_ditolak_saat_ditutup_atau_kuota_penuh`
- `test_peserta_dapat_membatalkan_sebelum_event_dimulai`
- `test_pembatalan_ditolak_setelah_event_dimulai_atau_setelah_checkin`
- `test_buka_checkin_membuat_kode_dan_audit_serta_menolak_buka_ganda`
- `test_checkin_kode_benar_menandai_hadir_dan_kode_salah_ditolak`
- `test_checkin_setelah_batas_terlambat_ditandai_terlambat`
- `test_checkin_ditolak_setelah_ditutup_atau_terlambat`
- `test_rotasi_kode_membuat_kode_lama_tidak_berlaku_dan_tercatat_di_audit`
- `test_perpanjang_dan_tutup_checkin`
- `test_penyelenggara_mengubah_kehadiran_dan_verifikasi_tidak_mengubah_status`
- `test_monitoring_dan_polling_status_checkin`
- `test_penyelenggara_lain_tidak_dapat_mengelola_checkin_dan_peserta`

**`tests/Feature/SubmissionScoringTest.php` (13)**

- `test_peserta_mengirim_karya_dan_zip_disimpan_privat_dengan_nama_acak`
- `test_pengiriman_ulang_memperbarui_karya_tanpa_duplikat`
- `test_pengumpulan_ditolak_setelah_batas_waktu`
- `test_pengumpulan_ditolak_untuk_event_nonkompetisi`
- `test_zip_lebih_dari_sepuluh_mb_dan_bukan_zip_ditolak`
- `test_peserta_lain_tidak_dapat_mengirim_karya_atau_mengunduh_zip`
- `test_zip_dapat_diunduh_penyelenggara_pemilik_tetapi_bukan_penyelenggara_lain`
- `test_form_penilaian_hanya_dapat_dibuka_penyelenggara_pemilik`
- `test_validasi_komponen_skor_wajib_dan_rentang_nol_sampai_seratus`
- `test_skor_dihitung_server_dan_update_menimpa_skor_lama`
- `test_hasil_peserta_terkunci_sebelum_dipublikasikan_dan_catatan_privat_tidak_bocor`
- `test_papan_peringkat_publik_terurut_menurun_setelah_hasil_dipublikasikan`
- `test_tiket_polling_menampilkan_status_dan_kemampuan_kirim_karya`

**`tests/Feature/SecurityTest.php` (8)**

- `test_peserta_tidak_bisa_masuk_area_penyelenggara_dan_sebaliknya`
- `test_peserta_tidak_dapat_mengakses_tiket_checkin_atau_pembatalan_milik_peserta_lain`
- `test_peserta_tidak_dapat_memberi_skor_atau_mengakses_route_penyelenggara`
- `test_kolom_role_tidak_mass_assignable`
- `test_password_sementara_memaksa_ganti_password`
- `test_password_sementara_dapat_diganti_dengan_password_saat_ini_yang_benar`
- `test_header_keamanan_terpasang`
- `test_penyelenggara_tidak_dapat_mengatur_checkin_event_lain`

**`tests/Feature/ExampleTest.php` (1)**

- `test_the_application_returns_a_successful_response`

**`tests/Unit/ExampleTest.php` (1)**

- `test_that_true_is_true`

### 11.2 Perintah Reproduksi

```powershell
# Seluruh test otomatis (SQLite in-memory, tidak menyentuh MariaDB lokal)
php artisan test --compact

# Gaya kode
vendor/bin/pint --dirty --format agent

# Build aset produksi
npm run build

# Daftar rute (46 total: 43 web aplikasi + 3 framework)
php artisan route:list --json

# Migrasi lokal (jangan gunakan migrate:fresh tanpa kesiapan menghapus data)
php artisan migrate --force

# Data demo lokal (ditolak di production)
php artisan db:seed --class=DemoLocalSeeder --force
```

### 11.3 Berkas Test

| Berkas | Jumlah test |
| --- | ---: |
| `tests/Feature/PublicPagesTest.php` | 10 |
| `tests/Feature/AuthTest.php` | 7 |
| `tests/Feature/EventManagementTest.php` | 12 |
| `tests/Feature/RegistrationCheckinTest.php` | 14 |
| `tests/Feature/SubmissionScoringTest.php` | 13 |
| `tests/Feature/SecurityTest.php` | 8 |
| `tests/Feature/ExampleTest.php` | 1 |
| `tests/Unit/ExampleTest.php` | 1 |
| **Total** | **66** |
