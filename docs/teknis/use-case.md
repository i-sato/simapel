# Use case SIMAPEL

Dokumen ini memuat use case yang tersedia setelah pembersihan modul lama. Use case pelaksanaan dan pelatihan ditambahkan pada tahap berikutnya di [rencana demo](../rencana-demo.md). Use case versi 0.1.0 dapat dibuka melalui tag `v0.1.0`.

## Aktor

| Aktor | Siapa | Sumber peran |
|---|---|---|
| Pegawai | Setiap pegawai aktif yang login | Peran global `pegawai` |
| Super Admin | Pengelola sistem | Peran global `super_admin` |
| Operator server | Petugas teknis yang menjalankan perintah CLI | Akses server, bukan akun aplikasi |

```mermaid
flowchart LR
    P["Pegawai"]
    SA["Super Admin"]
    OP["Operator server"]
    subgraph SIM["SIMAPEL"]
        UC01(["UC-01 Masuk / keluar"])
        UC02(["UC-02 Ganti kata sandi"])
        UC03(["UC-03 Kelola pegawai"])
        UC04(["UC-04 Impor pegawai CSV"])
        UC05(["UC-05 Kelola mitra"])
        UC06(["UC-06 Lihat dasbor dan mitra"])
        UC07(["UC-07 Buat akun lewat CLI"])
    end
    P --- UC01
    P --- UC02
    P --- UC06
    SA --- UC01
    SA --- UC02
    SA --- UC03
    SA --- UC04
    SA --- UC05
    SA --- UC06
    OP --- UC07
```

## Katalog use case

| ID | Use case | Aktor | Alur utama | Aturan dan hasil |
|---|---|---|---|---|
| UC-01 | Masuk / keluar | Semua | Isi NIP dan kata sandi | Pesan gagal seragam; maksimal 5 percobaan per 5 menit per NIP dan IP, serta 20 per menit per IP; akun nonaktif ditolak; dicatat di audit |
| UC-02 | Ganti kata sandi | Semua | Isi kata sandi lama dan baru | Minimal 12 karakter dengan huruf besar, huruf kecil, angka, dan simbol; sesi lain diakhiri; wajib saat login pertama |
| UC-03 | Kelola pegawai | Super Admin | Tambah, ubah, aktifkan, nonaktifkan, reset kata sandi | NIP 18 digit unik; nonaktif mengakhiri sesi; minimal satu Super Admin aktif |
| UC-04 | Impor pegawai CSV | Super Admin | Unggah CSV | Semua baris disimpan atau tidak sama sekali; maksimal 2 MB dan 1.000 baris; berkas tidak disimpan |
| UC-05 | Kelola mitra | Super Admin | Tambah atau ubah nama dan wilayah kerja | Nama dinormalisasi; duplikat ditolak; perubahan dicatat di audit |
| UC-06 | Lihat dasbor dan mitra | Semua | Buka menu Dashboard atau Mitra | Super Admin juga melihat langkah persiapan data dasar |
| UC-07 | Buat akun lewat CLI | Operator server | `php artisan simapel:user:create` | Tidak ada kredensial bawaan; dicatat di audit dengan kanal `cli` |
