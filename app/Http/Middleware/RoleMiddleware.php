<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role)
{
    if (!$request->user() || $request->user()->role != $role) {
        $user = $request->user();

        if ($user && $user->role === 'admin') {
            return redirect()->route('admin.index')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        if ($user && $user->role === 'manajer') {
            return redirect()->route('manager.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    }

    return $next($request);
}
}
