<?php

declare(strict_types=1);

namespace Moe\Access\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Moe\Access\Exceptions\UnauthorizedException;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Usage: ->middleware('role:admin|editor') atau ->middleware('role:admin|editor,api')
     */
    public function handle(Request $request, Closure $next, string $roles, ?string $guard = null): Response
    {
        $user = $request->user($guard);

        if ($user === null) {
            throw UnauthorizedException::notLoggedIn();
        }

        $required = array_values(array_filter(explode('|', $roles)));

        if (! method_exists($user, 'hasAnyRole') || ! $user->hasAnyRole(...$required)) {
            throw UnauthorizedException::forRoles($required);
        }

        return $next($request);
    }
}
