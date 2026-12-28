<?php

declare(strict_types=1);

namespace Moe\Access\Contracts;

interface Role
{
    public static function findByName(string $name, ?string $guardName = null): self;

    public static function findById(int|string $id, ?string $guardName = null): self;

    public static function findOrCreate(string $name, ?string $guardName = null): self;

    public function hasPermissionTo(Permission|string $permission): bool;

    public function givePermissionTo(Permission|string ...$permissions): static;
}
