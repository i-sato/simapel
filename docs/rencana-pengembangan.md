# Rencana Pengembangan SIMAPEL

Dokumen ini mencatat masukan pemilik proyek yang **belum dibuat**. Rincian bertanda Usulan dan pertanyaan di setiap butir perlu dijawab sebelum dikerjakan. Tahap pembangunan yang sudah disetujui ada di [rencana-demo.md](rencana-demo.md).

**Tabel 1** Daftar Masukan

| Kode | Masukan | Tanggal | Status |
|---|---|---|---|
| P1 | Pelatihan yang tidak dihitung dalam capaian | 27 Desember 2026 | Dicatat, belum dibuat |
| P2 | Peringatan tema yang mungkin tidak sesuai | 27 Desember 2026 | Dicatat, belum dibuat |

Masukan yang lebih dulu dicatat: tanggal tugas dan peringatan jadwal panitia (B27) di [alur bisnis baru, bagian 4.3](proses-bisnis/alur-bisnis-baru.md#43-panitia), serta fitur di luar demo di [rencana-demo.md, bagian 5](rencana-demo.md#5-di-luar-demo).

## P1. Pelatihan yang Tidak Dihitung dalam Capaian

**Kebutuhan:** ada pelatihan yang tetap dilaksanakan dan dicatat, tetapi tidak memengaruhi capaian.

**Keadaan sekarang:** realisasi PK diisi manual (B13), sehingga pelatihan apa pun tidak mengubahnya secara otomatis. Namun, hasil semua pelatihan yang tidak dibatalkan ikut masuk ke jumlah pembanding di Target PK dan ke rekap "Pelatihan selesai" di dasbor. Pada kedua berkas jadwal tidak ditemukan kolom atau keterangan yang menandai pelatihan semacam ini.

**Usulan:**

- Tambahkan isian "Dihitung dalam capaian" pada setiap pelatihan. Nilai awalnya Ya.
- Pelatihan yang ditandai Tidak dikeluarkan dari jumlah pembanding di Target PK.
- Pelatihan itu tetap tampil di kalender, daftar pelatihan, dan lonceng. Bukti dan hasil pesertanya tetap diminta.
- Daftar pelatihan dan halaman rinciannya menampilkan label "Tidak dihitung dalam capaian".

**Perlu konfirmasi:**

1. Pelatihan seperti apa yang tidak dihitung, dan apakah alasannya perlu dicatat?
2. Apakah tandanya berlaku untuk semua indikator PK, atau dapat berbeda per indikator?
3. Di rekap dasbor, apakah pesertanya dikeluarkan dari jumlah atau ditampilkan terpisah?
4. Apakah pelatihan itu tetap ikut dalam penomoran batch (B74)?

## P2. Peringatan Tema yang Mungkin Tidak Sesuai

**Kebutuhan:** peringatan di bawah isian Tema bila tema yang dipilih mungkin tidak sesuai dengan pelatihannya, misalnya karena salah pilih.

**Keadaan sekarang:** tema tidak terikat akademi (B69), sehingga SIMAPEL belum memiliki dasar untuk menilai kesesuaiannya.

**Tabel 2** Pilihan Dasar Peringatan (Usulan)

| Pilihan | Cara kerja | Kelebihan | Kekurangan |
|---|---|---|---|
| A. Riwayat pemakaian | Peringatan tampil bila tema pernah dipakai akademi lain, tetapi belum pernah dipakai akademi yang dipilih | Tanpa isian tambahan | Belum berguna saat riwayat masih kosong; salah pilih yang tersimpan ikut menjadi riwayat |
| B. Akademi pada daftar tema | Super Admin menandai akademi yang sesuai pada setiap tema | Berlaku sejak awal dan lebih pasti | Daftar tema perlu dirawat; akademi dapat berganti tiap tahun anggaran |

Pilihan A disarankan sebagai langkah pertama karena tidak menambah pekerjaan pengisian. Contoh teksnya: "Tema ini belum pernah dipakai di GTA. Periksa kembali pilihan Anda."

Peringatan tidak menghalangi penyimpanan, karena akademi dapat membuka tema baru.

**Perlu konfirmasi:**

1. Pilihan A atau B?
2. Apakah kesesuaian cukup dinilai dari akademi, atau juga dari level?
