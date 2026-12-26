# Tahap 03 — Desain UI/UX — EventRuangCoding

| Atribut | Keterangan |
| --- | --- |
| Proyek | **EventRuangCoding** |
| Versi dokumen | `2.0` (versi domain event) |
| Tanggal | 23 Desember 2026 |
| Status | `Final` |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi utama | `resources/views/**`, `resources/css/app.css`, `resources/js/app.js`, `DESIGN.md`, `docs/03_Desain_UI_UX/Wireframe/index.md` |
| URL lokal | `http://ruangcoding.test` |

Dokumen ini menjelaskan desain antarmuka **versi event** yang benar-benar diterapkan pada source code. Acuan kebenaran tampilan adalah Blade view di `resources/views/`, token di `resources/css/app.css`, dan perilaku interaksi di `resources/js/app.js`.

## Ringkasan Arah Desain

| Aspek | Isi |
| --- | --- |
| Nama tema | **Kraft Editorial** |
| Mood | tegas, editorial, praktis |
| Palet utama | `kraft #C4A57B`, `kraftdark #A68459`, `paper #F7F5F0`, `ink #141210`, `volt #DDF216` |
| Semantik | sukses = `volt #DDF216`, peringatan = `amber-400 #FBBF24`, bahaya = `rose-700 #BE123C` |
| Font | Display **Anton**, body **Plus Jakarta Sans**, mono **JetBrains Mono** (lokal via `@fontsource`) |
| Bentuk | Sudut tajam (radius 0), border 2 px `ink`, hard shadow offset 2/4/6 px |
| Navigasi | Header sticky tanpa sidebar; aksi kontekstual di dalam halaman |
| Identitas | Wordmark `EVENT` + blok volt `RUANGCODING` |

Arah desain dipertahankan dari tema Kraft Editorial: kontras tinggi agar kode check-in `CHK-XXXXXX`, tiket `TIX-XXXXXXXX`, kode event `EVT-XXXXXX`, timer, dan tabel monitoring terbaca jelas dari layar proyektor maupun perangkat mobile. Aksen `volt` dipakai tunggal untuk fokus utama (tombol primer, kode check-in, badge status aktif).

> Catatan: [`DESIGN.md`](../../DESIGN.md) tetap menjadi rujukan tema **Kraft Editorial**, tetapi beberapa contoh komponen di dalamnya masih memuat istilah domain lama dan perlu diselaraskan pada pembaruan terpisah. Sumber token aktual adalah `resources/css/app.css`.

## Artefak Tahap 03

| Artefak | Lokasi | Keterangan |
| --- | --- | --- |
| Token & tema | [`resources/css/app.css`](../../resources/css/app.css) | `@theme` Tailwind CSS 4: font lokal, `--color-kraft/kraftdark/paper/ink/volt`, alias semantik, `--shadow-hard*`, fokus global |
| Perilaku interaksi | [`resources/js/app.js`](../../resources/js/app.js) | Alpine.js, polling 12 detik `[data-poll-url]`, timer `[data-server-timer]`, tombol salin `[data-copy]` |
| Layout global | [`resources/views/layouts/app.blade.php`](../../resources/views/layouts/app.blade.php) | Header sticky, flash, footer, skip link, modal logout, splash |
| Splash | [`resources/views/partials/splash.blade.php`](../../resources/views/partials/splash.blade.php) | Animasi pembuka sekali per sesi peramban (`sessionStorage`), dapat dilewati dengan klik, menghormati `prefers-reduced-motion` |
| Wireframe | [`Wireframe/index.md`](Wireframe/index.md) | Folder berisi 17 SVG **arsip sebelum konversi**; belum digambar ulang untuk domain event |
| Screenshot | `Screenshot/` | 23 PNG **arsip tampilan sebelum konversi**; belum diperbarui untuk EventRuangCoding dan tidak dipakai sebagai bukti UI saat ini |

## Prinsip Tampilan Event

1. **Header sticky** memuat wordmark `EVENT` + `RUANGCODING`, tautan `Katalog Event`, tautan `Dashboard` (saat login), pill nama + badge peran (`PENYELENGGARA` / `PESERTA`), dan tombol `Keluar` (dengan modal konfirmasi). Pengunjung publik melihat `Katalog Event` dan `Masuk`.
2. **Satu aksen per layar**: tombol primer memakai `bg-volt hover:bg-lime-300 border-2 border-ink shadow-hard-sm`; aksi sekunder memakai `bg-paper`/`bg-white`; aksi di panel gelap memakai `bg-ink text-paper` atau `border-paper`.
3. **Panel gelap `bg-ink`** dipakai untuk CTA pendaftaran di detail event, tiket digital, layar proyektor, header form skor, dan panel skor akhir.
4. **Badge status** selalu berteks: status event (`Pendaftaran Dibuka`, `Sedang Berlangsung`, `Selesai`, `Dibatalkan`, `Draft`), kehadiran (`Belum Hadir`, `Hadir`, `Terlambat`, `Tidak Hadir`, `Izin`), pendaftaran (`Terkonfirmasi`, `Dibatalkan`), check-in (`OPEN`/`CLOSED`, `CHECK-IN OPEN`, `Check-in Dibuka`).
5. **Label teknis** memakai `font-mono uppercase` dengan awalan `//` (mis. `// KATALOG_EVENT`, `// PANEL_PENYELENGGARA`, `// LAYAR_CHECK_IN`, `// PENILAIAN_JURI`).
6. **Heading** memakai `font-display uppercase`, sedangkan isi tabel/paragraf memakai Plus Jakarta Sans.
7. **Tanpa sidebar dan tanpa CDN**; semua font dan skrip dibundel melalui Vite.

## Peta Halaman dan State

| Halaman / State | Rute | View | Aktor | Elemen UI utama | State khusus |
| --- | --- | --- | --- | --- | --- |
| Beranda | `GET /` | `landing.blade.php` | Publik | Hero `TEMUKAN EVENT CODINGMU.`, 3 stat card (`Event Publik`, `Peserta Aktif`, `Kompetisi`), 3 kartu alur, seksi `EVENT UNGGULAN` (maks. 3), daftar 6 kategori, CTA gelap | Empty state `Belum ada event yang dipublikasikan.`; tombol CTA berubah sesuai status login |
| Katalog Event | `GET /events` | `events/index.blade.php` | Publik | Form filter `q` (judul/lokasi/kategori) + `category`, tombol `Terapkan Filter`, tombol `Reset`, grid kartu event (kategori, status, judul, ringkasan, jadwal, lokasi, peserta/kuota, penyelenggara, `Lihat Detail`) | `0 event ditemukan`; empty state `Event tidak ditemukan.` |
| Detail Event | `GET /events/{slug}` | `events/show.blade.php` | Publik | Breadcrumb, kartu judul + badge kategori/status/kompetisi/mode + kode event, grid informasi (mulai, selesai, lokasi, batas pendaftaran, kuota, batas karya bila kompetisi), papan peringkat bila hasil dipublikasikan, panel pendaftaran gelap, catatan peserta | Pengunjung: ajakan masuk/daftar. Peserta belum daftar: tombol `Daftar Event Sekarang`/`Daftar Ulang Sekarang`. Peserta terdaftar: badge `TERDAFTAR`, kode `TIX-XXXXXXXX`, tombol `Buka Tiket Digital`. Pendaftaran tutup: pesan ditutup. Penyelenggara: tautan ke dasbor. Error pendaftaran tampil di panel gelap. Event tidak publik → 404 |
| Login | `GET /login` | `auth/login.blade.php` | Guest | Kartu auth paper + header ink, field `Email / NPM (Peserta)`, password, `Ingat saya`, tombol volt `Masuk ke EventRuangCoding`, tautan ke registrasi | Error validasi di bawah field (`text-rose-700`), pesan rate limit |
| Registrasi Peserta | `GET /register` | `auth/register.blade.php` | Guest | Kartu auth, header volt `DAFTAR PESERTA`, field nama, email, NPM/ID opsional (6–20 digit), password min. 8, konfirmasi, tombol `Daftar & Masuk` | Informasi satu akun untuk banyak event; error di bawah field |
| Ganti Password Wajib | `GET /password/ganti` | `auth/password-change.blade.php` | Auth dengan flag `must_change_password` | Header ink `WAJIB GANTI PASSWORD`, banner volt/30, field password saat ini, password baru, konfirmasi, tombol simpan | Middleware `EnsurePasswordChanged` mengalihkan semua rute lain ke halaman ini |
| Dasbor Penyelenggara | `GET /penyelenggara` | `penyelenggara/dashboard.blade.php` | Penyelenggara | Header panel + tombol `+ Buat Event Baru`, 4 stat card (`Total Event`, `Peserta Terdaftar`, `Sudah Check-in`, `Check-in Aktif`), grid kartu event (kategori, status, jadwal, mode, kode event, jumlah peserta/check-in/karya, badge `CHECK-IN OPEN`) | Empty state `Belum ada event.` + arahan tombol |
| Buat Event | `GET /penyelenggara/event/create` | `penyelenggara/event/create.blade.php` + `_form.blade.php` | Penyelenggara | Form: judul, kategori, mode, lokasi/platform, deskripsi, waktu mulai/selesai, batas pendaftaran, kuota, status (`draft`/`published`), blok kompetisi dengan toggle Alpine dan field batas karya | `x-show="competition"` menampilkan batas pengumpulan; info kode `EVT-XXXXXX` dibuat otomatis; error validasi per field |
| Edit Event | `GET /penyelenggara/event/{event}/edit` | `penyelenggara/event/edit.blade.php` + `_form.blade.php` | Penyelenggara pemilik | Pola sama dengan buat event + kode event di header | Semua status tersedia; `slug` dan `event_code` tidak diubah; old input & error |
| Kelola Event | `GET /penyelenggara/event/{event}` | `penyelenggara/event/show.blade.php` | Penyelenggara pemilik | Aksi `Lihat Halaman Publik` (bila publik), `Edit Event`, tombol terbitkan/tarik draft/status terkunci; 4 stat card; panel check-in (kode besar, timer server, tombol `Buka Layar Proyektor`, `Monitoring`, `Ganti Kode`, `+15 Menit`, `Tutup Check-in Sekarang`; atau form buka check-in durasi + ambang terlambat); panel aksi cepat (`Monitoring`, `Unduh Rekap Excel`, publikasi/tarik hasil kompetisi, hapus event); tabel peserta terkonfirmasi dengan ubah kehadiran, verifikasi, karya/skor, beri/edit skor, reset password, batalkan | Polling status + timer saat check-in terbuka; error validasi berkas di atas halaman; konfirmasi browser untuk hapus event dan batal pendaftaran |
| Layar Proyektor Check-in | `GET /penyelenggara/event/{event}/projector` | `penyelenggara/checkin/projector.blade.php` | Penyelenggara pemilik | Panel `bg-ink` penuh, badge `// LAYAR_CHECK_IN`, judul event, kode `CHK-XXXXXX` besar (`font-display text-6xl sm:text-8xl`), timer `data-server-timer`, 2 stat card (peserta terdaftar, sudah check-in), tombol `Ganti Kode`, `Tambah 15 Menit`, `Tutup Check-in` | State `CHECK-IN DITUTUP` dengan tombol ke panel; polling 12 detik memperbarui timer tanpa reload |
| Monitoring Kehadiran & Karya | `GET /penyelenggara/event/{event}/monitoring` | `penyelenggara/monitoring/index.blade.php` | Penyelenggara pemilik | Header event + statistik ringkas, tombol `Unduh Excel` dan `Panel Event`, tabel lebar `min-w-[980px]` berisi peserta, tiket, badge kehadiran + form ubah status, waktu check-in, tombol verifikasi, karya/skor, aksi skor/ZIP/batal | Polling status + timer saat check-in terbuka; empty state `Belum ada peserta terdaftar.`; catatan verifikasi tidak mengubah status |
| Form Skor Juri | `GET /penyelenggara/registrasi/{registration}/skor` | `penyelenggara/skor/form.blade.php` | Penyelenggara pemilik | Panel karya peserta (judul, deskripsi, link demo, repo, unduh ZIP, waktu kirim), panel form skor dengan badge skor saat ini, 4 input skala 0–100 (`Inovasi 25%`, `Fungsionalitas 35%`, `Kualitas Kode 20%`, `Presentasi & Dampak 20%`), rumus, textarea `Umpan Balik untuk Peserta`, textarea `Catatan Privat Juri`, tombol `Simpan Skor`/`Batal` | Jika peserta belum mengirim karya, panel menampilkan peringatan namun skor tetap dapat disimpan; error ringkasan di atas form; halaman 404 untuk event non-kompetisi |
| Dasbor Peserta | `GET /peserta` | `peserta/dashboard.blade.php` | Peserta | Sapaan, tombol `Cari Event Baru` dan `Hasil Kompetisi`, grid tiket aktif (kategori, status event, jadwal, lokasi, kode tiket, badge kehadiran, info karya, `Buka Tiket`, badge `Check-in Dibuka`, tombol batalkan), riwayat pembatalan dengan tombol `Daftar Ulang`, rekomendasi event (maks. 3) | Empty state tiket `Belum ada tiket aktif.`; empty state rekomendasi; pembatalan memakai konfirmasi browser |
| Tiket Digital & Check-in | `GET /peserta/tiket/{registration}` | `peserta/tiket/show.blade.php` | Peserta pemilik | Kartu tiket gelap dengan header volt, judul event, jadwal, lokasi, status pendaftaran/kehadiran/kompetisi, kode tiket + tombol `Salin Kode`; panel check-in (input `CHK-XXXXXX`, tombol `Check-in Sekarang`, status belum dibuka, atau `CHECK-IN BERHASIL`); panel pengumpulan karya untuk kompetisi (form judul, deskripsi, `live_url`, `repo_url`, ZIP opsional; atau state terkunci); aside hasil penilaian bila dipublikasikan, info event, tombol batal pendaftaran | Polling status saat check-in terbuka; timer `data-server-timer`; hasil terkunci menampilkan `HASIL MASIH TERKUNCI`; setelah publikasi menampilkan skor akhir + 4 komponen + umpan balik tanpa catatan privat; error berkas ditampilkan di atas |
| Hasil Kompetisi | `GET /peserta/hasil` | `peserta/hasil/index.blade.php` | Peserta | Header `SKOR & PAPAN PERINGKAT`, kartu per kompetisi yang sudah dipublikasikan: skor pribadi + peringkat + 4 komponen + umpan balik, tabel papan peringkat (rank, peserta, skor akhir) dengan baris `ANDA` | Empty state `Belum ada hasil yang dipublikasikan.`; karya belum dinilai menampilkan pesan khusus; peserta tanpa skor tetap melihat papan peringkat |
| Error 403 | kondisi otorisasi | `errors/403.blade.php` | Semua | Kartu error paper + badge `ERROR // 403`, judul `AKSES DITOLAK`, CTA `Kembali ke Beranda` | Layout global tetap dipakai |
| Error 404 | rute/data tidak ditemukan | `errors/404.blade.php` | Semua | Badge `ERROR // 404`, judul `TIDAK DITEMUKAN`, CTA | — |
| Error 500 | kegagalan server | `errors/500.blade.php` | Semua | Badge `ERROR // 500`, judul `GANGGUAN SERVER`, CTA | — |

Catatan: `resources/views/welcome.blade.php` adalah sisa bawaan Laravel dan tidak dirutekan; jangan dijadikan acuan desain.

## Interaksi, Timer, dan Polling

| Mekanisme | Implementasi aktual | Perilaku |
| --- | --- | --- |
| Polling status | `[data-poll-url]` di `resources/js/app.js` | `fetch` JSON dengan `Accept: application/json` dan `credentials: same-origin`, langsung saat load lalu setiap **12 detik**. Gagal jaringan diabaikan agar UI tidak terganggu. |
| Timer server | `[data-server-timer]` | Nilai awal dirender server (`gmdate('H:i:s', remainingCheckinSeconds())`), diperbarui dari `remaining_seconds` hasil polling, lalu dihitung mundur lokal tiap 1 detik. |
| Auto reload | `data-on-close="reload"` didukung JS | Saat ini **tidak dipasang** pada view mana pun, sehingga halaman detail event, tiket, monitoring, dan proyektor tidak melakukan reload otomatis; perubahan status tampil setelah refresh/navigasi berikutnya. |
| Salin kode | `[data-copy]` | Menyalin kode tiket ke clipboard, teks tombol berubah `Tersalin!` atau `Gagal` selama 1,5 detik. |
| Flash message | `session('status')` di layout | Banner volt, otomatis hilang setelah **4 detik**, tombol tutup `×` ber-`aria-label="Tutup notifikasi"`. |
| Modal logout | Alpine `confirmLogout` | Overlay + panel `role="dialog"`, `aria-modal="true"`, tutup dengan Escape/klik overlay, tombol `Batal`/`Ya, keluar`. |
| Toggle kompetisi | Alpine `competition` di `_form.blade.php` | Menampilkan field `submission_deadline` dengan `x-cloak`. |
| Splash | `partials/splash.blade.php` | Segmentasi SVG animasi ±2 detik, bisa diklik untuk melewati, disimpan `eventruangcoding:splash-seen` agar hanya tampil sekali per sesi. |

Sumber data polling:
- `GET /penyelenggara/event/{event}/status` → status, `checkin_open`, `closed`, `remaining_seconds`, `counts`.
- `GET /peserta/tiket/{registration}/status` → status, `checkin_open`, `remaining_seconds`, `checked_in`, `attendance`, `can_submit`.

Semua keputusan waktu (buka/tutup check-in, terlambat, batas karya, batas pendaftaran) tetap dihitung server; browser hanya menampilkan.

## Inventaris Komponen

Komponen saat ini berupa utility class berulang di Blade; folder `resources/views/components/` belum berisi komponen anonim.

| Komponen | Lokasi pemakaian | Varian aktual | Status |
| --- | --- | --- | --- |
| Header sticky | `layouts/app.blade.php` | Guest (`Katalog Event`, `Masuk`), Auth (tautan, pill nama + badge peran, `Keluar`) | Ada (inline) |
| Footer | `layouts/app.blade.php` | Identitas `EVENT RUANGCODING`, rumus skor 25/35/20/20, copyright | Ada (inline) |
| Skip link & `main#konten` | `layouts/app.blade.php` | Terlihat saat fokus keyboard | Ada |
| Kartu | Semua halaman | Paper utama, kartu daftar, kartu auth, kartu gelap, stat card, kartu error | Ada (utility class) |
| Tombol | Semua halaman | Primary (volt), secondary (paper/white), dark (ink), danger (rose), tautan teks | Ada (utility class) |
| Badge | Event, monitoring, tiket, proyektor | Volt, ink/volt (ongoing), warning amber (kompetisi), danger rose (dibatalkan/tidak hadir), netral | Ada (utility class) |
| Form field | Auth, event, check-in, monitoring, skor, karya | Input teks/email/url/password/number/datetime-local, textarea, select, file ZIP, checkbox | Ada (utility class) |
| Flash message | Layout global | Banner volt auto-dismiss 4 detik | Ada |
| Modal konfirmasi logout | Layout global | Dialog + overlay | Ada |
| Konfirmasi browser | Hapus event, batal pendaftaran, batalkan pendaftaran peserta | `confirm()` bawaan untuk aksi destruktif | Ada |
| Empty state | Katalog, dasbor, monitoring, tiket, hasil, event unggulan | Panel putus-putus + CTA | Ada (inline) |
| Tabel | Kelola event, monitoring, papan peringkat | Pembungkus `overflow-x-auto`, header gelap/volt, baris hover | Ada (utility class) |
| Splash screen | Semua halaman | SVG animasi di `partials/splash.blade.php` | Ada |
| `x-*` components | — | — | **Rekomendasi refactor** (belum ada file) |
| Pagination | — | — | Belum diperlukan untuk skala data saat ini |

## Responsif dan Aksesibilitas

| Lebar | Perilaku utama |
| --- | --- |
| 375 px (mobile) | Semua grid satu kolom; header membungkus (`flex-wrap`) dan tautan dashboard/katalog pada header auth disembunyikan (`hidden sm:inline-block`), akses tetap lewat halaman; form check-in/tiket menumpuk; tabel lebar discroll horizontal (`overflow-x-auto`); kode proyektor `text-6xl`; tombol utama melebar penuh pada form auth |
| 768 px (`sm`) | Kartu event 2 kolom; stat card 2 kolom; tombol/label naik ke `sm:text-*`; header menampilkan tautan navigasi; kartu auth tetap `max-w-md` |
| 1280 px (`lg`) | Container `max-w-7xl` (detail event `max-w-6xl`); kartu 3 kolom; stat card 4 kolom; landing 12 kolom (hero 5/7); hero `lg:text-[78px]`; tabel monitoring tampil penuh; kode proyektor `lg:text-8xl` |

Aksesibilitas yang diterapkan:
- `lang="id"` pada `<html>`, Bahasa Indonesia di seluruh antarmuka.
- Skip link `Lewati ke konten utama` menuju `main#konten`.
- Fokus keyboard global di `resources/css/app.css`: `outline: 3px solid #141210`, `outline-offset: 2px`, ring `box-shadow: 0 0 0 5px #DDF216` pada `a, button, input, select, textarea, summary`.
- Modal logout memakai `role="dialog"`, `aria-modal="true"`, `aria-labelledby`, dan dapat ditutup dengan `Escape`.
- Tombol tutup flash memiliki `aria-label="Tutup notifikasi"`; splash memiliki `role="img"` dan `aria-label="Memuat EventRuangCoding"`.
- Status selalu disertai teks, tidak hanya warna.
- Kontras utama (ink di atas kraft/paper/volt, paper di atas ink) lolos WCAG AA/AAA.

Keterbatasan yang diketahui:
- Target sentuh beberapa tombol kecil di tabel (mis. `Simpan`, `Verifikasi`, `Batalkan`) masih di bawah 44×44 px.
- Belum ada focus trap di modal logout.
- Sebagian label sudah memakai `for`/`id`, tetapi pemeriksaan menyeluruh belum dilakukan.
- Beberapa halaman mengandalkan scroll horizontal untuk tabel lebar di mobile.
- Splash animasi menambah waktu muat pertama, meski dapat diklik untuk dilewati.

## Checklist Implementasi

| Halaman / Komponen | Token & Gaya | Status |
| --- | --- | --- |
| Layout global | `bg-kraft`, header `bg-paper border-2 border-ink shadow-hard`, footer `border-t-2`, skip link, fokus global | ✅ |
| Splash | Panel ink + volt + kraft, animasi SVG, sekali per sesi | ✅ |
| Beranda | Hero Anton, badge `bg-ink text-volt`, stat card, kartu event unggulan, grid kategori, CTA gelap | ✅ |
| Katalog Event | Form filter `q`/`category`, grid kartu, empty state | ✅ |
| Detail Event | Badge kategori/status/kompetisi, info grid, panel pendaftaran gelap, papan peringkat dipublikasikan | ✅ |
| Login / Registrasi / Ganti Password | Kartu auth paper + header ink/volt, input `border-2`, error rose, tombol volt | ✅ |
| Dasbor Penyelenggara | 4 stat card, tombol `+ Buat Event Baru`, kartu event hover, empty state | ✅ |
| Buat / Edit Event | Form dua kolom responsif, toggle kompetisi Alpine, field batas karya, info kode event | ✅ |
| Kelola Event | Stat card, panel check-in (open/closed), aksi cepat, tabel peserta `overflow-x-auto` | ✅ |
| Layar Proyektor | Panel ink, kode check-in besar, timer server, tombol kendali, state ditutup | ✅ |
| Monitoring | Tabel `min-w-[980px]`, badge kehadiran, form ubah status, verifikasi, aksi karya/ZIP/batal, polling | ✅ |
| Form Skor Juri | Panel karya, 4 input berbobot 25/35/20/20, umpan balik, catatan privat, skor server | ✅ |
| Dasbor Peserta | Tiket aktif, riwayat pembatalan, rekomendasi event, empty state | ✅ |
| Tiket Digital | Kartu tiket gelap, salin kode, form check-in `CHK-XXXXXX`, form karya, state terkunci, hasil | ✅ |
| Hasil Kompetisi | Kartu skor pribadi + peringkat, papan peringkat, empty state | ✅ |
| Error 403/404/500 | Kartu paper + badge `ERROR // kode`, CTA beranda | ✅ |
| Flash message | Banner volt auto-dismiss 4 detik, tombol tutup berlabel | ✅ |
| Modal logout | Overlay, panel paper, `role="dialog"`, tombol `Batal`/`Ya, keluar` | ✅ |
| Pagination | — | Belum diperlukan |
| Komponen Blade `x-*` | — | Rekomendasi refactor |
| Wireframe & screenshot event | — | **Belum diperbarui**; arsip lama masih tersimpan di folder masing-masing |

## Tautan

- Design system: [`DESIGN.md`](../../DESIGN.md) (perlu penyelarasan istilah terpisah)
- Wireframe (indeks & status arsip): [`Wireframe/index.md`](Wireframe/index.md)
- Kebutuhan: [`docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md)
- Rancangan: [`docs/02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md)
- Implementasi: [`docs/04_Pengembangan_Aplikasi/README.md`](../04_Pengembangan_Aplikasi/README.md)
