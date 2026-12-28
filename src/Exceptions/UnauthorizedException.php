<?php

declare(strict_types=1);

namespace Moe\Access\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;

class UnauthorizedException extends AuthorizationException
{
    /** @var array<int, string> */
    protected array $requiredRoles = [];

    /** @var array<int, string> */
    protected array $requiredPermissions = [];

    /**
     * @param array<int, string> $roles
     */
    public static function forRoles(array $roles): self
    {
        $e = new self('User does not have the right roles.');
        $e->requiredRoles = $roles;

        return $e;
    }

    /**
     * @param array<int, string> $permissions
     */
    public static function forPermissions(array $permissions): self
    {
        $e = new self('User does not have the right permissions.');
        $e->requiredPermissions = $permissions;

        return $e;
    }

    public static function notLoggedIn(): self
    {
        return new self('User is not logged in.');
    }

    /**
     * @return array<int, string>
     */
    public function getRequiredRoles(): array
    {
        return $this->requiredRoles;
    }

    /**
     * @return array<int, string>
     */
    public function getRequiredPermissions(): array
    {
        return $this->requiredPermissions;
    }
}
