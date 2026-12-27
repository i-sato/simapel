# Pengujian

## Piramida pengujian

<!-- tabel: Suite Pengujian -->

| Suite | Lokasi | Basis | Fokus |
|---|---|---|---|
| Unit | `tests/Unit` | `PHPUnit\Framework\TestCase` (tanpa Laravel) | Domain & Application dengan fake di `tests/Support/Fakes` |
| Architecture | `tests/Architecture` | PHPUnit murni | Aturan dependensi antar-layer |
| Feature | `tests/Feature` | `Tests\TestCase` + `RefreshDatabase` | HTTP, CLI, persistensi, keamanan, seeder |
| UI (E2E) | `e2e/tests` | Playwright di Docker | Alur pengguna nyata di browser |

Aturan proyek:
1. **Setiap perubahan disertai unit test.** Logika baru di Domain/Application wajib punya unit test; perilaku HTTP/CLI yang berubah wajib punya feature test.
2. **Coverage minimal 80% (baris)** ditegakkan oleh `scripts/coverage-check.php` di CI. Hasil terakhir dicatat di [spesifikasi teknis](teknis/spesifikasi-teknis.md) bagian 11.
3. **Uji UI hanya untuk area yang terdampak**, kecuali diminta lain (lihat bagian di bawah).

## Menjalankan

```sh
make test           # semua suite PHPUnit
make test-unit      # cepat, tanpa database
make test-arch      # aturan layer
make coverage       # dengan PCOV + ambang 80%
make e2e            # semua uji UI
make e2e-affected   # uji UI untuk area yang terdampak saja
make e2e-flow       # alur penuh dari database kosong, di lingkungan terpisah
```

Feature test memakai MySQL yang sama dengan production, tetapi pada database terpisah `simapel_testing`. `tests/TestCase.php` menolak menjalankan tes bila nama database tidak berakhiran `_testing`, sebelum `RefreshDatabase` sempat mengosongkan apa pun.

## Uji UI dengan Playwright di Docker

Playwright berjalan di container resmi `mcr.microsoft.com/playwright` (profil compose `e2e`) dan mengakses aplikasi lewat service `web`. Browser tidak perlu dipasang di host.

Versi image di `compose.yaml` **wajib sama** dengan `@playwright/test` di `e2e/package.json`. Bila berbeda, browser di image tidak cocok dan semua uji UI gagal. `scripts/check-playwright-version.sh` memeriksanya di awal `make e2e*` dan di CI. Dependabot tidak mengusulkan pembaruan Playwright; naikkan keduanya bersamaan secara manual:

```sh
# 1. ubah tag image di compose.yaml (mis. v1.66.0-noble), lalu:
docker compose --profile e2e run --rm --no-deps playwright \
  npm install --save-exact --no-audit --no-fund @playwright/test@1.66.0
./scripts/check-playwright-version.sh
```

Setiap eksekusi `make e2e*` menjalankan langkah berikut:
1. Membuat kata sandi acak untuk akun E2E. Kata sandi ini tidak pernah disimpan ke file.
2. Menjalankan `E2eSeeder` (idempoten, ditolak di production). Seeder membuat empat akun sintetis: Super Admin (`…0001`), akun nonaktif (`…0002`), akun wajib ganti kata sandi (`…0003`), dan pegawai biasa (`…0004`). Data yang dibuat spec (pegawai, mitra) memakai NIP sintetis unik per eksekusi sehingga uji dapat diulang pada database pengembangan. Data tersebut tertinggal di database lokal; jalankan `make fresh` bila database harus kosong.
3. Menjalankan Playwright. Login dilakukan sekali (`tests/auth.setup.ts`) lalu sesinya dipakai bersama melalui *storage state*.

### Tag area UI

| Tag | Spec | Cakupan |
|---|---|---|
| `@auth` | `auth.spec.ts` | Halaman masuk, kredensial salah, akun nonaktif, isian NIP hanya angka, tampilkan kata sandi, keluar |
| `@account` | `account.spec.ts` | Wajib ganti kata sandi awal, kebijakan kata sandi, tampilkan kata sandi per isian, NIP sendiri tersamar |
| `@dashboard` | `dashboard.spec.ts` | Menu, kelengkapan pelatihan berjalan, panel lonceng dan kegagalan memuatnya, rentang dan penyaring, tampilan ponsel, pemantauan oleh pegawai biasa. Langkah persiapan data dasar diuji di PHPUnit karena hanya tampil saat data kosong |
| `@kalender` | `kalender.spec.ts` | Ringkasan pelatihan dari linimasa, pengelompokan lokasi yang sama, lipat dan geser, klik geser beruntun di kalender dan dasbor, sesi berakhir saat menggeser, lompat dengan Pilih tanggal, klik masa pendaftaran, periode kosong, daftar di ponsel, baca saja untuk pegawai biasa |
| `@layout` | `layout.spec.ts` | Navigasi aktif, tautan lewati konten, panel tertutup dengan klik di luar, tampilan ponsel |
| `@security` | `security.spec.ts` | Header keamanan, nol pelanggaran CSP, no-store |
| `@errors` | `errors.spec.ts` | Halaman galat bertema |
| `@pegawai` | `pegawai.spec.ts` | Daftar pegawai (NIP tersamar), tambah pegawai, isian NIP hanya angka, impor CSV, akses ditolak untuk pegawai biasa |
| `@mitra` | `mitra.spec.ts` | Daftarkan mitra, tolak duplikat, ubah wilayah, daftar mitra baca saja untuk pegawai biasa |
| `@tema` | `tema.spec.ts` | Tambah, ubah, dan nonaktifkan tema, tolak nama setara, akses pegawai biasa |
| `@tahun-anggaran` | `tahun-anggaran.spec.ts` | Kelola akademi, tolak tahun ganda, pemilih tahun anggaran dengan keyboard, akses pegawai biasa |
| `@pelaksanaan` | `pelaksanaan.spec.ts` | Pengajuan sampai penetapan rencana, irisan digabung atau dipisah, tema dan petugas hanya dari daftar, batch otomatis, kalender dengan klik dan keyboard, pemberitahuan tanggal, gelombang, pengajar, panitia, SPF, bukti dan kelengkapannya, hapus draf, detail kepanitiaan pegawai, tampilan ponsel, baca saja untuk pegawai biasa |
| `@bukti-standar` | `bukti-standar.spec.ts` | Daftar bukti standar dari menu akun, tolak nama ganda, akses pegawai biasa |
| `@hasil-peserta` | `hasil-peserta.spec.ts` | Isi dan perbaiki jumlah, persentase otomatis, total saja, konfirmasi isian yang belum disimpan, tampilan ponsel, baca saja untuk pegawai biasa |
| `@target-pk` | `target-pk.spec.ts` | Tambah, ubah, dan hapus indikator, capaian, tampilan ponsel, baca saja untuk pegawai biasa |
| `@audit` | `audit.spec.ts` | Daftar dan penyaring log audit, akses pegawai biasa |
| `@setup` | `auth.setup.ts` | Selalu ikut dijalankan |

Uji berjalan dengan **satu worker**. Uji Super Admin berbagi satu sesi dari `auth.setup.ts` (login dibatasi per IP), sehingga eksekusi paralel membuat pesan flash dan error formulir tertukar antaruji.

### Uji UI terdampak saja

`make e2e-affected` membandingkan perubahan terhadap `BASE_REF` (default `origin/main`, atau `main` bila belum ada remote), termasuk file yang belum di-commit. Pemetaan dilakukan oleh `e2e/impact-map.json`:
- **path tertentu** dipetakan ke tag (mis. `resources/views/auth/**` → `@auth`);
- **file global** (layout, CSS/JS, middleware, provider, route, migrasi, Docker) menjalankan semua uji;
- **spec yang berubah** menjalankan spec itu sendiri;
- **kode aplikasi yang belum dipetakan** menjalankan semua uji dan dilaporkan, sebagai pengingat untuk memperbarui peta;
- **dokumentasi, tes PHP, dan workflow CI** tidak memicu uji UI.

Resolver ini punya unit test sendiri: `docker compose --profile e2e run --rm playwright node --test scripts/`.

Di CI, PR menjalankan uji UI terdampak, sedangkan push ke `main` dan `workflow_dispatch` dengan `e2e_scope=all` menjalankan semua uji.

### Alur penuh dari database kosong

`make e2e-flow` menjalankan satu uji panjang di `e2e/flow/`: akun pertama lewat perintah CLI, tahun anggaran, akademi, tema, mitra, pegawai, pelaksanaan, bukti, hasil peserta, target PK, sampai rekap di dasbor. Uji ini juga membuka aplikasi sebagai pegawai biasa.

Uji berjalan di project Docker Compose tersendiri (`simapel-flow`, port 8090 dan 3317) yang dihapus setelah selesai, sehingga database pengembangan tidak berubah. CI menjalankannya di setiap PR.

`scripts/e2e-flow.sh panduan` menjalankan uji yang sama sambil menyimpan tangkapan layar ke `e2e/guide/` untuk panduan pengguna.

### Laporan

Laporan HTML ada di `e2e/playwright-report/index.html`. Trace dan screenshot disimpan hanya untuk tes yang gagal, di `e2e/test-results/`.

## Alternatif yang dipertimbangkan

<!-- tabel: Alternatif Alat Uji UI -->

| Opsi | Kelebihan | Alasan tidak dipilih (saat ini) |
|---|---|---|
| Laravel Dusk | PHP, satu bahasa dengan backend | Butuh ChromeDriver/Selenium; tooling (trace viewer, codegen) lebih terbatas |
| Pest 4 browser testing | PHP, berbasis Playwright | Tim referensi memakai PHPUnit; menambah framework uji baru |
| Playwright di host | Tanpa Docker | Versi browser berbeda antar-mesin; tidak sama dengan CI |
