<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\PostModel;

class FeedController extends Controller
{
    
    public function index()
    {
        $username = Session::get('username'); 
        
        $posts = [
            ['title' => 'Welcome!', 'content' => 'สวัสดีคุณ ' . $username],
            ['title' => 'ข่าวสาร', 'content' => 'Laravel ทำระบบง่ายกว่าที่คิด'],
            ['title' => 'อัพเดต', 'content' => 'อย่าลืมดู auth_tokens ด้วยนะ'],
        ];

        return view('feed.index', compact('username', 'posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
