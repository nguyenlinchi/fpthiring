@extends('layout.header')

@section('title', 'FPT Software Career')

@section('content')
<div class="banner">
    <video autoplay muted loop playsinline class="banner-video">
      <source src="https://res.cloudinary.com/dumvx2lsj/video/upload/v1755831998/video1_zvxgkw.mp4" type="video/mp4">
      Trình duyệt của bạn không hỗ trợ video.
    </video>

    <div class="banner-overlay"></div>

    <div class="banner-content">
      <h1>Khai phóng sự nghiệp</h1>
      <p>cùng chúng tôi</p>

      <form action="{{ route('home') }}" method="GET" class="search-box d-flex flex-wrap gap-2">
        
        <select name="job_category_id">
          <option value="">Ngành nghề</option>
          @foreach($industries as $id => $name)
              <option value="{{ $id }}" {{ request('job_category_id') == $id ? 'selected' : '' }}>
                  {{ $name }}
              </option>
          @endforeach
        </select>

        <select name="location">
          <option value="">Khu vực</option>
          @foreach($locations as $location)
              <option value="{{ $location }}" {{ request('location') == $location ? 'selected' : '' }}>
                  {{ $location }}
              </option>
          @endforeach
        </select>

        <input type="text" name="title" placeholder="Vị trí, chức danh..." value="{{ request('title') }}">

        <button type="submit">
          🔍 Tìm kiếm
        </button>

        <a href="{{ route('home') }}" class="btn-reset">Xóa</a>
      </form>
    </div>
</div>
<div class="job-section">
    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755698189/fpt-right-element1_bn4dxg.png" 
         alt="Left Decor" class="decor-left d-none d-lg-block">
    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755698197/2_os2iu6.png" 
         alt="Right Decor" class="decor-right d-none d-lg-block">

    <h1 class="job-title">Cơ hội nghề nghiệp</h1>

    <div class="job-list">
        @forelse($jobs as $job)
            <div class="job-card mb-3 p-3 border rounded shadow-sm">
                <h5>
                    <a href="{{ route('jobs.show', $job->id) }}" class="text-decoration-none">{{ $job->title }}</a>
                    <span class="job-icon">⚡</span>
                </h5>

                <small class="text-muted">Thời vụ | {{ $job->location }}</small><br>

                @if($job->deadline)
                    <span class="job-deadline">
                        Thời hạn: {{ \Carbon\Carbon::parse($job->deadline)->format('d/m/Y') }}
                    </span>
                @endif

                <span class="divider"></span>

                <div class="job-footer d-flex justify-content-between align-items-center">
                    <span class="job-salary">
                        @if($job->salary)
                            {{ number_format($job->salary, 3, ',', '.') }} VND
                        @else
                            Lương thỏa thuận
                        @endif
                    </span>

                    @auth
                        <a href="{{ route('profile.apply', $job->id) }}" class="apply-btn">Ứng tuyển</a>
                    @else
                        <a href="{{ route('login') }}" class="apply-btn">Đăng nhập</a>
                    @endauth
                </div>
            </div>
        @empty
            <p class="text-muted">Chưa có công việc nào.</p>
        @endforelse
    </div>
</div>


<section class="features-section">
  <h2 class="features-title">Lựa chọn FPT </h2>
  <div class="features-list">
    <!-- Card 1 -->
    <div class="feature-card feature-blue">
      <div class="feature-content">
        <h3>Quyền lợi<br><span class="highlight">Vượt trội</span></h3>
        <p>Nơi mỗi cá nhân luôn được đầu tư phát triển với các chương trình đào tạo bài bản, lộ trình tiến rõ ràng cùng thu nhập cạnh tranh và chế độ đãi ngộ toàn diện.</p>
      </div>
    </div>
    <!-- Card 2 -->
    <div class="feature-card feature-orange">
      <div class="feature-content">
        <h3>Công nghệ<br><span class="highlight1">Tiên phong</span></h3>
        <p>Gia nhập hệ sinh thái công nghệ hiện đại, nơi bạn được làm việc với giải pháp tiên tiến và cùng kiến tạo nền tảng kết nối không giới hạn.</p>
      </div>
    </div>
    <!-- Card 3 -->
    <div class="feature-card feature-green">
      <div class="feature-content">
        <h3>Làm hết sức<br><span class="highlight2">Chơi hết mình</span></h3>
        <p>Hòa mình vào môi trường trẻ trung, sáng tạo – nơi bạn phát huy giá trị cá nhân và kết nối đồng đội qua những hoạt động văn hóa đầy màu sắc và niềm vui.</p>
      </div>
    </div>
  </div>
</section>

<div class="hero-section">
  <div class="hero-image">
    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1754574012/cover_fwpo3i.png" alt="FPT Telecom Hero" />

   <img class="corner-image" src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1754574797/13_iuyjhm.png" alt="Overlay Image">

  </div>
  <div class="hero-content">
    <h2>
      FPT Hiring<br>
      <span class="highlight">Hành trình kết nối & Kiến tạo</span> tương lai
    </h2>
    <p>
      Tại FPT, mỗi cơ hội nghề nghiệp là một hành trình để bạn phát triển bản thân,
       kết nối cùng đồng đội và tạo ra những giá trị công nghệ tiên phong.Đó là hành trình để bạn được thử thách, học hỏi và 
       phát triển bản thân trong môi trường năng động, sáng tạo và tràn đầy nhiệt huyết.
      Gia nhập chúng tôi, bạn sẽ không chỉ xây dựng sự nghiệp mà còn cùng FPT kiến tạo một tương lai bền vững và đột phá.
    </p>
    <div class="hero-buttons">
      <a href="#" class="btn">Về chúng tôi</a>
      <a href="#" class="btn-secondary">Life at FTEL</a>
    </div>
  </div>
</div>


<section class="stats-section">
  <div class="stats-container">
    <div class="stat-item">
      <h1>10K</h1>
      <h4>Vị trí</h4>
      <p>Tận tâm, chuyên nghiệp, sẵn sàng mang đến công việc tốt nhất.</p>
    </div>
    <div class="stat-item">
      <h1>15K Tỷ</h1>
      <h4>Doanh thu</h4>
      <p>Khẳng định vị thế và là minh chứng cho sự phát triển bền vững.</p>
    </div>
    <div class="stat-item">
      <h1>63</h1>
      <h4>Tỉnh thành</h4>
      <p>Mạng lưới phủ sóng lớn, mang công việc đến mọi người trên khắp các tình thành.</p>
    </div>
    <div class="stat-item">
      <h1>Top 2</h1>
      <h4>Employer of Choice</h4>
      <p>Nhà tuyển dụng được yêu thích nhất ngành Tuyển dụng.</p>
    </div>
  </div>
</section>

<section class="process-section">
  <div class="process-header">
    <h2> Quy trình Tuyển dụng</h2>
    <p>Quy trình với 3 bước đơn giản, minh bạch và hoàn toàn không mất phí cho ứng viên.</p>
  </div>
  <div class="process-steps">
    <div class="process-step">
      <div class="circle">1</div>
      <h3>Sàng lọc hồ sơ</h3>
      <p>Hồ sơ ứng tuyển (CV) của bạn sẽ được xem xét để đánh giá mức độ phù hợp với yêu cầu của vị trí ứng tuyển. Ứng viên đáp ứng tiêu chí sẽ nhận được lời mời tham gia vòng tiếp theo.</p>
    </div>

    <svg class="step-connector" viewBox="0 0 200 100" preserveAspectRatio="none">
      <path d="M0,0 C50,30 150,30 200,0" stroke="#ccc" stroke-width="2" stroke-dasharray="6,6" fill="none" />
    </svg>

    <div class="process-step">
      <div class="circle">2</div>
      <h3>Phỏng vấn</h3>
      <p>Bạn sẽ được trao đổi trực tiếp với Trưởng đơn vị về kỹ năng, kinh nghiệm và mong muốn phát triển. Đối với một số vị trí đặc biệt, sẽ có thêm bài kiểm tra năng lực trước khi phỏng vấn.</p>
    </div>
    <svg class="step-connector" viewBox="0 0 200 100" preserveAspectRatio="none">
      <path d="M0,0 C50,30 150,30 200,0" stroke="#ccc" stroke-width="2" stroke-dasharray="8,8" fill="none" />
    </svg>
    <div class="process-step">
      <div class="circle">3</div>
      <h3>Thông báo kết quả</h3>
      <p>Nếu phù hợp, bạn sẽ nhận được Thư mời nhận việc. Trong trường hợp chưa phù hợp, chúng tôi khuyến khích bạn tiếp tục ứng tuyển những vị trí khác của FPT Telecom.</p>
    </div>
  </div>
</section>



<!-- Foxer Section -->
<section class="foxer-section">
  <div class="foxer-header">
    <h2>Tự hào là FOXer</h2>
    <p>Luôn tiên phong và sáng tạo cho sứ mệnh kết nối yêu thương!</p>
  </div>

  <!-- Swiper Container -->
  <div class="swiper foxer-swiper">
    <div class="swiper-wrapper">
      <!-- Card 1 -->
      <div class="swiper-slide">
        <div class="foxer-card blue">
          <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755834244/%E1%BA%A3nh_1_ej4ts5.png" alt="Nhiệt Huyết">
          <div class="card-content">
            <h3>Nhiệt Huyết</h3>
            <p>Team máu lửa, thẳng thắn, vui hết mình.</p>
            <span class="name">Nguyễn Trần Đăng Khoa</span>
            <span class="position">Chuyên Viên PR</span>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="swiper-slide">
        <div class="foxer-card orange">
          <img src="https://res.cloudinary.com/demo/image/upload/sample.jpg" alt="Tận Tâm">
          <div class="card-content">
            <h3>Tận Tâm</h3>
            <p>Luôn sẵn sàng khi khách hàng cần.</p>
            <span class="name">Đỗ Duy Khánh</span>
            <span class="position">Trưởng nhóm Kinh doanh</span>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="swiper-slide">
        <div class="foxer-card green">
          <img src="https://res.cloudinary.com/demo/image/upload/sample.jpg" alt="Trưởng Thành">
          <div class="card-content">
            <h3>Trưởng Thành</h3>
            <p>Được trao thử thách đúng lúc để vượt giới hạn.</p>
            <span class="name">Nguyễn Thu Ngân</span>
            <span class="position">Chuyên viên Phân tích dữ liệu</span>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="swiper-slide">
        <div class="foxer-card blue">
          <img src="https://res.cloudinary.com/demo/image/upload/sample.jpg" alt="Sáng Tạo">
          <div class="card-content">
            <h3>Sáng Tạo</h3>
            <p>Ý tưởng mới luôn được khuyến khích và áp dụng.</p>
            <span class="name">Trần Văn Anh</span>
            <span class="position">Designer</span>
          </div>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="swiper-slide">
        <div class="foxer-card orange">
          <img src="https://res.cloudinary.com/demo/image/upload/sample.jpg" alt="Chuyên Nghiệp">
          <div class="card-content">
            <h3>Chuyên Nghiệp</h3>
            <p>Làm việc đúng deadline, chất lượng vượt mong đợi.</p>
            <span class="name">Lê Thị Mai</span>
            <span class="position">Marketing</span>
          </div>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="foxer-card orange">
          <img src="https://res.cloudinary.com/demo/image/upload/sample.jpg" alt="Chuyên Nghiệp">
          <div class="card-content">
            <h3>Chuyên Nghiệp</h3>
            <p>Làm việc đúng deadline, chất lượng vượt mong đợi.</p>
            <span class="name">Lê Thị Mai</span>
            <span class="position">Marketing</span>
          </div>
        </div>
      </div>
    </div>

    

    <!-- Pagination (nếu muốn) -->
    <!-- <div class="swiper-pagination"></div> -->
  </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
 const swiper = new Swiper('.foxer-swiper', {
  slidesPerView: 3,
  spaceBetween: 10,
  loop: true,
  autoplay: {
    delay: 2000,
    disableOnInteraction: false,
  },
  breakpoints: {
    0: { slidesPerView: 1, spaceBetween: 10 },
    768: { slidesPerView: 2, spaceBetween: 10 },
    1024: { slidesPerView: 3, spaceBetween: 10 },
  },
  pagination: {
    el: '.swiper-pagination',
    clickable: true,
  },
});

</script>



@include('layout.footer')




@endsection
