# Security Policy

## Supported Versions

| Version | Supported |
| ------- | --------- |
| 1.x     | ✅        |

## Reporting a Vulnerability

Jika Anda menemukan celah keamanan pada paket ini, **jangan** membuka issue publik.

Kirim laporan ke **security@mindofemanizer.dev** dengan informasi berikut:

- Versi paket yang terdampak
- Deskripsi celah & dampaknya
- Langkah reproduksi (PoC bila ada)
- Saran perbaikan bila ada

Kami akan mengonfirmasi penerimaan dalam 3 hari kerja dan memberi pembaruan berkala
selama proses perbaikan. Mohon beri waktu sebelum memublikasikan detail secara terbuka.

## Cakupan

Paket ini menentukan hak akses (otorisasi). Perlu diperhatikan:

- **Scope guard**: role & permission dipisah per guard. Pastikan guard yang
  diperiksa cocok dengan guard tempat pengguna terautentikasi, agar izin satu
  portal tidak bocor ke portal lain.
- **Super admin**: `super_admin_role` melewati SEMUA pemeriksaan. Berikan hanya
  kepada akun tepercaya.
- **Cache**: peta permission di-cache; perubahan role/permission otomatis
  mem-flush cache. Jika memodifikasi tabel langsung (bukan lewat API paket),
  panggil `Access::forgetCachedPermissions()` secara manual.
