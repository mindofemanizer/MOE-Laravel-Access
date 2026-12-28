<?php

declare(strict_types=1);

namespace Moe\Access\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Moe\Access\Contracts\Permission as PermissionContract;
use Moe\Access\Contracts\Role as RoleContract;
use Moe\Access\Exceptions\RoleDoesNotExist;
use Moe\Access\Facades\Access;

/**
 * @property int $id
 * @property string $name
 * @property string $guard_name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Role extends Model implements RoleContract
{
    protected $table = 'access_roles';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'guard_name',
        'description',
    ];

    public function getConnectionName(): ?string
    {
        $connection = config('moe-access.connection');

        return is_string($connection) && $connection !== ''
            ? $connection
            : parent::getConnectionName();
    }

    /**
     * Permission yang dimiliki role ini.
     *
     * @return BelongsToMany<Permission, $this>
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'access_role_has_permissions',
            'role_id',
            'permission_id'
        );
    }

    public static function findByName(string $name, ?string $guardName = null): static
    {
        $guardName ??= Access::guardName();

        $role = static::query()
            ->where('name', $name)
            ->where('guard_name', $guardName)
            ->first();

        if (! $role) {
            throw RoleDoesNotExist::named($name, $guardName);
        }

        return $role;
    }

    public static function findById(int|string $id, ?string $guardName = null): static
    {
        $guardName ??= Access::guardName();

        $role = static::query()
            ->where('id', $id)
            ->where('guard_name', $guardName)
            ->first();

        if (! $role) {
            throw RoleDoesNotExist::withId($id, $guardName);
        }

        return $role;
    }

    public static function findOrCreate(string $name, ?string $guardName = null): static
    {
        $guardName ??= Access::guardName();

        $role = static::query()
            ->where('name', $name)
            ->where('guard_name', $guardName)
            ->first();

        if (! $role) {
            $role = static::query()->create([
                'name' => $name,
                'guard_name' => $guardName,
            ]);
        }

        return $role;
    }

    public function hasPermissionTo(PermissionContract|string $permission): bool
    {
        $name = $permission instanceof Permission ? $permission->name : (string) $permission;

        return $this->permissions->contains(
            fn (Permission $p): bool => $p->name === $name
        );
    }

    public function givePermissionTo(PermissionContract|string ...$permissions): static
    {
        $ids = array_map(
            fn (PermissionContract|string $p): mixed => $this->resolvePermission($p)->getKey(),
            $permissions
        );

        $this->permissions()->syncWithoutDetaching($ids);
        $this->unsetRelation('permissions');
        Access::forgetCachedPermissions();

        return $this;
    }

    public function revokePermissionTo(PermissionContract|string $permission): static
    {
        $name = $permission instanceof Permission ? $permission->name : (string) $permission;

        $model = Permission::query()
            ->where('name', $name)
            ->where('guard_name', $this->guard_name)
            ->first();

        if ($model instanceof Permission) {
            $this->permissions()->detach($model->getKey());
            $this->unsetRelation('permissions');
            Access::forgetCachedPermissions();
        }

        return $this;
    }

    /**
     * @param PermissionContract|string ...$permissions
     */
    public function syncPermissions(PermissionContract|string ...$permissions): static
    {
        $ids = array_map(
            fn (PermissionContract|string $p): mixed => $this->resolvePermission($p)->getKey(),
            $permissions
        );

        $this->permissions()->sync($ids);
        $this->unsetRelation('permissions');
        Access::forgetCachedPermissions();

        return $this;
    }

    private function resolvePermission(PermissionContract|string $permission): Permission
    {
        if ($permission instanceof Permission) {
            return $permission;
        }

        return Permission::findOrCreate((string) $permission, $this->guard_name);
    }
}
