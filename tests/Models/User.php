<?php

declare(strict_types=1);

namespace Moe\Access\Tests\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Moe\Access\Concerns\HasRoles;

class User extends Authenticatable
{
    use HasRoles;

    protected $table = 'users';

    protected $guarded = [];

    public $timestamps = false;
}
