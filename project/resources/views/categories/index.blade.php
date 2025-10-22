@extends('feed.app')

@section('content')

<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<div class="container mt-5 pt-3" style="min-height: 100vh; background-color: #f4f6f8;">

    <h2 class="fw-bold text-center mb-4 text-primary">📂 จัดการหมวดหมู่</h2>

    <div class="card shadow-lg border-0 category-index-card" style="margin: 30px auto;">
        <div class="card-body p-4 p-md-5">

            {{-- Alerts --}}
            @if(session('success'))
                <div class="alert alert-success rounded-4 fw-medium">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger rounded-4 fw-medium">{{ session('error') }}</div>
            @endif

            {{-- Header and Add Button --}}
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="fw-bold mb-0 text-secondary">รายการหมวดหมู่ทั้งหมด ({{ $categories->count() }})</h5>
                <a href="{{ route('categories.create') }}" class="btn btn-add-category px-4 rounded-pill fw-semibold">
                     เพิ่มหมวดหมู่ใหม่
                </a>
            </div>

            {{-- Table --}}
            @if($categories->isEmpty())
                <div class="alert alert-info text-center rounded-4 fw-medium mt-4">
                    <p class="mb-0">ยังไม่มีหมวดหมู่ในระบบ</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped category-table">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">ID</th>
                                <th>ชื่อหมวดหมู่</th>
                                <th class="text-center" width="200">การจัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td class="text-center">{{ $category->category_id }}</td>
                                    <td class="fw-medium">{{ $category->name }}</td>
                                    <td class="text-center">
                                        {{-- Edit Button --}}
                                        <a href="{{ route('categories.edit', $category->category_id) }}" 
                                           class="btn btn-edit-action btn-sm me-2 rounded-pill">
                                            ✏️ แก้ไข
                                        </a>

                                        {{-- Delete Form --}}
                                        <form action="{{ route('categories.destroy', $category->category_id) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('ยืนยันการลบหมวดหมู่ {{ $category->name }} หรือไม่? (ควรใช้ Modal แทน confirm ในแอปจริง)');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete-action btn-sm rounded-pill">
                                                🗑 ลบ
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Back Button --}}
            <div class="text-center mt-5">
                <a href="{{ route('feed') }}" class="btn btn-outline-secondary px-5 rounded-pill fw-semibold">
                     กลับหน้า Feed
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .category-index-card {
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        background-color: #fff;
    }
    .text-primary {
        color: #4facfe !important;
    }
    .category-table {
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .category-table thead th {
        background-color: #e9ecef;
        color: #333;
        font-weight: bold;
        border-bottom: 2px solid #dee2e6;
    }
    .category-table tbody tr:last-child td {
        border-bottom: none;
    }
    .category-table td, .category-table th {
        padding: 1rem;
        vertical-align: middle;
        border: none;
    }
    .btn-add-category { 
        background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
        border: none;
        color: white;
        transition: all 0.3s ease-in-out; 
    }
    .btn-add-category:hover {
        background: linear-gradient(90deg, #00f2fe 0%, #4facfe 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 242, 254, 0.4);
        color: white;
    }
    .btn-edit-action {
        background: linear-gradient(90deg, #ffc107 0%, #ff9800 100%);
        border: none;
        color: white;
    }
    .btn-edit-action:hover {
        background: linear-gradient(90deg, #ff9800 0%, #ffc107 100%);
        color: white;
    }
    .btn-delete-action {
        background: linear-gradient(90deg, #dc3545 0%, #c82333 100%);
        border: none;
        color: white;
    }
    .btn-delete-action:hover {
        background: linear-gradient(90deg, #c82333 0%, #dc3545 100%);
        color: white;
    }
    .btn-outline-secondary {
        border-radius: 50rem !important;
        font-weight: 600;
    }
</style>

@endsection