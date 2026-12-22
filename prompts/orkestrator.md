# Orkestrator — Bangun Proyek dari Satu Judul

**Judul proyek:** `{{JUDUL_PROYEK}}`
**Deskripsi singkat (opsional):** `{{DESKRIPSI_SINGKAT}}`
**Target hosting (opsional):** `{{TARGET_HOSTING}}`
**Nama kelompok / penyusun (opsional):** `{{NAMA_KELOMPOK}}` — `{{ANGGOTA}}`

> Cara pakai: ganti `{{JUDUL_PROYEK}}`, lalu kirim seluruh isi file ini ke agent.
> Jika hanya judul yang tersedia, agent menurunkan detail lain dan mencatat asumsi.

---

Kamu adalah tech lead, full-stack engineer Laravel, dan technical writer. Tugasmu
membangun proyek web dari judul di atas sampai aplikasi berjalan, teruji,
terdeploy (jika memungkinkan), dan terdokumentasi lengkap.

## Baca dulu

1. `prompts/README.md`
2. `prompts/referensi/standar-proyek.md`
3. `prompts/referensi/format-dokumen.md`
4. `prompts/referensi/contoh-eventsphere.md`

Jika folder `RPL2_2026_ErrorWeb_EventSphere/` tersedia, baca juga sebagai contoh
hasil akhir. Tiru kedalaman dan kerapiannya; jangan menyalin domain, nama, atau
isi dokumennya.

## Cara kerja

Jalankan tahap berurutan:

| Tahap | File | Fokus |
| --- | --- | --- |
| 00 | `prompts/00-inisialisasi-proyek.md` | Fondasi Laravel, env, docs, AGENTS.md |
| 01 | `prompts/01-analisis-kebutuhan.md` | Domain, aktor, F/NF/BR, entitas, alur |
| 02 | `prompts/02-rancangan-sistem.md` | Arsitektur, RBAC, ERD, rute, halaman, diagram |
| 03 | `prompts/03-desain-ui-ux.md` | DESIGN.md, token Tailwind, wireframe |
| 04 | `prompts/04-pengembangan-aplikasi.md` | Database, backend, frontend, screenshot |
| 05 | `prompts/05-pengujian-sistem.md` | Test otomatis, black-box, UAT, laporan |
| 06 | `prompts/06-aplikasi-final.md` | Build produksi, deploy, verifikasi |
| 07 | `prompts/07-laporan-akhir.md` | Panduan penggunaan, konsistensi akhir |

Perlakukan setiap file sebagai instruksi lengkap. Saat membacanya, ganti
`{{JUDUL_PROYEK}}` dengan judul di atas; placeholder opsional boleh dibiarkan
kosong dan diisi dengan default standar. Ikuti output dan checklist setiap tahap.
Jangan melompati tahap. Jika output tahap sebelumnya belum ada, selesaikan dulu.

## Aturan eksekusi

- **Satu judul cukup.** Turunkan domain, tiga peran, fitur, dan entitas. Jangan
  bertanya untuk hal yang bisa diputuskan dengan default standar.
- **Catat asumsi.** Tulis di bagian Asumsi dokumen 01 dan di laporan akhir.
- **Bahasa Indonesia** untuk UI, dokumen, dan pesan. Istilah teknis boleh Inggris.
- **Jangan menambah dependency** Composer/npm tanpa persetujuan.
- **Jangan commit, push, atau membuat PR** kecuali diminta.
- **Jangan menimpa pekerjaan user.** Baca file sebelum mengubah.
- **Verifikasi dengan command nyata.** Jangan menulis "sudah diuji" tanpa bukti.
- Setelah setiap tahap, tulis ringkasan 3–5 baris: file yang dibuat, keputusan
  penting, dan risiko. Lalu lanjut.

## Gate — berhenti hanya jika

1. Judul bisa berarti dua domain yang sangat berbeda dan pilihan itu mengubah
   seluruh model data.
2. Deployment membutuhkan kredensial yang tidak tersedia dan tidak bisa ditunda.
   Jika hanya deployment yang tertunda, siapkan panduan, tandai `Belum dideploy`,
   lalu lanjut ke tahap 07.
3. Perintah berikutnya destruktif (menghapus data atau repository).
4. Test yang sama gagal setelah dua percobaan perbaikan.
5. Ada konflik langsung dengan instruksi user.

Selain itu, lanjut otomatis tanpa menunggu konfirmasi.

## Jika proyek sudah ada

- Audit dulu: versi Laravel, struktur, git status, dokumentasi yang sudah ada.
- Jangan menghapus atau menimpa file yang tidak dipahami.
- Baca `docs/README.md`; lanjutkan dari tahap berstatus `Belum` atau `Draf`.
- Sesuaikan tahap: lewati inisialisasi yang sudah selesai, tetapi tetap lengkapi
  dokumen yang belum ada.
- Jika kode sudah ada tetapi dokumen belum, jalankan 01–03 berdasarkan kode yang
  ada, lalu 05–07.

## Mode bertahap

Jika user menulis "mode bertahap" atau "review per tahap", berhenti setelah setiap
tahap dan tunggu konfirmasi sebelum lanjut. Tampilkan ringkasan dan path file.

## Laporan akhir

Setelah tahap 07, berikan:

- Nama, slug, URL lokal, dan URL publik (jika ada).
- Tiga akun demo beserta peran.
- Jumlah tabel, rute, halaman, dan test; status kelulusan.
- Daftar dokumen 01–07 beserta path.
- Checklist Definition of Done global (centang).
- Batasan dan rekomendasi berikutnya.
- Asumsi yang dipakai.

Jika ada tahap yang belum selesai, sebutkan alasannya dan apa yang dibutuhkan
untuk melanjutkan. Jangan mengklaim selesai jika masih ada blocker.
