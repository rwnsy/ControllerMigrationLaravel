<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Admin
{
    /**
     * Hanya pengguna dengan level admin yang boleh melanjutkan (P10).
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && $request->user()->level === 'admin') {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki akses.');
    }
}
