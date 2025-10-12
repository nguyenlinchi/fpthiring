@extends('layout.header')

@section('content')
<div class="container mx-auto p-4">

    <div class="banner-img">
        <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755158462/bannerchitiet_mo4rlb.png" alt="Banner" class="w-full">
    </div>

    <div class="title-apply-container">
        <h1 class="job-title">{{ $job->title }}</h1>
            @auth
                <a href="{{ route('profile.apply', $job->id) }}" class="apply-btn">
                    Ứng tuyển
                </a>
            @else
                <a href="{{ route('login') }}" class="apply-btn">
                    Nộp hồ sơ
                </a>
            @endauth
    </div>

    <div class="job-info">
        <div>
            <i class="fa-solid fa-clock"></i> 
            <span style="color:#0d6efd; font-weight:500;">{{ $job->type ?? 'Bán thời gian' }}</span>
        </div>
        <div>
            <i class="fa-solid fa-location-dot"></i> {{ $job->location }}
        </div>
    </div>


    <div class="card-row">
        <!-- Card bên trái -->
        <div class="card-left">
            <h2 class="font-semibold mb-2">Thông tin công việc</h2>
            <p><strong>Đơn vị:</strong> {{ $job->company ?? 'Chưa cập nhật' }}</p>
            <p><strong>Số lượng tuyển:</strong> {{ $job->quantity ?? '1' }}</p>
            <p><strong>Mức lương:</strong> 
                {{ $job->salary ? number_format($job->salary, 0, ',', '.') . ' VND' : 'Lương thỏa thuận' }}
            </p>
            <p><strong>Loại hình:</strong> {{ $job->type ?? 'Bán thời gian' }}</p>
        </div>

        <div class="card-right">
            <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755165269/chitiet_t86jag.png" alt="Icon">
            <div class="location-content">
                <h3 class="font-semibold">Nơi làm việc</h3>
                <p>{{ $job->address ?? $job->location }}</p>
            </div>
        </div>
    </div>

    <div class="card-row">
        <div class="left-content">
            <div class="job-description">
                <h2 style="color: #0d6efd;" class="font-semibold mb-2">MÔ TẢ CÔNG VIỆC</h2>
                {!! nl2br(e($job->description)) !!}
            </div>

            <div class="job-requirements ">
                <h2 style="color: #ffa805ff;" class="font-semibold mb-2">YÊU CẦU</h2>
                {!! nl2br(e($job->experience_required)) !!}
            </div>

            <div class="job-benefits">
                <h2 style="color: #29fd0dff;" class="font-semibold mb-2">QUYỀN LỢI</h2>
                {!! nl2br(e($job->benefits)) !!}
            </div>
        </div>

        <div class="card-right1 location">
            <div>
                <h3 class="font-semibold" style="color: #0d6efd; margin-bottom: 20px;">Giới thiệu về công ty</h3>
                <p>{{ $job->industry ?? 'Chưa có thông tin' }}</p>
            </div>
        </div>
    </div>

    <div class="contact-info border rounded p-4 mt-6 shadow-md max-w-xl">
        <h2 class="font-semibold text-lg mb-4">Thông tin liên hệ:</h2>
        <p><strong>Người phụ trách:</strong> Talent Acquisition – FPT Software Đà Nẵng</p>
        <p><strong>Email:</strong> recruitment_dn@fsoft.com.vn</p>
        <p><strong>SĐT di động:</strong> (0236) 7300 9999</p>
    </div>
</div>

<div class="container">
<div class="container mt-4">
    <h3 style="color: #65fd0dff;">Bình luận ({{ $job->comments->count() }})</h3>

    @forelse($job->comments as $comment)
        <div class="mb-3 p-3 border rounded bg-light shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    {{-- Avatar --}}
                    <img src="{{ $comment->user->avatar ?? 'https://via.placeholder.com/40' }}" 
                         alt="Avatar" class="rounded-circle me-2" width="40" height="40">

                    <div>
                        <strong class="text-primary">{{ $comment->user->name ?? 'Ẩn danh' }}</strong>
                        <br>
                        <small class="text-muted">
                            {{ $comment->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}
                        </small>
                    </div>
                </div>

                {{-- Sao đánh giá --}}
                <div>
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= $comment->satisfaction ? 'text-warning' : 'text-muted' }}">
                            <i class="fas fa-star"></i>
                        </span>
                    @endfor
                </div>
            </div>

            <p class="mt-2">{{ $comment->content }}</p>

            {{-- Like & Reply --}}
            <div class="d-flex gap-3">
                <form action="{{ route('comments.like', $comment->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-primary">
                        👍 Like ({{ $comment->likes->count() }})
                    </button>
                </form>

                <form action="{{ route('comments.reply', $comment->id) }}" method="POST">
                    @csrf
                    <input type="text" name="content" class="form-control form-control-sm" placeholder="Phản hồi..." required>
                    <button class="btn btn-sm btn-outline-success mt-1">Reply</button>
                </form>
            </div>

            {{-- Danh sách reply --}}
            @foreach($comment->replies as $reply)
                <div class="mt-2 ms-4 p-2 border rounded bg-white d-flex align-items-center">
                    <img src="{{ $reply->user->avatar ?? 'https://via.placeholder.com/30' }}" 
                         alt="Avatar" class="rounded-circle me-2" width="30" height="30">
                    <div>
                        <strong class="text-primary">{{ $reply->user->name ?? 'Ẩn danh' }}</strong>
                        <small class="text-muted"> - {{ $reply->created_at->format('d/m/Y H:i') }}</small>
                        <p class="mb-0">{{ $reply->content }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @empty
        <p class="text-muted">Chưa có bình luận nào.</p>
    @endforelse
</div>




    {{-- Form bình luận --}}
    <div class="card p-3 shadow-sm">
        <h5>Viết bình luận của bạn</h5>
        <form action="{{ route('comments.store', $job->id) }}" method="POST"
              onsubmit="return checkLoginBeforeSubmit(event)">
            @csrf
            <div class="mb-3">
                <label for="content" class="form-label">Nội dung</label>
                <textarea name="content" id="content" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Đánh giá:</label>
                <div class="star-rating" style="font-size: 1.5rem; cursor: pointer;">
                    <input type="hidden" name="satisfaction" id="satisfaction" value="0">

                    <span class="star" data-value="1">☆</span>
                    <span class="star" data-value="2">☆</span>
                    <span class="star" data-value="3">☆</span>
                    <span class="star" data-value="4">☆</span>
                    <span class="star" data-value="5">☆</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Gửi bình luận</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const stars = document.querySelectorAll(".star-rating .star");
        const input = document.getElementById("satisfaction");

        stars.forEach(star => {
            star.addEventListener("click", function () {
                let value = this.getAttribute("data-value");
                input.value = value;

                
            // reset hiển thị
            stars.forEach(s => s.classList.remove("selected"));

            // thêm màu vàng cho sao được chọn
            for (let i = 0; i < value; i++) {
                stars[i].classList.add("selected");
            }
            });
        });
    });
</script>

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
