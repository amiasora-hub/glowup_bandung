<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = Auth::user()->role;

        // STRICT biar gak aneh-aneh
        if (!in_array($role, $roles, true)) {
            // kalau request API (expects JSON) → 403 JSON
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            // kalau web → lempar ke dashboard sesuai role (aman, gak pusing 403)
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
