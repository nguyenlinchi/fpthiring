@extends('layout.header')

@section('title', 'Tin tức - FPT Jobs')

<!-- CSS riêng cho trang news -->
<link rel="stylesheet" href="{{ asset('css/news.css') }}">

@section('content')

<!-- Banner -->
<section class="news-banner">
    <div class="overlay">
        <h2>Tin tức</h2>
        <p>Nhận tin tức mới nhất, cập nhật và chia sẻ hữu ích.</p>
    </div>
</section>
 <section class="news-section">
        <div class="container">
            <div class="news-list">
                <div class="news-card">
                    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1756480867/25_e9ks9k.png" alt="Gold Stevie Award">
                    <div class="news-content">
                        <h3>FPT được vinh danh Giải Vàng Stevie Award cho Nhà tuyển dụng xuất sắc 2025</h3>
                        <p class="meta">Tin tức nổi bật • Thứ Ba, 19/08/2025</p>
                    </div>
                </div>

                <div class="news-card">
                    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1756479575/15_bjdzux.jpg" alt="Bí mật tuyển dụng">
                    <div class="news-content">
                        <h3>Bí mật nào khiến FPT trở thành “nhà tuyển dụng quốc dân” mà ai cũng muốn...</h3>
                        <p class="meta">Tin tức nổi bật • Chủ Nhật, 06/07/2025</p>
                    </div>
                </div>

                <div class="news-card">
                    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1756479575/16_egji28.jpg" alt="Livestream VTV">
                    <div class="news-content">
                        <h3>Nhà Cáo lên sóng VTV: Khi Livestream không chỉ còn dành cho bán hàng</h3>
                        <p class="meta">Tin tức nổi bật • Thứ Tư, 16/04/2025</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Danh sách tin tức & sự kiện -->
<div class="container my-5">
    <div class="row">
        <!-- Cột trái: Tin tức -->
        <div class="col-lg-8 col-md-12 news-left">
            <h2 class="section-title mb-4">Tin tức mới nhất</h2>

            <div class="row">
                @foreach($news as $item)
                    <div class="col-md-6 col-lg-6 mb-4">
                        <div class="card h-100 news-card shadow-sm">
                            <img src="{{ asset($item->image_url ?? 'images/default.jpg') }}" 
                                 alt="{{ $item->title }}" class="card-img-top rounded">
                            <div class="card-body">
                                <h5 class="card-title">{{ $item->title }}</h5>
                                <p class="card-text">{{ \Illuminate\Support\Str::limit($item->content, 150) }}</p>
                            </div>
                            <div class="card-footer text-muted small">
                                {{ \Carbon\Carbon::parse($item->created_at)->locale('vi')->translatedFormat('l, d/m/Y') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

           @if($news->lastPage() > 1)
            <div class="mt-4">
                <div class="d-flex justify-content-start">
                    {{ $news->onEachSide(2)->links('pagination::bootstrap-5') }}
                </div>
            </div>
            @endif


        </div>

        <!-- Cột phải: Sự kiện nổi bật -->
        <div class="col-lg-4 col-md-12 news-right">
            <h3 class="section-title">Sự kiện nổi bật</h3>
            <ul class="event-list list-unstyled">
                <li class="d-flex mb-3">
                    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1756912546/36_mw1atm.jpg" alt="Sự kiện 1" class="me-3" style="width:80px;height:80px;object-fit:cover;">
                    <div>
                        <p>[MIỀN BẮC] FPT TUYỂN DỤNG NHÂN VIÊN KỸ THUẬT – 2025</p>
                        <span>Thứ Ba, 04/03/2025</span>
                    </div>
                </li>
                <li class="d-flex mb-3">
                    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1756912596/37_kkgdjd.jpg" alt="Sự kiện 2" class="me-3" style="width:80px;height:80px;object-fit:cover;">
                    <div>
                        <p>[MIỀN NAM] PHƯƠNG NAM TUYỂN DỤNG...</p>
                        <span>Thứ Tư, 12/03/2025</span>
                    </div>
                </li>
                <li class="d-flex mb-3">
                    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1756478277/6_zr5iek.jpg" alt="Sự kiện 3" class="me-3" style="width:80px;height:80px;object-fit:cover;">
                    <div>
                        <p>FPT TUYỂN DỤNG 500 VỊ TRÍ TRÊN TOÀN QUỐC</p>
                        <span>Thứ Bảy, 22/03/2025</span>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>

<button id="scrollTopBtn">
  <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="white" viewBox="0 0 24 24">
    <path d="M12 8l6 6H6z"/>
  </svg>
</button>


<style>
  #scrollTopBtn {
    position: fixed;
    bottom: 40px; 
    right: 28px;
    background: #f88705ff;
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    font-size: 20px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    z-index: 9997;
    display: none; /* ẩn mặc định */
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
  }
  #scrollTopBtn:hover {
    background: #f1d42eff;
    transform: scale(1.05);
  }
</style>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const scrollBtn = document.getElementById("scrollTopBtn");

    // Hiện nút khi cuộn xuống 200px
    window.addEventListener("scroll", () => {
      if (window.scrollY > 200) {
        scrollBtn.style.display = "flex";
      } else {
        scrollBtn.style.display = "none";
      }
    });

    // Sự kiện click -> cuộn lên đầu
    scrollBtn.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  });
</script>
@include('layout.footer')
@endsection
