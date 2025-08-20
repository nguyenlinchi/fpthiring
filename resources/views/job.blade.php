@extends('layout.header')

@section('title', 'FPT Software Career')

@section('content')

<div class="job-search-section py-5">
    <div class="container search-container">
        <form action="{{ route('job.index') }}" method="GET" class="search-box align-items-center">
            
            <!-- Ảnh Mascot -->
            <div class="mascot-container">
                <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755142681/job_wrj3pa.png" 
                     alt="Mascot" class="mascot-img">
            </div>

            <!-- Select Ngành nghề -->
            <select name="industry">
                <option value="">Ngành nghề</option>
                @foreach($industries as $industry)
                    <option value="{{ $industry }}">{{ $industry }}</option>
                @endforeach
            </select>

            <!-- Select Khu vực -->
            <select name="location">
                <option value="">Khu vực</option>
                @foreach($locations as $location)
                    <option value="{{ $location }}">{{ $location }}</option>
                @endforeach
            </select>

            <!-- Input -->
            <input type="text" name="title" placeholder="Vị trí, chức danh...">

            <!-- Nút tìm kiếm -->
            <button type="submit">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4-4m0 0A7 7 0 1110 3a7 7 0 017 7z"/>
                </svg>
                Tìm kiếm
            </button>
        </form>

        <div class="mt-4 popular-tags text-center">
            <span class="fw-bold">Phổ biến:</span>
            @foreach($industries as $industry)
                <a href="{{ route('job.index', ['industry' => $industry]) }}" class="tag">
                    {{ $industry }}
                </a>
            @endforeach
        </div>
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
                        <select>
                            <option>Mới nhất</option>
                            <option>Cũ nhất</option>
                        </select>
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

                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                            <div class="job-card">
                                <div class="job-title">Nhân viên Kinh doanh dịch vụ Viễn thông (FPT...)</div>
                                <div class="job-meta">
                                    <span>📄 Toàn thời gian</span>
                                    <span>📍 Hà Nội</span>
                                    <span>⏳ Thời hạn: 31/08/2025</span>
                                </div>
                                <div class="job-footer">
                                    <div class="job-salary">8 - 15 triệu ₫</div>
                                    <button class="btn-apply">Ứng Tuyển</button>
                                </div>
                            </div>
                        </div>

                        
                        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                            <div class="job-card">
                                <div class="job-title">Kỹ sư Phần mềm (Công ty ABC)</div>
                                <div class="job-meta">
                                    <span>📄 Toàn thời gian</span>
                                    <span>📍 TP. Hồ Chí Minh</span>
                                    <span>⏳ Thời hạn: 30/09/2025</span>
                                </div>
                                <div class="job-footer">
                                    <div class="job-salary">15 - 25 triệu ₫</div>
                                    <button class="btn-apply">Ứng Tuyển</button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                            <div class="job-card">
                                <div class="job-title">Quản lý Dự án (XYZ Corp)</div>
                                <div class="job-meta">
                                    <span>📄 Toàn thời gian</span>
                                    <span>📍 Đà Nẵng</span>
                                    <span>⏳ Thời hạn: 15/09/2025</span>
                                </div>
                                <div class="job-footer">
                                    <div class="job-salary">20 - 30 triệu ₫</div>
                                    <button class="btn-apply">Ứng Tuyển</button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                            <div class="job-card">
                                <div class="job-title">Nhân viên Kinh doanh dịch vụ Viễn thông (FPT...)</div>
                                <div class="job-meta">
                                    <span>📄 Toàn thời gian</span>
                                    <span>📍 Hà Nội</span>
                                    <span>⏳ Thời hạn: 31/08/2025</span>
                                </div>
                                <div class="job-footer">
                                    <div class="job-salary">8 - 15 triệu ₫</div>
                                    <button class="btn-apply">Ứng Tuyển</button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                            <div class="job-card">
                                <div class="job-title">Kỹ sư Phần mềm (Công ty ABC)</div>
                                <div class="job-meta">
                                    <span>📄 Toàn thời gian</span>
                                    <span>📍 TP. Hồ Chí Minh</span>
                                    <span>⏳ Thời hạn: 30/09/2025</span>
                                </div>
                                <div class="job-footer">
                                    <div class="job-salary">15 - 25 triệu ₫</div>
                                    <button class="btn-apply">Ứng Tuyển</button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                            <div class="job-card">
                                <div class="job-title">Quản lý Dự án (XYZ Corp)</div>
                                <div class="job-meta">
                                    <span>📄 Toàn thời gian</span>
                                    <span>📍 Đà Nẵng</span>
                                    <span>⏳ Thời hạn: 15/09/2025</span>
                                </div>
                                <div class="job-footer">
                                    <div class="job-salary">20 - 30 triệu ₫</div>
                                    <button class="btn-apply">Ứng Tuyển</button>
                                </div>
                            </div>
                        </div>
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
