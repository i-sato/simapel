# Model data (ERD dan kamus data)

Dokumen ini menggambarkan struktur database SIMAPEL setelah pembersihan modul lama (MySQL 8.4 LTS, `utf8mb4`), sesuai migrasi di `database/migrations`. Tabel pelaksanaan dan pelatihan yang direncanakan ada di [rencana demo](../rencana-demo.md). Aturan bisnis berada di lapisan Domain (lihat [arsitektur.md](../arsitektur.md)); database menegakkan kunci asing, nilai unik, dan nilai bawaan.

## ERD

```mermaid
erDiagram
    users |o--o{ partners : "membuat dan mengubah"
    users |o--o{ audit_logs : "pelaku"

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

`audit_logs.subject_type` dan `subject_id` merujuk subjek peristiwa tanpa kunci asing (mis. `user`, `partner`), agar jejak audit tetap ada walaupun subjeknya berubah.

## Kamus data

Konvensi: **PK** kunci utama, **FK** kunci asing, **UK** unik, **N** boleh kosong (NULL). Tabel `users` dan `partners` memiliki `created_at` dan `updated_at`.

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
