<?php

declare(strict_types=1);

namespace Moe\Access\Concerns;

use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Collection;
use Moe\Access\Events\RoleAssigned;
use Moe\Access\Events\RoleRemoved;
use Moe\Access\Facades\Access;
use Moe\Access\Models\Permission;
use Moe\Access\Models\Role;

/**
 * @mixin \Illuminate\Database\Eloquent\Model
 */
trait HasRoles
{
    use HasPermissions;

    /**
     * Role yang di-assign ke model ini.
     *
     * @return MorphToMany<Role, $this>
     */
    public function roles(): MorphToMany
    {
        return $this->morphToMany(
            Role::class,
            'model',
            'access_model_has_roles',
            'model_id',
            'role_id'
        );
    }

    public function assignRole(Role|string ...$roles): static
    {
        foreach ($roles as $role) {
            $model = $this->resolveRoleModel($role);
            $this->roles()->syncWithoutDetaching([$model->getKey()]);
            event(new RoleAssigned($this, $model));
        }

        $this->unsetRelation('roles');
        Access::forgetCachedPermissions();

        return $this;
    }

    public function removeRole(Role|string $role): static
    {
        $name = $role instanceof Role ? $role->name : (string) $role;

        $model = $this->roles->first(
            fn (Role $r): bool => $r->name === $name
        );

        if (! $model instanceof Role) {
            $model = Role::query()
                ->where('name', $name)
                ->where('guard_name', Access::guardName())
                ->first();
        }

        if ($model instanceof Role) {
            $this->roles()->detach($model->getKey());
            $this->unsetRelation('roles');
            Access::forgetCachedPermissions();
            event(new RoleRemoved($this, $model));
        }

        return $this;
    }

    public function syncRoles(Role|string ...$roles): static
    {
        $ids = array_map(
            fn (Role|string $r): mixed => $this->resolveRoleModel($r)->getKey(),
            $roles
        );

        $this->roles()->sync($ids);
        $this->unsetRelation('roles');
        Access::forgetCachedPermissions();

        return $this;
    }

    public function hasRole(Role|string $role, ?string $guardName = null): bool
    {
        $name = $role instanceof Role ? $role->name : (string) $role;

        return $this->roles->contains(function (Role $r) use ($name, $guardName): bool {
            if ($r->name !== $name) {
                return false;
            }

            return $guardName === null || $r->guard_name === $guardName;
        });
    }

    public function hasAnyRole(Role|string ...$roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }

        return false;
    }

    public function hasAllRoles(Role|string ...$roles): bool
    {
        foreach ($roles as $role) {
            if (! $this->hasRole($role)) {
                return false;
            }
        }

        return $roles !== [];
    }

    /**
     * Nama-nama role.
     *
     * @return Collection<int, string>
     */
    public function getRoleNames(): Collection
    {
        return $this->roles->map(
            fn (Role $r): string => $r->name
        )->values();
    }

    /**
     * Apakah model punya permission ini (langsung ATAU lewat salah satu role).
     */
    public function hasPermissionTo(Permission|string $permission): bool
    {
        $superRole = config('moe-access.super_admin_role');

        if (is_string($superRole) && $superRole !== '' && $this->hasRole($superRole)) {
            return true;
        }

        $name = $permission instanceof Permission ? $permission->name : (string) $permission;

        return $this->getAllPermissions()->contains(
            fn (Permission $p): bool => $p->name === $name
        );
    }

    /**
     * Gabungan permission langsung + permission dari semua role, unik per id.
     *
     * @return Collection<int, Permission>
     */
    public function getAllPermissions(): Collection
    {
        $viaRoles = $this->roles->flatMap(
            fn (Role $role): Collection => $role->permissions
        );

        return $this->permissions
            ->merge($viaRoles)
            ->unique(fn (Permission $p): mixed => $p->getKey())
            ->values();
    }

    private function resolveRoleModel(Role|string $role): Role
    {
        return $role instanceof Role
            ? $role
            : Role::findByName((string) $role, Access::guardName());
    }
}
