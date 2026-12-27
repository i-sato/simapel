# Matriks hak akses

Selama demo hanya ada dua peran global ([ADR 0012](../adr/0012-perombakan-total-modul-bisnis.md)). Pembatasan peran yang lebih rinci wajib dirancang sebelum data asli dimasukkan.

<!-- tabel: Hak Akses per Peran -->

| Fitur / aksi | Pegawai | Super Admin | Ditegakkan oleh |
|---|---|---|---|
| Masuk, ganti kata sandi sendiri | ✓ | ✓ | middleware `auth` dan `EnsureAccountIsActive` |
| Dasbor (jadwal, pendaftaran, kelengkapan, capaian, dan rekap) dan kalender pelaksanaan | ✓ | ✓ | `auth` |
| Lonceng dan daftar "Perlu tindakan", peringatan tutup buku | Tidak | ✓ | gate `manage-organization` |
| Lihat daftar mitra | ✓ | ✓ | `auth` |
| Tambah dan ubah mitra | Tidak | ✓ | gate `manage-organization` dan use case `SavePartner` |
| Lihat dan kelola tema pelatihan | Tidak | ✓ | gate `manage-organization` dan use case `ManageThemes` |
| Lihat daftar pelatihan dan rincian pelaksanaan, pilih tahun anggaran | ✓ | ✓ | `auth` |
| Tambah, ubah, ajukan, tetapkan, kembalikan pelaksanaan; batalkan dan pulihkan pelatihan | Tidak | ✓ | gate `manage-organization` dan use case `SaveExecution`, `ReviewPlan` |
| Perbarui SPF | Tidak | ✓ | gate `manage-organization` dan use case `UpdateFacilitationLetter` |
| Buka tautan daftar peserta | Hanya admin utama pelatihan itu | ✓ | use case `OpenParticipantList`, dicatat di audit (B51) |
| Lihat kelengkapan dan status bukti | ✓ | ✓ | `auth` |
| Buka tautan bukti pertanggungjawaban | Hanya admin utama pelatihan itu | ✓ | halaman detail tidak menuliskan tautannya bagi pengguna lain |
| Isi, tambah, hapus bukti, dan tandai tidak berlaku | Tidak | ✓ | gate `manage-organization` dan use case `ManageEvidence` |
| Isi tautan silabus dan daftar peserta | Tidak | ✓ | gate `manage-organization` dan use case `UpdateTrainingLink` |
| Hapus draf pelaksanaan | Tidak | ✓ | gate `manage-organization` dan use case `DeleteDraft` (B52) |
| Kelola daftar bukti standar | Tidak | ✓ | gate `manage-organization` dan use case `ManageStandardEvidence` |
| Lihat daftar hasil peserta, indikator PK, dan capaiannya | ✓ | ✓ | `auth` |
| Isi dan ubah hasil peserta | Tidak | ✓ | gate `manage-organization` dan use case `RecordResult` |
| Tambah, ubah, dan hapus indikator PK | Tidak | ✓ | gate `manage-organization` dan use case `ManageIndicators` |
| Lihat detail dan kepanitiaan pegawai | Tidak | ✓ | gate `manage-organization` |
| Kelola tahun anggaran dan akademi | Tidak | ✓ | gate `manage-organization` dan use case `CreateFiscalYear`, `ActivateFiscalYear`, `ManageAcademies` |
| Baca log audit | Tidak | ✓ | gate `manage-organization` |
| Kelola pegawai, impor CSV | Tidak | ✓ | gate `manage-organization` |

- Gate pada rute menolak pengguna tanpa hak dengan status 403. Menyembunyikan menu atau tombol bukan kontrol keamanan.
- Akun nonaktif tidak dapat melakukan apa pun, dan sesi aktifnya dicabut.
- Akun yang wajib mengganti kata sandi hanya dapat membuka halaman ganti kata sandi (middleware `password.change-required`).
- Super Admin tidak dapat menurunkan peran atau menonaktifkan akunnya sendiri. Minimal satu Super Admin aktif selalu dipertahankan.
- Akun lewat CLI (`simapel:user:create`) hanya dapat dibuat operator dengan akses container.
- Pembuatan tahun anggaran otomatis dijalankan sistem tanpa akun pelaku, dan tercatat di audit sebagai "Sistem".
