# Alur Bisnis SIMAPEL yang Baru

- Status: **acuan pembangunan demo**; butir bertanda Usulan masih dapat berubah
- Tanggal: 25 Desember 2026, diperbarui 26 Desember 2026
- Sumber: *sheet* "Jadwal DTS" pada dua berkas jadwal (TA 2024 dan TA 2026), keputusan pemilik proyek tanggal 25 Desember 2026, dan [ringkasan tiga SOP resmi](analisis-referensi.md)

Dokumen ini menyusun ulang alur bisnis dari awal dan tidak mengikuti rancangan MVP-1. Setiap ketentuan diberi salah satu tanda berikut:

- **Ditetapkan**: keputusan pemilik proyek atau ketentuan SOP resmi;
- **Usulan**: rancangan yang memerlukan persetujuan; dan
- **Perlu konfirmasi**: belum ada jawaban, daftarnya di bagian 9.

## 1. Tujuan dan Ruang Lingkup

SIMAPEL menggantikan *spreadsheet* jadwal pelatihan BLSDM Komdigi Yogyakarta. Satu baris *spreadsheet* saat ini memuat rencana, surat, logistik, petugas, pendaftaran, dan hasil peserta sekaligus. SIMAPEL memisahkannya menjadi tahap yang jelas dan menghitung rekapnya secara otomatis.

**Tabel 1** Ruang Lingkup

| Termasuk | Tidak termasuk saat ini |
|---|---|
| Jadwal pelaksanaan berdasarkan tanggal dan lokasi | Honor pengajar (belum diputuskan, B31) |
| SPF, BAP, SK, dan ST | Data perorangan peserta (tetap di *spreadsheet* daftar peserta) |
| Katering dan penginapan untuk pelatihan luring | Penyimpanan berkas; bukti berupa tautan |
| Jumlah pendaftar, diterima, *onboarding*, dan lulus | *Assessment* dan penerbitan sertifikat (ADR 0007) |
| Target Perjanjian Kinerja (PK) dan capaiannya | Penggantian fungsi Digitalent pusat |

## 2. Keputusan yang Berlaku

**Tabel 2** Keputusan Pemilik Proyek, 25 dan 26 Desember 2026

| Kode | Keputusan |
|---|---|
| B1 | Acuan utama adalah pelaksanaan berdasarkan **tanggal**, bukan akademi. |
| B2 | Pelatihan yang berbeda boleh beririsan waktunya di lokasi yang sama. |
| B3 | Satu kegiatan dapat memuat banyak tema, gelombang pendaftaran, dan wilayah. |
| B4 | Penerima SPF adalah mitra yang bekerja sama dengan BLSDM Komdigi Yogyakarta. |
| B5 | Masa pendaftaran mengikuti tanggal pendaftaran yang diisi. |
| B6 | Pada TA 2026, peserta dihitung *onboarding* setelah menyelesaikan minimal 90% modul. |
| B7 | Peserta dihitung lulus setelah menyelesaikan seluruh modul. Persentase lulus = lulus ÷ *onboarding*. |
| B8 | Hasil peserta diisi manual dalam bentuk jumlah. |
| B9 | Akademi TA 2024: VSGA, DEA, TA, GTA. Akademi TA 2026: DTA, KDD, GTA. |
| B10 | Capaian dihitung terhadap PK. Target diisi manual dan dapat berupa jumlah atau persentase. |
| B11 | BAP, SK, dan ST termasuk pertanggungjawaban. Bukti berupa tautan. |
| B12 | Katering dan penginapan termasuk pertanggungjawaban pelatihan luring. |
| B13 | Realisasi PK diisi manual. |
| B14 | Pertanggungjawaban berupa objek bebas: pengguna mengisi nama objek dan tautan buktinya, misalnya "ST Peserta" dan tautannya. |
| B15 | Semua pelatihan melampirkan BA → SK → ST peserta secara berurutan. Untuk sementara pengisiannya bebas dan urutannya tidak dikunci. |
| B16 | Demo awal hanya memakai peran Super Admin. |
| B17 | Template WhatsApp, beban kerja, dan *learning path* dihapus terlebih dahulu. |
| B18 | Fondasi teknis dipertahankan: login, log audit, Docker, dan CI. Modul bisnis, tabel, dan tampilan dibuat ulang. |
| B19 | Simulasi dilakukan Super Admin dari database kosong. Tidak ada data bawaan, termasuk pegawai, mitra, dan kegiatan. |
| B20 | Tahun anggaran berikutnya dibuat otomatis dengan status Persiapan mulai 15 Desember. Super Admin juga dapat membuatnya secara manual. |
| B21 | Tahun anggaran pelaksanaan mengikuti tanggal mulai. Selama tanggal mulai belum diisi, dipakai tahun anggaran berjalan. |
| B22 | Pelatihan paling lambat 15 Desember karena tutup buku. Sejauh ini tidak ada pelatihan sesudahnya. |
| B23 | Tanggal pelatihan yang melewati 15 Desember cukup diberi pemberitahuan, tidak ditolak. |
| B24 | Bukti pertanggungjawaban, termasuk laporan, harus lengkap paling lambat 15 Desember. SIMAPEL memperingatkan bukti yang belum lengkap. |
| B25 | Peringatan bukti menjelang tutup buku tampil mulai 1 Desember. |
| B26 | Riwayat kepanitiaan pegawai dilihat dari detail pegawai sesuai tahun anggaran yang dipilih. Nama panitia di detail pelaksanaan dapat diklik menuju detail itu. |
| B27 | Peringatan jadwal panitia belum dibuat. Kebutuhannya dicatat sebagai masukan di bagian 4.3. |
| B28 | Daftar yang disalin otomatis ke setiap pelaksanaan dan pelatihan dinamai "Daftar bukti standar". Di antarmuka, isinya disebut "bukti", bukan "objek". |
| B29 | Kolom berkas jadwal yang belum tercakup ditambahkan ke rancangan (Tabel 15), termasuk pembuat SPF, admin utama Digitalent, dan ketentuan pelatihan. |
| B30 | Admin utama Digitalent dicatat pada setiap pelatihan. Awalnya satu orang, dan dapat ditambah. Tugasnya mengurus tautan pelatihan dan merekap daftar peserta. |
| B31 | Pengajar dicatat beserta institusinya, tanpa honor. Fitur honor seperti *sheet* "Pengajar" belum diputuskan. |
| B32 | Setiap pelatihan dapat memuat tautan daftar peserta. |
| B33 | Batch lokasi menjadi isian opsional pada pelaksanaan. |
| B34 | Tanggal periode diisi manual pada pelaksanaan dan tidak dihitung dari tanggal pelatihan. Tanggal pelaksanaan di luar periode cukup diberi pemberitahuan. |
| B35 | Dasbor menampilkan pendaftaran yang sedang berlangsung beserta tanggal tutup dan sisa harinya. |
| B36 | BA, SK, dan ST Peserta yang belum ada diperingatkan mulai tiga hari kerja sebelum pelatihan (H-3). Ini pengingat internal, bukan tenggat SOP. |
| B37 | Tahun anggaran manual dibuat lewat panel "Tambah tahun anggaran". Layarnya dibuka dari menu akun atau tautan "Kelola tahun anggaran" di pemilih tahun anggaran. |
| B38 | Daftar lengkap tindakan dibuka dari lonceng di topbar, di semua halaman. Dasbor hanya menampilkan tiga tindakan teratas, lalu kalender minggu ini. |
| B39 | Acuan waktu dari SOP ditunda dan belum dipakai untuk peringatan. Rancangan saat ini mengikuti berkas jadwal dan keputusan pemilik proyek. |
| B40 | Tautan laporan pelatihan diminta setelah hasil peserta diisi. Peringatan tutup buku (B24) tetap berlaku. |
| B41 | ST Panitia dan silabus yang belum ada diperingatkan mulai H-3 hari kerja, sama seperti BA, SK, dan ST Peserta. |
| B42 | Rencana yang diajukan atau dikembalikan tampil sebagai tindakan. SPF tampil sejak rencana ditetapkan sampai terkirim. |
| B43 | Rencana yang sedang diajukan tidak dapat diubah. Pelatihan pada rencana yang sudah ditetapkan hanya dapat dibatalkan. |
| B44 | Mitra yang SPF-nya sudah dikerjakan tidak dapat dilepas dari pelaksanaan. |
| B45 | SPF dapat diperbarui pada semua status rencana. Status Terkirim tidak mewajibkan tautan surat. |
| B46 | Tautan daftar peserta hanya tampil bagi Super Admin. Diganti B51. |
| B47 | Di antara dua gelombang pendaftaran, status pelatihan kembali "Akan datang". |
| B48 | Mengganti mode dari luring menghapus isian tempat, panitia daerah, katering, dan penginapan. |
| B49 | Pegawai nonaktif tidak dapat dipilih untuk tugas baru, tetapi penugasan lamanya dipertahankan. |
| B50 | SPF tidak wajib, misalnya untuk pelatihan mandiri. SPF dihitung dalam kelengkapan hanya bila mitra penerima dipilih dan suratnya diperlukan (B82). |
| B51 | Tautan daftar peserta dibuka oleh Super Admin dan admin utama pelatihan itu. Setiap pembukaan dicatat di log audit. |
| B52 | Pelaksanaan dapat dihapus hanya selama berstatus Draf. |
| B53 | Pegawai tidak dibagi per unit atau tim, dan mitra tidak memiliki status aktif. |
| B54 | Pelatihan berstatus "Akan datang" menampilkan tanggal pembukaan pendaftaran berikutnya, misalnya "Gelombang 2 dibuka 15 Mei 2026". |
| B55 | Bukti standar tidak dapat dihapus, dan jenis serta sifat wajibnya terkunci. Bukti yang tidak diperlukan ditandai tidak berlaku dengan alasan. |
| B56 | Tautan bukti hanya tampil bagi Super Admin dan admin utama pelatihan itu. Pegawai lain melihat statusnya. |
| B57 | SPF dihitung lengkap setelah berstatus Terkirim. |
| B58 | Hasil peserta diisi setelah pelatihan selesai, pada semua status rencana. |
| B59 | Hasil berstatus "Sudah diisi" bila keempat jumlah terisi, ditambah sertifikasi dan kompeten bila ada sertifikasi. Penyimpanan sebagian diperbolehkan. |
| B60 | Jumlah setiap tahapan tidak boleh melebihi tahapan sebelumnya, termasuk L dan P masing-masing. |
| B61 | Peserta sertifikasi yang melebihi jumlah lulus hanya diberi pemberitahuan. |
| B62 | Semua pegawai dapat melihat hasil dan target PK. Hanya Super Admin yang mengubahnya. |
| B63 | Tanggal data wajib bila realisasi PK diisi. |
| B64 | Nama indikator PK unik dalam satu tahun anggaran dan akademi. |
| B65 | Indikator PK boleh dihapus kapan saja. |
| B66 | Akademi yang dipakai indikator PK hanya dapat dinonaktifkan, tidak dihapus. |
| B67 | Pelatihan yang dibatalkan tidak dihitung dalam pembanding realisasi PK. |
| B68 | Kriteria *onboarding* dicatat per akademi sebagai teks opsional, karena dapat berbeda antarakademi. Menggantikan batas per tahun anggaran. |
| B69 | Tema pelatihan memiliki daftar sendiri di menu **Tema pelatihan**, dikelola Super Admin. Daftarnya tidak terikat akademi maupun tahun anggaran, dan nama yang setara ditolak. |
| B70 | Tema, admin utama Digitalent, mitra penerima SPF, dan panitia balai harus dipilih dari daftar. Teks bebas ditolak. Lokasi, pengajar, institusi, tempat, katering, penginapan, dan LSP tetap diketik bebas karena belum memiliki daftar. |
| B71 | Batch pelatihan dihitung per tema dalam satu tahun anggaran: batch terbesar ditambah satu, atau 1 bila belum ada. Draf dan pelatihan yang dibatalkan ikut dihitung. Dasarnya diperluas oleh B74. |
| B72 | Batch tetap dapat diubah manual. Bila temanya diganti, batch dihitung ulang meskipun sebelumnya sudah diubah. Bila hanya tahunnya yang berganti, batch yang sudah diubah manual dipertahankan. |
| B73 | Hasil pencarian mitra penerima SPF dan panitia balai muncul setelah dua huruf diketik. Daftar tema dan admin utama langsung tampil saat isiannya diklik. |
| B74 | Batch dihitung per tema **dan level** dalam satu tahun anggaran. Bila tema atau levelnya diganti, batch dihitung ulang meskipun sebelumnya sudah diubah manual. |
| B75 | Kalender pemilih tanggal di formulir pelaksanaan dimulai dari hari Minggu. |
| B76 | Pelaksanaan di lokasi yang sama dengan periode beririsan dikelompokkan otomatis di dasbor dan kalender, hanya untuk tampilan. Bila mitra atau panitianya berbeda, pelaksanaannya dicatat terpisah karena panitia, ST Panitia, dan katering mengikuti mitra; yang dapat dipakai bersama hanya penginapan dan transportasi. Rincian transportasi belum dicatat. |
| B77 | Masa pendaftaran tampil di linimasa dasbor dan kalender, dan menyebut akademi dan tema pelatihannya. |
| B78 | Dasbor dan kalender memiliki tombol Pilih tanggal untuk melompat ke tanggal tertentu dalam tahun anggaran yang dibuka, dengan jumlah pelaksanaan pada setiap tanggal. |
| B79 | Setiap pelatihan memiliki batang pendaftaran sendiri di linimasa. Batangnya dapat diklik untuk membuka pelatihan dan tautan pendaftarannya. |
| B80 | Irisan di lokasi yang sama cukup diberitahukan dan tidak lagi wajib dipilih. Pelaksanaan baru dicatat terpisah, kecuali pengguna mencentang **Tambahkan pelatihan ke pelaksanaan ini**. |
| B81 | Daftar pelatihan menampilkan mitra penerima SPF di bawah nama pelatihan, dan pencariannya mencakup nama mitra. |
| B82 | Mitra boleh dipilih tanpa SPF. SPF yang tidak dibutuhkan ditandai **Tidak diperlukan** tanpa alasan, lalu tidak dihitung dan tidak ditagih. SPF mitra yang baru dipilih tetap berstatus Belum dibuat. |
| B83 | Bukti dibagi menjadi "Berlaku untuk semua pelatihan di pelaksanaan ini" dan "Khusus pelatihan ini" hanya bila pelatihannya lebih dari satu. |

Kolom batch pada kedua berkas jadwal tidak seragam. Nomor pada *sheet* TA 2024 umumnya mengikuti tema, sedangkan nomor pada *sheet* TA 2026 tampaknya mengikuti akademi. Pemilik proyek memilih per tema dan level (B74), sehingga batch di SIMAPEL dapat berbeda dari nomor pada berkas TA 2026.

Definisi *onboarding* TA 2024 belum diketahui. Judul kolom pada berkas lama berbunyi "10% Kehadiran Onboarding", sedangkan B6 memakai 90%. Karena itu, angka *onboarding* dan persentase lulus kedua tahun **tidak dibandingkan langsung** sampai definisinya jelas.

## 3. Struktur Informasi

Dua tingkat utama adalah **pelaksanaan** (periode dan lokasi) dan **pelatihan** (akademi, tema, dan level). Akademi menjadi keterangan pada pelatihan, sesuai B1. Susunannya terlihat pada Gambar 1.

```mermaid
flowchart TD
    PK["Target PK per tahun anggaran"]
    P["Pelaksanaan: periode dan lokasi"]
    SPF["SPF ke mitra, satu atau lebih"]
    LOG["Katering dan penginapan"]
    TIM["Panitia balai dan panitia daerah"]
    L["Pelatihan: akademi, tema, level, tanggal"]
    G["Gelombang pendaftaran"]
    W["Target per wilayah, opsional"]
    A["Bukti pertanggungjawaban dan tautan"]
    H["Hasil peserta: jumlah L dan P"]
    P --> SPF
    P --> LOG
    P --> TIM
    P --> A
    P --> L
    L --> G
    L --> W
    L --> A
    L --> H
    H -.->|"dihitung terhadap"| PK
```

**Gambar 1** Struktur Informasi SIMAPEL (Usulan)

**Tabel 3** Contoh dari Berkas Jadwal

| Pelaksanaan | Pelatihan di dalamnya | Yang ditunjukkan |
|---|---|---|
| 19–23 Februari 2024, Kab. Kulonprogo | DEA Dasar 2 (19–20 Februari); VSGA Operator Komputer Madya (19–23 Februari) | Tanggal beririsan di satu lokasi |
| 19–23 Februari 2024, Kab. Semarang | DEA Dasar 2 (19–20 Februari); GTA, dua kelas (19–23 Februari) | Lebih dari satu kelas untuk tema yang sama |
| 25 Mei–19 Juni 2026, Politeknik Negeri Cilacap | Lima tema DTA dengan kuota 123, 86, 90, 208, dan 242 (jumlah 749) | Banyak tema; pendaftaran dua sampai tiga gelombang |
| 8–12 Juni 2026, belajar mandiri | Satu tema GTA: DIY 500, Jateng 500, dan lima kabupaten/kota masing-masing 50 | Target peserta dan SPF dicatat per wilayah; kuota pendaftarnya satu angka, 1.500 |

Sumber: *Sheet* "Jadwal DTS" TA 2024 dan TA 2026, diolah (2026)

### 3.1 Tahun Anggaran dan Akademi

Akademi dicatat per tahun anggaran karena susunannya dapat berganti (B9). Super Admin mengelolanya di layar **Tahun anggaran dan akademi**. Isinya (Usulan):

- **Tahun anggaran**: tahun dan status.
- **Akademi**: singkatan, nama lengkap, kriteria *onboarding* (misalnya "Minimal 90% modul"), dan status aktif. Kriteria hanya menjadi keterangan saat hasil peserta diisi (B68). Pilihan akademi di formulir, penyaring, dan target PK mengikuti tahun anggarannya.

Akademi yang sudah dipakai pelatihan atau indikator PK hanya dapat dinonaktifkan, tidak dihapus (B66).

Tahun anggaran berikutnya disiapkan sebagai berikut (B20; rinciannya Usulan):

1. Satu tugas terjadwal berjalan sekali sehari. Sebelum 15 Desember, tugas berhenti tanpa membaca database.
2. Mulai 15 Desember, tugas memeriksa apakah tahun anggaran berikutnya sudah ada. Bila belum, tahun itu dibuat dengan status **Persiapan**.
3. Akademi aktif beserta kriteria *onboarding*-nya disalin dari tahun berjalan. Target PK, pelaksanaan, dan hasil peserta tidak disalin.
4. Super Admin memeriksa akademi, lalu memilih **Aktifkan**.
5. Mulai 1 Januari, tahun baru menjadi pilihan awal di topbar bila sudah aktif. Bila belum, dasbor menampilkan pengingat.

Pengecekan dilakukan setiap hari, bukan hanya pada 15 Desember, agar tahun anggaran tetap dibuat bila server sempat mati. Setiap tahun hanya dapat memiliki satu tahun anggaran, sehingga pengecekan berulang tidak menghasilkan data ganda.

Karena database dimulai kosong (B19), tahun anggaran pertama beserta akademinya dibuat manual oleh Super Admin.

**Tabel 18** Isian Tambah Tahun Anggaran (B37)

| Isian | Aturan |
|---|---|
| Tahun | Wajib. Tahun yang sudah ada ditolak dengan pesan "TA 2027 sudah ada." |
| Salin akademi dari | Tahun anggaran sebelumnya atau "Tanpa menyalin". Hanya akademi aktif yang disalin. Tidak tampil untuk tahun pertama |

Tahun yang dibuat manual juga berstatus Persiapan sampai diaktifkan. Pembuatan otomatis pada 15 Desember melewati tahun yang sudah dibuat manual.

Aturan pada pelaksanaan:

- Tahun anggaran terisi otomatis dari tanggal mulai (B21). Rencana Januari 2027 yang disusun pada Desember 2026 masuk TA 2027.
- Bila tahun anggaran tujuan masih Persiapan, rencana dapat disimpan sebagai draf, tetapi belum dapat diajukan (Usulan).
- Bila tanggal selesai melewati 15 Desember, SIMAPEL menampilkan pemberitahuan tutup buku dan tetap mengizinkan penyimpanan (B23).

### 3.2 Petugas dan Ketentuan Pelatihan

Isian berikut melengkapi pelatihan (B29 sampai B33). Penempatan dan nilai awalnya Usulan.

- **Admin utama Digitalent**: dipilih dari data pegawai, satu orang atau lebih.
- **Pengajar**: nama dan institusi, satu orang atau lebih, tanpa honor.
- **Tautan daftar peserta**: opsional. SIMAPEL hanya menyimpan tautannya, bukan isi daftarnya.
- **Ketentuan pelatihan**: kelompok pilihan pada Tabel 14. Nilai awalnya mengikuti isi berkas TA 2026, sehingga pengguna hanya mengubah yang berbeda.

**Tabel 14** Ketentuan Pelatihan

| Isian | Pilihan | Nilai awal |
|---|---|---|
| Metode pelaksanaan | Swakelola, Mitra | Swakelola |
| Sasaran peserta | Umum, Disabilitas | Umum |
| Zonasi | Wilayah kerja, Nasional | Wilayah kerja |
| Alur seleksi | Administrasi; Administrasi lalu substansi; Substansi lalu administrasi | Administrasi |
| *Mid test* | Ya, Tidak | Tidak |
| JP per materi tercantum di silabus | Ya, Tidak | Ya |
| Sertifikasi | Global, SKKNI, Industri, Tidak ada | Tidak ada |
| LSP | Teks; tampil bila ada sertifikasi | Kosong |
| *Certificate of completion* menampilkan nilai | Ya, Tidak | Tidak |

SIMAPEL hanya mencatat jenis sertifikasi dan LSP. Penerbitan sertifikat tetap ditunda (ADR 0007).

### 3.3 Cakupan Kolom Berkas Jadwal

**Tabel 15** Kolom *Sheet* "Jadwal DTS" dan Tempatnya di SIMAPEL

| Kolom | Tempat di SIMAPEL |
|---|---|
| Tanggal (periode), lokasi | Pelaksanaan, sebagai tanggal periode (B34) |
| Batch lokasi (kolom D) | Pelaksanaan, opsional (B33) |
| Akademi, tema, batch, level, target peserta, tanggal pelaksanaan | Pelatihan; tema dipilih dari daftar (B69), batch dihitung per tema dan level (B74) |
| SPF, pembuat SPF | SPF per mitra: status, tautan, dan pembuat |
| *Venue* pembukaan dan pelatihan | Tempat pembukaan (opsional) dan tempat pelatihan |
| Katering, penginapan | Penyedia pada pelaksanaan, buktinya di pertanggungjawaban |
| Tanggal surat tugas panitia balai | Tanggal dokumen pada bukti ST Panitia |
| Nama dan jumlah panitia internal | Panitia balai; jumlahnya dihitung |
| Jumlah panda | Jumlah panitia daerah |
| Admin utama Digitalent, pengajar 1 dan 2 beserta institusinya | Pelatihan (B30, B31) |
| Silabus, JP per materi di silabus | Pelatihan |
| LSP, sertifikasi, *certificate of completion*, pelaksanaan, peserta, zonasi, alur seleksi, *mid test* | Ketentuan pelatihan (Tabel 14) |
| Kuota pendaftar | Pelatihan, satu angka |
| Target peserta per wilayah (misalnya "500 (DIY)") | Target per wilayah, opsional |
| Tanggal dan tautan pendaftaran | Tanggal pendaftaran pada pelatihan, satu gelombang atau lebih |
| Pendaftar, diterima, *onboarding*, lulus (L, P, total) | Hasil peserta |
| 10% kehadiran *onboarding* | Tidak dibuat terpisah; dicatat sebagai kriteria *onboarding* akademi (B68) |
| Sertifikasi dan kompeten beserta persentasenya, belum kompeten | Hasil peserta; persentase dan belum kompeten dihitung |

Sumber: *Sheet* "Jadwal DTS" TA 2024 dan TA 2026, diolah (2026)

## 4. Alur dari Rencana sampai Laporan

```mermaid
flowchart TD
    A["1. Menyusun rencana"] --> B{"2. Rencana ditetapkan?"}
    B -->|"Tidak"| A
    B -->|"Ya"| C["3. Menyiapkan tim, SPF, dan logistik"]
    C --> D["4. Membuka pendaftaran"]
    D --> E["5. Seleksi dan penetapan peserta"]
    E --> F["6. Pelaksanaan"]
    F --> G["7. Mengisi hasil peserta"]
    G --> H["8. Melengkapi bukti dan laporan"]
    H --> I["9. Rekap capaian PK"]
```

**Gambar 2** Alur Utama SIMAPEL (Usulan)

Urutan pada Gambar 2 merangkum tahap yang sama pada ketiga SOP. Durasi dan pelaksana tiap tahap tetap mengikuti SOP masing-masing.

**Tabel 4** Rincian Tahap

| Tahap | Yang dicatat di SIMAPEL | Acuan SOP |
|---|---|---|
| 1. Rencana | Periode, lokasi, mitra, mode, daftar pelatihan, target peserta | KeDaS 1, GTA 1, TalDig 1–2 |
| 2. Penetapan rencana | Disetujui, atau kembali ke rencana dengan catatan | KeDaS 2, GTA 2; TalDig tidak memuat titik keputusan |
| 3. Persiapan | ST, panitia, SPF per mitra, tempat, katering, penginapan, silabus, pengajar | KeDaS 3–4, GTA 3–4, TalDig 3 |
| 4. Pendaftaran | Tautan, gelombang, kuota pendaftar, jumlah pendaftar | KeDaS 5, GTA 5–6, TalDig 4–5 |
| 5. Penetapan peserta | Jumlah diterima, BAP, SK | KeDaS 6–7, GTA 7–8, TalDig 6–7 |
| 6. Pelaksanaan | Status berjalan dari tanggal, tautan daftar peserta | KeDaS 8–9, GTA 9–10, TalDig 8 |
| 7. Hasil | Jumlah *onboarding* dan lulus; jumlah sertifikasi dan kompeten bila ada | KeDaS 10, GTA 11–12, TalDig 9 |
| 8. Pertanggungjawaban | Kelengkapan bukti dan tautan laporan | KeDaS 11, GTA 13, TalDig 10 |
| 9. Rekap | Realisasi terhadap target PK | Kebutuhan pemilik proyek |

Beberapa pendaftaran TA 2026 di Politeknik Negeri Cilacap masih dibuka setelah tanggal pelaksanaan dimulai. Karena itu, SIMAPEL **mengizinkan** gelombang pendaftaran yang melewati tanggal mulai dan hanya menampilkan pemberitahuan (Usulan).

### 4.1 Memilih Tanggal

SIMAPEL memakai tiga tanggal, seperti pada Tabel 16. Satu periode dapat berlaku di beberapa lokasi, dan setiap lokasi dicatat sebagai pelaksanaan tersendiri.

**Tabel 16** Tiga Jenis Tanggal

| Label | Dicatat pada | Arti | Contoh TA 2026 |
|---|---|---|---|
| Tanggal periode | Pelaksanaan | Rentang kegiatan di satu lokasi, dapat memuat beberapa akademi | Kab. Jepara, 4–8 Mei |
| Tanggal pendaftaran | Pelatihan | Masa pendaftaran, umumnya lewat tautan Digitalent, satu gelombang atau lebih | GTA VD, 13 April–3 Mei |
| Tanggal pelaksanaan | Pelatihan | Hari pelatihan berlangsung, satu hari atau rentang | GTA VD, 4–7 Mei; KDD PDAI, 4 Mei |

Sumber: *Sheet* "Jadwal DTS" TA 2026, diolah (2026)

Periode tidak dihitung otomatis karena di berkas jadwal keduanya dapat berbeda. Periode SMK Negeri 3 Semarang (21 April–27 Mei) mencakup masa pendaftaran, sedangkan pelatihannya baru mulai 27 April. Di Wunung, periodenya 6–10 April dan pelatihannya 11 April.

Alur pengisian tanggal (Usulan, berdasarkan B1, B2, dan B34):

1. Pengguna mengisi lokasi dan tanggal periode.
2. SIMAPEL menampilkan pelaksanaan lain yang tanggalnya beririsan, dengan lokasi yang sama di urutan teratas.
3. Bila lokasinya sama serta mitra dan panitianya juga sama, pengguna dapat mencentang **Tambahkan pelatihan ke pelaksanaan ini**. Tanpa centang, pelaksanaan dicatat terpisah (B76, B80).
4. Pengguna mengisi tanggal pendaftaran dan tanggal pelaksanaan pada setiap pelatihan.
5. Bila tanggal pelaksanaan berada di luar periode, SIMAPEL menampilkan pemberitahuan dan tetap menyimpannya.

Irisan tanggal bukan kesalahan dan tidak menghalangi penyimpanan. Dua periode dinyatakan beririsan bila sedikitnya satu hari sama, termasuk hari pertama dan hari terakhir.

### 4.2 Status

**Tabel 5** Status yang Digunakan

| Objek | Status | Cara berubah |
|---|---|---|
| Tahun anggaran | Persiapan → Aktif | Dibuat otomatis atau manual; diaktifkan Super Admin (B20) |
| Rencana | Draf → Diajukan → Ditetapkan; Dikembalikan | Diisi pengguna (Usulan) |
| Pelatihan | Akan datang → Pendaftaran → Berjalan → Selesai; Dibatalkan | Otomatis dari tanggal, kecuali Dibatalkan (Usulan) |
| SPF | Belum dibuat → Draft → Selesai → Terkirim; Tidak diperlukan | Diisi pengguna, sesuai pilihan pada berkas TA 2026, kecuali Tidak diperlukan (B82) |
| Bukti pertanggungjawaban | Belum ada, Ada, Tidak berlaku | Mengikuti isian tautan (Usulan) |

Bila pendaftaran masih terbuka saat pelatihan sudah dimulai, statusnya **Berjalan** dengan keterangan "pendaftaran masih dibuka".

### 4.3 Panitia

Panitia dicatat pada pelaksanaan, bukan pada tiap pelatihan. Detail pegawai menampilkan tanggal, lokasi, mode, daftar pelatihan, dan status setiap pelaksanaan yang diikutinya, dikelompokkan menjadi akan datang, berjalan, dan selesai (B26). Tidak ada skor atau peringkat beban kerja, sesuai B17.

Masukan untuk pengembangan berikutnya, **belum dibuat** (B27):

- **Tanggal tugas per panitia.** Isian awalnya sama dengan tanggal periode dan diubah bila panitia hanya bertugas sebagian hari.
- **Peringatan jadwal.** Muncul saat memilih panitia yang hari tugasnya beririsan di pelaksanaan luring dengan lokasi berbeda. Peringatan tidak menghalangi penyimpanan. Lokasi yang sama tidak diberi peringatan (B2), dan pelaksanaan yang dibatalkan tidak dihitung.

## 5. Hasil Peserta

**Tabel 6** Isian Hasil per Pelatihan

| Isian | Rincian | Aturan |
|---|---|---|
| Pendaftar | L, P | Total dihitung otomatis |
| Diterima | L, P | Tidak melebihi pendaftar |
| *Onboarding* | L, P | Tidak melebihi diterima; kriteria mengikuti akademi (B68); TA 2026: minimal 90% modul |
| Lulus | L, P | Tidak melebihi *onboarding*; seluruh modul selesai |
| Peserta sertifikasi | Jumlah | Tampil bila pelatihan memiliki sertifikasi; bila melebihi lulus, tampil pemberitahuan tanpa menolak penyimpanan (Usulan) |
| Kompeten | Jumlah | Tidak melebihi peserta sertifikasi |
| Belum kompeten | Dihitung | Peserta sertifikasi dikurangi kompeten |

Ketentuan pengisian (Usulan):

- angka 0 dan "belum diisi" dibedakan, agar rekap tidak menganggap data kosong sebagai nol;
- persentase lulus tidak ditampilkan bila *onboarding* kosong atau 0; dan
- bila rincian L dan P tidak tersedia, pengguna dapat mengisi total saja. Sekitar 30 baris TA 2024 berbentuk seperti ini.

## 6. Pertanggungjawaban

Kelengkapan ditampilkan saat pengguna mengeklik pelatihan yang berjalan. Sesuai B14, isinya adalah daftar bukti bernama bebas: pengguna menambahkan nama bukti dan tautannya.

### 6.1 Bukti Bernama Bebas dan Daftar Bukti Standar

Bukti yang sepenuhnya bebas memiliki dua kelemahan. SIMAPEL tidak dapat mengetahui bukti yang **belum** dibuat, sehingga pelatihan dengan satu bukti akan terbaca 100% lengkap. Selain itu, "ST Panitia", "Surtug panitia", dan "Surat Tugas Panitia" akan terhitung sebagai tiga hal berbeda.

Karena itu, rancangan ini menambahkan daftar bukti standar (B28):

1. Saat pelaksanaan atau pelatihan dibuat, SIMAPEL menyalin bukti standar yang sesuai dengan modenya.
2. Pengguna mengisi tautan, mengganti nama bukti, atau menambah bukti sendiri.
3. Setiap bukti memiliki **jenis** dari pilihan tetap, sedangkan **namanya** bebas. Rekap memakai jenis.
4. Kelengkapan dihitung dari bukti wajib. Bukti tambahan bersifat opsional, kecuali ditandai wajib.

**Tabel 7** Daftar Bukti Standar (Usulan)

| Nama bukti standar | Jenis | Berlaku untuk | Luring | Daring atau mandiri |
|---|---|---|---|---|
| ST Panitia | ST | Pelaksanaan | Wajib | Wajib |
| Bukti katering | Katering | Pelaksanaan | Wajib | Tidak dibuat |
| Bukti penginapan | Penginapan | Pelaksanaan | Wajib | Tidak dibuat |
| BA Peserta | BA | Pelatihan | Wajib | Wajib |
| SK Peserta | SK | Pelatihan | Wajib | Wajib |
| ST Peserta | ST | Pelatihan | Wajib | Wajib |
| Laporan | Laporan | Pelatihan | Wajib setelah selesai | Wajib setelah selesai |

BA, SK, dan ST Peserta berlaku untuk semua akademi (B15) dan selalu ditampilkan dalam urutan itu. Bila SK diisi sebelum BA, atau ST sebelum SK, SIMAPEL tetap menyimpannya dan menampilkan pemberitahuan, misalnya "SK Peserta sudah ada, BA Peserta belum ada". Penguncian urutan dapat ditambahkan kemudian.

Pada ringkasan SOP, ST peserta hanya tertulis di SOP Talenta Digital (tahap 7). Kewajibannya untuk KDD dan GTA mengikuti keputusan pemilik proyek (B15).

Daftar bukti standar dapat diubah melalui pengaturan tanpa mengubah kode.

### 6.2 Data yang Memiliki Isian Sendiri

Data berikut tidak menjadi bukti bernama bebas karena dipakai untuk status, penyaringan, atau perhitungan. Silabus ikut dihitung dalam kelengkapan. SPF dihitung per mitra penerima; tanpa mitra penerima, atau bila ditandai tidak diperlukan, SPF tidak dihitung (B50, B82).

- SPF: mitra penerima, pembuat, status, dan tautan.
- Panitia balai, jumlah panda, tempat pelatihan dan pembukaan, serta nama penyedia katering dan penginapan.
- Silabus dan hasil peserta.

### 6.3 Ketentuan

- Kelengkapan ditulis sebagai jumlah, misalnya "5 dari 8 lengkap", beserta nama bukti yang kurang.
- Bukti pada tingkat pelaksanaan cukup diisi sekali dan berlaku untuk semua pelatihan di dalamnya.
- Satu bukti memuat satu tautan. Bukti lain ditambahkan sebagai bukti baru, misalnya "Bukti katering hari ke-2".
- Bukti wajib dapat ditandai **Tidak berlaku** dengan alasan, misalnya pelatihan satu hari tanpa penginapan. Bukti itu tidak ikut dihitung.
- Bukti seluruh pelatihan dalam satu tahun anggaran harus lengkap paling lambat 15 Desember (B24). Menjelang tanggal itu, dasbor menampilkan jumlah pelatihan yang buktinya belum lengkap, sisa hari, dan nama bukti yang kurang. Peringatan dimulai 1 Desember (B25).
- Setelah 15 Desember, peringatan tetap tampil sampai buktinya lengkap. Tautan masih dapat diisi (Usulan).
- BA, SK, dan ST Peserta yang belum ada diperingatkan di dasbor sebelum pelatihan dimulai, sesuai Tabel 17 (B36). Peringatan tidak menghalangi pelatihan atau pengisian data.
- Tautan harus memakai `https`. SIMAPEL tidak memeriksa isi berkas, jadi "Ada" berarti tautannya terisi.

**Tabel 17** Peringatan BA, SK, dan ST Peserta, ST Panitia, serta Silabus

| Waktu | Label | Keterangan waktu |
|---|---|---|
| Tiga sampai dua hari kerja sebelum mulai | Perlu disiapkan | "Mulai Senin, 4 Mei 2026, 3 hari kerja lagi" |
| Satu hari kerja sebelum mulai | Prioritas | "Mulai Senin, 4 Mei 2026, 1 hari kerja lagi" |
| Sejak hari pertama sampai buktinya ada | Perlu dilengkapi | "Dimulai hari ini" atau "Dimulai 27 April 2026" |

Ketentuan Tabel 17 (Usulan, kecuali awal H-3):

- acuannya tanggal pelaksanaan pelatihan, bukan tanggal periode; untuk ST Panitia, dipakai pelatihan yang paling awal dimulai dalam pelaksanaan itu;
- satu pelatihan tampil dalam satu baris yang menyebut bukti yang belum ada, misalnya "SK dan ST Peserta belum ada";
- urutannya Prioritas, Perlu disiapkan, lalu Perlu dilengkapi dari yang paling baru dimulai, agar pelatihan yang akan datang tidak tertutup oleh yang sudah lama berjalan;
- bila pendaftaran masih berlangsung, tanggal tutupnya ikut ditampilkan, karena BA wajar belum ada;
- hari kerja dihitung Senin sampai Jumat; libur nasional belum diperhitungkan;
- bukti bertanda Tidak berlaku dan pelatihan yang dibatalkan tidak diperingatkan; dan
- peringatan dihitung saat dasbor dibuka, tanpa email atau pesan.

### 6.4 Rancangan Tabel

**Tabel 8** Tabel Bukti Pertanggungjawaban (Usulan)

| Kolom | Isi |
|---|---|
| Pelaksanaan | Wajib diisi |
| Pelatihan | Kosong bila bukti berlaku untuk seluruh pelaksanaan |
| Jenis | ST, SK, BA, Katering, Penginapan, Laporan, Lainnya |
| Nama bukti | Teks bebas |
| Urutan | Posisi tampil; menjaga urutan BA → SK → ST |
| Tautan bukti | Boleh kosong; kosong berarti "Belum ada" |
| Tanggal dokumen | Opsional |
| Wajib | Ya atau tidak |
| Wajib sejak | Awal, atau setelah pelatihan selesai |
| Alasan tidak berlaku | Kosong bila bukti berlaku |
| Pembuat, pengubah, dan waktunya | Untuk jejak audit |

Tabel kedua menyimpan **daftar bukti standar**: nama, jenis, tingkat (pelaksanaan atau pelatihan), mode, urutan, dan sifat wajib. Pertimbangannya:

- **Satu tabel untuk semua jenis.** Jenis bukti baru cukup ditambah sebagai data, tanpa kolom atau tabel baru.
- **Bukti disalin dari daftar bukti standar, bukan dirujuk.** Perubahan daftar bukti standar tidak mengubah kelengkapan pelatihan lama.
- **Status tidak disimpan.** Status diturunkan dari tautan dan alasan, sehingga tidak dapat saling bertentangan.
- **Bukan kolom JSON.** Bukti perlu disaring dan direkap, misalnya "semua SK yang belum ada", dan perubahannya perlu dicatat per baris.
- **Pelatihan harus berada di pelaksanaan yang sama.** Aturan ini diperiksa di server saat bukti disimpan.

## 7. Target PK dan Capaian

Target diisi manual per tahun anggaran (B10). Satu tahun dapat memiliki beberapa indikator.

**Tabel 9** Isian Indikator PK (Usulan)

| Isian | Keterangan |
|---|---|
| Tahun anggaran | Misalnya 2026 |
| Nama indikator | Disalin dari dokumen PK |
| Akademi | Semua, DTA, KDD, atau GTA |
| Satuan | **Jumlah** (misalnya orang) atau **persentase** |
| Target | Angka sesuai satuan |
| Realisasi | Diisi manual (B13) |
| Tanggal data | Realisasi yang diisi dihitung sampai tanggal ini |

**Tabel 10** Cara Menghitung

| Ukuran | Rumus |
|---|---|
| Capaian indikator jumlah | Realisasi ÷ target × 100% |
| Capaian indikator persentase | Persentase realisasi ÷ persentase target × 100% |
| Persentase lulus | Lulus ÷ *onboarding* × 100% |
| Persentase sertifikasi | Peserta sertifikasi ÷ lulus × 100% |
| Persentase kompeten | Kompeten ÷ peserta sertifikasi × 100% |

Label di layar mengikuti judul kolom berkas jadwal: Sertifikasi, % Sertifikasi, Kompeten, % Kompeten, dan Belum kompeten. Rumus persentase sertifikasi mengikuti berkas TA 2024. Untuk persentase kompeten, enam baris berkas itu memakai pembagi jumlah lulus, sedangkan 25 baris lain memakai peserta sertifikasi. SIMAPEL memakai cara kedua secara seragam (Usulan).

Jumlah lulus dari hasil peserta ditampilkan sebagai pembanding di layar pengisian, tetapi tidak mengubah realisasi PK.

Dasbor selalu menampilkan realisasi dan target aslinya di samping persentase, misalnya "realisasi 50 dari target 200 orang (25%)". Persentase gabungan dihitung dari jumlah seluruh peserta, bukan rata-rata persentase tiap pelatihan. Target tahunan per akademi belum tersedia, sehingga contoh angka di kalimat ini hanya ilustrasi.

## 8. Dasbor

Dasbor menjawab dua pertanyaan: pelatihan mana yang perlu ditindaklanjuti sekarang, dan sejauh mana target PK tercapai.

**Tabel 11** Isi Dasbor (Usulan)

| Bagian | Isi | Saat diklik |
|---|---|---|
| Perlu tindakan | Tiga tindakan teratas dan jumlah seluruhnya; daftar lengkap di panel lonceng (B38). Jenisnya: rencana menunggu penetapan atau dikembalikan, SPF belum terkirim (B42), BA, SK, dan ST Peserta belum ada (B36), bukti lain yang kurang (B40, B41), hasil belum diisi; peringatan bukti menjelang tutup buku (B24) | Membuka isian yang kurang |
| Pendaftaran berlangsung (B35) | Pelatihan, lokasi, tanggal tutup, sisa hari; diurutkan dari yang paling dekat tutup | Membuka pelatihan |
| Pelaksanaan sesuai periode | Linimasa minggu atau bulan, dikelompokkan per lokasi; pelatihan yang beririsan tampil berdampingan | Membuka pelaksanaan |
| Sedang berjalan | Tema, akademi, tanggal pelaksanaan, jumlah kelengkapan | Menampilkan daftar pertanggungjawaban |
| Capaian PK | Realisasi, target, persentase, dan tanggal data per indikator | Membuka rincian indikator |
| Pelatihan selesai (diminta pemilik proyek, 26 Desember 2026) | Diagram donat status pelatihan dan kelulusan; jumlah pendaftar, diterima, *onboarding*, dan lulus beserta L/P; rincian per akademi dan wilayah | Menyaring menurut rincian |

Penyaring: tahun anggaran, rentang waktu, akademi, wilayah, dan mode. Setiap angka menyebutkan cakupan datanya, misalnya "hasil terisi pada 1 dari 20 pelatihan". Pada berkas TA 2026 yang dibaca, baru satu pelatihan yang hasil pesertanya terisi.

Susunan dasbor dari atas: Perlu tindakan, penyaring, Pelaksanaan sesuai periode, Pendaftaran berlangsung, Sedang berjalan dan Capaian PK, lalu Pelatihan selesai (B38). Penyaring tidak memengaruhi Perlu tindakan.

Ketentuan panel lonceng (B38; rinciannya Usulan):

- isinya mengikuti tahun anggaran yang dipilih dan dikelompokkan menjadi rencana, BA, SK, dan ST Peserta, SPF, bukti lain, serta hasil peserta;
- pada dasbor, urutannya label Prioritas, rencana, Perlu disiapkan, Perlu dilengkapi, SPF, bukti lain, lalu hasil peserta;
- ST Panitia dan silabus tampil sejak H-3 (B41), sedangkan bukti katering, bukti penginapan, dan bukti wajib tambahan tampil sejak pelatihan dimulai;
- hasil peserta tampil setelah pelatihan selesai, dan laporan tampil setelah hasilnya diisi dengan teks "Tautan laporan pelatihan belum diisi" (B40);
- bukti tingkat pelaksanaan dan SPF tampil satu kali per pelaksanaan, bukan per pelatihan;
- tindakan hilang setelah datanya dilengkapi, bukan setelah dibaca; dan
- jumlahnya dihitung saat halaman dibuka, tanpa email atau pesan.

## 9. Perlu Konfirmasi

**Tabel 12** Pertanyaan Terbuka

| Kode | Pertanyaan | Anggapan sementara |
|---|---|---|
| T1 | Apa definisi *onboarding* TA 2024? | Data TA 2024 tidak dibandingkan dengan TA 2026 |
| T2 | Apa saja indikator dan angka target PK 2026? | Diisi manual setelah tersedia |
| T5 | Selain batas tutup buku (B24), berapa tenggat BA, SK, dan ST untuk tiap akademi? | Tidak ada tenggat per akademi; pengingat H-3 (B36) bukan tenggat |
| T7 | Peran apa saja yang dipakai setelah demo, dan siapa yang boleh mengisi tiap tahap? | Demo hanya memakai Super Admin; usulan peran ada di bagian 10 |
| T8 | Apakah jumlah kelas dan pembagian pengajar per kelas perlu dicatat? | Pengajar dicatat per pelatihan, tanpa pembagian kelas (B31) |
| T9 | Apakah data TA 2024 dan TA 2026 perlu dipindahkan ke SIMAPEL? | Belum dipindahkan |

T3, T4, T6, dan T10 sudah terjawab melalui B13 sampai B16.

## 10. Peran Pengguna

Demo awal hanya memakai **Super Admin** (B16), yang dapat mengisi semua tahap, menetapkan rencana, serta mengubah target PK dan daftar bukti standar. Database dimulai kosong (B19), dan Super Admin mengisi data simulasi, bukan data pegawai atau peserta asli.

**Tabel 13** Peran Setelah Demo (Usulan)

| Peran | Dasar | Tugas utama di SIMAPEL |
|---|---|---|
| Super Admin | B16 | Akun, pengaturan, dan seluruh data |
| Kepala Balai | Lajur SOP | Menetapkan rencana dan memantau capaian PK |
| Ketua Tim | Lajur SOP | Menyusun rencana, membagi tugas, dan memeriksa laporan |
| Tim Fokus | Lajur SOP | Mengisi pendaftaran, pertanggungjawaban, dan hasil peserta pada pelatihan yang ditugaskan |

Menurut SOP, Tim Fokus terdiri atas Tim Admin, Tim Kepesertaan, Admin LMS/DTS, Sekretaris, dan Panitia. Sebaiknya pembagian ini dicatat sebagai tugas per pelatihan, bukan sebagai peran akun, karena satu pegawai dapat memegang tugas berbeda di pelatihan lain.

Pembatasan peran harus sudah berlaku sebelum data asli dimasukkan.

## 11. Pelindungan Data

- SIMAPEL hanya menyimpan jumlah peserta. Nama dan identitas peserta tetap di *spreadsheet* daftar peserta, yang dapat ditautkan (B32). Akses *spreadsheet* itu harus dibatasi pada petugas terkait.
- Nama panitia, admin, dan pengajar adalah data pribadi. Data ini dibatasi pada keperluan penugasan dan dicatat di [kepatuhan-pdp.md](../kepatuhan-pdp.md) saat fiturnya dibuat.
- BAP, SK, dan ST dapat memuat nama atau NIP. Berkas yang ditautkan perlu dibatasi aksesnya di layanan penyimpanan, karena SIMAPEL tidak dapat mengatur izin berkas tersebut.
- Rancangan ini perlu ditinjau Pejabat Pelindungan Data Pribadi atau bagian hukum. Dokumen ini bukan pernyataan kepatuhan.
