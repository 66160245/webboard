<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    
    public function index()
    {
        $users = User::all(); 
        return view('users.index', compact('users'));
    }

    
    public function create()
    {
        return view('users.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
            'display' => $request->display,
            'phone' => $request->phone,
            'bio' => $request->bio,
            'avatar_url' => $avatarPath,
            
            'role' => 'user'
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }

    
    public function edit($id)
{
    // ตรวจสอบว่า login หรือไม่
    if (!session()->has('user_id')) {
        return redirect()->route('login.form')->with('error', 'กรุณา login ก่อนเข้าหน้านี้');
    }

    // ตรวจสอบว่า user login ตรงกับ user_id หรือไม่
    if (session('user_id') != $id) {
        abort(403, 'คุณไม่มีสิทธิ์แก้ไขข้อมูลนี้');
    }

    $user = User::findOrFail($id);
    return view('users.edit', compact('user'));
}

    
public function update(Request $request, $id)
{
    if (!session()->has('user_id')) {
        return redirect()->route('login.form')->with('error', 'กรุณา login ก่อนเข้าหน้านี้');
    }

    if (session('user_id') != $id) {
        abort(403, 'คุณไม่มีสิทธิ์แก้ไขข้อมูลนี้');
    }

    $user = User::findOrFail($id);

    $request->validate([
        'username' => 'required|unique:users,username,' . $id . ',user_id',
        'email' => 'required|email|unique:users,email,' . $id . ',user_id',
        'avatar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    if ($request->hasFile('avatar')) {
        if ($user->avatar_url && Storage::disk('public')->exists($user->avatar_url)) {
            Storage::disk('public')->delete($user->avatar_url);
        }
        $user->avatar_url = $request->file('avatar')->store('avatars', 'public');
    }

    $user->username = $request->username;
    $user->email = $request->email;
    $user->display_name = $request->display_name;
    $user->phone = $request->phone;
    $user->bio = $request->bio;

    if ($request->filled('password')) {
        $user->password_hash = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('feed')->with('success', 'User updated successfully!');
}



    
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        
        if ($user->avatar_url && Storage::disk('public')->exists($user->avatar_url)) {
            Storage::disk('public')->delete($user->avatar_url);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }
}
