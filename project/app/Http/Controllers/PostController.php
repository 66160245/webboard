<?php

namespace App\Http\Controllers;

use App\Models\PostModel;
use App\Models\CategoriesModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    
    public function index()
    {
        $posts = PostModel::with(['user', 'category', 'comments.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        $categories = CategoriesModel::all();

        return view('feed.index', compact('posts', 'categories'));
    }

    
    public function filterByCategory($category_id)
    {
        $posts = PostModel::with(['user', 'category'])
            ->where('category_id', $category_id)
            ->orderBy('created_at', 'desc')
            ->get();

        $categories = CategoriesModel::all();

        return view('feed.index', compact('posts', 'categories', 'category_id'));
    }

    
    public function create()
    {
        $categories = CategoriesModel::all();
        return view('feed.create', compact('categories'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'content'     => 'required',
            'category_id' => 'required|exists:categories,category_id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $userId = session('user_id');
        $imagePath = null;

        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        PostModel::create([
            'user_id'     => $userId,
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'content'     => $request->content,
            'image_url'   => $imagePath, 
        ]);

        return redirect()->route('feed')->with('success', 'โพสต์เรียบร้อยแล้ว!');
    }

    
    public function edit(PostModel $post)
    {
        $user = User::find(session('user_id'));

        if ($user->role !== 'admin' && $user->user_id !== $post->user_id) {
            return redirect()->route('feed')->with('error', 'คุณไม่มีสิทธิ์แก้ไขโพสต์นี้');
        }

        $categories = CategoriesModel::all();
        return view('feed.edit', compact('post', 'categories'));
    }

    
    public function update(Request $request, PostModel $post)
    {
        $user = User::find(session('user_id'));

        if ($user->role !== 'admin' && $user->user_id !== $post->user_id) {
            return redirect()->route('feed')->with('error', 'คุณไม่มีสิทธิ์แก้ไขโพสต์นี้');
        }

        $request->validate([
            'title'       => 'required|max:255',
            'content'     => 'required',
            'category_id' => 'required|exists:categories,category_id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        
        if ($request->hasFile('image')) {
            
            if ($post->image_url && Storage::disk('public')->exists($post->image_url)) {
                Storage::disk('public')->delete($post->image_url);
            }

            
            $post->image_url = $request->file('image')->store('posts', 'public');
        }

        $post->update([
            'title'       => $request->title,
            'content'     => $request->content,
            'category_id' => $request->category_id,
            'image_url'   => $post->image_url,
        ]);

        return redirect()->route('feed')->with('success', 'แก้ไขโพสต์เรียบร้อยแล้ว!');
    }

    
    public function destroy(PostModel $post)
    {
        $user = User::find(session('user_id'));

        if ($user->role !== 'admin' && $user->user_id !== $post->user_id) {
            return redirect()->route('feed')->with('error', 'คุณไม่มีสิทธิ์ลบโพสต์นี้');
        }

        if ($post->image_url && Storage::disk('public')->exists($post->image_url)) {
            Storage::disk('public')->delete($post->image_url);
        }

        $post->delete();

        return redirect()->route('feed')->with('success', 'ลบโพสต์เรียบร้อยแล้ว!');
    }
}
