<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BackendAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->can('access_backend')) {
            abort(403, 'Anda tidak punya akses backend.');
        }

        return $next($request);
    }
}
