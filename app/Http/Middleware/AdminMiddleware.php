<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (app()->environment('local') && !$user) {
            return $next($request);
        }

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role !== 'admin') {
            abort(403, 'Akses hanya tersedia untuk administrator.');
        }

        return $next($request);
    }
}
