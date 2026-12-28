<?php

declare(strict_types=1);

namespace Moe\Access;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Moe\Access\Console\CacheResetCommand;
use Moe\Access\Console\CreatePermissionCommand;
use Moe\Access\Console\CreateRoleCommand;
use Moe\Access\Http\Middleware\PermissionMiddleware;
use Moe\Access\Http\Middleware\RoleMiddleware;
use Moe\Access\Http\Middleware\RoleOrPermissionMiddleware;

class AccessServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/moe-access.php',
            'moe-access'
        );

        $this->app->singleton(AccessManager::class);
        $this->app->alias(AccessManager::class, 'moe.access');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        $this->publishes([
            __DIR__ . '/../config/moe-access.php' => config_path('moe-access.php'),
        ], 'moe-access-config');

        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'moe-access-migrations');

        $this->registerMiddleware();
        $this->registerGate();
        $this->registerBladeDirectives();

        if ($this->app->runningInConsole()) {
            $this->commands([
                CreateRoleCommand::class,
                CreatePermissionCommand::class,
                CacheResetCommand::class,
            ]);
        }
    }

    protected function registerMiddleware(): void
    {
        /** @var Router $router */
        $router = $this->app['router'];

        $router->aliasMiddleware('role', RoleMiddleware::class);
        $router->aliasMiddleware('permission', PermissionMiddleware::class);
        $router->aliasMiddleware('role_or_permission', RoleOrPermissionMiddleware::class);
    }

    protected function registerGate(): void
    {
        if (! (bool) config('moe-access.register_gate', true)) {
            return;
        }

        // Setiap permission otomatis dapat diperiksa lewat Gate: $user->can('posts.edit').
        // Mengembalikan null (bukan false) agar Policy/Gate lain tetap berjalan.
        Gate::before(function (?Authenticatable $user, string $ability): ?bool {
            if ($user === null || ! method_exists($user, 'hasPermissionTo')) {
                return null;
            }

            return $user->hasPermissionTo($ability) ? true : null;
        });
    }

    protected function registerBladeDirectives(): void
    {
        Blade::if('role', function ($role): bool {
            $user = auth()->user();

            return $user !== null
                && method_exists($user, 'hasRole')
                && $user->hasRole((string) $role);
        });

        Blade::if('haspermission', function ($permission): bool {
            $user = auth()->user();

            return $user !== null
                && method_exists($user, 'hasPermissionTo')
                && $user->hasPermissionTo((string) $permission);
        });

        Blade::if('hasanyrole', function (...$roles): bool {
            $user = auth()->user();

            return $user !== null
                && method_exists($user, 'hasAnyRole')
                && $user->hasAnyRole(...array_map('strval', $roles));
        });

        Blade::if('hasallroles', function (...$roles): bool {
            $user = auth()->user();

            return $user !== null
                && method_exists($user, 'hasAllRoles')
                && $user->hasAllRoles(...array_map('strval', $roles));
        });
    }
}
