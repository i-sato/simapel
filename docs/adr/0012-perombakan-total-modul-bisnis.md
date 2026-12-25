# ADR 0012: Perombakan total modul bisnis

- Status: Diterima (25 Desember 2026)
- Terkait: keputusan B16 sampai B19 di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md), [rencana demo](../rencana-demo.md)
- Menggantikan: [ADR 0008](0008-model-peran-berlapis.md), [ADR 0009](0009-status-pelatihan-dan-learning-path.md), [ADR 0010](0010-ketentuan-sop-berversi.md), [ADR 0011](0011-wilayah-kerja-zona-waktu-mitra.md)

## Konteks

Alur bisnis disusun ulang dari jadwal pelatihan yang nyata. Pusatnya bergeser dari pelatihan milik tim kerja ke pelaksanaan berbasis tanggal dan lokasi. Tim kerja, penugasan, ketentuan SOP berversi, template WA, beban kerja, dan *learning path* tidak dipakai lagi. SIMAPEL belum pernah dipasang dan belum berisi data asli.

## Keputusan

1. Seluruh modul bisnis versi 0.1.0 dihapus beserta tabel, tampilan, dan tesnya. Versi itu tetap dapat dibuka melalui tag `v0.1.0`.
2. Yang dipertahankan adalah login, keamanan akun, log audit, pegawai, mitra, uji arsitektur, Docker, dan CI.
3. Hak akses hanya memakai peran global. Super Admin mengelola semua data, sedangkan Pegawai hanya membaca dasbor dan daftar mitra. Kapabilitas Admin (`can_be_admin`) dihapus.
4. Migrasi lama diganti dengan migrasi awal yang bersih, bukan ditambah migrasi penghapus tabel. Database yang sudah ada harus dibuat ulang dengan `make fresh`.
5. Wilayah kerja tetap DIY, Jawa Tengah, dan Bali. Zona waktunya dihapus karena hanya dipakai template WA.
6. Kode bersama yang untuk sementara tidak dipakai (`DateRange`, `HttpUrl`) ikut dihapus. Tahap yang membutuhkannya dapat mengambilnya kembali dari riwayat Git.

## Konsekuensi

- Database lama tidak dapat dimigrasikan. Hal ini dapat diterima karena belum ada data asli.
- Pembatasan peran wajib dirancang sebelum data asli dimasukkan.
- Sampai tahap 3 selesai, aplikasi hanya berisi data dasar.

## Alternatif yang ditolak

| Alternatif | Alasan ditolak |
|---|---|
| Menyesuaikan modul lama sedikit demi sedikit | Struktur data dan perannya berbeda, sehingga kode lama dan baru akan bercampur |
| Membuat repositori baru | Fondasi teknis, CI, dan riwayat keputusan akan hilang |
| Menambah migrasi yang menghapus tabel lama | Menyisakan riwayat skema yang tidak pernah dipakai di server mana pun |
