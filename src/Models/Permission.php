<?php

declare(strict_types=1);

namespace Moe\Access\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Moe\Access\Contracts\Permission as PermissionContract;
use Moe\Access\Exceptions\PermissionDoesNotExist;
use Moe\Access\Facades\Access;

/**
 * @property int $id
 * @property string $name
 * @property string $guard_name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Permission extends Model implements PermissionContract
{
    protected $table = 'access_permissions';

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
     * Role yang memiliki permission ini.
     *
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'access_role_has_permissions',
            'permission_id',
            'role_id'
        );
    }

    public static function findByName(string $name, ?string $guardName = null): static
    {
        $guardName ??= Access::guardName();

        $permission = static::query()
            ->where('name', $name)
            ->where('guard_name', $guardName)
            ->first();

        if (! $permission) {
            throw PermissionDoesNotExist::named($name, $guardName);
        }

        return $permission;
    }

    public static function findById(int|string $id, ?string $guardName = null): static
    {
        $guardName ??= Access::guardName();

        $permission = static::query()
            ->where('id', $id)
            ->where('guard_name', $guardName)
            ->first();

        if (! $permission) {
            throw PermissionDoesNotExist::withId($id, $guardName);
        }

        return $permission;
    }

    public static function findOrCreate(string $name, ?string $guardName = null): static
    {
        $guardName ??= Access::guardName();

        $permission = static::query()
            ->where('name', $name)
            ->where('guard_name', $guardName)
            ->first();

        if (! $permission) {
            $permission = static::query()->create([
                'name' => $name,
                'guard_name' => $guardName,
            ]);

            Access::forgetCachedPermissions();
        }

        return $permission;
    }
}
