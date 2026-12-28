<?php

declare(strict_types=1);

namespace Moe\Access\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string guardName()
 * @method static class-string<\Moe\Access\Models\Role> roleClass()
 * @method static class-string<\Moe\Access\Models\Permission> permissionClass()
 * @method static \Moe\Access\Models\Role role(string $name, ?string $guardName = null)
 * @method static \Moe\Access\Models\Permission permission(string $name, ?string $guardName = null)
 * @method static \Moe\Access\Models\Role findRole(string $name, ?string $guardName = null)
 * @method static \Moe\Access\Models\Permission findPermission(string $name, ?string $guardName = null)
 * @method static \Illuminate\Database\Eloquent\Collection<int, \Moe\Access\Models\Permission> getPermissions()
 * @method static void forgetCachedPermissions()
 *
 * @see \Moe\Access\AccessManager
 */
class Access extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'moe.access';
    }
}
