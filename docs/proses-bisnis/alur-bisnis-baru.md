# Alur Bisnis SIMAPEL yang Baru

- Status: **rancangan, menunggu tinjauan pemilik proyek**
- Tanggal: 25 Desember 2026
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
| Jadwal pelaksanaan berdasarkan tanggal dan lokasi | Honor pengajar (ditunda) |
| SPF, BAP, SK, dan ST | Data perorangan peserta (tetap di *spreadsheet* daftar peserta) |
| Katering dan penginapan untuk pelatihan luring | Penyimpanan berkas; bukti berupa tautan |
| Jumlah pendaftar, diterima, *onboarding*, dan lulus | *Assessment* dan penerbitan sertifikat (ADR 0007) |
| Target Perjanjian Kinerja (PK) dan capaiannya | Penggantian fungsi Digitalent pusat |

## 2. Keputusan yang Berlaku

**Tabel 2** Keputusan Pemilik Proyek, 25 Desember 2026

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
    W["Kuota per wilayah"]
    A["BAP, SK, ST"]
    H["Hasil peserta: jumlah L dan P"]
    P --> SPF
    P --> LOG
    P --> TIM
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
| 8–12 Juni 2026, belajar mandiri | Satu tema GTA: DIY 500, Jateng 500, dan lima kabupaten/kota masing-masing 50 | Kuota dan SPF dicatat per wilayah |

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
| 4. Pendaftaran | Tautan, gelombang, kuota per wilayah, jumlah pendaftar | KeDaS 5, GTA 5–6, TalDig 4–5 |
| 5. Penetapan peserta | Jumlah diterima, BAP, SK | KeDaS 6–7, GTA 7–8, TalDig 6–7 |
| 6. Pelaksanaan | Status berjalan dari tanggal, tautan daftar peserta | KeDaS 8–9, GTA 9–10, TalDig 8 |
| 7. Hasil | Jumlah *onboarding* dan lulus; jumlah sertifikasi dan kompeten bila ada | KeDaS 10, GTA 11–12, TalDig 9 |
| 8. Pertanggungjawaban | Kelengkapan bukti dan tautan laporan | KeDaS 11, GTA 13, TalDig 10 |
| 9. Rekap | Realisasi terhadap target PK | Kebutuhan pemilik proyek |

Beberapa pendaftaran TA 2026 di Politeknik Negeri Cilacap masih dibuka setelah tanggal pelaksanaan dimulai. Karena itu, SIMAPEL **mengizinkan** gelombang pendaftaran yang melewati tanggal mulai dan hanya menampilkan pemberitahuan (Usulan).

### 4.1 Memilih Tanggal

Alur pengisian tanggal (Usulan, berdasarkan B1 dan B2):

1. Pengguna mengisi lokasi, tanggal mulai, dan tanggal selesai.
2. SIMAPEL menampilkan pelaksanaan lain yang tanggalnya beririsan, dengan lokasi yang sama di urutan teratas.
3. Bila lokasinya sama, pengguna memilih **Gabung ke pelaksanaan ini** atau **Buat pelaksanaan terpisah**.
4. Periode pelaksanaan mengikuti tanggal paling awal dan paling akhir dari pelatihan di dalamnya.

Irisan tanggal bukan kesalahan dan tidak menghalangi penyimpanan. Dua periode dinyatakan beririsan bila sedikitnya satu hari sama, termasuk hari pertama dan hari terakhir.

### 4.2 Status

**Tabel 5** Status yang Digunakan

| Objek | Status | Cara berubah |
|---|---|---|
| Rencana | Draf → Diajukan → Ditetapkan; Dikembalikan | Diisi pengguna (Usulan) |
| Pelatihan | Akan datang → Pendaftaran → Berjalan → Selesai; Dibatalkan | Otomatis dari tanggal, kecuali Dibatalkan (Usulan) |
| SPF | Belum dibuat → Draft → Selesai → Terkirim | Diisi pengguna, sesuai pilihan pada berkas TA 2026 |
| Bukti | Belum ada, Ada, Tidak berlaku | Mengikuti isian (Usulan) |

Bila pendaftaran masih terbuka saat pelatihan sudah dimulai, statusnya **Berjalan** dengan keterangan "pendaftaran masih dibuka".

## 5. Hasil Peserta

**Tabel 6** Isian Hasil per Pelatihan

| Isian | Rincian | Aturan |
|---|---|---|
| Pendaftar | L, P | Total dihitung otomatis |
| Diterima | L, P | Tidak melebihi pendaftar |
| *Onboarding* | L, P | Tidak melebihi diterima; definisi TA 2026: minimal 90% modul |
| Lulus | L, P | Tidak melebihi *onboarding*; seluruh modul selesai |
| Peserta sertifikasi | Jumlah | Tampil bila pelatihan memiliki sertifikasi |
| Kompeten | Jumlah | Tidak melebihi peserta sertifikasi |

Ketentuan pengisian (Usulan):

- angka 0 dan "belum diisi" dibedakan, agar rekap tidak menganggap data kosong sebagai nol;
- persentase lulus tidak ditampilkan bila *onboarding* kosong atau 0; dan
- bila rincian L dan P tidak tersedia, pengguna dapat mengisi total saja. Sekitar 30 baris TA 2024 berbentuk seperti ini.

## 6. Pertanggungjawaban

Kelengkapan ditampilkan saat pengguna mengeklik pelatihan yang berjalan. Daftarnya menyesuaikan mode pelatihan.

**Tabel 7** Daftar Kelengkapan (Usulan)

| Bukti | Melekat pada | Luring | Daring atau mandiri | Bentuk |
|---|---|---|---|---|
| SPF | Pelaksanaan, per mitra | Wajib | Wajib | Status dan tautan |
| ST | Pelaksanaan | Wajib | Wajib | Tautan dan tanggal |
| Panitia balai | Pelaksanaan | Wajib | Wajib | Daftar pegawai |
| Panitia daerah (panda) | Pelaksanaan | Wajib | Tidak berlaku | Jumlah |
| Tempat | Pelaksanaan | Wajib | Tidak berlaku | Nama tempat |
| Katering | Pelaksanaan | Wajib | Tidak berlaku | Penyedia dan tautan bukti |
| Penginapan | Pelaksanaan | Wajib | Tidak berlaku | Penyedia dan tautan bukti |
| Silabus | Pelatihan | Wajib | Wajib | Tautan |
| BAP | Pelatihan | Wajib | Wajib | Tautan dan tanggal |
| SK peserta | Pelatihan | Wajib | Wajib | Tautan dan tanggal |
| Hasil peserta | Pelatihan | Wajib setelah selesai | Wajib setelah selesai | Jumlah |
| Laporan | Pelatihan | Wajib setelah selesai | Wajib setelah selesai | Tautan |

- Kelengkapan ditulis sebagai jumlah, misalnya "7 dari 10 lengkap", beserta nama bukti yang kurang.
- Bukti pada tingkat pelaksanaan cukup diisi sekali dan berlaku untuk semua pelatihan di dalamnya.
- Bukti wajib dapat ditandai **Tidak berlaku** dengan alasan, misalnya pelatihan luring satu hari tanpa penginapan.
- Tautan harus memakai `https`. SIMAPEL tidak memeriksa isi berkas, jadi "Ada" berarti tautannya terisi.

## 7. Target PK dan Capaian

Target diisi manual per tahun anggaran (B10). Satu tahun dapat memiliki beberapa indikator.

**Tabel 8** Isian Indikator PK (Usulan)

| Isian | Keterangan |
|---|---|
| Tahun anggaran | Misalnya 2026 |
| Nama indikator | Disalin dari dokumen PK |
| Akademi | Semua, DTA, KDD, atau GTA |
| Satuan | **Jumlah** (misalnya orang) atau **persentase** |
| Target | Angka sesuai satuan |
| Sumber realisasi | Manual, atau dihitung dari hasil peserta |
| Realisasi manual | Diisi bila sumbernya manual, beserta tanggal pembaruan |

**Tabel 9** Cara Menghitung

| Ukuran | Rumus |
|---|---|
| Capaian indikator jumlah | Realisasi ÷ target × 100% |
| Capaian indikator persentase | Persentase realisasi ÷ persentase target × 100% |
| Persentase lulus | Lulus ÷ *onboarding* × 100% |
| Persentase kompeten | Kompeten ÷ peserta sertifikasi × 100% |

Dasbor selalu menampilkan realisasi dan target aslinya di samping persentase, misalnya "realisasi 50 dari target 200 orang (25%)". Persentase gabungan dihitung dari jumlah seluruh peserta, bukan rata-rata persentase tiap pelatihan. Target tahunan per akademi belum tersedia, sehingga contoh angka di kalimat ini hanya ilustrasi.

## 8. Dasbor

Dasbor menjawab dua pertanyaan: pelatihan mana yang perlu ditindaklanjuti sekarang, dan sejauh mana target PK tercapai.

**Tabel 10** Isi Dasbor (Usulan)

| Bagian | Isi | Saat diklik |
|---|---|---|
| Perlu tindakan | SPF belum terkirim, pendaftaran segera ditutup, bukti kurang, hasil belum diisi | Membuka isian yang kurang |
| Pelaksanaan sesuai periode | Linimasa minggu atau bulan, dikelompokkan per lokasi; pelatihan yang beririsan tampil berdampingan | Membuka pelaksanaan |
| Sedang berjalan | Tema, akademi, tanggal, jumlah kelengkapan | Menampilkan daftar pertanggungjawaban |
| Capaian PK | Realisasi, target, dan persentase per indikator | Membuka daftar pelatihan pembentuk angka |
| Hasil peserta | Pendaftar, diterima, *onboarding*, lulus; rincian akademi, wilayah, dan L/P | Menyaring menurut rincian |

Penyaring: tahun anggaran, periode, akademi, wilayah, dan mode. Setiap angka menyebutkan cakupan datanya, misalnya "hasil terisi pada 1 dari 20 pelatihan". Pada berkas TA 2026 yang dibaca, baru satu pelatihan yang hasil pesertanya terisi.

## 9. Perlu Konfirmasi

**Tabel 11** Pertanyaan Terbuka

| Kode | Pertanyaan | Anggapan sementara |
|---|---|---|
| T1 | Apa definisi *onboarding* TA 2024? | Data TA 2024 tidak dibandingkan dengan TA 2026 |
| T2 | Apa saja indikator dan angka target PK 2026? | Diisi manual setelah tersedia |
| T3 | Apakah realisasi PK dihitung dari peserta lulus atau diisi manual? | Keduanya tersedia; bawaan manual |
| T4 | ST mana yang wajib: tim pelaksana (SOP KeDaS dan GTA), peserta (SOP TalDig), atau keduanya? | ST tim pelaksana |
| T5 | Berapa tenggat BAP, SK, dan ST untuk tiap akademi? | Tidak ada tenggat otomatis |
| T6 | Bukti katering dan penginapan apa yang diminta? | Satu tautan bukti per penyedia |
| T7 | Siapa yang menetapkan rencana dan siapa yang boleh mengisi tiap tahap di aplikasi? | Mengikuti lajur SOP; hak akses dirancang terpisah |
| T8 | Apakah jumlah kelas dan pengajar per kelas perlu dicatat? | Dicatat sebagai keterangan pelatihan |
| T9 | Apakah data TA 2024 dan TA 2026 perlu dipindahkan ke SIMAPEL? | Belum dipindahkan |

## 10. Pelindungan Data

- SIMAPEL hanya menyimpan jumlah peserta. Nama dan identitas peserta tetap di *spreadsheet* daftar peserta.
- Nama panitia, admin, dan pengajar adalah data pribadi. Data ini dibatasi pada keperluan penugasan dan dicatat di [kepatuhan-pdp.md](../kepatuhan-pdp.md) saat fiturnya dibuat.
- BAP, SK, dan ST dapat memuat nama atau NIP. Berkas yang ditautkan perlu dibatasi aksesnya di layanan penyimpanan, karena SIMAPEL tidak dapat mengatur izin berkas tersebut.
- Rancangan ini perlu ditinjau Pejabat Pelindungan Data Pribadi atau bagian hukum. Dokumen ini bukan pernyataan kepatuhan.
