<?php

declare(strict_types=1);

namespace Moe\Access\Exceptions;

use InvalidArgumentException;

class PermissionDoesNotExist extends InvalidArgumentException
{
    public static function named(string $name, ?string $guardName = null): self
    {
        return new self(
            "There is no permission named `{$name}` for guard `{$guardName}`."
        );
    }

    public static function withId(int|string $id, ?string $guardName = null): self
    {
        return new self(
            "There is no permission with id `{$id}` for guard `{$guardName}`."
        );
    }
}
