# Panduan Pengguna SIMAPEL

Panduan ini menjelaskan cara memakai SIMAPEL, dari masuk pertama kali sampai mengisi capaian Perjanjian Kinerja (PK). Semua nama, NIP, dan jadwal pada gambar adalah data contoh.

## Mengenal SIMAPEL

SIMAPEL mencatat rencana, jadwal, surat, bukti, dan hasil pelatihan BLSDM Komdigi Yogyakarta. Pendaftaran peserta tetap dilakukan di Digitalent. SIMAPEL hanya menyimpan jumlah peserta, bukan nama atau identitasnya.

### Dua Jenis Akun

<!-- tabel: Yang Dapat Dilakukan Setiap Akun -->

| Kegiatan | Super Admin | Pegawai |
|---|---|---|
| Melihat dasbor, kalender, pelatihan, hasil peserta, dan target PK | Ya | Ya |
| Melihat daftar mitra | Ya | Ya |
| Menambah dan mengubah data | Ya | Tidak |
| Melihat lonceng Perlu tindakan | Ya | Tidak |
| Membuka tautan bukti dan daftar peserta | Ya | Hanya bila menjadi admin utama pelatihan itu |
| Mengelola pegawai, tema, dan tahun anggaran | Ya | Tidak |

Pegawai cukup membaca bagian Masuk dan Keamanan Akun, Memantau Pelatihan, dan Pertanyaan yang Sering Muncul. Bagian lainnya ditujukan bagi Super Admin.

### Istilah yang Dipakai

<!-- tabel: Istilah di SIMAPEL -->

| Istilah | Arti |
|---|---|
| Pelaksanaan | Satu periode kegiatan di satu lokasi. Isinya satu pelatihan atau lebih |
| Pelatihan | Satu akademi, tema, dan level dengan tanggalnya sendiri |
| Tahun anggaran (TA) | Tahun yang menaungi akademi dan pelaksanaan |
| Mitra | Organisasi yang bekerja sama dan menerima SPF |
| SPF | Surat Permohonan Fasilitasi |
| Bukti | Dokumen pertanggungjawaban, misalnya ST Panitia. Yang dicatat adalah tautannya |
| Kelengkapan | Jumlah bukti yang sudah ada dibanding yang diperlukan, misalnya "6 dari 8 lengkap" |
| Batch | Nomor urut pelatihan dengan tema dan level yang sama dalam satu tahun anggaran |

### Bagian Layar

- **Menu kiri** berisi Dasbor, Kalender pelaksanaan, Pelatihan, Hasil peserta, Target PK, Mitra dan lokasi, serta Tema pelatihan dan Pegawai untuk Super Admin.
- **Pilihan TA** di kanan atas menentukan tahun anggaran yang ditampilkan di semua halaman.
- **Lonceng** menampilkan jumlah hal yang perlu ditindaklanjuti.
- **Nama Anda** di kanan atas membuka menu akun: Keamanan akun dan Keluar. Bagi Super Admin, menu ini juga memuat Tahun anggaran dan akademi, Daftar bukti standar, dan Log audit.

Pada ponsel, menu kiri dibuka dengan tombol bergaris tiga di kiri atas.

<!-- gambar: Tampilan Dasbor di Ponsel | lebar=40 -->
![Dasbor pada layar ponsel dengan tombol menu, pilihan TA, dan lonceng](gambar/ponsel-dasbor.png)

## Masuk dan Keamanan Akun

### Masuk

1. Buka alamat SIMAPEL yang diberikan pengelola sistem.
2. Isi **NIP** sebanyak 18 angka, tanpa spasi.
3. Isi **Kata sandi**. Tekan ikon mata untuk memeriksa ketikan Anda.
4. Pilih **Masuk**.

<!-- gambar: Halaman Masuk -->
![Halaman masuk dengan isian NIP dan kata sandi](gambar/masuk.png)

Setelah lima kali salah, tunggu lima menit sebelum mencoba lagi. Bila lupa kata sandi, minta Super Admin menetapkan kata sandi sementara.

### Mengganti Kata Sandi

Saat pertama kali masuk, Anda diminta mengganti kata sandi awal. Halaman lain baru dapat dibuka setelah kata sandi diganti.

1. Isi kata sandi saat ini.
2. Isi kata sandi baru dua kali. Panjangnya minimal 12 karakter dan memuat huruf besar, huruf kecil, angka, serta simbol.
3. Pilih **Simpan kata sandi baru**.

<!-- gambar: Mengganti Kata Sandi Awal -->
![Halaman ganti kata sandi awal](gambar/ganti-kata-sandi.png)

Setelah itu, kata sandi dapat diganti kapan saja lewat menu akun, **Keamanan akun**. Sesi di perangkat lain akan berakhir.

### Keluar

Pilih nama Anda di kanan atas, lalu **Keluar**. Selalu keluar bila memakai komputer bersama. SIMAPEL juga mengakhiri sesi setelah 60 menit tanpa kegiatan.

## Menyiapkan Data Dasar

Saat SIMAPEL masih kosong, dasbor Super Admin menampilkan lima langkah persiapan. Kerjakan berurutan dengan memilih setiap langkah.

<!-- gambar: Langkah Persiapan di Dasbor -->
![Dasbor kosong dengan lima langkah persiapan](gambar/langkah-persiapan.png)

### Tahun Anggaran dan Akademi

1. Buka menu akun, lalu **Tahun anggaran dan akademi**.
2. Pilih **Tambah tahun anggaran**, isi tahunnya, lalu **Simpan tahun anggaran**. Akademi dari tahun lain dapat disalin lewat pilihan **Salin akademi dari**.
3. Pilih **Tambah akademi**. Isi singkatannya, misalnya DTA. Nama lengkap dan kriteria onboarding boleh dikosongkan.
4. Setelah akademinya benar, pilih **Aktifkan TA**. Rencana pelaksanaan baru dapat diajukan setelah tahun anggarannya aktif.

<!-- gambar: Menambah Akademi -->
![Panel tambah akademi dengan isian singkatan, nama lengkap, dan kriteria onboarding](gambar/tambah-akademi.png)

<!-- gambar: Tahun Anggaran yang Sudah Aktif -->
![Halaman tahun anggaran dan akademi dengan TA 2026 aktif](gambar/tahun-anggaran.png)

Mulai 15 Desember, SIMAPEL membuat tahun anggaran berikutnya secara otomatis dan menyalin akademinya. Periksa akademinya, lalu aktifkan.

### Tema Pelatihan

Tema dipilih dari daftar saat menyusun pelatihan, sehingga penulisannya seragam. Buka menu **Tema pelatihan**, pilih **Tambah tema**, isi namanya, lalu simpan. Tema yang tidak dipakai lagi cukup dinonaktifkan.

<!-- gambar: Daftar Tema Pelatihan -->
![Halaman tema pelatihan berisi dua tema contoh](gambar/tema.png)

### Mitra

1. Buka menu **Mitra dan lokasi**, lalu pilih **Tambah mitra**.
2. Isi nama dinas, sekolah, atau kampus.
3. Pilih wilayahnya: DIY, Jawa Tengah, atau Bali.
4. Pilih **Simpan mitra**.

<!-- gambar: Menambah Mitra -->
![Panel tambah mitra](gambar/tambah-mitra.png)

Isi nama organisasinya saja. Jangan menulis nama atau nomor telepon perorangan.

### Pegawai

1. Buka menu **Pegawai**, lalu pilih **Tambah pegawai**.
2. Isi nama, NIP, dan jabatan. Pilih perannya: Pegawai atau Super Admin.
3. Isi kata sandi awal, lalu sampaikan langsung kepada pegawai tersebut.
4. Pilih **Tambah pegawai**.

<!-- gambar: Menambah Pegawai -->
![Halaman tambah pegawai](gambar/tambah-pegawai.png)

Untuk banyak pegawai sekaligus, pilih **Impor CSV** dan ikuti petunjuk formatnya di halaman itu. Pegawai hasil impor baru dapat masuk setelah kata sandi sementaranya ditetapkan di halaman ubah pegawai.

Pada daftar, NIP ditampilkan sebagian untuk melindungi data pegawai. Pegawai yang pindah atau pensiun cukup dinonaktifkan. Riwayat penugasannya tetap tersimpan.

<!-- gambar: Daftar Pegawai -->
![Daftar pegawai dengan NIP yang disamarkan](gambar/pegawai.png)

### Daftar Bukti Standar

Daftar ini menentukan bukti yang otomatis muncul di setiap pelaksanaan baru, misalnya ST Panitia dan Laporan. Buka menu akun, lalu **Daftar bukti standar**, untuk menambah atau mengubahnya. Perubahan hanya berlaku untuk pelaksanaan dan pelatihan yang dibuat sesudahnya.

## Menyusun Pelaksanaan

Pilih **Tambah pelaksanaan** di halaman Pelatihan atau Kalender pelaksanaan. Formulirnya terdiri atas tiga bagian. Isian bertanda "opsional" boleh dikosongkan.

### Waktu dan Lokasi

1. Pilih mode: Luring, Daring, atau Mandiri.
2. Pilih wilayah, lalu isi lokasinya.
3. Isi tanggal mulai dan selesai periode, atau pilih langsung pada kalender. Angka pada tanggal menunjukkan jumlah pelaksanaan yang sudah terjadwal.
4. Cari mitra dengan mengetik sedikitnya dua huruf, lalu centang namanya. Mitra boleh lebih dari satu.

<!-- gambar: Mengisi Waktu dan Lokasi -->
![Bagian waktu dan lokasi pada formulir pelaksanaan](gambar/pelaksanaan-waktu.png)

Bila ada pelaksanaan lain di lokasi dan tanggal yang sama, SIMAPEL memberi tahu Anda. Anda boleh melanjutkan. Bila mitra dan panitianya sama, centang **Tambahkan pelatihan ke pelaksanaan ini** agar pelatihannya tercatat di pelaksanaan yang sudah ada.

<!-- gambar: Pemberitahuan Pelaksanaan Lain di Lokasi yang Sama -->
![Pemberitahuan satu pelaksanaan lain di lokasi dan tanggal yang sama](gambar/irisan.png)

### Pelatihan

1. Pilih akademi, tema, dan level. Batch terisi otomatis dan dapat diubah.
2. Isi tanggal mulai dan selesai pelaksanaan pelatihan.
3. Isi tanggal buka, tanggal tutup, dan tautan pendaftaran. Bila pendaftarannya lebih dari satu gelombang, tambahkan gelombang berikutnya.
4. Pilih admin utama Digitalent dan isi nama pengajar bila sudah ada.
5. Untuk pelatihan lain di periode dan lokasi yang sama, pilih **Tambah pelatihan**.

<!-- gambar: Mengisi Pelatihan -->
![Bagian pelatihan pada formulir pelaksanaan](gambar/pelaksanaan-pelatihan.png)

### Petugas dan Logistik

Cari dan centang pegawai yang menjadi panitia balai. Untuk pelatihan luring, tempat, katering, dan penginapan juga dapat dicatat.

<!-- gambar: Mengisi Petugas dan Logistik -->
![Bagian petugas dan logistik pada formulir pelaksanaan](gambar/pelaksanaan-petugas.png)

### Mengajukan dan Menetapkan Rencana

- **Simpan draf** menyimpan isian yang belum selesai. Draf dapat diubah atau dihapus.
- **Ajukan rencana** mengirim rencana untuk ditetapkan. Wilayah dan semua tanggal harus sudah diisi.

Setelah diajukan, buka halaman pelaksanaannya. Pilih **Tetapkan rencana** bila sudah benar, atau **Kembalikan** dengan catatan perbaikan. Rencana yang sedang diajukan tidak dapat diubah.

<!-- gambar: Rencana yang Sudah Diajukan -->
![Halaman pelaksanaan dengan tombol Kembalikan dan Tetapkan rencana](gambar/rencana-diajukan.png)

Pelatihan yang batal dilaksanakan setelah rencananya ditetapkan tidak perlu dihapus. Pilih **Batalkan pelatihan** pada informasi pelatihan. Pembatalan dapat dipulihkan.

## Melengkapi Surat dan Bukti

Buka pelatihan dari menu Pelatihan atau dari dasbor. Bagian **Pertanggungjawaban** menampilkan kelengkapan dan nama bukti yang belum ada.

<!-- gambar: Daftar Pertanggungjawaban -->
![Daftar bukti dengan kelengkapan 6 dari 8](gambar/pertanggungjawaban.png)

### SPF

Pilih **Perbarui SPF**, lalu pilih pembuat dan statusnya. SPF dihitung lengkap bila statusnya Terkirim. Bila surat tidak dibutuhkan, pilih **Tidak diperlukan** agar tidak ditagih.

<!-- gambar: Memperbarui SPF -->
![Panel perbarui SPF dengan status Tidak diperlukan](gambar/perbarui-spf.png)

### Bukti Lain

1. Simpan berkasnya di tempat penyimpanan dokumen yang biasa dipakai, lalu salin tautannya.
2. Pilih **Isi tautan** pada bukti yang sesuai.
3. Tempel tautannya. Tautan harus diawali `https://`.
4. Pilih **Simpan bukti**.

<!-- gambar: Mengisi Tautan Bukti -->
![Panel ubah bukti dengan isian tautan dan tanggal dokumen](gambar/isi-bukti.png)

SIMAPEL tidak menyimpan berkasnya dan tidak mengatur siapa yang boleh membukanya. BA, SK, dan ST dapat memuat nama atau NIP. Batasi akses berkasnya hanya untuk petugas terkait.

Bila suatu bukti tidak dibutuhkan, misalnya penginapan untuk peserta yang tidak menginap, buka menu titik tiga dan pilih **Tandai tidak berlaku**. Isi alasannya. Bukti itu tidak lagi dihitung.

Bukti di luar daftar standar ditambahkan lewat **Tambah bukti**.

### Daftar Peserta

Tautan daftar peserta hanya dapat dibuka Super Admin dan admin utama pelatihan itu. Setiap pembukaan tercatat di log audit.

## Mengisi Hasil Peserta

Hasil diisi setelah pelatihan selesai.

1. Buka menu **Hasil peserta**. Tab **Perlu diisi** memuat pelatihan yang jumlahnya belum lengkap.
2. Pilih **Isi hasil**.
3. Isi jumlah laki-laki (L) dan perempuan (P) pada setiap tahapan. Bila rinciannya tidak ada, centang **Rincian L dan P tidak tersedia, isi total saja**.
4. Pilih **Simpan hasil**. Isian boleh dilengkapi bertahap.

<!-- gambar: Pelatihan yang Hasilnya Perlu Diisi -->
![Halaman hasil peserta pada tab Perlu diisi](gambar/hasil-peserta.png)

<!-- gambar: Mengisi Jumlah Peserta -->
![Formulir hasil peserta dengan persentase lulus 92,9 persen](gambar/isi-hasil.png)

Jumlah pada satu tahapan tidak boleh melebihi tahapan sebelumnya. Kosongkan jumlah yang belum diketahui; jangan diisi 0. Persentase lulus dihitung otomatis dari jumlah lulus dibagi jumlah onboarding.

## Mencatat Target dan Capaian PK

1. Buka menu **Target PK**, lalu pilih **Tambah indikator**.
2. Salin nama indikator dari dokumen PK.
3. Pilih akademinya, atau biarkan Semua. Pilih satuannya: jumlah orang atau persentase.
4. Isi target. Bila sudah ada realisasi, isi juga realisasi dan **Tanggal data**, yaitu tanggal terakhir data itu dihitung.
5. Pilih **Simpan indikator**.

<!-- gambar: Menambah Indikator PK -->
![Panel tambah indikator dengan capaian otomatis 26 persen](gambar/tambah-indikator.png)

Realisasi selalu diisi manual. Jumlah lulus yang tercatat di SIMAPEL ditampilkan di panel itu sebagai pembanding. Capaian dihitung otomatis dari realisasi dibagi target.

## Memantau Pelatihan

### Dasbor

Dasbor menampilkan keadaan tahun anggaran yang dipilih:

- **Perlu tindakan**, tiga hal teratas yang perlu ditindaklanjuti (hanya Super Admin);
- **Pelaksanaan minggu ini**, jadwal pendaftaran dan pelatihan;
- **Pendaftaran berlangsung** beserta sisa harinya;
- **Sedang berjalan** beserta kelengkapan buktinya;
- **Capaian PK**; dan
- **Pelatihan selesai**, rekap jumlah peserta dan kelulusan.

<!-- gambar: Dasbor Super Admin -->
![Dasbor Super Admin dengan daftar Perlu tindakan](gambar/dasbor.png)

<!-- gambar: Dasbor Pegawai -->
![Dasbor pegawai tanpa daftar Perlu tindakan](gambar/dasbor-pegawai.png)

Pilih nama pelatihan pada Sedang berjalan untuk melihat bukti yang belum ada.

<!-- gambar: Pelatihan yang Sedang Berjalan dan Capaian PK -->
![Bagian dasbor berisi pendaftaran, pelatihan berjalan, dan capaian PK](gambar/dasbor-berjalan.png)

### Lonceng Perlu Tindakan

Pilih lonceng untuk melihat semua tindakan. Tombol pada setiap baris langsung membuka isiannya. Tindakan hilang sendiri setelah datanya lengkap.

<!-- gambar: Panel Perlu Tindakan -->
![Panel Perlu tindakan yang dikelompokkan per jenis](gambar/perlu-tindakan.png)

<!-- tabel: Waktu Munculnya Pengingat -->

| Pengingat | Mulai tampil |
|---|---|
| BA, SK, ST Peserta, ST Panitia, dan silabus | Tiga hari kerja sebelum pelatihan |
| SPF | Setelah rencana ditetapkan |
| Bukti wajib lain | Sejak pelatihan dimulai |
| Hasil peserta | Setelah pelatihan selesai |
| Laporan | Setelah hasil peserta diisi |
| Bukti menjelang tutup buku | 1 Desember, untuk dilengkapi paling lambat 15 Desember |

Hari libur nasional belum diperhitungkan dalam hari kerja.

### Kalender Pelaksanaan

Pilih tampilan **Minggu**, **Bulan**, atau **Daftar**. Batang tipis menunjukkan masa pendaftaran, dan batang tebal menunjukkan pelatihan. Pilih batangnya untuk melihat ringkasan pelatihan.

<!-- gambar: Kalender Tampilan Bulan -->
![Kalender pelaksanaan pada tampilan bulan](gambar/kalender.png)

Gunakan **Sebelumnya** dan **Berikutnya** untuk bergeser, atau **Pilih tanggal** untuk melompat ke tanggal tertentu.

<!-- gambar: Melompat ke Tanggal Tertentu -->
![Kalender kecil yang terbuka dari tombol Pilih tanggal](gambar/pilih-tanggal.png)

### Mencari Pelatihan

Buka menu **Pelatihan**. Cari menurut tema, lokasi, atau mitra, atau saring menurut akademi, wilayah, mode, dan status, lalu pilih **Terapkan**.

<!-- gambar: Daftar Pelatihan -->
![Daftar pelatihan beserta status dan kelengkapannya](gambar/pelatihan.png)

<!-- tabel: Arti Status Pelatihan -->

| Status | Arti |
|---|---|
| Akan datang | Belum dimulai, dan pendaftarannya tidak sedang dibuka |
| Pendaftaran | Pendaftaran sedang dibuka |
| Berjalan | Hari ini termasuk tanggal pelaksanaan |
| Selesai | Tanggal pelaksanaan sudah lewat |
| Dibatalkan | Pelatihan dibatalkan |

Status berubah sendiri mengikuti tanggal.

## Mengelola Akun dan Memeriksa Riwayat

### Kata Sandi Pegawai yang Lupa

1. Buka menu **Pegawai**, pilih namanya, lalu **Ubah data pegawai**.
2. Pada bagian **Reset kata sandi**, isi kata sandi sementara dua kali.
3. Pilih **Tetapkan kata sandi sementara**, lalu sampaikan langsung kepada pegawai. Kata sandi itu wajib diganti saat masuk.

### Menonaktifkan Akun

Di halaman yang sama, pilih **Nonaktifkan akun**. Pegawai langsung keluar dan tidak dapat masuk lagi. Anda tidak dapat menonaktifkan akun Anda sendiri.

### Log Audit

Menu akun, **Log audit**, mencatat siapa mengubah apa dan kapan. Saring menurut tanggal atau aksi. Catatan ini tidak dapat diubah atau dihapus.

<!-- gambar: Log Audit -->
![Halaman log audit berisi riwayat perubahan](gambar/log-audit.png)

## Pertanyaan yang Sering Muncul

<!-- tabel: Kendala dan Cara Mengatasinya -->

| Kendala | Cara mengatasi |
|---|---|
| Data yang dicari tidak tampil | Periksa pilihan TA di kanan atas, lalu pilih **Hapus penyaring** |
| Tombol tambah atau ubah tidak ada | Akun Anda berperan Pegawai. Hubungi Super Admin bila perlu mengubah data |
| Rencana tidak dapat diajukan | Lengkapi wilayah dan semua tanggal, serta pastikan tahun anggarannya sudah aktif |
| Rencana tidak dapat diubah | Rencana sedang diajukan. Minta rencananya dikembalikan lebih dulu |
| Tema atau mitra tidak dapat dipilih | Tambahkan dulu ke daftarnya. Isian ini hanya menerima pilihan dari daftar |
| Mitra tidak dapat dilepas dari pelaksanaan | SPF-nya sudah dikerjakan |
| Tautan ditolak | Tautan harus diawali `https://` |
| Hasil peserta tidak dapat diisi | Pelatihannya belum selesai |
| Tahun atau akademi tidak dapat dihapus | Akademi yang sudah dipakai hanya dapat dinonaktifkan. Tahun anggaran tidak dapat dihapus |
| Tanggal tampil sebagai bulan/hari/tahun | Urutannya mengikuti bahasa peramban Anda. Ubah bahasa peramban ke Indonesia |
| Diminta masuk lagi | Sesi berakhir setelah 60 menit tanpa kegiatan atau setelah peramban ditutup |

Kendala lain disampaikan kepada Super Admin. Jangan mengirim kata sandi atau daftar peserta saat melapor.
