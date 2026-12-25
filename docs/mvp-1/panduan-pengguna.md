# Panduan pengguna SIMAPEL (MVP-1)

> Dokumen riwayat untuk versi 0.1.0. Fiturnya sudah dihapus dari `main`; lihat [ADR 0012](../adr/0012-perombakan-total-modul-bisnis.md). Untuk menjalankannya, buka tag `v0.1.0`.

SIMAPEL membantu tim kerja BLSDM Komdigi Yogyakarta menyiapkan informasi pelatihan, membagi tugas panitia, membuat pesan WhatsApp, dan memantau kelengkapan administrasi. Jadwal resmi pelatihan tetap mengacu pada Digitalent; SIMAPEL tidak menggantikannya.

## Masuk dan keamanan akun

- Masuk dengan **NIP 18 digit** dan kata sandi. Saat pertama kali masuk, Anda diminta mengganti kata sandi.
- Kata sandi minimal 12 karakter, berisi huruf besar, huruf kecil, angka, dan simbol.
- Ganti kata sandi kapan saja di **AKUN › Keamanan Akun**.
- Setelah selesai, tekan **Keluar**, terutama di komputer bersama.

## Menu untuk semua pegawai

- **Dashboard:** ringkasan pelatihan yang sedang berjalan, beserta **Perlu tindakan saya**, yaitu pekerjaan yang menunggu Anda.
- **Pelatihan:** daftar dan detail semua pelatihan. Badge berwarna menandai peringatan, misalnya dokumen lewat tenggat atau link peserta kosong.
- **Beban Kerja:** jumlah pelatihan yang ditangani setiap pegawai per minggu/bulan. Tanda ⚠ berarti ada tugas yang waktunya bertabrakan.
- **Mitra:** daftar mitra pelaksana dan wilayah kerjanya.
- **Tim Kerja:** anggota tiap tim beserta Ketua dan Sekretarisnya.

## Ketua tim

1. **Membuat draft pelatihan:** Pelatihan › **＋ Draft pelatihan**. Draft boleh diisi bertahap; kolom bertanda * wajib lengkap sebelum finalisasi.
2. **Mitra dan wilayah:** ketik nama mitra; bila sudah terdaftar, wilayah kerjanya terisi otomatis. Jam penutupan pendaftaran diisi dalam WIB (biasanya 23.59).
3. **Menugaskan Admin dan Panitia:** buka pelatihan, lalu **Atur penugasan**. Centang Admin (hanya pegawai bertanda Admin) dan Panitia (pegawai mana pun). Bila ada tanda ⚠, isi alasan mengapa pegawai tersebut tetap ditugaskan.
4. **Administrasi:** setelah pelatihan Final, di kartu **Administrasi** pilih Sekretaris tim untuk setiap dokumen (BAP, SK, ST), lalu tekan **Delegasikan**.
5. Ketua dapat **melengkapi** pelatihan yang sudah Final, misalnya mengisi link daftar peserta setelah pendaftaran ditutup.

## Sekretaris tim

1. Lihat **Dashboard › Perlu tindakan saya** untuk dokumen yang didelegasikan kepada Anda, beserta tenggatnya.
2. Buka pelatihan, lalu tekan **Perbarui** pada dokumen. Isi status, nomor, tanggal, dan **link berkas** di penyimpanan kantor (berkas tidak diunggah ke SIMAPEL).
3. Status **Selesai** memerlukan nomor, tanggal, dan link berkas.

## Admin pelatihan

1. Pelatihan yang Anda admin-i dapat Anda **lengkapi** dan **finalisasi**.
2. Isi **link daftar peserta** setelah pendaftaran ditutup. Pengingatnya muncul di **Perlu tindakan saya**.
3. Pegawai bertanda Admin dapat menambah mitra baru di menu **Mitra**.

## Panitia

1. Buka pelatihan yang Anda tangani, lalu tekan **Template WA**.
2. Periksa pratinjau, lalu tekan **Salin** atau **Buka di WhatsApp**. Pesan tidak terkirim otomatis.
3. Anda dapat membuat hingga **3 template sendiri**. Template wajib memuat link pelatihan, tanggal pendaftaran, tanggal pelatihan, link panduan, dan kata "gratis" di bagian akhir. Tekan **Reset** untuk kembali ke template default.
4. Untuk mitra di Bali, jam penutupan otomatis ditampilkan dalam WITA.

## Super Admin

- **Pegawai:** tambah, ubah, nonaktifkan, reset kata sandi, dan impor CSV. Tandai pegawai yang dapat menjadi Admin.
- **Tim Kerja:** atur Ketua, Sekretaris, dan Anggota.
- **Pengaturan:** link umum, link panduan per tim, ambang "segera berakhir", dan **ketentuan SOP** per tim per tahun anggaran. Isi link SOP lalu tekan **Berlakukan**. Revisi di tengah tahun dibuat sebagai versi baru.
- Super Admin dapat melakukan semua tugas di atas.

## Arti badge peringatan

| Badge | Arti |
|---|---|
| ⛔ Administrasi kritis | Dokumen belum selesai setelah tenggat "administrasi siap" atau saat pelatihan sudah dimulai |
| ⚠ … lewat tenggat | Dokumen BAP/SK/ST melewati tenggat SOP |
| ⚠ … tenggat hari ini | Hari ini (sampai 23.59 WIB) adalah tenggat dokumen tersebut |
| ⚠ Link peserta kosong | Pendaftaran sudah ditutup tetapi link daftar peserta belum diisi |
| ⚠ Segera berakhir | Pelatihan sedang berjalan dan berakhir dalam beberapa hari |
| ⚠ Bentrok penugasan | Ada pegawai yang tugasnya bertabrakan waktu |
| ⚠ SOP belum dilampirkan | Tim kerja belum memiliki ketentuan SOP yang berlaku |
| ⚠ Tenggat belum ditetapkan | Pelatihan difinalisasi saat tim belum memiliki ketentuan SOP |

## Bantuan

Hubungi Super Admin untuk lupa kata sandi, perubahan peran, atau data yang keliru.
