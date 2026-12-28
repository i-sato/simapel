# SIMAPEL

Sistem Informasi Pengelolaan Pelatihan, BLSDM Komdigi Yogyakarta (wilayah layanan DIY, Jawa Tengah, dan Bali).

SIMAPEL adalah sistem pendukung administrasi dan pemantauan pelatihan regional. Isinya mencakup rencana dan jadwal pelaksanaan, pendaftaran, surat, bukti pertanggungjawaban, hasil peserta, dan capaian Perjanjian Kinerja. SIMAPEL tidak menggantikan DTS/Digitalent pusat.

| Komponen | Versi | Alasan |
|---|---|---|
| Laravel | 13.x | Rilis terbaru; perbaikan keamanan hingga 17 Maret 2028 |
| PHP | 8.5 (minimal 8.4) | Dukungan keamanan hingga 31 Desember 2029 |
| MySQL | 8.4 LTS | Teknologi sama dengan referensi; seri 8.0 sudah EOL |
| Frontend | Blade + CSS/JS statis | Tema terang dengan font dan ikon lokal (ADR 0013); tanpa langkah build |
| Uji UI | Playwright 1.65 di Docker | Lihat [docs/pengujian.md](docs/pengujian.md) |

## Memasang di komputer baru (Docker)

Prasyarat: Docker Desktop (atau Docker Engine dengan Compose v2), `make`, dan `git`. Pengguna Windows menjalankannya di WSL2. PHP, Composer, MySQL, dan Node.js tidak perlu dipasang.

```sh
git clone https://github.com/i-sato/simapel.git
cd simapel
make setup   # .env dengan kata sandi acak, build image, composer install, APP_KEY, migrasi
make user    # buat akun pertama (Super Admin), kata sandi diminta tersembunyi
```

Buka <http://localhost:8080> lalu masuk dengan NIP dan kata sandi akun tersebut. Pemasangan pertama memerlukan internet dan beberapa menit untuk mengunduh image. Database dimulai kosong; langkah mengisinya ada di [panduan pengguna](docs/panduan/panduan-pengguna.md).

Berkas Docker:

| Berkas | Isi |
|---|---|
| [compose.yaml](compose.yaml) | Seluruh layanan: aplikasi, penjadwal, web server, database |
| [docker/php/Dockerfile](docker/php/Dockerfile) | Image aplikasi, dengan target `dev` untuk pengembangan dan `prod` untuk server |
| [docker/nginx/](docker/nginx/), [docker/mysql/](docker/mysql/) | Konfigurasi web server dan pembuatan database uji |

Bila port 8080 atau 3307 sudah dipakai, atau pemasangan gagal, lihat [docs/pengembangan.md](docs/pengembangan.md#pemecahan-masalah).

| Perintah | Fungsi |
|---|---|
| `make up` / `make down` | Menjalankan / menghentikan service (data database tetap tersimpan) |
| `make test` | Semua PHPUnit (Unit, Architecture, Feature) |
| `make coverage` | PHPUnit + coverage, gagal bila di bawah 80% |
| `make lint` / `make fix` | Cek / rapikan gaya kode (Pint) |
| `make stan` | Analisis statis Larastan level 8 |
| `make e2e` | Semua uji UI Playwright |
| `make e2e-affected` | Uji UI hanya untuk area yang terdampak perubahan |
| `make e2e-flow` | Alur penuh dari database kosong, di lingkungan terpisah |
| `make ci` | Rangkaian pemeriksaan seperti CI |
| `make tools` | Adminer di <http://localhost:8081> |

Daftar lengkap tersedia lewat `make help`. Untuk perintah tanpa `make`, lihat [docs/pengembangan.md](docs/pengembangan.md).

## Struktur

```
app/
  Domain/          aturan bisnis murni (tanpa framework)
  Application/     use case + port (interface)
  Infrastructure/  implementasi port (Eloquent, hashing, sesi, waktu)
  Models/          model Eloquent (persistensi)
  Http/ View/ Console/   presentasi (controller, request, middleware, view composer, CLI)
docker/            Dockerfile (dev/prod), nginx, inisialisasi MySQL
e2e/               Playwright (spec, peta area terdampak, script)
docs/              dokumentasi teknis, panduan pengguna, keamanan, proses bisnis, ADR
tests/             Unit, Architecture, Feature (PHPUnit)
```

## Dokumentasi

- Pemakai aplikasi: [panduan pengguna](docs/panduan/panduan-pengguna.md) ([Word](docs/word/panduan-pengguna-simapel.docx)).
- Pimpinan dan lampiran laporan: [laporan pengembangan](docs/laporan/laporan-simapel.md) ([Word](docs/word/laporan-simapel.docx)).
- Pengembang dan pengelola sistem: [docs/README.md](docs/README.md), atau [dokumentasi teknis dalam satu berkas Word](docs/word/dokumentasi-teknis-simapel.docx).

Aturan kerja untuk developer dan AI agent ada di [AGENTS.md](AGENTS.md).

## Status

Versi saat ini: **0.2.0**, siap uji penerimaan ([catatan rilis](docs/rilis/v0.2.0.md)).

Seluruh modul demo tersedia: akun, pegawai, mitra, tema, tahun anggaran dan akademi, pelaksanaan dan pelatihan, bukti pertanggungjawaban, hasil peserta, target PK, kalender, dasbor, dan log audit. SIMAPEL belum dipasang di server dan belum boleh diisi data asli sampai [daftar periksa keamanan](docs/keamanan.md#pengerasan-production-checklist) terpenuhi.

Status lengkap ada di [docs/serah-terima.md](docs/serah-terima.md). Versi sebelumnya tersedia melalui tag `v0.1.0`.
