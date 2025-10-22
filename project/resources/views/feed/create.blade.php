@extends('feed.app')

@section('content')

<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<div class="container mt-5 pt-3" style="min-height: 100vh; background-color: #f4f6f8;">
    <div class="card shadow-lg border-0 post-form-card" style="max-width: 800px; margin: 30px auto;">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold mb-5 text-center text-primary">📝 สร้างโพสต์ใหม่</h3>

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

            
            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Title --}}
                <div class="mb-4">
                    <label for="title" class="form-label fw-semibold">หัวข้อโพสต์ <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title"
                            class="form-control form-control-lg rounded-pill @error('title') is-invalid @enderror"
                            value="{{ old('title') }}" placeholder="หัวข้อที่น่าสนใจ..." required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Content --}}
                <div class="mb-4">
                    <label for="content" class="form-label fw-semibold">เนื้อหา <span class="text-danger">*</span></label>
                    <textarea name="content" id="content" rows="6"
                              class="form-control rounded-4 @error('content') is-invalid @enderror"
                              placeholder="รายละเอียดเนื้อหาโพสต์..." required>{{ old('content') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                
                <div class="mb-4">
                    <label for="category_id" class="form-label fw-semibold">เลือกหมวดหมู่ <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id"
                            class="form-select form-select-lg rounded-pill @error('category_id') is-invalid @enderror"
                            required>
                        <option value="">-- เลือกหมวดหมู่ --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->category_id }}"
                                {{ old('category_id') == $category->category_id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                
                <div class="mb-5">
                    <label for="image" class="form-label fw-semibold">เลือกรูปภาพประกอบ (ไม่บังคับ)</label>
                    <input type="file" name="image" id="image"
                            class="form-control rounded-pill @error('image') is-invalid @enderror"
                            accept="image/*">
                    <small class="text-muted d-block mt-1">รองรับ JPG, PNG ขนาดไม่เกิน 2MB</small>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('feed') }}" class="btn btn-outline-secondary px-4 rounded-pill fw-semibold">
                         ยกเลิก
                    </a>
                    <button type="submit" class="btn btn-create-post px-5 rounded-pill fw-semibold">
                         บันทึกโพสต์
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
    .btn-create-post { 
        background: linear-gradient(90deg, #4facfe  0%, #00f2fe 100%); /* ใช้สีส้ม/ชมพูเหมือนปุ่ม Floating/Outline ใน Feed */
        border: none;
        color: white;
        transition: all 0.3s ease-in-out; 
    }
    .btn-create-post:hover {
        background: linear-gradient(90deg, #4facfe  0%, #00f2fe 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(255, 126, 95, 0.4);
        color: white;
    }
    .btn-outline-secondary {
        border-radius: 50rem !important;
        font-weight: 600;
        transition: all 0.3s ease-in-out;
    }
</style>

@endsection