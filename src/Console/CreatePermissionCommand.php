<?php

declare(strict_types=1);

namespace Moe\Access\Console;

use Illuminate\Console\Command;
use Moe\Access\Models\Permission;

class CreatePermissionCommand extends Command
{
    protected $signature = 'access:create-permission
                            {name : Nama permission (mis. posts.edit)}
                            {guard? : Guard (default dari config)}';

    protected $description = 'Buat permission baru (idempoten).';

    public function handle(): int
    {
        $name = (string) $this->argument('name');
        $guardArg = $this->argument('guard');
        $guard = is_string($guardArg) && $guardArg !== '' ? $guardArg : null;

        $permission = Permission::findOrCreate($name, $guard);

        $this->info("Permission `{$permission->name}` (guard: {$permission->guard_name}) siap.");

        return self::SUCCESS;
    }
}
