<?php

declare(strict_types=1);

namespace Moe\Access\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Moe\Access\AccessServiceProvider;
use Moe\Access\Tests\Models\User;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
        });

        $this->artisan('migrate')->run();
    }

    /**
     * @param \Illuminate\Foundation\Application $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            AccessServiceProvider::class,
        ];
    }

    /**
     * @param \Illuminate\Foundation\Application $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('moe-access.cache.enabled', false);
    }

    /**
     * @param \Illuminate\Routing\Router $router
     */
    protected function defineRoutes($router): void
    {
        $router->get('/admin-area', fn (): string => 'ok')->middleware('role:admin');
        $router->get('/edit-posts', fn (): string => 'ok')->middleware('permission:posts.edit');
        $router->get('/panel', fn (): string => 'ok')->middleware('role_or_permission:admin|posts.edit');
    }

    protected function makeUser(string $email = 'user@test.com'): User
    {
        return User::query()->create([
            'name' => 'Test',
            'email' => $email,
        ]);
    }
}
