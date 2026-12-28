<?php

declare(strict_types=1);

use Moe\Access\Models\Permission;
use Moe\Access\Models\Role;

it('creates roles and permissions idempotently with the default guard', function () {
    $r1 = Role::findOrCreate('admin');
    $r2 = Role::findOrCreate('admin');

    expect($r1->id)->toBe($r2->id)
        ->and($r1->guard_name)->toBe('web');

    $p = Permission::findOrCreate('posts.edit');
    expect($p->guard_name)->toBe('web');
});

it('assigns roles to a user and checks them', function () {
    $user = $this->makeUser();
    Role::findOrCreate('admin');

    $user->assignRole('admin');

    expect($user->hasRole('admin'))->toBeTrue()
        ->and($user->hasRole('editor'))->toBeFalse()
        ->and($user->getRoleNames()->all())->toContain('admin');
});

it('grants a permission through a role', function () {
    $user = $this->makeUser();
    Role::findOrCreate('editor')->givePermissionTo('posts.edit');

    $user->assignRole('editor');

    expect($user->hasPermissionTo('posts.edit'))->toBeTrue()
        ->and($user->hasPermissionTo('posts.delete'))->toBeFalse();
});

it('grants a direct permission', function () {
    $user = $this->makeUser();

    $user->givePermissionTo('posts.publish');

    expect($user->hasDirectPermission('posts.publish'))->toBeTrue()
        ->and($user->hasPermissionTo('posts.publish'))->toBeTrue();
});

it('revokes and syncs direct permissions', function () {
    $user = $this->makeUser();
    $user->givePermissionTo('a', 'b');

    $user->revokePermissionTo('a');
    expect($user->hasDirectPermission('a'))->toBeFalse()
        ->and($user->hasDirectPermission('b'))->toBeTrue();

    $user->syncPermissions('c');
    expect($user->hasDirectPermission('b'))->toBeFalse()
        ->and($user->hasDirectPermission('c'))->toBeTrue();
});

it('lets a super admin bypass every permission check', function () {
    config()->set('moe-access.super_admin_role', 'super-admin');
    $user = $this->makeUser();
    Role::findOrCreate('super-admin');

    $user->assignRole('super-admin');

    expect($user->hasPermissionTo('anything.at.all'))->toBeTrue();
});

it('exposes permissions through the Gate', function () {
    $user = $this->makeUser();
    Role::findOrCreate('editor')->givePermissionTo('posts.edit');
    $user->assignRole('editor');

    expect($user->can('posts.edit'))->toBeTrue()
        ->and($user->can('posts.delete'))->toBeFalse();
});

it('merges direct and role permissions without duplicates', function () {
    $user = $this->makeUser();
    Role::findOrCreate('editor')->givePermissionTo('posts.edit');
    $user->assignRole('editor');
    $user->givePermissionTo('posts.edit', 'posts.publish');

    expect($user->getAllPermissions()->pluck('name')->sort()->values()->all())
        ->toBe(['posts.edit', 'posts.publish']);
});
