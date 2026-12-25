# Prompt Desain SIMAPEL untuk Stitch

- Status: **rancangan, menunggu tinjauan pemilik proyek**
- Tanggal: 25 Desember 2026
- Acuan: [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)

Dokumen ini berisi teks siap salin untuk Stitch, alat perancang antarmuka dari Google.

## Cara Memakai

1. Buat proyek baru di Stitch dengan mode web atau desktop.
2. Tempel **Prompt 0** bersama **Prompt 1** sebagai pesan pertama.
3. Kirim Prompt 2 sampai Prompt 6 satu per satu, agar hasil tiap layar mudah dikoreksi.
4. Kirim Prompt 7 untuk versi ponsel, lalu pakai prompt perbaikan bila perlu.

Jangan menempelkan nama pegawai, NIP, daftar peserta, atau tautan dokumen asli ke Stitch, karena isinya diproses layanan di luar SIMAPEL.

Warna mengikuti token di `public/css/simapel.css`. Tombol utama memakai `#2563eb`, bukan `#3b82f6`, agar teks putih di atasnya mencapai kontras minimal 4,5:1. Hasil Stitch menjadi acuan visual dan dibangun ulang dengan Blade dan CSS statis; kodenya tidak disalin langsung.

## Prompt 0: Dasar Desain

```text
Rancang aplikasi web internal bernama SIMAPEL untuk BLSDM Komdigi Yogyakarta, sebuah balai pelatihan digital pemerintah. Penggunanya pegawai yang mengatur jadwal pelatihan, surat, logistik, dan hasil peserta. Mereka memakainya di laptop kantor setiap hari, jadi utamakan keterbacaan dan kepadatan informasi yang rapi.

Seluruh teks antarmuka berbahasa Indonesia baku. Tulis label dengan huruf kapital hanya di awal kalimat.

Konsep utama:
- Pelaksanaan = satu periode di satu lokasi.
- Satu pelaksanaan berisi satu atau lebih pelatihan. Tanggalnya boleh beririsan dan itu normal, bukan galat.
- Akademi (DTA, KDD, GTA) hanya keterangan pada pelatihan.

Gaya visual:
- Tema gelap. Latar #0b1220, panel #111c2e, panel kedua #162238, garis #29384d.
- Teks utama #e2e8f0, teks sekunder #94a3b8.
- Biru #2563eb hanya untuk tombol utama dan pilihan aktif.
- Hijau (#86efac di atas #123c30) untuk lengkap, kuning (#fde68a di atas #493817) untuk perlu perhatian, merah (#fda4af di atas #451e27) untuk terlambat. Status selalu disertai teks, tidak hanya warna.
- Font Arial. Isi 14px, judul halaman 28px, judul bagian 20px. Angka dalam tabel rata kanan dengan lebar digit seragam.
- Radius 8px untuk tombol dan isian, 14px untuk panel. Permukaan datar dengan garis tipis.

Navigasi kiri, dikelompokkan:
- Kerja harian: Dasbor, Kalender pelaksanaan, Pelatihan
- Capaian: Hasil peserta, Target PK
- Data: Mitra dan lokasi, Pegawai
Item aktif ditandai dengan latar dan huruf tebal. Bagian atas memuat judul halaman dan pemilih tahun anggaran (TA 2026).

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

2. Kanan atas: "Perlu tindakan". Daftar pendek berisi masalah, nama pelatihan, dan satu aksi. Contoh: "SPF belum terkirim" dengan aksi "Perbarui SPF"; "Tautan BAP belum ada" dengan aksi "Isi tautan"; "Hasil peserta belum diisi" dengan aksi "Isi hasil".

3. Kiri bawah: "Sedang berjalan". Tabel dengan kolom Kelengkapan, Pelatihan, Lokasi, Tanggal. Kolom kelengkapan berisi teks seperti "7 dari 10 lengkap" dan batang kecil. Saat baris diklik, panel samping terbuka berisi daftar pertanggungjawaban. Tampilkan satu baris dalam keadaan terpilih dan panelnya terbuka.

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

Kolom kanan: "Pertanggungjawaban", terbagi dua kelompok.

Kelompok "Berlaku untuk seluruh pelaksanaan": SPF (status Belum dibuat, Draft, Selesai, Terkirim, satu baris per mitra), ST, panitia balai, panitia daerah, tempat, katering, penginapan.

Kelompok "Khusus pelatihan ini": silabus, BAP, SK peserta, hasil peserta, laporan.

Setiap baris memuat nama bukti, status (Ada, Belum ada, Tidak berlaku), tanggal pembaruan, dan aksi "Buka tautan" atau "Isi tautan". Hasil peserta dan laporan bertuliskan "Diisi setelah pelatihan selesai" selama pelatihan berjalan.

Tampilkan ringkasan "7 dari 10 lengkap" beserta nama bukti yang kurang. Tampilkan satu baris dalam keadaan sedang diisi: isian tautan dengan contoh "https://", tombol "Simpan tautan" dan "Batal", serta pilihan "Tandai tidak berlaku" yang meminta alasan. Bukti berupa tautan; jangan buat area unggah berkas.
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

Panel samping "Tambah indikator": nama indikator, akademi (Semua, DTA, KDD, GTA), satuan (Jumlah atau Persentase), target, sumber realisasi (Isi manual atau Hitung dari hasil peserta), dan realisasi bila manual.

Bila memilih "Hitung dari hasil peserta", tampilkan kalimat rumus yang dipakai. Buat juga keadaan kosong: "Target PK 2026 belum diisi. Tambahkan indikator agar capaian tampil di dasbor."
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
- [ ] Target PK dapat menampilkan jumlah dan persentase.
- [ ] Layar pelatihan mandiri tidak meminta katering atau penginapan.
- [ ] Tidak ada nama orang, tren, atau angka karangan.
- [ ] Status terbaca tanpa mengandalkan warna, dan kontras teks minimal 4,5:1.
