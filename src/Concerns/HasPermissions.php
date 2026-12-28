<?php

declare(strict_types=1);

namespace Moe\Access\Concerns;

use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Collection;
use Moe\Access\Events\PermissionAssigned;
use Moe\Access\Events\PermissionRevoked;
use Moe\Access\Facades\Access;
use Moe\Access\Models\Permission;

/**
 * @mixin \Illuminate\Database\Eloquent\Model
 */
trait HasPermissions
{
    /**
     * Permission langsung (tidak lewat role) yang dimiliki model ini.
     *
     * @return MorphToMany<Permission, $this>
     */
    public function permissions(): MorphToMany
    {
        return $this->morphToMany(
            Permission::class,
            'model',
            'access_model_has_permissions',
            'model_id',
            'permission_id'
        );
    }

    public function givePermissionTo(Permission|string ...$permissions): static
    {
        foreach ($permissions as $permission) {
            $model = $this->resolvePermissionModel($permission);
            $this->permissions()->syncWithoutDetaching([$model->getKey()]);
            event(new PermissionAssigned($this, $model));
        }

        $this->unsetRelation('permissions');
        Access::forgetCachedPermissions();

        return $this;
    }

    public function revokePermissionTo(Permission|string $permission): static
    {
        $name = $permission instanceof Permission ? $permission->name : (string) $permission;

        $model = $this->permissions->first(
            fn (Permission $p): bool => $p->name === $name
        );

        if (! $model instanceof Permission) {
            $model = Permission::query()
                ->where('name', $name)
                ->where('guard_name', Access::guardName())
                ->first();
        }

        if ($model instanceof Permission) {
            $this->permissions()->detach($model->getKey());
            $this->unsetRelation('permissions');
            Access::forgetCachedPermissions();
            event(new PermissionRevoked($this, $model));
        }

        return $this;
    }

    public function syncPermissions(Permission|string ...$permissions): static
    {
        $ids = array_map(
            fn (Permission|string $p): mixed => $this->resolvePermissionModel($p)->getKey(),
            $permissions
        );

        $this->permissions()->sync($ids);
        $this->unsetRelation('permissions');
        Access::forgetCachedPermissions();

        return $this;
    }

    public function hasDirectPermission(Permission|string $permission): bool
    {
        $name = $permission instanceof Permission ? $permission->name : (string) $permission;

        return $this->permissions->contains(
            fn (Permission $p): bool => $p->name === $name
        );
    }

    /**
     * Nama-nama permission langsung.
     *
     * @return Collection<int, string>
     */
    public function getPermissionNames(): Collection
    {
        return $this->permissions->map(
            fn (Permission $p): string => $p->name
        )->values();
    }

    private function resolvePermissionModel(Permission|string $permission): Permission
    {
        return $permission instanceof Permission
            ? $permission
            : Permission::findOrCreate((string) $permission, Access::guardName());
    }
}
