# Prompt Desain SIMAPEL untuk Stitch

- Status: **rancangan, menunggu tinjauan pemilik proyek**
- Tanggal: 25 Desember 2026, direvisi 26 Desember 2026 setelah meninjau hasil Stitch pertama
- Acuan: [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md)

Dokumen ini berisi teks siap salin untuk Stitch, alat perancang antarmuka dari Google.

## Cara Memakai

Untuk **proyek Stitch yang sudah ada**, kirim bagian [Koreksi Hasil Pertama](#koreksi-hasil-pertama) secara berurutan: K0 lebih dulu, lalu K1 sampai K8 pada layar yang disebutkan. Setelah itu, lanjutkan dengan Prompt 9 sampai Prompt 12 untuk layar yang belum ada.

Untuk **proyek Stitch baru**:

1. Buat proyek dengan mode web atau desktop.
2. Tempel **Prompt 0** bersama **Prompt 1** sebagai pesan pertama.
3. Kirim Prompt 2 sampai Prompt 12 satu per satu, agar hasil tiap layar mudah dikoreksi. Bagian koreksi tidak diperlukan karena isinya sudah masuk ke prompt.
4. Periksa setiap layar dengan daftar di [Pemeriksaan Hasil](#pemeriksaan-hasil).

Jangan menempelkan nama pegawai, NIP, daftar peserta, atau tautan dokumen asli ke Stitch, karena isinya diproses layanan di luar SIMAPEL.

Tema baru memakai latar terang, warna utama biru `#104e98`, dan font Poppins, sesuai arahan pemilik proyek. Biru ini sama dengan warna topbar [lms.sdmdigital.id](https://lms.sdmdigital.id/), diperiksa pada 25 Desember 2026. Tema ini menggantikan tema gelap versi 0.1.0. Hal yang perlu diperhatikan saat dibangun:

- Seluruh pasangan warna teks di Prompt 0 sudah dihitung dan mencapai kontras minimal 4,5:1.
- Berkas font Poppins dan ikon disimpan di server SIMAPEL, bukan dimuat dari layanan luar, agar kebijakan keamanan konten (CSP) tidak perlu dilonggarkan. Hasil Stitch memuat Tailwind, Poppins, dan Material Symbols dari layanan luar.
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
- Hijau (#166534 di atas #dcfce7) untuk lengkap, kuning (#854d0e di atas #fef3c7) untuk perlu perhatian, merah (#991b1b di atas #fee2e2) hanya untuk galat. Jangan memakai status "Terlambat". Bukti yang belum lengkap menjelang tutup buku memakai kuning. Status selalu disertai teks, tidak hanya warna.
- Font Poppins. Isi 14px berat 400, tabel 13px, label 13px berat 500, judul bagian 18px berat 600, judul halaman 26px berat 600. Jarak baris isi 1,6. Angka dalam tabel rata kanan.
- Radius 8px untuk tombol dan isian, 12px untuk panel. Permukaan datar dengan garis tipis; bayangan hanya untuk panel samping dan dialog.

Navigasi kiri, dikelompokkan:
- Kerja harian: Dasbor, Kalender pelaksanaan, Pelatihan
- Capaian: Hasil peserta, Target PK
- Data: Mitra dan lokasi, Pegawai
Setiap label navigasi muat dalam satu baris. Latar navigasi putih dengan garis pemisah di kanan. Item aktif ditandai dengan latar biru muda, teks biru, dan huruf lebih tebal. Topbar biru memuat nama SIMAPEL di kiri, lalu pemilih tahun anggaran (TA 2026) dan menu akun di kanan. Judul halaman berada di area isi, di bawah topbar.

Menu akun berisi: Keamanan akun, Tahun anggaran dan akademi, Daftar objek bawaan, Log audit, Keluar.

Hindari: gradasi ungu atau biru, efek kaca, cahaya neon, emoji, ilustrasi hias, foto orang, garis warna di sisi kiri kartu, deretan empat kartu statistik yang seragam, persentase naik-turun tanpa pembanding, dan nama orang karangan. Hindari juga lencana kecil di atas judul, titik status hias, panah hias pada tombol, dan animasi yang berulang.

Ikon: hanya bila membantu mengenali menu atau aksi, dan selalu disertai teks. Tombol yang hanya berisi ikon (tutup, menu baris) punya nama yang dapat dibaca pembaca layar.

Teks: jangan memakai tanda pisah panjang (em dash) di mana pun, termasuk judul tab; pakai koma, titik, atau titik tengah. Jangan menampilkan penjelasan tentang desainnya, misalnya "batang beririsan bersusun paralel" atau "menu tiap baris: ubah, hapus". Tanggal ditulis "4 Mei 2026", juga di dalam isian; jangan memakai format 05/04/2026. Tulis singkatan tema (VD, PDAI, PAIP, AICC, FPDM) apa adanya, jangan dipanjangkan.

Aksesibilitas: kontras teks minimal 4,5:1, garis fokus papan ketik terlihat jelas, target klik minimal 44px, setiap isian punya label tetap. Baris tabel yang membuka panel memuat tombol atau tautan di dalamnya, supaya dapat dibuka dengan papan ketik. Panel samping dan dialog dapat ditutup dengan Escape. Kotak centang berbentuk persegi, pilihan tunggal berbentuk bulat.

Perilaku: setiap tombol dan menu punya tujuan atau aksi yang jelas. Bila tidak ada, jangan ditampilkan.

Satu layar hanya punya satu tombol utama berwarna biru penuh, kecuali tombol simpan di dalam panel atau formulir yang sedang terbuka.

Data contoh. Pakai data ini di semua layar dan jangan menambah pelatihan, lokasi, indikator, tautan, atau angka lain:
- Hari ini: Senin, 4 Mei 2026.
- TA 2026: Aktif, akademi DTA, KDD, GTA, batas onboarding 90% modul. TA 2027 belum dibuat, kecuali pada layar yang memintanya.
- Kab. Jepara, 4–8 Mei 2026, Luring, mitra Dinas Kominfo Kab. Jepara, Jawa Tengah:
  - GTA · VD, 4–7 Mei, Berjalan, 5 dari 8 lengkap. Belum ada: Bukti penginapan, SK Peserta, ST Peserta.
  - KDD · PDAI, 4 Mei, Berjalan, 4 dari 8 lengkap. Belum ada: Bukti penginapan, BA Peserta, SK Peserta, ST Peserta.
  - KDD · Affiliate marketing, 4 Mei, Berjalan, 7 dari 8 lengkap. Belum ada: Bukti penginapan.
- BKD DIY, 27–30 April 2026, Luring, DIY: GTA · PAIP (27–30 April), GTA · AICC (28–30 April), GTA · FPDM (28–30 April). Ketiganya Selesai dan hasilnya belum diisi.
- SMK Negeri 3 Semarang, 27 April–27 Mei 2026, Mandiri, Jawa Tengah: DTA · Computer Operator Technician dan DTA · Junior Graphic Designer. Keduanya Berjalan, 2 dari 6 lengkap. Belum ada: SPF, BA Peserta, SK Peserta, ST Peserta.
- SMK Muhammadiyah Pakem, DIY: DTA · Assistant Web Developer, Dasar, Selesai. Ini satu-satunya pelatihan yang hasilnya terisi: pendaftar 51 (L 40, P 11), diterima 50 (L 39, P 11), onboarding 50 (L 39, P 11), lulus 50 (L 39, P 11).
- Objek tingkat pelaksanaan (SPF, ST Panitia, Bukti katering, Bukti penginapan) berlaku untuk semua pelatihan di dalamnya, jadi statusnya sama pada setiap pelatihan.
- Target PK 2026 belum diisi.

Bila data yang diperlukan tidak ada di atas, tulis "Belum diisi". Angka 0 berarti benar-benar nol, jadi jangan dipakai sebagai pengganti data kosong. Beri penanda kecil "Data contoh" pada layar yang memakai data ini, dan jangan pada layar keadaan kosong.
```

## Prompt 1: Dasbor

```text
Buat layar Dasbor SIMAPEL. Layar ini menjawab dua pertanyaan: pelatihan mana yang perlu ditindaklanjuti sekarang, dan sejauh mana target Perjanjian Kinerja (PK) tercapai.

Baris penyaring: periode, akademi, wilayah (DIY, Jawa Tengah, Bali), mode (luring, daring, mandiri). Keempatnya terlihat penuh.

Buat dua varian. Varian A: tanpa panel samping, dan semua bagian terlihat penuh. Varian B: panel samping terbuka.

Susunan varian A dari atas:

1. "Perlu tindakan", bagian yang paling menonjol, selebar halaman. Daftar berisi masalah, pelatihan atau pelaksanaan, dan satu aksi. Isinya:
   - "SPF belum terkirim", SMK Negeri 3 Semarang, aksi "Perbarui SPF"
   - "BA Peserta belum ada", KDD · PDAI, Kab. Jepara, aksi "Isi tautan"
   - "Hasil peserta belum diisi", GTA · PAIP, BKD DIY, aksi "Isi hasil"
   Di bawahnya ada tautan "Lihat semua tindakan". Tidak perlu lencana status, karena seluruh isi daftar memang perlu ditindaklanjuti.

2. "Pelaksanaan minggu ini", selebar halaman. Linimasa Senin 4 Mei sampai Minggu 10 Mei, baris dikelompokkan per lokasi, dengan tombol sebelumnya, berikutnya, dan pilihan Minggu atau Bulan.
   - Kab. Jepara: "GTA · VD" tepat empat kolom (Senin sampai Kamis); "KDD · PDAI" dan "KDD · Affiliate marketing" masing-masing tepat satu kolom (Senin).
   - SMK Negeri 3 Semarang: dua batang DTA selebar tujuh kolom, dengan tanda bahwa batang berlanjut sebelum dan sesudah minggu ini.
   Panjang batang selalu sama dengan jumlah harinya. Bila teks tidak muat, letakkan teks di sebelah kanan batang; jangan memanjangkan batang.

3. Dua kolom. Kiri, lebih lebar: "Sedang berjalan", tabel dengan kolom Pelatihan, Lokasi, Tanggal, Kelengkapan, berisi lima pelatihan yang berjalan. Kolom Kelengkapan memuat "5 dari 8 lengkap" dan batang kecil. Nama pelatihan berupa tombol untuk membuka panel. Kanan: "Capaian PK 2026" dalam keadaan kosong, hanya berisi "Target PK 2026 belum diisi" dan tombol "Isi target PK". Jangan menampilkan nama indikator atau batang kosong.

4. "Pelatihan selesai", selebar halaman, dalam satu panel dan bukan kartu-kartu terpisah. Cakupan di bawah judul: "TA 2026. Hasil terisi pada 1 dari 4 pelatihan selesai". Isinya:
   - Diagram donat "Status pelatihan": Selesai 4, Berjalan 5. Di tengahnya tertulis "9 pelatihan".
   - Diagram donat "Kelulusan": Lulus 50, Belum lulus 0. Di tengahnya tertulis "100%", dan di bawahnya "50 lulus dari 50 onboarding".
   - Empat batang mendatar yang panjangnya sebanding dengan jumlahnya: Pendaftar 51 (L 40, P 11), Diterima 50 (L 39, P 11), Onboarding 50 (L 39, P 11), Lulus 50 (L 39, P 11).
   - Tabel per akademi dengan kolom Akademi, Selesai, Hasil terisi, Lulus, Persentase lulus. DTA: 1, 1, 50, 100%. GTA: 3, 0, "Belum diisi", "Belum dapat dihitung". KDD: 0, 0, "Belum ada", "Belum dapat dihitung".
   - Tautan "Isi hasil 3 pelatihan".
   Aturan donat: paling banyak lima bagian, datar tanpa efek 3D atau bayangan, tanpa animasi berulang. Bagian utama berwarna #104e98 dan bagian lain #7488a3, dipisahkan celah putih 2px. Setiap bagian punya label dan jumlah yang selalu terlihat, bukan hanya saat disorot. Bila belum ada hasil, donat Kelulusan diganti teks "Belum ada hasil peserta yang diisi".
   Buat satu varian kecil donat Kelulusan dengan angka uji 40 lulus dan 10 belum lulus (80%), khusus untuk memeriksa tampilan dua bagian.

Varian B: baris GTA · VD terpilih. Panel samping selebar 400px muncul di atas halaman yang diredupkan, dengan judul "GTA · VD", "Kab. Jepara, 4–7 Mei 2026", dan "5 dari 8 lengkap". Isi daftarnya sama persis dengan layar Detail pelaksanaan: SPF Terkirim, ST Panitia Ada, Bukti katering Ada, Bukti penginapan Belum ada, Silabus Ada, BA Peserta Ada, SK Peserta Belum ada, ST Peserta Belum ada, lalu Laporan "Diisi setelah pelatihan selesai". Objek yang belum ada punya aksi "Isi tautan". Di bawah panel ada tombol "Buka detail pelaksanaan".
```

## Prompt 2: Kalender Pelaksanaan

```text
Buat layar Kalender pelaksanaan SIMAPEL dengan gaya yang sama.

Tampilan bulan berbentuk linimasa untuk rentang 13 April sampai 31 Mei 2026: sumbu mendatar tanggal, baris per lokasi. Setiap kolom mewakili tepat satu minggu (Senin sampai Minggu) dengan lebar sama, jadi ada tujuh kolom: 13–19 April, 20–26 April, 27 April–3 Mei, 4–10 Mei, 11–17 Mei, 18–24 Mei, 25–31 Mei. Setiap lokasi dapat dibuka untuk menampilkan pelatihan di dalamnya.

Panjang dan posisi batang mengikuti tanggalnya dalam hitungan hari. Pelatihan satu hari memakai seperujuh lebar kolom. Bila teks tidak muat, letakkan di sebelah kanan batang; jangan memanjangkan batang.

Isi:
- Kab. Jepara: GTA · VD (4–7 Mei), KDD · PDAI (4 Mei), KDD · Affiliate marketing (4 Mei). Pendaftaran 13–24 April dan 25–30 April.
- BKD DIY: GTA · PAIP (27–30 April), GTA · AICC (28–30 April), GTA · FPDM (28–30 April). Pendaftaran 13–24 April.
- SMK Negeri 3 Semarang: DTA · Computer Operator Technician dan DTA · Junior Graphic Designer (27 April–27 Mei). Pendaftaran 13–24 April.

Masa pendaftaran tampil sebagai batang tipis bergaris tepi, masa pelatihan sebagai batang penuh. Keterangan simbol cukup "Pendaftaran", "Pelatihan", dan "Hari ini, 4 Mei 2026". Akademi dibedakan dengan teks pada batang, bukan hanya warna. Teks tidak tertimpa garis hari ini.

Sediakan tombol sebelumnya, "Hari ini", dan berikutnya di samping judul rentang; pilihan Minggu, Bulan, dan Daftar; penyaring akademi, wilayah, dan mode; serta tombol utama "Tambah pelaksanaan".

Klik batang menampilkan ringkasan di dekat batang itu: GTA · VD, tanggal 4–7 Mei 2026, tempat Kab. Jepara, level "Belum diisi", status "Berjalan", kelengkapan "5 dari 8 lengkap", dan tautan "Buka detail". Status memakai salah satu dari: Akan datang, Pendaftaran, Berjalan, Selesai, Dibatalkan. Jangan memakai "Perlu perhatian" sebagai status pelatihan.
```

## Prompt 3: Detail Pelaksanaan dan Pertanggungjawaban

```text
Buat layar Detail pelaksanaan SIMAPEL dengan gaya yang sama.

Kepala halaman: "Kab. Jepara, 4–8 Mei 2026", mitra, mode Luring, status Berjalan, tombol "Ubah" dan "Tambah pelatihan".

Kolom kiri: daftar tiga pelatihan di pelaksanaan ini (GTA VD, KDD PDAI, KDD Affiliate marketing) dengan tanggal dan kelengkapan sesuai data contoh. GTA · VD terpilih.

Kolom kanan: "Pertanggungjawaban". Isinya daftar objek; setiap objek punya nama bebas dan satu tautan bukti. Ringkasan di atasnya: "5 dari 8 lengkap. Belum ada: Bukti penginapan, SK Peserta, ST Peserta".

Kelompok "Berlaku untuk seluruh pelaksanaan": SPF, ST Panitia, Bukti katering, Bukti penginapan. Baris SPF menampilkan mitra penerima dan statusnya (Belum dibuat, Draft, Selesai, atau Terkirim); satu pelaksanaan dapat memiliki lebih dari satu SPF. Pada contoh ini SPF berstatus Terkirim.
Kelompok "Khusus pelatihan ini": Silabus, lalu BA Peserta, SK Peserta, ST Peserta, dan Laporan. Tampilkan BA, SK, dan ST sebagai tiga langkah bernomor yang berurutan; BA sudah ada, SK dan ST belum. Ketiganya tetap dapat diisi kapan saja, jadi jangan tampilkan langkah yang terkunci. Laporan bertuliskan "Diisi setelah pelatihan selesai" dan belum dihitung. Susunan kolom baris Laporan sama dengan baris lain.

Setiap baris memuat nama objek, status (Ada, Belum ada, Tidak berlaku), dan aksi "Buka tautan" atau "Isi tautan". Jenis objek (ST, SK, BA, Katering, Penginapan, Laporan, Lainnya) tidak perlu ditulis bila sudah terbaca dari namanya; cukup muncul di formulir.

Di bawah daftar ada tombol "Tambah objek". Tampilkan formulirnya dalam keadaan terbuka: Nama objek (contoh isian "Bukti katering hari ke-2"), Jenis, Berlaku untuk (seluruh pelaksanaan atau pelatihan ini), Tautan bukti (contoh "https://"), kotak centang "Wajib untuk kelengkapan", tombol "Simpan objek" dan "Batal".

Tombol tiga titik pada tiap baris membuka menu: Ubah, Tandai tidak berlaku, Hapus. Tampilkan satu menu dalam keadaan terbuka, dan jangan menulis isi menu sebagai keterangan di halaman. Buat juga dialog "Tandai tidak berlaku" dengan isian wajib "Alasan". Bukti berupa tautan; jangan buat area unggah berkas.

Di bagian bawah halaman, tampilkan informasi tempat, panitia balai (nama berupa tautan ke detail pegawai, ditulis "[Nama pegawai 1]" dan "[Nama pegawai 2]"), jumlah panitia daerah, serta penyedia katering dan penginapan. Bukti katering sudah ada, jadi isi penyedia katering dengan "[Nama penyedia katering]".
```

## Prompt 4: Formulir Pelaksanaan dan Pelatihan

```text
Buat layar Tambah pelaksanaan SIMAPEL dengan gaya yang sama, berbentuk satu halaman dengan bagian yang jelas.

Bagian 1, Waktu dan lokasi: tahun anggaran (terisi otomatis dari tanggal mulai dan tidak diketik, tampil sebagai "TA 2026, mengikuti tanggal mulai"), mode (luring, daring, mandiri), mitra penerima SPF (dapat lebih dari satu), lokasi, wilayah, dan pemilih rentang tanggal dua bulan.

Pada pemilih tanggal, hari yang sudah memiliki pelaksanaan diberi tanda kecil dan jumlahnya: 27–30 April berisi 2, 1–3 Mei berisi 1, 4–8 Mei berisi 2, 9–27 Mei berisi 1. Setelah rentang 4–8 Mei dipilih, tampilkan panel informasi bernada netral: "Ada 1 pelaksanaan di lokasi dan tanggal yang beririsan", berisi nama pelaksanaan serta dua pilihan: "Gabung ke pelaksanaan ini" dan "Buat pelaksanaan terpisah". Ini informasi, bukan galat, jadi jangan memakai merah.

Pilihan "Buat pelaksanaan terpisah" yang terpilih pada layar ini. Buat varian kecil untuk "Gabung ke pelaksanaan ini": bagian 1 dan 3 berubah menjadi ringkasan yang tidak dapat diubah karena mengikuti pelaksanaan yang sudah ada, dan tombol utamanya menjadi "Tambahkan ke pelaksanaan".

Bagian 2, Pelatihan: daftar yang dapat ditambah. Tiap pelatihan memuat akademi (DTA, KDD, GTA), tema, level (Dasar, Menengah, Mahir), batch, tanggal, target peserta, JP, silabus (tautan), sertifikasi (Ada atau Tidak ada), dan zonasi (teks bebas). Tampilkan dua pelatihan, satu terbuka dan satu terlipat.

Di dalam pelatihan yang terbuka: "Gelombang pendaftaran" (tanggal buka, tanggal tutup, tautan) dan "Kuota per wilayah" (wilayah, jumlah). Keduanya dapat ditambah barisnya, dan jumlah kuota dihitung otomatis. Isian yang tidak ada di data contoh dibiarkan kosong; untuk tautan pakai contoh isian "https://". Bila gelombang ditutup setelah tanggal mulai, tampilkan pemberitahuan netral "Pendaftaran masih dibuka setelah pelatihan dimulai." tanpa menghalangi penyimpanan.

Bagian 3, Petugas dan logistik: panitia balai (dipilih dari data pegawai, tampilkan sebagai "[Nama pegawai 1]" dan "[Nama pegawai 2]"), jumlah panitia daerah, tempat, katering, penginapan. Tempat, panitia daerah, katering, dan penginapan hanya tampil untuk mode luring.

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

Sediakan kotak centang "Rincian L dan P tidak tersedia, isi total saja". Bagian sertifikasi (peserta sertifikasi, kompeten) hanya tampil bila pelatihan memiliki sertifikasi; pada contoh ini tertulis "Pelatihan ini tanpa sertifikasi".

Buat tiga varian lain:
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
- Urutan dasbor: Perlu tindakan, Sedang berjalan, Pelaksanaan minggu ini, Capaian PK, Pelatihan selesai. Kedua donat tersusun ke bawah, dan tabel per akademi menjadi baris bertumpuk.
- Linimasa berubah menjadi daftar per hari yang dikelompokkan per lokasi.
- Tabel berubah menjadi baris bertumpuk dengan label, tanpa geser mendatar.
- Setiap pelatihan di "Sedang berjalan" dapat dibuka, bukan hanya yang pertama.
- Daftar pertanggungjawaban tampil sebagai halaman penuh. Setiap objek tetap punya menu Ubah, Tandai tidak berlaku, dan Hapus.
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

1. Pelatihan: kolom Pelatihan (akademi dan tema), Status, Kelengkapan, Lokasi, Tanggal, Mode. Penyaring akademi, wilayah, mode, dan status. Urut dari tanggal terbaru.
2. Hasil peserta: tab "Perlu diisi" dan "Sudah diisi". Kolom Pelatihan, Lokasi, Tanggal, Pendaftar, Diterima, Onboarding, Lulus, Persentase lulus, dan aksi "Isi hasil" atau "Ubah hasil". Pelatihan yang belum diisi bertuliskan "Belum diisi", bukan 0.
3. Mitra dan lokasi: kolom Mitra, Wilayah, Jumlah pelaksanaan, Status aktif. Buat juga panel samping "Tambah mitra": nama mitra dan wilayah, dengan tombol "Simpan mitra" dan "Batal". Jangan meminta nama atau nomor ponsel narahubung.
4. Pegawai: kolom Nama, NIP, Unit atau tim, Status akun. Isi nama dengan "[Nama pegawai 1]" dan seterusnya, dan NIP selalu tersamar, misalnya "1234**********5678". Tombol "Tambah pegawai" dan "Impor CSV". Nama pegawai membuka detail pegawai.

Buat juga layar Detail pegawai untuk "[Nama pegawai 1]": NIP tersamar, unit atau tim, status akun, lalu bagian "Kepanitiaan TA 2026" yang mengikuti pemilih tahun anggaran di topbar. Isinya tabel dengan kolom Tanggal, Lokasi, Mode, Pelatihan, Status, dikelompokkan menjadi Akan datang, Berjalan, dan Selesai:
- Berjalan: Kab. Jepara, 4–8 Mei 2026, Luring, GTA · VD, KDD · PDAI, KDD · Affiliate marketing.
- Selesai: BKD DIY, 27–30 April 2026, Luring, GTA · PAIP, GTA · AICC, GTA · FPDM.
- Akan datang: "Belum ada penugasan".
Lokasi berupa tautan ke Detail pelaksanaan. Jangan menampilkan skor, peringkat, atau peringatan beban kerja. Keadaan kosong: "Belum ada kepanitiaan pada TA 2026."
```

## Prompt 10: Penetapan Rencana, SPF, dan Pelatihan Mandiri

```text
Buat tiga layar SIMAPEL berdasarkan layar Detail pelaksanaan, dengan gaya yang sama.

1. Rencana menunggu penetapan. Status rencana "Diajukan". Di kepala halaman ada tombol "Tetapkan rencana" dan "Kembalikan". Tampilkan dialog "Kembalikan rencana" yang terbuka, dengan isian wajib "Catatan perbaikan". Tampilkan juga varian "Dikembalikan" yang memuat catatan itu dan tombol "Perbaiki rencana". Status rencana: Draf, Diajukan, Ditetapkan, Dikembalikan.

2. Panel samping "Perbarui SPF". SPF adalah Surat Permohonan Fasilitasi kepada mitra. Isian: mitra penerima, status (Belum dibuat, Draft, Selesai, Terkirim), dan tautan surat. Tombol "Simpan SPF" dan "Batal". Pelaksanaan dengan beberapa mitra menampilkan satu baris SPF per mitra.

3. Detail pelaksanaan mandiri: "SMK Negeri 3 Semarang, 27 April–27 Mei 2026", mode Mandiri, status Berjalan, dua pelatihan DTA, masing-masing "2 dari 6 lengkap". Objek: SPF, ST Panitia, Silabus, BA Peserta, SK Peserta, ST Peserta, lalu Laporan yang belum dihitung. Bukti katering, bukti penginapan, tempat, dan penyedia tidak tampil sama sekali. Tampilkan satu contoh ketika SK Peserta diisi lebih dahulu, dengan pemberitahuan netral "SK Peserta sudah ada, BA Peserta belum ada."
```

## Prompt 11: Masuk dan Menu Akun

```text
Buat layar berikut dengan gaya yang sama:

1. Masuk: nama SIMAPEL sebagai teks, "BLSDM Komdigi Yogyakarta", isian "NIP" (18 digit) dan "Kata sandi", tombol "Masuk". Satu panel putih di atas latar #f5f8fc, tanpa gambar, tanpa slogan, dan tanpa tautan pendaftaran. Varian galat: "NIP atau kata sandi tidak sesuai."
2. Menu akun dalam keadaan terbuka di topbar: Keamanan akun, Tahun anggaran dan akademi, Daftar objek bawaan, Log audit, Keluar.
3. Log audit: tabel Waktu, Pengguna, Aksi, Objek, dengan penyaring tanggal dan aksi. Pengguna ditulis "Super Admin". Data tidak dapat diubah atau dihapus.
4. Daftar objek bawaan: tabel Nama objek, Jenis, Berlaku untuk (pelaksanaan atau pelatihan), Luring, Daring atau mandiri, Urutan. Keterangan singkat: "Perubahan hanya berlaku untuk pelaksanaan dan pelatihan baru." Isi: ST Panitia, Bukti katering, Bukti penginapan, BA Peserta, SK Peserta, ST Peserta, Laporan. Bukti katering dan Bukti penginapan "Tidak dibuat" untuk daring atau mandiri. Laporan "Wajib setelah selesai". Objek lainnya "Wajib".
5. Tahun anggaran dan akademi. Kiri: daftar tahun anggaran dengan statusnya, yaitu TA 2027 "Persiapan" dan TA 2026 "Aktif", serta tombol "Tambah tahun anggaran". Kanan: rincian tahun yang terpilih, berisi batas onboarding dan tabel akademi dengan kolom Singkatan, Nama lengkap, Dipakai pelatihan, Status, dan tombol "Tambah akademi". Nama lengkap bertuliskan "Belum diisi".
   Buat tiga keadaan:
   - TA 2027 terpilih, dengan hari ini 15 Desember 2026: keterangan "Dibuat otomatis pada 15 Desember 2026. Akademi disalin dari TA 2026. Periksa sebelum mengaktifkan." dan tombol utama "Aktifkan TA 2027". Akademi DTA, KDD, GTA, masing-masing dipakai 0 pelatihan.
   - TA 2026 terpilih: DTA dipakai 3 pelatihan, KDD 2, GTA 4. Akademi yang sudah dipakai hanya punya aksi "Ubah" dan "Nonaktifkan", tanpa "Hapus".
   - Kosong: "Belum ada tahun anggaran. Tambahkan TA dan akademinya untuk mulai menyusun jadwal." dengan satu tombol "Tambah tahun anggaran".
   Buat juga panel samping "Tambah akademi": singkatan, nama lengkap, tombol "Simpan akademi" dan "Batal".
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
4. Konfirmasi hapus: dialog "Hapus objek Bukti katering hari ke-2?" dengan penjelasan "Tautannya ikut terhapus dari SIMAPEL. Berkas aslinya tidak terhapus." Tombol "Hapus objek" dan "Batal".
5. Perubahan belum disimpan: dialog "Tinggalkan halaman tanpa menyimpan?" dengan tombol "Tetap di halaman" dan "Tinggalkan".
6. Tautan salah: pesan di bawah isian, "Tautan harus diawali https://."
7. Tidak punya akses: "Anda tidak memiliki akses ke halaman ini." dengan tautan "Kembali ke Dasbor".
```

## Koreksi Hasil Pertama

Bagian ini memperbaiki layar yang sudah dibuat di Stitch. Kirim **K0** lebih dulu, lalu pilih layarnya dan kirim koreksi yang sesuai. Bila hasil koreksi masih meleset, buat ulang layar dengan prompt utamanya.

### K0: Semua layar

Gabungkan dalam **satu pesan**: tempel teks K0 di bawah ini, lalu tempel seluruh isi kotak Prompt 0 tepat di bawahnya. Data contoh yang dirujuk K0 ada di Prompt 0.

```text
Perbarui sistem desain dan semua layar mengikuti aturan di bawah ini. Pertahankan warna, font, topbar, dan navigasi yang sudah ada.

- Samakan data semua layar dengan bagian "Data contoh". Hapus pelatihan, lokasi, indikator, tautan, dan angka yang tidak ada di sana.
- Hapus semua tanda pisah panjang (em dash), termasuk di judul tab.
- Ubah semua tanggal menjadi format "4 Mei 2026", termasuk di dalam isian.
- Hapus status "Terlambat".
- Kotak centang berbentuk persegi dengan radius 4px, bukan bulat.
- "Kalender pelaksanaan" di navigasi muat dalam satu baris.
- Ikon panah pada pemilih TA 2026 berwarna putih.
- Hapus kalimat yang menjelaskan desain, bukan isi.

Jangan membuat layar baru. Teks di bawah ini adalah dasar desain dan data contoh terbaru yang menggantikan versi sebelumnya:
```

### K1: Dasbor

```text
Perbaiki layar Dasbor.
- Panel samping menutupi "Perlu tindakan", penyaring, dan capaian PK. Pisahkan menjadi dua varian: tanpa panel, dan dengan panel di atas halaman yang diredupkan.
- Pindahkan "Perlu tindakan" ke bagian paling atas, selebar halaman.
- Isi panel harus sama dengan Detail pelaksanaan: SPF, ST Panitia, Bukti katering, Bukti penginapan, Silabus, BA Peserta, SK Peserta, ST Peserta, dan Laporan. Hapus "Konfirmasi lokasi", "Daftar hadir peserta", "Dokumentasi kegiatan", dan "Hasil peserta" dari daftar itu.
- Linimasa: hapus Kota Yogyakarta dan Kab. Banyumas. KDD · PDAI dan KDD · Affiliate marketing hanya mengisi kolom Senin.
- Capaian PK: hapus tiga indikator karangan. Sisakan "Target PK 2026 belum diisi" dan tombolnya.
- Ganti empat kartu "Hasil peserta" dengan satu panel "Pelatihan selesai", selebar halaman, bertuliskan "TA 2026. Hasil terisi pada 1 dari 4 pelatihan selesai". Isinya:
  - donat "Status pelatihan": Selesai 4, Berjalan 5, dengan "9 pelatihan" di tengah;
  - donat "Kelulusan": Lulus 50, Belum lulus 0, dengan "100%" di tengah dan "50 lulus dari 50 onboarding" di bawahnya;
  - empat batang mendatar: Pendaftar 51, Diterima 50, Onboarding 50, Lulus 50, dengan rincian L dan P;
  - tabel per akademi: Selesai, Hasil terisi, Lulus, Persentase lulus. DTA 1, 1, 50, 100%. GTA 3, 0, "Belum diisi", "Belum dapat dihitung". KDD 0, 0, "Belum ada", "Belum dapat dihitung".
  Donat datar, warna #104e98 dan #7488a3 dengan celah putih 2px, label dan jumlah selalu terlihat.
- Nama pelatihan di tabel menjadi tombol yang dapat dibuka dengan papan ketik.
- Hilangkan ruang kosong besar di bawah "Sedang berjalan".
```

### K2: Kalender pelaksanaan

```text
Perbaiki layar Kalender pelaksanaan.
- Setiap kolom tepat satu minggu. Pisahkan kolom 18–31 Mei menjadi 18–24 Mei dan 25–31 Mei.
- Panjang batang mengikuti jumlah hari. KDD · Affiliate marketing hanya 4 Mei, tetapi sekarang tampil sampai minggu berikutnya. KDD · PDAI juga hanya satu hari.
- Tambahkan tombol sebelumnya, "Hari ini", dan berikutnya.
- Status GTA · VD adalah "Berjalan", bukan "Perlu perhatian". Judul ringkasan "GTA · VD", tanpa kepanjangan.
- Hapus panah pada tombol "Buka detail".
- Keterangan simbol cukup "Pendaftaran", "Pelatihan", dan "Hari ini, 4 Mei 2026".
```

### K3: Detail pelaksanaan

```text
Perbaiki layar Detail pelaksanaan. Tata letaknya dipertahankan.
- Bukti penginapan berlaku untuk seluruh pelaksanaan dan belum ada, jadi tidak ada pelatihan yang bisa lengkap. Ubah KDD · PDAI menjadi "4 dari 8 lengkap" dan KDD · Affiliate marketing menjadi "7 dari 8 lengkap".
- Samakan susunan kolom baris Laporan dengan baris lain.
- Hapus teks "Menu tiap baris: Ubah, Tandai tidak berlaku, Hapus". Tampilkan satu menu tiga titik yang terbuka.
- Hapus label jenis yang mengulang nama objek, misalnya "BA" di samping "BA Peserta".
- Baris SPF menampilkan mitra penerima.
- Panitia balai menampilkan nama yang dapat diklik, "[Nama pegawai 1]" dan "[Nama pegawai 2]", bukan hanya jumlah.
- Bukti katering sudah ada, jadi penyedia katering diisi "[Nama penyedia katering]".
```

### K4: Tambah pelaksanaan

```text
Perbaiki layar Tambah pelaksanaan.
- Pilihan "Buat pelaksanaan terpisah" yang aktif pada layar ini. Buat varian untuk "Gabung ke pelaksanaan ini": bagian 1 dan 3 menjadi ringkasan, dan tombol utamanya "Tambahkan ke pelaksanaan".
- Tanda jumlah di kalender: 27–30 April 2, 1–3 Mei 1, 4–8 Mei 2, 9–27 Mei 1.
- Panitia balai dipilih dari data pegawai, bukan diketik sebagai angka.
- Mitra penerima SPF dapat lebih dari satu.
- Tambahkan "TA 2026, mengikuti tanggal mulai" di bagian 1. Isinya otomatis dan tidak diketik.
- Buat varian pemberitahuan netral bila tanggal selesai melewati 15 Desember: "Tanggal selesai melewati 15 Desember, batas tutup buku TA 2026."
- Tema ditulis "VD" dan "PDAI", tanpa kepanjangan.
- Sertifikasi hanya "Ada" atau "Tidak ada". Kosongkan JP, target, kuota, dan tautan yang tidak saya berikan.
```

### K5: Isi hasil peserta (normal dan galat)

```text
Perbaiki layar Isi hasil peserta.
- Hapus lencana "Sesuai".
- Pada keadaan galat, jangan menampilkan 104% atau batang penuh. Tulis "Persentase muncul setelah jumlah diperbaiki". Letakkan pesan galat tepat di bawah baris Lulus.
- Tambahkan varian "isi total saja" dan varian belum diisi dengan isian kosong, bukan 0.
```

### K6: Target PK (berisi dan kosong)

```text
Perbaiki layar Target PK.
- Target, realisasi, capaian, dan tanggal yang belum tersedia bertuliskan "Belum diisi". Jangan menulis 0 atau 0%.
- Di panel, capaian bertuliskan "Belum dapat dihitung" selama target kosong atau 0.
- Keadaan kosong: rata kiri, tanpa ikon dalam lingkaran, tanpa penanda "Data contoh", tanpa kalimat yang mengulang judul, dan hanya satu tombol "Tambah indikator".
```

### K7: Keadaan kosong

```text
Perbaiki layar keadaan kosong.
- Dasbor: tambahkan langkah pertama "Siapkan tahun anggaran dan akademi", sehingga ada empat langkah. Keempatnya belum selesai, dan pemilih di topbar bertuliskan "Belum ada TA". Buat varian terpisah untuk langkah pertama yang sudah selesai. Ganti "Basis data belum memiliki jadwal pelatihan untuk TA 2026" dengan "Belum ada pelaksanaan untuk TA 2026".
- Kalender: tampilkan tombol periode, pilihan tampilan, dan penyaring. Rentang di judul harus sama dengan kisi tanggalnya.
- Kalender, Mitra, dan Pegawai: tombol tambah cukup satu kali, di dalam panel.
```

### K8: Ponsel

```text
Perbaiki tiga layar ponsel.
- Dasbor: ganti "Hasil peserta" dengan panel "Pelatihan selesai" dari versi desktop, dengan kedua donat tersusun ke bawah.
- Dasbor: semua pelatihan di "Sedang berjalan" punya tombol untuk membuka pertanggungjawaban. Kelengkapannya 5, 4, dan 7 dari 8. Tambahkan dua pelatihan DTA di SMK Negeri 3 Semarang dengan 2 dari 6. "SPF belum terkirim" merujuk ke SMK Negeri 3 Semarang.
- Detail: setiap objek punya menu Ubah, Tandai tidak berlaku, dan Hapus. Tambahkan penyedia katering dan penginapan.
- Buat layar saat menu navigasi terbuka.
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
- [ ] Panjang batang linimasa sesuai dengan jumlah hari pelatihan.
- [ ] Kelengkapan menyebutkan bukti yang kurang, bukan hanya persentase.
- [ ] Objek tingkat pelaksanaan berstatus sama pada semua pelatihan di dalamnya, dan jumlah kelengkapannya cocok.
- [ ] Objek pertanggungjawaban dapat ditambah dengan nama bebas.
- [ ] BA, SK, dan ST Peserta tampil berurutan dan tidak terkunci.
- [ ] Target PK dapat menampilkan jumlah dan persentase.
- [ ] Layar pelatihan mandiri tidak meminta katering atau penginapan.
- [ ] Diagram donat menampilkan label dan jumlah tanpa perlu disorot, dan cakupan datanya disebutkan.
- [ ] Peringatan tutup buku menyebutkan sisa hari dan bukti yang kurang pada tiap pelatihan.
- [ ] Pilihan akademi mengikuti tahun anggaran, dan tahun anggaran terisi dari tanggal mulai.
- [ ] Angka 0 dan "Belum diisi" dibedakan; persentase tidak tampil bila belum dapat dihitung.

Isi dan teks:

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
- **Menu akun.** Tahun anggaran dan akademi, Daftar objek bawaan, dan Log audit ditempatkan di menu akun, bukan di navigasi kiri.
- **Peringatan setelah tutup buku.** Peringatan bukti tetap tampil setelah 15 Desember sampai buktinya lengkap.
- **Status "Terlambat".** Tidak dipakai pada tiap dokumen sampai tenggat BA, SK, dan ST per akademi ditetapkan (T5 di [alur bisnis](../proses-bisnis/alur-bisnis-baru.md#9-perlu-konfirmasi)).
