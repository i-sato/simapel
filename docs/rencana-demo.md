# Rencana Pembangunan Demo SIMAPEL

- Status: **disetujui pemilik proyek, 25 Desember 2026**
- Tanggal: 25 Desember 2026
- Acuan: [alur bisnis baru](proses-bisnis/alur-bisnis-baru.md) dan [prompt desain](desain/prompt-stitch.md)

Seluruh modul bisnis, tabel bisnis, dan tampilan dibuat ulang. Fondasi teknis dipertahankan. Versi lama tetap dapat dibuka melalui tag `v0.1.0`.

## 1. Bagian yang Dipertahankan dan Dihapus

**Tabel 1** Nasib Bagian Lama

| Bagian | Tindakan | Alasan |
|---|---|---|
| Login, ganti kata sandi, keamanan akun | Dipertahankan | Fondasi (B18) |
| Log audit | Dipertahankan | Fondasi (B18) |
| Laravel, MySQL, Docker, CI, uji arsitektur | Dipertahankan | Fondasi (B18) |
| Pegawai | Dipertahankan, disederhanakan | Sumber akun dan pilihan panitia |
| Mitra dan wilayah kerja | Dipertahankan, disesuaikan | Penerima SPF dan lokasi pelaksanaan |
| Template WhatsApp | Dihapus | B17 |
| Beban kerja dan peringatan bentrok | Dihapus | B17 |
| *Learning path* | Dihapus | B17; level tetap menjadi isian pelatihan |
| Pelatihan dan penugasan lama | Dihapus, diganti | Struktur baru berbasis pelaksanaan |
| Administrasi BAP/SK/ST lama | Dihapus, diganti | Menjadi bukti pertanggungjawaban |
| Ketentuan SOP berversi dan tenggatnya | Dihapus | Tenggat belum ditetapkan (T5) |
| Tim kerja dan perannya | Dihapus | Demo hanya memakai Super Admin (B16) |
| Halaman pengaturan lama | Dihapus, diganti | Menjadi daftar bukti standar dan akademi |
| Tema gelap | Dihapus, diganti | Tema terang, biru `#104e98`, Poppins |

Tes untuk modul yang dihapus ikut dihapus bersama kodenya. Tes fondasi tidak dilemahkan, dan ambang cakupan 80% tetap berlaku.

## 2. Tahap Pembangunan

Status: tahap 1 selesai dan sudah di-merge ([perubahan 0022](perubahan/0022-pembersihan-modul-lama.md)). Tahap 2 selesai dan sudah di-merge ([perubahan 0024](perubahan/0024-tema-terang.md)). Tahap 3 selesai dan sudah di-merge ([perubahan 0025](perubahan/0025-pelaksanaan-dan-pelatihan.md)); halaman log audit ikut dibangun pada tahap ini. Tahap 4 selesai dan sudah di-merge ([perubahan 0026](perubahan/0026-pendaftaran-dan-persiapan.md)). Tahap 5 selesai dan sudah di-merge ([perubahan 0027](perubahan/0027-pertanggungjawaban.md)). Tahap 6 selesai dan sudah di-merge ([perubahan 0028](perubahan/0028-hasil-dan-pk.md)). Tahap 7 selesai dan sudah di-merge ([perubahan 0029](perubahan/0029-kalender-dan-dasbor.md)). Tahap 8 selesai dan menunggu review ([perubahan 0039](perubahan/0039-alur-penuh.md) dan [perubahan 0040](perubahan/0040-dokumentasi-akhir.md)).

Setiap tahap menjadi satu PR yang dapat ditinjau sendiri. Aplikasi dimulai tanpa data bawaan (B19), sehingga setiap halaman harus memiliki keadaan kosong yang menjelaskan langkah berikutnya.

**Tabel 2** Tahap dan Hasil

| Tahap | Isi | Selesai bila |
|---|---|---|
| 1. Pembersihan | Hapus modul lama, tabel, rute, tampilan, dan tesnya; catat ADR; tandai ADR lama yang digantikan | Login, pegawai, mitra, dan log audit berjalan; tidak ada kode mati |
| 2. Tema baru | Token warna, Poppins, topbar, navigasi, formulir, tabel | Semua halaman yang tersisa memakai tema baru dan lolos uji aksesibilitas dasar |
| 3. Pelaksanaan dan pelatihan | Tahun anggaran dan akademi, pembuatan tahun anggaran otomatis, formulir, pemilih tanggal, deteksi irisan, gabung atau pisah, status | Dua pelatihan berbeda dapat beririsan di satu lokasi |
| 4. Pendaftaran dan persiapan | Gelombang, kuota pendaftar, target per wilayah, SPF per mitra, admin utama, pengajar, panitia, panda, tempat, katering, penginapan | Contoh lima tema di Politeknik Negeri Cilacap dapat dicatat |
| 5. Pertanggungjawaban | Bukti bernama bebas, daftar bukti standar, urutan BA → SK → ST, kelengkapan | Bukti yang kurang disebutkan dengan namanya |
| 6. Hasil dan PK | Jumlah L/P per tahap, persentase lulus, indikator PK berupa jumlah atau persentase | Persentase dihitung otomatis; realisasi PK tetap manual |
| 7. Kalender dan dasbor | Linimasa minggu/bulan, perlu tindakan dengan panel lonceng, pendaftaran berlangsung, peringatan BA/SK/ST (H-3) dan tutup buku, sedang berjalan, pelatihan selesai, capaian | Klik pelatihan yang berjalan menampilkan kelengkapannya |
| 8. Demo dan dokumentasi | Uji seluruh alur dari database kosong, panduan simulasi untuk Super Admin, dokumentasi teknis final, panduan pengguna, versi .docx | Super Admin dapat menjalankan alur dari rencana sampai rekap tanpa data bawaan; dokumentasi teknis dan panduan pengguna sesuai dengan aplikasi |

Tahap 1 tidak bergantung pada hasil Stitch. Tahap 2 memakai hasil Stitch yang disetujui; desainnya dinyatakan final pada 26 Desember 2026. Menu, pemilih tahun anggaran, dan lonceng ditambahkan pada tahap yang membangun halamannya, sehingga tidak ada tautan ke halaman yang belum ada.

### Dokumentasi Teknis dan Panduan Pengguna

Pemilik proyek meminta dokumentasi teknis yang mencakup seluruh aspek sistem (26 Desember 2026). Dokumen final disusun pada tahap 8 dari dokumen di [docs/teknis/](teknis/) dan dokumen pendampingnya. Setiap PR tetap memperbarui bagian yang berubah.

Cakupannya: kebutuhan dan alur bisnis, use case, arsitektur, model data dan kamus data, antarmuka, rute dan aturan validasi, hak akses, keamanan, pelindungan data pribadi, pengujian, instalasi dan operasional, pencadangan dan pemulihan, CI/CD, keputusan arsitektur, dan glosarium.

Panduan pengguna disusun terpisah untuk pemakai aplikasi, tanpa istilah teknis. Isinya langkah kerja dari masuk sampai mengisi capaian, dengan tangkapan layar dari aplikasi yang sudah jadi. Tangkapan layar memakai data sintetis, tanpa nama atau NIP asli.

Kedua dokumen juga disediakan dalam format .docx. Markdown di repositori tetap menjadi sumbernya, sehingga perbaikan cukup dilakukan di satu tempat. ADR dan catatan perubahan tetap hanya dalam Markdown.

## 3. Rancangan Tabel

**Tabel 3** Tabel Bisnis Baru (Usulan)

| Tabel | Isi utama |
|---|---|
| `fiscal_years` | Tahun (unik), status, cara pembuatan |
| `academies` | Tahun anggaran, singkatan, nama lengkap, kriteria *onboarding*, status aktif |
| `executions` | Tahun anggaran, tanggal periode (diisi manual), lokasi, batch lokasi (opsional), wilayah, mode, status rencana, tempat pelatihan dan pembukaan, jumlah panda, penyedia katering dan penginapan |
| `trainings` | Pelaksanaan, akademi, tema, level, batch, tanggal pelaksanaan, target, kuota pendaftar, JP, silabus, tautan daftar peserta, dan ketentuan pelatihan (Tabel 14 alur bisnis) |
| `training_admins` | Pegawai yang menjadi admin utama Digitalent |
| `training_instructors` | Nama dan institusi pengajar |
| `registration_waves` | Tanggal buka, tanggal tutup, tautan |
| `region_targets` | Wilayah atau kabupaten/kota dan target pesertanya (opsional) |
| `facilitation_letters` | SPF: mitra, pembuat, status, tautan |
| `execution_committees` | Pegawai yang menjadi panitia |
| `accountability_items` | Bukti pertanggungjawaban dan tautan bukti |
| `accountability_templates` | Daftar bukti standar |
| `training_results` | Jumlah pendaftar, diterima, *onboarding*, lulus, sertifikasi, kompeten |
| `performance_indicators` | Indikator PK, satuan, target, realisasi, tanggal data |

- Akademi disimpan sebagai data karena susunannya berbeda antara TA 2024 dan TA 2026.
- Pembuatan tahun anggaran otomatis memakai penjadwal Laravel, yang berjalan sebagai layanan `scheduler` di Docker (ADR 0014).
- Status pelatihan, kelengkapan, dan persentase dihitung, tidak disimpan.
- Migrasi modul lama diganti dengan migrasi baru. Cara ini aman karena pemilik proyek memastikan belum ada data asli (25 Desember 2026).

## 4. Risiko

**Tabel 4** Risiko dan Penanganan

| Risiko | Penanganan |
|---|---|
| Database lokal harus dikosongkan pada tahap 1 | Sudah diizinkan pemilik proyek |
| Demo dengan satu peran dianggap siap dipakai | Super Admin mengisi data simulasi; pembatasan peran wajib sebelum data asli masuk |
| Target PK 2026 belum tersedia | Dasbor menampilkan keadaan kosong, bukan angka karangan |

## 5. Di Luar Demo

Tanggal tugas dan peringatan jadwal panitia (B27), peran selain Super Admin, tenggat otomatis per dokumen (selain peringatan tutup buku dan pengingat BA/SK/ST), honor pengajar, unggah berkas, impor data TA 2024 dan TA 2026, serta fitur lama yang dihapus. Fitur tersebut dapat diusulkan kembali setelah demo.
