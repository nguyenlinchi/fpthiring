@extends('layout.header')

@section('content')
<div class="d-flex justify-content-end align-items-center" 
     style="min-height: 095vh; 
            background-image: url('https://res.cloudinary.com/dumvx2lsj/image/upload/v1756573585/login1_t96fxq.jpg'); 
            background-size: cover; 
            background-position: center;
            background-repeat: no-repeat;
            padding-top: 70px; 
            padding-right: 100px;"> 
    <div class="card p-4 shadow-sm" style="width: 100%; max-width: 430px;min-height: 450px; border-radius: 10px; background-color: rgba(245, 165, 62, 0.9);backdrop-filter: blur(10px); /* làm mờ nền phía sau */
            -webkit-backdrop-filter: blur(10px); /* hỗ trợ Safari */
            box-shadow: 0 8px 25px rgba(0,0,0,0.4);"> 
        <h2 class="text-center mb-4">Đăng nhập</h2>

        {{-- Hiển thị lỗi --}}
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="">
            @csrf
            <div class="mb-3">
                <input type="email" name="email" placeholder="Email" required class="form-control">
            </div>
            <div class="mb-3">
                <input type="password" name="password" placeholder="Mật khẩu" required class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
        </form>

        <hr>

        <div class="d-flex flex-column gap-2">
            <a href="" class="btn btn-danger w-100">
                <i class="fab fa-google me-2"></i> Đăng nhập với Google
            </a>
            <a href="" class="btn btn-primary w-100" style="background:#1877f2; border:none;">
                <i class="fab fa-facebook-f me-2"></i> Đăng nhập với Facebook
            </a>
        </div>

        <p class="text-center mt-3">
            Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký</a>
        </p>
    </div>
</div>
@endsection
