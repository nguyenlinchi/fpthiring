@extends('layout.header')

@section('content')
<div class="d-flex justify-content-end align-items-center" 
     style="min-height: 100vh; 
            background-image: url('https://res.cloudinary.com/dumvx2lsj/image/upload/v1756574356/resgister_eopqsk.jpg'); 
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat;
            padding-right: 75px;"> {{-- đẩy form cách mép phải --}}
    
    <div class="card border-0 shadow-lg" 
         style="width: 100%; 
                max-width: 500px; 
                border-radius: 15px; 
                background: rgba(255, 255, 255, 0.85); 
                backdrop-filter: blur(10px); 
                -webkit-backdrop-filter: blur(10px);">
        <div class="card-body p-4">
            <h2 class="card-title text-center mb-4">Đăng ký tài khoản</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Tên</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Nhập tên" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Nhập email" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Xác nhận mật khẩu</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Xác nhận mật khẩu" required>
                </div>

                <button type="submit" class="btn w-100" style="background-color: #ff9c08; color: white; border: none;">Đăng ký</button>
            </form>

            <p class="text-center mt-3">
                Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a>
            </p>
        </div>
    </div>
</div>
@endsection
