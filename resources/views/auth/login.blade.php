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
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: url("https://images.unsplash.com/photo-1507525428034-b723cf961d3e") no-repeat center/cover;
    position: relative;
  }

  /* Lớp phủ mờ toàn màn hình */
  body::before {
    content: "";
    position: absolute;
    inset: 0;
    background: inherit;
    filter: blur(5px) brightness(0.6);
    z-index: 0;
  }

  /* Container chính */
  .container-auth {
    position: relative;
    z-index: 1;
    width: 900px;
    height: 500px;
    display: flex;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.5);
    color: #fff;
  }

  /* Bên trái - vùng ảnh rõ */
  .left-auth {
    width: 60%;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 40px;
    overflow: hidden;
  }

  /* Hiển thị vùng ảnh rõ nét phía sau bên trái */
  .left-auth::before {
    content: "";
    position: absolute;
    inset: 0;
    background: url("https://images.unsplash.com/photo-1507525428034-b723cf961d3e") no-repeat center;
    background-size: 190%;
    z-index: 0;
    filter: brightness(0.8);
  }

  /* Nội dung chữ nổi */
  .left-auth h2,
  .left-auth p,
  .left-auth .social-icons {
    position: relative;
    z-index: 1;
  }

  .left-auth h2 {
    font-size: 32px;
    margin-bottom: 15px;
  }

  .left-auth p {
    font-size: 14px;
    color: #ddd;
    line-height: 1.6;
  }

  .social-icons {
    margin-top: 20px;
  }

  .social-icons a {
    margin-right: 12px;
    color: #fff;
    font-size: 20px;
    transition: 0.3s;
  }

  .social-icons a:hover {
    color: #e50914;
  }

 /* Bên phải - form đăng nhập */
.right-auth {
        width: 40%;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        background: transparent; /* bỏ mờ mờ */
        color: #fff;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.6); /* chữ sáng rõ */
}


  .right-auth h2 {
    font-weight: 500;
    font-size: 26px;
    margin-bottom: 25px;
  }

  .input-group {
    margin-bottom: 20px;
  }

  .input-group label {
    display: block;
    font-size: 14px;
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

  .input-group input::placeholder {
    color: #bbb;
  }

  .terms {
    font-size: 13px;
    margin: 15px 0;
  }

  .terms input {
    margin-right: 6px;
  }

  .btn-auth {
    background: #e50914;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 4px;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
  }

  .btn-auth:hover {
    background: #b20710;
  }

  .login-link {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
  }

  .login-link a {
    color: #fff;
    text-decoration: underline;
  }

  /* Cảnh báo lỗi */
  .alert {
    background: rgba(255, 0, 0, 0.4);
    padding: 8px;
    border-radius: 6px;
    margin-bottom: 15px;
    text-align: center;
  }

  .alert-success {
    background: rgba(0, 255, 0, 0.3);
  }

  @media (max-width: 768px) {
    .container-auth {
      flex-direction: column;
      width: 95%;
      height: auto;
    }
    .left-auth, .right-auth {
      width: 100%;
    }
  }
</style>

<div class="container-auth">
  <!-- Bên trái -->
  <div class="left-auth">
    <h2>Don’t have an <br>account?</h2>
    <p>Hãy đăng ký để truy cập tất cả tính năng của hệ thống. Quản lý hồ sơ và công việc của bạn dễ dàng. Miễn phí hoàn toàn.</p>
    <div class="social-icons">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-google"></i></a>
      <a href="#"><i class="fab fa-pinterest"></i></a>
    </div>
  </div>

  <!-- Bên phải -->
  <div class="right-auth">
    <h2>Đăng nhập</h2>

    @if($errors->any())
        <div class="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="input-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="VD: email@domain.com" required>
      </div>
      <div class="input-group">
        <label>Mật khẩu</label>
        <input type="password" name="password" placeholder="Nhập mật khẩu" required>
      </div>
      <div class="terms">
        <input type="checkbox" required> Tôi đồng ý với <a href="#" style="color:#ffcccc;">Điều khoản dịch vụ</a>
      </div>
      <button class="btn-auth" type="submit">Đăng nhập</button>
      <div class="login-link">
        Bạn chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký</a>
      </div>

      @if(session('success'))
          <div class="alert alert-success text-center">
              {{ session('success') }}
          </div>
      @endif
    </form>
  </div>
</div>
@endsection
