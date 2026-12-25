# 0022: Pembersihan modul lama

- Branch: `refactor/pembersihan-modul-lama`
- Tanggal: 25 Desember 2026
- Acuan: tahap 1 di [rencana demo](../rencana-demo.md), [ADR 0012](../adr/0012-perombakan-total-modul-bisnis.md)

## Ringkasan

- Modul pelatihan, penugasan, tim kerja, administrasi BAP/SK/ST, ketentuan SOP, pengaturan, template WA, beban kerja, dan *learning path* dihapus beserta tabel, tampilan, dan tesnya.
- Login, keamanan akun, log audit, pegawai, dan mitra dipertahankan.
- Mitra kini hanya dapat ditambah dan diubah oleh Super Admin. Pegawai tetap dapat melihat daftarnya.
- Kapabilitas Admin pada pegawai dihapus.
- Dasbor berisi langkah persiapan data dasar untuk Super Admin dan ringkasan akun.
- `make demo` dan semua data awal dihapus. Aplikasi dimulai dari database kosong (B19).
- Kelas CSS, skrip, dan nilai bersama yang tidak lagi dipakai ikut dihapus.

## Dampak

**Database lokal harus dibuat ulang.** Migrasi lama diganti, sehingga `make migrate` tidak cukup:

```sh
make fresh   # menghapus semua data lokal
make user    # membuat Super Admin
```

Pelaksanaan dan pelatihan belum dapat dicatat sampai tahap 3.

## Cara menguji

1. Jalankan `make fresh`, lalu `make user` dan pilih peran Super Admin.
2. Masuk. Dasbor menampilkan "Siapkan data dasar" dengan dua langkah.
3. Tambah satu mitra dan satu pegawai. Kedua langkah bertanda "Selesai".
4. Masuk sebagai pegawai. Daftar mitra dapat dibuka, tetapi formulir tambah tidak tampil.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Gaya kode dan analisis statis | Bersih |
| PHPUnit | 152 lulus |
| Coverage baris | 97,19% |
| Playwright, semua area | 24 lulus |
| Audit dependensi Composer dan npm | Tanpa kerentanan |

Jumlah tes turun dari 418 karena tes modul yang dihapus ikut dihapus.

## Area UI terdampak

Semua area: `@auth`, `@account`, `@dashboard`, `@layout`, `@security`, `@errors`, `@pegawai`, `@mitra`.

## Keamanan & data pribadi

- Otorisasi mitra diperiksa gate `manage-organization` pada rute dan diperiksa ulang oleh `SavePartner`.
- Data pribadi berkurang: keanggotaan tim, penugasan, tautan daftar peserta, dan kapabilitas Admin tidak lagi disimpan.
- CSP, sesi, kebijakan kata sandi, dan pembatasan login tidak berubah.
- `make e2e` menambahkan akun dan data sintetis ke database lokal yang sama dengan database simulasi. Jalankan `make fresh` setelahnya bila database harus kosong.
