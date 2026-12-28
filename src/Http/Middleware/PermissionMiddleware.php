<?php

declare(strict_types=1);

namespace Moe\Access\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Moe\Access\Exceptions\UnauthorizedException;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Usage: ->middleware('permission:posts.edit|posts.publish')
     */
    public function handle(Request $request, Closure $next, string $permissions, ?string $guard = null): Response
    {
        $user = $request->user($guard);

        if ($user === null) {
            throw UnauthorizedException::notLoggedIn();
        }

        $required = array_values(array_filter(explode('|', $permissions)));

        if (! method_exists($user, 'hasPermissionTo')) {
            throw UnauthorizedException::forPermissions($required);
        }

        foreach ($required as $permission) {
            if ($user->hasPermissionTo($permission)) {
                return $next($request);
            }
        }

        throw UnauthorizedException::forPermissions($required);
    }
}
