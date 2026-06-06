<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (! in_array($request->user()->role, array_map('trim', explode(',', $role)))) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
