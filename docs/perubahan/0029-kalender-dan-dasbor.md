# 0029: Kalender dan dasbor

- Branch: `feat/kalender-dan-dasbor`
- Tanggal: 26 Desember 2026
- Acuan: tahap 7 di [rencana demo](../rencana-demo.md), [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md) bagian 7 dan Tabel 17

## Ringkasan

- **Dasbor** menampilkan tindakan teratas, jadwal pelaksanaan, pendaftaran yang dibuka, pelatihan yang berjalan, capaian PK, dan rekap pelatihan selesai. Memilih pelatihan yang berjalan membuka daftar pertanggungjawabannya.
- Menu **Kalender pelaksanaan** memuat jadwal dalam tampilan minggu, bulan, atau daftar. Di ponsel, jadwal selalu berupa daftar.
- **Lonceng "Perlu tindakan"** mengelompokkan rencana, BA/SK/ST Peserta, SPF, bukti lain, dan hasil peserta. Setiap tindakan membuka isian yang dituju dan hilang setelah datanya lengkap.
- BA, SK, dan ST Peserta, ST Panitia, serta silabus diingatkan mulai H-3 hari kerja.
- Mulai 1 Desember, dasbor menyebut pelatihan yang buktinya belum lengkap menjelang tutup buku.
- Rekap memuat donat status pelatihan dan kelulusan, jumlah peserta per tahapan, serta tabel per akademi.
- Ringkasan "Akun Anda" pindah dari dasbor ke halaman **Keamanan akun**.

Tidak ada migrasi. Seluruh isi dihitung dari data yang sudah ada.

## Keputusan yang dicatat

Sepuluh aturan pada [perubahan 0028](0028-hasil-dan-pk.md) disetujui pemilik proyek dan dicatat sebagai B58 sampai B67 di alur bisnis.

## Perlu konfirmasi

| Aturan yang diterapkan | Alasan |
|---|---|
| Lonceng, "Perlu tindakan", dan peringatan tutup buku hanya tampil bagi Super Admin; pegawai lain melihat jadwal, kelengkapan, capaian, dan rekap | Selama demo hanya Super Admin yang dapat mengisi |
| Rencana Draf, Diajukan, dan Dikembalikan ikut tampil di jadwal dengan keterangan status, dan ikut diingatkan | Jadwal terdekat tetap terlihat walaupun belum ditetapkan |
| Pelatihan yang dibatalkan tidak tampil di jadwal dan tidak diingatkan, tetapi dihitung dalam donat status | Pelatihannya tidak terlaksana |
| Peringatan tutup buku mencakup semua pelatihan yang buktinya kurang, dan tetap tampil setelah 15 Desember sampai lengkap | Bukti masih dapat dilengkapi |
| Persentase kelulusan hanya memakai pelatihan yang seluruh jumlah pesertanya terisi; banyaknya disebut sebagai "Hasil terisi" | Hasil sebagian membuat persentase keliru |
| L dan P di rekap disembunyikan bila ada hasil yang hanya mencatat total | Jumlah L dan P tidak akan sama dengan totalnya |
| Tampilan bulan memuat tujuh minggu dan bergeser empat minggu | Pelatihan sebelum dan sesudah bulan berjalan tetap terlihat |
| Penyaring dasbor tidak mengubah "Perlu tindakan", peringatan tutup buku, dan Capaian PK | Tindakan tidak boleh tersembunyi karena penyaring |

Hari kerja dihitung Senin sampai Jumat. Libur nasional belum diperhitungkan, sesuai catatan pada alur bisnis.

Target PK 2026 belum tersedia (T2). Bagian Capaian PK menampilkan keadaan kosong sampai indikatornya diisi.

## Perbedaan dari desain Stitch

- Angka pada lonceng ditulis "99+" bila lebih dari 99. Jumlah lengkapnya ada di dalam panel.
- Teks jadwal yang terlalu panjang untuk batangnya ditulis di samping batang agar tetap terbaca.

## Cara menguji

1. Jalankan `make up`. Migrasi tidak diperlukan.
2. Sebagai Super Admin, tambahkan pelaksanaan dengan pelatihan yang berlangsung hari ini.
3. Buka **Dasbor**, lalu pilih pelatihan itu di "Sedang berjalan". Panel menampilkan bukti yang ada dan yang kurang.
4. Pilih lonceng, lalu salah satu tindakan. Isian yang dituju terbuka.
5. Lengkapi datanya, kemudian buka lonceng kembali. Tindakan itu sudah tidak ada.
6. Buka **Kalender pelaksanaan**. Ganti tampilan, geser periode, lalu pilih pelatihan untuk melihat ringkasannya.
7. Masuk sebagai pegawai biasa. Jadwal dan rekap terlihat, tetapi lonceng dan tombol isi tidak tampil.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 391 lulus |
| Coverage baris | 99,23% |
| Playwright, semua area | 89 lulus |
| Audit dependensi Composer dan npm | Tidak ada temuan |

Pemeriksaan aksesibilitas dilakukan otomatis. Pemeriksaan ini bukan audit WCAG lengkap dan belum diuji dengan pembaca layar.

## Area UI terdampak

Semua area, karena layout, rute, CSS, dan JavaScript bersama berubah. Area utama: `@dashboard`, `@kalender`, `@account`, dan `@hasil-peserta`.

## Keamanan & data pribadi

- Daftar tindakan (`/actions`) diperiksa dengan gate Super Admin di server. Pegawai lain ditolak dengan status 403.
- Panel di dasbor hanya menampilkan status bukti, tanpa tautannya.
- Tidak ada data pribadi baru. Rekap hanya memuat jumlah peserta.
- Isi panel lonceng dimuat dari server yang sama, sehingga CSP tidak berubah. Sesi, kebijakan kata sandi, dan pembatasan login juga tidak berubah. Tidak ada dependensi baru.
