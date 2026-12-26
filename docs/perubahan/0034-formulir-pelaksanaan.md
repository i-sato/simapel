# 0034: Perbaikan formulir pelaksanaan: batch per level, pencarian dua huruf, dan kalender

- Branch: `feat/formulir-pelaksanaan`
- Tanggal: 27 Desember 2026
- Acuan: keputusan B73 sampai B75 di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)
- Bergantung pada: [perubahan 0033](0033-rencana-pengembangan.md). Merge PR tersebut lebih dulu.

## Ringkasan

**Batch per tema dan level (B74)**

- Batch otomatis kini dihitung dari tema **dan level** yang sama dalam satu tahun anggaran. Sebelumnya hanya dari tema.
- Contoh: bila VD level Dasar sudah sampai batch 4 dan VD level Menengah belum ada, pelatihan berikutnya mendapat batch 5 untuk Dasar dan 1 untuk Menengah.
- Batch terisi setelah tema dan level dipilih. Bila salah satunya diganti, batch dihitung ulang meskipun sebelumnya sudah diubah manual.
- Batch pelatihan yang sudah tersimpan tidak berubah sendiri.

**Pencarian mitra dan panitia (B73)**

- Hasil **Cari mitra** dan **Cari pegawai** muncul setelah dua huruf diketik. Sebelumnya cukup satu huruf.
- Yang sudah dipilih tetap terlihat. Daftar tema dan admin utama tetap langsung tampil saat isiannya diklik.

**Kalender (B75)**

- Kalender pemilih tanggal di bagian Waktu dan lokasi dimulai dari hari Minggu.
- Linimasa di dasbor dan halaman Kalender pelaksanaan tidak berubah, yaitu Senin sampai Minggu.

## Cara menguji

1. Sebagai Super Admin, buka **Pelatihan**, lalu **Tambah pelaksanaan**. Kolom pertama kalender adalah Min.
2. Ketik satu huruf pada **Cari mitra**; hasil belum tampil. Tambahkan satu huruf lagi; mitra yang cocok tampil.
3. Pilih tema dan level Dasar, lalu simpan sebagai draf.
4. Buat pelaksanaan lain pada tahun yang sama dengan tema itu. Pilih level Dasar; batch bertambah satu. Ganti ke level Menengah; batch menjadi 1.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 405 lulus |
| Coverage baris | 99,25% |
| Playwright, semua area | 101 lulus sebelum perubahan kalender |
| Playwright `@pelaksanaan` | Lulus setelah perubahan kalender |

Uji tampilan dijalankan pada database sementara yang terpisah, agar data uji manual tidak berubah.

## Area UI terdampak

`@pelaksanaan`.

## Keamanan & data pribadi

Server memeriksa bahwa level yang dikirim termasuk pilihan yang sah. Tidak ada data pribadi, dependensi, atau migrasi baru.
