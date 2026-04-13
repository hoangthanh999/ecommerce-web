<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class Authenticate
{
    public function handle(Request $request, Closure $next)
    {
        // Nếu chưa đăng nhập
        if (!Auth::check()) {
            return redirect()->route('ad.login');
        }
        // Nếu đã đăng nhập thì cho phép tiếp tục
        return $next($request);
    }
}
