@extends('feed.app')

@section('content')

{{-- ต้องมี Style เพื่อให้ UI ดูสวยงามตามธีม --}}
<head>
    {{-- หากมีไฟล์ style.css ภายนอกควรเรียกใช้ --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<div class="container mt-5 pt-3" style="min-height: 100vh;">
    <div class="card shadow-lg border-0 profile-card" style="max-width: 650px; margin: 30px auto;">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold mb-4 text-center text-primary"> แก้ไขข้อมูลส่วนตัว</h3>

            {{-- ฟอร์มอัปเดต --}}
            <form action="{{ route('users.update', $user->user_id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- รูปโปรไฟล์ --}}
                <div class="text-center mb-4 pb-2 border-bottom">
                    <img 
                        src="{{ $user->avatar_url ? asset('storage/' . $user->avatar_url) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}" 
                        alt="Avatar"
                        class="rounded-circle shadow-lg avatar-preview"
                        width="140" height="140"
                        style="object-fit: cover; border: 4px solid #fff;">
                    
                    <div class="mt-4">
                        <label for="avatar_upload" class="form-label fw-semibold text-dark">เปลี่ยนรูปโปรไฟล์</label>
                        <input type="file" name="avatar" id="avatar_upload" class="form-control form-control-sm mx-auto" style="max-width: 300px;" accept="image/*">
                        <small class="text-muted d-block mt-1">รองรับ JPG, PNG ขนาดไม่เกิน 2MB</small>
                    </div>
                </div>

                {{-- ข้อมูลบัญชี --}}
                <h5 class="fw-bold mb-3 text-secondary">ข้อมูลบัญชีหลัก</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">ชื่อผู้ใช้ (Username) <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control form-control-lg rounded-pill" value="{{ $user->username }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">อีเมล <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control form-control-lg rounded-pill" value="{{ $user->email }}" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-semibold">รหัสผ่านใหม่ (ถ้าไม่เปลี่ยน ให้เว้นว่าง)</label>
                    <input type="password" name="password" class="form-control form-control-lg rounded-pill" placeholder="••••••••">
                    <small class="text-muted">กรอกเฉพาะเมื่อต้องการเปลี่ยนรหัสผ่าน</small>
                </div>

                <hr class="my-4">

                {{-- ข้อมูลโปรไฟล์เพิ่มเติม --}}
                <h5 class="fw-bold mb-3 text-secondary">ข้อมูลโปรไฟล์</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">ชื่อที่แสดง (Display Name)</label>
                        <input type="text" name="display_name" class="form-control rounded-pill" value="{{ $user->display_name }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">เบอร์โทรศัพท์</label>
                        <input type="text" name="phone" class="form-control rounded-pill" value="{{ $user->phone }}">
                    </div>
                </div>
                

                <div class="mb-3">
                    <label class="form-label fw-semibold">แนะนำตัว (Bio)</label>
                    <textarea name="bio" class="form-control rounded-4" rows="3" placeholder="เขียนคำแนะนำสั้นๆ เกี่ยวกับตัวคุณ">{{ $user->bio }}</textarea>
                </div>
                
                {{-- ปุ่มดำเนินการ --}}
                <div class="d-flex justify-content-between mt-5">
                    <a href="{{ route('feed') }}" class="btn btn-outline-secondary px-4 rounded-pill fw-semibold">
                         กลับหน้าหลัก
                    </a>
                    <button type="submit" class="btn btn-save-changes px-5 rounded-pill fw-semibold">
                         บันทึกการเปลี่ยนแปลง
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>

    body { 
        background-color: #f0f2f5; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    }
    .profile-card {
        border-radius: 20px;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 8px 30px rgba(0,0,0,0.1); 
        background-color: #fff;
    }
    .avatar-preview {
        border: 4px solid #fff;
        outline: 4px solid #4facfe;
        transition: transform 0.3s;
    }
    .avatar-preview:hover {
        transform: scale(1.05);
    }
    .form-control {
        border-radius: 12px;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 0.25rem rgba(79, 172, 254, 0.25);
    }
    .rounded-pill {
        border-radius: 50rem !important;
    }
    .rounded-4 {
        border-radius: 1rem !important;
    }
    .btn-save-changes { 
        background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
        border: none;
        color: white;
        transition: all 0.3s ease-in-out; 
    }
    .btn-save-changes:hover {
        background: linear-gradient(90deg, #00f2fe 0%, #4facfe 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 242, 254, 0.4);
        color: white;
    }
    .btn-outline-secondary {
        border-radius: 50rem;
    }
    .text-primary {
        color: #4facfe !important;
    }
    .text-secondary {
        color: #6c757d !important;
    }
</style>

@endsection