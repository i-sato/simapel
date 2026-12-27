# Laporan Pengembangan SIMAPEL

## Pendahuluan

### Latar belakang

BLSDM Komdigi Yogyakarta menyelenggarakan pelatihan digital untuk wilayah kerja DIY, Jawa Tengah, dan Bali. Selama ini jadwal pelatihan dicatat dalam *spreadsheet*. Satu baris *spreadsheet* memuat rencana, surat, logistik, petugas, pendaftaran, dan hasil peserta sekaligus.

SIMAPEL (Sistem Informasi Pengelolaan Pelatihan) dikembangkan untuk memisahkan informasi tersebut menjadi tahap yang jelas. Jadwal, kelengkapan dokumen, dan hasil peserta dapat dipantau di satu tempat, dan persentase serta kelengkapannya dihitung otomatis.

### Tujuan

SIMAPEL dikembangkan untuk:

1. mencatat rencana dan jadwal pelatihan berdasarkan tanggal dan lokasi;
2. memantau kelengkapan surat dan bukti pertanggungjawaban;
3. mencatat jumlah peserta pada setiap tahapan dan menghitung persentasenya; dan
4. menampilkan capaian terhadap target Perjanjian Kinerja (PK).

### Ruang lingkup

SIMAPEL mendukung administrasi dan pemantauan pelatihan regional. SIMAPEL tidak menggantikan Digitalent pusat, dan pendaftaran peserta tetap berlangsung di Digitalent.

<!-- tabel: Ruang Lingkup SIMAPEL -->

| Termasuk | Tidak termasuk saat ini |
|---|---|
| Jadwal pelaksanaan berdasarkan tanggal dan lokasi | Honor pengajar |
| SPF, Berita Acara, Surat Keputusan, dan Surat Tugas | Nama dan identitas peserta |
| Katering dan penginapan untuk pelatihan luring | Penyimpanan berkas; bukti dicatat sebagai tautan |
| Jumlah pendaftar, diterima, *onboarding*, dan lulus | *Assessment* dan penerbitan sertifikat |
| Target PK dan capaiannya | Penggantian fungsi Digitalent pusat |

### Dasar penyusunan

Alur SIMAPEL disusun dari tiga sumber:

1. SOP Pengelolaan Pelatihan Keterampilan Digital Dasar, Pengelolaan Pelatihan Aparatur Digital, dan Pengelolaan Kegiatan Talenta Digital;
2. berkas jadwal pelatihan TA 2024 dan TA 2026; dan
3. keputusan pemilik proyek pada 25 sampai 27 Desember 2026.

### Istilah

<!-- tabel: Istilah dalam Laporan -->

| Istilah | Arti |
|---|---|
| Akademi | Kelompok pelatihan pada satu tahun anggaran, misalnya DTA |
| BA | Berita Acara penetapan peserta |
| Kelengkapan | Jumlah bukti yang sudah ada dibanding yang diperlukan |
| Mitra | Organisasi yang bekerja sama dan menerima SPF |
| *Onboarding* | Peserta yang memenuhi kriteria akademinya. Pada TA 2026: menyelesaikan minimal 90% modul |
| Pelaksanaan | Satu periode kegiatan di satu lokasi, berisi satu pelatihan atau lebih |
| Pelatihan | Satu akademi, tema, dan level dengan tanggalnya sendiri |
| PK | Perjanjian Kinerja, sumber target capaian tahunan |
| SK | Surat Keputusan peserta |
| SPF | Surat Permohonan Fasilitasi kepada mitra |
| ST | Surat Tugas |
| TA | Tahun anggaran |

## Alur Bisnis

### Alur utama

Alur dimulai dari penyusunan rencana dan berakhir pada rekap capaian. Rencana yang belum disetujui dikembalikan beserta catatan perbaikannya.

<!-- tabel: Data yang Dicatat pada Setiap Tahap -->

| Tahap | Yang dicatat di SIMAPEL |
|---|---|
| 1. Rencana | Periode, lokasi, mitra, mode, daftar pelatihan, dan target peserta |
| 2. Penetapan rencana | Persetujuan, atau pengembalian dengan catatan |
| 3. Persiapan | Panitia, SPF per mitra, tempat, katering, penginapan, silabus, dan pengajar |
| 4. Pendaftaran | Tautan, gelombang, dan kuota pendaftar |
| 5. Penetapan peserta | Tautan BA, SK, dan ST peserta |
| 6. Pelaksanaan | Status pelatihan yang mengikuti tanggal |
| 7. Hasil | Jumlah pendaftar, diterima, *onboarding*, dan lulus; sertifikasi dan kompeten bila ada |
| 8. Pertanggungjawaban | Kelengkapan bukti dan tautan laporan |
| 9. Rekap | Realisasi terhadap target PK |

<!-- gambar: Alur Utama Pengelolaan Pelatihan | lebar=90 -->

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

### Jadwal berdasarkan tanggal

Acuan utama SIMAPEL adalah tanggal pelaksanaan. Beberapa pelatihan dari akademi yang berbeda dapat berlangsung pada waktu dan lokasi yang sama. SIMAPEL memberi tahu pengguna bila ada pelaksanaan lain yang beririsan, tetapi tidak menghalangi penyimpanan.

Status pelatihan mengikuti tanggalnya: Akan datang, Pendaftaran, Berjalan, dan Selesai. Pelatihan yang batal tetap tersimpan dengan status Dibatalkan.

### Pertanggungjawaban

Setiap pelatihan memiliki daftar bukti yang disalin dari daftar bukti standar. Super Admin mengisi tautan dokumennya, menambah bukti lain, atau menandai bukti yang tidak berlaku beserta alasannya.

<!-- tabel: Daftar Bukti Standar -->

| Bukti | Pelatihan luring | Pelatihan daring atau mandiri |
|---|---|---|
| ST Panitia | Wajib | Wajib |
| Bukti katering | Wajib | Tidak ada |
| Bukti penginapan | Wajib | Tidak ada |
| BA Peserta | Wajib | Wajib |
| SK Peserta | Wajib | Wajib |
| ST Peserta | Wajib | Wajib |
| Laporan | Wajib setelah selesai | Wajib setelah selesai |

SIMAPEL mengingatkan dokumen peserta yang belum ada mulai tiga hari kerja sebelum pelatihan. Mulai 1 Desember, SIMAPEL juga menampilkan bukti yang belum lengkap karena seluruh pertanggungjawaban harus selesai paling lambat 15 Desember. Pengingat ini bersifat internal dan bukan tenggat dari SOP.

### Hasil peserta dan capaian

Hasil peserta diisi manual sebagai jumlah laki-laki dan perempuan, atau totalnya saja. Persentasenya dihitung otomatis. Realisasi PK diisi manual, dan jumlah lulus yang tercatat hanya menjadi pembanding.

<!-- tabel: Rumus Hasil dan Capaian -->

| Ukuran | Rumus |
|---|---|
| Persentase lulus | Lulus ÷ *onboarding* × 100% |
| Persentase sertifikasi | Peserta sertifikasi ÷ lulus × 100% |
| Persentase kompeten | Kompeten ÷ peserta sertifikasi × 100% |
| Capaian indikator PK | Realisasi ÷ target × 100% |

## Rancangan Sistem

### Pengguna dan hak akses

SIMAPEL memiliki dua peran, yaitu Super Admin sebagai pengelola dan Pegawai sebagai pemantau. Pembagian peran yang lebih rinci akan dirancang sebelum data asli dimasukkan.

<!-- tabel: Hak Akses Pengguna -->

| Kegiatan | Super Admin | Pegawai |
|---|---|---|
| Melihat dasbor, kalender, pelatihan, hasil peserta, dan capaian PK | Ya | Ya |
| Melihat daftar mitra | Ya | Ya |
| Menyusun, menetapkan, dan mengubah rencana | Ya | Tidak |
| Mengisi SPF, bukti, hasil peserta, dan indikator PK | Ya | Tidak |
| Membuka tautan bukti dan daftar peserta | Ya | Hanya admin utama pelatihan itu |
| Mengelola pegawai, mitra, tema, dan tahun anggaran | Ya | Tidak |
| Melihat riwayat perubahan data | Ya | Tidak |

### Fitur

<!-- tabel: Fitur SIMAPEL -->

| Kelompok | Fitur |
|---|---|
| Pemantauan | Dasbor, kalender pelaksanaan, dan daftar Perlu tindakan |
| Perencanaan | Formulir pelaksanaan, pengajuan dan penetapan rencana, serta pemberitahuan jadwal yang beririsan |
| Persiapan | Gelombang pendaftaran, SPF per mitra, panitia, pengajar, tempat, katering, dan penginapan |
| Pertanggungjawaban | Daftar bukti, kelengkapan, dan pengingat |
| Hasil | Jumlah peserta per tahapan dan persentasenya |
| Kinerja | Indikator PK, target, realisasi, dan capaian |
| Data dasar | Pegawai, mitra, tema pelatihan, tahun anggaran, akademi, dan daftar bukti standar |
| Akun | Masuk dengan NIP, ganti kata sandi, dan riwayat perubahan data |

### Gambaran arsitektur

SIMAPEL adalah aplikasi web yang dibuka lewat peramban di komputer maupun ponsel. Aplikasi dibangun dengan Laravel dan basis data MySQL, serta dijalankan dengan Docker. Aturan bisnis dipisahkan dari tampilan dan basis data agar perubahan pada satu bagian tidak mengganggu bagian lain.

<!-- gambar: Gambaran Arsitektur SIMAPEL -->

```mermaid
flowchart TD
    U["Pengguna<br/>Super Admin dan Pegawai"] --> W["Aplikasi web SIMAPEL"]
    U -. "membuka tautan" .-> L["Penyimpanan dokumen<br/>dan Digitalent"]
    W --> R["Aturan bisnis"]
    R --> D[("Basis data")]
```

SIMAPEL hanya menyimpan tautan dokumen. Berkasnya tetap berada di tempat penyimpanan yang digunakan balai, dan SIMAPEL tidak bertukar data dengan Digitalent.

### Hubungan data

<!-- gambar: Hubungan Data Utama -->

```mermaid
flowchart TD
    T["Tahun anggaran"] -->|"memiliki"| A["Akademi"]
    T -->|"menaungi"| P["Pelaksanaan"]
    T -->|"memiliki"| K["Indikator PK"]
    P -->|"berisi"| L["Pelatihan"]
    A -->|"dipakai"| L
    P -->|"melibatkan"| M["Mitra dan SPF"]
    P -->|"melibatkan"| N["Panitia"]
    L -->|"memiliki"| B["Bukti pertanggungjawaban"]
    L -->|"memiliki"| H["Hasil peserta"]
```

### Keamanan dan pelindungan data

Pengamanan yang tersedia di aplikasi:

- setiap pengguna masuk dengan akun sendiri dan wajib mengganti kata sandi awal;
- hak akses diperiksa oleh sistem pada setiap tindakan, bukan hanya dengan menyembunyikan menu;
- perubahan data tercatat beserta pelaku dan waktunya; dan
- NIP ditampilkan tersamar.

SIMAPEL hanya mencatat jumlah peserta. Nama dan identitas peserta tetap berada di *spreadsheet* daftar peserta yang aksesnya diatur balai. SIMAPEL menyimpan data pegawai, nama pengajar, dan institusinya untuk keperluan penugasan.

Penguatan keamanan dan penelaahan pelindungan data pribadi masih berlanjut. Keduanya perlu diselesaikan bersama unit yang berwenang sebelum data asli dimasukkan. Laporan ini bukan pernyataan kepatuhan.

## Hasil Pengembangan

### Tampilan aplikasi

Seluruh nama dan jadwal pada gambar di bagian ini adalah data contoh.

Dasbor menampilkan hal yang perlu ditindaklanjuti, pelaksanaan minggu ini, pendaftaran yang berlangsung, dan capaian PK.

<!-- gambar: Dasbor Super Admin | lebar=88 -->

![Dasbor Super Admin dengan daftar Perlu tindakan](../panduan/gambar/dasbor.png)

Kalender memperlihatkan masa pendaftaran dan tanggal pelatihan pada tampilan minggu, bulan, atau daftar.

<!-- gambar: Kalender Pelaksanaan | lebar=88 -->

![Kalender pelaksanaan pada tampilan bulan](../panduan/gambar/kalender.png)

Halaman pertanggungjawaban menyebutkan bukti yang sudah ada dan yang masih kurang untuk setiap pelatihan.

<!-- gambar: Kelengkapan Bukti Pertanggungjawaban | lebar=88 -->

![Daftar bukti dengan kelengkapan 6 dari 8](../panduan/gambar/pertanggungjawaban.png)

Formulir hasil peserta menghitung persentase saat jumlahnya diisi.

<!-- gambar: Pengisian Hasil Peserta | lebar=88 -->

![Formulir hasil peserta dengan persentase lulus 92,9 persen](../panduan/gambar/isi-hasil.png)

Tampilan menyesuaikan layar ponsel sehingga pemantauan dapat dilakukan di luar kantor sesuai akses jaringan balai.

<!-- gambar: Dasbor pada Ponsel | lebar=34 -->

![Dasbor pada layar ponsel](../panduan/gambar/ponsel-dasbor.png)

### Hasil pengujian

Pengujian dilakukan pada 27 Desember 2026 dengan data sintetis.

<!-- tabel: Ringkasan Hasil Pengujian -->

| Pengujian | Hasil |
|---|---|
| Tes otomatis untuk aturan bisnis dan halaman | 416 tes lulus |
| Uji tampilan otomatis | 107 uji lulus |
| Alur lengkap dari basis data kosong sampai capaian PK | Lulus |
| Waktu server memproses dasbor dengan 151 pelatihan | Paling lama 0,20 detik |
| Waktu server memproses dasbor dengan 904 pelatihan | Paling lama 0,86 detik |

Waktu pada tabel diukur di komputer pengembangan dan belum termasuk waktu jaringan. Hasil di server balai dapat berbeda.

### Status pengembangan

Seluruh fitur dalam ruang lingkup demo sudah tersedia dan telah dicoba secara manual oleh pemilik proyek. Aplikasi belum dipasang di server balai dan belum memakai data asli.

## Penutup

### Kesimpulan

SIMAPEL telah mencakup alur pelatihan dari rencana, persiapan, dan pendaftaran sampai pertanggungjawaban, hasil peserta, dan capaian PK. Alur tersebut sudah diuji dari basis data kosong dengan data sintetis.

### Tindak lanjut

Sebelum SIMAPEL dipakai secara resmi, diperlukan:

1. penetapan indikator dan target PK 2026;
2. penetapan server, akses intranet dan VPN balai, serta pencadangan data;
3. pembagian peran pengguna yang lebih rinci;
4. penyelesaian penguatan keamanan dan penelaahan pelindungan data pribadi; dan
5. uji penerimaan oleh pengguna.
