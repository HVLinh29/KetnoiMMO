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
    public function handle(Request $request, Closure $next): Response
    {
      if (!auth()->check()) {
            return redirect('/login');
        }

        if (auth()->user()->role->name !== $role && auth()->user()->role->name !== 'admin') {
            abort(403, 'Không có quyền truy cập');
        }

        return $next($request);
    }
}
