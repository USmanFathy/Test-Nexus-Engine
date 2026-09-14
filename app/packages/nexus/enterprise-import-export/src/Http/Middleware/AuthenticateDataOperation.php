<?php

namespace Nexus\BulkImports\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Nexus\BulkImports\Auth\GuestAccess;
use Nexus\BulkImports\Auth\GuestPrincipal;
use Nexus\BulkImports\Auth\SystemPrincipal;

final class AuthenticateDataOperation
{
    public function handle(Request $request, Closure $next): mixed
    {
        $guard = config('import-export.authentication_guard');
        $actor = $guard === null ? $request->user() : auth()->guard($guard)->user();
        if ($actor === null) {
            $actor = app(GuestAccess::class)->resolve($request->bearerToken());
        }
        if ($actor === null || $actor instanceof SystemPrincipal) {
            throw new AuthenticationException;
        }
        if ($actor instanceof GuestPrincipal && is_string($request->route('resource')) && $actor->resource !== $request->route('resource')) {
            abort(403);
        }
        $request->setUserResolver(fn () => $actor);

        return $next($request);
    }
}
