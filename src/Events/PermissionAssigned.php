<?php

declare(strict_types=1);

namespace Moe\Access\Events;

use Illuminate\Database\Eloquent\Model;
use Moe\Access\Models\Permission;

class PermissionAssigned
{
    public function __construct(
        public readonly Model $model,
        public readonly Permission $permission,
    ) {
    }
}
