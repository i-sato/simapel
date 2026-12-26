# Serah terima

Dokumen ini adalah titik awal bagi siapa pun yang melanjutkan proyek. Perbarui di setiap PR yang mengubah status.

## Status saat ini (27 Desember 2026): perombakan total, tahap 7 dari 8 selesai

Alur bisnis disusun ulang dari awal. Rancangannya ada di [proses-bisnis/alur-bisnis-baru.md](proses-bisnis/alur-bisnis-baru.md), dan tahap pembangunannya di [rencana-demo.md](rencana-demo.md). Modul bisnis versi 0.1.0 sudah dihapus (ADR 0012) dan hanya tersedia melalui tag `v0.1.0`. SIMAPEL belum pernah dipasang dan belum berisi data asli.

| Area | Status |
|---|---|
| Fondasi teknis, clean architecture, CI | Dipertahankan |
| Login NIP, keamanan akun, log audit | Dipertahankan |
| Pegawai dan mitra | Dipertahankan, disederhanakan |
| Tahap 1: pembersihan modul lama | Selesai dan sudah di-merge |
| Tahap 2: tema terang | Selesai dan sudah di-merge ([perubahan 0024](perubahan/0024-tema-terang.md)); acuan [72 layar](desain/stitch/README.md) |
| Tahap 3: tahun anggaran, pelaksanaan, pelatihan | Selesai dan sudah di-merge ([perubahan 0025](perubahan/0025-pelaksanaan-dan-pelatihan.md)) |
| Tahap 4: pendaftaran dan persiapan | Selesai dan sudah di-merge ([perubahan 0026](perubahan/0026-pendaftaran-dan-persiapan.md)) |
| Tahap 5: pertanggungjawaban | Selesai dan sudah di-merge ([perubahan 0027](perubahan/0027-pertanggungjawaban.md)) |
| Tahap 6: hasil dan PK | Selesai dan sudah di-merge ([perubahan 0028](perubahan/0028-hasil-dan-pk.md)) |
| Tahap 7: kalender dan dasbor | Selesai dan sudah di-merge ([perubahan 0029](perubahan/0029-kalender-dan-dasbor.md)) |
| Perbaikan dari uji manual | Berjalan: [perubahan 0030](perubahan/0030-kriteria-onboarding-akademi.md) sudah di-merge; [0031](perubahan/0031-isian-nip-angka.md), [0032](perubahan/0032-tema-pelatihan.md), [0034](perubahan/0034-formulir-pelaksanaan.md), [0035](perubahan/0035-kelompok-kalender.md), [0036](perubahan/0036-pilih-tanggal.md), [0037](perubahan/0037-irisan-dan-mitra.md), dan [0038](perubahan/0038-spf-tidak-diperlukan.md) menunggu merge |
| Tahap 8: uji seluruh alur dan dokumentasi | Belum dimulai |
| Assessment dan sertifikat | Ditunda (ADR 0007) |
| Continuous Delivery (deploy) | Menunggu informasi server |

## Keputusan pemilik proyek

Keputusan yang berlaku untuk alur baru adalah B1 sampai B83 di [alur bisnis baru](proses-bisnis/alur-bisnis-baru.md). Butir 7 sampai 14 di bawah hanya riwayat versi 0.1.0.

Tanggal keputusan awal: 4 November 2026.

1. Laravel memakai versi terbaik dari sisi keamanan, yaitu Laravel 13 dengan PHP 8.5 (ADR 0001).
2. Teknologi database sama dengan referensi, yaitu MySQL (8.4 LTS, ADR 0002). Skema dan migrasi data diputuskan setelah data dukung diterima.
3. Root project berada di folder `simapel/` dengan acuan refactor di `reference-simapel/`. Proyek disiapkan sebagai GitHub project, dan setiap perubahan disiapkan sebagai Pull Request.
4. Assessment dan sertifikat diabaikan dulu (ADR 0007).
5. Aturan tambahan:
   - Playwright di Docker untuk uji UI;
   - unit test di setiap perubahan;
   - uji UI hanya area terdampak;
   - dokumentasi di setiap PR;
   - clean architecture;
   - keamanan OWASP dan kepatuhan UU PDP;
   - CI/CD di GitHub private.
6. MFA (usulan R6) ditunda karena target saat ini adalah MVP 1 berbentuk prototipe.
7. Model peran berlapis diterapkan di langkah 1 (ADR 0008): peran global Super Admin/Pegawai, peran tim Ketua/Sekretaris/Anggota, kapabilitas Admin, dan penugasan per pelatihan.
8. Ketentuan SOP berversi per tim kerja per tahun anggaran diterapkan di langkah 2 (ADR 0010). Pelatihan menyimpan salinannya saat difinalisasi (langkah 3, ADR 0009).
9. Keputusan 7 November 2026 (K13, K14):
   - semua field kecuali link daftar peserta wajib saat finalisasi, dan batch berupa angka;
   - Ketua tim kerja terkait dan Admin yang ditunjuk ikut melengkapi pelatihan Final;
   - hak akses link daftar peserta mengikuti aturan platform penyedia.
10. Keputusan 7 November 2026 (K15):
    - Admin ditetapkan ulang oleh Ketua untuk setiap pelatihan, tanpa centang otomatis;
    - satu pegawai boleh menjadi Admin sekaligus Panitia;
    - perubahan tanggal pelatihan setelah penugasan tidak meminta alasan bentrok baru.
11. Keputusan 7 November 2026 (K16):
    - Super Admin ikut mengakses Template WA karena dapat bertugas layaknya anggota tim kerja;
    - kata "gratis" wajib ada di 5 baris berisi terakhir template;
    - link panduan yang wajib adalah panduan pendaftaran pelatihan tim kerja; panduan DTS opsional.
12. Keputusan 7 November 2026 (K17):
    - "segera berakhir" hanya saat pelatihan berlangsung;
    - "tenggat hari ini" berlaku 00.00–23.59 WIB pada hari tenggat;
    - "administrasi kritis" mulai sehari setelah tenggat administrasi siap.
13. Keputusan 7 November 2026 (K18, ADR 0011):
    - wilayah kerja per pelatihan menentukan zona waktu, dan jam penutupan pendaftaran per pelatihan (default 23.59 WIB) ditampilkan di template WA sesuai zona waktunya;
    - tabel mitra dengan autocomplete; mitra baru dapat ditambahkan Ketua, Super Admin, dan semua pegawai bertanda Admin;
    - data lama tidak dipetakan otomatis.
14. Keputusan 7 November 2026 (K19):
    - beban kerja dihitung per pelatihan, dan filter tim menampilkan Panitia lintas tim;
    - bentrok beban kerja mengecualikan Ketua;
    - Sekretaris dinilai bentrok bila beririsan dengan tugas Admin/Panitia di pelatihan lain.

## Langkah berikutnya

1. Jawab bagian "Perlu konfirmasi" di [perubahan 0029](perubahan/0029-kalender-dan-dasbor.md) dan [perubahan 0030](perubahan/0030-kriteria-onboarding-akademi.md).
2. Uji manual seluruh fitur oleh pemilik proyek dari database kosong (`make fresh`, lalu `make user`), kemudian kerjakan tahap 8 di [rencana-demo.md](rencana-demo.md).
3. Jawab pertanyaan terbuka T1 sampai T9 di [alur bisnis baru](proses-bisnis/alur-bisnis-baru.md), terutama daftar indikator dan target PK 2026 (T2) untuk mengisi halaman Target PK.
4. Jawab pertanyaan pada masukan P1 dan P2 di [rencana-pengembangan.md](rencana-pengembangan.md) sebelum fiturnya dibuat.
5. Rancang pembatasan peran dan lengkapi checklist di [keamanan.md](keamanan.md) sebelum memasukkan data asli.

## Cara melanjutkan

1. Baca `AGENTS.md`, lalu [teknis/spesifikasi-teknis.md](teknis/spesifikasi-teknis.md), [arsitektur.md](arsitektur.md), dan [pengujian.md](pengujian.md). Struktur data ada di [teknis/model-data.md](teknis/model-data.md).
2. Jalankan `make setup`, `make user`, lalu `make ci` untuk memastikan lingkungan sehat.
3. Buat branch dari `main`, kerjakan satu modul, dan ikuti Definition of Done di `AGENTS.md`.
4. Tambahkan catatan di `docs/perubahan/` dan entri `CHANGELOG.md`, lalu buka PR.

## Pertanyaan terbuka

| Topik | Pertanyaan | Pemilik |
|---|---|---|
| PDP | Dasar pemrosesan, PPDP, retensi (JRA), teks pemberitahuan privasi | Hukum/PPDP instansi |
| GitHub | Paket akun (fitur protected branch di repo private butuh Pro/Team) | Pemilik proyek |
| Deploy | Lokasi server (di Indonesia), akses jaringan, HTTPS, backup | Tim infrastruktur |
| Aturan agent | Pilihan dari `agent-rules-usulan.md` | Pemilik proyek |

## Batasan yang diketahui

- MFA belum tersedia (usulan R6, ditunda).
- Uji UI berjalan dengan satu worker karena uji Super Admin berbagi satu sesi. Bila jumlah uji membuat waktu tunggu terlalu lama, pertimbangkan sesi admin per worker (perlu menyesuaikan batas login per IP di lingkungan e2e).
- `make e2e` menulis akun dan data sintetis ke database lokal yang juga dipakai simulasi. Jalankan `make fresh` setelahnya bila database harus kosong.
- Alarm otomatis untuk event keamanan belum tersedia.
- Ukuran image production sekitar 590 MB (Debian). Optimasi ke Alpine dapat dikaji bila diperlukan.
- `make` membutuhkan lingkungan Unix (macOS, Linux, WSL2). Perintah `docker compose` setara tercantum di [pengembangan.md](pengembangan.md).
