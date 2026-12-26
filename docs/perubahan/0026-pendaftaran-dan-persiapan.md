# 0026: Pendaftaran dan persiapan

- Branch: `feat/pendaftaran-persiapan`
- Tanggal: 26 Desember 2026
- Acuan: tahap 4 di [rencana demo](../rencana-demo.md), [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)

## Ringkasan

- Setiap pelatihan mencatat kuota pendaftar, satu gelombang pendaftaran atau lebih, admin utama Digitalent, pengajar beserta institusinya, tautan daftar peserta, dan target per wilayah.
- Status pelatihan "Pendaftaran" tampil otomatis selama ada gelombang yang dibuka dan pelatihan belum dimulai. Bila gelombang masih dibuka saat pelatihan berjalan, statusnya Berjalan dengan keterangan "Pendaftaran masih dibuka".
- Satu pelaksanaan dapat memiliki beberapa mitra penerima SPF. Pembuat, status, dan tautan surat diisi per mitra dari halaman detail.
- Pelaksanaan mencatat panitia balai. Mode luring juga mencatat jumlah panitia daerah, tempat pelatihan, tempat pembukaan, penyedia katering, dan penyedia penginapan.
- Detail pegawai menampilkan kepanitiaan pada tahun anggaran yang dipilih, dikelompokkan menjadi akan datang, berjalan, dan selesai.
- Daftar mitra menampilkan jumlah pelaksanaan pada tahun anggaran yang dipilih.

## Aturan yang disetujui

Pemilik proyek menyetujui aturan berikut pada 26 Desember 2026. Aturan ini dicatat sebagai B44 sampai B49 di alur bisnis. Kuncian rencana dan pembatalan pelatihan dari perubahan 0025 juga disetujui (B43).

| Aturan yang diterapkan | Alasan |
|---|---|
| Mitra yang SPF-nya sudah dikerjakan tidak dapat dilepas dari pelaksanaan | Status dan tautan suratnya tidak hilang tanpa sengaja |
| SPF dapat diperbarui pada semua status rencana, termasuk Diajukan | Surat dapat dikerjakan sebelum rencana ditetapkan |
| Status Terkirim tidak mewajibkan tautan surat | Kewajiban tautan belum diputuskan |
| Tautan daftar peserta hanya tampil bagi Super Admin | Berkasnya memuat data pribadi |
| Di antara dua gelombang, status pelatihan kembali "Akan datang" | Pada hari itu tidak ada pendaftaran yang dibuka |
| Mengganti mode dari luring menghapus isian tempat, panitia daerah, katering, dan penginapan | Isian itu hanya berlaku untuk luring |
| Pegawai nonaktif tidak dapat dipilih, tetapi penugasan lamanya dipertahankan | Riwayat tetap benar |

## Perlu konfirmasi

Tombol hapus untuk draf pelaksanaan belum dibuat dan menunggu keputusan.

Kolom "Unit" pada detail pegawai dan "Status aktif" pada mitra ada di desain, tetapi belum dibuat karena datanya belum diputuskan.

## Belum termasuk

- Bukti pertanggungjawaban dan kelengkapannya (tahap 5).
- Jumlah pendaftar dan hasil peserta (tahap 6).
- Peringatan jadwal panitia (B27) dan honor pengajar (B31).

## Cara menguji

1. Jalankan `make up`, lalu `make migrate`. Migrasi menambah enam tabel dan tujuh kolom yang boleh kosong; data yang ada tidak berubah.
2. Masuk sebagai Super Admin, tambah mitra "Politeknik Negeri Cilacap", lalu tambah pelaksanaan luring di lokasi itu dengan periode 25 Mei–19 Juni 2026.
3. Pilih mitra tersebut dan tambahkan lima pelatihan DTA dengan kuota 123, 86, 90, 208, dan 242. Isi dua atau tiga gelombang pada tiap pelatihan. Gunakan nama pengajar fiktif.
4. Isi satu gelombang yang tutup setelah tanggal mulai. Pemberitahuan tampil dan data tetap tersimpan.
5. Pilih panitia balai, simpan, lalu buka nama panitia dari halaman detail.
6. Pilih "Perbarui SPF", ubah statusnya menjadi Terkirim, dan simpan.
7. Masuk sebagai pegawai biasa. Tombol ubah dan tautan daftar peserta tidak tampil.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 279 lulus |
| Coverage baris | 98,88% |
| Playwright, semua area | 67 lulus |

Contoh lima tema Politeknik Negeri Cilacap diuji otomatis dengan data orang fiktif. Pemeriksaan aksesibilitas dilakukan otomatis. Pemeriksaan ini bukan audit WCAG lengkap dan belum diuji dengan pembaca layar.

Pemeriksa target klik di uji UI kini mengukur label pembungkus untuk kotak centang dan pilihan radio, karena seluruh label itu dapat diklik. Batasnya tetap 44px.

## Area UI terdampak

Semua area, karena rute, CSS, dan komponen bersama berubah. Area utama: `@pelaksanaan`, `@pegawai`, dan `@mitra`.

## Keamanan & data pribadi

- Data pribadi baru: panitia balai, admin utama, pembuat SPF, serta nama dan institusi pengajar. Inventarisnya ada di [kepatuhan PDP](../kepatuhan-pdp.md).
- Isi daftar peserta tidak disimpan di SIMAPEL. Yang disimpan hanya tautannya, dan aksesnya diatur di platform penyedia.
- Tautan hanya diterima bila diawali `https://`.
- Perubahan data hanya dapat dilakukan Super Admin, diperiksa pada rute dan diperiksa ulang di use case.
- Log audit tidak memuat nama pengajar, nama petugas, atau tautan.
- CSP, sesi, kebijakan kata sandi, dan pembatasan login tidak berubah. Tidak ada dependensi baru.
- `nesbot/carbon` diperbarui dari 3.16.1 ke 3.17.0 untuk menutup dua peringatan keamanan yang terbit pada 26 Desember 2026.
