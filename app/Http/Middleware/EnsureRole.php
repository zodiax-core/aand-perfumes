<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();
        if (!$user || !$user->is_active) {
            if ($user && !$user->is_active) {
                Auth::logout();
            }
            $staffOnly = !in_array('customer', $roles, true) && count(array_intersect($roles, ['admin', 'store_manager'])) > 0;
            return redirect()->guest($staffOnly ? route('admin.login') : route('login'))
                ->with('error', 'Please log in to continue.');
        }

        if ($roles && !in_array($user->role, $roles, true)) {
            return redirect(route('admin.login'));
        }

        return $next($request);
    }
}
