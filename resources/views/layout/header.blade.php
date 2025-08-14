<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
</head>
<body>
    <div class="navbar">
        <a href="#" class="logo">
            <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1754274553/FPT_logo_2010.svg_joiycj.png" alt="FPT SOFTWARE" style="height: 50px;">
                <span style="font-size: 20px; font-weight: bold; color: #3b71e4ff;">Hiring</span>
        </a>
        <div class="nav-links">
            <a href="#">Trang chủ</a>
            <a href="#">Việc làm</a>
            <a href="#">Về chúng tôi</a>
            <a href="#">Liên hệ</a>
            <a href="#" class="sign-in">SIGN IN</a>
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
