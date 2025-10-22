<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AuthModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\RateLimiter;


class AuthController extends Controller
{
    
    public function showLoginForm()
    {
        return view('auth.login');
    }

    
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
        ]);

        
          AuthModel::create([
            'token_id' => Str::uuid(),
            'user_id' => $user->user_id,
            'token' => Str::random(64),
            'expires_at' => Carbon::now()->addDays(7),
          ]);

        Session::put('user_id', $user->user_id);
        Session::put('username', $user->username);

        return redirect()->route('feed');
    }

    
public function login(Request $request)
{
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $ip = $request->ip();

    if (RateLimiter::tooManyAttempts($ip, 5)) {
        return back()->withErrors(['username' => 'พยายามเข้าสู่ระบบมากเกินไป กรุณารอสักครู่']);
    }

    $user = User::where('username', $request->username)->first();

    if ($user && Hash::check($request->password, $user->password_hash)) {

        $request->session()->regenerate();

        Session::put('user_id', $user->user_id);
        Session::put('username', $user->username);

        RateLimiter::clear($ip);

        return redirect()->route('feed');
    }

    RateLimiter::hit($ip, 60);
    return back()->withErrors(['username' => 'Username หรือ Password ไม่ถูกต้อง'])->withInput();
}

    
    public function logout()
    {
        // ลบ Token ออกจากฐานข้อมูล (ถ้ามี)
        AuthModel::where('user_id', Session::get('user_id'))->delete();
        
        // ลบข้อมูล Session ทั้งหมด
        Session::flush();
        
        // Redirect ไปที่หน้า Feed พร้อมแจ้งเตือน
        return redirect()->route('feed')->with('success', '🚪 คุณได้ออกจากระบบเรียบร้อยแล้ว');
    }
}
