# ADR 0013: Tema terang dan aset antarmuka lokal

- Status: Diterima (26 Desember 2026)
- Terkait: [desain final](../desain/stitch/README.md), [rencana demo](../rencana-demo.md)
- Menggantikan: bagian tema gelap pada [ADR 0004](0004-aset-statis-dan-csp.md). Aturan tanpa build dan CSP ketat tetap berlaku.

## Konteks

Pemilik proyek menyetujui desain baru: latar terang, biru `#104e98`, dan font Poppins. Kode dari Stitch memakai Tailwind, Google Fonts, dan Material Symbols dari server luar, yang diblokir CSP dan membuat alamat IP pengguna terkirim ke pihak ketiga.

## Keputusan

1. CSS ditulis ulang di `public/css/simapel.css` dengan token dari [sistem desain](../desain/stitch/sistem-desain.md). Kode Stitch tidak disalin.
2. Poppins (400, 500, 600, subset Latin) disimpan di `public/fonts/` dengan lisensi SIL OFL 1.1.
3. Hanya ikon Material Symbols yang dipakai yang disimpan, dalam satu berkas `public/icons/simapel.svg` (Apache 2.0), dan dipanggil lewat komponen `<x-icon>`.
4. Panel samping dirender server berdasarkan alamat, misalnya `/partners?tambah=1`, lalu dijadikan modal oleh JavaScript. Formulir tetap dapat dikirim tanpa JavaScript.
5. Tema gelap tidak disediakan.

## Konsekuensi

- Tidak ada permintaan ke server luar, dan CSP tidak berubah.
- Ikon baru harus ditambahkan ke berkas ikon sebelum dipakai.
- Huruf di luar subset Latin memakai font cadangan Arial.
- Menu ponsel memerlukan JavaScript.
