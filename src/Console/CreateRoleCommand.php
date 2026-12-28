<?php

declare(strict_types=1);

namespace Moe\Access\Console;

use Illuminate\Console\Command;
use Moe\Access\Models\Role;

class CreateRoleCommand extends Command
{
    protected $signature = 'access:create-role
                            {name : Nama role}
                            {guard? : Guard (default dari config)}
                            {--permissions= : Daftar permission dipisah koma untuk langsung di-assign}';

    protected $description = 'Buat role baru (idempoten) dan opsional assign permission.';

    public function handle(): int
    {
        $name = (string) $this->argument('name');
        $guardArg = $this->argument('guard');
        $guard = is_string($guardArg) && $guardArg !== '' ? $guardArg : null;

        $role = Role::findOrCreate($name, $guard);

        $permissionsOption = $this->option('permissions');
        $permissions = is_string($permissionsOption) ? $permissionsOption : '';

        foreach (array_filter(array_map('trim', explode(',', $permissions))) as $permission) {
            $role->givePermissionTo($permission);
        }

        $this->info("Role `{$role->name}` (guard: {$role->guard_name}) siap.");

        return self::SUCCESS;
    }
}
