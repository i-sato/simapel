# 0023: Tinjauan hasil Stitch dan revisi prompt desain

- Branch: `docs/tinjauan-desain-stitch`
- Tanggal: 26 Desember 2026
- Acuan: permintaan pemilik proyek untuk memeriksa hasil Stitch (16 layar pertama, lalu 54, 58, dua kali 60, 63, 67, 70, dan 72 layar revisi) dan memperbaiki promptnya

## Ringkasan

- [desain/prompt-stitch.md](../desain/prompt-stitch.md) direvisi:
  - Prompt 0 memuat satu set data contoh untuk semua layar, isi menu akun, serta aturan ikon, teks, dan aksesibilitas.
  - Prompt 1 sampai 8 diperjelas pada bagian yang hasilnya keliru.
  - Prompt 9 sampai 13 ditambahkan untuk layar yang belum ada: daftar, penetapan rencana, SPF, pelatihan mandiri, masuk, menu akun, memuat, galat, dan konfirmasi.
  - Koreksi K0 sampai K8 dan R0 sampai R15 sudah diterapkan di Stitch. Teks koreksinya tersimpan di riwayat Git.
  - Daftar pemeriksaan diperluas.
- Dasbor mendapat panel "Pelatihan selesai" dengan diagram donat status pelatihan dan kelulusan, atas permintaan pemilik proyek. [Alur bisnis](../proses-bisnis/alur-bisnis-baru.md) ikut diperbarui.
- Tahun anggaran dan akademi dirancang di alur bisnis bagian 3.1, sesuai keputusan B20 sampai B23: tahun berikutnya dibuat otomatis mulai 15 Desember dengan status Persiapan, dan tahun anggaran pelaksanaan mengikuti tanggal mulai. Layarnya ada di Prompt 11.
- Dasbor memperingatkan bukti yang belum lengkap menjelang tutup buku 15 Desember, mulai 1 Desember (B24 dan B25).
- Detail pegawai menampilkan riwayat kepanitiaan per tahun anggaran (B26). Tanggal tugas dan peringatan jadwal panitia dicatat sebagai masukan (B27).
- "Daftar objek bawaan" dinamai ulang menjadi "Daftar bukti standar", dan kata "objek" di antarmuka menjadi "bukti" (B28).
- "Kuota per wilayah" diganti: kuota pendaftar di berkas jadwal hanya satu angka per pelatihan, sedangkan yang dibagi per wilayah adalah target peserta.
- Seluruh kolom *sheet* "Jadwal DTS" dipetakan ke SIMAPEL. Yang ditambahkan: pembuat SPF, admin utama Digitalent, pengajar tanpa honor, tautan daftar peserta, ketentuan pelatihan, dan batch lokasi yang opsional (B29 sampai B33). Rumus persentase sertifikasi dan kompeten ditegaskan.
- Tanggal periode, pendaftaran, dan pelaksanaan dibedakan sesuai berkas jadwal. Periode kini diisi manual, bukan dihitung dari tanggal pelatihan (B34).
- Dasbor menampilkan pendaftaran yang sedang berlangsung (B35) dan memperingatkan BA, SK, dan ST Peserta yang belum ada mulai H-3 hari kerja (B36).
- Tahun anggaran dapat dibuat manual lewat panel "Tambah tahun anggaran", yang dibuka dari menu akun atau pemilih tahun anggaran (B37).
- Daftar lengkap tindakan dibuka dari lonceng di topbar, sedangkan dasbor menampilkan tiga tindakan teratas dan kalender minggu ini (B38).
- Isi lonceng disesuaikan: laporan diminta setelah hasil diisi, ST Panitia dan silabus diingatkan mulai H-3, serta rencana dan SPF ikut tampil. Acuan waktu dari SOP ditunda (B39 sampai B42).
- [Hasil Stitch](../desain/stitch/README.md) disertakan sebagai desain final: 72 layar, dinamai ulang sesuai alur kerja, dengan catatan untuk pembangunan.
- [Rencana demo](../rencana-demo.md) dan [serah terima](../serah-terima.md) disesuaikan, termasuk tahap 2 yang menunggu desain final.

Belum ada kode aplikasi yang diubah. Desain dinyatakan final oleh pemilik proyek pada 26 Desember 2026.

## Temuan pertama (16 layar)

| Prioritas | Layar | Temuan |
|---|---|---|
| Tinggi | Dasbor | Panel samping menutupi "Perlu tindakan", penyaring, dan capaian PK |
| Tinggi | Dasbor | Tiga indikator PK, tiga pelatihan, dan angka hasil peserta tidak berasal dari prompt |
| Tinggi | Dasbor dan detail | Daftar pertanggungjawaban berbeda antara kedua layar |
| Tinggi | Detail | KDD Affiliate marketing tertulis 8 dari 8 lengkap, padahal Bukti penginapan untuk seluruh pelaksanaan belum ada |
| Tinggi | Kalender | Pelatihan satu hari tampil sampai dua minggu; kolom terakhir memuat dua minggu |
| Tinggi | Dasbor | Baris tabel hanya dapat dibuka dengan tetikus |
| Sedang | Target PK dan hasil | Data kosong ditulis 0%, dan galat menampilkan 104% |
| Sedang | Formulir | Tanggal memakai format bulan/hari/tahun; panitia balai diisi sebagai angka |
| Rendah | Semua | Tanda pisah panjang (em dash) pada judul tab; kotak centang tampil bulat |

## Temuan kedua (54 layar)

Sebagian besar temuan pertama sudah diperbaiki. Sisanya:

| Prioritas | Layar | Temuan |
|---|---|---|
| Tinggi | Masuk, keadaan galat | Isian NIP memuat nomor 18 digit utuh; harus diganti sebelum hasil ekspor di-commit |
| Tinggi | Tahun anggaran | Batas *onboarding* tertulis 7 hari, seharusnya 90% modul |
| Tinggi | Dasbor | "Sedang berjalan" memuat tiga dari lima pelatihan; panel tidak punya aksi pengisian |
| Tinggi | Detail mandiri | SPF tertulis Terkirim, bertentangan dengan dasbor |
| Tinggi | Pelatihan | Kelengkapan pelatihan selesai belum menghitung Laporan |
| Tinggi | Rencana diajukan | Memuat aturan penguncian bukti yang tidak ada di alur bisnis |
| Tinggi | Daftar bukti standar | Jenis tidak memakai pilihan tetap; tidak ada aksi tambah dan ubah |
| Sedang | Kalender | Tanggal pendaftaran Kab. Jepara keliru; teks tertimpa garis hari ini |
| Sedang | Formulir dan SPF | Mitra Kab. Jepara bertambah dengan data karangan |
| Sedang | Layar baru | Belum ada dialog "Tandai tidak berlaku", formulir untuk TA 2027, dan Hasil peserta kosong |

## Cara menguji

Hanya dokumentasi dan berkas desain. Buka daftar layar di `docs/desain/stitch/README.md`, lalu periksa layar bertanda Acuan utama.

## Area UI terdampak

Tidak ada.

## Keamanan & data pribadi

- Data pribadi baru yang dirancang: nama pembuat SPF, admin utama, dan pengajar. Belum ada yang disimpan; [kepatuhan-pdp.md](../kepatuhan-pdp.md) diperbarui saat fiturnya dibuat.
- Tautan daftar peserta mengarah ke berkas berisi data pribadi. SIMAPEL hanya menyimpan tautannya, dan akses berkasnya harus dibatasi di layanan penyimpanan.
- Tidak ada nama orang, NIP, atau data peserta di dokumen ini. Nama pegawai dan penyedia memakai penanda, misalnya "[Nama pegawai 1]".
- Hasil ekspor Stitch sudah diperiksa: tidak ada nama orang atau NIP utuh. NIP tersamar di layar Pegawai adalah data contoh, dan isian NIP pada galat masuk berisi angka nol.
