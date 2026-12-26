# 0038: SPF yang tidak diperlukan dan pembagian daftar bukti

- Branch: `feat/spf-tidak-diperlukan`
- Tanggal: 27 Desember 2026
- Acuan: keputusan B82 dan B83 di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)
- Bergantung pada: [perubahan 0037](0037-irisan-dan-mitra.md). Merge PR tersebut lebih dulu.

## Ringkasan

**SPF yang tidak diperlukan (B82)**

- SPF tiap mitra memiliki status baru, **Tidak diperlukan**, tanpa isian alasan.
- SPF berstatus ini tidak dihitung dalam kelengkapan dan tidak muncul sebagai "SPF belum terkirim" di dasbor maupun lonceng.
- Mitranya tetap dapat dilepas dari pelaksanaan selama tautan suratnya kosong.
- SPF mitra yang baru dipilih tetap berstatus Belum dibuat dan ditagih, agar tidak ada surat yang terlewat.
- Label isian di formulir menjadi **Mitra**, karena mitra dapat dipilih tanpa SPF.

**Pembagian daftar bukti (B83)**

- Bila pelaksanaan hanya berisi satu pelatihan, buktinya tampil dalam satu daftar tanpa judul pembagian.
- Bila lebih dari satu, daftarnya dibagi menjadi "Berlaku untuk semua pelatihan di pelaksanaan ini" dan "Khusus pelatihan ini".

## Cara menguji

1. Buka pelaksanaan yang memiliki mitra, pilih **Perbarui SPF**, lalu simpan status **Tidak diperlukan**. Jumlah pada kelengkapan berkurang satu, dan SPF tidak lagi disebut kurang.
2. Bila rencananya sudah ditetapkan, buka lonceng. "SPF belum terkirim" untuk pelaksanaan itu tidak tampil, kecuali ada SPF mitra lain yang belum terkirim.
3. Buka pelaksanaan dengan satu pelatihan, lalu pelaksanaan dengan dua pelatihan. Judul pembagian hanya tampil pada yang kedua.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 413 lulus |
| Coverage baris | 99,29% |
| Playwright, semua area | 107 lulus |

Uji tampilan dijalankan pada database sementara yang terpisah, agar data uji manual tidak berubah.

## Area UI terdampak

Semua area, karena CSS bersama berubah. Perubahan utamanya di `@pelaksanaan` dan `@dashboard`.

## Keamanan & data pribadi

Otorisasi tidak berubah: hanya Super Admin yang mengubah SPF, dan perubahannya tercatat di log audit. Tidak ada data pribadi, dependensi, atau migrasi baru. Kolom status sudah berupa teks, sehingga data yang ada tidak berubah.
