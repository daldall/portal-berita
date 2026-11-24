<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdminOrEditor
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isEditor()) {
            abort(403, 'Akses terbatas untuk Staf Redaksi dan Administrator.');
        }

        return $next($request);
    }
}
