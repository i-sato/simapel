# 0034: Pencarian mitra dan panitia dimulai setelah dua huruf

- Branch: `feat/pencarian-dua-huruf`
- Tanggal: 27 Desember 2026
- Acuan: keputusan B73 di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)
- Bergantung pada: [perubahan 0033](0033-rencana-pengembangan.md). Merge PR tersebut lebih dulu.

## Ringkasan

- Di formulir pelaksanaan, hasil **Cari mitra** dan **Cari pegawai** muncul setelah dua huruf diketik. Sebelumnya cukup satu huruf.
- Sebelum itu, tampil keterangan "Ketik minimal 2 huruf untuk mencari."
- Yang sudah dipilih tetap terlihat, berapa pun huruf yang diketik.
- Daftar tema dan admin utama tidak berubah: langsung tampil saat isiannya diklik, sehingga tema bernama pendek seperti "VD" mudah ditemukan.

## Cara menguji

1. Sebagai Super Admin, buka **Pelatihan**, lalu **Tambah pelaksanaan**.
2. Ketik satu huruf pada **Cari mitra**. Hasil belum tampil.
3. Tambahkan satu huruf lagi. Mitra yang cocok tampil.

Hasil pemeriksaan lokal: Playwright `@pelaksanaan` lulus (11 uji termasuk persiapan sesi). Kode PHP tidak berubah, sehingga PHPUnit tidak dijalankan ulang di lokal.

## Area UI terdampak

`@pelaksanaan`.

## Keamanan & data pribadi

Tidak ada dampak. Pemeriksaan pilihan di server tidak berubah.
