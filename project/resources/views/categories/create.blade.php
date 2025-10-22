@extends('feed.app')

@section('content')

<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<div class="container mt-5 pt-3" style="min-height: 100vh; background-color: #f4f6f8;">
    <div class="card shadow-lg border-0 category-form-card" style="max-width: 600px; margin: 30px auto;">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold mb-5 text-center text-primary">➕ เพิ่มหมวดหมู่ใหม่</h3>

            {{-- แสดง error ถ้ามี --}}
            @if($errors->any())
                <div class="alert alert-danger rounded-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label for="name" class="form-label fw-semibold">ชื่อหมวดหมู่ <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name"
                            class="form-control form-control-lg rounded-pill @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="เช่น: ข่าวสาร, ทั่วไป, คำถาม-คำตอบ" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('feed') }}" class="btn btn-outline-secondary px-4 rounded-pill fw-semibold">
                         ย้อนกลับ
                    </a>
                    <button type="submit" class="btn btn-create-category px-5 rounded-pill fw-semibold">
                         บันทึก
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .category-form-card {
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
    .form-control:focus, .form-select:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 0.25rem rgba(79, 172, 254, 0.25);
    }
    .btn-create-category { 
        background: linear-gradient(90deg, #4facfe  0%, #00f2fe 100%); 
        border: none;
        color: white;
        transition: all 0.3s ease-in-out; 
    }
    .btn-create-category:hover {
        background: linear-gradient(90deg, #4facfe  0%, #00f2fe 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.4);
        color: white;
    }
    .btn-outline-secondary {
        border-radius: 50rem !important;
        font-weight: 600;
        transition: all 0.3s ease-in-out;
    }
</style>

@endsection