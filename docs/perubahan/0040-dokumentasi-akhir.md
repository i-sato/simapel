# 0040: Dokumentasi teknis dan panduan pengguna

- Branch: `docs/dokumentasi-akhir`
- Tanggal: 27 Desember 2026
- Acuan: tahap 8 di [rencana demo](../rencana-demo.md)
- Bergantung pada: [perubahan 0039](0039-alur-penuh.md)

## Ringkasan

- [Panduan pengguna](../panduan/panduan-pengguna.md) untuk Super Admin dan pegawai: langkah kerja dari masuk sampai mengisi capaian PK, dengan 29 tangkapan layar dari aplikasi.
- Dokumentasi teknis dicocokkan kembali dengan aplikasi: tabel dan kolom, rute, hak akses, peristiwa audit, layanan Docker, dan status setiap alur.
- [Laporan pengembangan](../laporan/laporan-simapel.md) untuk pimpinan dan lampiran. Isinya ringkas dan tidak memuat celah keamanan, konfigurasi, rute, maupun prosedur server.
- Langkah memasang SIMAPEL dari hasil clone dan letak berkas Docker ditulis di `README.md` dan [pengembangan.md](../pengembangan.md).
- [Versi Word](../word/) untuk ketiga dokumen. Markdown tetap menjadi sumbernya, dan `make docs` membuat ulang berkas Word. ADR dan catatan perubahan tetap hanya dalam Markdown.

## Tata letak Word

| Berkas | Tata letak |
|---|---|
| Dokumentasi teknis (16 bab) | Dokumen formal: sampul, daftar isi, daftar tabel dan gambar, BAB 1, 1.1, dan 1.1.1 |
| Laporan pengembangan (5 bab) | Naskah kedinasan: sampul, daftar isi, daftar tabel dan gambar, BAB I, A., dan 1. |
| Panduan pengguna | Dokumen umum tanpa sampul dan nomor bab |

- Nomor halaman di daftar isi terisi setelah Word memperbarui isian. Saat berkas dibuka, Word menanyakannya; pilih Ya.
- Sampul memakai logo Komdigi dari pemilik proyek, disimpan di `scripts/docs/logo-komdigi.png`.

## Cara menguji

1. Buka ketiga berkas di `docs/word/` dengan Word dan setujui pembaruan isian.
2. Jalankan `make docs`, lalu pastikan perintah selesai tanpa pesan kesalahan.
3. Ikuti panduan pengguna di aplikasi, misalnya bagian Menyusun pelaksanaan.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Pemasangan dari clone baru dengan `make setup` | Lulus, 4 menit 9 detik; 413 tes PHPUnit lulus |
| Tautan antardokumen Markdown | Semua tujuan tersedia |
| Tampilan ketiga berkas Word | Diperiksa lewat LibreOffice; belum diperiksa di Microsoft Word |
| `make lint`, `make stan`, dan tes pembuat dokumen | Lulus |

Kode aplikasi tidak berubah, sehingga uji UI mengandalkan CI.

## Area UI terdampak

Tidak ada perubahan tampilan.

## Keamanan & data pribadi

Tangkapan layar memakai nama, NIP, dan tautan sintetis. Pembuat berkas Word memakai pustaka yang sudah ada di Laravel, tanpa dependensi baru. Tidak ada migrasi atau data pribadi baru.

Repositori dijadikan privat pada 27 Desember 2026 sebelum dokumentasi ini di-push. Untuk pihak di luar tim teknis, bagikan laporan pengembangan, bukan dokumentasi teknis lengkap.
