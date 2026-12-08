<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_unless($user && $user->isActive(), 403, 'هذه الصفحة متاحة للحسابات النشطة فقط.');

        foreach ($roles as $role) {
            if ($role === 'provider' && $user->provider) {
                return $next($request);
            }
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        abort(403, 'هذه الصفحة غير متاحة لنوع حسابك.');
    }
}
