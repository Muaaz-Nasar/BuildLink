<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, $roles)
    {
        $allowed = explode(',', $roles);
        $user = $request->user();
        if (! $user || ! in_array($user->role, $allowed)) {
            abort(403);
        }
        return $next($request);
    }
}