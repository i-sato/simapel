# 0024: Tema terang

- Branch: `feat/tema-baru`
- Tanggal: 26 Desember 2026
- Acuan: tahap 2 di [rencana demo](../rencana-demo.md), [desain final](../desain/stitch/README.md), [ADR 0013](../adr/0013-tema-terang-dan-aset-lokal.md)

## Ringkasan

- Semua halaman yang ada memakai tema terang, biru `#104e98`, dan font Poppins.
- Topbar memuat menu akun (Keamanan akun, Keluar). Navigasi kiri dikelompokkan menjadi Kerja harian dan Data. Di ponsel, keduanya menjadi satu menu.
- Mitra ditambah dan diubah lewat panel samping, serta dapat disaring menurut wilayah.
- Pegawai dan mitra memiliki keadaan kosong yang menjelaskan langkah berikutnya.
- Halaman masuk memiliki tombol untuk menampilkan kata sandi.
- Pengguna yang tidak berhak melihat pesan akses ditolak tanpa kehilangan navigasi.
- Rencana dokumentasi teknis final, panduan pengguna bergambar, dan versi .docx ditambahkan ke tahap 8.

## Perbedaan dari desain

| Desain | Aplikasi | Alasan |
|---|---|---|
| Kalender, Pelatihan, Hasil peserta, Target PK, pemilih tahun anggaran, lonceng | Belum tampil | Halamannya dibangun pada tahap 3 sampai 7 |
| Log audit di menu akun | Belum tampil | Aktivitas sudah dicatat, tetapi halamannya belum dijadwalkan di rencana demo |
| Kolom "Unit atau tim" pada pegawai | Jabatan dan Peran | Data unit atau tim tidak ada sejak tim kerja dihapus; perlu konfirmasi |
| Jumlah pelaksanaan dan status aktif mitra | Belum tampil | Jumlah memerlukan data pelaksanaan (tahap 3); status aktif mitra belum ada di data |
| Penyaring tanpa tombol | Ada tombol "Terapkan" | Hasil tidak berubah tiba-tiba saat memakai papan ketik |
| Halaman masuk tanpa keterangan | Ada keterangan pencatatan akses | Pemberitahuan pemrosesan data pribadi |

## Cara menguji

1. Jalankan `make up`, lalu masuk sebagai Super Admin. Tidak ada migrasi.
2. Buka menu akun, tutup dengan Escape.
3. Tambah mitra, lalu coba nama yang sama. Pesan galat tampil di panel dan isian tidak hilang.
4. Perkecil jendela sampai lebar ponsel, lalu buka menu.
5. Masuk sebagai pegawai dan buka `/employees`. Pesan akses ditolak tampil bersama navigasinya.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 157 lulus |
| Coverage baris | 97,20% |
| Playwright, semua area | 42 lulus |

Pemeriksaan aksesibilitas mencakup kontras teks, nama kontrol, label isian, target klik 44px, dan gulir horizontal pada lebar 1280px dan 390px. Pemeriksaan ini bukan audit WCAG lengkap dan belum diuji dengan pembaca layar.

## Area UI terdampak

Semua area: `@auth`, `@account`, `@dashboard`, `@layout`, `@security`, `@errors`, `@pegawai`, `@mitra`.

## Keamanan & data pribadi

- CSP, sesi, kebijakan kata sandi, dan pembatasan login tidak berubah.
- Font dan ikon dilayani dari SIMAPEL, sehingga tidak ada permintaan ke pihak ketiga.
- Panel mitra hanya dirender untuk Super Admin; rute penyimpanan tetap memeriksa hak akses.
- Tidak ada data pribadi baru dan tidak ada dependensi Composer atau npm baru.
