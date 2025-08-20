@extends('layout.header')

@section('content')
<div class="container mt-5" style="max-width: 400px;">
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
@endsection
