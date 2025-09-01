<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $roleName)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Sesuaikan mapping role_id kamu
        $map = ['admin' => 1, 'user' => 2];

        if (!isset($map[$roleName]) || (int) Auth::user()->role_id !== $map[$roleName]) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
