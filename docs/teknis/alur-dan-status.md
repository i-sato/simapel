# Alur proses dan diagram status

Alur bisnis yang akan dibangun ada di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md). Dokumen ini hanya memuat alur yang sudah ada di aplikasi. Alur versi 0.1.0 dapat dibuka melalui tag `v0.1.0`.

## 1. Persiapan data dasar

```mermaid
flowchart LR
    A["Operator: buat Super Admin<br/>lewat CLI"] --> B["Super Admin: masuk"]
    B --> C["Tambah mitra"]
    B --> D["Tambah atau impor pegawai"]
    C & D --> E["Siap untuk mencatat pelaksanaan<br/>(tahap 3)"]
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
