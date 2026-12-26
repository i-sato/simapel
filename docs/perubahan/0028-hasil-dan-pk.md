# 0028: Hasil peserta dan target PK

- Branch: `feat/hasil-dan-pk`
- Tanggal: 26 Desember 2026
- Acuan: tahap 6 di [rencana demo](../rencana-demo.md), [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md) bagian 7

## Ringkasan

- Menu **Hasil peserta** memisahkan pelatihan selesai yang perlu diisi dan yang sudah diisi.
- Jumlah pendaftar, diterima, *onboarding*, dan lulus diisi per L dan P, atau total saja bila rinciannya tidak tersedia. Pelatihan dengan sertifikasi juga memiliki jumlah sertifikasi dan kompeten.
- Persentase lulus, sertifikasi, dan kompeten dihitung otomatis dengan rumus Tabel 10. Pengguna tidak dapat mengetik persentasenya.
- Hasil boleh disimpan bertahap. Angka 0 dibedakan dari kolom yang belum diisi.
- Menu **Target PK** memuat indikator per tahun anggaran dengan satuan orang atau persentase. Target dan realisasi diisi manual, dan capaiannya dihitung.
- Formulir indikator menampilkan jumlah atau persentase lulus yang tercatat di SIMAPEL sebagai pembanding. Pembanding ini tidak mengubah realisasi.
- Halaman detail pelaksanaan menampilkan ringkasan hasil pelatihan yang sudah selesai.

### Perbaikan pada halaman pelaksanaan

Pesan "Pelaksanaan disimpan." kadang tidak tampil setelah penyimpanan. Penyebabnya adalah pemeriksaan irisan tanggal yang tertunda: permintaannya terkirim bersamaan dengan formulir dan menghabiskan pesan tersebut. Data tetap tersimpan. Pemeriksaan yang tertunda sekarang dibatalkan saat formulir dikirim. Sebelum diperbaiki, 4 dari 30 pengulangan uji gagal; sesudahnya 60 pengulangan lulus.

## Perlu konfirmasi

| Aturan yang diterapkan | Alasan |
|---|---|
| Hasil hanya dapat diisi setelah pelatihan selesai, pada semua status rencana | Status rencana yang tertinggal tidak menghambat rekap |
| Pelatihan berpindah ke "Sudah diisi" setelah keempat jumlah terisi, ditambah sertifikasi dan kompeten bila ada sertifikasi | Hasil yang baru sebagian tetap terlihat perlu dilengkapi |
| Jumlah setiap tahapan tidak boleh melebihi tahapan sebelumnya, termasuk L dan P masing-masing | Mencegah salah ketik |
| Peserta sertifikasi yang melebihi jumlah lulus hanya diberi pemberitahuan | Data tetap dapat disimpan |
| Semua pegawai dapat melihat hasil dan target PK; hanya Super Admin yang mengubah | Mengikuti pembagian hak selama demo |
| Tanggal data wajib bila realisasi diisi | Realisasi perlu diketahui posisinya |
| Nama indikator tidak boleh sama dalam satu tahun dan akademi | Mencegah indikator ganda |
| Indikator dapat dihapus | Targetnya diisi manual, sehingga salah catat perlu dapat dibatalkan |
| Akademi yang dipakai indikator PK tidak dapat dihapus, hanya dinonaktifkan | Sama dengan akademi yang dipakai pelatihan |
| Pelatihan yang dibatalkan tidak dihitung dalam pembanding | Pelatihannya tidak terlaksana |

Indikator dan target PK 2026 belum tersedia (T2). Halaman Target PK dimulai kosong dan tidak memuat angka contoh.

## Perbedaan dari desain Stitch

- Semua persentase berwarna biru. Desain memakai hijau pada sebagian angka, padahal batas "baik" belum ditetapkan.
- Kolom "Diperbarui" menjadi "Tanggal data", sesuai Tabel 9 dan label formulirnya.
- Teks pembanding menyebut cakupannya, misalnya "dari 3 pelatihan".
- Halaman kosong mengarah ke daftar pelatihan karena kalender baru dibangun pada tahap 7. Teks tentang dasbor juga ditunda sampai tahap itu.

## Belum termasuk

- Capaian PK dan peringatan hasil peserta di dasbor dan lonceng (tahap 7).
- Kalender pelatihan (tahap 7).

## Cara menguji

1. Jalankan `make up`, lalu `make migrate`. Migrasi menambah dua tabel; data yang ada tidak berubah.
2. Sebagai Super Admin, buka **Hasil peserta** dan pilih pelatihan yang sudah selesai.
3. Isi pendaftar saja, lalu simpan. Pelatihan tetap berada di "Perlu diisi".
4. Lengkapi jumlah lainnya. Persentase berubah saat angka diketik, dan pelatihan berpindah ke "Sudah diisi".
5. Isi jumlah lulus yang lebih besar daripada *onboarding*. Penyimpanan ditolak dengan penjelasan di kolomnya.
6. Buka **Target PK**, tambah satu indikator, lalu isi target, realisasi, dan tanggal datanya. Capaian dihitung.
7. Masuk sebagai pegawai biasa. Kedua halaman terlihat, tetapi tombol isi, ubah, dan hapus tidak tampil.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 351 lulus |
| Coverage baris | 99,18% |
| Playwright, semua area | 79 lulus |

Pemeriksaan aksesibilitas dilakukan otomatis. Pemeriksaan ini bukan audit WCAG lengkap dan belum diuji dengan pembaca layar.

## Area UI terdampak

Semua area, karena rute, CSS, dan menu bersama berubah. Area utama: `@hasil-peserta`, `@target-pk`, `@pelaksanaan`, dan `@tahun-anggaran`.

## Keamanan & data pribadi

- Hanya jumlah peserta yang disimpan, tanpa nama atau identitas. Jumlah yang sangat kecil masih dapat mengarah ke orang tertentu bila digabung dengan sumber lain.
- Pengisian hasil dan pengelolaan indikator diperiksa pada rute dan diperiksa ulang di use case. Setiap perubahan dicatat di log audit.
- Angka diperiksa di server; hitungan di peramban hanya pratinjau.
- CSP, sesi, kebijakan kata sandi, dan pembatasan login tidak berubah. Tidak ada dependensi baru.
