<?php

declare(strict_types=1);

namespace Moe\Access\Console;

use Illuminate\Console\Command;
use Moe\Access\Facades\Access;

class CacheResetCommand extends Command
{
    protected $signature = 'access:cache-reset';

    protected $description = 'Kosongkan cache peta permission moe/laravel-access.';

    public function handle(): int
    {
        Access::forgetCachedPermissions();

        $this->info('Cache permission moe/laravel-access telah dikosongkan.');

        return self::SUCCESS;
    }
}
