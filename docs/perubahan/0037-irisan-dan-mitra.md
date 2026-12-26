# 0037: Pemberitahuan irisan dan mitra di daftar pelatihan

- Branch: `feat/irisan-dan-mitra`
- Tanggal: 27 Desember 2026
- Acuan: keputusan B80 dan B81 di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)
- Bergantung pada: [perubahan 0036](0036-pilih-tanggal.md). Merge PR tersebut lebih dulu.

## Ringkasan

**Irisan di lokasi yang sama (B80)**

- Formulir tidak lagi mewajibkan pilihan gabung atau terpisah. Pelaksanaan baru dicatat terpisah dan dapat langsung disimpan.
- Pelaksanaan lain di lokasi dan tanggal yang sama tetap ditampilkan beserta mode penyelenggaraan, mitra, dan pelatihannya, agar pencatatan ganda terlihat.
- Bila mitra dan panitianya sama, centang **Tambahkan pelatihan ke pelaksanaan ini**. Melepas centang mengembalikannya menjadi pelaksanaan terpisah.
- Pelaksanaan lain di lokasi berbeda tetap ditampilkan dalam daftar yang terlipat, kini beserta mode penyelenggaraan, mitra, akademi, dan tema pelatihannya. Pelatihan yang dibatalkan tidak disebut.

**Mitra di daftar pelatihan (B81)**

- Kolom Pelatihan menampilkan mitra penerima SPF di bawah akademi dan tema. Bila belum ada, tertulis "Mitra belum dipilih".
- Pencarian mencakup nama mitra.

## Cara menguji

1. Buka **Tambah pelaksanaan**, lalu isi lokasi dan tanggal yang sama dengan pelaksanaan yang sudah ada. Pemberitahuan tampil, dan formulir dapat disimpan tanpa memilih apa pun.
2. Ulangi, lalu centang **Tambahkan pelatihan ke pelaksanaan ini**. Bagian waktu, lokasi, dan petugas terkunci. Lepas centangnya; bagian itu terbuka lagi.
3. Buka **Pelatihan**. Mitra tampil di bawah nama pelatihan. Cari dengan nama mitra; pelatihannya ditemukan.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 413 lulus |
| Coverage baris | 99,29% |
| Playwright, semua area | 107 lulus |

Uji tampilan dijalankan pada database sementara yang terpisah, agar data uji manual tidak berubah.

## Area UI terdampak

Semua area, karena CSS bersama berubah. Perubahan utamanya di `@pelaksanaan`.

## Keamanan & data pribadi

Otorisasi tidak berubah. Nama mitra adalah nama lembaga dan sudah dapat dilihat semua pegawai. Tidak ada data pribadi, dependensi, atau migrasi baru.
