# ADR 0014: Tahun anggaran, pelaksanaan, dan penjadwal

- Status: Diusulkan (26 Desember 2026), berlaku setelah PR tahap 3 di-merge
- Terkait: [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md) B1, B2, B9, B20 sampai B23, B33, B34, B37; [rencana demo](../rencana-demo.md)

## Konteks

Berkas jadwal menunjukkan beberapa pelatihan dapat berlangsung pada tanggal beririsan di satu lokasi. Susunan akademi berbeda antartahun, dan tahun anggaran berikutnya harus dibuat otomatis mulai 15 Desember. Aplikasi sebelumnya belum memiliki tugas terjadwal.

## Keputusan

1. **Pelaksanaan** (`executions`) menyimpan periode, lokasi, dan status rencana. **Pelatihan** (`trainings`) berada di dalamnya dan memiliki tanggal sendiri. Keduanya disimpan bersama lewat satu entitas domain `Execution`.
2. Status rencana disimpan. Status pelatihan dihitung dari tanggal hari ini, sehingga tidak perlu tugas yang memperbaruinya. Hanya pembatalan yang disimpan (`cancelled_at`).
3. Akademi menjadi data per tahun anggaran, bukan enum.
4. Irisan tanggal dibaca langsung dari database dan ditampilkan sebagai informasi. Pengguna memilih gabung atau pisah hanya bila lokasinya sama.
5. Nama lokasi dibandingkan tanpa membedakan huruf besar, tanda baca, dan spasi ganda (`NameKey`, aturan yang sama dengan nama mitra).
6. Tahun anggaran berikutnya dibuat perintah `simapel:fiscal-year:prepare`, dijadwalkan setiap hari pukul 00.10 WIB lewat penjadwal Laravel. Di Docker, penjadwal berjalan sebagai layanan `scheduler` dengan image yang sama dengan `app`.

## Konsekuensi

- Server production perlu menjalankan penjadwal ([operasional.md](../teknis/operasional.md)). Bila penjadwal mati, tahun anggaran tetap dibuat saat penjadwal hidup lagi sebelum pergantian tahun, atau dibuat manual oleh Super Admin.
- Lokasi yang ditulis dengan ejaan berbeda, misalnya "Kab." dan "Kabupaten", tidak dikenali sebagai lokasi yang sama. Pelaksanaannya tetap tampil sebagai irisan di lokasi lain.
- Tabel gelombang, target wilayah, SPF, panitia, bukti, dan hasil ditambahkan pada tahap berikutnya dan merujuk ke dua tabel ini.
