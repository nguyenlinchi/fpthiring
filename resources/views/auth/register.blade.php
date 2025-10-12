@extends('layout.header')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Segoe UI", sans-serif;
    }

    body {
        height: 100vh;
        background: url("https://i.pinimg.com/1200x/27/08/3b/27083bf968836ffd6080e2e6f557dc51.jpg") no-repeat center/cover;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container-auth {
        width: 900px;
        height: 550px;
        display: flex;
        background: rgba(0,0,0,0.6);
        border-radius: 15px;
        overflow: hidden;
        color: #fff;
        box-shadow: 0 8px 25px rgba(0,0,0,0.5);
    }

    /* Left side */
    .auth-left {
        width: 50%;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        background: transparent; /* bỏ mờ mờ */
        color: #fff;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.6); /* chữ sáng rõ */
    }

    .auth-left h2 {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .auth-left p {
        font-size: 15px;
        line-height: 1.6;
        max-width: 90%;
    }

    /* Right side */
    .auth-right {
        width: 50%;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .auth-right h2 {
        margin-bottom: 30px;
        font-weight: 600;
        text-align: center;
    }

    .input-group {
        margin-bottom: 20px;
    }

    .input-group label {
        font-size: 14px;
        display: block;
        margin-bottom: 5px;
    }

    .input-group input {
        width: 100%;
        padding: 10px;
        border: none;
        border-bottom: 1px solid #ccc;
        background: transparent;
        color: #fff;
        font-size: 14px;
        outline: none;
    }

    .btn-submit {
        background: #ff9c08;
        border: none;
        padding: 12px;
        width: 100%;
        border-radius: 5px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit:hover {
        background: #e68900;
    }

    .login-link {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
    }

    .login-link a {
        color: #ffb84d;
        text-decoration: none;
    }
</style>

<div class="container-auth">
    <!-- Left Side -->
    <div class="auth-left">
        <h2>Welcome <br>To Our Website</h2>
        <p>Khám phá những tiện ích và trải nghiệm tuyệt vời ngay hôm nay.  
        Hãy đăng ký tài khoản để bắt đầu hành trình của bạn cùng chúng tôi!</p>
    </div>

    <!-- Right Side -->
    <div class="auth-right">
        <h2>Đăng ký tài khoản</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="input-group">
                <label for="name">Tên</label>
                <input type="text" id="name" name="name" placeholder="Nhập tên của bạn" required>
            </div>

            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Nhập email" required>
            </div>

            <div class="input-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" placeholder="Nhập mật khẩu" required>
            </div>

            <div class="input-group">
                <label for="password_confirmation">Xác nhận mật khẩu</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Xác nhận mật khẩu" required>
            </div>

            <button type="submit" class="btn-submit">Đăng ký</button>

            <div class="login-link">
                Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a>
            </div>
        </form>
    </div>
</div>
@endsection
