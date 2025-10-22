@extends('feed.app')

@section('content')

<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<div class="container mt-5 pt-3" style="min-height: 100vh; background-color: #f4f6f8;">
    <div class="card shadow-lg border-0 post-form-card" style="max-width: 800px; margin: 30px auto;">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold mb-5 text-center text-primary">✏️ แก้ไขโพสต์</h3>

            {{-- แสดง error ถ้ามี --}}
            @if ($errors->any())
                <div class="alert alert-danger rounded-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            
            <form action="{{ route('posts.update', $post->post_id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Title --}}
                <div class="mb-4">
                    <label for="title" class="form-label fw-semibold">หัวข้อ <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title"
                            class="form-control form-control-lg rounded-pill @error('title') is-invalid @enderror"
                            value="{{ old('title', $post->title) }}" placeholder="หัวข้อที่น่าสนใจ...">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Content --}}
                <div class="mb-4">
                    <label for="content" class="form-label fw-semibold">เนื้อหา <span class="text-danger">*</span></label>
                    <textarea name="content" id="content" rows="6"
                              class="form-control rounded-4 @error('content') is-invalid @enderror"
                              placeholder="รายละเอียดเนื้อหาโพสต์...">{{ old('content', $post->content) }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                
                <div class="mb-4">
                    <label for="category_id" class="form-label fw-semibold">หมวดหมู่ <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id"
                            class="form-select form-select-lg rounded-pill @error('category_id') is-invalid @enderror">
                        <option value="">-- เลือกหมวดหมู่ --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}" 
                                {{ old('category_id', $post->category_id) == $cat->category_id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                
                <div class="mb-5 border p-3 rounded-4 bg-light">
                    <label for="image" class="form-label fw-semibold">เลือกรูปภาพใหม่ (ไม่บังคับ)</label>
                    <input type="file" name="image" id="image"
                            class="form-control rounded-pill @error('image') is-invalid @enderror"
                            accept="image/*">
                    
                    @if($post->image_url)
                        <div class="mt-3">
                            <p class="mb-2 fw-medium">📸 รูปปัจจุบัน:</p>
                            <img src="{{ asset('storage/' . $post->image_url) }}" 
                                 alt="Post Image" 
                                 class="img-fluid rounded-3 current-post-image" 
                                 style="max-width: 300px;">
                            <small class="d-block text-muted mt-2">อัปโหลดไฟล์ใหม่จะแทนที่รูปภาพปัจจุบัน</small>
                        </div>
                    @else
                        <small class="d-block text-muted mt-1">ยังไม่มีรูปภาพสำหรับโพสต์นี้</small>
                    @endif
                    
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('feed') }}" class="btn btn-outline-secondary px-4 rounded-pill fw-semibold">
                         ยกเลิก
                    </a>
                    <button type="submit" class="btn btn-update-post px-5 rounded-pill fw-semibold">
                         บันทึกการแก้ไข
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .post-form-card {
        border-radius: 20px;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        background-color: #fff;
    }  
    .text-primary {
        color: #4facfe !important;
    }  
    .form-control, .form-select {
        border-radius: 50rem !important;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    textarea.form-control {
        border-radius: 1rem !important;
    }
    .form-control:focus, .form-select:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 0.25rem rgba(79, 172, 254, 0.25);
    } 
    .current-post-image {
        border: 1px solid #ccc;
    }
    .btn-update-post { 
        background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%); 
        border: none;
        color: white;
        transition: all 0.3s ease-in-out; 
    }
    .btn-update-post:hover {
        background: linear-gradient(90deg, #00f2fe 0%, #4facfe 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(79, 172, 254, 0.4);
        color: white;
    }
    .btn-outline-secondary {
        border-radius: 50rem !important;
        font-weight: 600;
        transition: all 0.3s ease-in-out;
    }
</style>

@endsection