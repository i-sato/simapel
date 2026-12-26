# 0032: Daftar tema pelatihan, pilihan dari daftar, dan batch otomatis

- Branch: `feat/tema-pelatihan`
- Tanggal: 27 Desember 2026
- Acuan: masukan pemilik proyek saat uji manual; keputusan B69 sampai B72 di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)
- Bergantung pada: [perubahan 0031](0031-isian-nip-angka.md). Merge PR tersebut lebih dulu.

## Ringkasan

**Tema pelatihan**

- Menu baru **Tema pelatihan** untuk Super Admin: tambah, ubah nama, aktifkan, dan nonaktifkan. Tema tidak dapat dihapus.
- Nama yang hanya berbeda huruf besar, spasi, atau tanda baca dianggap sama dan ditolak.
- Perubahan nama berlaku untuk semua pelatihan yang memakai tema itu.
- Tema nonaktif tidak dapat dipilih untuk pelatihan baru. Pelatihan yang sudah memakainya tetap dapat disimpan.

**Pilihan dari daftar**

- Tema dan admin utama Digitalent menjadi isian yang dapat dicari. Teks yang tidak dipilih dari daftar ditolak di browser dan di server.
- Mitra penerima SPF dan panitia balai tampil setelah diketik, paling banyak 20 sekaligus. Yang sudah dipilih selalu terlihat di atas.
- Lokasi, pengajar, institusi, tempat, katering, penginapan, dan LSP tetap diketik bebas karena belum memiliki daftar.

**Batch otomatis**

- Setelah tema dipilih, batch terisi dengan batch terbesar tema itu pada tahun anggaran yang sama ditambah satu. Bila belum ada, isinya 1.
- Batch tetap dapat diubah. Bila temanya diganti, batch dihitung ulang meskipun sebelumnya sudah diubah.
- Bila hanya tanggalnya pindah ke tahun lain, batch yang sudah diubah manual dipertahankan.
- Draf dan pelatihan yang dibatalkan ikut dihitung. Dua pelatihan bertema sama dalam satu formulir mendapat nomor berurutan.
- Batch pelatihan yang sudah tersimpan tidak berubah sendiri. Batch lokasi tetap diisi manual.

## Yang perlu diketahui

Kolom batch pada berkas jadwal tidak seragam: TA 2024 umumnya mengikuti tema, sedangkan TA 2026 tampaknya mengikuti akademi. Pemilik proyek memilih per tema, sehingga nomor di SIMAPEL dapat berbeda dari berkas TA 2026.

Batch adalah usulan, bukan nomor yang dikunci. Bila dua orang menyusun pelatihan bertema sama pada saat bersamaan, keduanya dapat memperoleh nomor yang sama.

## Migrasi

`2026_12_27_000002_create_themes_table` membuat tabel `themes`, mengisinya dari tema pelatihan yang sudah ada, lalu mengganti kolom `trainings.theme` dengan `theme_id`. Ejaan yang setara digabung menjadi satu tema, sehingga perbedaan ejaannya tidak kembali saat migrasi dibatalkan. Migrasi maju dan mundur sudah dicoba dengan 19 pelatihan sintetis.

## Cara menguji

1. Sebagai Super Admin, buka **Tema pelatihan** dan tambahkan dua tema. Coba tambahkan nama yang sama dengan huruf berbeda; sistem menolaknya.
2. Buka **Pelatihan**, lalu **Tambah pelaksanaan**. Isi tanggal, kemudian ketik sebagian nama tema dan pilih dari daftar. Batch terisi 1.
3. Simpan sebagai draf, lalu buat pelaksanaan lain pada tahun yang sama dengan tema itu. Batch terisi 2.
4. Ubah batch menjadi angka lain, lalu ganti temanya. Batch dihitung ulang.
5. Ketik nama tema yang tidak ada di daftar, lalu simpan. Pesan "Pilih dari daftar." tampil.
6. Ketik nama pada **Cari mitra** dan **Cari pegawai**, lalu centang hasilnya. Pilihan tetap terlihat setelah pencarian diganti.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode, analisis statis, dan uji arsitektur | Bersih |
| PHPUnit | 405 lulus |
| Coverage baris | 99,25% |
| Playwright, semua area | 101 lulus |

Uji tampilan dijalankan pada database sementara yang terpisah, agar data uji manual tidak berubah.

## Area UI terdampak

`@tema` (baru), `@pelaksanaan`, dan `@dashboard` (langkah persiapan). CSS, ikon, menu, dan migrasi ikut berubah, sehingga semua area diuji.

## Keamanan & data pribadi

- Pengelolaan tema diperiksa oleh gate `manage-organization` pada rute dan oleh use case.
- Server memeriksa ulang setiap pilihan: tema harus ada dan aktif, dan pegawai harus aktif untuk tugas baru.
- Perubahan tema dicatat di log audit. Tidak ada data pribadi, dependensi, atau pelonggaran CSP baru.
