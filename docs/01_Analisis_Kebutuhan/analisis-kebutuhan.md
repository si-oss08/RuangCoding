# Analisis Kebutuhan — RUANG NGODING

| Atribut | Keterangan |
| --- | --- |
| Proyek | RUANG NGODING |
| Versi dokumen | `1.0` |
| Tanggal | 22 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `README.md`, `routes/web.php`, `app/`, `database/migrations/`, `prompts/referensi/standar-proyek.md` |

> Dokumen ini disusun berdasarkan audit source code yang sudah ada, bukan dari aplikasi hijau. Cakupan dan istilah mengikuti implementasi nyata di repository. Penyimpangan dari standar dicatat pada bagian 11.

## 1. Pendahuluan

### 1.1 Latar Belakang

Ujian akhir praktik ngoding di kelas pemrograman membutuhkan pengawasan waktu, pencatatan kehadiran, pengumpulan tautan hasil kerja, dan penilaian yang konsisten. Proses manual — membagikan kode ujian lewat papan tulis, mencatat kehadiran di kertas, meminta tautan lewat pesan, lalu merekap nilai di spreadsheet — rawan salah catat, tidak tahan refresh, sulit membatasi akses, dan membuat dosen harus menyalin data berulang kali. Mahasiswa juga berisiko kehilangan sisa waktu bila timer hanya berjalan di browser, atau melihat catatan penilaian internal yang seharusnya privat.

**RUANG NGODING** adalah portal web ujian praktik per kelas. Dosen membuka sesi ujian dengan kode acak, menampilkan kode di mode proyektor, memantau kehadiran dan pengumpulan, memberi tambahan waktu, menilai empat aspek dengan rubrik resmi, lalu memublikasikan nilai. Mahasiswa mendaftar sekali dengan NPM dan Kode Kelas, masuk ke lobi ujian, mengerjakan sesuai timer server, dan mengirim judul, tautan hosting, tautan repository, serta ZIP kode opsional. Solusi web dipilih karena dapat diakses serentak dari banyak perangkat, mempercayakan waktu dan otorisasi ke server, serta menyimpan bukti audit dalam satu basis data.

### 1.2 Identifikasi Masalah

| No | Masalah | Dampak | Kebutuhan terkait |
| ---: | --- | --- | --- |
| 1 | Waktu ujian dihitung di perangkat mahasiswa atau dicatat manual | Mahasiswa dapat memanipulasi waktu, sisa waktu berbeda antarperangkat, dan pengumpulan tetap diterima setelah batas | F-18, F-19, BR-07 |
| 2 | Kode ujian dibagikan lisan atau ditulis di papan dan sulit dirotasi | Kode bocor ke pihak lain, dosen tidak punya kendali akses saat ujian berlangsung | F-14, F-15, F-16, BR-06 |
| 3 | Kehadiran dicatat terpisah dari data ujian | Rekap kehadiran tidak sinkron dengan siapa yang benar-benar mulai atau terlambat | F-17, F-20, F-30, BR-08, BR-10 |
| 4 | Tautan hosting, repository, dan ZIP dikirim lewat pesan | Dosen kesulitan menilai, bukti karya tercampur, dan file ZIP dapat diakses publik | F-22, F-23, F-24, F-25, BR-11, BR-12 |
| 5 | Nilai dihitung manual dengan empat bobot berbeda | Total tidak konsisten, salah hitung, dan proses penilaian lambat | F-25, F-26, BR-13 |
| 6 | Catatan internal dosen dan daftar nilai mudah terlihat sebelum dipublikasikan | Privasi penilaian bocor dan mahasiswa dapat membandingkan nilai sebelum waktunya | F-27, F-28, F-29, BR-14 |
| 7 | Tidak ada pembatasan akses per peran dan kepemilikan data | Mahasiswa dapat membuka halaman dosen atau mengunduh file mahasiswa lain; dosen dapat mengubah kelas dosen lain | F-06, F-12, F-13, F-31, BR-02, BR-11 |
| 8 | Akun dosen dan reset password mahasiswa dikelola manual tanpa jejak | Akun ganda, password sementara tidak terganti, dan tindakan penting tidak dapat ditelusuri | F-12, F-13, F-30, F-32, BR-01, BR-15 |

### 1.3 Tujuan

1. Menyediakan satu portal ujian per kelas yang dapat diakses publik untuk informasi, lalu dibatasi untuk dosen dan mahasiswa.
2. Memastikan seluruh perhitungan waktu ujian, status terlambat, perpanjangan waktu, dan penguncian pengumpulan ditegakkan di server.
3. Menyediakan alur pengumpulan karya (judul, tautan hosting, tautan repository, ZIP privat opsional) yang konsisten dan dapat diperiksa dosen.
4. Menghitung nilai akhir secara otomatis dengan rubrik **45% Fungsionalitas, 20% Kualitas Kode, 20% UI/UX & Responsif, 15% Kreativitas** dan menjaga privasi catatan dosen.
5. Menyediakan rekap nilai Excel, audit tindakan penting, serta pembatasan akses berlapis yang dapat diuji secara otomatis.

### 1.4 Manfaat

| Aktor | Manfaat |
| --- | --- |
| Pengunjung publik | Mendapat informasi yang jelas tentang alur ujian, rubrik, aturan, dan tautan menuju login/registrasi |
| Dosen | Mengelola kelas, sesi ujian, kode acak, kehadiran, tambahan waktu, penilaian, publikasi nilai, dan ekspor tanpa pencatatan manual |
| Mahasiswa | Mendaftar dengan Kode Kelas, melihat sisa waktu server, mengirim karya, dan melihat nilai setelah dipublikasikan tanpa melihat catatan privat dosen |
| Institusi / kelas | Memiliki arsip data ujian dan audit log yang dapat ditelusuri serta alur penilaian yang seragam |

### 1.5 Ruang Lingkup

| Termasuk | Tidak termasuk |
| --- | --- |
| Beranda publik, login, registrasi mahasiswa, logout, ganti password | Pembayaran, invoice, atau gateway pembayaran |
| Manajemen kelas dan akun mahasiswa oleh dosen | Email transaksional, verifikasi email, reset password lewat email |
| Sesi ujian dengan kode acak, mode proyektor, timer server, rotasi kode, perpanjangan, penutupan | Aplikasi mobile native atau API publik terpisah |
| Kehadiran (`belum_mulai`, `hadir`, `terlambat`, `tidak_hadir`, `izin_sakit`), verifikasi, extra time | Presensi biometrik, wajah, atau verifikasi KTP |
| Pengumpulan tautan dan ZIP privat maksimal 10 MB | Penyimpanan objek cloud, antivirus, atau pemindaian malware eksternal |
| Penilaian rubrik, catatan privat, komentar mahasiswa, publikasi nilai | Forum diskusi, chat, atau sesi tanya jawab real-time |
| Export Excel per sesi dan audit log tindakan penting | Analitik pembelajaran lanjutan, rapor kampus, atau integrasi SIAKAD |
| Halaman error 403/404/500 dan header keamanan | Manajemen peran admin melalui antarmuka web |

### 1.6 Gambaran Umum Sistem

RUANG NGODING adalah aplikasi web monolitik berbasis **Laravel 13**, dirender dengan **Blade** dan **Tailwind CSS 4**, memakai **MySQL/MariaDB** sebagai basis data aplikasi, **Alpine.js** untuk interaksi ringan, dan **Vite 8** untuk build aset. Antarmuka menggunakan Bahasa Indonesia, zona waktu `Asia/Jakarta`, locale `id`, serta format tanggal Indonesia. Sistem memiliki **tiga aktor pengguna**: Pengunjung Publik (belum masuk), Dosen, dan Mahasiswa. Hanya Dosen dan Mahasiswa yang merupakan peran terautentikasi. Tidak ada peran administrator web; akun dosen dibuat melalui perintah Artisan `app:make-dosen`.

### 1.7 Pernyataan Kebutuhan (SRS)

| Jenis | Jumlah | Rentang ID |
| --- | ---: | --- |
| Kebutuhan fungsional (F) | 32 | `F-01`–`F-32` |
| Kebutuhan non-fungsional (NF) | 10 | `NF-01`–`NF-10` |
| Aturan bisnis (BR) | 15 | `BR-01`–`BR-15` |

Rincian setiap kebutuhan terdapat pada bagian 3–5. Penomoran ini tidak berubah pada dokumen rancangan, pengujian, dan laporan akhir.

## 2. Aktor dan Hak Akses

| Aktor | Deskripsi | Hak akses utama |
| --- | --- | --- |
| Pengunjung Publik | Belum login; membuka beranda, login, dan registrasi | Melihat informasi ujian, mendaftar sebagai mahasiswa dengan Kode Kelas, login |
| Dosen | Pengguna terautentikasi dengan `role=dosen`; dibuat lewat Artisan | Mengelola kelas miliknya, sesi ujian, kehadiran, extra time, penilaian, publikasi nilai, export, reset/hapus akun mahasiswa di kelasnya |
| Mahasiswa | Pengguna terautentikasi dengan `role=mahasiswa`; terdaftar pada satu kelas | Melihat sesi ujian kelasnya, mulai ujian, mengumpulkan karya, mengunduh ZIP miliknya, melihat nilai setelah publikasi |

Pembatasan akses diterapkan berlapis: middleware `auth` melindungi area terautentikasi, middleware `role:*` membatasi area per peran, Policy memeriksa kepemilikan/bahkan kelas yang sama, dan Form Request memvalidasi input. Pelanggaran peran atau kepemilikan menghasilkan respons **403** dengan halaman error konsisten; pengunjung yang belum login diarahkan ke halaman login.

## 3. Kebutuhan Fungsional

### 3.1 Modul Autentikasi, Akses, dan Halaman Publik

| ID | Kebutuhan | Aktor | Deskripsi | Kriteria penerimaan |
| --- | --- | --- | --- | --- |
| F-01 | Beranda publik | Pengunjung Publik | Menampilkan hero, rubrik empat aspek (45/20/20/15), tiga langkah ujian, aturan ujian, dan CTA masuk/daftar | `GET /` merespons 200 dan menampilkan teks `RUANG NGODING`, `EMPAT ASPEK`, dan `Masuk ke Portal` bagi guest |
| F-02 | Registrasi mahasiswa dengan Kode Kelas | Pengunjung Publik | Mendaftarkan akun mahasiswa dengan nama, NPM, Kode Kelas, password minimal 8 karakter dan konfirmasi | Data valid tersimpan dengan `role=mahasiswa` dan `kelas_id` sesuai Kode Kelas; NPM duplikat, Kode Kelas salah, atau input peran `dosen` ditolak/diabaikan |
| F-03 | Login NPM/email | Pengunjung Publik | Login memakai NPM (mahasiswa) atau email (dosen), password, dan opsi "Ingat saya" | Kredensial benar mengarah ke `/dashboard`; sesi diregenerasi; kredensial salah menampilkan "Kredensial tidak valid."; lebih dari 5 percobaan/menit dibatasi |
| F-04 | Logout | Dosen, Mahasiswa | Keluar dari akun setelah konfirmasi modal | Sesi diinvalidasi, token CSRF diregenerasi, pengguna dialihkan ke `/login` dan tidak dapat membuka area terproteksi |
| F-05 | Wajib ganti password sementara | Dosen, Mahasiswa | Pengguna dengan `must_change_password=true` diarahkan ke halaman ganti password sebelum mengakses halaman lain | Semua rute selain ganti password/logout dialihkan ke `/password/ganti`; password saat ini harus benar; password baru minimal 8 dan terkonfirmasi; setelah sukses flag menjadi false |
| F-06 | Pembatasan akses berbasis peran | Dosen, Mahasiswa | Middleware peran dan Policy menolak akses lintas peran atau lintas kepemilikan | Mahasiswa ke `/dosen` mendapat 403; dosen lain mengakses kelas/sesi dosen pemilik mendapat 403; guest ke area terproteksi diarahkan ke login |

### 3.2 Modul Manajemen Kelas oleh Dosen

| ID | Kebutuhan | Aktor | Deskripsi | Kriteria penerimaan |
| --- | --- | --- | --- | --- |
| F-07 | Dasbor kelas dosen | Dosen | Menampilkan daftar kelas milik dosen dengan status sesi open/tutup, Kode Kelas, jumlah mahasiswa, dan jumlah sesi | `GET /dosen` hanya menampilkan kelas milik dosen; state kosong menampilkan "Belum ada kelas." dan tombol "Buat Kelas Baru" |
| F-08 | Buat kelas | Dosen | Membuat kelas dengan nama dan mata kuliah; Kode Kelas dibuat otomatis berformat `KLS-XXXXXX` | Kelas tersimpan dengan `dosen_id` dari pengguna login, kode unik, dan redirect ke detail kelas dengan pesan kode kelas |
| F-09 | Detail kelas | Dosen pemilik | Menampilkan statistik kelas, aksi publikasi, panel buka ujian, riwayat sesi, dan tabel akun mahasiswa | Hanya dosen pemilik yang mendapat 200; statistik dan tabel menampilkan data kelas; kelas kosong menampilkan state kosong |
| F-10 | Ubah kelas | Dosen pemilik | Mengubah nama dan mata kuliah kelas tanpa mengubah Kode Kelas | `PUT /dosen/kelas/{kelas}` menyimpan perubahan; `class_code` tetap; dosen lain mendapat 403 |
| F-11 | Hapus kelas | Dosen pemilik | Menghapus kelas beserta sesi, attempt, submission, dan grade terkait setelah konfirmasi browser | `DELETE /dosen/kelas/{kelas}` menghapus kelas; redirect ke dasbor dosen dengan pesan "Kelas dihapus."; dosen lain mendapat 403 |
| F-12 | Reset password mahasiswa | Dosen pemilik kelas | Menghasilkan password sementara acak untuk mahasiswa di kelasnya dan memaksa ganti saat login | Password berubah, `must_change_password=true`, password sementara ditampilkan sekali di flash, dan audit `account.password_reset` tercatat; mahasiswa kelas lain ditolak 403 |
| F-13 | Hapus akun mahasiswa | Dosen pemilik kelas | Menghapus akun mahasiswa di kelasnya setelah konfirmasi | Akun hilang, audit `account.deleted` tercatat; dosen tidak dapat menghapus dosen lain atau mahasiswa kelas lain |

### 3.3 Modul Sesi Ujian

| ID | Kebutuhan | Aktor | Deskripsi | Kriteria penerimaan |
| --- | --- | --- | --- | --- |
| F-14 | Buka sesi ujian | Dosen pemilik | Membuka sesi dengan durasi 60/90/120/150 menit, menghasilkan kode `UAS-XXXXXX` acak, `opened_at`, `ends_at`, dan ambang terlambat 10 menit | Sesi status `open` tersimpan; `ends_at = opened_at + durasi`; membuka sesi kedua saat masih ada sesi open di kelas yang sama ditolak dengan pesan error |
| F-15 | Mode proyektor | Dosen pemilik | Menampilkan kode ujian besar, sisa waktu serentak kelas, dan tombol ganti kode, tambah 15 menit, serta tutup ujian | `GET /dosen/sesi/{session}/projector` menampilkan kode dan timer; hanya dosen pemilik yang mendapat 200 |
| F-16 | Rotasi kode, perpanjangan, dan penutupan sesi | Dosen pemilik | Merotasi kode ujian, menambah durasi/`ends_at`, dan menutup sesi | Rotasi mengganti kode dan mencatat audit `session.code_rotated`; perpanjangan menambah durasi dan `ends_at` serta audit `session.extended`; penutupan mengubah status `closed` dan audit `session.closed` |
| F-17 | Pemantauan ujian | Dosen pemilik | Menampilkan tabel mahasiswa kelas dengan kehadiran, jam mulai, status pengumpulan, extra time, nilai akhir, dan aksi penilaian; polling status setiap 12 detik | `GET /dosen/sesi/{session}/monitoring` menampilkan seluruh mahasiswa kelas; endpoint status JSON mengembalikan `status`, `remaining_seconds`, `counts.started/submitted/graded` dengan `Cache-Control: no-store`; hanya dosen pemilik |

### 3.4 Modul Ujian dan Kehadiran Mahasiswa

| ID | Kebutuhan | Aktor | Deskripsi | Kriteria penerimaan |
| --- | --- | --- | --- | --- |
| F-18 | Mulai ujian dengan kode | Mahasiswa | Mahasiswa kelas memasukkan kode ujian untuk memulai attempt; kode salah, sesi tutup, atau waktu habis ditolak | Kode benar membuat/menggunakan attempt, mengisi `started_at`, status `hadir` atau `terlambat`; kode salah atau waktu habis menghasilkan error 422; percobaan kode dibatasi 5 kali/menit |
| F-19 | Lobby dan timer server | Mahasiswa | Halaman ruang ujian menampilkan state belum mulai, aktif, atau terkunci; timer mengikuti sisa waktu server dan polling 12 detik | Mahasiswa hanya dapat membuka sesi kelasnya; timer tampil `HH:MM:SS`; saat sesi tutup/waktu habis form pengumpulan dinonaktifkan |
| F-20 | Kelola kehadiran | Dosen pemilik | Dosen dapat mengubah status kehadiran secara eksplisit dan menandai verifikasi tanpa mengubah status | Status tersimpan sesuai pilihan (`hadir`, `terlambat`, `tidak_hadir`, `izin_sakit`); tombol verifikasi hanya mengubah `attendance_verified_at` |
| F-21 | Tambah extra time | Dosen pemilik | Memberi tambahan menit per mahasiswa atau seluruh kelas pada sesi, termasuk mahasiswa yang belum mulai | Extra menit bertambah (1–240); tidak hilang saat mahasiswa mulai; sisa waktu efektif bertambah sesuai extra; hanya dosen pemilik |

### 3.5 Modul Pengumpulan Karya

| ID | Kebutuhan | Aktor | Deskripsi | Kriteria penerimaan |
| --- | --- | --- | --- | --- |
| F-22 | Kirim/perbarui tautan karya | Mahasiswa pemilik attempt | Mengirim judul web, link hosting, dan link repository selama sesi open dan waktu tersisa | Data tersimpan; pengguna lain mendapat 403; setelah waktu habis atau sesi tutup pengiriman ditolak 422; tautan harus diawali `http://` atau `https://` |
| F-23 | Unggah ZIP opsional privat | Mahasiswa pemilik attempt | Mengunggah file `.zip` maksimal 10 MB sebagai bukti kode; file disimpan di disk privat `local` dengan nama acak | File non-ZIP atau >10 MB ditolak; file valid tersimpan di `submissions/zip/` dengan nama acak; metadata nama asli dan ukuran tersimpan |
| F-24 | Unduh ZIP privat | Mahasiswa pemilik, Dosen pemilik kelas | Mengunduh ZIP melalui route ber-Policy | Pemilik dan dosen kelas mendapat file; mahasiswa lain mendapat 403; file hilang menghasilkan 404 |

### 3.6 Modul Penilaian, Publikasi, dan Nilai

| ID | Kebutuhan | Aktor | Deskripsi | Kriteria penerimaan |
| --- | --- | --- | --- | --- |
| F-25 | Form penilaian rubrik | Dosen pemilik kelas | Menampilkan data mahasiswa, tautan kiriman, empat input aspek 0–100, preview total, catatan privat, dan komentar mahasiswa | Halaman hanya untuk dosen pemilik; nilai kosong/di luar 0–100 ditolak validasi; preview dihitung di browser untuk tampilan |
| F-26 | Simpan/perbarui nilai | Dosen pemilik kelas | Server menghitung total berbobot 45/20/20/15 dan menyimpan satu nilai per attempt | Total `(0.45×fungsi)+(0.20×kode)+(0.20×uiux)+(0.15×kreatif)` dibulatkan 2 desimal; input ulang menimpa nilai lama; `dosen_note` tersimpan untuk dosen |
| F-27 | Publikasi nilai kelas | Dosen pemilik kelas | Menyalakan/menarik publikasi nilai kelas | Sebelum publikasi mahasiswa melihat halaman terkunci; setelah publikasi mahasiswa melihat nilai pribadi dan daftar kelas; status dapat ditarik kembali |
| F-28 | Lihat nilai mahasiswa | Mahasiswa | Menampilkan nilai pribadi, empat komponen, komentar dosen untuk mahasiswa, dan daftar nilai teman sekelas | Halaman terkunci bila kelas belum dipublikasikan; setelah publikasi nilai pribadi dan teman sekelas tampil; `dosen_note` tidak pernah muncul; hanya data kelas sendiri |
| F-29 | Export rekap Excel | Dosen pemilik kelas | Mengunduh rekap `.xlsx` per sesi berisi mahasiswa, kehadiran, jam, komponen nilai, total, tautan, dan komentar mahasiswa | Respons 200 dengan tipe spreadsheet dan nama file `.xlsx`; dosen lain mendapat 403; kolom catatan privat dosen tidak diekspor |

### 3.7 Modul Audit, Error, dan Administrasi Teknis

| ID | Kebutuhan | Aktor | Deskripsi | Kriteria penerimaan |
| --- | --- | --- | --- | --- |
| F-30 | Audit log tindakan penting | Sistem, Dosen | Mencatat pembukaan sesi, rotasi kode, perpanjangan, penutupan, reset password, dan penghapusan akun | Tabel `audit_logs` berisi `actor_id`, `action`, `auditable_type`, `auditable_id`, dan `meta` untuk setiap tindakan tersebut |
| F-31 | Halaman error konsisten | Semua | Halaman 403, 404, dan 500 memakai layout aplikasi yang sama, Bahasa Indonesia, dan tautan kembali ke beranda | Akses lintas peran menampilkan 403 dengan teks "AKSES DITOLAK"; URL tidak dikenal menampilkan 404 "TIDAK DITEMUKAN"; error server menampilkan 500 "GANGGUAN SERVER" |
| F-32 | Buat akun dosen via Artisan | Dosen/operator teknis | Akun dosen hanya dibuat lewat perintah `app:make-dosen`, bukan form publik | Perintah membuat pengguna `role=dosen`; email duplikat atau password <8 ditolak; tidak ada rute publik untuk membuat dosen |

## 4. Kebutuhan Non-Fungsional

| ID | Kategori | Kebutuhan | Cara verifikasi |
| --- | --- | --- | --- |
| NF-01 | Performa | Halaman utama dan halaman daftar merespons wajar (<2 detik pada data demo lokal); polling status ringan setiap 12 detik; relasi dimuat eager untuk menghindari N+1 | Ukur waktu respons halaman utama/daftar di lokal; periksa query pada dasbor/monitoring |
| NF-02 | Keamanan autentikasi | Password di-hash (bcrypt), sesi diregenerasi saat login, diinvalidasi saat logout, CSRF aktif, percobaan login dan kode ujian dibatasi 5 kali/menit | Test `AuthTest`, `SecurityTest`; periksa hash di database |
| NF-03 | Otorisasi & privasi | Middleware `auth` + `role:*`, Policy kepemilikan, pemilihan kolom eksplisit agar `dosen_note` tidak keluar ke mahasiswa/export | Test 403 lintas peran/IDOR; `assertDontSee('RAHASIA_DOSEN')`; periksa query `Mahasiswa\NilaiController` |
| NF-04 | Validasi & upload | Semua input tulis divalidasi Form Request; URL hanya `http`/`https`; ZIP hanya `.zip` maks 10 MB, disimpan privat dengan nama acak | Test validasi; pemeriksaan file di disk `local`; coba unggah file non-ZIP |
| NF-05 | Header keamanan | Respons memuat `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, CSP, dan HSTS saat HTTPS; CSP produksi tidak memberi origin lokal | Test `SecurityTest`; periksa header via curl/browser |
| NF-06 | Usability | Alur utama maksimal 5 langkah (daftar/login → masukkan kode → kirim karya); pesan error Bahasa Indonesia jelas; aksi destruktif meminta konfirmasi; flash sukses tampil | UAT black-box tiap peran; pemeriksaan label UI |
| NF-07 | Kompatibilitas & responsif | Didukung Chrome/Firefox/Edge versi terbaru; tata letak rapi pada 375, 768, dan 1280 px; tabel lebar dapat discroll horizontal | Screenshot 375/768/1280; cek `overflow-x-auto` pada tabel |
| NF-08 | Reliabilitas & konsistensi | Operasi multi-tabel (mulai ujian, pengumpulan) memakai transaksi database; unique index mencegah duplikasi; waktu mengacu jam server; seeder demo menolak production | Test duplikasi, transaksi, dan seeder; periksa constraint migrasi |
| NF-09 | Maintainability & testability | Struktur MVC + service + policy + Form Request; named route; test PHPUnit 12 dan Laravel Pint; build aset Vite | `php artisan test --compact`; `vendor/bin/pint`; `npm run build` |
| NF-10 | Aksesibilitas & lokalisasi | Bahasa Indonesia, `lang="id"`, `Asia/Jakarta`, format tanggal Indonesia; kontras AA; fokus keyboard terlihat; label form dan tombol memiliki teks jelas | Pemeriksaan manual keyboard/screen reader; screenshot; cek locale/timezone |

## 5. Aturan Bisnis

| ID | Aturan | Alasan | Modul penegak | Kebutuhan terkait |
| --- | --- | --- | --- | --- |
| BR-01 | Satu NPM hanya boleh memiliki satu akun mahasiswa | Mencegah akun ganda dan menjaga integritas nilai | Unique index `users.npm` + `RegisterRequest` | F-02 |
| BR-02 | Registrasi publik selalu menghasilkan peran `mahasiswa`; `role` tidak dapat diisi lewat mass assignment; akun dosen hanya dibuat lewat Artisan | Mencegah eskalasi hak akses | `$fillable` model `User`, `RegisterRequest::registerUser`, `MakeDosen` | F-02, F-06, F-32 |
| BR-03 | Mahasiswa hanya dapat mendaftar dengan Kode Kelas yang benar-benar ada; Kode Kelas dibuat acak dan unik | Memastikan mahasiswa masuk kelas yang tepat | `RegisterRequest::withValidator`, unique `kelas.class_code`, `ExamCodeService` | F-02, F-08 |
| BR-04 | Kode Kelas tidak berubah saat kelas diubah | Menjaga kode yang sudah dibagikan tetap valid | `KelasController::update` hanya mengubah `name` dan `subject` | F-10 |
| BR-05 | Satu kelas hanya boleh memiliki satu sesi ujian berstatus `open` pada satu waktu | Mencegah kebingungan kode/waktu dan duplikasi sesi | `SessionController::open` + pengecekan sesi open | F-14 |
| BR-06 | Kode ujian harus cocok dengan kode sesi (tidak peka huruf besar/kecil), berformat acak `UAS-XXXXXX`, dan kode lama langsung tidak berlaku setelah rotasi | Mengendalikan akses mulai ujian | `ExamTimerService::start`, `ExamSessionPolicy`, `SessionController::rotate` | F-14, F-15, F-16, F-18 |
| BR-07 | Semua batas waktu dihitung server; `ends_at` ditambah extra time per attempt; mulai ditolak bila sisa waktu ≤ 0; pengumpulan ditolak bila waktu habis atau sesi ditutup | Mencegah manipulasi waktu dan menjaga keadilan | `ExamSession::remainingSecondsFor`, `ExamTimerService`, `ExamAttemptPolicy` | F-18, F-19, F-21, F-22 |
| BR-08 | Mahasiswa yang mulai lebih dari 10 menit setelah `opened_at` ditandai `terlambat`, tetap mendapat sisa waktu bila masih ada | Mencatat kehadiran secara objektif | `ExamSession::isLateNow`, `ExamTimerService::start` | F-18, F-20 |
| BR-09 | Extra time dapat diberikan per mahasiswa atau seluruh kelas, termasuk sebelum mahasiswa mulai, dan tidak hilang saat mulai | Menangani kendala teknis atau izin khusus secara adil | `MonitoringController::extraTime`, `extraTimeClass`, `ExamTimerService::start` | F-21 |
| BR-10 | Verifikasi kehadiran hanya mengubah penanda `attendance_verified_at`; status kehadiran hanya berubah lewat aksi eksplisit dosen | Menghindari status "Hadir" palsu akibat verifikasi | `MonitoringController::verify`, `setAttendance` | F-20 |
| BR-11 | Dosen hanya mengakses kelas/sesi/attempt miliknya; mahasiswa hanya mengakses sesi/attempt kelasnya sendiri; unduhan ZIP hanya untuk pemilik atau dosen kelas | Mencegah IDOR dan kebocoran data | `KelasPolicy`, `ExamSessionPolicy`, `ExamAttemptPolicy`, `SubmissionPolicy` | F-06, F-09–F-13, F-17, F-24, F-28 |
| BR-12 | Pengumpulan hanya oleh pemilik attempt saat sesi open dan waktu tersisa; URL wajib `http`/`https`; ZIP hanya `.zip` maks 10 MB dan disimpan privat | Mencegah penyalahgunaan tautan dan file | `SubmissionRequest`, `PengumpulanController`, `ExamTimerService::submit` | F-22, F-23, F-24 |
| BR-13 | Nilai akhir selalu dihitung server dengan bobot 45/20/20/15, setiap komponen 0–100; satu attempt hanya punya satu nilai dan nilai dapat diperbarui | Menjamin konsistensi dan keadilan penilaian | `GradeRequest`, `GradingService`, unique `grades.exam_attempt_id` | F-25, F-26 |
| BR-14 | Nilai kelas hanya terlihat setelah dosen memublikasikan; `dosen_note` selalu privat dan tidak pernah dikirim ke tampilan mahasiswa maupun export; mahasiswa hanya melihat daftar teman sekelas | Melindungi privasi dan mencegah perbandingan dini | `Kelas::is_published`, `Mahasiswa\NilaiController`, `RekapKelasExport` | F-27, F-28, F-29 |
| BR-15 | Reset password mahasiswa menghasilkan password sementara acak dan memaksa ganti saat login; penghapusan kelas/akun berdampak pada data terkait dan seluruh aksi penting dicatat di audit log; dosen tidak dapat menghapus sesama dosen | Menjaga keamanan akun dan akuntabilitas | `AkunController`, `EnsurePasswordChanged`, `AuditLog`, foreign key constraint | F-04, F-05, F-11, F-12, F-13, F-30 |

## 6. Entitas Data dan Relasi

| Entitas | Fungsi | Atribut kunci | Relasi dan kardinalitas | Kunci bisnis unik |
| --- | --- | --- | --- | --- |
| User | Akun pengguna (dosen/mahasiswa) | `id`, `name`, `email` (nullable), `npm` (nullable), `role`, `kelas_id`, `password`, `must_change_password` | User (dosen) 1—N Kelas; User (mahasiswa) N—1 Kelas; User 1—N ExamAttempt; User 1—N Grade sebagai `graded_by`; User 1—N AuditLog sebagai aktor | `email` unik (bila diisi), `npm` unik (bila diisi) |
| Kelas | Kelas mata kuliah yang diampu dosen | `id`, `dosen_id`, `name`, `subject`, `class_code`, `is_published` | Kelas N—1 User(dosen); Kelas 1—N User(mahasiswa); Kelas 1—N ExamSession | `class_code` unik |
| ExamSession | Sesi ujian pada kelas | `id`, `kelas_id`, `exam_code`, `duration_minutes`, `status`, `opened_at`, `ends_at`, `late_threshold_minutes` | ExamSession N—1 Kelas; ExamSession 1—N ExamAttempt | Tidak ada unique kode ujian; aturan satu sesi open per kelas ditegakkan aplikasi |
| ExamAttempt | Keikutsertaan mahasiswa pada sesi | `id`, `exam_session_id`, `user_id`, `started_at`, `attendance_status`, `attendance_verified_at`, `extra_minutes` | ExamAttempt N—1 ExamSession; N—1 User; 1—1 Submission; 1—1 Grade | Pasangan `(exam_session_id, user_id)` unik |
| Submission | Karya yang dikumpulkan mahasiswa | `id`, `exam_attempt_id`, `title`, `live_url`, `repo_url`, `zip_path`, `zip_original_name`, `zip_size`, `submitted_at` | Submission N—1 ExamAttempt | `exam_attempt_id` unik |
| Grade | Nilai rubrik satu attempt | `id`, `exam_attempt_id`, `fungsi`, `kode`, `uiux`, `kreatif`, `total`, `dosen_note`, `student_comment`, `graded_by` | Grade N—1 ExamAttempt; N—1 User(dosen) | `exam_attempt_id` unik |
| AuditLog | Jejak tindakan penting | `id`, `actor_id`, `action`, `auditable_type`, `auditable_id`, `meta` | AuditLog N—1 User (aktor, nullable) | Tidak ada; index `(auditable_type, auditable_id)` |

Relasi utama: satu dosen memiliki banyak kelas; satu kelas memiliki banyak mahasiswa dan banyak sesi; satu sesi memiliki banyak attempt; satu attempt memiliki paling banyak satu submission dan satu grade; satu pengguna menghasilkan banyak audit log. Detail kolom dan constraint ada di dokumen 02.

## 7. Alur Proses Utama

### 7.1 Registrasi dan Login

1. Pengunjung membuka beranda dan memilih **Daftar Mahasiswa**.
2. Pengunjung mengisi nama, NPM, Kode Kelas dari dosen, password, dan konfirmasi password.
3. Sistem memvalidasi NPM unik, format NPM, Kode Kelas ada, dan password minimal 8 karakter. Jika gagal, error tampil di dekat field. *(Gagal: NPM ganda, Kode Kelas salah, password tidak cocok)*
4. Sistem membuat pengguna dengan `role=mahasiswa` dan langsung login, lalu mengalihkan ke dasbor mahasiswa.
5. Pengguna yang sudah punya akun masuk lewat halaman login memakai NPM (mahasiswa) atau email (dosen).
6. Sistem memeriksa kredensial dan batas percobaan. Jika salah, pesan umum "Kredensial tidak valid." ditampilkan tanpa membocorkan akun. *(Gagal: kredensial salah, terlalu banyak percobaan)*
7. Jika `must_change_password=true`, sistem mengalihkan ke halaman ganti password; setelah berhasil, pengguna diarahkan ke dasbor sesuai peran.

### 7.2 Alur Transaksi Inti Ujian Mahasiswa

1. Dosen membuka sesi ujian pada kelas sehingga kode `UAS-XXXXXX` tampil di mode proyektor.
2. Mahasiswa login dan diarahkan ke ruang ujian kelasnya. Bila sesi open, tampil lobi **MASUKKAN KODE UJIAN**.
3. Mahasiswa memasukkan kode dari proyektor, lalu menekan **Mulai Ujian Sekarang**.
4. Server memeriksa sesi open, kecocokan kode, dan sisa waktu; sistem membuat attempt dengan `started_at` dan status `hadir` atau `terlambat`. *(Gagal: kode salah, waktu habis, sesi tutup, percobaan berlebih)*
5. Mahasiswa melihat timer server dan mengisi **Judul Web**, **Link Web Hosting**, **Link Repository**, serta **File ZIP Kode** opsional (maks. 10 MB), lalu menekan **Kumpulkan / Perbarui**.
6. Server memeriksa kepemilikan attempt, status sesi, sisa waktu, URL `http`/`https`, dan file ZIP sebelum menyimpan. *(Gagal: waktu habis, sesi ditutup, URL tidak aman, file bukan ZIP/terlalu besar)*
7. Mahasiswa dapat memperbarui tautan selama waktu tersisa; setelah waktu habis form terkunci dan data terakhir tetap tersimpan.

### 7.3 Alur Pengelolaan, Penilaian, dan Verifikasi oleh Dosen

1. Dosen membuat kelas, menyalin Kode Kelas, lalu membagikannya kepada mahasiswa. *(Gagal: field kosong)*
2. Dosen membuka sesi ujian, memantau tabel mahasiswa, mengubah status kehadiran secara eksplisit, serta menandai verifikasi atau memberi extra time. *(Gagal: dosen lain mencoba mengakses → 403)*
3. Setelah mahasiswa mengumpulkan, dosen membuka form penilaian, mengisi empat aspek 0–100, catatan privat, dan komentar mahasiswa, lalu menekan **Simpan Nilai**. Total dihitung ulang di server.
4. Dosen menekan **Publikasikan Nilai Kelas** di detail kelas agar mahasiswa dapat melihat nilai pribadi dan daftar nilai kelas; tombol yang sama menarik publikasi.
5. Dosen dapat mengunduh **Export Excel (.xlsx)** per sesi untuk rekap di luar aplikasi.

## 8. Matriks Aktor terhadap Fitur

| Modul / Fitur | Pengunjung Publik | Dosen | Mahasiswa |
| --- | :---: | :---: | :---: |
| Beranda publik dan informasi rubrik | ✓ | ✓ | ✓ |
| Registrasi mahasiswa dengan Kode Kelas | ✓ | — | — |
| Login / logout / ganti password | ✓ (login) | ✓ | ✓ |
| Dasbor dan manajemen kelas | — | ✓ | — |
| Buka sesi, mode proyektor, rotasi kode, perpanjangan, tutup sesi | — | ✓ | — |
| Pemantauan, kehadiran, verifikasi, extra time | — | ✓ | — |
| Mulai ujian dan melihat timer server | — | — | ✓ |
| Pengumpulan tautan dan ZIP privat | — | — (unduh bila pemilik kelas) | ✓ |
| Penilaian rubrik dan publikasi nilai | — | ✓ | — |
| Melihat nilai pribadi dan daftar kelas | — | — | ✓ (setelah publikasi) |
| Export Excel per sesi | — | ✓ | — |
| Audit log | — | ✓ (tidak ada UI khusus) | — |

## 9. Kesenjangan dan Rekomendasi

Kesenjangan antara kondisi ideal dan cakupan saat ini: belum ada antarmuka khusus untuk membaca audit log, belum ada pemulihan password mandiri lewat email, belum ada pagination karena data kelas masih kecil, belum ada modal konfirmasi untuk semua aksi destruktif selain kelas/akun/logout, dan belum ada antrean/notifikasi real-time selain polling 12 detik. Rekomendasi pengembangan berikutnya (di luar cakupan saat ini):

1. Menambahkan halaman rekap audit log untuk dosen/operator.
2. Menambahkan fitur unduh arsip ZIP seluruh kelas dan pemindaian malware.
3. Menambahkan impor daftar mahasiswa atau sinkronisasi SIAKAD.
4. Menambahkan pagination dan filter pada daftar kelas/sesi jika data membesar.
5. Menambahkan dukungan pengumuman nilai lewat email atau notifikasi dalam aplikasi.

## 10. Ringkasan Prioritas

| Prioritas | Kebutuhan | Keterangan |
| --- | --- | --- |
| Wajib (Must) | F-01–F-06, F-08–F-09, F-11, F-14–F-29, F-31–F-32 | Inti autentikasi, ujian, pengumpulan, penilaian, privasi, dan keamanan |
| Sebaiknya (Should) | F-07, F-10, F-12, F-13, F-30 | Manajemen kelas/akun yang mendukung operasional dan akuntabilitas |
| Bisa nanti (Could) | Rekomendasi bagian 9 (audit UI, arsip ZIP kelas, SIAKAD, pagination, notifikasi) | Ditinggalkan di luar ruang lingkup versi ini |

## 11. Asumsi dan Penyimpangan

1. **Domain dan nama proyek** diturunkan dari source code: **RUANG NGODING**, portal ujian akhir praktik ngoding per kelas. URL lokal efektif yang digunakan adalah `http://ruangcoding.test` (konteks Herd); `.env.example` diselaraskan ke URL tersebut. Email demo dosen tetap `dosen@ruangngoding.test` agar cocok dengan seeder.
2. **Jumlah peran**: standar proyek menyarankan tiga peran terautentikasi, tetapi source code yang sudah ada hanya memiliki dua peran terautentikasi (`dosen`, `mahasiswa`) plus pengunjung publik. Keputusan: mempertahankan source code dan mencatat peran teknis Artisan (`app:make-dosen`) sebagai jalur administrasi, bukan peran web baru.
3. **Tidak ada transaksi uang, email transaksional, atau aplikasi mobile** karena tidak ada di source code dan tidak diminta.
4. **ZIP opsional** tetap termasuk karena sudah diimplementasikan sebagai bukti kode privat; batas 10 MB dan format `.zip` mengikuti validasi yang ada.
5. **Skala data** diasumsikan satu kelas berisi puluhan mahasiswa; karena itu pagination belum diperlukan, tetapi query utama tetap memakai eager loading.
6. **Peran dosen** dibuat dengan `app:make-dosen` atau seeder lokal (`DemoLocalSeeder`, ditolak di production). Tidak ada antarmuka publik untuk membuat dosen.
7. **Format tampilan** mengikuti tema visual yang sudah ada (kraft/paper/ink/volt); detail desain dicatat di `DESIGN.md`, bukan di dokumen kebutuhan ini.
