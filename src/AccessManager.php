<?php

declare(strict_types=1);

namespace Moe\Access;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\Cache;
use Moe\Access\Models\Permission;
use Moe\Access\Models\Role;

class AccessManager
{
    /** @var EloquentCollection<int, Permission>|null */
    protected ?EloquentCollection $permissions = null;

    /**
     * Guard default yang dipakai bila tidak disebut eksplisit.
     */
    public function guardName(): string
    {
        $guard = config('moe-access.default_guard', 'web');

        return is_string($guard) && $guard !== '' ? $guard : 'web';
    }

    /**
     * @return class-string<Role>
     */
    public function roleClass(): string
    {
        $class = config('moe-access.models.role', Role::class);

        /** @var class-string<Role> */
        return is_string($class) ? $class : Role::class;
    }

    /**
     * @return class-string<Permission>
     */
    public function permissionClass(): string
    {
        $class = config('moe-access.models.permission', Permission::class);

        /** @var class-string<Permission> */
        return is_string($class) ? $class : Permission::class;
    }

    public function role(string $name, ?string $guardName = null): Role
    {
        return Role::findOrCreate($name, $guardName);
    }

    public function permission(string $name, ?string $guardName = null): Permission
    {
        return Permission::findOrCreate($name, $guardName);
    }

    public function findRole(string $name, ?string $guardName = null): Role
    {
        return Role::findByName($name, $guardName);
    }

    public function findPermission(string $name, ?string $guardName = null): Permission
    {
        return Permission::findByName($name, $guardName);
    }

    /**
     * Semua permission beserta role-nya, di-cache.
     *
     * @return EloquentCollection<int, Permission>
     */
    public function getPermissions(): EloquentCollection
    {
        if ($this->permissions instanceof EloquentCollection) {
            return $this->permissions;
        }

        if (! $this->cacheEnabled()) {
            return $this->permissions = Permission::with('roles')->get();
        }

        /** @var EloquentCollection<int, Permission> $permissions */
        $permissions = $this->cache()->remember(
            $this->cacheKey(),
            $this->cacheTtl(),
            fn (): EloquentCollection => Permission::with('roles')->get()
        );

        return $this->permissions = $permissions;
    }

    /**
     * Kosongkan cache permission (dipanggil otomatis saat role/permission berubah).
     */
    public function forgetCachedPermissions(): void
    {
        $this->permissions = null;

        if ($this->cacheEnabled()) {
            $this->cache()->forget($this->cacheKey());
        }
    }

    protected function cacheEnabled(): bool
    {
        return (bool) config('moe-access.cache.enabled', true);
    }

    protected function cacheKey(): string
    {
        $key = config('moe-access.cache.key', 'moe.access.permissions');

        return is_string($key) && $key !== '' ? $key : 'moe.access.permissions';
    }

    protected function cacheTtl(): int
    {
        return (int) config('moe-access.cache.ttl_seconds', 86400);
    }

    protected function cache(): CacheRepository
    {
        $store = config('moe-access.cache.store');
        $name = is_string($store) && $store !== '' ? $store : null;

        return Cache::store($name);
    }
}
