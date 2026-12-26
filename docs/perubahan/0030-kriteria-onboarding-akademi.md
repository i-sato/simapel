# 0030: Kriteria onboarding per akademi

- Branch: `feat/kriteria-onboarding-akademi`
- Tanggal: 27 Desember 2026
- Acuan: masukan pemilik proyek saat uji manual
- Bergantung pada: [perubahan 0029](0029-kalender-dan-dasbor.md), yang perlu di-merge lebih dulu

## Ringkasan

- **Kriteria *onboarding*** dicatat pada setiap akademi sebagai teks opsional, misalnya "Minimal 90% modul". Batas *onboarding* per tahun anggaran dihapus, karena kriteria tiap akademi dapat berbeda (B68).
- Formulir hasil peserta menampilkan kriteria akademi pelatihannya. Bila kosong, keterangannya tidak tampil. Perhitungan persentase tidak berubah.
- Kriteria ikut disalin saat tahun anggaran berikutnya dibuat, baik manual maupun otomatis.
- Tautan di pemilih tahun anggaran menjadi **Kelola tahun anggaran dan akademi**, agar letak pengelolaan akademi mudah ditemukan.
- **Panel samping dan dialog dapat ditutup dengan klik di luar**, termasuk lonceng. Bila ada isian yang belum disimpan, SIMAPEL bertanya dulu. Pertanyaan yang sama berlaku untuk tombol Escape.
- Kolom "Objek" di log audit menjadi **Keterangan**, karena isinya kalimat.
- Ikon panah pada semua pilihan dropdown berjarak 12px dari tepi kanan. Sebelumnya ikon bawaan browser menempel di tepi.

## Migrasi

Satu migrasi memindahkan batas setiap tahun anggaran ke seluruh akademinya. Batas 85, misalnya, menjadi "Minimal 85% modul". Tahun anggaran tanpa akademi tidak memiliki tempat untuk menyimpan nilainya, sehingga batasnya hilang.

Pembatalan migrasi mengembalikan batas menjadi 90 untuk semua tahun, karena teks bebas tidak dapat diubah kembali menjadi angka.

## Perlu konfirmasi

Kriteria **lulus** masih sama untuk semua akademi, yaitu "Menyelesaikan seluruh modul" (B7). Pemilik proyek belum menjawab apakah kriteria ini juga dapat berbeda.

## Cara menguji

1. Jalankan `make up`, lalu `make migrate`.
2. Sebagai Super Admin, buka pemilih TA di topbar dan pilih **Kelola tahun anggaran dan akademi**.
3. Tambah atau ubah satu akademi, lalu isi kriteria *onboarding*-nya.
4. Buka **Hasil peserta** untuk pelatihan akademi itu yang sudah selesai. Kriterianya tampil di bawah *Onboarding*.
5. Buka panel **Tambah akademi**, lalu klik area gelap di luarnya. Panel tertutup.
6. Buka panel itu lagi, isi singkatannya, lalu klik di luar. SIMAPEL menanyakan isian yang belum disimpan.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 390 lulus |
| Coverage baris | 99,23% |
| Playwright, semua area | 94 lulus |
| Migrasi maju dan mundur | Berhasil; batas 85 menjadi "Minimal 85% modul" |

Uji tampilan dan migrasi dijalankan pada database sementara yang terpisah, agar data uji manual tidak berubah.

## Area UI terdampak

Semua area, karena layout, CSS, dan JavaScript bersama berubah. Area utama: `@tahun-anggaran`, `@hasil-peserta`, `@layout`, `@mitra`, dan `@dashboard`.

## Keamanan & data pribadi

- Isian kriteria diperiksa di server, maksimal 100 karakter. Hanya Super Admin yang dapat mengubahnya, dan perubahannya dicatat di log audit.
- Tidak ada data pribadi baru, dependensi baru, atau perubahan CSP dan sesi.
