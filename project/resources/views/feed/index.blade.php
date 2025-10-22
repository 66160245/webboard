@extends('feed.app')

@section('content')
<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<div class="container-fluid mt-4" style="background-color: #f4f6f8; min-height: 100vh;">
    @php
        use Carbon\Carbon;

        $user = null;
        $userRole = 'guest';
        if (session('user_id')) {
            $user = \App\Models\User::find(session('user_id'));
            $userRole = $user->role ?? 'user';
        }
    @endphp

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top py-2">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('feed') }}">
                WEBBOARD
            </a>

            <div class="d-flex align-items-center ms-auto">
                @if($user)
                    <div class="dropdown">
                        <button class="btn dropdown-toggle d-flex align-items-center border-0 bg-transparent" 
                                type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            <img 
                                src="{{ $user->avatar_url ? asset('storage/' . $user->avatar_url) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}" 
                                class="rounded-circle me-2" width="38" height="38" style="object-fit: cover;">
                            <span class="fw-semibold text-dark">{{ $user->display_name ?: $user->username }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userMenu">
                            <li><a class="dropdown-item" href="{{ route('users.edit', $user->user_id) }}"> Edit Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            {{-- แก้ไข: ใช้ GET link เพื่อให้ตรงกับ Route::get('/logout') --}}
                            <li>
                                <a class="dropdown-item text-danger" href="{{ route('logout') }}"> Logout</a>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login.form') }}" class="btn btn-login"> Login</a>
                @endif
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-5 pt-4" style="background-color: #f4f6f8; min-height: 100vh;">
        <div class="row justify-content-center">

            <div class="col-md-3 col-lg-2 mb-4 sidebar">
                <div class="p-3 bg-white shadow-sm rounded">
                    <h5 class="fw-bold mb-3 text-info">📁 หมวดหมู่</h5>

                    <a href="{{ route('feed') }}" 
                       class="d-block mb-2 px-2 py-2 rounded {{ request()->routeIs('feed') ? 'bg-primary text-white' : 'text-dark fw-semibold' }}"
                       style="text-decoration: none;">
                        ทั้งหมด
                    </a>

                    @foreach($categories as $cat)
                        <a href="{{ route('feed.category', ['category_id' => $cat->category_id]) }}" 
                           class="d-block mb-2 px-2 py-2 rounded text-decoration-none category-link {{ (isset($category_id) && $category_id == $cat->category_id) ? 'bg-primary text-white fw-bold' : 'text-dark fw-semibold' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach

                    @if($user && $user->role === 'admin')
                        <hr>
                        <div class="d-grid gap-2">
                            <a href="{{ route('categories.create') }}" class="btn btn-outline-primary btn-sm"> เพิ่มหมวดหมู่</a>
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-primary btn-sm"> จัดการหมวดหมู่</a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-8 col-lg-6">           
                @if($user)
                    <div class="mb-3 text-center">
                        <a href="{{ route('posts.create') }}" class="btn btn-primary w-100 fw-semibold">
                            📝 เขียนโพสต์ใหม่
                        </a>
                    </div>
                @endif

                @forelse($posts as $post)
                    @php
                        $created = Carbon::parse($post->created_at);
                        $timeDiff = now()->diffInHours($created);
                        $timeDisplay = $timeDiff > 24 ? $created->format('j M Y, H:i') : $created->diffForHumans();
                    @endphp

                    <div class="card mb-4 shadow-sm border-0 post-card">
                        <div class="card-body">

                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $post->user->avatar_url ? asset('storage/' . $post->user->avatar_url) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}" 
                                            class="rounded-circle me-2" width="38" height="38" style="object-fit: cover;">
                                    <div>
                                        <b class="text-dark">{{ $post->user->display_name ?: $post->user->username }}</b><br>
                                        <small class="text-muted">โพสต์เมื่อ {{ $timeDisplay }}</small>
                                    </div>
                                </div>

                                @if($user && ($userRole === 'admin' || $post->user_id === $user->user_id))
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="postMenu-{{ $post->post_id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                            ⋮
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="postMenu-{{ $post->post_id }}">
                                            <li><a class="dropdown-item" href="{{ route('posts.edit', $post->post_id) }}"> แก้ไขโพสต์</a></li>
                                            <li>
                                                <form action="{{ route('posts.destroy', $post->post_id) }}" method="POST" onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบโพสต์นี้?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger"> ลบโพสต์</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                            </div>
                            @if($post->category)
                                <span class="badge bg-dark mb-1 px-3 py-2 fs-6">{{ $post->category->name }}</span>
                            @endif
                            <h4 class="fw-bold text-dark mt-2 fs-3">{{ $post->title }}</h4>
                            <p class="text-muted fs-6">{{ Str::limit($post->content, 2000) }}</p>

                            @if($post->image_url)
                                <img src="{{ asset('storage/' . $post->image_url) }}" alt="Post Image" class="post-image mb-2">
                            @endif

                            <div class="mt-3 border-top pt-3">
                                <button class="btn btn-primary btn-sm mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#comments-{{ $post->post_id }}">
                                    💬 ดูความคิดเห็น ({{ $post->comments->count() }})
                                </button>

                                <div class="collapse" id="comments-{{ $post->post_id }}">
                                    @if($post->comments->count() > 0)
                                        @foreach($post->comments as $comment)
                                            <div class="comment-card mb-2 p-2">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <b>{{ $comment->user->display_name ?: $comment->user->username }}</b>: {{ $comment->content }}
                                                        @if($comment->image_url)
                                                            <div class="mt-2">
                                                                <img src="{{ asset('storage/' . $comment->image_url) }}" class="comment-img" alt="comment image">
                                                            </div>
                                                        @endif
                                                        <small class="text-muted d-block mt-1">{{ $comment->created_at->diffForHumans() }}</small>
                                                    </div>

                                                    @if($user && ($userRole === 'admin' || $comment->user_id === $user->user_id))
                                                        <div class="d-flex gap-1 ms-2">
                                                            <button type="button" class="btn btn-comment-edit" onclick="document.getElementById('edit-form-{{ $comment->comment_id }}').classList.toggle('d-none')">แก้ไข</button>
                                                            <form action="{{ route('comments.destroy', $comment->comment_id) }}" method="POST" onsubmit="return confirm('คุณแน่ใจว่าต้องการลบคอมเมนต์นี้?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-comment-delete">ลบ</button>
                                                            </form>
                                                        </div>
                                                    @endif
                                                </div>

                                                <form id="edit-form-{{ $comment->comment_id }}" action="{{ route('comments.update', $comment->comment_id) }}" method="POST" enctype="multipart/form-data" class="mt-2 d-none">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="content" class="form-control mb-2" value="{{ $comment->content }}" required>
                                                    <input type="file" name="image_url" class="form-control mb-2" accept="image/*">
                                                    <button class="btn btn-comment-save" type="submit">💾 บันทึก</button>
                                                </form>
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="text-muted text-center mb-0">ยังไม่มีความคิดเห็น</p>
                                    @endif

                                    @if($user)
                                        <form action="{{ route('comments.store', ['post' => $post->post_id]) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                                            @csrf
                                            <input type="text" name="content" class="form-control mb-2" placeholder="พิมพ์คอมเมนต์..." required>
                                            <input type="file" name="image" class="form-control mb-2" accept="image/*">
                                            <button class="btn btn-primary btn-sm" type="submit">ส่ง</button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">ยังไม่มีโพสต์ในหมวดหมู่นี้</p>
                @endforelse
            </div>
        </div>
    </div>

    @if($user)
        <a href="{{ route('posts.create') }}" class="floating-btn" title="เขียนโพสต์ใหม่">📝</a>
    @endif

    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar {background: linear-gradient(90deg, #4facfe 0%, #7deff5ff 100%);box-shadow: 0 3px 8px rgba(0,0,0,0.1);}
        .navbar .navbar-brand { color: white !important; font-size: 1.5rem; }
        .navbar .dropdown-menu { border-radius: 12px; padding: 0.5rem 0; }
        .sidebar .p-3 { background-color: #fff; border-radius: 16px; }
        .category-link { transition: all 0.3s ease-in-out; border-radius: 12px; padding: 0.6rem 1rem; }
        .category-link:hover { background: linear-gradient(90deg, #4facfe, #00f2fe); color: white !important; transform: translateX(5px); }
        .sidebar { position: sticky; top: 90px; align-self: flex-start; }
        .post-card { border-radius: 16px; transition: all 0.3s ease-in-out; box-shadow: 0 2px 8px rgba(0,0,0,0.1); background-color: #fff; }
        .post-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.2); transform: translateY(-2px); }
        .post-image { border-radius: 14px; max-height: 400px; object-fit: cover; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
        .bg-primary { background: linear-gradient(90deg, #4facfe, #00f2fe); border: none; transition: all 0.2s ease-in-out; }
        .btn-primary { background: linear-gradient(90deg, #4facfe, #00f2fe); border: none; transition: all 0.2s ease-in-out; }
        .btn-primary:hover { background: linear-gradient(90deg, #00f2fe, #4facfe); transform: scale(1.05); }
        .btn-outline-primary { border: 2px solid #00f2fe; color: #4facfe; font-weight: 600; }
        .btn-outline-primary:hover { background: linear-gradient(to right, #4facfe, #00f2fe); color: white; transform: scale(1.05); }
        .floating-btn { position: fixed; bottom: 35px; right: 35px; background: linear-gradient(to right, #4facfe, #00f2fe); color: #fff; width: 70px; height: 70px; font-size: 2rem; border-radius: 50%; box-shadow: 0 6px 20px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; transition: all 0.3s ease-in-out; }
        .floating-btn:hover { transform: scale(1.1) rotate(5deg); }
        .btn-login { background-color: #ffffff; border: 2px solid #4facfe; color: #000000ff; font-weight: 600; border-radius: 10px; padding: 0.5rem 1.2rem; transition: all 0.2s ease-in-out; }
        .btn-login:hover { background-color: #4facfe; color: #ffffff; transform: scale(1.05); }
        .comment-card { background-color: #f9f9f9; border-radius: 12px; padding: 10px; border: 1px solid #e0e0e0; }
        .comment-img { max-width: 120px; border-radius: 10px; object-fit: cover; }
        .btn-comment-edit, .btn-comment-delete, .btn-comment-save { background-color: transparent; font-size: 0.8rem; padding: 2px 6px; border-radius: 6px; transition: all 0.2s; }
        .btn-comment-edit { color: #0d6efd; border: 1px solid #0d6efd; }
        .btn-comment-edit:hover { background-color: #0d6efd; color: #fff; }
        .btn-comment-delete { color: #dc3545; border: 1px solid #dc3545; }
        .btn-comment-delete:hover { background-color: #dc3545; color: #fff; }
        .btn-comment-save { color: #198754; border: 1px solid #198754; }
        .btn-comment-save:hover { background-color: #198754; color: #fff; }
        .btn-post-edit, .btn-post-delete { display: none; }
        form input[type="text"], form input[type="file"] { border-radius: 12px; }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
@endsection
