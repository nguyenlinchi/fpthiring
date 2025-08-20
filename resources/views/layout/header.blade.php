<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'FPT Hiring')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @if(request()->routeIs('job.index'))
    <link rel="stylesheet" href="{{ asset('css/job.css') }}">
    @endif
    
    @if(request()->routeIs('jobs.show'))
    <link rel="stylesheet" href="{{ asset('css/show.css') }}">
    @endif


    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

</head>
<body>
    <div class="navbar">
        <a href="{{ route('home') }}" class="logo">
            <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1754274553/FPT_logo_2010.svg_joiycj.png" 
                 alt="FPT SOFTWARE" style="height: 50px;">
            <span style="font-size: 20px; font-weight: bold; color: #3b71e4;">Hiring</span>
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                Trang chủ
            </a>
            <a href="{{ route('job.index') }}" class="{{ request()->routeIs('job.index') ? 'active' : '' }}">
                Việc làm
            </a>
            <a href="">Về chúng tôi</a>
            <a href="#">Tin tức&Sự kiện </a>
            @guest
                <!-- Nếu chưa đăng nhập -->
                <a href="{{ route('login') }}" class="sign-in">SIGN IN</a>
            @else
                <!-- Nếu đã đăng nhập -->
            @auth
                <span class="me-1">Xin chào, <strong>{{ Auth::user()->name }}</strong></span>
                <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-danger">Đăng xuất</a>
            @endauth
            @endguest
        </div>
    </div>

    @yield('content')

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
      const swiper = new Swiper('.foxer-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
          delay: 1000,
          disableOnInteraction: false,
        },
        pagination: {
          el: '.swiper-pagination',
          clickable: true,
        },
      });
    </script>
</body>
</html>
