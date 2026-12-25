# Matriks hak akses

Selama demo hanya ada dua peran global ([ADR 0012](../adr/0012-perombakan-total-modul-bisnis.md)). Pembatasan peran yang lebih rinci wajib dirancang sebelum data asli dimasukkan.

| Fitur / aksi | Pegawai | Super Admin | Ditegakkan oleh |
|---|---|---|---|
| Masuk, ganti kata sandi sendiri | ✓ | ✓ | middleware `auth` dan `EnsureAccountIsActive` |
| Dasbor (ringkasan akun) | ✓ | ✓ | `auth` |
| Lihat daftar mitra | ✓ | ✓ | `auth` |
| Tambah dan ubah mitra | Tidak | ✓ | gate `manage-organization` dan use case `SavePartner` |
| Kelola pegawai, impor CSV | Tidak | ✓ | gate `manage-organization` |

- Gate pada rute menolak pengguna tanpa hak dengan status 403. Menyembunyikan menu atau tombol bukan kontrol keamanan.
- Akun nonaktif tidak dapat melakukan apa pun, dan sesi aktifnya dicabut.
- Akun yang wajib mengganti kata sandi hanya dapat membuka halaman ganti kata sandi (middleware `password.change-required`).
- Super Admin tidak dapat menurunkan peran atau menonaktifkan akunnya sendiri. Minimal satu Super Admin aktif selalu dipertahankan.
- Akun lewat CLI (`simapel:user:create`) hanya dapat dibuat operator dengan akses container.
