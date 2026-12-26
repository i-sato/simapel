# 0031: Isian NIP hanya angka dan tombol tampilkan kata sandi

- Branch: `feat/isian-nip-angka`
- Tanggal: 27 Desember 2026
- Acuan: masukan pemilik proyek saat uji manual

## Ringkasan

- **Isian NIP hanya menerima angka** saat menambah pegawai, mengubah pegawai, dan masuk. Huruf, spasi, dan tanda baca langsung dibuang, lalu keterangan "NIP hanya menerima angka." tampil di bawah isian.
- NIP yang disalin dengan spasi tetap terbaca utuh. Digit setelah yang ke-18 tidak dimasukkan, dan SIMAPEL memberi tahu.
- **Setiap isian kata sandi memiliki tombol tampilkan** di sebelah kanannya: halaman masuk, ganti kata sandi, kata sandi awal pegawai, dan kata sandi sementara. Setiap tombol hanya berlaku untuk isiannya sendiri.
- Isian kata sandi kini memakai satu komponen, `x-password-field`.

## Cara menguji

1. Sebagai Super Admin, buka **Pegawai**, lalu **Tambah pegawai**.
2. Ketik huruf pada isian NIP. Hurufnya tidak masuk dan keterangannya tampil.
3. Tempel NIP yang mengandung spasi. Angkanya masuk tanpa spasi.
4. Isi kata sandi awal, lalu klik ikon mata di sebelahnya. Kata sandi tampil, sedangkan isian ulangnya tetap tersembunyi.
5. Buka **Keamanan akun** dan coba ikon yang sama pada ketiga isiannya.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 391 lulus |
| Coverage baris | 99,23% |
| Playwright, semua area | 97 lulus |

Uji tampilan dijalankan pada database sementara yang terpisah, agar data uji manual tidak berubah.

## Area UI terdampak

`@auth`, `@account`, dan `@pegawai`. JavaScript bersama ikut berubah, sehingga semua area diuji.

## Keamanan & data pribadi

- Server tetap memeriksa NIP 18 digit. Pembatasan di browser hanya membantu pengisian.
- Kata sandi tersembunyi secara bawaan, dan disembunyikan lagi saat formulir dikirim agar tidak tersimpan di riwayat isian browser.
- Kebijakan kata sandi, sesi, dan CSP tidak berubah. Tidak ada data pribadi atau dependensi baru.
