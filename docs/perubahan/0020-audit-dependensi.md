# 0020: Pembaruan dependensi untuk menutup celah keamanan

- Branch: `fix/audit-dependensi`
- Tanggal: 25 Desember 2026
- Acuan: audit Composer di CI gagal pada PR #38

## Ringkasan

Audit Composer menemukan 73 celah keamanan pada 12 paket: 10 tinggi, 51 sedang, dan 12 rendah. Setelah pembaruan ini, `composer audit --locked` tidak menemukan celah.

Hanya `composer.lock` yang berubah. Batas versi di `composer.json` tetap, dan tidak ada kode aplikasi yang diubah.

## Paket yang diperbarui

| Paket | Sebelum | Sesudah |
|---|---|---|
| guzzlehttp/guzzle | 8.3.1 | 8.8.1 |
| laravel/framework | 13.40.0 | 13.49.0 |
| laravel/pint (pengembangan) | 1.32.1 | 1.33.0 |
| league/commonmark | 2.10.7 | 2.11.5 |
| nesbot/carbon | 3.15.1 | 3.16.1 |
| symfony/error-handler | 8.1.10 | 8.2.2 |
| symfony/http-foundation | 8.1.11 | 8.2.2 |
| symfony/http-kernel | 8.1.11 | 8.1.15 |
| symfony/mailer | 8.1.10 | 8.1.15 |
| symfony/mime | 8.1.10 | 8.2.2 |
| symfony/routing | 8.1.11 | 8.1.15 |
| vlucas/phpdotenv | 5.8.0 | 5.8.1 |

Paket turunan yang ikut berubah: guzzlehttp/promises (3.1.0 ke 3.2.0), guzzlehttp/psr7 (3.2.0 ke 3.7.0), dan symfony/polyfill-deepclone 1.44.1 (baru, dibutuhkan paket di atas).

## Hubungan dengan PR #29

PR #29 dari Dependabot juga memperbarui kelompok Laravel. Hasil CI-nya hijau pada 23 November 2026, tetapi *lock file*-nya masih memuat 52 celah menurut data audit 25 Desember 2026. PR ini mencakup celah tersebut.

## Pengujian

| Pemeriksaan | Hasil lokal |
|---|---|
| `make lint` | Lulus |
| `make stan` | Lulus, tanpa galat |
| `make coverage` | 418 tes lulus, cakupan baris 98,68% |
| `make audit` | Composer dan npm lulus |
| `make e2e` (seluruh area) | 40 lulus, 1 dilewati karena semua tim di database lokal sudah memiliki ketentuan SOP |

## Area UI terdampak

Seluruh area diuji karena kerangka kerja berubah. Tidak ada perubahan tampilan.

## Keamanan & data pribadi

- Tidak ada data pribadi baru, kredensial, atau perubahan kontrol keamanan.
- Versi 0.1.0 yang sudah dirilis masih memakai paket lama. Rilis baru diperlukan agar image produksi memuat pembaruan ini.
