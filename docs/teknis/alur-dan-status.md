# Alur proses dan diagram status

Alur bisnis yang akan dibangun ada di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md). Dokumen ini hanya memuat alur yang sudah ada di aplikasi. Alur versi 0.1.0 dapat dibuka melalui tag `v0.1.0`.

## 1. Persiapan data dasar

```mermaid
flowchart LR
    A["Operator: buat Super Admin<br/>lewat CLI"] --> B["Super Admin: masuk"]
    B --> C["Tambah mitra"]
    B --> D["Tambah atau impor pegawai"]
    B --> F["Tambah dan aktifkan<br/>tahun anggaran"]
    F --> G["Tambah akademi"]
    C & D & G --> E["Siap untuk mencatat pelaksanaan"]
```

## 2. Status akun

```mermaid
stateDiagram-v2
    [*] --> WajibGantiSandi: akun dibuat dengan kata sandi awal
    WajibGantiSandi --> Aktif: kata sandi diganti
    Aktif --> WajibGantiSandi: kata sandi direset Super Admin
    Aktif --> Nonaktif: dinonaktifkan, semua sesi diakhiri
    WajibGantiSandi --> Nonaktif: dinonaktifkan
    Nonaktif --> Aktif: diaktifkan kembali
```

Akun yang diaktifkan kembali tetap wajib mengganti kata sandi bila kewajiban itu belum dipenuhi.

## 3. Mencatat pelaksanaan

```mermaid
flowchart TD
    A["Isi lokasi dan tanggal periode"] --> B{"Ada pelaksanaan lain<br/>yang beririsan?"}
    B -->|"Tidak"| D["Isi pelatihan"]
    B -->|"Ya, lokasi berbeda"| I["Tampilkan sebagai informasi"] --> D
    B -->|"Ya, lokasi sama"| C{"Gabung atau pisah?"}
    C -->|"Gabung"| E["Pelatihan masuk ke<br/>pelaksanaan yang dipilih"]
    C -->|"Pisah"| D
    D --> F{"Simpan draf atau ajukan?"}
    F -->|"Draf"| G["Rencana: Draf"]
    F -->|"Ajukan"| H["Rencana: Diajukan"]
```

Tahun anggaran mengikuti tanggal mulai periode (B21). Bila tahun itu masih Persiapan, rencana hanya dapat disimpan sebagai draf.

## 4. Status rencana

```mermaid
stateDiagram-v2
    [*] --> Draf
    Draf --> Diajukan: lengkap dan tahun anggaran aktif
    Diajukan --> Ditetapkan: ditetapkan Super Admin
    Diajukan --> Dikembalikan: catatan perbaikan wajib
    Dikembalikan --> Diajukan: diajukan lagi
```

Syarat pengajuan: wilayah, tanggal periode, dan tanggal setiap pelatihan sudah diisi. Rencana yang sedang diajukan tidak dapat diubah (Usulan).

## 5. Status pelatihan

Status dihitung dari tanggal hari ini (WIB) dan tidak disimpan.

| Status | Syarat |
|---|---|
| Akan datang | Belum dimulai dan tidak ada gelombang pendaftaran yang dibuka hari ini |
| Pendaftaran | Belum dimulai dan ada gelombang yang dibuka hari ini, termasuk hari buka dan hari tutup |
| Berjalan | Hari ini di antara tanggal mulai dan tanggal selesai, termasuk keduanya |
| Selesai | Hari ini setelah tanggal selesai |
| Dibatalkan | Dibatalkan Super Admin setelah rencana ditetapkan; dapat dipulihkan |

Bila gelombang masih dibuka saat pelatihan sudah dimulai, statusnya Berjalan dengan keterangan "Pendaftaran masih dibuka".

## 6. Status SPF

```mermaid
stateDiagram-v2
    [*] --> BelumDibuat: mitra dipilih di formulir
    BelumDibuat --> Draft
    Draft --> Selesai
    Selesai --> Terkirim
```

Setiap mitra memiliki satu SPF. Diagram menunjukkan urutan umum; statusnya dipilih pengguna dan dapat dikoreksi ke status mana pun. Mitra yang SPF-nya sudah dikerjakan tidak dapat dilepas (Usulan).

## 7. Tahun anggaran

```mermaid
stateDiagram-v2
    [*] --> Persiapan: dibuat manual, atau otomatis mulai 15 Desember
    Persiapan --> Aktif: diaktifkan Super Admin
```

Pembuatan otomatis hanya berjalan bila tahun berjalan sudah tercatat dan tahun berikutnya belum ada.
