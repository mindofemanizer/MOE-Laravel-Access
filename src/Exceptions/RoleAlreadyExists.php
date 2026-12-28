<?php

declare(strict_types=1);

namespace Moe\Access\Exceptions;

use InvalidArgumentException;

class RoleAlreadyExists extends InvalidArgumentException
{
    public static function named(string $name, ?string $guardName = null): self
    {
        return new self(
            "A role named `{$name}` already exists for guard `{$guardName}`."
        );
    }
}
