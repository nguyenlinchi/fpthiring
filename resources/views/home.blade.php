@extends('layout.header')

@section('title', 'FPT Software Career')

@section('content')
<div class="banner">
    <video autoplay muted loop playsinline class="banner-video">
      <source src="https://res.cloudinary.com/dumvx2lsj/video/upload/v1755831998/video1_zvxgkw.mp4" type="video/mp4">
      Trình duyệt của bạn không hỗ trợ video.
    </video>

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
            <a href="{{ route('about') }}" class="">  Về chúng tôi</a>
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

        <div class="swiper foxer-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="foxer-card blue">
                        <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1759826180/43_imr9kz.jpg" alt="Nhiệt Huyết">
                        <div class="card-content">
                            <h3>Nhiệt Huyết</h3>
                            <p>Team máu lửa, thẳng thắn, vui hết mình.</p>
                            <span class="name">Nguyễn Trần Đăng Khoa</span>
                            <span class="position">Chuyên Viên PR</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="foxer-card orange">
                        <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1759826180/42_kpx5mw.jpg" alt="Tận Tâm">
                        <div class="card-content">
                            <h3>Tận Tâm</h3>
                            <p>Luôn sẵn sàng khi khách hàng cần.</p>
                            <span class="name">Đặng Thị Khánh Linh</span>
                            <span class="position">Trưởng nhóm Kinh doanh</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="foxer-card green">
                        <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1759826180/44_cjul5v.jpg" alt="Trưởng Thành">
                        <div class="card-content">
                            <h3>Trưởng Thành</h3>
                            <p>Được trao thử thách đúng lúc để vượt giới hạn.</p>
                            <span class="name">Nguyễn Thu Ngân</span>
                            <span class="position">Chuyên viên Phân tích dữ liệu</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="foxer-card blue">
                        <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1759827470/41_dtv9rq.jpg" alt="Nhiệt Huyết">
                        <div class="card-content">
                            <h3>Hết mình</h3>
                            <p>Team máu lửa, thẳng thắn, vui hết mình.</p>
                            <span class="name">Nguyễn Bảo Anh </span>
                            <span class="position">Chuyên Viên PR</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="foxer-card orange">
                        <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1759827591/45_vhszfk.jpg" alt="Tận Tâm">
                        <div class="card-content">
                            <h3>Sáng tạo</h3>
                            <p>Luôn sẵn sàng khi khách hàng cần.</p>
                            <span class="name">Hà Trịnh Duy Bảo</span>
                            <span class="position">Trưởng nhóm Kinh doanh</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const foxerSwiper = new Swiper('.foxer-swiper', {
                slidesPerView: 3,
                spaceBetween: 10,
                loop: true,
                autoplay: {
                    delay: 1000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    0: { slidesPerView: 1, spaceBetween: 10 },
                    768: { slidesPerView: 2, spaceBetween: 10 },
                    1024: { slidesPerView: 3, spaceBetween: 10 },
                },
            });
        });
    </script>


<!-- Chatbot Styles -->
<style>
  #chatbot-container {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 350px;
    max-width: 95%;
    border: 1px solid #ddd;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    display: none;
    flex-direction: column;
    height: 450px;
    z-index: 9999;
  }
  #chatbot-header {
    background: #1a0fecff;
    color: #fff;
    padding: 10px;
    border-radius: 10px 10px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: bold;
  }
  #chatbot-close { 
    cursor: pointer; 
    font-size: 18px; 
    background: none;
    border: none;
    color: white;
  }
  #chat { 
    flex:1; 
    padding:10px; 
    overflow-y:auto; 
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .msg { 
    display: flex; 
    gap: 8px; 
  }
  .user { 
    justify-content: flex-end; 
  }
  .user .bubble { 
    background: #1a0fecff; 
    color: #fff; 
  }
  .bot .bubble { 
    background: #f1f3f5; 
    color: #111; 
  }
  .bubble { 
    padding: 8px 12px; 
    border-radius: 12px; 
    max-width: 75%; 
    word-break: break-word; 
  }
  #controls { 
    display: flex; 
    padding: 8px; 
    border-top: 1px solid #eee; 
    gap: 8px;
  }
  #message { 
    flex: 1; 
    padding: 8px 12px; 
    border-radius: 8px; 
    border: 1px solid #ccc; 
    outline: none;
  }
  #sendBtn { 
    background: #1a0fecff; 
    color: #fff; 
    border: none; 
    padding: 8px 16px; 
    border-radius: 8px; 
    cursor: pointer; 
    white-space: nowrap;
  }
  #chatbot-toggle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #1a0fecff;
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    z-index: 9998;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
  }
  #chatbot-toggle:hover {
    background: #1a0fecff;
    transform: scale(1.05);
  }
</style>

<!-- Chatbot Widget -->
<button id="chatbot-toggle">💬</button>
<div id="chatbot-container">
  <div id="chatbot-header">
    <span>🤖 Chatbot Tuyển Dụng</span>
    <button id="chatbot-close">✖</button>
  </div>
  <div id="chat"></div>
  <div id="controls">
    <input type="text" id="message" placeholder="Nhập tin nhắn của bạn..." autocomplete="off">
    <button id="sendBtn">Gửi</button>
  </div>
</div>

<!-- Chatbot Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const chatbotContainer = document.getElementById('chatbot-container');
  const chatDiv = document.getElementById('chat');
  const input = document.getElementById('message');
  const sendBtn = document.getElementById('sendBtn');
  const toggleBtn = document.getElementById('chatbot-toggle');
  const closeBtn = document.getElementById('chatbot-close');
  
  // Lấy CSRF token - cách mới an toàn hơn
  function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || 
           document.querySelector('input[name="_token"]')?.value || 
           '{{ csrf_token() }}';
  }

  function appendMessage(text, who) {
    const row = document.createElement('div');
    row.className = 'msg ' + who;
    
    const bubble = document.createElement('div');
    bubble.className = 'bubble';
    bubble.textContent = text;
    
    row.appendChild(bubble);
    chatDiv.appendChild(row);
    chatDiv.scrollTop = chatDiv.scrollHeight;
  }

  async function sendMessage() {
    const msg = input.value.trim();
    if (!msg) return;
    
    // Hiển thị tin nhắn của user
    appendMessage(msg, 'user');
    input.value = '';
    
    // Hiển thị trạng thái đang typing
    const typingRow = document.createElement('div');
    typingRow.className = 'msg bot';
    const typingBubble = document.createElement('div');
    typingBubble.className = 'bubble';
    typingBubble.textContent = 'Đang trả lời...';
    typingBubble.id = 'typing-indicator';
    typingRow.appendChild(typingBubble);
    chatDiv.appendChild(typingRow);
    chatDiv.scrollTop = chatDiv.scrollHeight;

    try {
      const csrfToken = getCsrfToken();
      
      // Tạo FormData thay vì JSON để tránh lỗi CSRF
      const formData = new FormData();
      formData.append('message', msg);
      formData.append('_token', csrfToken);

      const response = await fetch('/chat', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
      });

      console.log('Response status:', response.status);

      if (response.status === 419) {
        throw new Error('CSRF token mismatch. Please refresh the page.');
      }

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const data = await response.json();

      // Xóa typing indicator
      const typingIndicator = document.getElementById('typing-indicator');
      if (typingIndicator) {
        typingIndicator.parentElement.remove();
      }

      let reply = data.reply || 
                  data.response || 
                  data.message || 
                  'Xin lỗi, tôi không hiểu câu hỏi đó. Bạn có thể hỏi về thông tin tuyển dụng, vị trí công việc, hoặc quy trình ứng tuyển tại FPT.';

      appendMessage(reply, 'bot');

    } catch (error) {
      console.error('Chatbot error:', error);
      
      // Xóa typing indicator
      const typingIndicator = document.getElementById('typing-indicator');
      if (typingIndicator) {
        typingIndicator.parentElement.remove();
      }
      
      if (error.message.includes('CSRF')) {
        appendMessage('Phiên làm việc đã hết hạn. Vui lòng làm mới trang và thử lại.', 'bot');
      } else {
        appendMessage('Xin lỗi, tôi đang gặp sự cố kỹ thuật. Vui lòng thử lại sau.', 'bot');
      }
    }
  }

  // Event listeners
  input.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      sendMessage();
    }
  });

  sendBtn.addEventListener('click', sendMessage);

  toggleBtn.addEventListener('click', function() {
    chatbotContainer.style.display = 'flex';
    toggleBtn.style.display = 'none';
    input.focus();
    
    if (chatDiv.children.length === 0) {
      setTimeout(() => {
        appendMessage('Xin chào! Tôi là chatbot hỗ trợ tuyển dụng FPT. Tôi có thể giúp gì cho bạn về: thông tin việc làm, vị trí tuyển dụng, hoặc quy trình ứng tuyển?', 'bot');
      }, 500);
    }
  });

  closeBtn.addEventListener('click', function() {
    chatbotContainer.style.display = 'none';
    toggleBtn.style.display = 'flex';
  });
});
</script>

<!-- Scroll To Top Button -->
<button id="scrollTopBtn">
  <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="white" viewBox="0 0 24 24">
    <path d="M12 8l6 6H6z"/>
  </svg>
</button>


<style>
  #scrollTopBtn {
    position: fixed;
    bottom: 90px; /* nằm dưới chatbot (chatbot là 20px + cao 60px + khoảng cách 10px) */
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