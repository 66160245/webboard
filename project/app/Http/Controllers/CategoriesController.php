<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoriesModel;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class CategoriesController extends Controller
{
    
    public function index()
    {
        $user = User::find(Session::get('user_id'));

        if (!$user || $user->role !== 'admin') {
            return redirect()->route('feed')->with('error', 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
        }

        $categories = CategoriesModel::orderBy('category_id', 'asc')->get();
        return view('categories.index', compact('categories'));
    }

    // ✅ ฟอร์มสร้าง category ใหม่
    public function create()
    {
        $user = User::find(Session::get('user_id'));

        if (!$user || $user->role !== 'admin') {
            return redirect()->route('feed')->with('error', 'คุณไม่มีสิทธิ์เพิ่มหมวดหมู่');
        }

        return view('categories.create');
    }

    
    public function store(Request $request)
    {
        $user = User::find(Session::get('user_id'));

        if (!$user || $user->role !== 'admin') {
            return redirect()->route('feed')->with('error', 'คุณไม่มีสิทธิ์เพิ่มหมวดหมู่');
        }

        $request->validate([
            'name' => 'required|unique:categories,name',
        ]);

        CategoriesModel::create([
            'name' => $request->name,
        ]);

        return redirect()->route('categories.index')->with('success', 'เพิ่มหมวดหมู่เรียบร้อยแล้ว!');
    }

    
    public function edit($id)
    {
        $user = User::find(Session::get('user_id'));

        if (!$user || $user->role !== 'admin') {
            return redirect()->route('feed')->with('error', 'คุณไม่มีสิทธิ์แก้ไขหมวดหมู่');
        }

        $category = CategoriesModel::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    
    public function update(Request $request, $id)
    {
        $user = User::find(Session::get('user_id'));

        if (!$user || $user->role !== 'admin') {
            return redirect()->route('feed')->with('error', 'คุณไม่มีสิทธิ์แก้ไขหมวดหมู่');
        }

        $request->validate([
            'name' => 'required|unique:categories,name,' . $id . ',category_id',
        ]);

        $category = CategoriesModel::findOrFail($id);
        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('categories.index')->with('success', 'แก้ไขหมวดหมู่เรียบร้อยแล้ว!');
    }

    
    public function destroy($id)
    {
        $user = User::find(Session::get('user_id'));

        if (!$user || $user->role !== 'admin') {
            return redirect()->route('feed')->with('error', 'คุณไม่มีสิทธิ์ลบหมวดหมู่');
        }

        $category = CategoriesModel::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'ลบหมวดหมู่เรียบร้อยแล้ว!');
    }
}
