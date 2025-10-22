<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;

class AuthSession
{
    public function handle($request, Closure $next)
    {
        if (!Session::has('user_id')) {
            return redirect()->route('login')->withErrors(['msg' => 'กรุณาเข้าสู่ระบบก่อน']);
        }
        return $next($request);
    }
}
