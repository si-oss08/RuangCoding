# Prompt Alur Pengerjaan Proyek Web

Folder ini berisi prompt bertahap untuk mengubah **satu judul proyek** menjadi
aplikasi web Laravel lengkap beserta dokumennya — mengikuti alur 7 tahap yang
dipakai pada proyek EventSphere.

Cukup berikan judul. Agent menurunkan domain, peran pengguna, fitur, rancangan
basis data, desain, implementasi, pengujian, deployment, dan panduan penggunaan.

```text
Judul
  → 00 Fondasi
  → 01 Kebutuhan
  → 02 Rancangan
  → 03 Desain
  → 04 Kode
  → 05 Uji
  → 06 Deploy
  → 07 Panduan
```

---

## Mulai cepat

> **Penting:** jalankan prompt di folder proyek baru, bukan di repo EventSphere
> ini, kecuali kamu memang ingin melanjutkan proyek yang sudah ada.

### Mode satu perintah

1. Salin folder `prompts/` ke root proyek baru (atau gunakan repo ini sebagai
   template).
2. Buka [`orkestrator.md`](orkestrator.md), ganti `{{JUDUL_PROYEK}}`.
3. Kirim seluruh isi file itu ke agent.
4. Agent membaca folder `prompts/referensi/`, menjalankan tahap `00` sampai `07`,
   dan berhenti hanya jika ada keputusan yang benar-benar ambigu.

Prompt paling singkat yang bisa dikirim:

```text
Bangun proyek web berjudul "Nama Proyek" dengan mengikuti alur di
prompts/orkestrator.md. Jalankan tahap 00 sampai 07 secara berurutan.
```

### Mode bertahap

Jalankan file sesuai urutan. Setiap file adalah prompt mandiri: ganti placeholder
di bagian atas, lalu kirim seluruh isi file. Cocok jika ingin mereview hasil per
tahap.

| Urutan | File | Hasil utama |
| ---: | --- | --- |
| — | [`orkestrator.md`](orkestrator.md) | Menjalankan semua tahap dari satu judul |
| 00 | [`00-inisialisasi-proyek.md`](00-inisialisasi-proyek.md) | Proyek Laravel, `.env`, `docs/`, `AGENTS.md`, `README.md` |
| 01 | [`01-analisis-kebutuhan.md`](01-analisis-kebutuhan.md) | Dokumen kebutuhan F/NF/BR, aktor, entitas, alur |
| 02 | [`02-rancangan-sistem.md`](02-rancangan-sistem.md) | Arsitektur, ERD, RBAC, rute, halaman, diagram |
| 03 | [`03-desain-ui-ux.md`](03-desain-ui-ux.md) | `DESIGN.md`, token Tailwind, wireframe |
| 04 | [`04-pengembangan-aplikasi.md`](04-pengembangan-aplikasi.md) | Aplikasi berjalan, database, UI, screenshot |
| 05 | [`05-pengujian-sistem.md`](05-pengujian-sistem.md) | Test otomatis, black-box, UAT, laporan |
| 06 | [`06-aplikasi-final.md`](06-aplikasi-final.md) | Build produksi, deploy, verifikasi |
| 07 | [`07-laporan-akhir.md`](07-laporan-akhir.md) | Panduan penggunaan dan konsistensi akhir |

---

## Peta tahap dan gate

| Tahap | Selesai jika | Gate |
| --- | --- | --- |
| 00 | `php artisan about` dan test default sukses, app terbuka di `http://{slug}.test` | Tidak ada |
| 01 | 24–32 F, 8–12 NF, 10–15 BR, matriks aktor, entitas, tiga alur | Berhenti jika judul ambigu antara dua domain |
| 02 | ERD, RBAC, rute, 18–24 halaman, diagram Mermaid, traceability | Berhenti jika model data tidak konsisten |
| 03 | `DESIGN.md`, token di `app.css`, 12–18 wireframe | Tampilkan arah visual; lanjut otomatis kecuali user minta revisi |
| 04 | `migrate:fresh --seed`, semua halaman, alur inti, build, screenshot | Berhenti jika build/test gagal dua kali |
| 05 | Semua test hijau, matriks F→test, 25–40 black-box, 10–15 UAT | Berhenti jika cacat kritis terbuka |
| 06 | URL produksi terverifikasi atau status `Belum dideploy` jelas | Berhenti jika butuh kredensial hosting |
| 07 | Panduan per peran, screenshot, troubleshooting, tautan valid | Tidak ada |

Gate lain: aksi destruktif dan konflik langsung dengan instruksi user.

---

## Struktur output

```text
docs/
  01_Analisis_Kebutuhan/
    analisis-kebutuhan.md
  02_Rancangan_Sistem/
    rancangan-sistem.md
    diagram-mermaid.md
    Diagram/
  03_Desain_UI_UX/
    README.md
    Wireframe/
      index.md
      01-beranda.svg
      ...
    Screenshot/
      01-beranda.png
      ...
  04_Pengembangan_Aplikasi/
    README.md
  05_Pengujian_Sistem/
    laporan-pengujian.md
  06_Aplikasi_Final/
    README.md
  07_Laporan_Akhir/
    panduan-penggunaan-aplikasi.md
DESIGN.md
AGENTS.md
README.md
```

Untuk proyek akademik, `docs/` boleh diganti nama menjadi
`RPL2_<Tahun>_<Kelompok>_<NamaProyek>/` dengan tujuh subfolder yang sama.

---

## Placeholder

| Placeholder | Wajib | Default jika kosong |
| --- | :---: | --- |
| `{{JUDUL_PROYEK}}` | Ya | — |
| `{{DESKRIPSI_SINGKAT}}` | Tidak | Diturunkan dari judul |
| `{{KONTEKS_TAMBAHAN}}` | Tidak | Kosong |
| `{{SLUG}}` | Tidak | Judul dalam huruf kecil, tanpa spasi |
| `{{NAMA_KELOMPOK}}` | Tidak | Kosong |
| `{{ANGGOTA}}` | Tidak | Kosong |
| `{{TARGET_HOSTING}}` | Tidak | Laravel Cloud (rekomendasi) |

Hanya `{{JUDUL_PROYEK}}` yang benar-benar dibutuhkan. Semua default lain ada di
[`referensi/standar-proyek.md`](referensi/standar-proyek.md).

---

## Aturan yang dipegang agent

- **Satu judul cukup.** Jangan bertanya untuk hal yang bisa diputuskan dengan
  default standar.
- **Catat asumsi** di dokumen 01 dan laporan akhir.
- **Bahasa Indonesia** untuk UI dan dokumen; istilah teknis boleh Inggris.
- **Jangan menambah dependency** tanpa persetujuan.
- **Jangan commit, push, atau membuat PR** kecuali diminta.
- **Jangan menyalin domain EventSphere**; tiru kedalaman dan kerapiannya.
- **Verifikasi dengan command nyata**, bukan asumsi.
- **Jangan menimpa pekerjaan user** tanpa membaca dan mengonfirmasi.

---

## Definition of Done global

- [ ] `php artisan migrate:fresh --seed` sukses.
- [ ] `php artisan test --compact` hijau.
- [ ] `vendor/bin/pint --dirty --format agent` bersih.
- [ ] `npm run build` sukses.
- [ ] Semua halaman utama merespons 200; 403/404 benar.
- [ ] Login tiga peran demo berhasil.
- [ ] Alur inti bisa diselesaikan dari UI.
- [ ] Responsif di 375/768/1280 tanpa overflow.
- [ ] Console browser bersih.
- [ ] Screenshot asli tersimpan di folder tahap 03.
- [ ] Dokumen 01–07 lengkap dan konsisten.
- [ ] Tidak ada TODO, lorem ipsum, data palsu, atau tautan mati.
- [ ] `README.md` memuat cara install, akun demo, dan ringkasan fitur.

---

## Referensi

| File | Isi |
| --- | --- |
| [`referensi/standar-proyek.md`](referensi/standar-proyek.md) | Stack, konvensi kode, database, UI, keamanan, testing, DoD |
| [`referensi/format-dokumen.md`](referensi/format-dokumen.md) | Kerangka wajib setiap dokumen dan penomoran |
| [`referensi/contoh-eventsphere.md`](referensi/contoh-eventsphere.md) | Potret proyek acuan untuk kalibrasi kedalaman |

## Catatan

- Untuk proyek non-akademik, tahap 01–03 tetap berguna sebagai dokumentasi
  produk. PDF dan laporan formal di tahap 07 boleh dilewati.
- Jika proyek sudah berjalan, mulai dari tahap yang relevan; agent wajib mengaudit
  kode dan dokumen yang ada terlebih dahulu.
- Jika ingin hasil lebih ringkas, tambahkan "gunakan skala ringkas" pada prompt.
  Skala standar dan ringkas dijelaskan di `prompts/referensi/standar-proyek.md`.
