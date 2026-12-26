# 0025: Pelaksanaan dan pelatihan

- Branch: `feat/pelaksanaan-pelatihan`
- Tanggal: 26 Desember 2026
- Acuan: tahap 3 di [rencana demo](../rencana-demo.md), [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md), [ADR 0014](../adr/0014-tahun-anggaran-pelaksanaan-dan-penjadwal.md)

## Ringkasan

- Super Admin mengelola tahun anggaran, batas *onboarding*, dan akademinya. Akademi yang sudah dipakai pelatihan hanya dapat dinonaktifkan.
- Mulai 15 Desember, tahun anggaran berikutnya dibuat otomatis dengan status Persiapan. Akademi aktif dan batas *onboarding* disalin dari tahun berjalan.
- Satu pelaksanaan memuat periode, lokasi, dan satu atau lebih pelatihan. Setiap pelatihan memiliki akademi, tema, level, tanggal, target, JP, silabus, dan ketentuannya sendiri.
- Tanggal periode dapat dipilih di kalender. Kalender menampilkan jumlah pelaksanaan yang sudah terjadwal pada setiap tanggal.
- Pelaksanaan lain yang tanggalnya beririsan ditampilkan. Bila lokasinya sama, pengguna memilih gabung atau pisah.
- Rencana diajukan, lalu ditetapkan atau dikembalikan dengan catatan. Pelatihan pada rencana yang sudah ditetapkan dapat dibatalkan dan dipulihkan.
- Daftar pelatihan dapat dicari dan disaring. Pilihan tahun anggaran ada di topbar.
- Super Admin dapat membaca log audit dari menu akun.

## Perlu konfirmasi

Aturan berikut belum tertulis di alur bisnis dan merupakan usulan:

| Aturan yang diterapkan | Alasan |
|---|---|
| Rencana yang sedang diajukan tidak dapat diubah | Isi yang ditetapkan harus sama dengan isi yang diperiksa |
| Pelatihan pada rencana yang sudah ditetapkan tidak dapat dihapus, hanya dibatalkan | Riwayatnya tetap ada |
| Pelaksanaan yang seluruh pelatihannya dibatalkan tidak dihitung dalam irisan dan angka kalender | Tidak ada kegiatan yang berlangsung |
| Draf pelaksanaan yang salah dibuat belum dapat dihapus | Tidak ada tombol hapus di desain final |
| Log audit dibangun pada tahap ini | Ada di desain, tetapi belum dijadwalkan di rencana demo |

## Belum termasuk

- Status "Pendaftaran", gelombang, kuota pendaftar, SPF, petugas, dan logistik (tahap 4).
- Kalender utama, ringkasan dasbor, dan lonceng (tahap 7).

## Cara menguji

1. Jalankan `make up`, lalu `make migrate`. Migrasi hanya menambah empat tabel. Untuk mulai dari kosong, gunakan `make fresh`, yang **menghapus seluruh data lokal**, lalu `make user`.
2. Masuk sebagai Super Admin dan ikuti langkah di dasbor: tambah tahun anggaran, aktifkan, lalu tambah akademi.
3. Buat pelaksanaan di satu lokasi dengan dua pelatihan yang tanggalnya berbeda, lalu ajukan dan tetapkan.
4. Buat pelaksanaan lain di lokasi yang sama dengan tanggal beririsan. Pilihan gabung atau pisah tampil.
5. Isi tanggal selesai setelah 15 Desember. Pemberitahuan tutup buku tampil dan rencana tetap tersimpan.
6. Buka menu akun, lalu Log audit.

Pembuatan tahun anggaran otomatis dapat dicoba dengan `docker compose exec app php artisan simapel:fiscal-year:prepare`. Pada 26 Desember 2026, perintah ini membuat TA 2027 berstatus Persiapan bila TA 2026 sudah ada. Sebelum 15 Desember, perintah ini tidak membuat apa pun.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 239 lulus |
| Coverage baris | 98,68% |
| Playwright, semua area | 66 lulus |

Pemeriksaan aksesibilitas dilakukan otomatis pada lebar 1280px dan 390px. Pemeriksaan ini bukan audit WCAG lengkap dan belum diuji dengan pembaca layar.

## Area UI terdampak

Semua area. Area baru: `@pelaksanaan`, `@tahun-anggaran`, dan `@audit`.

## Keamanan & data pribadi

- Perubahan data hanya dapat dilakukan Super Admin. Hak akses diperiksa pada rute dan diperiksa ulang di use case.
- Pegawai dapat membaca daftar dan rincian pelatihan.
- Tidak ada jenis data pribadi baru. Halaman log audit menampilkan nama pelaku kepada Super Admin, tanpa alamat IP dan perangkat.
- Isi catatan perbaikan tidak disalin ke log audit karena berupa teks bebas.
- CSP, sesi, kebijakan kata sandi, dan pembatasan login tidak berubah.
- Tidak ada dependensi Composer atau npm baru. Docker memiliki layanan baru `scheduler` yang memakai image aplikasi.
