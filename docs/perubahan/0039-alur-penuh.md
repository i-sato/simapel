# 0039: Uji alur penuh dari database kosong

- Branch: `feat/alur-penuh`
- Tanggal: 27 Desember 2026
- Acuan: tahap 8 di [rencana demo](../rencana-demo.md)

## Ringkasan

Uji baru `make e2e-flow` menjalankan seluruh alur seperti yang akan dilakukan Super Admin pertama kali, tanpa data bawaan:

1. akun pertama dibuat lewat perintah CLI, lalu masuk;
2. tahun anggaran, akademi, tema, mitra, dan pegawai;
3. tiga pelaksanaan: sedang berjalan, akan datang, dan sudah selesai;
4. pengajuan dan penetapan rencana, SPF, bukti sampai lengkap, dan jumlah hasil peserta;
5. indikator PK, dasbor, lonceng, kalender, dan log audit; dan
6. pegawai biasa: wajib ganti kata sandi, pemantauan, dan akses yang ditolak.

Uji berjalan di lingkungan Docker terpisah yang dihapus setelah selesai, sehingga database pengembangan tidak berubah. CI menjalankannya di setiap PR.

Skrip yang sama dapat menyimpan tangkapan layar untuk panduan pengguna (`scripts/e2e-flow.sh panduan`). Panduannya disusun di PR berikutnya.

## Cara menguji

Jalankan `make e2e-flow`. Uji selesai dalam beberapa menit dan diakhiri dengan `1 passed`.

Hasil pemeriksaan lokal:

| Pemeriksaan | Hasil |
|---|---|
| Alur penuh, tanggal server sebenarnya | Lulus |
| Alur penuh, tanggal server 12 Mei 2026 | Lulus |

Kode aplikasi tidak berubah, sehingga PHPUnit dan uji UI per area mengandalkan CI.

## Kecepatan halaman

Diukur di container pengembangan dengan data sintetis yang digandakan, tanpa waktu jaringan dan peramban.

| Halaman | 151 pelatihan | 904 pelatihan |
|---|---|---|
| Dasbor | 0,12 sampai 0,20 detik | 0,75 sampai 0,86 detik |
| Kalender | 0,11 detik | 0,77 detik |
| Panel lonceng | 0,21 detik | 0,82 detik |
| Daftar pelatihan | 0,11 detik | 0,54 detik |
| Formulir pelaksanaan | 0,11 sampai 0,16 detik | 0,51 sampai 0,61 detik |
| Halaman lain | 0,07 sampai 0,10 detik | 0,49 sampai 0,53 detik |

Jumlah query dasbor tetap 25 pada kedua ukuran data. Waktu bertambah karena lonceng menghitung seluruh pelatihan pada tahun anggaran yang dipilih di setiap halaman. Bila satu tahun anggaran kelak berisi ratusan pelatihan dan terasa lambat, jumlah pada lonceng dapat disimpan sementara. Saat ini belum diperlukan.

## Area UI terdampak

Tidak ada perubahan tampilan. Berkas bersama di `e2e/support/` berubah, sehingga CI menjalankan semua area.

## Keamanan & data pribadi

Uji memakai nama, NIP, dan tautan sintetis. Kata sandi akun dibuat acak di setiap eksekusi dan tidak disimpan. Tidak ada dependensi, migrasi, atau data pribadi baru.
