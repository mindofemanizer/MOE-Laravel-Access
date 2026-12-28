<?php

declare(strict_types=1);

namespace Moe\Access\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Moe\Access\Exceptions\UnauthorizedException;
use Symfony\Component\HttpFoundation\Response;

class RoleOrPermissionMiddleware
{
    /**
     * Usage: ->middleware('role_or_permission:admin|posts.edit')
     */
    public function handle(Request $request, Closure $next, string $rolesOrPermissions, ?string $guard = null): Response
    {
        $user = $request->user($guard);

        if ($user === null) {
            throw UnauthorizedException::notLoggedIn();
        }

        $required = array_values(array_filter(explode('|', $rolesOrPermissions)));

        if (method_exists($user, 'hasAnyRole') && $user->hasAnyRole(...$required)) {
            return $next($request);
        }

        if (method_exists($user, 'hasPermissionTo')) {
            foreach ($required as $item) {
                if ($user->hasPermissionTo($item)) {
                    return $next($request);
                }
            }
        }

        throw UnauthorizedException::forPermissions($required);
    }
}
