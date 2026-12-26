---
name: "SIMAPEL, Sistem Desain"
description: "Sistem desain antarmuka web internal BLSDM Komdigi Yogyakarta yang ringkas, terang, dan berfokus pada keterbacaan serta kepadatan informasi harian."
---

## Overview

SIMAPEL adalah aplikasi web internal untuk pegawai BLSDM Komdigi Yogyakarta dalam mengelola jadwal pelaksanaan pelatihan, surat-menyurat, logistik, dan hasil peserta. Gaya visualnya mengikuti pendekatan **Korporat Modern yang Tenang dan Fungsional**: latar terang yang bersih, hirarki tipografi yang tegas, permukaan datar dengan garis pemisah tipis, serta penggunaan warna biru institusi hanya untuk elemen navigasi utama, aksi primer, tautan, dan status aktif.

Seluruh antarmuka menggunakan Bahasa Indonesia baku dengan kapitalisasi huruf besar hanya di awal kalimat (*sentence case*). Pengguna masuk sebagai Super Admin pada laptop kantor setiap hari, sehingga tata letak mengutamakan efisiensi pemindaian tabel, kejelasan status berbasis teks dan warna, serta aksesibilitas tinggi.

## Colors

Palet warna menggunakan tema terang dengan kontras teks minimal 4,5:1. Biru utama `#104e98` dipakai secara disiplin untuk topbar, tombol utama, tautan, dan item navigasi aktif, tidak pernah untuk hiasan. Warna status selalu berpasangan dengan label teks.

- **Biru utama (`primary` / `primary-hover`):** `#104e98` untuk aksi primer, topbar solid, dan tautan; `#0c3c76` saat disorot (*hover*); `#e4edf7` untuk latar pilihan aktif.
- **Permukaan & garis (`background`, `surface`, `outline-variant`, `outline`):** Latar halaman `#f5f8fc`, panel putih `#ffffff`, garis pemisah tipis `#d5deea`, dan garis batas isian `#7488a3`.
- **Teks (`on-surface`, `on-surface-variant`):** Teks utama `#10233f` dan teks sekunder `#4a5d78`.
- **Status semantik:** Hijau (`#166534` di atas `#dcfce7`) untuk lengkap, kuning (`#854d0e` di atas `#fef3c7`) untuk perlu perhatian, dan merah (`#991b1b` di atas `#fee2e2`) khusus untuk galat.

```yaml
colors:
  primary: "#104e98"
  on-primary: "#ffffff"
  primary-hover: "#0c3c76"
  primary-container: "#e4edf7"
  on-primary-container: "#104e98"
  background: "#f5f8fc"
  on-background: "#10233f"
  surface: "#ffffff"
  on-surface: "#10233f"
  surface-container: "#f5f8fc"
  on-surface-variant: "#4a5d78"
  outline: "#7488a3"
  outline-variant: "#d5deea"
  success: "#166534"
  on-success: "#ffffff"
  success-container: "#dcfce7"
  on-success-container: "#166534"
  warning: "#854d0e"
  on-warning: "#ffffff"
  warning-container: "#fef3c7"
  on-warning-container: "#854d0e"
  error: "#991b1b"
  on-error: "#ffffff"
  error-container: "#fee2e2"
  on-error-container: "#991b1b"
```

## Typography

Seluruh teks menggunakan keluarga huruf **Poppins** dari Google Fonts. Angka dalam tabel dan metrik menggunakan `tabular-nums` dan rata kanan agar mudah dibandingkan secara vertikal.

```yaml
typography:
  headline-lg:
    fontFamily: "Poppins"
    fontSize: 26px
    fontWeight: 600
    lineHeight: 1.3
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Poppins"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 1.4
    letterSpacing: 0px
  title-sm:
    fontFamily: "Poppins"
    fontSize: 15px
    fontWeight: 600
    lineHeight: 1.4
    letterSpacing: 0px
  body-md:
    fontFamily: "Poppins"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 1.6
    letterSpacing: 0px
  body-sm:
    fontFamily: "Poppins"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: 0px
  label-lg:
    fontFamily: "Poppins"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 1.4
    letterSpacing: 0px
  label-sm:
    fontFamily: "Poppins"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 1.4
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak dirancang untuk layar laptop kantor (1280px ke atas) dengan kerangka aplikasi tetap:
- **Topbar solid (`#104e98`):** Selebar layar penuh tanpa gradasi, memuat nama **SIMAPEL** di kiri, serta pemilih tahun anggaran (`TA 2026` dengan ikon panah putih) dan menu akun (`Keamanan akun`, `Tahun anggaran dan akademi`, `Daftar objek bawaan`, `Log audit`, `Keluar`) di kanan. Garis fokus papan ketik di topbar berwarna putih.
- **Navigasi kiri:** Lebar 256px (`w-64`), latar putih (`#ffffff`) dengan garis pemisah kanan (`#d5deea`), dikelompokkan menjadi **Kerja harian**, **Capaian**, dan **Data**. Item `Kalender pelaksanaan` muat dalam satu baris (`whitespace-nowrap`). Item aktif ditandai latar biru muda (`#e4edf7`), teks biru (`#104e98`), dan bobot huruf lebih tebal.
- **Area isi:** Latar `#f5f8fc` dengan judul halaman di bawah topbar, menggunakan grid responsif dan jarak berbasis kelipatan 4px/8px. Target klik elemen interaktif minimal 44px.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 24px
  page-margin: 24px
```

## Elevation & Depth

Permukaan menggunakan pendekatan **datar dengan garis tipis** (`1px solid #d5deea`) di atas latar `#f5f8fc`. Bayangan tidak dipakai pada kartu atau panel isi; bayangan halus hanya digunakan untuk panel samping (*drawer*) dan dialog (*modal*) yang melayang di atas halaman.

## Shapes

Sudut membulat menjaga kesan rapi dan konsisten: `4px` untuk kotak centang persegi, `8px` untuk tombol, isian formulir, dan item navigasi; `12px` untuk panel, kartu, dan wadah tabel; `9999px` untuk lencana status (*pill*) dan tombol radio.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung singkat dan fungsional tanpa animasi dekoratif atau berulang. Perubahan status hover dan fokus selesai dalam 100ms.

```yaml
motion:
  state-change:
    duration: 100ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Bahasa & kapitalisasi:** Bahasa Indonesia baku. Semua label, tombol, judul bagian, dan menu ditulis dengan huruf kapital hanya di awal kalimat (kecuali singkatan resmi seperti `SIMAPEL`, `BLSDM`, `Komdigi`, `TA 2026`, `DTA`, `KDD`, `GTA`, `PK`).
- **Format tanggal:** Selalu gunakan format `"4 Mei 2026"`, termasuk di dalam isian formulir.
- **Istilah baku domain:** Gunakan **Pelaksanaan** (satu periode di satu lokasi), **Pelatihan** (kegiatan di dalam pelaksanaan; tanggal beririsan adalah normal), dan **Akademi** (`DTA`, `KDD`, `GTA` sebagai keterangan pada pelatihan).
- **Data kosong & contoh:** Bila angka tidak tersedia, tampilkan `0` atau `Belum diisi`. Sertakan penanda kecil `Data contoh` pada layar pratinjau yang berisi data.
- **Larangan visual (Do's & Don'ts):** Jangan gunakan tanda pisah panjang (em dash), gradasi ungu/biru, efek kaca (*glassmorphism*), cahaya neon, emoji, ilustrasi hias, foto orang, garis warna di sisi kiri kartu, deretan empat kartu statistik yang seragam, persentase naik-turun tanpa pembanding, nama orang karangan, atau status `Terlambat`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** (`@components/badge.html`): `badge-numeric`, `badge-dot`
- **Button** (`@components/button.html`): `button-primary`, `button-icon`, `button-with-icon`
- **Input Field** (`@components/input-field.html`): `input-field-text`, `input-field-icon`
- **Table** (`@components/table.html`): `table-standard`, `table-interactive`, `table-selectable`
