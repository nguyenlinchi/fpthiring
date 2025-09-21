@extends('layout.header')

@section('title', 'FPT Software Career')

@section('content')

<div class="job-search-section py-5">
    <div class="container search-container">
        <form action="{{ route('job.index') }}" method="GET" class="search-box">

            <!-- Chia khung thành 2 cột: Mascot và Nội dung -->
            <div class="search-content">
                <div class="mascot-container">
                    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755142681/job_wrj3pa.png" 
                         alt="Mascot" class="mascot-img">
                </div>

                <div class="search-fields">
                    <!-- Hàng đầu tiên: filter + nút -->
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

                    <!-- Phổ biến -->
                    <div class="popular-tags-inside">
                        <span class="fw-bold">Phổ biến:</span>
                        @foreach($industries as $industry)
                            <a href="{{ route('job.index', ['industry' => $industry]) }}" class="tag">
                                {{ $industry }}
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
                    <h5 class="filter-title">Bộ lọc nâng cao <span class="reset-filter">Đặt lại</span></h5>
                </div>
                <!-- Job list info and sorting on the right -->
                <div class="col-lg-9 col-md-8 d-flex justify-content-between align-items-center">
                    <span>Vị trí 1-12 của 244 việc làm</span>
               <div class="job-sort">
                <form action="{{ route('jobs.filter.deadline') }}" method="GET">
                    {{-- Giữ lại các filter đã chọn --}}
                    <input type="hidden" name="industry" value="{{ request('industry') }}">
                    <input type="hidden" name="location" value="{{ request('location') }}">
                    <input type="hidden" name="title" value="{{ request('title') }}">

                    <select name="sort" onchange="this.form.submit()">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Hạn gần nhất</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Hạn xa nhất</option>
                    </select>
                </form>
            </div>

                </div>
            </div>

            <!-- Main content: Filters and job list -->
            <div class="row">
                <!-- Filter section on the left -->
                <div class="col-lg-3 col-md-4 filter-section">
                    <div class="filter-group">
                        <h6>Mức lương</h6>
                        <ul>
                            <li><input type="checkbox" checked> Tất cả</li>
                            <li><input type="checkbox"> 0 - 10 Triệu ₫</li>
                            <li><input type="checkbox"> 10 - 20 Triệu ₫</li>
                            <li><input type="checkbox"> 20 - 30 Triệu ₫</li>
                            <li><input type="checkbox"> 30 Triệu ₫ trở lên</li>
                        </ul>
                    </div>
                    <div class="filter-group">
                        <h6>Vị trí</h6>
                        <ul>
                            <li><input type="checkbox" checked> Tất cả</li>
                            <li><input type="checkbox"> Nhân viên</li>
                            <li><input type="checkbox"> Quản lý</li>
                        </ul>
                    </div>
                </div>

                <!-- Job list on the right -->
                <div class="col-lg-9 col-md-8 job-list">
                    <div class="row">
                        @foreach ($jobs as $job)
                            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                <div class="job-card">
                                    <div class="job-title"><a href="{{ route('jobs.show', $job->id) }}"class="text-decoration-none">
                                        {{ $job->title }}</a>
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
                </div>

            </div>
        </div>
    </div>


    <div class="slogan-frame">
        <div class="slogan-icon">
            <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1754574797/13_iuyjhm.png" alt="Icon" style="width: 40px; height: 40px;">
        </div>
        <div class="slogan-text">Chúng tôi không thu bất kì chi phí nào
của ứng viên, sinh viên trong quá trình tuyển dụng, thực tập</div>
    </div>

@include('layout.footer')


@endsection
