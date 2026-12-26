# Use case SIMAPEL

Dokumen ini memuat use case yang tersedia sampai tahap 7 [rencana demo](../rencana-demo.md). Use case versi 0.1.0 dapat dibuka melalui tag `v0.1.0`.

## Aktor

| Aktor | Siapa | Sumber peran |
|---|---|---|
| Pegawai | Setiap pegawai aktif yang login | Peran global `pegawai` |
| Super Admin | Pengelola sistem | Peran global `super_admin` |
| Operator server | Petugas teknis yang menjalankan perintah CLI | Akses server, bukan akun aplikasi |
| Penjadwal | Tugas harian di server | Tanpa akun |

```mermaid
flowchart LR
    P["Pegawai"]
    SA["Super Admin"]
    OP["Operator server"]
    PJ["Penjadwal"]
    subgraph SIM["SIMAPEL"]
        UC01(["UC-01 Masuk / keluar"])
        UC02(["UC-02 Ganti kata sandi"])
        UC03(["UC-03 Kelola pegawai"])
        UC04(["UC-04 Impor pegawai CSV"])
        UC05(["UC-05 Kelola mitra"])
        UC06(["UC-06 Lihat dasbor dan mitra"])
        UC07(["UC-07 Buat akun lewat CLI"])
        UC08(["UC-08 Kelola tahun anggaran dan akademi"])
        UC09(["UC-09 Siapkan tahun anggaran berikutnya"])
        UC10(["UC-10 Susun dan ajukan pelaksanaan"])
        UC11(["UC-11 Tetapkan atau kembalikan rencana"])
        UC12(["UC-12 Batalkan atau pulihkan pelatihan"])
        UC13(["UC-13 Lihat pelatihan"])
        UC14(["UC-14 Baca log audit"])
        UC15(["UC-15 Perbarui SPF"])
        UC16(["UC-16 Lihat kepanitiaan pegawai"])
        UC17(["UC-17 Lengkapi bukti"])
        UC18(["UC-18 Kelola daftar bukti standar"])
        UC19(["UC-19 Buka daftar peserta"])
        UC20(["UC-20 Hapus draf pelaksanaan"])
        UC21(["UC-21 Isi hasil peserta"])
        UC22(["UC-22 Lihat hasil peserta dan capaian PK"])
        UC23(["UC-23 Kelola indikator PK"])
        UC24(["UC-24 Lihat kalender pelaksanaan"])
        UC25(["UC-25 Tindak lanjuti daftar Perlu tindakan"])
        UC26(["UC-26 Kelola tema pelatihan"])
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
    P --- UC13
    SA --- UC08
    SA --- UC10
    SA --- UC11
    SA --- UC12
    SA --- UC13
    SA --- UC14
    SA --- UC15
    SA --- UC16
    SA --- UC17
    SA --- UC18
    SA --- UC19
    SA --- UC20
    SA --- UC21
    SA --- UC22
    SA --- UC23
    SA --- UC24
    SA --- UC25
    SA --- UC26
    P --- UC22
    P --- UC24
    P --- UC19
    PJ --- UC09
```

## Katalog use case

| ID | Use case | Aktor | Alur utama | Aturan dan hasil |
|---|---|---|---|---|
| UC-01 | Masuk / keluar | Semua | Isi NIP dan kata sandi | Pesan gagal seragam; maksimal 5 percobaan per 5 menit per NIP dan IP, serta 20 per menit per IP; akun nonaktif ditolak; dicatat di audit |
| UC-02 | Ganti kata sandi | Semua | Isi kata sandi lama dan baru | Minimal 12 karakter dengan huruf besar, huruf kecil, angka, dan simbol; sesi lain diakhiri; wajib saat login pertama |
| UC-03 | Kelola pegawai | Super Admin | Tambah, ubah, aktifkan, nonaktifkan, reset kata sandi | NIP 18 digit unik; nonaktif mengakhiri sesi; minimal satu Super Admin aktif |
| UC-04 | Impor pegawai CSV | Super Admin | Unggah CSV | Semua baris disimpan atau tidak sama sekali; maksimal 2 MB dan 1.000 baris; berkas tidak disimpan |
| UC-05 | Kelola mitra | Super Admin | Tambah atau ubah nama dan wilayah kerja | Nama dinormalisasi; duplikat ditolak; perubahan dicatat di audit |
| UC-06 | Lihat dasbor dan mitra | Semua | Buka menu Dasbor atau Mitra dan lokasi | Memuat jadwal, pendaftaran, pelatihan berjalan beserta kelengkapannya, capaian PK, dan rekap; Super Admin juga melihat tindakan dan langkah persiapan data dasar |
| UC-07 | Buat akun lewat CLI | Operator server | `php artisan simapel:user:create` | Tidak ada kredensial bawaan; dicatat di audit dengan kanal `cli` |
| UC-08 | Kelola tahun anggaran dan akademi | Super Admin | Tambah dan aktifkan tahun; tambah, ubah, nonaktifkan, atau hapus akademi | Satu data per tahun; singkatan akademi unik dalam satu tahun; akademi yang sudah dipakai pelatihan atau indikator PK tidak dapat dihapus |
| UC-09 | Siapkan tahun anggaran berikutnya | Penjadwal | `simapel:fiscal-year:prepare` setiap hari pukul 00.10 WIB | Mulai 15 Desember membuat tahun berikutnya berstatus Persiapan; menyalin akademi aktif beserta kriteria *onboarding*-nya; aman diulang |
| UC-10 | Susun dan ajukan pelaksanaan | Super Admin | Isi waktu, lokasi, mitra, pelatihan beserta pendaftaran dan pengajarnya, petugas, dan logistik; simpan draf atau ajukan | Tahun anggaran mengikuti tanggal mulai; irisan di lokasi yang sama harus dipilih gabung atau pisah; tema, mitra, admin utama, dan panitia dipilih dari daftar; batch diusulkan per tema dan level; tanggal di luar periode dan lewat 15 Desember hanya diberi pemberitahuan |
| UC-11 | Tetapkan atau kembalikan rencana | Super Admin | Buka rencana yang diajukan, pilih Tetapkan atau Kembalikan | Pengembalian wajib disertai catatan, maksimal 1.000 karakter |
| UC-12 | Batalkan atau pulihkan pelatihan | Super Admin | Pilih pelatihan pada rencana yang sudah ditetapkan | Pelatihan tetap tersimpan dengan status Dibatalkan |
| UC-13 | Lihat pelatihan | Semua | Cari atau saring daftar, lalu buka rinciannya | Mengikuti tahun anggaran yang dipilih di topbar |
| UC-14 | Baca log audit | Super Admin | Buka dari menu akun, saring menurut tanggal dan aksi | Hanya baca |
| UC-15 | Perbarui SPF | Super Admin | Pilih mitra di halaman detail, isi pembuat, status, dan tautan surat | Boleh pada semua status rencana; perubahan dicatat di audit tanpa nama pembuat dan tautan |
| UC-16 | Lihat kepanitiaan pegawai | Super Admin | Buka pegawai dari daftar atau dari nama panitia | Mengikuti tahun anggaran yang dipilih; tanpa skor beban kerja |
| UC-17 | Lengkapi bukti | Super Admin | Pilih pelatihan di halaman detail, isi tautan dan tanggal dokumen, tambah bukti, atau tandai tidak berlaku | Bukti standar tidak dapat dihapus; alasan wajib untuk tidak berlaku; urutan BA, SK, ST hanya diberi pemberitahuan |
| UC-18 | Kelola daftar bukti standar | Super Admin | Buka dari menu akun, tambah atau ubah bukti beserta sifatnya per mode | Hanya berlaku untuk pelaksanaan dan pelatihan baru; nama unik |
| UC-19 | Buka daftar peserta | Super Admin, admin utama pelatihan itu | Pilih "Buka daftar peserta" di halaman detail | Pengguna lain ditolak; setiap pembukaan dicatat di audit tanpa tautannya |
| UC-20 | Hapus draf pelaksanaan | Super Admin | Pilih "Hapus draf" dan konfirmasi | Hanya status Draf; pelatihan, SPF, dan bukti di dalamnya ikut terhapus |
| UC-21 | Isi hasil peserta | Super Admin | Pilih pelatihan yang sudah selesai, isi jumlah L dan P atau total saja per tahapan, serta sertifikasi bila ada | Boleh diisi bertahap; jumlah tidak boleh melebihi tahapan sebelumnya; persentase dihitung; perubahan dicatat di audit |
| UC-22 | Lihat hasil peserta dan capaian PK | Semua | Buka menu Hasil peserta atau Target PK, saring bila perlu | Mengikuti tahun anggaran yang dipilih; hanya jumlah, tanpa nama peserta |
| UC-23 | Kelola indikator PK | Super Admin | Tambah, ubah, atau hapus indikator beserta target, realisasi, dan tanggal datanya | Nama unik per tahun dan akademi; realisasi diisi manual; tanggal data wajib bila realisasi diisi |
| UC-24 | Lihat kalender pelaksanaan | Semua | Pilih tampilan minggu, bulan, atau daftar, geser periode, lalu pilih pelatihan untuk ringkasannya | Mengikuti tahun anggaran yang dipilih; pelatihan yang dibatalkan tidak tampil |
| UC-25 | Tindak lanjuti daftar Perlu tindakan | Super Admin | Buka lonceng atau dasbor, lalu pilih tindakan | Membuka isian terkait; tindakan hilang setelah datanya lengkap, bukan setelah dibaca |
| UC-26 | Kelola tema pelatihan | Super Admin | Buka menu Tema pelatihan, tambah, ubah nama, aktifkan, atau nonaktifkan | Nama setara ditolak; perubahan nama berlaku untuk semua pelatihan yang memakainya; tidak ada penghapusan; dicatat di audit |
