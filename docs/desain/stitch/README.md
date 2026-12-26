# Desain Layar SIMAPEL

- Status: **final**, disetujui pemilik proyek pada 26 Desember 2026
- Isi: 72 layar hasil Stitch dari [prompt desain](../prompt-stitch.md), serta [sistem desain](sistem-desain.md)

Setiap folder memuat `screen.png` (gambar) dan `code.html` (kode dari Stitch). Gambar menjadi acuan visual; kodenya tidak disalin ke aplikasi.

Nama folder berpola `kelompok-urutan-nama`. Kelompok mengikuti alur kerja, mulai dari masuk, menyiapkan data, menyusun pelaksanaan, melengkapi bukti, sampai mengisi hasil dan capaian. Bila satu bagian berbeda antarlayar, ikuti layar bertanda **Acuan utama**.

## Daftar Layar

### 01 Masuk

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [01-01-masuk](01-01-masuk/screen.png) | Isian NIP dan kata sandi | `masuk` |
| [01-02-masuk-galat](01-02-masuk-galat/screen.png) | NIP atau kata sandi tidak sesuai | `masuk_keadaan_galat` |

### 02 Dasbor

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [02-01-dasbor-kosong](02-01-dasbor-kosong/screen.png) | Pertama kali masuk, database kosong | `dasbor_keadaan_kosong` |
| [02-02-dasbor-kosong-langkah-1-selesai](02-02-dasbor-kosong-langkah-1-selesai/screen.png) | Tahun anggaran sudah disiapkan | `dasbor_keadaan_kosong_langkah_1_selesai` |
| [02-03-dasbor](02-03-dasbor/screen.png) | **Acuan utama.** Senin, 4 Mei 2026 | `dasbor` |
| [02-04-dasbor-panel-pertanggungjawaban](02-04-dasbor-panel-pertanggungjawaban/screen.png) | Panel samping GTA VD terbuka | `dasbor_dengan_panel` |
| [02-05-dasbor-peringatan-h-3](02-05-dasbor-peringatan-h-3/screen.png) | Peringatan BA/SK/ST "Perlu disiapkan", 29 April 2026 | `dasbor_rabu_29_april_2026` |
| [02-06-dasbor-peringatan-h-1](02-06-dasbor-peringatan-h-1/screen.png) | Peringatan BA/SK/ST "Prioritas", 1 Mei 2026 | `dasbor_jumat_1_mei_2026` |
| [02-07-dasbor-tutup-buku-sebelum-batas](02-07-dasbor-tutup-buku-sebelum-batas/screen.png) | 5 Desember 2026, 10 hari sebelum batas | `dasbor_peringatan_tutup_buku_5_des` |
| [02-08-dasbor-tutup-buku-lewat-batas](02-08-dasbor-tutup-buku-lewat-batas/screen.png) | 18 Desember 2026, batas sudah lewat | `dasbor_peringatan_tutup_buku_18_des` |
| [02-09-dasbor-tutup-buku-bukti-lengkap](02-09-dasbor-tutup-buku-bukti-lengkap/screen.png) | Peringatan tidak tampil | `dasbor_semua_bukti_lengkap` |
| [02-10-dasbor-pengingat-ta-baru](02-10-dasbor-pengingat-ta-baru/screen.png) | TA 2027 belum diaktifkan | `dasbor_pengingat_ta_2027` |
| [02-11-dasbor-memuat](02-11-dasbor-memuat/screen.png) | Data sedang dimuat | `dasbor_memuat` |
| [02-12-dasbor-gagal-memuat](02-12-dasbor-gagal-memuat/screen.png) | Satu panel gagal dimuat | `dasbor_gagal_memuat` |
| [02-13-dasbor-ponsel](02-13-dasbor-ponsel/screen.png) | Lebar 390px | `dasbor_ponsel` |
| [02-14-dasbor-ponsel-menu](02-14-dasbor-ponsel-menu/screen.png) | Menu navigasi terbuka | `dasbor_ponsel_menu_terbuka` |
| [02-15-perlu-tindakan](02-15-perlu-tindakan/screen.png) | **Acuan utama lonceng.** 9 tindakan | `perlu_tindakan_panel_terbuka` |
| [02-16-perlu-tindakan-persiapan](02-16-perlu-tindakan-persiapan/screen.png) | Keadaan uji: rencana, ST Panitia, dan silabus | `perlu_tindakan_persiapan` |
| [02-17-perlu-tindakan-laporan](02-17-perlu-tindakan-laporan/screen.png) | Keadaan uji: tautan laporan belum diisi | `perlu_tindakan_laporan` |
| [02-18-perlu-tindakan-kosong](02-18-perlu-tindakan-kosong/screen.png) | Tidak ada tindakan | `perlu_tindakan_panel_kosong` |
| [02-19-perlu-tindakan-ponsel](02-19-perlu-tindakan-ponsel/screen.png) | Lebar 390px | `perlu_tindakan_ponsel` |

### 03 Pengaturan awal

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [03-01-menu-akun](03-01-menu-akun/screen.png) | Menu akun terbuka di topbar | `menu_akun_terbuka` |
| [03-02-tahun-anggaran-kosong](03-02-tahun-anggaran-kosong/screen.png) | Belum ada tahun anggaran | `tahun_anggaran_dan_akademi_keadaan_kosong` |
| [03-03-tahun-anggaran-aktif](03-03-tahun-anggaran-aktif/screen.png) | TA 2026 terpilih | `tahun_anggaran_dan_akademi_ta_2026` |
| [03-04-tahun-anggaran-persiapan](03-04-tahun-anggaran-persiapan/screen.png) | TA 2027 terpilih | `tahun_anggaran_dan_akademi_ta_2027` |
| [03-05-tahun-anggaran-tambah-akademi](03-05-tahun-anggaran-tambah-akademi/screen.png) | Panel samping | `tahun_anggaran_dan_akademi_tambah_akademi` |
| [03-06-daftar-bukti-standar](03-06-daftar-bukti-standar/screen.png) | Bukti yang disalin ke pelaksanaan dan pelatihan baru | `daftar_objek_bawaan` |
| [03-07-tahun-anggaran-tambah](03-07-tahun-anggaran-tambah/screen.png) | Panel samping, TA 2027 | `tahun_anggaran_tambah_tahun_anggaran` |
| [03-08-tahun-anggaran-sudah-ada](03-08-tahun-anggaran-sudah-ada/screen.png) | TA 2026 ditolak | `tahun_anggaran_tahun_sudah_ada` |
| [03-09-tahun-anggaran-pertama](03-09-tahun-anggaran-pertama/screen.png) | Database masih kosong | `tahun_anggaran_tahun_pertama` |
| [03-10-pemilih-tahun-anggaran](03-10-pemilih-tahun-anggaran/screen.png) | Tautan "Kelola tahun anggaran" di topbar | `pemilih_tahun_anggaran_terbuka` |

### 04 Mitra dan lokasi

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [04-01-mitra-kosong](04-01-mitra-kosong/screen.png) | Belum ada mitra | `mitra_dan_lokasi_keadaan_kosong` |
| [04-02-mitra](04-02-mitra/screen.png) | Daftar mitra | `mitra_dan_lokasi` |
| [04-03-mitra-tambah](04-03-mitra-tambah/screen.png) | Panel samping | `mitra_dan_lokasi_tambah_mitra` |

### 05 Pegawai

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [05-01-pegawai-kosong](05-01-pegawai-kosong/screen.png) | Belum ada pegawai lain | `pegawai_keadaan_kosong` |
| [05-02-pegawai](05-02-pegawai/screen.png) | Daftar pegawai | `pegawai` |
| [05-03-pegawai-detail](05-03-pegawai-detail/screen.png) | Riwayat kepanitiaan | `detail_pegawai` |

### 06 Tambah pelaksanaan

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [06-01-tambah-pelaksanaan](06-01-tambah-pelaksanaan/screen.png) | **Acuan utama.** Pelaksanaan terpisah | `tambah_pelaksanaan` |
| [06-02-tambah-pelaksanaan-gabung](06-02-tambah-pelaksanaan-gabung/screen.png) | Digabung ke pelaksanaan yang ada | `tambah_pelaksanaan_gabung_ke_pelaksanaan` |
| [06-03-tambah-pelaksanaan-di-luar-periode](06-03-tambah-pelaksanaan-di-luar-periode/screen.png) | Potongan: pemberitahuan tanggal | `bagian_pelatihan_tanggal_di_luar_periode` |
| [06-04-tambah-pelaksanaan-sertifikasi](06-04-tambah-pelaksanaan-sertifikasi/screen.png) | Potongan: isian LSP tampil | `ketentuan_pelatihan_sertifikasi_skkni` |
| [06-05-tambah-pelaksanaan-lewat-tutup-buku](06-05-tambah-pelaksanaan-lewat-tutup-buku/screen.png) | Selesai setelah 15 Desember | `tambah_pelaksanaan_melewati_15_desember` |
| [06-06-tambah-pelaksanaan-ta-persiapan](06-06-tambah-pelaksanaan-ta-persiapan/screen.png) | TA 2027 belum aktif | `tambah_pelaksanaan_ta_2027` |

### 07 Kalender pelaksanaan

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [07-01-kalender-kosong](07-01-kalender-kosong/screen.png) | Belum ada pelaksanaan | `kalender_pelaksanaan_keadaan_kosong` |
| [07-02-kalender](07-02-kalender/screen.png) | Tampilan bulan | `kalender_pelaksanaan` |

### 08 Pelatihan

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [08-01-pelatihan](08-01-pelatihan/screen.png) | Daftar pelatihan | `pelatihan` |
| [08-02-pelatihan-penyaring-kosong](08-02-pelatihan-penyaring-kosong/screen.png) | Tidak ada yang cocok | `pelatihan_penyaring_kosong` |
| [08-03-pelatihan-memuat](08-03-pelatihan-memuat/screen.png) | Data sedang dimuat | `pelatihan_memuat` |

### 09 Detail pelaksanaan

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [09-01-detail-rencana-diajukan](09-01-detail-rencana-diajukan/screen.png) | Menunggu penetapan | `detail_pelaksanaan_rencana_diajukan` |
| [09-02-detail-rencana-dikembalikan](09-02-detail-rencana-dikembalikan/screen.png) | Dikembalikan dengan catatan | `detail_pelaksanaan_rencana_dikembalikan` |
| [09-03-detail-luring](09-03-detail-luring/screen.png) | **Acuan utama.** Kab. Jepara | `detail_pelaksanaan` |
| [09-04-detail-mandiri](09-04-detail-mandiri/screen.png) | SMK Negeri 3 Semarang | `detail_pelaksanaan_mandiri` |
| [09-05-detail-perbarui-spf](09-05-detail-perbarui-spf/screen.png) | Panel samping | `detail_pelaksanaan_perbarui_spf` |
| [09-06-detail-mandiri-sk-sebelum-ba](09-06-detail-mandiri-sk-sebelum-ba/screen.png) | SK diisi sebelum BA | `detail_pelaksanaan_mandiri_sk_peserta_ada` |
| [09-07-detail-tautan-tersimpan](09-07-detail-tautan-tersimpan/screen.png) | Pemberitahuan berhasil | `detail_pelaksanaan_berhasil_disimpan` |
| [09-08-detail-tautan-salah](09-08-detail-tautan-salah/screen.png) | Tautan tidak diawali https | `detail_pelaksanaan_tautan_salah` |
| [09-09-detail-tandai-tidak-berlaku](09-09-detail-tandai-tidak-berlaku/screen.png) | Dialog dengan alasan | `detail_pelaksanaan_tandai_tidak_berlaku` |
| [09-10-detail-konfirmasi-hapus](09-10-detail-konfirmasi-hapus/screen.png) | Dialog hapus bukti | `detail_pelaksanaan_konfirmasi_hapus` |
| [09-11-detail-ponsel](09-11-detail-ponsel/screen.png) | Lebar 390px | `detail_pelaksanaan_ponsel` |

### 10 Hasil peserta

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [10-01-hasil-peserta-kosong](10-01-hasil-peserta-kosong/screen.png) | Belum ada pelatihan yang dapat diisi | `hasil_peserta_keadaan_kosong` |
| [10-02-hasil-peserta](10-02-hasil-peserta/screen.png) | Daftar hasil | `hasil_peserta` |
| [10-03-isi-hasil-belum-diisi](10-03-isi-hasil-belum-diisi/screen.png) | Semua isian kosong | `isi_hasil_peserta_belum_diisi` |
| [10-04-isi-hasil](10-04-isi-hasil/screen.png) | **Acuan utama.** Tanpa sertifikasi | `isi_hasil_peserta` |
| [10-05-isi-hasil-sertifikasi](10-05-isi-hasil-sertifikasi/screen.png) | Sertifikasi dan kompeten | `isi_hasil_peserta_dengan_sertifikasi` |
| [10-06-isi-hasil-total-saja](10-06-isi-hasil-total-saja/screen.png) | Tanpa rincian L dan P | `isi_hasil_peserta_isi_total_saja` |
| [10-07-isi-hasil-galat](10-07-isi-hasil-galat/screen.png) | Lulus melebihi *onboarding* | `isi_hasil_peserta_keadaan_galat` |
| [10-08-isi-hasil-belum-disimpan](10-08-isi-hasil-belum-disimpan/screen.png) | Dialog tinggalkan halaman | `isi_hasil_peserta_perubahan_belum_disimpan` |
| [10-09-isi-hasil-ponsel](10-09-isi-hasil-ponsel/screen.png) | Lebar 390px | `isi_hasil_peserta_ponsel` |

### 11 Target PK

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [11-01-target-pk-kosong](11-01-target-pk-kosong/screen.png) | Belum ada indikator | `target_pk_keadaan_kosong` |
| [11-02-target-pk](11-02-target-pk/screen.png) | Daftar indikator | `target_pk` |

### 12 Audit dan akses

| Layar | Keterangan | Nama di Stitch |
|---|---|---|
| [12-01-log-audit](12-01-log-audit/screen.png) | Catatan aktivitas | `log_audit` |
| [12-02-tidak-punya-akses](12-02-tidak-punya-akses/screen.png) | Akses ditolak | `tidak_punya_akses` |

## Catatan untuk Pembangunan

- Layar turunan dasbor (02-04, 02-07, 02-08, 02-10, 02-12, 02-14) dan 03-01 masih memuat "Perlu tindakan" versi lama. Layar 03-10 memuat enam baris tindakan. Isi yang benar ada di 02-03.
- Lonceng "Perlu tindakan" (B38) ada di topbar semua halaman, walau hanya digambar pada 02-03, 02-05, 02-06, 02-13, dan 02-15 sampai 02-18.
- Baris SPF pada detail mandiri (09-04) menampilkan pembuatnya, sama seperti 09-03.
- Batas onboarding pada 03-03, 03-04, dan 03-07 sampai 03-09 tidak lagi dipakai. Kriterianya dicatat per akademi pada panel 03-05 (B68).
- Isian Tahun pada 03-08 memakai garis merah seperti isian galat lain, misalnya 06-01.
- Isian Target peserta, Kuota pendaftar, dan JP pada 06-01 disejajarkan dengan isian tanggal.
- Tailwind, Poppins, dan Material Symbols di `code.html` berasal dari layanan luar. Aplikasi menyimpan font dan ikonnya sendiri.
- Nama, NIP tersamar, dan sebagian nilai pada layar adalah data contoh, sesuai "Asal data contoh" di dokumen prompt.
