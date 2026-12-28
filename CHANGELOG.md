# Changelog

Semua perubahan penting pada paket ini didokumentasikan di file ini.

Format mengikuti [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
dan proyek ini mematuhi [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 2026-12-23

### Added

- Model `Role` & `Permission` (per-guard, unik `name`+`guard_name`) beserta
  kontrak `Contracts\Role` & `Contracts\Permission`.
- Trait `HasRoles` (dan `HasPermissions`) untuk model authenticatable:
  `assignRole()`, `removeRole()`, `syncRoles()`, `hasRole()`, `hasAnyRole()`,
  `hasAllRoles()`, `givePermissionTo()`, `revokePermissionTo()`,
  `syncPermissions()`, `hasPermissionTo()`, `can()` via Gate.
- `Access` manager + facade: `role()`, `permission()`, `findRole()`,
  `findPermission()`, `forgetCachedPermissions()`.
- Integrasi Gate Laravel: setiap permission otomatis dapat diperiksa lewat
  `$user->can()`, `@can`, dan Policy. Dukungan `super_admin_role`.
- Middleware `role`, `permission`, dan `role_or_permission`.
- Blade directive `@role`, `@hasanyrole`, `@hasallroles`, `@haspermission`,
  `@unlessrole` beserta penutupnya.
- Cache peta permission yang otomatis di-flush saat role/permission berubah.
- Event `RoleAssigned`, `RoleRemoved`, `PermissionAssigned`, `PermissionRevoked`.
- Perintah artisan `access:create-role`, `access:create-permission`,
  `access:cache-reset`.
- Konfigurasi `config/moe-access.php` dan migrasi tabel `access_*`.

[Unreleased]: https://github.com/mindofemanizer/MOE-Laravel-Access/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/mindofemanizer/MOE-Laravel-Access/releases/tag/v1.0.0
