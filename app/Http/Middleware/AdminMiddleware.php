<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            // Вместо login.create отправляем на главную
            return redirect('/');
        }

        if (!Auth::user()->isAdmin()) {
            abort(403, __('Access denied. Administrator rights required.'));
        }

        return $next($request);
    }
}