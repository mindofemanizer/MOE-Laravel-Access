<?php

declare(strict_types=1);

use Moe\Access\Models\Role;

it('allows a user that has the required role', function () {
    $user = $this->makeUser();
    Role::findOrCreate('admin');
    $user->assignRole('admin');

    $this->actingAs($user)->get('/admin-area')->assertOk();
});

it('forbids a user without the required role', function () {
    $user = $this->makeUser();

    $this->actingAs($user)->get('/admin-area')->assertForbidden();
});

it('forbids a guest', function () {
    $this->get('/admin-area')->assertForbidden();
});

it('allows a user that has the required permission', function () {
    $user = $this->makeUser();
    $user->givePermissionTo('posts.edit');

    $this->actingAs($user)->get('/edit-posts')->assertOk();
});

it('forbids a user without the required permission', function () {
    $user = $this->makeUser();

    $this->actingAs($user)->get('/edit-posts')->assertForbidden();
});

it('passes role_or_permission when only the permission matches', function () {
    $user = $this->makeUser();
    $user->givePermissionTo('posts.edit');

    $this->actingAs($user)->get('/panel')->assertOk();
});
