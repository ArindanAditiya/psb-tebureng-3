<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if (! empty($roles) && ! $user->hasRole(...$roles)) {
            if ($request->expectsJson()) {
                abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
            }

            return redirect()->route($user->dashboardRouteName());
        }

        return $next($request);
    }
}
