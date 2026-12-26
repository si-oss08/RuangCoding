# Wireframe — EventRuangCoding

| Atribut | Keterangan |
| --- | --- |
| Proyek | **EventRuangCoding** |
| Versi dokumen | `2.0` (versi domain event) |
| Tanggal | 23 Desember 2026 |
| Status | `Final` untuk indeks; aset SVG berstatus **arsip belum diperbarui** |
| Penyusun | Kelompok **ErrorWeb** |
| Anggota | Ozra Ferdian (`24105111054`), Muhammed Ferdy (`24105111058`) |
| GitHub | [Ozra Ferdian](https://github.com/si-oss08/RuangCoding) · [Muhammed Ferdy](https://github.com/ferdimuhammed777-ux/RuangCoding) |
| Referensi | `resources/views/**`, `docs/03_Desain_UI_UX/README.md`, `DESIGN.md` |

## Status Penting

Folder ini berisi **17 berkas SVG low-fidelity grayscale** yang dibuat sebelum aplikasi dikonversi ke domain event. Nama dan isi SVG tersebut masih memakai istilah domain lama dan **bukan** wireframe EventRuangCoding yang mutakhir. Pada pengerjaan ini SVG sengaja tidak dihapus, diganti nama, atau digambar ulang agar tidak merusak arsip.

Konsekuensinya:

- Jangan menganggap SVG lama sebagai bukti tampilan EventRuangCoding saat ini.
- Jangan mengklaim sudah ada wireframe event baru; wireframe event **belum digambar**.
- Sumber kebenaran UI saat ini adalah Blade view di `resources/views/`, token di `resources/css/app.css`, dan `resources/js/app.js`.
- Folder `../Screenshot/` juga masih berisi 23 PNG arsip sebelum konversi dan belum diperbarui.

## Pemetaan Historis (Arsip → Kebutuhan Event)

Tabel berikut memetakan halaman/state EventRuangCoding saat ini ke nomor SVG arsip yang paling dekat polanya. Nama berkas arsip tidak ditulis di sini karena masih memakai penamaan domain lama; file bernomor `01`–`17` dapat dilihat langsung di folder ini.

| No | Halaman / State EventRuangCoding | Rute aktual | Padanan arsip (nomor SVG) | Status wireframe event |
| ---: | --- | --- | --- | --- |
| 1 | Beranda publik | `GET /` (`home`) | `01` — pola hero + kartu info + langkah + CTA | Perlu digambar ulang (hero `TEMUKAN EVENT CODINGMU.`, statistik, event unggulan, 6 kategori, CTA gelap) |
| 2 | Login | `GET /login` (`login`) | `02` — kartu auth + identifier + password | Perlu digambar ulang (label `Email / NPM (Peserta)`, tombol `Masuk ke EventRuangCoding`, tautan registrasi peserta) |
| 3 | Registrasi peserta | `GET /register` (`register`) | `03` — kartu auth multi-field | Perlu digambar ulang (nama, email, NPM opsional, password, konfirmasi; hanya field peserta event) |
| 4 | Ganti password wajib | `GET /password/ganti` (`password.change`) | `04` — 3 field password + peringatan | Perlu diselaraskan istilah & header `WAJIB GANTI PASSWORD` |
| 5 | Katalog event | `GET /events` (`events.index`) | Tidak ada padanan langsung; gunakan pola kartu `01`/`08` | Perlu digambar baru (filter `q`/`category`, grid kartu event, empty state) |
| 6 | Detail event (publik/peserta/penyelenggara) | `GET /events/{slug}` (`events.show`) | Mendekati pola detail `08` | Perlu digambar baru (info event, panel pendaftaran gelap, papan peringkat dipublikasikan, error pendaftaran) |
| 7 | Dasbor penyelenggara | `GET /penyelenggara` (`penyelenggara.dashboard`) | `05` — panel + tombol buat + grid kartu + empty state | Perlu digambar ulang (4 stat card, kartu event, kode `EVT-XXXXXX`, badge status & `CHECK-IN OPEN`) |
| 8 | Buat event | `GET /penyelenggara/event/create` (`penyelenggara.event.create`) | `06` — form entitas | Perlu digambar ulang (field event, mode, jadwal, kuota, status, toggle kompetisi + batas karya) |
| 9 | Edit event | `GET /penyelenggara/event/{event}/edit` (`penyelenggara.event.edit`) | `07` — form edit + kode tetap | Perlu digambar ulang (kode event `EVT-XXXXXX` di header, slug/kode tidak diubah) |
| 10 | Kelola event | `GET /penyelenggara/event/{event}` (`penyelenggara.event.show`) | `08` — kartu detail + stat + tabel | Perlu digambar ulang (panel check-in open/closed, aksi cepat, publikasi hasil, monitor peserta, reset password) |
| 11 | Layar proyektor check-in | `GET /penyelenggara/event/{event}/projector` (`penyelenggara.checkin.projector`) | `09` — panel gelap + kode besar + timer | Perlu digambar ulang (kode `CHK-XXXXXX`, timer, ganti kode, tambah 15 menit, tutup, state ditutup) |
| 12 | Monitoring kehadiran & karya | `GET /penyelenggara/event/{event}/monitoring` (`penyelenggara.monitoring.index`) | `10` — tabel lebar + aksi | Perlu digambar ulang (kolom tiket, badge kehadiran 5 status, verifikasi, karya, ZIP, skor, batal, tombol Excel) |
| 13 | Form skor juri | `GET /penyelenggara/registrasi/{registration}/skor` (`penyelenggara.skor.create`) | `11` — panel info + form skor | Perlu digambar ulang (Inovasi 25%, Fungsionalitas 35%, Kualitas Kode 20%, Presentasi 20%, umpan balik, catatan privat) |
| 14 | Dasbor peserta | `GET /peserta` (`peserta.dashboard`) | `12` — dasbor pengguna + empty state | Perlu digambar ulang (tiket aktif, kode tiket, riwayat pembatalan, rekomendasi event) |
| 15 | Tiket digital & check-in | `GET /peserta/tiket/{registration}` (`peserta.tiket.show`) | Menggabungkan pola `13` (lobby) dan `14` (ruang aksi) | Perlu digambar ulang (kartu tiket gelap, salin kode, form `CHK-XXXXXX`, timer, form karya, state hasil) |
| 16 | Hasil kompetisi | `GET /peserta/hasil` (`peserta.hasil.index`) | `15` — daftar hasil | Perlu digambar ulang (skor pribadi + peringkat + umpan balik, papan peringkat, empty state) |
| 17 | Error 403 / 404 / 500 | kondisi error | `16` — kartu error | Perlu diselaraskan (badge `ERROR // 403/404/500`, CTA beranda) |
| 18 | Tampilan mobile | gabungan | `17` — mobile | Perlu digambar ulang untuk halaman event |

## Inventaris Halaman Event yang Wajib Tercakup

Daftar ini adalah acuan bila wireframe event digambar ulang nanti:

| Kelompok | Halaman/state |
| --- | --- |
| Publik | Beranda, Katalog event (termasuk empty state), Detail event (pengunjung, peserta belum daftar, peserta terdaftar, pendaftaran ditutup, penyelenggara, papan peringkat dipublikasikan) |
| Auth | Login, Registrasi peserta, Ganti password wajib |
| Penyelenggara | Dasbor (termasuk kosong), Buat event, Edit event, Kelola event (check-in tertutup/terbuka, error validasi), Layar proyektor (terbuka/tertutup), Monitoring (termasuk kosong), Form skor juri |
| Peserta | Dasbor (tiket aktif, kosong, riwayat batal, rekomendasi), Tiket digital (check-in belum dibuka/terbuka/berhasil, karya belum/terkirim/terkunci, hasil terkunci/terbuka), Hasil kompetisi (kosong/terisi) |
| Sistem | Error 403, 404, 500; tampilan mobile 375 px |

## Konvensi Bila Wireframe Event Digambar Ulang

- Grayscale low-fidelity, tanpa warna final.
- Ukuran desktop 1440×900 dan mobile 390×844.
- Setiap SVG memuat judul halaman, aktor, rute, viewport, blok konten, tombol utama, dan state penting.
- Gaya akhir mengikuti tema **Kraft Editorial** di `DESIGN.md` dan `docs/03_Desain_UI_UX/README.md`.
- Jangan menyalin istilah domain lama ke wireframe baru.

## Tautan

- Dokumentasi desain UI/UX: [`../README.md`](../README.md)
- Design system: [`../../../DESIGN.md`](../../../DESIGN.md)
- Screenshot (arsip lama): `../Screenshot/`
