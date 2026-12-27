# Alur proses dan diagram status

Dokumen ini memuat alur dan status yang berlaku di aplikasi. Alasan dan keputusannya ada di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md). Alur versi 0.1.0 dapat dibuka melalui tag `v0.1.0`.

## 1. Persiapan data dasar

```mermaid
flowchart LR
    A["Operator: buat Super Admin<br/>lewat CLI"] --> B["Super Admin: masuk"]
    B --> C["Tambah mitra"]
    B --> H["Tambah tema pelatihan"]
    B --> D["Tambah atau impor pegawai"]
    B --> F["Tambah dan aktifkan<br/>tahun anggaran"]
    F --> G["Tambah akademi"]
    C & D & G & H --> E["Siap untuk mencatat pelaksanaan"]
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
    B -->|"Ya, lokasi sama"| C{"Tambahkan ke<br/>pelaksanaan itu?"}
    C -->|"Dicentang"| E["Pelatihan masuk ke<br/>pelaksanaan yang dipilih"]
    C -->|"Tidak"| D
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
    Draf --> [*]: dihapus
```

Syarat pengajuan: wilayah, tanggal periode, dan tanggal setiap pelatihan sudah diisi. Rencana yang sedang diajukan tidak dapat diubah (B43).

## 5. Status pelatihan

Status dihitung dari tanggal hari ini (WIB) dan tidak disimpan.

| Status | Syarat |
|---|---|
| Akan datang | Belum dimulai dan tidak ada gelombang pendaftaran yang dibuka hari ini |
| Pendaftaran | Belum dimulai dan ada gelombang yang dibuka hari ini, termasuk hari buka dan hari tutup |
| Berjalan | Hari ini di antara tanggal mulai dan tanggal selesai, termasuk keduanya |
| Selesai | Hari ini setelah tanggal selesai |
| Dibatalkan | Dibatalkan Super Admin setelah rencana ditetapkan; dapat dipulihkan |

Bila gelombang masih dibuka saat pelatihan sudah dimulai, statusnya Berjalan dengan keterangan "Pendaftaran masih dibuka". Status Akan datang disertai tanggal pembukaan berikutnya bila ada (B54).

## 6. Status SPF

```mermaid
stateDiagram-v2
    [*] --> BelumDibuat: mitra dipilih di formulir
    BelumDibuat --> Draft
    Draft --> Selesai
    Selesai --> Terkirim
    BelumDibuat --> TidakDiperlukan
```

Setiap mitra memiliki satu SPF. Diagram menunjukkan urutan umum; statusnya dipilih pengguna dan dapat dikoreksi ke status mana pun. SPF tidak wajib; tanpa mitra penerima, tidak ada SPF yang dihitung (B50). SPF berstatus Tidak diperlukan juga tidak dihitung dan tidak menjadi tindakan (B82). Mitra yang SPF-nya sudah dikerjakan tidak dapat dilepas (B44).

## 7. Tahun anggaran

```mermaid
stateDiagram-v2
    [*] --> Persiapan: dibuat manual, atau otomatis mulai 15 Desember
    Persiapan --> Aktif: diaktifkan Super Admin
```

Pembuatan otomatis hanya berjalan bila tahun berjalan sudah tercatat dan tahun berikutnya belum ada.

## 8. Bukti pertanggungjawaban

```mermaid
stateDiagram-v2
    [*] --> BelumAda: disalin dari daftar bukti standar, atau ditambahkan
    BelumAda --> Ada: tautan diisi
    Ada --> BelumAda: tautan dikosongkan
    BelumAda --> TidakBerlaku: alasan wajib
    Ada --> TidakBerlaku: alasan wajib
    TidakBerlaku --> BelumAda: diberlakukan kembali tanpa tautan
    TidakBerlaku --> Ada: diberlakukan kembali dengan tautan
```

Status bukti dihitung dari tautan dan alasannya, tidak disimpan. Kelengkapan satu pelatihan menghitung:

- SPF setiap mitra penerima, kecuali yang tidak diperlukan, lengkap bila berstatus Terkirim;
- silabus;
- bukti wajib tingkat pelaksanaan dan bukti wajib pelatihan itu; dan
- bukti "wajib setelah selesai", mulai sehari setelah tanggal selesai.

Bukti opsional dan bukti yang tidak berlaku tidak dihitung. Urutan BA, SK, dan ST Peserta tidak dikunci; urutan yang terlewati hanya diberi pemberitahuan.

## 9. Hasil peserta dan capaian PK

```mermaid
stateDiagram-v2
    [*] --> PerluDiisi: pelatihan selesai
    PerluDiisi --> PerluDiisi: disimpan sebagian
    PerluDiisi --> SudahDiisi: seluruh jumlah terisi
    SudahDiisi --> PerluDiisi: salah satu jumlah dikosongkan
```

Seluruh jumlah berarti pendaftar, diterima, *onboarding*, dan lulus. Pelatihan dengan sertifikasi juga memerlukan jumlah sertifikasi dan kompeten. Status pengisian dihitung, tidak disimpan. Angka 0 dibedakan dari kolom yang belum diisi.

Jumlah setiap tahapan tidak boleh melebihi tahapan terisi sebelumnya, baik total, L, maupun P. Jumlah kompeten tidak boleh melebihi peserta sertifikasi. Peserta sertifikasi boleh melebihi jumlah lulus dan hanya diberi pemberitahuan.

<!-- tabel: Rumus Hasil dan Capaian -->

| Ukuran | Rumus |
|---|---|
| Persentase lulus | Lulus ÷ *onboarding* × 100% |
| Persentase sertifikasi | Peserta sertifikasi ÷ lulus × 100% |
| Persentase kompeten | Kompeten ÷ peserta sertifikasi × 100% |
| Belum kompeten | Peserta sertifikasi − kompeten |
| Capaian indikator PK | Realisasi ÷ target × 100% |

Persentase dibulatkan satu angka desimal. Bila pembaginya kosong atau 0, hasilnya tidak dihitung. Realisasi PK selalu diisi manual; jumlah lulus dari hasil peserta hanya menjadi pembanding di formulir.

## 10. Perlu tindakan

Daftar ini dihitung dari keadaan data saat halaman dibuka dan tidak disimpan. Pelatihan yang dibatalkan tidak diperiksa.

<!-- tabel: Syarat Munculnya Tindakan -->

| Kelompok | Muncul bila |
|---|---|
| Rencana | Rencana berstatus Diajukan atau Dikembalikan |
| BA, SK, dan ST Peserta | Salah satunya belum ada, mulai H-3 hari kerja |
| SPF | Rencana sudah Ditetapkan dan SPF salah satu mitra belum Terkirim |
| Bukti lain | ST Panitia atau silabus belum ada, mulai H-3 hari kerja; bukti wajib lain sejak pelatihan dimulai; laporan dan bukti "wajib setelah selesai" setelah hasil peserta terisi |
| Hasil peserta | Pelatihan sudah selesai dan jumlahnya belum lengkap |

<!-- tabel: Label Pengingat -->

| Label pengingat | Jarak ke hari pertama pelatihan |
|---|---|
| Perlu disiapkan | 3 atau 2 hari kerja |
| Prioritas | Paling lama 1 hari kerja |
| Perlu dilengkapi | Pelatihan sudah dimulai |

Hari kerja adalah Senin sampai Jumat. Hari libur nasional belum diperhitungkan.
