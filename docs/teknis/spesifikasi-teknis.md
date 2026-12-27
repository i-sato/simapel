# Spesifikasi teknis SIMAPEL

Dokumen ini adalah rujukan teknis bagi pengembang dan pengelola sistem. Isinya sesuai dengan aplikasi per 27 Desember 2026, setelah seluruh modul [rencana demo](../rencana-demo.md) selesai. Spesifikasi versi 0.1.0 dapat dibuka melalui tag `v0.1.0`. Dokumen pendamping:

<!-- tabel: Dokumen Pendamping -->

| Topik | Dokumen |
|---|---|
| Struktur database | [model-data.md](model-data.md) |
| Aktor dan use case | [use-case.md](use-case.md) |
| Hak akses per peran | [hak-akses.md](hak-akses.md) |
| Status dan alur proses | [alur-dan-status.md](alur-dan-status.md) |
| Operasional (instalasi, backup, pembaruan) | [operasional.md](operasional.md) |
| Arsitektur berlapis | [../arsitektur.md](../arsitektur.md) |
| Keamanan dan PDP | [../keamanan.md](../keamanan.md), [../kepatuhan-pdp.md](../kepatuhan-pdp.md) |
| Pengujian dan CI/CD | [../pengujian.md](../pengujian.md), [../ci-cd.md](../ci-cd.md) |
| Keputusan arsitektur | [../adr/](../adr/) |

## 1. Ruang lingkup

SIMAPEL (Sistem Informasi Pengelolaan Pelatihan) adalah sistem pendukung administrasi dan pemantauan pelatihan regional BLSDM Komdigi Yogyakarta untuk wilayah kerja DIY, Jawa Tengah, dan Bali. SIMAPEL **tidak menggantikan** DTS/Digitalent pusat; pendaftaran peserta tetap berlangsung di Digitalent.

**Tersedia saat ini:** akun dan keamanan, pegawai, mitra dan wilayah kerja, tema pelatihan, tahun anggaran dan akademi, pelaksanaan dan pelatihan beserta pendaftaran dan persiapannya, bukti pertanggungjawaban dan daftar bukti standar, hasil peserta, target dan capaian PK, kalender pelaksanaan, dasbor pemantauan, panel "Perlu tindakan", serta log audit.

**Di luar demo:** MFA, assessment dan sertifikat (ADR 0007), unggah berkas, notifikasi email, serta penyimpanan data peserta.

## 2. Teknologi

<!-- tabel: Teknologi yang Dipakai -->

| Komponen | Versi | Catatan |
|---|---|---|
| PHP | 8.5 (FPM, Debian trixie) | `composer.json` mensyaratkan `^8.4` (ADR 0001) |
| Laravel | 13.49 | Blade untuk tampilan; tanpa framework/build frontend |
| MySQL | 8.4 LTS | `utf8mb4_unicode_ci` (ADR 0002) |
| nginx | 1.31 (alpine) | Reverse proxy ke PHP-FPM, menyajikan aset statis |
| CSS/JS | Statis di `public/` | `public/css/simapel.css` (tema terang), `public/js/simapel.js`, `public/js/combobox.js` (pilihan yang dapat dicari), `public/js/day-calendar.js` (kalender dengan jumlah pelaksanaan), `public/js/timeline.js` (geser, lompat tanggal, dan lipat linimasa), `public/js/execution-form.js` (periode, batch, dan formulir pelaksanaan), `public/js/result-form.js` dan `public/js/indicator-form.js` (pratinjau hitungan), font Poppins di `public/fonts/`, ikon di `public/icons/` (ADR 0004, ADR 0013) |
| PHPUnit | 13.4 | Unit, feature, dan uji arsitektur |
| Larastan / PHPStan | 3.14 / 2.3 (level 8) | Analisis statis |
| Laravel Pint | 1.32 | Gaya kode |
| Playwright | 1.65 (image `mcr.microsoft.com/playwright:v1.65.0-noble`) | Uji UI di Docker (ADR 0005) |

## 3. Arsitektur

Clean architecture pragmatis (ADR 0003, [arsitektur.md](../arsitektur.md)), ditegakkan otomatis oleh `tests/Architecture/LayerDependencyTest`:

<!-- gambar: Lapisan Aplikasi -->

```mermaid
flowchart LR
    P["Presentation<br/>app/Http, app/View, app/Console<br/>Blade"] --> A["Application<br/>app/Application<br/>use case + port"]
    A --> D["Domain<br/>app/Domain<br/>aturan bisnis murni"]
    I["Infrastructure<br/>app/Infrastructure, app/Models,<br/>app/Providers"] -. "mengimplementasikan port" .-> A
    I --> D
    P -. "membaca model untuk tampilan" .-> M[("MySQL")]
    I --> M
```

<!-- tabel: Modul dan Isinya per Lapisan -->

| Modul | Domain (aturan) | Application (use case/query) |
|---|---|---|
| Identity | `Nip`, `Role`, `EmployeeProfile`, `PasswordPolicy` | buat akun, ubah pegawai, aktif/nonaktif, reset dan ganti kata sandi, impor CSV |
| Partner | `Partner` | simpan mitra |
| Theme | `Theme` | tambah, ubah nama, aktif/nonaktif tema |
| FiscalYear | `FiscalYear`, `Academy` | buat dan aktifkan tahun anggaran, kelola akademi, siapkan tahun berikutnya |
| Execution | `Execution`, `Training`, `TrainingTerms`, `Enrolment`, `FacilitationLetter`, `Logistics`, status rencana, pelatihan, dan SPF | simpan, gabung, ajukan, tetapkan, kembalikan, batalkan, perbarui SPF |
| Accountability | `Evidence`, `StandardEvidence`, `Completeness`, `ParticipantLetters` | kelola bukti dan daftar bukti standar, isi tautan pelatihan, buka daftar peserta, hapus draf |
| Audit | `AuditEventType` | port pencatatan; dibaca halaman Log audit |
| Monitoring | `ActionList`, `Urgency`, `WorkingDays`, `TimelineWindow`, `TimelineSpan`, `OverlapGroups` | hanya baca, tanpa use case; data disusun `app/Http/Support/MonitoredYear` |
| Result | `ParticipantResult`, `HeadCount`, `ResultStage`, `ResultTotals` | isi hasil peserta |
| Performance | `PerformanceIndicator`, `IndicatorUnit` | kelola indikator PK |
| Shared | `WorkRegion`, `DateRange`, `NameKey`, `Percentage`, `BusinessRuleViolation` | port `Clock`, `Transaction`, `AuditTrail` |

Prinsip penting:
- **Semua perubahan data lewat use case.** Perubahan data dan jejak auditnya ditulis dalam satu transaksi.
- **Waktu dari port `Clock`**, dengan zona waktu aplikasi `Asia/Jakarta`.
- **Pelanggaran aturan bisnis** (`BusinessRuleViolation`) dipetakan menjadi pesan di field formulir. Penolakan hak akses dari use case (`AccessDenied`) menjadi 403.
- **Mode ketat Eloquent** aktif di luar production: *lazy loading* dan atribut tak terdaftar langsung gagal.

## 4. Lingkungan runtime

### Docker (pengembangan dan uji)

<!-- tabel: Layanan Docker -->

| Layanan | Image | Port host | Fungsi |
|---|---|---|---|
| app | `simapel-app:dev` (target `dev` dari `docker/php/Dockerfile`) | — | PHP-FPM + Composer |
| scheduler | `simapel-app:dev` | — | Tugas terjadwal (`php artisan schedule:work`) |
| web | `nginx:1.31-alpine` | `127.0.0.1:${APP_PORT}` (bawaan 8080) | HTTP |
| db | `mysql:8.4` | `127.0.0.1:${FORWARD_DB_PORT}` (bawaan 3307) | Database `simapel` + `simapel_testing` |
| adminer | `adminer:6.3.0-standalone` (profil `tools`) | `127.0.0.1:${ADMINER_PORT}` (bawaan 8081) | Peramban database (lokal saja) |
| playwright | `mcr.microsoft.com/playwright:v1.65.0-noble` (profil `e2e`) | — | Uji UI |

### Image production

- Dibangun dari target `prod` di `docker/php/Dockerfile`: dependensi tanpa paket dev, berjalan sebagai pengguna `www-data`, dengan `HEALTHCHECK php-fpm -t`.
- Diterbitkan workflow `release-image.yml` ke `ghcr.io/i-sato/simapel` saat tag `v*.*.*` di-push (0.1.0: `ghcr.io/i-sato/simapel:0.1.0`, beserta SBOM dan provenance).
- Batas PHP: `memory_limit` 256M, `upload_max_filesize` 10M, `post_max_size` 12M; `expose_php` off. nginx: `server_tokens off`, `client_max_body_size` 12m.
- Endpoint kesehatan Laravel: `GET /up`.

## 5. Konfigurasi (variabel lingkungan)

<!-- tabel: Variabel Lingkungan -->

| Variabel | Bawaan contoh | Keterangan |
|---|---|---|
| `APP_ENV` | `local` | `production` di server |
| `APP_DEBUG` | `true` | **Wajib `false` di production** |
| `APP_KEY` | dibuat `make setup` | Kunci enkripsi sesi; simpan aman, jangan diganti tanpa rencana |
| `APP_URL` | `http://localhost:8080` | URL publik |
| `APP_TIMEZONE` | `Asia/Jakarta` | Dasar perhitungan tanggal |
| `APP_LOCALE` | `id` | Bahasa Indonesia |
| `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | `db`, `simapel`, `simapel`, acak | Kata sandi diisi acak oleh `make setup` |
| `SESSION_DRIVER` | `database` | Sesi di tabel `sessions` |
| `SESSION_LIFETIME` | 60 | Menit tanpa aktivitas |
| `SESSION_EXPIRE_ON_CLOSE` | `true` | Sesi berakhir saat peramban ditutup |
| `SESSION_ENCRYPT` | `true` | Isi sesi terenkripsi |
| `SESSION_SECURE_COOKIE` | `false` | **Wajib `true` di production (HTTPS)** |
| `SESSION_SAME_SITE` | `lax` | |
| `BCRYPT_ROUNDS` | 12 | Biaya hash kata sandi |
| `LOG_STACK`, `LOG_DAILY_DAYS`, `LOG_LEVEL` | `daily`, 30, `debug` | Production minimal `warning` |
| `CACHE_STORE`, `QUEUE_CONNECTION` | `database` | |
| `MAIL_MAILER` | `log` | Email belum dipakai (ditunda) |
| `TRUSTED_PROXIES` | kosong | IP reverse proxy tepercaya, dipisah koma |
| `SIMAPEL_LOGIN_MAX_ATTEMPTS`, `SIMAPEL_LOGIN_DECAY_SECONDS` | 5, 300 | Batas percobaan login per NIP+IP |
| `APP_PORT`, `FORWARD_DB_PORT`, `ADMINER_PORT`, `HOST_UID`, `HOST_GID` | 8080, 3307, 8081, 1000, 1000 | Docker lokal |
| `E2E_NIP` / `E2E_PASSWORD` | `999900000000000001` / acak per eksekusi | Hanya uji E2E (lokal/CI) |

Kebijakan kata sandi (`config/simapel.php`): minimal 12 karakter dan maksimal 72 byte (batas bcrypt), dengan huruf besar, huruf kecil, angka, dan simbol.

## 6. Ringkasan fungsi dan aturan

| Fungsi | Aturan utama | Rujukan |
|---|---|---|
| Login NIP | NIP 18 digit; pesan gagal seragam (tanpa enumerasi akun); `Auth::attempt` ber-*timebox*; batas 5/5 menit per NIP+IP dan 20/menit per IP; regenerasi sesi | [keamanan.md](../keamanan.md) |
| Pegawai | NIP unik; nonaktif mencabut sesi; minimal satu Super Admin aktif; impor CSV semua-atau-tidak (maks. 2 MB/1.000 baris) | [use-case.md](use-case.md) |
| Mitra | Nama dinormalisasi dan unik; wilayah DIY, Jawa Tengah, atau Bali; hanya dikelola Super Admin | ADR 0012 |
| Tema | Nama dinormalisasi dan unik; tidak terikat akademi atau tahun; tidak dapat dihapus, hanya dinonaktifkan | B69 |
| Tahun anggaran | Satu data per tahun; dibuat manual atau otomatis mulai 15 Desember; harus Aktif sebelum rencananya dapat diajukan | ADR 0014 |
| Pelaksanaan | Minimal satu pelatihan, maksimal 30 per formulir; tahun anggaran mengikuti tanggal mulai; irisan di lokasi yang sama hanya diberitahukan | ADR 0014 |
| Pelatihan | Akademi aktif dari tahun anggaran yang sama; tema aktif dari daftar; batch diusulkan per tema dan level, dan dapat diubah; tanggal di luar periode hanya diberi pemberitahuan; silabus berupa tautan https | [alur-dan-status.md](alur-dan-status.md) |
| Pendaftaran dan persiapan | Gelombang boleh melewati tanggal mulai; satu SPF per mitra; tempat dan penyedia hanya untuk luring; petugas dipilih dari pegawai aktif; semua tautan wajib https | [alur-dan-status.md](alur-dan-status.md#6-status-spf) |
| Pertanggungjawaban | Bukti disalin dari daftar bukti standar sesuai mode; kelengkapan menyebut nama bukti yang kurang; SPF dihitung hanya bila ada mitra dan suratnya diperlukan | [alur-dan-status.md](alur-dan-status.md#8-bukti-pertanggungjawaban) |
| Hasil peserta | Hanya untuk pelatihan yang sudah selesai; boleh bertahap; jumlah menyempit per tahapan; persentase dihitung | [alur-dan-status.md](alur-dan-status.md#9-hasil-peserta-dan-capaian-pk) |
| Target PK | Satuan orang atau persentase; realisasi diisi manual dengan tanggal data; hasil peserta hanya pembanding | [alur-dan-status.md](alur-dan-status.md#9-hasil-peserta-dan-capaian-pk) |
| Pemantauan | Tindakan dihitung dari data saat dibuka, tidak disimpan; pengingat BA/SK/ST, ST Panitia, dan silabus mulai H-3 hari kerja; rekap memakai hasil yang seluruh jumlahnya terisi | [alur-dan-status.md](alur-dan-status.md#10-perlu-tindakan) |

Keputusan pemilik proyek untuk alur baru (B1 sampai B83) ada di [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md).

## 7. Antarmuka HTTP

Semua halaman memakai Blade (server-rendered); tidak ada API publik. Seluruh route di luar `/login` mewajibkan login, akun aktif, dan kata sandi yang tidak wajib diganti. Formulir dilindungi token CSRF.

<!-- tabel: Daftar Rute -->

| Metode | Path | Nama route | Akses |
|---|---|---|---|
| GET/POST | `/login` | `login`, `login.store` | Tamu (POST dibatasi `throttle:login`) |
| POST | `/logout` | `logout` | Login |
| GET | `/dashboard` | `dashboard` | Semua |
| GET | `/calendar` | `calendar.index` | Semua |
| GET | `/actions` | `actions.index` (potongan HTML untuk panel lonceng) | gate `manage-organization` |
| GET/PUT | `/account/password` | `account.password.*` | Semua |
| GET | `/partners` | `partners.index` | Semua |
| POST/PUT | `/partners`, `/partners/{partner}` | `partners.store`, `partners.update` | gate `manage-organization` |
| GET/POST/PUT | `/themes…` (daftar, pilihan JSON, tambah, ubah, aktif/nonaktif) | `themes.*` | gate `manage-organization` |
| GET | `/trainings` | `trainings.index` | Semua |
| GET | `/executions/{execution}` | `executions.show` | Semua |
| POST | `/fiscal-year/selected` | `fiscal-years.select` | Semua (hanya mengubah pilihan di sesi) |
| GET/POST/PUT | `/executions/create`, `/executions`, `/executions/{execution}/edit`, `/executions/{execution}` | `executions.create`, `.store`, `.edit`, `.update` | gate `manage-organization` |
| GET | `/executions/day-counts`, `/executions/next-batch`, `/executions/overlaps` | `executions.day-counts` dan `executions.next-batch` (JSON), `executions.overlaps` (potongan HTML) | gate `manage-organization` |
| POST | `/executions/{execution}/submit`, `/approve`, `/return` | `executions.submit`, `.approve`, `.return` | gate `manage-organization` |
| POST | `/executions/{execution}/trainings/{training}/cancel`, `/restore` | `executions.trainings.*` | gate `manage-organization` |
| PUT | `/executions/{execution}/letters/{letter}` | `executions.letters.update` | gate `manage-organization` |
| DELETE | `/executions/{execution}` | `executions.destroy` | gate `manage-organization` |
| PUT | `/executions/{execution}/trainings/{training}/links/{link}` (`silabus`, `daftar-peserta`) | `executions.trainings.links.update` | gate `manage-organization` |
| GET | `/executions/{execution}/trainings/{training}/participant-list` | `executions.trainings.participant-list` | Super Admin dan admin utama pelatihan itu (use case) |
| POST | `/executions/{execution}/evidences` | `evidences.store` | gate `manage-organization` |
| PUT/POST/DELETE | `/evidences/{evidence}…` (ubah, tidak berlaku, berlakukan kembali, hapus) | `evidences.*` | gate `manage-organization` |
| GET/POST/PUT | `/standard-evidences…` | `standard-evidences.*` | gate `manage-organization` |
| GET | `/results` | `results.index` | Semua |
| GET/PUT | `/results/{training}/edit`, `/results/{training}` | `results.edit`, `results.update` | gate `manage-organization` |
| GET | `/performance-indicators` | `performance-indicators.index` | Semua |
| POST/PUT/DELETE | `/performance-indicators`, `/performance-indicators/{indicator}` | `performance-indicators.store`, `.update`, `.destroy` | gate `manage-organization` |
| GET/POST | `/fiscal-years…` (daftar, tambah, aktifkan, tambah akademi) | `fiscal-years.*`, `academies.store` | gate `manage-organization` |
| PUT/POST/DELETE | `/academies/{academy}…` (ubah, aktif/nonaktif, hapus) | `academies.*` | gate `manage-organization` |
| GET | `/audit-logs` | `audit-logs.index` | gate `manage-organization` |
| GET/POST/PUT | `/employees…` (daftar, detail, tambah, ubah, impor, aktif/nonaktif, reset kata sandi) | `employees.*` | gate `manage-organization` |
| GET | `/up` | — | Pemeriksaan kesehatan (tanpa login) |

Perintah CLI: `php artisan simapel:fiscal-year:prepare` menyiapkan tahun anggaran berikutnya ([operasional.md](operasional.md#7-penjadwal-dan-pemeriksaan-kesehatan)). `php artisan simapel:user:create` membuat akun. Kata sandi diminta secara tersembunyi, dan opsi `--role` bernilai `super_admin` atau `pegawai`.

## 8. Keamanan

Kontrol yang diterapkan dipetakan ke OWASP Top 10:2025 di [keamanan.md](../keamanan.md). Ringkasnya:

- **Header** pada semua respons:
  - CSP: `default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'; object-src 'none'`, ditambah `upgrade-insecure-requests` di HTTPS;
  - `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: same-origin`, `Permissions-Policy` (kamera, mikrofon, lokasi, pembayaran, USB dimatikan), COOP/CORP `same-origin`;
  - HSTS di HTTPS;
  - `Cache-Control: no-store, private` untuk halaman terautentikasi.
- **Tanpa style/script/handler inline:** perilaku halaman memakai atribut `data-*` (`data-confirm`).
- **Validasi berlapis:** Form Request memeriksa bentuk input; Domain memeriksa aturan bisnis. Teks pengguna tidak pernah dikompilasi sebagai template.
- **Otorisasi:** gate pada route dan pemeriksaan ulang di use case.
- **Data pribadi:** NIP tersamar di tampilan dan audit; inventaris di [kepatuhan-pdp.md](../kepatuhan-pdp.md).

## 9. Katalog peristiwa audit

Disimpan di `audit_logs` (append-only). Konteks hanya berisi nilai skalar; NIP, kata sandi, dan token ditolak.

| Kode | Arti |
|---|---|
| `auth.login_succeeded`, `auth.login_failed`, `auth.login_throttled` | Login berhasil, gagal, dibatasi |
| `auth.logged_out`, `auth.session_revoked` | Keluar; sesi dicabut karena akun nonaktif |
| `account.password_changed` | Kata sandi diganti |
| `user.created` | Akun dibuat (web atau CLI) |
| `employee.updated`, `employee.activated`, `employee.deactivated`, `employee.password_reset`, `employee.imported` | Pengelolaan pegawai |
| `partner.created`, `partner.updated` | Mitra |
| `theme.created`, `theme.updated` | Tema pelatihan |
| `fiscal_year.created`, `fiscal_year.activated` | Tahun anggaran |
| `academy.created`, `academy.updated`, `academy.deleted` | Akademi |
| `execution.created`, `execution.updated` | Pelaksanaan ditambahkan, diubah, atau ditambah pelatihannya |
| `execution.plan_submitted`, `execution.plan_approved`, `execution.plan_returned` | Rencana diajukan, ditetapkan, dikembalikan |
| `facilitation_letter.updated` | SPF satu mitra diperbarui |
| `execution.deleted` | Draf pelaksanaan dihapus |
| `training.cancelled`, `training.restored` | Pelatihan dibatalkan, dipulihkan |
| `training.link_updated` | Tautan silabus atau daftar peserta diubah |
| `training.participant_list_opened` | Daftar peserta dibuka lewat SIMAPEL |
| `evidence.added`, `evidence.updated`, `evidence.waived`, `evidence.restored`, `evidence.deleted` | Bukti ditambahkan, diubah, ditandai tidak berlaku, diberlakukan kembali, dihapus |
| `standard_evidence.created`, `standard_evidence.updated` | Daftar bukti standar |
| `result.recorded`, `result.updated` | Hasil peserta diisi pertama kali, diubah |
| `indicator.created`, `indicator.updated`, `indicator.deleted` | Indikator PK |

## 10. Kebutuhan non-fungsional

| Aspek | Ketentuan | Bukti |
|---|---|---|
| Tampilan ponsel | Lebar 390 px tanpa gulir horizontal halaman; tabel bergulir di wadahnya | `layout.spec.ts` |
| Aksesibilitas | Tautan lewati konten, label formulir, `role="status"` untuk pesan, teks `sr-only` pada badge | `layout.spec.ts` |
| Peramban | Dirancang untuk peramban modern tanpa dukungan khusus peramban lama; uji otomatis memakai Chromium | Playwright |
| Bahasa | Antarmuka dan pesan dalam bahasa Indonesia | — |
| Data uji | Selalu sintetis (NIP diawali 9999) | ADR 0006 |

## 11. Mutu dan pengujian

<!-- tabel: Hasil Pemeriksaan Mutu -->

| Pemeriksaan | Ketentuan dan hasil 27 Desember 2026 |
|---|---|
| PHPUnit (unit, arsitektur, feature) di MySQL `simapel_testing` | 416 tes lulus |
| Coverage baris | ≥ 80% wajib (99,29%) |
| Larastan level 8, Pint | Bersih |
| Playwright di Docker, semua area | 107 uji lulus |
| Alur penuh dari database kosong (`make e2e-flow`) | Lulus |
| Kecepatan halaman | Dasbor 0,2 detik pada 151 pelatihan dan 0,9 detik pada 904 ([rincian](../perubahan/0039-alur-penuh.md#kecepatan-halaman)) |
| Audit dependensi (`composer audit`, `npm audit`) | Tanpa kerentanan |
| Pemindaian rahasia (gitleaks) | Di CI |

Perintah: `make ci` (lint, stan, coverage, uji UI terdampak) dan `make e2e` (semua uji UI). Lihat [pengujian.md](../pengujian.md).

## 12. CI/CD dan rilis

- **CI** (`.github/workflows/ci.yml`, pada PR dan push ke `main`):
  - gaya kode, analisis statis, dan audit dependensi;
  - PHPUnit + coverage (MySQL 8.4);
  - UI Playwright untuk area terdampak (versi image dan paket diperiksa sama), lalu alur penuh dari database kosong;
  - pemindaian rahasia;
  - build image production.
- **Rilis** (`.github/workflows/release-image.yml`, pada tag `v*.*.*`): membangun dan menerbitkan image ke GHCR beserta SBOM dan provenance.
- **Deploy belum diotomasi**, karena masih menunggu informasi server (lihat [ci-cd.md](../ci-cd.md) dan [operasional.md](operasional.md)).
- **Penomoran versi** mengikuti Semantic Versioning; catatan rilis ada di `CHANGELOG.md`.
