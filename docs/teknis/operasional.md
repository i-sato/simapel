# Panduan operasional

Panduan ini ditujukan bagi petugas teknis yang menjalankan SIMAPEL: instalasi, akun pertama, pembaruan versi, backup, log, dan pemeriksaan kesehatan. Server production **belum ditentukan** (lihat [ci-cd.md](../ci-cd.md)). Karena itu, langkah production di bawah bersifat umum dan perlu disesuaikan dengan server yang dipilih (wajib berada di Indonesia, PP 71/2019).

## 1. Lingkungan

<!-- tabel: Lingkungan -->

| Lingkungan | Cara menjalankan | Data |
|---|---|---|
| Pengembangan/UAT lokal | Docker Compose + `make` ([pengembangan.md](../pengembangan.md)) | Kosong, atau data uji sintetis dari `make e2e` |
| Production | Image `ghcr.io/i-sato/simapel:<versi>` + nginx + MySQL 8.4 | Data nyata; hanya setelah checklist go-live terpenuhi |

## 2. Instalasi lokal

```sh
git clone https://github.com/i-sato/simapel.git
cd simapel
make setup      # .env dengan kata sandi DB acak, build image, dependensi, APP_KEY, migrasi, seeder
make user       # akun pertama (interaktif; kata sandi diminta tersembunyi)
```

Aplikasi terbuka di http://localhost:8080. Prasyarat, letak Dockerfile, dan langkah tanpa `make` ada di [pengembangan.md](../pengembangan.md#pertama-kali). `make setup` cukup dijalankan sekali; setelah komputer dinyalakan ulang, pakai `make up`.

Mengosongkan database untuk simulasi:

```sh
make fresh      # MENGHAPUS seluruh data lokal, lalu membuat ulang tabel
make user       # membuat Super Admin
```

Perintah harian lain: `make down`, `make logs`, `make shell`, `make migrate`, `make ci`. Daftar lengkap: `make help`.

## 3. Akun pertama dan pemulihan akses

- **Tidak ada akun maupun kata sandi bawaan.** Akun pertama dibuat dari server:

  ```sh
  docker compose exec app php artisan simapel:user:create --role=super_admin
  ```

- **Bila satu-satunya Super Admin lupa kata sandi**, buat Super Admin baru dengan perintah di atas. Setelah itu, reset kata sandi akun lama dari menu Pegawai. Pembuatan akun lewat CLI tercatat di audit dengan kanal `cli`.
- **Minimal satu Super Admin aktif** selalu dipertahankan oleh aplikasi. Super Admin tidak dapat menurunkan peran atau menonaktifkan dirinya sendiri.

## 4. Pembaruan versi

### Lokal

```sh
git pull
make build      # bila Dockerfile/dependensi berubah
make migrate
```

### Production (umum, sesuaikan dengan server)

1. Baca `CHANGELOG.md` dan catatan `docs/perubahan/` untuk versi tujuan, terutama bagian migrasi.
2. **Backup database** (bagian 5) sebelum pembaruan.
3. Tarik image bertag versi, misalnya `ghcr.io/i-sato/simapel:<versi>`. Jangan memakai `latest` di production.
4. Jalankan migrasi dari container aplikasi versi baru:

   ```sh
   php artisan migrate --force
   ```

5. Opsional, untuk kinerja: `php artisan optimize`, yang meng-cache konfigurasi, route, dan view. Jalankan ulang setiap kali `.env` berubah.
6. Pastikan penjadwal berjalan (bagian 7), karena tahun anggaran berikutnya dibuat olehnya.
7. Pastikan pemeriksaan kesehatan `GET /up` merespons 200 dan login berjalan.
8. Bila gagal, pulihkan backup dan jalankan image versi sebelumnya.

`DB::prohibitDestructiveCommands()` aktif di production, sehingga perintah seperti `migrate:fresh` ditolak.

## 5. Backup dan pemulihan database

Contoh untuk lingkungan Docker Compose proyek ini (sudah diuji). Untuk production, gunakan pengguna database dan lokasi penyimpanan sesuai kebijakan instansi.

```sh
# Backup (konsisten tanpa mengunci tabel)
docker compose exec -T db sh -c 'exec mysqldump --single-transaction --no-tablespaces \
  --default-character-set=utf8mb4 -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' \
  > simapel-$(date +%Y%m%d-%H%M).sql

# Pemulihan (MENIMPA isi database tujuan)
docker compose exec -T db sh -c 'exec mysql --default-character-set=utf8mb4 \
  -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < simapel-YYYYMMDD-HHMM.sql
```

Ketentuan:
- **Berkas backup memuat data pribadi** (nama, NIP, jabatan, audit). Enkripsi berkasnya, simpan di Indonesia, batasi aksesnya, dan jangan pernah memasukkannya ke repository, tiket, atau artefak CI.
- **Uji pemulihan secara berkala** di lingkungan terpisah.
- **Frekuensi dan masa simpan** mengikuti kebijakan instansi (JRA), yang saat ini masih menunggu keputusan.
- **`APP_KEY` ikut menentukan** apakah sesi dan data terenkripsi masih bisa dibaca. Simpan `APP_KEY` production di tempat aman, terpisah dari backup database.

## 6. Log dan audit

<!-- tabel: Sumber Log dan Audit -->

| Sumber | Lokasi | Isi |
|---|---|---|
| Log aplikasi | `storage/logs/laravel-YYYY-MM-DD.log` (harian, 30 hari) | Galat aplikasi; level `warning` atau lebih tinggi di production |
| Log container | `docker compose logs <layanan>` | nginx, PHP-FPM, MySQL |
| Audit log | Tabel `audit_logs` (append-only) | Login serta perubahan akun dan seluruh data bisnis ([katalog](spesifikasi-teknis.md#9-katalog-peristiwa-audit)) |

Super Admin membaca audit lewat menu akun, Log audit. Halaman itu tidak menampilkan alamat IP dan perangkat. Untuk investigasi yang memerlukannya, gunakan query berikut dengan akses baca saja:

```sql
-- Login gagal/dibatasi 24 jam terakhir
SELECT occurred_at, event_type, ip_address, description
FROM audit_logs
WHERE event_type IN ('auth.login_failed', 'auth.login_throttled')
  AND occurred_at >= NOW() - INTERVAL 1 DAY
ORDER BY occurred_at DESC;

-- Riwayat perubahan satu mitra
SELECT a.occurred_at, a.event_type, u.name AS pelaku, a.description, a.context
FROM audit_logs a LEFT JOIN users u ON u.id = a.actor_user_id
WHERE a.subject_type = 'partner' AND a.subject_id = 123
ORDER BY a.occurred_at;
```

## 7. Penjadwal dan pemeriksaan kesehatan

Tugas terjadwal didefinisikan di `routes/console.php`:

<!-- tabel: Tugas Terjadwal -->

| Perintah | Waktu | Fungsi |
|---|---|---|
| `simapel:fiscal-year:prepare` | Setiap hari 00.10 WIB | Mulai 15 Desember, membuat tahun anggaran berikutnya bila belum ada |

- Lokal: berjalan sebagai layanan `scheduler` di Docker Compose. Periksa dengan `docker compose ps scheduler`.
- Production: jalankan **satu** container tambahan dari image yang sama dengan perintah `php artisan schedule:work`, atau cron `* * * * * php artisan schedule:run` di container aplikasi.
- Menjalankan manual: `php artisan simapel:fiscal-year:prepare`. Aman diulang.
- Bila tahun anggaran belum terbentuk sampai pergantian tahun, Super Admin membuatnya di layar Tahun anggaran dan akademi.

Pemeriksaan kesehatan:

- `GET /up`: endpoint kesehatan Laravel (tanpa login).
- `docker compose ps`: status layanan. `db` memiliki healthcheck `mysqladmin ping`; image production memiliki `HEALTHCHECK php-fpm -t`.
- Tanda masalah yang perlu dipantau:
  - lonjakan `auth.login_throttled`;
  - galat 5xx di log nginx;
  - ruang disk untuk database dan log.

## 8. Sebelum go-live

Lengkapi semua butir berikut sebelum memasukkan data nyata:
1. Checklist pengerasan production di [keamanan.md](../keamanan.md):
   - `APP_DEBUG=false`, `LOG_LEVEL=warning`;
   - HTTPS, `SESSION_SECURE_COOKIE=true`, HSTS;
   - pengguna DB tanpa hak DDL;
   - `TRUSTED_PROXIES`;
   - backup terenkripsi di Indonesia;
   - pemantauan dan alarm;
   - penetration test.
2. Butir keamanan dan PDP yang belum terpenuhi di [keamanan.md](../keamanan.md#celah-yang-diketahui-rencana) dan [kepatuhan-pdp.md](../kepatuhan-pdp.md#keputusan-yang-dibutuhkan-dari-instansi): pembatasan peran, MFA, retensi audit (JRA), keputusan PPDP/dasar pemrosesan, prosedur insiden 3×24 jam.
3. **Jangan menjalankan `E2eSeeder` di production.** Seeder tersebut menolak berjalan di production.

## 9. Pemecahan masalah

Lihat bagian pemecahan masalah di [pengembangan.md](../pengembangan.md). Kasus yang sering muncul:

<!-- tabel: Masalah Operasional yang Sering Muncul -->

| Gejala | Penyebab / solusi |
|---|---|
| `docker-credential-desktop: executable file not found` | Tambahkan `/Applications/Docker.app/Contents/Resources/bin` ke `PATH` (macOS) |
| Docker tidak merespons | Jalankan Docker Desktop (`open -a Docker` di macOS) |
| Uji UI gagal karena versi Playwright | Versi image di `compose.yaml` harus sama dengan `@playwright/test`; jalankan `./scripts/check-playwright-version.sh` |
