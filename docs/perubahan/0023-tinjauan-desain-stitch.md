# 0023: Tinjauan hasil Stitch dan revisi prompt desain

- Branch: `docs/tinjauan-desain-stitch`
- Tanggal: 26 Desember 2026
- Acuan: permintaan pemilik proyek untuk memeriksa 16 layar hasil Stitch dan memperbaiki promptnya

## Ringkasan

- [desain/prompt-stitch.md](../desain/prompt-stitch.md) direvisi:
  - Prompt 0 memuat satu set data contoh untuk semua layar, isi menu akun, serta aturan ikon, teks, dan aksesibilitas.
  - Prompt 1 sampai 8 diperjelas pada bagian yang hasilnya keliru.
  - Prompt 9 sampai 12 ditambahkan untuk layar yang belum ada: daftar, penetapan rencana, SPF, pelatihan mandiri, masuk, menu akun, memuat, galat, dan konfirmasi.
  - Bagian "Koreksi Hasil Pertama" (K0 sampai K8) berisi teks siap kirim untuk layar yang sudah dibuat.
  - Daftar pemeriksaan diperluas.
- Dasbor mendapat panel "Pelatihan selesai" dengan diagram donat status pelatihan dan kelulusan, atas permintaan pemilik proyek. [Alur bisnis](../proses-bisnis/alur-bisnis-baru.md) ikut diperbarui.
- Tahun anggaran dan akademi dirancang di alur bisnis bagian 3.1, sesuai keputusan B20 sampai B23: tahun berikutnya dibuat otomatis mulai 15 Desember dengan status Persiapan, dan tahun anggaran pelaksanaan mengikuti tanggal mulai. Layarnya ada di Prompt 11.
- Dasbor memperingatkan bukti yang belum lengkap menjelang tutup buku 15 Desember, mulai 1 Desember (B24 dan B25).
- Detail pegawai menampilkan riwayat kepanitiaan per tahun anggaran (B26). Tanggal tugas dan peringatan jadwal panitia dicatat sebagai masukan (B27).
- [Rencana demo](../rencana-demo.md) dan [serah terima](../serah-terima.md) disesuaikan, termasuk tahap 2 yang menunggu desain final.

Belum ada kode aplikasi yang diubah. Pembangunan menunggu desain dinyatakan final.

## Temuan utama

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

## Cara menguji

Hanya dokumentasi. Kirim K0 sampai K8 ke proyek Stitch yang ada, lalu periksa hasilnya dengan daftar di akhir dokumen prompt.

## Area UI terdampak

Tidak ada.

## Keamanan & data pribadi

- Tidak ada nama orang, NIP, atau data peserta. Nama pegawai dan penyedia memakai penanda, misalnya "[Nama pegawai 1]".
- Hasil ekspor Stitch belum disertakan di PR ini.
