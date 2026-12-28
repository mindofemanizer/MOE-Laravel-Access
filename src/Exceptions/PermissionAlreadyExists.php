<?php

declare(strict_types=1);

namespace Moe\Access\Exceptions;

use InvalidArgumentException;

class PermissionAlreadyExists extends InvalidArgumentException
{
    public static function named(string $name, ?string $guardName = null): self
    {
        return new self(
            "A permission named `{$name}` already exists for guard `{$guardName}`."
        );
    }
}
