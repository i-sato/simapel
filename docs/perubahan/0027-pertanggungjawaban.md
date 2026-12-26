# 0027: Pertanggungjawaban

- Branch: `feat/pertanggungjawaban`
- Tanggal: 26 Desember 2026
- Acuan: tahap 5 di [rencana demo](../rencana-demo.md), [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md) bagian 6

## Ringkasan

- Setiap pelaksanaan dan pelatihan baru langsung memiliki daftar bukti sesuai modenya: ST Panitia, bukti katering, bukti penginapan, BA, SK, dan ST Peserta, serta laporan.
- Kelengkapan ditulis sebagai jumlah beserta nama bukti yang kurang, misalnya "5 dari 8 lengkap. Belum ada: Bukti penginapan, SK Peserta, ST Peserta." Jumlahnya juga tampil di daftar pelatihan.
- Bukti dapat diberi nama bebas, diisi tautan dan tanggal dokumennya, ditambah, atau ditandai tidak berlaku dengan alasan.
- BA, SK, dan ST Peserta tampil berurutan. Bila SK diisi lebih dulu, data tetap tersimpan dan muncul pemberitahuan "SK Peserta sudah ada, BA Peserta belum ada."
- Super Admin mengubah daftar bukti standar dari menu akun. Perubahannya hanya berlaku untuk pelaksanaan dan pelatihan baru.
- Halaman detail disusun ulang sesuai desain final: daftar pelatihan di kiri, pertanggungjawaban pelatihan yang dipilih di kanan.
- Tautan silabus dan daftar peserta dapat diisi dari halaman detail.
- Draf pelaksanaan dapat dihapus.
- Status "Akan datang" disertai tanggal pembukaan berikutnya, misalnya "Gelombang 2 dibuka 15 Mei 2026".

## Keputusan pemilik proyek

Dicatat sebagai B50 sampai B54 di alur bisnis.

| Kode | Keputusan |
|---|---|
| B50 | SPF tidak wajib. SPF dihitung dalam kelengkapan hanya bila mitra penerima dipilih |
| B51 | Tautan daftar peserta dibuka oleh Super Admin dan admin utama pelatihan itu, dan pembukaannya dicatat di log audit. Menggantikan B46 |
| B52 | Pelaksanaan dapat dihapus hanya selama berstatus Draf |
| B53 | Pegawai tidak dibagi per unit atau tim, dan mitra tidak memiliki status aktif |
| B54 | Pelatihan berstatus "Akan datang" menampilkan tanggal pembukaan pendaftaran berikutnya |

## Perlu konfirmasi

| Aturan yang diterapkan | Alasan |
|---|---|
| Bukti standar tidak dapat dihapus, dan jenis serta sifat wajibnya terkunci | Bukti yang tidak diperlukan ditandai tidak berlaku, sehingga alasannya tercatat |
| Tautan bukti hanya tampil bagi Super Admin dan admin utama pelatihan itu; pegawai lain melihat statusnya | BA, SK, dan ST dapat memuat data pribadi peserta |
| Tautan SPF dan silabus tampil bagi semua pegawai | Tidak ditujukan untuk memuat data peserta |
| SPF dihitung lengkap setelah berstatus Terkirim | Status Selesai berarti surat belum sampai ke mitra |
| Laporan dihitung mulai sehari setelah tanggal selesai pelatihan | Sesuai "Wajib setelah selesai" pada Tabel 7 |
| Bukti dapat diisi pada semua status rencana | Sama dengan SPF (B45) |
| Bila mode berubah, bukti standar yang masih kosong dan tidak sesuai mode baru dihapus; yang sudah diisi dipertahankan | Data yang sudah diisi tidak hilang |
| Cakupan bukti standar (pelaksanaan atau pelatihan) tidak dapat diubah setelah dibuat | Mencegah salinan yang tidak konsisten |

Migrasi mengisi tujuh bukti standar dari Tabel 7. Isi ini adalah pengaturan awal, bukan data simulasi (B19).

## Belum termasuk

- Jumlah pendaftar dan hasil peserta (tahap 6).
- Peringatan bukti di dasbor dan lonceng (tahap 7).
- Tautan pantauan kemajuan untuk grup peserta. Kebutuhannya masih dibahas.

## Cara menguji

1. Jalankan `make up`, lalu `make migrate`. Migrasi menambah dua tabel; data yang ada tidak berubah. Pelaksanaan yang dibuat sebelum migrasi tidak memiliki daftar bukti.
2. Sebagai Super Admin, tambah pelaksanaan luring tanpa mitra. Halaman detail menampilkan "0 dari 7 lengkap" dan nama bukti yang kurang. SPF tidak dihitung.
3. Isi tautan SK Peserta. Pemberitahuan urutan tampil dan kelengkapan bertambah.
4. Tandai bukti penginapan tidak berlaku dengan alasan. Jumlah yang dihitung berkurang satu.
5. Tambah bukti "Bukti katering hari ke-2", lalu hapus.
6. Buka daftar peserta, lalu periksa catatannya di log audit.
7. Masuk sebagai pegawai yang bukan admin utama. Status bukti terlihat, tetapi tautan bukti dan daftar peserta tidak tampil.
8. Hapus pelaksanaan yang masih Draf.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 309 lulus |
| Coverage baris | 99,07% |
| Playwright, semua area | 71 lulus |

Pemeriksaan aksesibilitas dilakukan otomatis. Pemeriksaan ini bukan audit WCAG lengkap dan belum diuji dengan pembaca layar.

## Area UI terdampak

Semua area, karena rute, CSS, dan komponen bersama berubah. Area utama: `@pelaksanaan` dan `@bukti-standar`.

## Keamanan & data pribadi

- Tidak ada berkas atau isi daftar peserta yang disimpan. Yang disimpan hanya tautan `https://`, dan akses berkasnya tetap diatur di platform penyedia.
- Alamat daftar peserta tidak lagi ditulis di halaman detail. Tombolnya melewati pemeriksaan hak di server dan dicatat sebelum pengguna diarahkan. Formulir ubah milik Super Admin tetap menampilkan alamatnya.
- Orang yang sudah mengetahui alamat berkas dapat membukanya tanpa SIMAPEL, sehingga akses berkas tetap harus dibatasi.
- Alasan tidak berlaku berupa teks bebas, jadi jangan diisi data pribadi. Alasan dan tautan tidak masuk log audit.
- Penambahan, pengubahan, dan penghapusan diperiksa pada rute dan diperiksa ulang di use case.
- CSP, sesi, kebijakan kata sandi, dan pembatasan login tidak berubah. Tidak ada dependensi baru.
