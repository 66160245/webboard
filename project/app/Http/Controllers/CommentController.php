<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CommentModel;
use App\Models\PostModel;
use App\Models\User;

class CommentController extends Controller
{
    
   public function store(Request $request, $postId)
{
    $user = User::find(session('user_id'));

    if (!$user) {
        return redirect()->back()->withErrors('กรุณาเข้าสู่ระบบก่อนแสดงความคิดเห็น');
    }

    $request->validate([
        'content'   => 'required|string|max:500',
        'image_url' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('comments', 'public');
    }

    CommentModel::create([
        'post_id'   => $postId,             
        'user_id'   => $user->user_id,      
        'content'   => $request->content,
        'image_url' => $imagePath,
    ]);

    return redirect()->back()->with('success', 'เพิ่มคอมเมนต์เรียบร้อยแล้ว!');
}

    
    public function edit($id)
    {
        $comment = CommentModel::findOrFail($id);
        $user = User::find(session('user_id'));

        if (!$user || ($user->id !== $comment->user_id && $user->role !== 'admin')) {
            return redirect()->back()->withErrors('คุณไม่มีสิทธิ์แก้ไขคอมเมนต์นี้');
        }

        return view('comments.edit', compact('comment'));
    }

   
   public function update(Request $request, $id)
{
    $comment = CommentModel::findOrFail($id);
    $user = User::find(session('user_id'));

    
    if (!$user || ($user->user_id !== $comment->user_id && $user->role !== 'admin')) {
        return redirect()->back()->withErrors('คุณไม่มีสิทธิ์แก้ไขคอมเมนต์นี้');
    }

    
    $request->validate([
        'content'   => 'required|string|max:500',
        'image_url' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    
    $imagePath = $comment->image_url;

    
    if ($request->hasFile('image_url')) {
    $imagePath = $request->file('image_url')->store('comments', 'public');
    $comment->image_url = $imagePath; 
}

    
    $comment->update([
        'content'   => $request->content,
        'image_url' => $imagePath,
    ]);

    return redirect()->back()->with('success', 'แก้ไขคอมเมนต์เรียบร้อยแล้ว!');
}


    
    public function destroy($id)
{
    $comment = CommentModel::findOrFail($id);
    $user = User::find(session('user_id'));

    if (!$user || ($user->user_id !== $comment->user_id && $user->role !== 'admin')) {
        return redirect()->back()->withErrors('คุณไม่มีสิทธิ์ลบคอมเมนต์นี้');
    }

    $comment->delete();

    return redirect()->back()->with('success', 'ลบคอมเมนต์เรียบร้อยแล้ว!');
}
}
