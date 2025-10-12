@extends('layout.header')

@section('title', 'FPT Software Career')

@section('content')

<div class="job-search-section py-5">
    <div class="container search-container">
        <form action="{{ route('job.index') }}" method="GET" class="search-box">
            <div class="search-content">
                <div class="mascot-container">
                    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755142681/job_wrj3pa.png" 
                         alt="Mascot" class="mascot-img">
                </div>
                <div class="search-fields">
                    <div class="search-row">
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
                        <button type="submit">Tìm kiếm</button>
                        <a href="{{ route('job.index') }}" class="btn-reset">Xóa</a>
                    </div>
                    <div class="popular-tags-inside">
                        <span class="fw-bold">Phổ biến:</span>
                        @foreach($industries as $id => $name)
                            <a href="{{ route('job.index', ['job_category_id' => $id]) }}" class="tag">
                                {{ $name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="job-page py-4">
    <div class="container">
        <!-- Header row: Filter title and job list info -->
        <div class="row align-items-center mb-3">
            <!-- Filter title on the left -->
            <div class="col-lg-3 col-md-4">
                <h5 class="filter-title">Bộ lọc nâng cao <span class="reset-filter" onclick="resetFilters()">Đặt lại</span></h5>
            </div>
            <!-- Job list info and sorting on the right -->
            <div class="col-lg-9 col-md-8 d-flex justify-content-between align-items-center">
                <span>Vị trí {{ $jobs->firstItem() ?? 0 }}-{{ $jobs->lastItem() ?? 0 }} của {{ $jobs->total() }} việc làm</span>
                <div class="job-sort">
                    <form action="{{ route('job.index') }}" method="GET" id="sortForm">
                        {{-- Giữ lại các filter đã chọn --}}
                        @if(request('job_category_id'))
                            <input type="hidden" name="job_category_id" value="{{ request('job_category_id') }}">
                        @endif
                        @if(request('location'))
                            <input type="hidden" name="location" value="{{ request('location') }}">
                        @endif
                        @if(request('title'))
                            <input type="hidden" name="title" value="{{ request('title') }}">
                        @endif
                        @if(request('salary_range'))
                            <input type="hidden" name="salary_range" value="{{ request('salary_range') }}">
                        @endif
                        @if(request('positions'))
                            @foreach(request('positions') as $position)
                                <input type="hidden" name="positions[]" value="{{ $position }}">
                            @endforeach
                        @endif
                        <select name="sort" onchange="this.form.submit()">
                            <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="deadline_asc" {{ request('sort') == 'deadline_asc' ? 'selected' : '' }}>Hạn gần nhất</option>
                            <option value="deadline_desc" {{ request('sort') == 'deadline_desc' ? 'selected' : '' }}>Hạn xa nhất</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main content: Filters and job list -->
        <div class="row">
            <!-- Filter section on the left -->
            <div class="col-lg-3 col-md-4 filter-section">
                <form id="filterForm" method="GET" action="{{ route('job.index') }}">
                    <!-- Bộ lọc mức lương -->
                    <div class="filter-group">
                        <h6>Mức lương</h6>
                        <ul>
                            <li>
                                <label>
                                    <input type="radio" name="salary_range" value="" 
                                        {{ empty(request('salary_range')) ? 'checked' : '' }} 
                                        onchange="submitFilterForm()"> 
                                    Tất cả
                                </label>
                            </li>
                            <li>
                                <label>
                                    <input type="radio" name="salary_range" value="0-100000" 
                                        {{ request('salary_range') == '0-100000' ? 'checked' : '' }} 
                                        onchange="submitFilterForm()"> 
                                    0 - 100.000 VNĐ
                                </label>
                            </li>
                            <li>
                                <label>
                                    <input type="radio" name="salary_range" value="100000-200000" 
                                        {{ request('salary_range') == '100000-200000' ? 'checked' : '' }} 
                                        onchange="submitFilterForm()"> 
                                    100.000 - 200.000 VNĐ
                                </label>
                            </li>
                            <li>
                                <label>
                                    <input type="radio" name="salary_range" value="200000-300000" 
                                        {{ request('salary_range') == '200000-300000' ? 'checked' : '' }} 
                                        onchange="submitFilterForm()"> 
                                    200.000 - 300.000 VNĐ
                                </label>
                            </li>
                            <li>
                                <label>
                                    <input type="radio" name="salary_range" value="300000+" 
                                        {{ request('salary_range') == '300000+' ? 'checked' : '' }} 
                                        onchange="submitFilterForm()"> 
                                    300.000 VNĐ trở lên
                                </label>
                            </li>
                        </ul>
                    </div>

                    <!-- Bộ lọc vị trí -->
                    <div class="filter-group">
                        <h6>Vị trí</h6>
                        <ul>
                            <li>
                                <label>
                                    <input type="checkbox" name="positions[]" value="Phục vụ" 
                                        {{ in_array('Phục vụ', request('positions', [])) ? 'checked' : '' }} 
                                        onchange="submitFilterForm()"> 
                                    Phục vụ
                                </label>
                            </li>
                            <li>
                                <label>
                                    <input type="checkbox" name="positions[]" value="Phụ bếp" 
                                        {{ in_array('Phụ bếp', request('positions', [])) ? 'checked' : '' }} 
                                        onchange="submitFilterForm()"> 
                                    Phụ bếp
                                </label>
                            </li>
                            <li>
                                <label>
                                    <input type="checkbox" name="positions[]" value="Rửa chén" 
                                        {{ in_array('Rửa chén', request('positions', [])) ? 'checked' : '' }} 
                                        onchange="submitFilterForm()"> 
                                    Rửa chén
                                </label>
                            </li>
                            <li>
                                <label>
                                    <input type="checkbox" name="positions[]" value="Dọn dẹp" 
                                        {{ in_array('Dọn dẹp', request('positions', [])) ? 'checked' : '' }} 
                                        onchange="submitFilterForm()"> 
                                    Dọn dẹp
                                </label>
                            </li>
                            <li>
                                <label>
                                    <input type="checkbox" name="positions[]" value="Thu ngân" 
                                        {{ in_array('Thu ngân', request('positions', [])) ? 'checked' : '' }} 
                                        onchange="submitFilterForm()"> 
                                    Thu ngân
                                </label>
                            </li>
                        </ul>
                    </div>

                    <!-- Giữ lại các filter khác -->
                    @if(request('job_category_id'))
                        <input type="hidden" name="job_category_id" value="{{ request('job_category_id') }}">
                    @endif
                    @if(request('location'))
                        <input type="hidden" name="location" value="{{ request('location') }}">
                    @endif
                    @if(request('title'))
                        <input type="hidden" name="title" value="{{ request('title') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                </form>
            </div>

            <!-- Job list on the right -->
            <div class="col-lg-9 col-md-8 job-list">
                <!-- Hiển thị kết quả lọc -->
                @if(request()->anyFilled(['salary_range', 'positions']))
                <div class="alert alert-info mb-3">
                    <strong>Bộ lọc đang áp dụng:</strong>
                    @if(request('salary_range'))
                        @php
                            $salaryLabels = [
                                '0-100000' => '0 - 100.000 VNĐ',
                                '100000-200000' => '100.000 - 200.000 VNĐ', 
                                '200000-300000' => '200.000 - 300.000 VNĐ',
                                '300000+' => '300.000 VNĐ trở lên'
                            ];
                        @endphp
                        <span class="badge badge-primary">Mức lương: {{ $salaryLabels[request('salary_range')] ?? request('salary_range') }}</span>
                    @endif
                    
                    @if(request('positions'))
                        @foreach(request('positions') as $position)
                            <span class="badge badge-secondary">Vị trí: {{ $position }}</span>
                        @endforeach
                    @endif
                </div>
                @endif

                <div class="row">
                    @foreach ($jobs as $job)
                        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                            <div class="job-card">
                                <div class="job-title">
                                    <a href="{{ route('jobs.show', $job->id) }}" class="text-decoration-none">
                                        {{ $job->title }}
                                    </a>
                                </div>
                                <div class="job-meta">
                                    <span>📄 {{ $job->position ?? 'Toàn thời gian' }}</span>
                                    <span>📍 {{ $job->location }}</span>
                                    <span>⏳ Thời hạn: {{ \Carbon\Carbon::parse($job->deadline)->format('d/m/Y') }}</span>
                                </div>
                                <div class="job-footer">
                                    <div class="job-salary">
                                        @if($job->salary)
                                            {{ number_format($job->salary, 3, ',', '.') }} VND
                                        @else
                                            Lương thỏa thuận
                                        @endif
                                    </div>
                                    <div class="job-actions">
                                        @auth
                                            <a href="{{ route('profile.apply', $job->id) }}" class="btn-apply">
                                                Ứng tuyển
                                            </a>
                                        @else
                                            <a href="{{ route('login') }}" class="btn-apply">
                                                Đăng nhập 
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Phân trang -->
                @if($jobs->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $jobs->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="slogan-frame">
    <div class="slogan-icon">
        <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1754574797/13_iuyjhm.png" alt="Icon" style="width: 40px; height: 40px;">
    </div>
    <div class="slogan-text">Chúng tôi không thu bất kì chi phí nào của ứng viên, sinh viên trong quá trình tuyển dụng, nộp hồ sơ</div>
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

<script>
function submitFilterForm() {
    document.getElementById('filterForm').submit();
}

function resetFilters() {
    // Lấy URL hiện tại và xóa các tham số filter
    const url = new URL(window.location.href);
    const params = new URLSearchParams(url.search);
    
    // Xóa các tham số filter
    params.delete('salary_range');
    params.delete('positions[]');
    params.delete('positions');
    
    // Chuyển hướng đến URL mới
    window.location.href = url.pathname + '?' + params.toString();
}

// JavaScript để xử lý filter
document.addEventListener('DOMContentLoaded', function() {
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