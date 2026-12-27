# Model data (ERD dan kamus data)

Dokumen ini menggambarkan struktur database SIMAPEL (MySQL 8.4 LTS, `utf8mb4`), sesuai migrasi di `database/migrations`. Isinya dicocokkan dengan database pada 27 Desember 2026. Aturan bisnis berada di lapisan Domain (lihat [arsitektur.md](../arsitektur.md)); database menegakkan kunci asing, nilai unik, dan nilai bawaan.

## ERD

<!-- gambar: Relasi Antartabel (tanpa relasi pembuat, pengubah, dan log audit) -->

```mermaid
erDiagram
    users |o--o{ partners : "membuat dan mengubah"
    users |o--o{ themes : "membuat dan mengubah"
    users |o--o{ audit_logs : "pelaku"
    users |o--o{ fiscal_years : "membuat dan mengubah"
    users |o--o{ academies : "membuat dan mengubah"
    users |o--o{ executions : "membuat dan mengubah"
    fiscal_years ||--o{ academies : "memiliki"
    fiscal_years ||--o{ executions : "menaungi"
    executions ||--|{ trainings : "memuat"
    academies ||--o{ trainings : "dipakai"
    themes ||--o{ trainings : "dipakai"
    executions ||--o{ facilitation_letters : "memiliki SPF"
    partners ||--o{ facilitation_letters : "menerima"
    users |o--o{ facilitation_letters : "membuat"
    executions ||--o{ execution_committees : "memiliki panitia"
    users ||--o{ execution_committees : "menjadi panitia"
    trainings ||--o{ training_admins : "memiliki admin"
    users ||--o{ training_admins : "menjadi admin"
    trainings ||--o{ training_instructors : "diajar"
    trainings ||--o{ registration_waves : "membuka"
    trainings ||--o{ region_targets : "dibagi"
    executions ||--o{ accountability_items : "memiliki bukti"
    trainings |o--o{ accountability_items : "memiliki bukti"
    accountability_templates |o--o{ accountability_items : "disalin menjadi"
    trainings ||--o| training_results : "memiliki hasil"
    fiscal_years ||--o{ performance_indicators : "memiliki target PK"
    academies |o--o{ performance_indicators : "dibatasi pada"

    users {
        bigint id PK
        char nip UK "18 digit"
        varchar name
        varchar email UK "opsional"
        varchar pangkat_golongan
        varchar jabatan
        varchar role "super_admin | pegawai"
        boolean is_active
        varchar password "hash bcrypt"
        boolean password_change_required
        timestamp password_changed_at
        timestamp last_login_at
    }
    partners {
        bigint id PK
        varchar name
        varchar normalized_name UK
        varchar region "diy | jawa_tengah | bali"
    }
    themes {
        bigint id PK
        varchar name
        varchar normalized_name UK
        boolean is_active
    }
    fiscal_years {
        bigint id PK
        smallint year UK
        varchar status "persiapan | aktif"
        boolean created_automatically
        smallint academies_copied_from
    }
    academies {
        bigint id PK
        bigint fiscal_year_id FK
        varchar code "unik per tahun"
        varchar name
        varchar onboarding_criterion
        boolean is_active
    }
    executions {
        bigint id PK
        bigint fiscal_year_id FK
        varchar location
        smallint location_batch
        varchar region
        varchar delivery_mode
        date starts_on
        date ends_on
        varchar plan_status
        varchar return_note
        varchar training_venue
        smallint local_committee_count
    }
    facilitation_letters {
        bigint id PK
        bigint execution_id FK
        bigint partner_id FK
        varchar status
        bigint creator_id FK
        varchar url
    }
    execution_committees {
        bigint execution_id PK, FK
        bigint user_id PK, FK
    }
    training_admins {
        bigint training_id PK, FK
        bigint user_id PK, FK
    }
    training_instructors {
        bigint id PK
        bigint training_id FK
        varchar name
        varchar institution
    }
    registration_waves {
        bigint id PK
        bigint training_id FK
        date opens_on
        date closes_on
        varchar url
    }
    region_targets {
        bigint id PK
        bigint training_id FK
        varchar area
        int participants
    }
    trainings {
        bigint id PK
        bigint execution_id FK
        bigint academy_id FK
        bigint theme_id FK
        varchar level
        smallint batch
        date starts_on
        date ends_on
        int target_participants
        int registration_quota
        timestamp cancelled_at
    }
    accountability_templates {
        bigint id PK
        varchar name
        varchar kind
        varchar scope "pelaksanaan | pelatihan"
        varchar onsite_requirement
        varchar remote_requirement
        smallint position
    }
    accountability_items {
        bigint id PK
        bigint execution_id FK
        bigint training_id FK "kosong bila tingkat pelaksanaan"
        bigint standard_evidence_id FK
        varchar kind
        varchar name
        varchar requirement
        smallint position
        varchar url
        date document_date
        varchar waiver_reason
    }
    training_results {
        bigint id PK
        bigint training_id FK,UK
        boolean totals_only
        int registered_total
        int accepted_total
        int onboarded_total
        int passed_total
        int certified
        int competent
    }
    performance_indicators {
        bigint id PK
        bigint fiscal_year_id FK
        bigint academy_id FK "kosong berarti semua akademi"
        varchar name
        varchar unit
        decimal target
        decimal realization
        date data_date
    }
    audit_logs {
        bigint id PK
        timestamp occurred_at
        varchar event_type
        bigint actor_user_id FK
        varchar subject_type
        bigint subject_id
        varchar description
        json context
        varchar ip_address
        varchar user_agent
        varchar channel
    }
```

`audit_logs.subject_type` dan `subject_id` merujuk subjek peristiwa tanpa kunci asing (mis. `user`, `partner`, `execution`), agar jejak audit tetap ada walaupun subjeknya berubah.

## Kamus data

Konvensi: **PK** kunci utama, **FK** kunci asing, **UK** unik, **N** boleh kosong (NULL). Semua tabel bisnis selain `audit_logs` dan tabel rincian pelatihan memiliki `created_at` dan `updated_at`.

### users: akun dan profil pegawai

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| nip | char(18) UK | NIP 18 digit; ditampilkan tersamar (`Nip::masked()`) |
| name | varchar(255) | Nama pegawai |
| email | varchar(255) UK, N | Opsional; tidak dipakai untuk login |
| pangkat_golongan | varchar(100) N | Sesuai template daftar pegawai |
| jabatan | varchar(150) N | |
| role | varchar(40), indeks | Peran global: `super_admin`, `pegawai` (ADR 0012) |
| is_active | boolean, bawaan true, indeks | Akun nonaktif tidak dapat masuk; sesinya dicabut |
| password | varchar(255) | Hash bcrypt (12 putaran); tidak pernah ditampilkan |
| password_change_required | boolean | Wajib ganti kata sandi saat login berikutnya |
| password_changed_at, last_login_at | timestamp N | |
| remember_token | varchar(100) N | Tidak dipakai (fitur *remember me* dimatikan) |

### partners: mitra

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | varchar(150) | Nama organisasi (tanpa kontak pribadi) |
| normalized_name | varchar(150) UK | Huruf kecil tanpa tanda baca; mencegah duplikat |
| region | varchar(20) | `diy`, `jawa_tengah`, `bali` |
| created_by, updated_by | FK → users (null on delete) N | |

### themes: tema pelatihan

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | varchar(200) | Nama tema; perubahan nama berlaku untuk semua pelatihan yang memakainya |
| normalized_name | varchar(200) UK | Huruf kecil tanpa tanda baca; mencegah duplikat |
| is_active | boolean, bawaan true | Tema nonaktif tidak dapat dipilih untuk pelatihan baru |
| created_by, updated_by | FK → users (null on delete) N | |

### fiscal_years: tahun anggaran

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| year | smallint UK | 2020 sampai 2100 |
| status | varchar(20) | `persiapan`, `aktif` |
| created_automatically | boolean, bawaan false | Dibuat penjadwal (B20) |
| academies_copied_from | smallint N | Tahun sumber salinan akademi |
| created_by, updated_by | FK → users (null on delete) N | Kosong bila dibuat penjadwal |

### academies: akademi per tahun anggaran

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| fiscal_year_id | FK → fiscal_years (restrict) | |
| code | varchar(20) | Singkatan; unik bersama `fiscal_year_id` |
| name | varchar(150) N | Nama lengkap |
| onboarding_criterion | varchar(100) N | Kriteria *onboarding*, hanya keterangan pengisian (B68) |
| is_active | boolean, bawaan true | Akademi nonaktif tidak dapat dipilih untuk pelatihan baru |
| created_by, updated_by | FK → users (null on delete) N | |

### executions: pelaksanaan

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| fiscal_year_id | FK → fiscal_years (restrict) | Mengikuti tanggal mulai periode (B21) |
| location | varchar(150) | Lokasi |
| location_batch | smallint N | Batch lokasi (B33) |
| region | varchar(20) N | `diy`, `jawa_tengah`, `bali`; wajib saat diajukan |
| delivery_mode | varchar(20) | `luring`, `daring`, `mandiri` |
| starts_on, ends_on | date N, indeks gabungan | Tanggal periode, diisi manual (B34); wajib saat diajukan |
| plan_status | varchar(20) | `draf`, `diajukan`, `ditetapkan`, `dikembalikan` |
| return_note | varchar(1000) N | Catatan perbaikan; dikosongkan saat diajukan lagi |
| training_venue, opening_venue | varchar(150) N | Tempat pelatihan dan pembukaan; hanya luring |
| local_committee_count | smallint N | Jumlah panitia daerah; hanya luring |
| catering_provider, lodging_provider | varchar(150) N | Penyedia katering dan penginapan; hanya luring |
| created_by, updated_by | FK → users (null on delete) N | |

### trainings: pelatihan

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| execution_id | FK → executions (restrict) | |
| academy_id | FK → academies (restrict) | Dari tahun anggaran yang sama dengan pelaksanaannya |
| theme_id | FK → themes (restrict) | Tema (B69) |
| level | varchar(20) | `dasar`, `menengah`, `mahir` |
| batch | smallint N | Batch per tema dan level dalam satu tahun anggaran (B74); dapat diubah manual |
| starts_on, ends_on | date N | Tanggal pelaksanaan; wajib saat diajukan |
| target_participants | int N | Target peserta |
| training_hours | smallint N | JP |
| syllabus_url | varchar(500) N | Tautan https |
| method | varchar(20) | `swakelola`, `mitra` |
| audience | varchar(20) | `umum`, `disabilitas` |
| zoning | varchar(20) | `wilayah_kerja`, `nasional` |
| selection_flow | varchar(40) | `administrasi`, `administrasi_substansi`, `substansi_administrasi` |
| has_mid_test | boolean, bawaan false | *Mid test* |
| hours_in_syllabus | boolean, bawaan true | JP per materi tercantum di silabus |
| certification | varchar(20) | `tidak_ada`, `skkni`, `global`, `industri` |
| certification_body | varchar(150) N | LSP |
| certificate_shows_score | boolean, bawaan false | *Certificate of completion* menampilkan nilai |
| cancelled_at | timestamp N | Terisi bila dibatalkan |
| registration_quota | int N | Kuota pendaftar |
| participant_list_url | varchar(500) N | Tautan https ke daftar peserta (B32, B51) |

Status pelatihan dihitung dari tanggal dan tidak disimpan ([alur dan status](alur-dan-status.md#5-status-pelatihan)).

### facilitation_letters: SPF per mitra

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| execution_id | FK → executions (cascade) | |
| partner_id | FK → partners (restrict) | Penerima; unik bersama `execution_id` |
| status | varchar(20) | `belum_dibuat`, `draft`, `selesai`, `terkirim`, `tidak_diperlukan` |
| creator_id | FK → users (null on delete) N | Pembuat SPF |
| url | varchar(500) N | Tautan https |

### Penugasan dan rincian pelatihan

Tabel di bawah tidak memiliki `created_at` dan `updated_at`; perubahannya tercatat di audit pelaksanaan. Barisnya ikut terhapus bila pelaksanaan atau pelatihannya dihapus.

| Tabel | Kolom | Keterangan |
|---|---|---|
| execution_committees | execution_id, user_id (PK gabungan) | Panitia balai |
| training_admins | training_id, user_id (PK gabungan) | Admin utama Digitalent (B30) |
| training_instructors | id, training_id, name varchar(150), institution varchar(150) N | Pengajar tanpa honor (B31) |
| registration_waves | id, training_id, opens_on, closes_on, url varchar(500) N | Gelombang pendaftaran |
| region_targets | id, training_id, area varchar(150), participants | Target per wilayah atau kabupaten/kota |

### accountability_templates: daftar bukti standar

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | varchar(150) | Nama bukti; keunikannya diperiksa use case |
| kind | varchar(20) | `st`, `sk`, `ba`, `katering`, `penginapan`, `laporan`, `lainnya` |
| scope | varchar(20) | `pelaksanaan`, `pelatihan` |
| onsite_requirement, remote_requirement | varchar(30) N | `wajib`, `wajib_setelah_selesai`, `opsional`; kosong berarti tidak dibuat pada mode itu |
| position | smallint | Urutan tampil |
| created_by, updated_by | FK → users (null on delete) N | |

Migrasi mengisi tujuh bukti standar dari Tabel 7 [alur bisnis baru](../proses-bisnis/alur-bisnis-baru.md).

### accountability_items: bukti pertanggungjawaban

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| execution_id | FK → executions (cascade) | |
| training_id | FK → trainings (cascade) N | Kosong bila berlaku untuk seluruh pelaksanaan |
| standard_evidence_id | FK → accountability_templates (restrict) N | Terisi bila berasal dari daftar bukti standar |
| kind | varchar(20), indeks | Sama dengan `accountability_templates.kind` |
| name | varchar(150) | Nama bebas |
| requirement | varchar(30) | `wajib`, `wajib_setelah_selesai`, `opsional` |
| position | smallint | Urutan tampil |
| url | varchar(500) N | Tautan https; kosong berarti belum ada |
| document_date | date N | Tanggal dokumen |
| waiver_reason | varchar(500) N | Terisi berarti tidak berlaku |
| created_by, updated_by | FK → users (null on delete) N | |

Status bukti dan kelengkapan dihitung, tidak disimpan ([alur dan status](alur-dan-status.md#8-bukti-pertanggungjawaban)).

### training_results: hasil peserta

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| training_id | FK → trainings (cascade), unik | Satu hasil per pelatihan |
| totals_only | boolean, bawaan false | Rincian L dan P tidak tersedia |
| registered_male, registered_female, registered_total | int unsigned N | Pendaftar |
| accepted_male, accepted_female, accepted_total | int unsigned N | Diterima |
| onboarded_male, onboarded_female, onboarded_total | int unsigned N | *Onboarding* |
| passed_male, passed_female, passed_total | int unsigned N | Lulus |
| certified, competent | int unsigned N | Peserta sertifikasi dan kompeten |
| created_by, updated_by | FK → users (null on delete) N | |

Kosong berarti belum diisi, berbeda dari 0. Total dihitung server bila L dan P diisi. Persentase, belum kompeten, dan status pengisian tidak disimpan ([alur dan status](alur-dan-status.md#9-hasil-peserta-dan-capaian-pk)).

### performance_indicators: indikator PK

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| fiscal_year_id | FK → fiscal_years (restrict) | |
| academy_id | FK → academies (restrict) N | Kosong berarti semua akademi |
| name | varchar(300) | Keunikannya per tahun dan akademi diperiksa use case |
| unit | varchar(20) | `orang`, `persen` |
| target, realization | decimal(12,2) N | Diisi manual (B10, B13) |
| data_date | date N | Wajib bila realisasi diisi |
| created_by, updated_by | FK → users (null on delete) N | |

### audit_logs: jejak audit (append-only)

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| occurred_at | timestamp, indeks | Waktu peristiwa |
| event_type | varchar(64), indeks | Lihat [katalog peristiwa audit](spesifikasi-teknis.md#9-katalog-peristiwa-audit) |
| actor_user_id | FK → users (null on delete) N | Pelaku |
| subject_type, subject_id | varchar(64) N, bigint N | Subjek peristiwa; indeks gabungan |
| description | varchar(500) | Ringkasan berbahasa Indonesia, tanpa NIP |
| context | json N | Nilai skalar; kunci `password`, `token`, `secret`, `nip`, `nik` ditolak |
| ip_address, user_agent | varchar N | |
| channel | varchar(16), bawaan `web` | `web` atau `cli` |

Pembaruan dan penghapusan baris audit ditolak oleh model (`PersistenceTest`).

### Tabel kerangka Laravel

| Tabel | Kegunaan |
|---|---|
| sessions | Sesi login (driver `database`, terenkripsi); dipakai untuk mencabut sesi akun nonaktif |
| cache, cache_locks | Cache dan kunci atomik (`CACHE_STORE=database`), termasuk pembatasan percobaan login |
| jobs, job_batches, failed_jobs | Antrean (`QUEUE_CONNECTION=database`); belum dipakai |
