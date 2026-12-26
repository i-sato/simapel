# 0036: Pilih tanggal dan masa pendaftaran di dasbor dan kalender

- Branch: `feat/pilih-tanggal-kalender`
- Tanggal: 27 Desember 2026
- Acuan: keputusan B78 dan B79 di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)
- Bergantung pada: [perubahan 0035](0035-kelompok-kalender.md). Merge PR tersebut lebih dulu.

## Ringkasan

- Dasbor dan Kalender pelaksanaan memiliki tombol **Pilih tanggal** di antara tombol geser. Jadwal melompat ke rentang yang memuat tanggal pilihan, tanpa memuat ulang halaman.
- Tampilannya sama dengan kalender di formulir pelaksanaan: dimulai dari hari Minggu, dengan jumlah pelaksanaan pada setiap tanggal. Rentang yang sedang tampil diberi warna.
- Jumlahnya mengikuti tahun anggaran dan penyaring yang dipakai. Pelaksanaan yang seluruh pelatihannya dibatalkan tidak dihitung.
- Tanggal yang dapat dipilih terbatas pada tahun anggaran yang sedang dibuka. Untuk tahun lain, ganti tahun anggaran di bagian atas halaman.
- Di ponsel, tombol Sebelumnya dan Berikutnya pada halaman Kalender pelaksanaan menjadi ikon panah agar muat.
- Kalender formulir pelaksanaan dan tombol ini memakai skrip yang sama, `public/js/day-calendar.js`. Perilaku formulir tidak berubah.

**Masa pendaftaran dapat diklik (B79)**

- Setiap pelatihan memiliki batang pendaftaran sendiri per gelombang, dan batangnya dapat diklik seperti batang pelatihan. Sebelumnya masa pendaftaran yang sama digabung menjadi satu keterangan yang tidak dapat diklik.
- Di dasbor, klik membuka detail pelatihan. Di Kalender pelaksanaan, klik menampilkan ringkasannya, yang kini memuat tanggal pendaftaran dan tautan **Buka pendaftaran**.
- Daftar jadwal di ponsel mengikuti perubahan yang sama.

**Masa pendaftaran di dasbor**

- Linimasa dasbor kini menampilkan masa pendaftaran beserta akademi dan temanya, sama seperti Kalender pelaksanaan. Sebelumnya hanya pelatihan yang tampil, sehingga pelaksanaan yang sedang membuka pendaftaran diberi keterangan "Tanggal pelatihan di luar rentang ini atau belum diisi."
- Pelaksanaan juga tampil bila hanya masa pendaftarannya yang berada pada rentang itu.
- Bila memang tidak ada jadwal, keterangannya menjadi "Tidak ada pendaftaran atau pelatihan pada rentang ini."

## Dampak

- Tidak ada permintaan tambahan ke server. Jumlah per tanggal dihitung dari data yang sudah dimuat halaman.
- Hak akses tidak berubah. Alamat `/executions/day-counts` tetap khusus Super Admin.

## Cara menguji

1. Buka **Kalender pelaksanaan**, lalu klik **Pilih tanggal**. Kalender terbuka dengan jumlah pelaksanaan pada tanggalnya.
2. Klik panah bulan beberapa kali. Jendela tetap terbuka dan bulannya berganti.
3. Pilih satu tanggal. Jendela tertutup dan jadwal menampilkan rentang yang memuat tanggal itu.
4. Buka lagi, lalu tekan Esc atau klik di luar jendela. Jendela tertutup dan jadwal tidak berubah.
5. Klik batang **Pendaftaran** pada pelatihan yang tautannya sudah diisi. Ringkasannya memuat **Buka pendaftaran**.
6. Ulangi di **Dasbor** dan di layar ponsel.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 412 lulus |
| Coverage baris | 99,29% |
| Playwright, semua area | 107 lulus |

Uji tampilan dijalankan pada database sementara yang terpisah, agar data uji manual tidak berubah.

## Area UI terdampak

Semua area, karena CSS dan JavaScript bersama berubah. Perubahan utamanya di `@dashboard`, `@kalender`, dan `@pelaksanaan`.

## Keamanan & data pribadi

Otorisasi dan kebijakan CSP tidak berubah. Kalender hanya memuat jumlah pelaksanaan. Tidak ada data pribadi, dependensi, atau migrasi baru.
