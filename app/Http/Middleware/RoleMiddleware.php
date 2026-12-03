<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user()) {
            return redirect()->route($role === 'SYSTEM_ADMIN' ? 'admin.login' : 'login');
        }

        if ($request->user()->role !== $role) {
            abort(403, 'Unauthorized access.');
        }

        if ($request->user()->status !== 'ACTIVE') {
            abort(403, 'This account is inactive.');
        }

        return $next($request);
    }
}
