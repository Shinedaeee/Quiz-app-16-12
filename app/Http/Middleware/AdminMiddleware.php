<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // jeśli brak flagi is_admin w sesji → wyrzuć do logowania
        if (!session('is_admin')) {
            return redirect()->route('admin.login.form');
        }

        return $next($request);
    }
}
