<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card { border-radius: 15px; border: none; }
        .btn-primary { 
            background: linear-gradient(90deg, #4facfe 0%, #7deff5ff 100%);
            border: none;
            border-radius: 25px;
            padding: 10px 0;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        input[type="text"], input[type="password"] {
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card p-4 shadow-lg">
                <h3 class="card-title text-center mb-4 fw-bold text-primary"> เข้าสู่ระบบ</h3>
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 p-2 mb-3">
                        @foreach ($errors->all() as $error)
                            <p class="mb-0 small">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">ชื่อผู้ใช้ (Username)</label>
                        <input type="text" name="username" class="form-control" 
                               value="{{ old('username') }}" 
                               required 
                               autocomplete="username">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">รหัสผ่าน (Password)</label>
                        <input type="password" name="password" class="form-control" 
                               required 
                               autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">เข้าสู่ระบบ</button>
                    <p class="text-center mt-3 small">ยังไม่มีบัญชี? 
                        <a href="{{ route('register.form') }}" class="text-primary fw-semibold" style="text-decoration: none;">สมัครสมาชิก</a>
                    </p>
                </form>
            </div>
        </div>
        
    </div>
</div>
</body>
</html>
