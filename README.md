# MOE Laravel Access

Otorisasi berbasis peran & izin (RBAC) untuk Laravel: **role**, **permission**,
integrasi **Gate**, **middleware**, **Blade directive**, dan lookup ber-**cache**.
Ini adalah lapisan otorisasi ber-gaya MOE yang melengkapi
[`moe/laravel-auth`](https://github.com/mindofemanizer/MOE-Laravel-Auth)
(autentikasi) — `auth` mengurus *siapa kamu*, `access` mengurus *apa yang boleh kamu lakukan*.

- PHP 8.3+ · Laravel 11 / 12 / 13
- Role & permission di-scope per **guard** (mendukung multi-portal web/api)
- Pivot **polimorfik** — `model_id` bertipe string, cocok untuk PK bigint maupun **ULID/UUID**
- Integrasi penuh dengan **Gate** Laravel: `$user->can()`, `@can`, dan Policy
- **Cache** peta permission yang otomatis di-flush saat ada perubahan
- Event, perintah artisan, dan konfigurasi lengkap

## Instalasi

```bash
composer require moe/laravel-access
```

Publikasikan dan jalankan migrasi:

```bash
php artisan vendor:publish --tag=moe-access-migrations
php artisan vendor:publish --tag=moe-access-config   # opsional
php artisan migrate
```

Tambahkan trait `HasRoles` pada model `User` (atau model authenticatable lain):

```php
use Moe\Access\Concerns\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
}
```

## Pemakaian

### Membuat role & permission

```php
use Moe\Access\Facades\Access;
use Moe\Access\Models\Role;
use Moe\Access\Models\Permission;

$editor = Role::findOrCreate('editor');
$editor->givePermissionTo('posts.edit', 'posts.publish');

// atau lewat facade / artisan
Access::role('admin');
Access::permission('posts.delete');
// php artisan access:create-role editor --permissions=posts.edit,posts.publish
// php artisan access:create-permission posts.delete
```

### Assign ke user

```php
$user->assignRole('editor');
$user->assignRole('editor', 'admin');      // beberapa sekaligus
$user->syncRoles('editor');                 // ganti total
$user->removeRole('editor');

$user->givePermissionTo('posts.edit');      // permission langsung (tanpa role)
$user->revokePermissionTo('posts.edit');
```

### Memeriksa akses

```php
$user->hasRole('editor');
$user->hasAnyRole('editor', 'admin');
$user->hasAllRoles('editor', 'admin');

$user->hasPermissionTo('posts.edit');       // langsung ATAU lewat role
$user->hasDirectPermission('posts.edit');   // hanya permission langsung

// Lewat Gate bawaan Laravel (otomatis):
$user->can('posts.edit');
Gate::allows('posts.edit');
```

### Middleware

```php
Route::get('/admin', fn () => ...)->middleware('role:admin|editor');
Route::post('/posts', fn () => ...)->middleware('permission:posts.create');
Route::get('/panel', fn () => ...)->middleware('role_or_permission:admin|posts.edit');
```

Beberapa nilai dipisah dengan `|` (mengizinkan salah satu). Guard opsional sebagai
argumen kedua: `role:admin,api`.

### Blade

```blade
@role('admin')        ... @endrole
@hasanyrole('admin', 'editor') ... @endhasanyrole
@hasallroles('admin', 'editor') ... @endhasallroles
@haspermission('posts.edit')   ... @endhaspermission
@unlessrole('admin')  ... @endunlessrole

{{-- @can juga langsung bekerja untuk permission --}}
@can('posts.edit') ... @endcan
```

## Super admin

Isi `super_admin_role` di config (mis. `super-admin`) agar pemilik role tersebut
lolos **semua** pemeriksaan permission tanpa permission eksplisit:

```php
// config/moe-access.php
'super_admin_role' => env('MOE_ACCESS_SUPER_ADMIN', 'super-admin'),
```

## Event

`RoleAssigned`, `RoleRemoved`, `PermissionAssigned`, `PermissionRevoked`
(masing-masing membawa model terkait + role/permission).

## Cache

Peta permission di-cache dan otomatis di-flush saat role/permission berubah lewat
API paket. Bila Anda memodifikasi tabel secara langsung, reset manual:

```php
Access::forgetCachedPermissions();
// atau: php artisan access:cache-reset
```

## Testing

```bash
composer test
composer analyse   # PHPStan level 5 (Larastan)
```

## Lisensi

MIT © MindOfEmanizer
