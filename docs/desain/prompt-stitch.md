# Prompt Desain SIMAPEL untuk Stitch

- Status: **rancangan, menunggu tinjauan pemilik proyek**
- Tanggal: 25 Desember 2026, direvisi 26 Desember 2026 setelah meninjau tujuh hasil Stitch
- Acuan: [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)

Dokumen ini berisi teks siap salin untuk Stitch, alat perancang antarmuka dari Google.

## Cara Memakai

Untuk **proyek Stitch yang sudah ada**, kirim R14 di bagian [Koreksi Hasil Ketujuh](#koreksi-hasil-ketujuh).

Untuk **proyek Stitch baru**:

1. Buat proyek dengan mode web atau desktop.
2. Tempel **Prompt 0** bersama **Prompt 1** sebagai pesan pertama.
3. Kirim Prompt 2 sampai Prompt 13 satu per satu, agar hasil tiap layar mudah dikoreksi. Bagian koreksi tidak diperlukan karena isinya sudah masuk ke prompt.
4. Periksa setiap layar dengan daftar di [Pemeriksaan Hasil](#pemeriksaan-hasil).

Jangan menempelkan nama pegawai, NIP, daftar peserta, atau tautan dokumen asli ke Stitch, karena isinya diproses layanan di luar SIMAPEL.

Tema baru memakai latar terang, warna utama biru `#104e98`, dan font Poppins, sesuai arahan pemilik proyek. Biru ini sama dengan warna topbar [lms.sdmdigital.id](https://lms.sdmdigital.id/), diperiksa pada 25 Desember 2026. Tema ini menggantikan tema gelap versi 0.1.0. Hal yang perlu diperhatikan saat dibangun:

- Seluruh pasangan warna teks di Prompt 0 sudah dihitung dan mencapai kontras minimal 4,5:1.
- Berkas font Poppins dan ikon disimpan di server SIMAPEL, bukan dimuat dari layanan luar, agar kebijakan keamanan konten (CSP) tidak perlu dilonggarkan. Hasil Stitch memuat Tailwind, Poppins, dan Material Symbols dari layanan luar.
- Poppins lebih lebar daripada Arial. Tabel memakai ukuran 13px, dan kolom angka diperiksa keselarasannya.
- Aturan tema di `AGENTS.md` dan token di `public/css/simapel.css` diperbarui bersama ADR saat tema mulai dibangun.

Hasil Stitch menjadi acuan visual dan dibangun ulang dengan Blade dan CSS statis; kodenya tidak disalin langsung.

Asal data contoh:

- **Dari berkas jadwal TA 2026:** nama pelatihan, lokasi, tanggal periode, pendaftaran, dan pelaksanaan, level, batch, target, kuota, serta jumlah peserta Pakem.
- **Simulasi untuk tampilan:** tanggal Pakem 1–20 April (di berkas 20 April–4 Juni), nama mitra Dinas Kominfo Kab. Jepara, kelengkapan bukti (termasuk keadaan pada 29 April dan 1 Mei), status SPF SMK Negeri 3 Semarang, isi log audit, NIP tersamar, dan angka uji sertifikasi. Nilai ini tidak dibawa ke aplikasi, karena database dimulai kosong (B19).

## Prompt 0: Dasar Desain

```text
Rancang aplikasi web internal bernama SIMAPEL untuk BLSDM Komdigi Yogyakarta, sebuah balai pelatihan digital pemerintah. Penggunanya pegawai yang mengatur jadwal pelatihan, surat, logistik, dan hasil peserta. Mereka memakainya di laptop kantor setiap hari, jadi utamakan keterbacaan dan kepadatan informasi yang rapi.

Pengguna yang masuk berperan Super Admin dan dapat mengubah semua data.

Seluruh teks antarmuka berbahasa Indonesia baku. Tulis label dengan huruf kapital hanya di awal kalimat.

Konsep utama:
- Pelaksanaan = satu periode di satu lokasi.
- Satu pelaksanaan berisi satu atau lebih pelatihan. Tanggalnya boleh beririsan dan itu normal, bukan galat.
- Akademi (DTA, KDD, GTA) hanya keterangan pada pelatihan.
- Tiga istilah tanggal: "Tanggal periode" untuk satu pelaksanaan di satu lokasi, "Tanggal pendaftaran" untuk masa pendaftaran satu pelatihan, dan "Tanggal pelaksanaan" untuk hari satu pelatihan berlangsung. Jangan memakai label "Tanggal" saja untuk ketiganya.

Gaya visual:
- Tema terang. Latar halaman #f5f8fc, panel putih #ffffff, garis pemisah #d5deea, garis isian #7488a3.
- Teks utama #10233f, teks sekunder #4a5d78.
- Biru utama #104e98 untuk topbar, tombol utama, tautan, dan pilihan aktif. Saat disorot #0c3c76. Latar pilihan aktif #e4edf7. Jangan memakai biru untuk hiasan.
- Topbar berwarna biru solid #104e98 selebar layar, tanpa gradasi, dengan teks dan ikon putih. Garis fokus di topbar berwarna putih.
- Hijau (#166534 di atas #dcfce7) untuk lengkap, kuning (#854d0e di atas #fef3c7) untuk perlu perhatian, merah (#991b1b di atas #fee2e2) hanya untuk galat. Jangan memakai status "Terlambat". Bukti yang belum lengkap menjelang tutup buku memakai kuning. Status selalu disertai teks, tidak hanya warna.
- Font Poppins. Isi 14px berat 400, tabel 13px, label 13px berat 500, judul bagian 18px berat 600, judul halaman 26px berat 600. Jarak baris isi 1,6. Angka dalam tabel rata kanan.
- Radius 8px untuk tombol dan isian, 12px untuk panel. Permukaan datar dengan garis tipis; bayangan hanya untuk panel samping dan dialog.

Navigasi kiri, dikelompokkan:
- Kerja harian: Dasbor, Kalender pelaksanaan, Pelatihan
- Capaian: Hasil peserta, Target PK
- Data: Mitra dan lokasi, Pegawai
Setiap label navigasi muat dalam satu baris. Latar navigasi putih dengan garis pemisah di kanan. Item aktif ditandai dengan latar biru muda, teks biru, dan huruf lebih tebal. Topbar biru memuat nama SIMAPEL di kiri, lalu pemilih tahun anggaran (TA 2026), lonceng "Perlu tindakan", dan menu akun di kanan. Lonceng berupa tombol ikon dengan jumlah tindakan (12 pada 4 Mei 2026) berwarna #854d0e di atas #fef3c7, tanpa merah. Bila tidak ada tindakan, angkanya tidak tampil. Saat dibuka, pemilih tahun anggaran memuat daftar tahun dan tautan "Kelola tahun anggaran" di bagian bawahnya. Judul halaman berada di area isi, di bawah topbar.

Menu akun berisi: Keamanan akun, Tahun anggaran dan akademi, Daftar bukti standar, Log audit, Keluar.

Hindari: gradasi ungu atau biru, efek kaca, cahaya neon, emoji, ilustrasi hias, foto orang, garis warna di sisi kiri kartu, deretan empat kartu statistik yang seragam, persentase naik-turun tanpa pembanding, dan nama orang karangan. Hindari juga lencana kecil di atas judul, titik status hias, panah hias pada tombol, dan animasi yang berulang.

Ikon: hanya bila membantu mengenali menu atau aksi, dan selalu disertai teks. Tombol yang hanya berisi ikon (tutup, menu baris) punya nama yang dapat dibaca pembaca layar.

Teks: jangan memakai tanda pisah panjang (em dash) di mana pun, termasuk judul tab; pakai koma, titik, atau titik tengah. Jangan menampilkan penjelasan tentang desainnya, misalnya "batang beririsan bersusun paralel" atau "menu tiap baris: ubah, hapus". Tanggal ditulis "4 Mei 2026", juga di dalam isian; jangan memakai format 05/04/2026. Tulis singkatan tema (VD, PDAI, PAIP, AICC, FPDM) apa adanya, jangan dipanjangkan.

Aksesibilitas: kontras teks minimal 4,5:1, garis fokus papan ketik terlihat jelas, target klik minimal 44px, setiap isian punya label tetap. Baris tabel yang membuka panel memuat tombol atau tautan di dalamnya, supaya dapat dibuka dengan papan ketik. Panel samping dan dialog dapat ditutup dengan Escape. Kotak centang berbentuk persegi, pilihan tunggal berbentuk bulat.

Perilaku: setiap tombol dan menu punya tujuan atau aksi yang jelas. Bila tidak ada, jangan ditampilkan.

Satu layar hanya punya satu tombol utama berwarna biru penuh, kecuali tombol simpan di dalam panel atau formulir yang sedang terbuka.

Data contoh. Pakai data ini di semua layar dan jangan menambah pelatihan, lokasi, indikator, tautan, atau angka lain:
- Hari ini: Senin, 4 Mei 2026.
- TA 2026: Aktif, satu-satunya pilihan di pemilih tahun anggaran, akademi DTA, KDD, GTA, batas onboarding 90% modul. TA 2027 belum dibuat, kecuali pada layar yang memintanya.
- Kab. Jepara, 4–8 Mei 2026, Luring, mitra Dinas Kominfo Kab. Jepara, Jawa Tengah:
  - VD: Dasar, batch 2, target 35, kuota pendaftar 50, pendaftaran 13 April–3 Mei. PDAI: Dasar, target 40, kuota pendaftar 80, pendaftaran 16 April–1 Mei. Affiliate marketing: target 40, isian lain belum diisi.
  - Tempat pelatihan dan jumlah panitia daerah belum diisi.
  - GTA · VD, 4–7 Mei, Berjalan, 5 dari 8 lengkap. Belum ada: Bukti penginapan, SK Peserta, ST Peserta.
  - KDD · PDAI, 4 Mei, Berjalan, 4 dari 8 lengkap. Belum ada: Bukti penginapan, BA Peserta, SK Peserta, ST Peserta.
  - KDD · Affiliate marketing, 4 Mei, Berjalan, 7 dari 8 lengkap. Belum ada: Bukti penginapan.
- BKD DIY, 27–30 April 2026, Luring, DIY: GTA · PAIP (27–30 April), GTA · AICC (28–30 April), GTA · FPDM (28–30 April). Ketiganya Selesai, 8 dari 9 lengkap, belum ada Laporan, dan hasilnya belum diisi. PAIP dan AICC Dasar, FPDM Menengah. Pendaftaran 6–25 April.
- SMK Negeri 3 Semarang, periode 21 April–27 Mei 2026, Mandiri, Jawa Tengah: DTA · Computer Operator Technician dan DTA · Junior Graphic Designer, keduanya dilaksanakan 27 April–27 Mei, Dasar, Berjalan, 2 dari 6 lengkap. Pendaftaran 21–26 April. Target 428 dan 552. Belum ada: SPF, BA Peserta, SK Peserta, ST Peserta.
- SMK Muhammadiyah Pakem, 1–20 April 2026, Mandiri, DIY: DTA · Assistant Web Developer, Dasar, Selesai, 7 dari 7 lengkap. Ini satu-satunya pelatihan yang hasilnya terisi: pendaftar 51 (L 40, P 11), diterima 50 (L 39, P 11), onboarding 50 (L 39, P 11), lulus 50 (L 39, P 11).
- Bukti tingkat pelaksanaan (SPF, ST Panitia, Bukti katering, Bukti penginapan) berlaku untuk semua pelatihan di dalamnya, jadi statusnya sama pada setiap pelatihan.
- Laporan baru dihitung setelah pelatihan selesai. Karena itu, penyebutnya 8 lalu 9 untuk luring, dan 6 lalu 7 untuk mandiri.
- Admin utama Digitalent ditulis "[Nama pegawai 3]" dan pengajar ditulis "[Nama pengajar 1], [Nama institusi 1]".
- Semua pelatihan: Swakelola, Umum, Wilayah kerja, alur seleksi Administrasi, tanpa mid test, tanpa sertifikasi, dan certificate of completion tidak menampilkan nilai.
- Tim pegawai ditulis "[Nama tim 1]" dan seterusnya. Jangan menampilkan NIP utuh di layar mana pun, termasuk isian masuk.
- Target PK 2026 belum diisi.

Jangan menambah isian, pilihan, aturan, tempat, atau jumlah yang tidak disebutkan di prompt.

Bila data yang diperlukan tidak ada di atas, tulis "Belum diisi". Angka 0 berarti benar-benar nol, jadi jangan dipakai sebagai pengganti data kosong. Beri penanda kecil "Data contoh" pada layar yang memakai data ini, dan jangan pada layar keadaan kosong.
```

## Prompt 1: Dasbor

```text
Buat layar Dasbor SIMAPEL. Layar ini menjawab dua pertanyaan: pelatihan mana yang perlu ditindaklanjuti sekarang, dan sejauh mana target Perjanjian Kinerja (PK) tercapai.

Baris penyaring: rentang waktu, akademi, wilayah (DIY, Jawa Tengah, Bali), mode (luring, daring, mandiri). Keempatnya terlihat penuh.

Buat empat varian. Varian A: tanpa panel samping, dan semua bagian terlihat penuh. Varian B: panel samping terbuka.

Susunan varian A dari atas:

1. "Perlu tindakan", bagian yang paling menonjol, selebar halaman. Hanya tiga tindakan teratas. Setiap baris memuat masalah, pelatihan dan lokasi, keterangan waktu, label kuning "Perlu dilengkapi", dan satu aksi "Lengkapi bukti":
   - "SK dan ST Peserta belum ada", GTA · VD, Kab. Jepara, "Dimulai hari ini"
   - "BA, SK, dan ST Peserta belum ada", KDD · PDAI, Kab. Jepara, "Dimulai hari ini"
   - "BA, SK, dan ST Peserta belum ada", DTA · Computer Operator Technician, SMK Negeri 3 Semarang, "Dimulai 27 April 2026"
   Di bawah daftar ada tautan "Lihat semua tindakan (12)", yang membuka panel lonceng. Setelah itu baris penyaring.

2. "Pelaksanaan minggu ini", selebar halaman. Linimasa Senin 4 Mei sampai Minggu 10 Mei, baris dikelompokkan per lokasi, dengan tombol sebelumnya, berikutnya, dan pilihan Minggu atau Bulan.
   - Kab. Jepara: "GTA · VD" tepat empat kolom (Senin sampai Kamis); "KDD · PDAI" dan "KDD · Affiliate marketing" masing-masing tepat satu kolom (Senin).
   - SMK Negeri 3 Semarang: dua batang DTA selebar tujuh kolom, dengan tanda bahwa batang berlanjut sebelum dan sesudah minggu ini.
   Panjang batang selalu sama dengan jumlah harinya. Bila teks tidak muat, letakkan teks di sebelah kanan batang; jangan memanjangkan batang.
   Di bawahnya ada bagian ringkas "Pendaftaran berlangsung", berisi daftar pelatihan, lokasi, tanggal tutup, dan sisa hari. Pada hari ini isinya "Tidak ada pendaftaran yang sedang berlangsung."

3. Dua kolom. Kiri, lebih lebar: "Sedang berjalan", tabel dengan kolom Pelatihan, Lokasi, Tanggal pelaksanaan, Kelengkapan, berisi lima pelatihan yang berjalan. Kolom Kelengkapan memuat "5 dari 8 lengkap" dan batang kecil. Nama pelatihan berupa tombol untuk membuka panel. Kanan: "Capaian PK 2026" dalam keadaan kosong, hanya berisi "Target PK 2026 belum diisi" dan tombol "Isi target PK". Jangan menampilkan nama indikator atau batang kosong.

4. "Pelatihan selesai", selebar halaman, dalam satu panel dan bukan kartu-kartu terpisah. Cakupan di bawah judul: "TA 2026. Hasil terisi pada 1 dari 4 pelatihan selesai". Isinya:
   - Diagram donat "Status pelatihan": Selesai 4, Berjalan 5. Di tengahnya tertulis "9 pelatihan".
   - Diagram donat "Kelulusan": Lulus 50, Belum lulus 0. Di tengahnya tertulis "100%", dan di bawahnya "50 lulus dari 50 onboarding".
   - Empat batang mendatar yang panjangnya sebanding dengan jumlahnya: Pendaftar 51 (L 40, P 11), Diterima 50 (L 39, P 11), Onboarding 50 (L 39, P 11), Lulus 50 (L 39, P 11).
   - Tabel per akademi dengan kolom Akademi, Selesai, Hasil terisi, Lulus, Persentase lulus. DTA: 1, 1, 50, 100%. GTA: 3, 0, "Belum diisi", "Belum dapat dihitung". KDD: 0, 0, "Belum ada", "Belum dapat dihitung".
   - Tautan "Isi hasil 3 pelatihan".
   Aturan donat: paling banyak lima bagian, datar tanpa efek 3D atau bayangan, tanpa animasi berulang. Bagian utama berwarna #104e98 dan bagian lain #7488a3, dipisahkan celah putih 2px. Setiap bagian punya label dan jumlah yang selalu terlihat, bukan hanya saat disorot. Bila belum ada hasil, donat Kelulusan diganti teks "Belum ada hasil peserta yang diisi".
   Buat satu varian kecil donat Kelulusan dengan angka uji 40 lulus dan 10 belum lulus (80%), khusus untuk memeriksa tampilan dua bagian.

Varian B: baris GTA · VD terpilih. Panel samping selebar 400px muncul di atas halaman yang diredupkan, dengan judul "GTA · VD", "Kab. Jepara, 4–7 Mei 2026", dan "5 dari 8 lengkap". Isi daftarnya sama persis dengan layar Detail pelaksanaan: SPF Terkirim, ST Panitia Ada, Bukti katering Ada, Bukti penginapan Belum ada, Silabus Ada, BA Peserta Ada, SK Peserta Belum ada, ST Peserta Belum ada, lalu Laporan "Diisi setelah pelatihan selesai". Bukti yang belum ada punya aksi "Isi tautan". Di bawah panel ada tombol "Buka detail pelaksanaan".

Varian C dan D hanya menampilkan "Perlu tindakan" dan "Pendaftaran berlangsung". "Perlu tindakan" berisi tiga baris "BA, SK, dan ST Peserta belum ada" dengan aksi "Lengkapi bukti": GTA · VD dan KDD · PDAI di Kab. Jepara, lalu DTA · Computer Operator Technician dengan label "Perlu dilengkapi" dan "Dimulai 27 April 2026". Jumlah tindakan pada lonceng dan tautan: 5 untuk varian C, 11 untuk varian D. Label di bawah ini untuk dua baris Kab. Jepara.
- Varian C, Rabu 29 April 2026: label "Perlu disiapkan". GTA · VD: "Mulai Senin, 4 Mei 2026, 3 hari kerja lagi. Pendaftaran tutup 3 Mei 2026." KDD · PDAI: "Mulai Senin, 4 Mei 2026, 3 hari kerja lagi. Pendaftaran tutup 1 Mei 2026." Pendaftaran berlangsung: KDD · PDAI "Tutup 1 Mei 2026, 2 hari lagi", GTA · VD "Tutup 3 Mei 2026, 4 hari lagi".
- Varian D, Jumat 1 Mei 2026: label "Prioritas", keterangan "1 hari kerja lagi", dan pendaftaran KDD · PDAI "tutup hari ini". Pendaftaran berlangsung: KDD · PDAI "Tutup hari ini", GTA · VD "Tutup 3 Mei 2026, 2 hari lagi".
```

## Prompt 2: Kalender Pelaksanaan

```text
Buat layar Kalender pelaksanaan SIMAPEL dengan gaya yang sama.

Tampilan bulan berbentuk linimasa untuk rentang 13 April sampai 31 Mei 2026: sumbu mendatar tanggal, baris per lokasi. Setiap kolom mewakili tepat satu minggu (Senin sampai Minggu) dengan lebar sama, jadi ada tujuh kolom: 13–19 April, 20–26 April, 27 April–3 Mei, 4–10 Mei, 11–17 Mei, 18–24 Mei, 25–31 Mei. Setiap lokasi dapat dibuka untuk menampilkan pelatihan di dalamnya.

Panjang dan posisi batang mengikuti tanggalnya dalam hitungan hari. Pelatihan satu hari memakai seperujuh lebar kolom. Bila teks tidak muat, letakkan di sebelah kanan batang; jangan memanjangkan batang.

Isi:
- Kab. Jepara: GTA · VD (4–7 Mei), KDD · PDAI (4 Mei), KDD · Affiliate marketing (4 Mei). Pendaftaran VD 13 April–3 Mei dan PDAI 16 April–1 Mei, pada baris terpisah.
- BKD DIY: GTA · PAIP (27–30 April), GTA · AICC (28–30 April), GTA · FPDM (28–30 April). Pendaftaran 6–25 April, dengan tanda berlanjut di tepi kiri.
- SMK Negeri 3 Semarang: DTA · Computer Operator Technician dan DTA · Junior Graphic Designer (27 April–27 Mei). Pendaftaran 21–26 April. Tanggal periode di bawah nama lokasi: 21 April–27 Mei 2026.

Masa pendaftaran tampil sebagai batang tipis bergaris tepi, masa pelatihan sebagai batang penuh. Keterangan simbol cukup "Pendaftaran", "Pelatihan", dan "Hari ini, 4 Mei 2026". Akademi dibedakan dengan teks pada batang, bukan hanya warna. Teks tidak tertimpa garis hari ini.

Sediakan tombol sebelumnya, "Hari ini", dan berikutnya di samping judul rentang; pilihan Minggu, Bulan, dan Daftar; penyaring akademi, wilayah, dan mode; serta tombol utama "Tambah pelaksanaan".

Klik batang menampilkan ringkasan di dekat batang itu: GTA · VD, tanggal pelaksanaan 4–7 Mei 2026, tempat Kab. Jepara, level "Dasar", status "Berjalan", kelengkapan "5 dari 8 lengkap", dan tautan "Buka detail". Status memakai salah satu dari: Akan datang, Pendaftaran, Berjalan, Selesai, Dibatalkan. Jangan memakai "Perlu perhatian" sebagai status pelatihan.
```

## Prompt 3: Detail Pelaksanaan dan Pertanggungjawaban

```text
Buat layar Detail pelaksanaan SIMAPEL dengan gaya yang sama.

Kepala halaman: "Kab. Jepara", di bawahnya "Periode 4–8 Mei 2026", mitra, mode Luring, status Berjalan, tombol "Ubah" dan "Tambah pelatihan".

Kolom kiri: daftar tiga pelatihan di pelaksanaan ini (GTA VD, KDD PDAI, KDD Affiliate marketing) dengan tanggal dan kelengkapan sesuai data contoh. GTA · VD terpilih.

Kolom kanan: "Pertanggungjawaban". Isinya daftar bukti; setiap bukti punya nama bebas dan satu tautan. Ringkasan di atasnya: "5 dari 8 lengkap. Belum ada: Bukti penginapan, SK Peserta, ST Peserta".

Kelompok "Berlaku untuk seluruh pelaksanaan": SPF, ST Panitia, Bukti katering, Bukti penginapan. Baris SPF menampilkan mitra penerima, pembuatnya, dan statusnya (Belum dibuat, Draft, Selesai, atau Terkirim); satu pelaksanaan dapat memiliki lebih dari satu SPF. Pada contoh ini SPF berstatus Terkirim.
Kelompok "Khusus pelatihan ini": Silabus, lalu BA Peserta, SK Peserta, ST Peserta, dan Laporan. Tampilkan BA, SK, dan ST sebagai tiga langkah bernomor yang berurutan; BA sudah ada, SK dan ST belum. Ketiganya tetap dapat diisi kapan saja, jadi jangan tampilkan langkah yang terkunci. Laporan bertuliskan "Diisi setelah pelatihan selesai" dan belum dihitung. Susunan kolom baris Laporan sama dengan baris lain.

Setiap baris memuat nama bukti, status (Ada, Belum ada, Tidak berlaku), dan aksi "Buka tautan" atau "Isi tautan". Jenis bukti (ST, SK, BA, Katering, Penginapan, Laporan, Lainnya) tidak perlu ditulis bila sudah terbaca dari namanya; cukup muncul di formulir.

Di bawah daftar ada tombol "Tambah bukti". Tampilkan formulirnya dalam keadaan terbuka: Nama bukti (contoh isian "Bukti katering hari ke-2"), Jenis, Berlaku untuk (seluruh pelaksanaan atau pelatihan ini), Tautan bukti (contoh "https://"), Tanggal dokumen (opsional), kotak centang "Wajib untuk kelengkapan", tombol "Simpan bukti" dan "Batal".

Tombol tiga titik pada tiap baris membuka menu: Ubah, Tandai tidak berlaku, Hapus. Tampilkan satu menu dalam keadaan terbuka, dan jangan menulis isi menu sebagai keterangan di halaman. Buat juga dialog "Tandai tidak berlaku" dengan isian wajib "Alasan". Bukti berupa tautan; jangan buat area unggah berkas.

Di bawah Pertanggungjawaban, tampilkan panel "Informasi pelatihan" untuk pelatihan yang terpilih: level, batch, target peserta, kuota pendaftar, tanggal pendaftaran, tanggal pelaksanaan, admin utama Digitalent, pengajar, tautan pendaftaran, tautan daftar peserta, dan isi "Ketentuan pelatihan".

Di bagian bawah halaman, tampilkan informasi tempat pelatihan, tempat pembukaan, panitia balai (nama berupa tautan ke detail pegawai, ditulis "[Nama pegawai 1]" dan "[Nama pegawai 2]"), jumlah panitia daerah, serta penyedia katering dan penginapan. Bukti katering sudah ada, jadi isi penyedia katering dengan "[Nama penyedia katering]".
```

## Prompt 4: Formulir Pelaksanaan dan Pelatihan

```text
Buat layar Tambah pelaksanaan SIMAPEL dengan gaya yang sama, berbentuk satu halaman dengan bagian yang jelas.

Bagian 1, Waktu dan lokasi: tahun anggaran (terisi otomatis dari tanggal mulai dan tidak diketik, tampil sebagai "TA 2026, mengikuti tanggal mulai"), mode (luring, daring, mandiri), mitra penerima SPF (dapat lebih dari satu), lokasi, batch lokasi (angka, opsional, dibiarkan kosong), wilayah, dan "Tanggal periode" berupa pemilih rentang tanggal dua bulan.

Pada pemilih tanggal, hari yang sudah memiliki pelaksanaan diberi tanda kecil dan jumlahnya: 1–26 April berisi 1, 27–30 April berisi 2, 1–3 Mei berisi 1, 4–8 Mei berisi 2, 9–27 Mei berisi 1. Setelah rentang 4–8 Mei dipilih, tampilkan panel informasi bernada netral: "Ada 1 pelaksanaan di lokasi dan tanggal yang beririsan", berisi nama pelaksanaan serta dua pilihan: "Gabung ke pelaksanaan ini" dan "Buat pelaksanaan terpisah". Ini informasi, bukan galat, jadi jangan memakai merah.

Pilihan "Buat pelaksanaan terpisah" yang terpilih pada layar ini. Buat varian kecil untuk "Gabung ke pelaksanaan ini": bagian 1 dan 3 berubah menjadi ringkasan yang tidak dapat diubah karena mengikuti pelaksanaan yang sudah ada, dan tombol utamanya menjadi "Tambahkan ke pelaksanaan".

Bagian 2, Pelatihan: daftar yang dapat ditambah. Tiap pelatihan memuat akademi (DTA, KDD, GTA), tema, level (Dasar, Menengah, Mahir), batch, tanggal pelaksanaan (mulai dan selesai), target peserta, kuota pendaftar (satu angka), JP, silabus (tautan), admin utama Digitalent, pengajar, dan tautan daftar peserta. Tampilkan dua pelatihan, satu terbuka dan satu terlipat.
- Admin utama Digitalent dipilih dari data pegawai. Awalnya satu isian, dengan tombol "Tambah admin".
- Pengajar berisi nama dan institusi, dengan tombol "Tambah pengajar". Jangan menampilkan honor.
- Tautan daftar peserta bersifat opsional, dengan keterangan "Tautan ke spreadsheet daftar peserta. Batasi akses berkasnya karena memuat data pribadi."

Di dalam pelatihan juga ada bagian "Ketentuan pelatihan" yang dapat dilipat, dengan ringkasan saat terlipat. Pilihan pertama adalah nilai awal:
- Metode pelaksanaan: Swakelola, Mitra
- Sasaran peserta: Umum, Disabilitas
- Zonasi: Wilayah kerja, Nasional
- Alur seleksi: Administrasi, Administrasi lalu substansi, Substansi lalu administrasi
- Mid test: Tidak, Ya
- JP per materi tercantum di silabus: Ya, Tidak
- Sertifikasi: Tidak ada, SKKNI, Global, Industri. Isian "LSP" hanya tampil bila sertifikasi bukan "Tidak ada".
- Certificate of completion menampilkan nilai: Tidak, Ya

Di dalam pelatihan yang terbuka: "Tanggal pendaftaran" (tanggal buka, tanggal tutup, tautan; dapat lebih dari satu gelombang) dan "Target per wilayah" (wilayah, jumlah), opsional dan terlipat, untuk pelatihan yang targetnya dibagi menurut wilayah. Keduanya dapat ditambah barisnya. Isian yang tidak ada di data contoh dibiarkan kosong; untuk tautan pakai contoh isian "https://". Bila gelombang ditutup setelah tanggal mulai, tampilkan pemberitahuan netral "Pendaftaran masih dibuka setelah pelatihan dimulai." tanpa menghalangi penyimpanan. Bila tanggal pelaksanaan berada di luar periode, tampilkan pemberitahuan netral "Tanggal pelaksanaan berada di luar tanggal periode, 4–8 Mei 2026."; buat satu varian kecil dengan tanggal pelaksanaan 9 Mei 2026.

Bagian 3, Petugas dan logistik: panitia balai (dipilih dari data pegawai, tampilkan sebagai "[Nama pegawai 1]" dan "[Nama pegawai 2]"), jumlah panitia daerah, tempat pelatihan, tempat pembukaan (opsional), katering, penginapan. Tempat, panitia daerah, katering, dan penginapan hanya tampil untuk mode luring.

Buat dua varian kecil bagian 1 dengan pemberitahuan netral:
- Tanggal selesai 18 Desember 2026: "Tanggal selesai melewati 15 Desember, batas tutup buku TA 2026." Penyimpanan tetap diizinkan.
- Tanggal mulai 11 Januari 2027: "TA 2027 masih dalam persiapan. Rencana dapat disimpan sebagai draf dan diajukan setelah TA 2027 aktif." Tombol "Ajukan rencana" tidak aktif.

Aksi: "Simpan draf" dan "Ajukan rencana". Tampilkan satu contoh pesan galat tepat di bawah isian: "Tanggal selesai tidak boleh sebelum tanggal mulai."
```

## Prompt 5: Pengisian Hasil Peserta

```text
Buat layar Isi hasil peserta SIMAPEL dengan gaya yang sama untuk satu pelatihan: "Assistant Web Developer, Dasar, SMK Muhammadiyah Pakem".

Isian berbentuk tabel. Baris: Pendaftar, Diterima, Onboarding, Lulus. Kolom: L, P, Total. Total dihitung otomatis dan tidak dapat diubah. Contoh: Pendaftar 40, 11, 51. Diterima 39, 11, 50. Onboarding 39, 11, 50. Lulus 39, 11, 50.

Keterangan di bawah nama baris: Onboarding "Menyelesaikan minimal 90% modul"; Lulus "Menyelesaikan seluruh modul". Di samping tabel tampilkan "Persentase lulus 100%" dengan rumus "50 lulus dari 50 onboarding", tanpa lencana penilaian seperti "Sesuai".

Sediakan kotak centang "Rincian L dan P tidak tersedia, isi total saja". Bagian sertifikasi hanya tampil bila pelatihan memiliki sertifikasi; pada contoh ini tertulis "Pelatihan ini tanpa sertifikasi".

Buat empat varian lain:
- Dengan sertifikasi, memakai angka uji: isian Sertifikasi 40 dan Kompeten 36. Dihitung otomatis: Belum kompeten 4, % Sertifikasi 80% (40 dari 50 lulus), dan % Kompeten 90% (36 dari 40 peserta sertifikasi).
- Galat: lulus melebihi onboarding (L 41, P 11, total 52), dengan pesan "Jumlah lulus tidak boleh melebihi onboarding (50)." tepat di bawah baris Lulus. Persentase tidak ditampilkan; tulis "Persentase muncul setelah jumlah diperbaiki". Jangan menampilkan 104%.
- Total saja: kotak centang aktif, kolom L dan P hilang, kolom Total dapat diisi.
- Belum diisi: semua isian kosong, bukan 0, dan persentase bertuliskan "Belum dapat dihitung".

Tombol: "Simpan hasil" dan "Batal". Jangan tampilkan nama peserta.
```

## Prompt 6: Target PK

```text
Buat layar Target PK SIMAPEL dengan gaya yang sama. PK adalah Perjanjian Kinerja tahunan.

Tabel indikator untuk TA 2026 dengan kolom: Indikator, Akademi, Satuan, Target, Realisasi, Capaian, Diperbarui. Satuan bisa "orang" atau "persen". Tampilkan dua baris contoh, satu bersatuan orang dan satu bersatuan persen, dengan nama "[Nama indikator dari dokumen PK]". Kolom Target, Realisasi, Capaian, dan Diperbarui bertuliskan "Belum diisi", karena data aslinya belum tersedia. Jangan menulis 0%.

Panel samping "Tambah indikator": nama indikator, akademi (Semua, DTA, KDD, GTA), satuan (Jumlah atau Persentase), target, realisasi, dan tanggal data. Semua angka diisi manual.

Di bawah isian realisasi, tampilkan pembanding: "Jumlah lulus tercatat di SIMAPEL: 50 orang". Bila satuannya persentase, tampilkan "Persentase lulus tercatat di SIMAPEL: 100%". Capaian dihitung otomatis dari realisasi dibagi target; selama target kosong atau 0, tulis "Belum dapat dihitung".

Buat juga keadaan kosong, rata kiri di dalam panel dan tanpa ikon besar: "Target PK 2026 belum diisi. Tambahkan indikator agar capaian tampil di dasbor." dengan satu tombol "Tambah indikator".
```

## Prompt 7: Versi Ponsel

```text
Buat versi ponsel lebar 390px untuk Dasbor, Detail pelaksanaan, dan Isi hasil peserta dengan gaya dan data contoh yang sama dengan versi desktop.

- Navigasi dibuka dengan tombol "Menu". Buat satu layar tambahan saat menu terbuka: berisi semua kelompok navigasi, menu akun, dan tombol "Tutup".
- Urutan dasbor: Perlu tindakan, penyaring, Pelaksanaan minggu ini, Pendaftaran berlangsung, Sedang berjalan, Capaian PK, Pelatihan selesai. Kedua donat tersusun ke bawah, dan tabel per akademi menjadi baris bertumpuk.
- Linimasa berubah menjadi daftar per hari yang dikelompokkan per lokasi.
- Tabel berubah menjadi baris bertumpuk dengan label, tanpa geser mendatar.
- Setiap pelatihan di "Sedang berjalan" dapat dibuka, bukan hanya yang pertama.
- Daftar pertanggungjawaban tampil sebagai halaman penuh. Setiap bukti tetap punya menu Ubah, Tandai tidak berlaku, dan Hapus.
- Tombol simpan tetap terlihat di bawah layar dan tidak menutupi isian.
```

## Prompt 8: Keadaan Kosong

```text
SIMAPEL dimulai dari database kosong. Hanya ada satu akun Super Admin. Buat keadaan kosong untuk layar berikut dengan gaya yang sama:

1. Dasbor: judul "Mulai dari pelaksanaan pertama", lalu empat langkah bernomor yang dapat diklik: "Siapkan tahun anggaran dan akademi", "Tambah mitra", "Tambah pegawai untuk panitia", "Tambah pelaksanaan". Keempatnya belum selesai, karena database masih kosong, dan pemilih tahun anggaran di topbar bertuliskan "Belum ada TA". Buat varian kedua setelah langkah pertama dikerjakan: langkah itu diberi tanda dan teks "Selesai", nomor keempat langkah tetap terlihat. Jangan tampilkan grafik atau angka 0 berukuran besar.
2. Kalender pelaksanaan: tombol periode, pilihan tampilan, penyaring, dan kisi tanggal tetap tampil sama seperti layar yang berisi data, dengan pesan "Belum ada pelaksanaan pada periode ini" dan tombol "Tambah pelaksanaan".
3. Mitra dan lokasi: "Belum ada mitra. Mitra diperlukan sebagai penerima SPF." dengan tombol "Tambah mitra".
4. Pegawai: "Belum ada pegawai selain akun Anda. Pegawai diperlukan untuk memilih panitia." dengan tombol "Tambah pegawai" dan "Impor CSV".
5. Hasil penyaringan kosong: "Tidak ada pelatihan yang cocok dengan penyaring ini" dengan tombol "Hapus penyaring". Bedakan dari keadaan belum ada data.

6. Hasil peserta: "Belum ada pelatihan yang dapat diisi hasilnya." dengan tautan "Buka kalender pelaksanaan".

Pesan singkat, rata kiri di dalam panel, tanpa ilustrasi, tanpa data contoh, dan tanpa penanda "Data contoh". Tombol tambah hanya muncul satu kali, yaitu di dalam panel.
```

## Prompt 9: Layar Daftar

```text
Buat empat layar daftar SIMAPEL dengan gaya dan data contoh yang sama. Setiap layar punya pencarian berlabel, penyaring, jumlah hasil, dan penomoran halaman. Kolom yang menentukan tindakan diletakkan di depan. Nama pada tiap baris berupa tautan.

1. Pelatihan: kolom Pelatihan (akademi dan tema), Status, Kelengkapan, Lokasi, Tanggal pelaksanaan, Mode. Penyaring akademi, wilayah, mode, dan status. Urut dari tanggal terbaru.
2. Hasil peserta: tab "Perlu diisi" dan "Sudah diisi". Kolom Pelatihan, Lokasi, Tanggal pelaksanaan, Pendaftar, Diterima, Onboarding, Lulus, Persentase lulus, dan aksi "Isi hasil" atau "Ubah hasil". Pelatihan yang belum diisi bertuliskan "Belum diisi", bukan 0.
3. Mitra dan lokasi: kolom Mitra, Wilayah, Jumlah pelaksanaan, Status aktif. Buat juga panel samping "Tambah mitra": nama mitra dan wilayah, dengan tombol "Simpan mitra" dan "Batal". Jangan meminta nama atau nomor ponsel narahubung.
4. Pegawai: kolom Nama, NIP, Unit atau tim, Status akun. Isi nama dengan "[Nama pegawai 1]" dan seterusnya, dan NIP selalu tersamar, misalnya "1234**********5678". Tombol "Tambah pegawai" dan "Impor CSV". Nama pegawai membuka detail pegawai.

Buat juga layar Detail pegawai untuk "[Nama pegawai 1]": NIP tersamar, unit atau tim, status akun, lalu bagian "Kepanitiaan TA 2026" yang mengikuti pemilih tahun anggaran di topbar. Isinya tabel dengan kolom Tanggal periode, Lokasi, Mode, Pelatihan, Status, dikelompokkan menjadi Akan datang, Berjalan, dan Selesai:
- Berjalan: Kab. Jepara, 4–8 Mei 2026, Luring, GTA · VD, KDD · PDAI, KDD · Affiliate marketing.
- Selesai: BKD DIY, 27–30 April 2026, Luring, GTA · PAIP, GTA · AICC, GTA · FPDM.
- Akan datang: "Belum ada penugasan".
Lokasi berupa tautan ke Detail pelaksanaan. Jangan menampilkan skor, peringkat, atau peringatan beban kerja. Keadaan kosong: "Belum ada kepanitiaan pada TA 2026."
```

## Prompt 10: Penetapan Rencana, SPF, dan Pelatihan Mandiri

```text
Buat tiga layar SIMAPEL berdasarkan layar Detail pelaksanaan, dengan gaya yang sama.

1. Rencana menunggu penetapan. Status rencana "Diajukan". Di kepala halaman ada tombol "Tetapkan rencana" dan "Kembalikan". Tampilkan dialog "Kembalikan rencana" yang terbuka, dengan isian wajib "Catatan perbaikan". Tampilkan juga varian "Dikembalikan" yang memuat catatan itu dan tombol "Perbaiki rencana". Status rencana: Draf, Diajukan, Ditetapkan, Dikembalikan. Bukti tetap dapat diisi sebelum rencana ditetapkan.

2. Panel samping "Perbarui SPF" di atas pelaksanaan SMK Negeri 3 Semarang, dengan status Draft terpilih. SPF adalah Surat Permohonan Fasilitasi kepada mitra. Isian: mitra penerima, pembuat SPF (dipilih dari data pegawai), status (Belum dibuat, Draft, Selesai, Terkirim), dan tautan surat. Tombol "Simpan SPF" dan "Batal". Pelaksanaan dengan beberapa mitra menampilkan satu baris SPF per mitra.

3. Detail pelaksanaan mandiri: "SMK Negeri 3 Semarang", "Periode 21 April–27 Mei 2026", mode Mandiri, status Berjalan, dua pelatihan DTA, masing-masing "2 dari 6 lengkap". Bukti: SPF, ST Panitia, Silabus, BA Peserta, SK Peserta, ST Peserta, lalu Laporan yang belum dihitung. Bukti katering, bukti penginapan, tempat, dan penyedia tidak tampil sama sekali. SPF berstatus Draft, ST Panitia dan Silabus Ada, lainnya Belum ada. Panitia daerah juga tidak tampil. Buat varian terpisah ketika SK Peserta diisi lebih dahulu: "3 dari 6 lengkap", dengan pemberitahuan netral "SK Peserta sudah ada, BA Peserta belum ada."
```

## Prompt 11: Masuk dan Menu Akun

```text
Buat layar berikut dengan gaya yang sama:

1. Masuk: nama SIMAPEL sebagai teks, "BLSDM Komdigi Yogyakarta", isian "NIP" dengan contoh isian "Masukkan 18 digit NIP", isian "Kata sandi" dengan contoh isian "Masukkan kata sandi" dan tombol ikon "Tampilkan kata sandi", tombol "Masuk". Label tetap terlihat di atas isian. Satu panel putih di atas latar #f5f8fc, tanpa gambar, tanpa slogan, dan tanpa tautan pendaftaran. Varian galat: "NIP atau kata sandi tidak sesuai.", dengan isian NIP "000000000000000000".
2. Menu akun dalam keadaan terbuka di topbar: Keamanan akun, Tahun anggaran dan akademi, Daftar bukti standar, Log audit, Keluar.
3. Log audit: tabel Waktu, Pengguna, Aksi, Objek, dengan penyaring tanggal dan aksi. Pengguna ditulis "Super Admin". Data tidak dapat diubah atau dihapus.
4. Daftar bukti standar: tabel Nama bukti, Jenis, Berlaku untuk (pelaksanaan atau pelatihan), Luring, Daring atau mandiri, Urutan, dan aksi "Ubah". Jenis memakai pilihan tetap: ST, SK, BA, Katering, Penginapan, Laporan, Lainnya. Di samping judul ada tombol "Tambah bukti standar". Keterangan singkat: "Perubahan hanya berlaku untuk pelaksanaan dan pelatihan baru." Isi: ST Panitia, Bukti katering, Bukti penginapan, BA Peserta, SK Peserta, ST Peserta, Laporan. Bukti katering dan Bukti penginapan "Tidak dibuat" untuk daring atau mandiri. Laporan "Wajib setelah selesai". Bukti lainnya "Wajib".
5. Tahun anggaran dan akademi. Kiri: daftar tahun anggaran dengan statusnya, yaitu TA 2027 "Persiapan" dan TA 2026 "Aktif", serta tombol "Tambah tahun anggaran". Kanan: rincian tahun yang terpilih, berisi batas onboarding dan tabel akademi dengan kolom Singkatan, Nama lengkap, Dipakai pelatihan, Status, dan tombol "Tambah akademi". Nama lengkap bertuliskan "Belum diisi".
   Buat tiga keadaan:
   - TA 2027 terpilih, dengan hari ini 15 Desember 2026: keterangan "Dibuat otomatis pada 15 Desember 2026. Akademi disalin dari TA 2026. Periksa sebelum mengaktifkan." dan tombol utama "Aktifkan TA 2027". Akademi DTA, KDD, GTA, masing-masing dipakai 0 pelatihan.
   - TA 2026 terpilih: DTA dipakai 3 pelatihan, KDD 2, GTA 4. Akademi yang sudah dipakai hanya punya aksi "Ubah" dan "Nonaktifkan", tanpa "Hapus".
   - Kosong: "Belum ada tahun anggaran. Tambahkan TA dan akademinya untuk mulai menyusun jadwal." dengan satu tombol "Tambah tahun anggaran".
   Buat juga panel samping "Tambah akademi": singkatan, nama lengkap, tombol "Simpan akademi" dan "Batal".
   Buat juga panel samping "Tambah tahun anggaran", dengan tombol "Simpan tahun anggaran" dan "Batal", serta kalimat "Tahun anggaran baru berstatus Persiapan sampai Anda mengaktifkannya." Tiga keadaan:
   - Daftar hanya berisi TA 2026. Isian Tahun 2027, Batas onboarding (% modul) 90 dengan keterangan "Terisi dari TA 2026 dan dapat diubah.", dan Salin akademi dari "TA 2026" atau "Tanpa menyalin", dengan keterangan "Akademi aktif yang disalin: DTA, KDD, GTA."
   - Galat: Tahun 2026, dengan pesan "TA 2026 sudah ada." di bawah isian.
   - Tahun pertama: Tahun dan Batas onboarding kosong, tanpa pilihan salin, dengan kalimat "Tambahkan akademinya setelah tahun anggaran disimpan."
   Buat satu varian bagian atas Dasbor pada 4 Mei 2026 dengan pemilih tahun anggaran terbuka: "TA 2026" terpilih, lalu tautan "Kelola tahun anggaran".
6. Pengingat di bagian atas Dasbor, dengan hari ini 4 Januari 2027: "TA 2027 belum aktif. Periksa akademinya, lalu aktifkan." dengan tautan "Periksa TA 2027". Tampilkan bagian atas Dasbor saja.
7. Peringatan tutup buku di Dasbor, di atas "Perlu tindakan". Tampilkan bagian atas Dasbor saja, dengan latar kuning #fef3c7 dan teks #854d0e. Khusus varian ini, pelatihan Kab. Jepara sudah Selesai sehingga Laporan ikut dihitung.
   - Hari ini 5 Desember 2026: judul "Bukti 3 pelatihan belum lengkap", keterangan "Lengkapi paling lambat 15 Desember 2026, 10 hari lagi." Di bawahnya tiga baris: GTA · VD "5 dari 9 lengkap", kurang Bukti penginapan, SK Peserta, ST Peserta, Laporan; KDD · PDAI "4 dari 9 lengkap", kurang Bukti penginapan, BA Peserta, SK Peserta, ST Peserta, Laporan; KDD · Affiliate marketing "7 dari 9 lengkap", kurang Bukti penginapan dan Laporan. Setiap baris punya aksi "Lengkapi bukti".
   - Hari ini 18 Desember 2026: isinya sama, dengan keterangan "Batas tutup buku 15 Desember 2026 sudah lewat. Bukti masih dapat dilengkapi."
   - Bila semua bukti sudah lengkap, peringatan tidak tampil.
```

## Prompt 12: Memuat, Galat, dan Konfirmasi

```text
Buat keadaan berikut dengan gaya yang sama:

1. Memuat: Dasbor dan layar daftar Pelatihan, dengan teks "Memuat pelatihan…" dan kerangka baris yang ukurannya sama dengan isi aslinya, tanpa kilau berulang.
2. Gagal memuat: di dalam panel yang gagal saja, "Data pelatihan gagal dimuat. Periksa koneksi, lalu coba lagi." dengan tombol "Muat ulang". Bagian lain tetap dapat dipakai.
3. Berhasil disimpan: pemberitahuan "Tautan BA Peserta tersimpan." di atas isi halaman, dengan tombol tutup.
4. Konfirmasi hapus: dialog "Hapus Bukti katering hari ke-2?" dengan penjelasan "Tautannya ikut terhapus dari SIMAPEL. Berkas aslinya tidak terhapus." Tombol "Hapus bukti" dan "Batal".
5. Perubahan belum disimpan: dialog "Tinggalkan halaman tanpa menyimpan?" dengan tombol "Tetap di halaman" dan "Tinggalkan".
6. Tautan salah: pesan di bawah isian, "Tautan harus diawali https://."
7. Tidak punya akses: "Anda tidak memiliki akses ke halaman ini." dengan tautan "Kembali ke Dasbor".
```

## Prompt 13: Panel Perlu Tindakan

```text
Buat panel yang terbuka dari lonceng di topbar, dengan gaya dan data contoh yang sama. Lebarnya 400px di kanan, di atas Dasbor yang diredupkan. Judul "Perlu tindakan", keterangan "12 tindakan, TA 2026", dan tombol tutup. Isinya dikelompokkan dan dapat digulir; setiap baris memuat nama pelatihan, lokasi, masalah, dan satu aksi:
- "BA, SK, dan ST Peserta" (4), aksi "Lengkapi bukti": GTA · VD (SK dan ST, "Dimulai hari ini"), KDD · PDAI (BA, SK, dan ST, "Dimulai hari ini"), DTA · Computer Operator Technician dan DTA · Junior Graphic Designer (BA, SK, dan ST, "Dimulai 27 April 2026"). Semuanya berlabel "Perlu dilengkapi".
- "SPF" (1), aksi "Perbarui SPF": SMK Negeri 3 Semarang, "SPF belum terkirim".
- "Bukti lain" (4), aksi "Lengkapi bukti": Kab. Jepara "Bukti penginapan belum ada"; GTA · PAIP, GTA · AICC, dan GTA · FPDM di BKD DIY "Laporan belum ada".
- "Hasil peserta" (3), aksi "Isi hasil": GTA · PAIP, GTA · AICC, dan GTA · FPDM di BKD DIY "Hasil peserta belum diisi".

Jangan menambahkan "Tandai sudah dibaca", waktu kirim, atau tab. Panel dapat ditutup dengan Escape, dan fokus kembali ke lonceng.

Buat dua varian: panel kosong di atas Dasbor keadaan kosong, dengan lonceng tanpa angka dan teks "Tidak ada yang perlu ditindaklanjuti."; dan versi ponsel 390px sebagai halaman penuh dengan tombol "Tutup".
```

## Koreksi Hasil Ketujuh

Koreksi sampai R13 sudah diterapkan dan tersimpan di riwayat Git. Kirim R14 saja. Prompt 0 tidak perlu ditempel lagi.

### R14: Lonceng dan Urutan Dasbor

```text
Tambahkan lonceng "Perlu tindakan" di topbar dan susun ulang Dasbor. Ubah hanya layar yang disebutkan. Jangan menambah pelatihan, tautan, atau angka lain.

Lonceng:
- Tombol ikon lonceng di topbar, di antara pemilih tahun anggaran dan menu Super Admin. Ukuran minimal 44px, ikon putih, dan nama untuk pembaca layar "Perlu tindakan, 12 tindakan".
- Jumlah tindakan tertulis di sudut ikon, berwarna #854d0e di atas #fef3c7. Jangan memakai merah, titik tanpa angka, atau animasi. Bila tidak ada tindakan, angkanya tidak tampil.

Ubah empat layar ini:

1. Dasbor, Senin, 4 Mei 2026. Lonceng berisi angka 12. Urutan bagian dari atas:
   a. "Perlu tindakan", hanya tiga baris: GTA · VD, KDD · PDAI, dan DTA · Computer Operator Technician, dengan isi yang sama seperti sekarang. Di bawahnya tautan "Lihat semua tindakan (12)", yang membuka panel lonceng.
   b. Baris penyaring.
   c. "Pelaksanaan minggu ini".
   d. "Pendaftaran berlangsung".
   e. "Sedang berjalan" dan "Capaian PK 2026".
   f. "Pelatihan selesai".
   Isi bagian b sampai f tidak berubah.

2. Dasbor ponsel, lebar 390px: urutan dan isi "Perlu tindakan" sama dengan nomor 1. Lonceng berada di antara nama SIMAPEL dan pemilih tahun anggaran. Topbar tetap satu baris tanpa geser mendatar.

3. Dasbor Rabu, 29 April 2026. Lonceng berisi angka 5. "Perlu tindakan" berisi tiga baris: dua baris Kab. Jepara yang sudah ada, lalu "BA, SK, dan ST Peserta belum ada", DTA · Computer Operator Technician, SMK Negeri 3 Semarang, "Dimulai 27 April 2026", label "Perlu dilengkapi", aksi "Lengkapi bukti". Tautannya "Lihat semua tindakan (5)". "Pendaftaran berlangsung" tidak berubah.

4. Dasbor Jumat, 1 Mei 2026. Lonceng berisi angka 11. Tambahkan baris ketiga yang sama seperti nomor 3. Tautannya "Lihat semua tindakan (11)". "Pendaftaran berlangsung" tidak berubah.

Buat tiga layar baru:

5. "Perlu tindakan (Panel terbuka)". Dasarnya Dasbor nomor 1. Panel samping selebar 400px di kanan, di atas halaman yang diredupkan, dengan judul "Perlu tindakan", keterangan "12 tindakan, TA 2026", dan tombol tutup. Isinya dikelompokkan, dan daftarnya dapat digulir:
   - "BA, SK, dan ST Peserta" (4): GTA · VD, "SK dan ST Peserta belum ada", "Dimulai hari ini". KDD · PDAI, "BA, SK, dan ST Peserta belum ada", "Dimulai hari ini". DTA · Computer Operator Technician dan DTA · Junior Graphic Designer, masing-masing "BA, SK, dan ST Peserta belum ada", "Dimulai 27 April 2026". Semuanya berlabel "Perlu dilengkapi" dengan aksi "Lengkapi bukti".
   - "SPF" (1): SMK Negeri 3 Semarang, "SPF belum terkirim", aksi "Perbarui SPF".
   - "Bukti lain" (4): Kab. Jepara, "Bukti penginapan belum ada". GTA · PAIP, GTA · AICC, dan GTA · FPDM di BKD DIY, masing-masing "Laporan belum ada". Aksi "Lengkapi bukti".
   - "Hasil peserta" (3): GTA · PAIP, GTA · AICC, dan GTA · FPDM di BKD DIY, masing-masing "Hasil peserta belum diisi", aksi "Isi hasil".
   Setiap baris memuat nama pelatihan dan lokasinya. Jangan menambahkan "Tandai sudah dibaca", waktu kirim, atau tab.

6. "Perlu tindakan (Panel kosong)". Dasarnya Dasbor keadaan kosong. Lonceng tanpa angka. Isi panel: "Tidak ada yang perlu ditindaklanjuti." Jangan memakai ikon besar atau penanda "Data contoh".

7. "Perlu tindakan (Ponsel)". Lebar 390px, satu halaman penuh dengan judul "Perlu tindakan", isi yang sama seperti nomor 5, dan tombol "Tutup".

Panel dapat ditutup dengan Escape, dan fokus kembali ke lonceng.
```

## Prompt Perbaikan Umum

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

Stitch tidak menjalankan aturan antislop secara otomatis, jadi setiap layar diperiksa dengan daftar ini.

Alur bisnis:

- [ ] Pelatihan yang beririsan terbaca jelas dan tidak tampil sebagai galat.
- [ ] Tanggal periode, tanggal pendaftaran, dan tanggal pelaksanaan memakai label masing-masing.
- [ ] Peringatan BA, SK, dan ST Peserta tampil sejak H-3 hari kerja dan menyebut bukti yang belum ada.
- [ ] Jumlah pada lonceng sama dengan isi panelnya, dan tindakan hilang setelah diselesaikan, bukan setelah dibaca.
- [ ] Kalender minggu ini terlihat tepat di bawah tiga tindakan teratas dan penyaring.
- [ ] Pendaftaran berlangsung menampilkan tanggal tutup dan sisa hari, dan punya keadaan kosong.
- [ ] Panjang batang linimasa sesuai dengan jumlah hari pelatihan.
- [ ] Kelengkapan menyebutkan bukti yang kurang, bukan hanya persentase.
- [ ] Bukti tingkat pelaksanaan berstatus sama pada semua pelatihan di dalamnya, dan jumlah kelengkapannya cocok.
- [ ] Bukti pertanggungjawaban dapat ditambah dengan nama bebas.
- [ ] BA, SK, dan ST Peserta tampil berurutan dan tidak terkunci.
- [ ] Setiap kolom berkas jadwal punya tempat di layar, sesuai Tabel 15 di alur bisnis.
- [ ] Target PK dapat menampilkan jumlah dan persentase.
- [ ] Layar pelatihan mandiri tidak meminta katering atau penginapan.
- [ ] Diagram donat menampilkan label dan jumlah tanpa perlu disorot, dan cakupan datanya disebutkan.
- [ ] Peringatan tutup buku menyebutkan sisa hari dan bukti yang kurang pada tiap pelatihan.
- [ ] Tahun anggaran dapat ditambah manual dari menu akun, pemilih tahun anggaran, dan dasbor kosong.
- [ ] Pilihan akademi mengikuti tahun anggaran, dan tahun anggaran terisi dari tanggal mulai.
- [ ] Angka 0 dan "Belum diisi" dibedakan; persentase tidak tampil bila belum dapat dihitung.

Isi dan teks:

- [ ] Tidak ada NIP utuh, termasuk di isian layar masuk.
- [ ] Tidak ada nama orang, pelatihan, indikator, tautan, tren, atau angka di luar data contoh.
- [ ] Data yang sama bernilai sama di semua layar, termasuk versi ponsel.
- [ ] Tidak ada tanda pisah panjang (em dash), dan tidak ada kalimat yang menjelaskan desainnya.
- [ ] Tanggal memakai format "4 Mei 2026".

Tampilan dan aksesibilitas:

- [ ] Bagian terpenting terlihat penuh dan tidak tertutup panel.
- [ ] Tidak ada empat kartu statistik seragam, lencana di atas judul, titik status hias, atau panah hias.
- [ ] Status terbaca tanpa mengandalkan warna, dan kontras teks minimal 4,5:1.
- [ ] Setiap tombol, menu, dan item navigasi punya tujuan.
- [ ] Semua aksi dapat dijalankan dengan papan ketik, dan garis fokusnya terlihat.
- [ ] Setiap layar data punya keadaan kosong, memuat, dan galat.
- [ ] Pada lebar 390px tidak ada geser mendatar, dan tombol tetap tidak menutupi isian.

## Perlu Konfirmasi

Usulan berikut muncul dari tinjauan dan belum diputuskan pemilik proyek:

- **Gabung ke pelaksanaan.** Bagian waktu, lokasi, petugas, dan logistik mengikuti pelaksanaan yang sudah ada dan tidak dapat diubah dari formulir ini.
- **Diagram kelulusan.** "Belum lulus" dihitung dari *onboarding* dikurangi lulus, mengikuti rumus persentase lulus (B7).
- **Menu akun.** Tahun anggaran dan akademi, Daftar bukti standar, dan Log audit ditempatkan di menu akun, bukan di navigasi kiri.
- **Peringatan setelah tutup buku.** Peringatan bukti tetap tampil setelah 15 Desember sampai buktinya lengkap.
- **Status "Terlambat".** Tidak dipakai pada tiap dokumen sampai tenggat BA, SK, dan ST per akademi ditetapkan (T5 di [alur bisnis](../proses-bisnis/alur-bisnis-baru.md#9-perlu-konfirmasi)).
