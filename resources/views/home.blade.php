@extends('layout.header')

@section('title', 'FPT Software Career')

@section('content')
<!-- Banner -->
<div class="banner">
    <div class="banner-overlay"></div>
    <div class="banner-content">
        <h1>Khai phóng sự nghiệp</h1>
        <p>cùng chúng tôi</p>

        <div class="search-box">
            <select>
                <option>Ngành nghề</option>
            </select>
            <select>
                <option>Khu vực</option>
            </select>
            <input type="text" placeholder="Vị trí, chức danh...">
            <button>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                     d="M21 21l-4-4m0 0A7 7 0 1110 3a7 7 0 017 7z"/></svg>
                Tìm kiếm
            </button>
        </div>
    </div>
</div>

<div class="job-section">
<h1 class="job-title">Cơ hội nghề nghiệp</h1>
  <div class="job-list">    
    <div class="job-card">
      <h5>Kỹ thuật viên (Đức Hòa, Cần Giuộc - Long An) <span class="job-icon">⚡</span></h5>
      <small class="text-muted">Toàn thời gian | Long An</small><br>
      <span class="job-deadline">Thời hạn: 31/08/2025</span>
      <span class="divider"></span>
      <div class="job-footer">
        <span class="job-salary">8 - 15 triệu</span>
        <button class="apply-btn">Ứng tuyển</button>
      </div>
    </div>

    <div class="job-card">
      <h5>Nhân viên Kinh doanh dịch vụ Viễn thông (Hà Nội) <span class="job-icon">⚡</span></h5>
      <small class="text-muted">Toàn thời gian | Hà Nội</small><br>
      <span class="job-deadline">Thời hạn: 31/08/2025</span>
            <span class="divider"></span>
      <div class="job-footer">
        <span class="job-salary">8 - 25 triệu</span>
        <button class="apply-btn">Ứng tuyển</button>
      </div>
    </div>

    <div class="job-card">
      <h5>Nhân viên kỹ thuật triển khai và bảo trì mạng <span class="job-icon">⚡</span></h5>
      <small class="text-muted">Toàn thời gian | Hà Nội</small><br>
      <span class="job-deadline">Thời hạn: 31/08/2025</span>
            <span class="divider"></span>
      <div class="job-footer">
        <span class="job-salary">8 - 15 triệu</span>
        <button class="apply-btn">Ứng tuyển</button>
      </div>
    </div>

    <div class="job-card">
      <h5>Kỹ thuật viên Điều hành (Vũng Tàu) <span class="job-icon">⚡</span></h5>
      <small class="text-muted">Toàn thời gian | Vũng Tàu</small><br>
      <span class="job-deadline">Thời hạn: 15/09/2025</span>
            <span class="divider"></span>
      <div class="job-footer">
        <span class="job-salary">Lương thỏa thuận</span>
        <button class="apply-btn">Ứng tuyển</button>
      </div>
    </div>

  </div>
   <div class="job-list">    
    <div class="job-card">
      <h5>Kỹ thuật viên (Đức Hòa, Cần Giuộc - Long An) <span class="job-icon">⚡</span></h5>
      <small class="text-muted">Toàn thời gian | Long An</small><br>
      <span class="job-deadline">Thời hạn: 31/08/2025</span>
      <span class="divider"></span>
      <div class="job-footer">
        <span class="job-salary">8 - 15 triệu</span>
        <button class="apply-btn">Ứng tuyển</button>
      </div>
    </div>

    <div class="job-card">
      <h5>Nhân viên Kinh doanh dịch vụ Viễn thông (Hà Nội) <span class="job-icon">⚡</span></h5>
      <small class="text-muted">Toàn thời gian | Hà Nội</small><br>
      <span class="job-deadline">Thời hạn: 31/08/2025</span>
            <span class="divider"></span>
      <div class="job-footer">
        <span class="job-salary">8 - 25 triệu</span>
        <button class="apply-btn">Ứng tuyển</button>
      </div>
    </div>

    <div class="job-card">
      <h5>Nhân viên kỹ thuật triển khai và bảo trì mạng <span class="job-icon">⚡</span></h5>
      <small class="text-muted">Toàn thời gian | Hà Nội</small><br>
      <span class="job-deadline">Thời hạn: 31/08/2025</span>
            <span class="divider"></span>
      <div class="job-footer">
        <span class="job-salary">8 - 15 triệu</span>
        <button class="apply-btn">Ứng tuyển</button>
      </div>
    </div>

    <div class="job-card">
      <h5>Kỹ thuật viên Điều hành (Vũng Tàu) <span class="job-icon">⚡</span></h5>
      <small class="text-muted">Toàn thời gian | Vũng Tàu</small><br>
      <span class="job-deadline">Thời hạn: 15/09/2025</span>
            <span class="divider"></span>
      <div class="job-footer">
        <span class="job-salary">Lương thỏa thuận</span>
        <button class="apply-btn">Ứng tuyển</button>
      </div>
    </div>

  </div>
</div>
<section class="features-section">
  <h2 class="features-title">Lựa chọn FPT </h2>
  <div class="features-list">
    <!-- Card 1 -->
    <div class="feature-card feature-blue">
      <div class="feature-content">
        <h3>Quyền lợi<br><span>Vượt trội</span></h3>
        <p>Nơi mỗi cá nhân luôn được đầu tư phát triển với các chương trình đào tạo bài bản, lộ trình tiến rõ ràng cùng thu nhập cạnh tranh và chế độ đãi ngộ toàn diện.</p>
      </div>
    </div>
    <!-- Card 2 -->
    <div class="feature-card feature-orange">
      <div class="feature-content">
        <h3>Công nghệ<br><span>Tiên phong</span></h3>
        <p>Gia nhập hệ sinh thái công nghệ hiện đại, nơi bạn được làm việc với giải pháp tiên tiến và cùng kiến tạo nền tảng kết nối không giới hạn.</p>
      </div>
    </div>
    <!-- Card 3 -->
    <div class="feature-card feature-green">
      <div class="feature-content">
        <h3>Làm hết sức<br><span>Chơi hết mình</span></h3>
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
      Là nhà cung cấp dịch vụ Internet, Truyền hình, giải pháp Nhà thông minh và các dịch vụ gia tăng
      trên nền tảng Internet hàng đầu trong khu vực. FPT Telecom tự hào mang đến dịch vụ kết nối cho
      hàng triệu khách hàng cá nhân, hộ gia đình và doanh nghiệp. Tiên phong trở thành Nhà cung cấp
      dịch vụ số có trải nghiệm khách hàng vượt trội, tốt nhất tại Việt Nam.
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
      <h4>Nhân sự</h4>
      <p>Tận tâm, chuyên nghiệp, sẵn sàng mang đến dịch vụ tốt nhất.</p>
    </div>
    <div class="stat-item">
      <h1>15K Tỷ</h1>
      <h4>Doanh thu</h4>
      <p>Khẳng định vị thế và là minh chứng cho sự phát triển bền vững.</p>
    </div>
    <div class="stat-item">
      <h1>63</h1>
      <h4>Tỉnh thành</h4>
      <p>Mạng lưới phủ sóng lớn, mang sản phẩm dịch vụ đến mọi miền đất nước.</p>
    </div>
    <div class="stat-item">
      <h1>Top 1</h1>
      <h4>Employer of Choice</h4>
      <p>Nhà tuyển dụng được yêu thích nhất ngành Viễn thông.</p>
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



<section class="foxer-section">
  <div class="foxer-header">
    <h2>Tự hào là FOXer</h2>
    <p>Luôn tiên phong và sáng tạo cho sứ mệnh kết nối yêu thương!</p>
  </div>

  <div class="swiper foxer-swiper">
    <div class="swiper-wrapper">

      <!-- Card 1 -->
      <div class="swiper-slide">
        <div class="foxer-card blue">
          <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1754574797/13_iuyjhm.png" alt="Nhiệt Huyết">
          <div class="card-content">
            <h3>Nhiệt Huyết</h3>
            <p>Mỗi ngày đi làm đều có chuyện để kể, team thì máu lửa, thẳng thắn, vui hết mình – không mang việc, chỉ mang tình.</p>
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
            <p>Mình làm đúng điều mình tin “luôn sẵn sàng khi khách hàng cần”. Mỗi lần vượt chỉ tiêu, mỗi lời cảm ơn là dấu mốc cho thấy mình đi đúng hướng.</p>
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
            <p>Nơi mình luôn được trao thử thách đúng lúc để vượt giới hạn, phát triển kỹ năng và trưởng thành nhanh hơn mỗi ngày.</p>
            <span class="name">Nguyễn Thu Ngân</span>
            <span class="position">Chuyên viên Phân tích dữ liệu</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



@include('layout.footer')




@endsection
