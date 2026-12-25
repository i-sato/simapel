# Prompt Desain SIMAPEL untuk Stitch

- Status: **rancangan, menunggu tinjauan pemilik proyek**
- Tanggal: 25 Desember 2026
- Acuan: [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)

Dokumen ini berisi teks siap salin untuk Stitch, alat perancang antarmuka dari Google.

## Cara Memakai

1. Buat proyek baru di Stitch dengan mode web atau desktop.
2. Tempel **Prompt 0** bersama **Prompt 1** sebagai pesan pertama.
3. Kirim Prompt 2 sampai Prompt 6 satu per satu, agar hasil tiap layar mudah dikoreksi.
4. Kirim Prompt 7 untuk versi ponsel dan Prompt 8 untuk keadaan kosong, lalu pakai prompt perbaikan bila perlu.

Jangan menempelkan nama pegawai, NIP, daftar peserta, atau tautan dokumen asli ke Stitch, karena isinya diproses layanan di luar SIMAPEL.

Tema baru memakai latar terang, warna utama biru `#104e98`, dan font Poppins, sesuai arahan pemilik proyek. Biru ini sama dengan warna topbar [lms.sdmdigital.id](https://lms.sdmdigital.id/), diperiksa pada 25 Desember 2026. Tema ini menggantikan tema gelap versi 0.1.0. Hal yang perlu diperhatikan saat dibangun:

- Seluruh pasangan warna teks di Prompt 0 sudah dihitung dan mencapai kontras minimal 4,5:1.
- Berkas font Poppins disimpan di server SIMAPEL, bukan dimuat dari layanan luar, agar kebijakan keamanan konten (CSP) tidak perlu dilonggarkan.
- Poppins lebih lebar daripada Arial. Tabel memakai ukuran 13px, dan kolom angka diperiksa keselarasannya.
- Aturan tema di `AGENTS.md` dan token di `public/css/simapel.css` diperbarui bersama ADR saat tema mulai dibangun.

Hasil Stitch menjadi acuan visual dan dibangun ulang dengan Blade dan CSS statis; kodenya tidak disalin langsung.

## Prompt 0: Dasar Desain

```text
Rancang aplikasi web internal bernama SIMAPEL untuk BLSDM Komdigi Yogyakarta, sebuah balai pelatihan digital pemerintah. Penggunanya pegawai yang mengatur jadwal pelatihan, surat, logistik, dan hasil peserta. Mereka memakainya di laptop kantor setiap hari, jadi utamakan keterbacaan dan kepadatan informasi yang rapi.

Pengguna yang masuk berperan Super Admin dan dapat mengubah semua data.

Seluruh teks antarmuka berbahasa Indonesia baku. Tulis label dengan huruf kapital hanya di awal kalimat.

Konsep utama:
- Pelaksanaan = satu periode di satu lokasi.
- Satu pelaksanaan berisi satu atau lebih pelatihan. Tanggalnya boleh beririsan dan itu normal, bukan galat.
- Akademi (DTA, KDD, GTA) hanya keterangan pada pelatihan.

Gaya visual:
- Tema terang. Latar halaman #f5f8fc, panel putih #ffffff, garis pemisah #d5deea, garis isian #7488a3.
- Teks utama #10233f, teks sekunder #4a5d78.
- Biru utama #104e98 untuk topbar, tombol utama, tautan, dan pilihan aktif. Saat disorot #0c3c76. Latar pilihan aktif #e4edf7. Jangan memakai biru untuk hiasan.
- Topbar berwarna biru solid #104e98 selebar layar, tanpa gradasi, dengan teks dan ikon putih. Garis fokus di topbar berwarna putih.
- Hijau (#166534 di atas #dcfce7) untuk lengkap, kuning (#854d0e di atas #fef3c7) untuk perlu perhatian, merah (#991b1b di atas #fee2e2) untuk terlambat atau galat. Status selalu disertai teks, tidak hanya warna.
- Font Poppins. Isi 14px berat 400, tabel 13px, label 13px berat 500, judul bagian 18px berat 600, judul halaman 26px berat 600. Jarak baris isi 1,6. Angka dalam tabel rata kanan.
- Radius 8px untuk tombol dan isian, 12px untuk panel. Permukaan datar dengan garis tipis; bayangan hanya untuk panel samping dan dialog.

Navigasi kiri, dikelompokkan:
- Kerja harian: Dasbor, Kalender pelaksanaan, Pelatihan
- Capaian: Hasil peserta, Target PK
- Data: Mitra dan lokasi, Pegawai
Latar navigasi putih dengan garis pemisah di kanan. Item aktif ditandai dengan latar biru muda, teks biru, dan huruf lebih tebal. Topbar biru memuat nama SIMAPEL di kiri, lalu pemilih tahun anggaran (TA 2026) dan menu akun di kanan. Judul halaman berada di area isi, di bawah topbar.

Hindari: gradasi ungu atau biru, efek kaca, cahaya neon, emoji, ilustrasi hias, foto orang, garis warna di sisi kiri kartu, deretan empat kartu statistik yang seragam, persentase naik-turun tanpa pembanding, dan nama orang karangan.

Aksesibilitas: kontras teks minimal 4,5:1, fokus papan ketik terlihat jelas, target klik minimal 44px, setiap isian punya label tetap.

Bila angka tidak saya berikan, tulis "0" atau "Belum diisi". Beri penanda kecil "Data contoh" pada layar.
```

## Prompt 1: Dasbor

```text
Buat layar Dasbor SIMAPEL. Layar ini menjawab dua pertanyaan: pelatihan mana yang perlu ditindaklanjuti sekarang, dan sejauh mana target Perjanjian Kinerja (PK) tercapai.

Baris penyaring: periode, akademi, wilayah (DIY, Jawa Tengah, Bali), mode (luring, daring, mandiri).

Susunan dari atas, dua kolom dengan kolom kiri lebih lebar:

1. Kiri atas, bagian terbesar: "Pelaksanaan minggu ini". Linimasa Senin sampai Minggu, baris dikelompokkan per lokasi. Contoh: lokasi "Kab. Jepara, 4–8 Mei 2026" berisi tiga batang: "GTA · VD" 4–7 Mei, "KDD · PDAI" 4 Mei, "KDD · Affiliate marketing" 4 Mei. Batang yang beririsan bersusun rapi di lokasi yang sama. Ada tombol sebelumnya, berikutnya, dan pilihan Minggu atau Bulan.

2. Kanan atas: "Perlu tindakan". Daftar pendek berisi masalah, nama pelatihan, dan satu aksi. Contoh: "SPF belum terkirim" dengan aksi "Perbarui SPF"; "BA Peserta belum ada" dengan aksi "Isi tautan"; "Hasil peserta belum diisi" dengan aksi "Isi hasil".

3. Kiri bawah: "Sedang berjalan". Tabel dengan kolom Kelengkapan, Pelatihan, Lokasi, Tanggal. Kolom kelengkapan berisi teks seperti "5 dari 8 lengkap" dan batang kecil. Saat baris diklik, panel samping terbuka berisi daftar pertanggungjawaban. Tampilkan satu baris dalam keadaan terpilih dan panelnya terbuka.

4. Kanan bawah: "Capaian PK 2026". Satu baris per indikator dengan nama, realisasi, target, satuan, dan batang capaian. Sebagian indikator bersatuan orang, sebagian bersatuan persen. Tampilkan keadaan kosong: "Target PK 2026 belum diisi" dengan tombol "Isi target PK".

5. Paling bawah, selebar halaman: "Hasil peserta" sebagai empat tahap berurutan: pendaftar, diterima, onboarding, lulus. Sertakan jumlah L dan P serta catatan "Hasil terisi pada 1 dari 20 pelatihan".
```

## Prompt 2: Kalender Pelaksanaan

```text
Buat layar Kalender pelaksanaan SIMAPEL dengan gaya yang sama.

Tampilan bulan April–Mei 2026 berbentuk linimasa: sumbu mendatar tanggal, baris per lokasi. Setiap lokasi dapat dibuka untuk menampilkan pelatihan di dalamnya.

Contoh isi:
- "Kab. Jepara, 4–8 Mei": GTA VD (4–7 Mei), KDD PDAI (4 Mei), KDD Affiliate marketing (4 Mei).
- "BKD DIY, 27–30 April": GTA PAIP (27–30 April), GTA AICC (28–30 April), GTA FPDM (28–30 April).
- "SMK Negeri 3 Semarang, 27 April–27 Mei": DTA Computer Operator Technician, DTA Junior Graphic Designer, mode mandiri.

Masa pendaftaran tampil sebagai batang bergaris tipis, masa pelatihan sebagai batang penuh. Sediakan keterangan simbol. Akademi dibedakan dengan teks pada batang, bukan hanya warna.

Sediakan pilihan Minggu, Bulan, dan Daftar, penyaring akademi, wilayah, dan mode, garis "Hari ini", serta tombol utama "Tambah pelaksanaan".

Klik batang menampilkan ringkasan: tema, akademi, level, tanggal, tempat, status, kelengkapan, dan tautan "Buka detail".
```

## Prompt 3: Detail Pelaksanaan dan Pertanggungjawaban

```text
Buat layar Detail pelaksanaan SIMAPEL dengan gaya yang sama.

Kepala halaman: "Kab. Jepara, 4–8 Mei 2026", mitra, mode Luring, status Berjalan, tombol "Ubah" dan "Tambah pelatihan".

Kolom kiri: daftar tiga pelatihan di pelaksanaan ini (GTA VD, KDD PDAI, KDD Affiliate marketing) dengan tanggal dan kelengkapan masing-masing. Satu pelatihan terpilih.

Kolom kanan: "Pertanggungjawaban". Isinya daftar objek; setiap objek punya nama bebas dan satu tautan bukti. Ringkasan di atasnya: "5 dari 8 lengkap. Belum ada: Bukti penginapan, SK Peserta, ST Peserta".

Kelompok "Berlaku untuk seluruh pelaksanaan": SPF (status Terkirim), ST Panitia, Bukti katering, Bukti penginapan.
Kelompok "Khusus pelatihan ini": Silabus, lalu BA Peserta, SK Peserta, ST Peserta, dan Laporan. Tampilkan BA, SK, dan ST sebagai tiga langkah bernomor yang berurutan; BA sudah ada, SK dan ST belum. Ketiganya tetap dapat diisi kapan saja, jadi jangan tampilkan langkah yang terkunci. Laporan bertuliskan "Diisi setelah pelatihan selesai" dan belum dihitung.

Setiap baris memuat nama objek, jenis (ST, SK, BA, Katering, Penginapan, Laporan, Lainnya), status (Ada, Belum ada, Tidak berlaku), dan aksi "Buka tautan" atau "Isi tautan".

Di bawah daftar ada tombol "Tambah objek". Tampilkan formulirnya dalam keadaan terbuka: Nama objek (contoh isian "Bukti katering hari ke-2"), Jenis, Berlaku untuk (seluruh pelaksanaan atau pelatihan ini), Tautan bukti (contoh "https://"), kotak centang "Wajib untuk kelengkapan", tombol "Simpan objek" dan "Batal".

Menu tiap baris: Ubah, Tandai tidak berlaku (meminta alasan), Hapus. Bukti berupa tautan; jangan buat area unggah berkas.

Di bagian bawah halaman, tampilkan informasi tempat, panitia balai (jumlah saja), jumlah panitia daerah, serta penyedia katering dan penginapan.
```

## Prompt 4: Formulir Pelaksanaan dan Pelatihan

```text
Buat layar Tambah pelaksanaan SIMAPEL dengan gaya yang sama, berbentuk satu halaman dengan bagian yang jelas.

Bagian 1, Waktu dan lokasi: mode (luring, daring, mandiri), mitra, lokasi, wilayah, dan pemilih rentang tanggal dua bulan.

Pada pemilih tanggal, hari yang sudah memiliki pelaksanaan diberi tanda kecil dan jumlahnya. Setelah rentang 4–8 Mei dipilih, tampilkan panel informasi bernada netral: "Ada 1 pelaksanaan di lokasi dan tanggal yang beririsan", berisi nama pelaksanaan serta dua pilihan: "Gabung ke pelaksanaan ini" dan "Buat pelaksanaan terpisah". Ini informasi, bukan galat, jadi jangan memakai merah.

Bagian 2, Pelatihan: daftar yang dapat ditambah. Tiap pelatihan memuat akademi (DTA, KDD, GTA), tema, level (Dasar, Menengah, Mahir), batch, tanggal, target peserta, JP, silabus, sertifikasi, dan zonasi. Tampilkan dua pelatihan, satu terbuka dan satu terlipat.

Di dalam pelatihan yang terbuka: "Gelombang pendaftaran" (tanggal buka, tanggal tutup, tautan) dan "Kuota per wilayah" (wilayah, jumlah). Keduanya dapat ditambah barisnya, dan jumlah kuota dihitung otomatis.

Bagian 3, Petugas dan logistik: panitia balai, jumlah panitia daerah, tempat, katering, penginapan. Tempat, panitia daerah, katering, dan penginapan hanya tampil untuk mode luring.

Aksi: "Simpan draf" dan "Ajukan rencana". Tampilkan satu contoh pesan galat tepat di bawah isian: "Tanggal selesai tidak boleh sebelum tanggal mulai."
```

## Prompt 5: Pengisian Hasil Peserta

```text
Buat layar Isi hasil peserta SIMAPEL dengan gaya yang sama untuk satu pelatihan: "Assistant Web Developer, Dasar, SMK Muhammadiyah Pakem".

Isian berbentuk tabel. Baris: Pendaftar, Diterima, Onboarding, Lulus. Kolom: L, P, Total. Total dihitung otomatis dan tidak dapat diubah. Contoh: Pendaftar 40, 11, 51. Diterima 39, 11, 50. Onboarding 39, 11, 50. Lulus 39, 11, 50.

Keterangan di bawah nama baris: Onboarding "Menyelesaikan minimal 90% modul"; Lulus "Menyelesaikan seluruh modul". Di samping tabel tampilkan "Persentase lulus 100%" dengan rumus "50 lulus dari 50 onboarding".

Sediakan pilihan "Rincian L dan P tidak tersedia, isi total saja". Bagian sertifikasi (peserta sertifikasi, kompeten) hanya tampil bila pelatihan memiliki sertifikasi; pada contoh ini tertulis "Pelatihan ini tanpa sertifikasi".

Buat varian kedua dengan galat: lulus melebihi onboarding, dengan pesan "Jumlah lulus tidak boleh melebihi onboarding (50)." Tombol: "Simpan hasil" dan "Batal". Jangan tampilkan nama peserta.
```

## Prompt 6: Target PK

```text
Buat layar Target PK SIMAPEL dengan gaya yang sama. PK adalah Perjanjian Kinerja tahunan.

Tabel indikator untuk TA 2026 dengan kolom: Indikator, Akademi, Satuan, Target, Realisasi, Capaian, Diperbarui. Satuan bisa "orang" atau "persen". Beri nama indikator "[Nama indikator dari dokumen PK]" dan angka "0", karena data aslinya belum tersedia.

Panel samping "Tambah indikator": nama indikator, akademi (Semua, DTA, KDD, GTA), satuan (Jumlah atau Persentase), target, realisasi, dan tanggal data. Semua angka diisi manual.

Di bawah isian realisasi, tampilkan pembanding: "Jumlah lulus tercatat di SIMAPEL: 50 orang". Capaian dihitung otomatis dari realisasi dibagi target. Buat juga keadaan kosong: "Target PK 2026 belum diisi. Tambahkan indikator agar capaian tampil di dasbor."
```

## Prompt 7: Versi Ponsel

```text
Buat versi ponsel lebar 390px untuk Dasbor, Detail pelaksanaan, dan Isi hasil peserta dengan gaya yang sama.

- Navigasi dibuka dengan tombol "Menu".
- Urutan dasbor: Perlu tindakan, Sedang berjalan, Pelaksanaan minggu ini, Capaian PK, Hasil peserta.
- Linimasa berubah menjadi daftar per hari yang dikelompokkan per lokasi.
- Tabel berubah menjadi baris bertumpuk dengan label, tanpa geser mendatar.
- Daftar pertanggungjawaban tampil sebagai halaman penuh.
- Tombol simpan tetap terlihat di bawah layar dan tidak menutupi isian.
```

## Prompt 8: Keadaan Kosong

```text
SIMAPEL dimulai dari database kosong. Hanya ada satu akun Super Admin. Buat keadaan kosong untuk layar berikut dengan gaya yang sama:

1. Dasbor: judul "Mulai dari pelaksanaan pertama", lalu tiga langkah bernomor yang dapat diklik: "Tambah mitra", "Tambah pegawai untuk panitia", "Tambah pelaksanaan". Langkah yang selesai diberi tanda dan teks "Selesai". Jangan tampilkan grafik atau angka 0 berukuran besar.
2. Kalender pelaksanaan: kisi tanggal tetap tampil, dengan pesan "Belum ada pelaksanaan pada periode ini" dan tombol "Tambah pelaksanaan".
3. Mitra dan lokasi: "Belum ada mitra. Mitra diperlukan sebagai penerima SPF." dengan tombol "Tambah mitra".
4. Pegawai: "Belum ada pegawai selain akun Anda. Pegawai diperlukan untuk memilih panitia." dengan tombol "Tambah pegawai" dan "Impor CSV".
5. Hasil penyaringan kosong: "Tidak ada pelatihan yang cocok dengan penyaring ini" dengan tombol "Hapus penyaring". Bedakan dari keadaan belum ada data.

Pesan singkat, rata kiri di dalam panel, tanpa ilustrasi dan tanpa data contoh.
```

## Prompt Perbaikan

Pakai salah satu bila hasilnya belum sesuai:

```text
Kurangi kartu. Gabungkan informasi yang berkaitan dalam satu panel dengan garis pemisah tipis.
```

```text
Irisan tanggal di lokasi yang sama adalah kondisi normal. Hapus warna merah dan ikon peringatan dari bagian itu.
```

```text
Hapus angka, tren, dan nama orang yang tidak saya berikan. Ganti dengan "Belum diisi".
```

```text
Pertahankan tata letak. Samakan warna, jarak, tombol, dan navigasi dengan layar Dasbor.
```

## Pemeriksaan Hasil

- [ ] Pelatihan yang beririsan terbaca jelas dan tidak tampil sebagai galat.
- [ ] Kelengkapan menyebutkan bukti yang kurang, bukan hanya persentase.
- [ ] Objek pertanggungjawaban dapat ditambah dengan nama bebas.
- [ ] Target PK dapat menampilkan jumlah dan persentase.
- [ ] Layar pelatihan mandiri tidak meminta katering atau penginapan.
- [ ] Tidak ada nama orang, tren, atau angka karangan.
- [ ] Status terbaca tanpa mengandalkan warna, dan kontras teks minimal 4,5:1.
