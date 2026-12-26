# 0035: Pengelompokan pelaksanaan di kalender dan navigasi rentang yang lebih cepat

- Branch: `feat/kelompok-kalender`
- Tanggal: 27 Desember 2026
- Acuan: keputusan B76 dan B77 di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)
- Bergantung pada: [perubahan 0034](0034-formulir-pelaksanaan.md). Merge PR tersebut lebih dulu.

## Ringkasan

**Pengelompokan di lokasi yang sama (B76)**

- Pelaksanaan di lokasi yang sama dengan periode beririsan tampil dalam satu kelompok di dasbor dan Kalender pelaksanaan. Tiap baris memakai nama mitra, atau tempat pelatihan bila mitranya belum dipilih.
- Pengelompokan hanya untuk tampilan. Setiap pelaksanaan tetap memiliki mitra, panitia, ST Panitia, katering, dan SPF sendiri. Kolom database tidak berubah.
- Di formulir, pilihan "Gabung ke pelaksanaan ini" menjadi **Tambahkan pelatihan ke pelaksanaan ini**, untuk mitra dan panitia yang sama. Bila mitra atau panitianya berbeda, pilih **Buat pelaksanaan terpisah**.

**Nama pelatihan pada masa pendaftaran (B77)**

- Batang pendaftaran menyebut akademi dan temanya, misalnya "Pendaftaran GTA · VD (13 April–3 Mei)". Sebelumnya hanya tertulis "Pendaftaran".
- Bila lebih dari tiga pelatihan memiliki masa pendaftaran yang sama, dua yang pertama disebut dan sisanya ditulis "dan N lainnya".

**Navigasi rentang**

- Tombol Sebelumnya dan Berikutnya mengganti bagian jadwal tanpa memuat ulang halaman. Klik beruntun dijumlahkan: lima klik cepat bergeser lima langkah.
- Paling banyak satu permintaan berjalan pada satu waktu, sehingga klik cepat tidak membanjiri server.
- Bila sesi berakhir atau jaringan terputus, browser membuka alamatnya seperti tautan biasa.
- Tombol Kembali di browser menuju halaman sebelumnya, bukan ke tiap rentang yang dilewati.
- Pilihan rentang waktu di dasbor berbunyi "Minggu ini" dan "3 minggu sebelum dan sesudah minggu ini", masing-masing diikuti tanggalnya. Sebelumnya pilihan kedua hanya diberi keterangan "Tujuh minggu".

**Pemrosesan data**

- Dasbor menghitung daftar tindakan dan status pelatihan satu kali per halaman. Sebelumnya daftar tindakan dihitung dua kali dan status hingga empat kali.

**Keterangan tanggal data**

- Di formulir indikator PK, keterangan **Tanggal data** menjadi "Realisasi dihitung sampai tanggal ini. Wajib bila realisasi diisi." Aturannya tidak berubah.

## Batasan

- Lokasi harus tertulis sama agar dikelompokkan. Perbedaan huruf besar dan spasi diabaikan.
- Kelompok hanya menandakan lokasi dan tanggal yang beririsan, bukan bukti bahwa penginapan atau transportasinya dipakai bersama.

## Cara menguji

1. Buat dua pelaksanaan di lokasi yang sama dengan tanggal beririsan. Pada yang kedua, pilih **Buat pelaksanaan terpisah** dan mitra yang berbeda.
2. Buka **Kalender pelaksanaan** pada tanggal itu. Keduanya berada di bawah satu nama lokasi.
3. Klik **Berikutnya** lima kali dengan cepat pada tampilan Minggu. Jadwal bergeser lima minggu.
4. Buka **Dasbor**, lalu periksa pilihan **Rentang waktu**.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 410 lulus |
| Coverage baris | 99,26% |
| Playwright, semua area | 104 lulus |

Waktu muat halaman pada data buatan berisi 118 pelaksanaan dan 321 pelatihan, median 12 permintaan di komputer pengembang:

| Halaman | Waktu |
|---|---|
| Kalender pelaksanaan | sekitar 190 ms |
| Dasbor | sekitar 360 ms |
| Kalender setelah 10 klik cepat | sekitar 450 ms sampai jadwal akhir tampil |

Pada 907 pelatihan, perhitungan dasbor turun dari sekitar 1,6 detik menjadi 1,3 detik.

Uji tampilan dan pengukuran dijalankan pada database sementara yang terpisah, agar data uji manual tidak berubah.

## Area UI terdampak

Semua area, karena CSS dan JavaScript bersama berubah. Perubahan utamanya di `@dashboard`, `@kalender`, dan `@pelaksanaan`.

## Keamanan & data pribadi

Otorisasi dan kebijakan CSP tidak berubah. Tidak ada data pribadi, dependensi, atau migrasi baru.
