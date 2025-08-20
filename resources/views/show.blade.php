@extends('layout.header')

@section('content')
<div class="container mx-auto p-4">

    <div class="banner-img">
        <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755158462/bannerchitiet_mo4rlb.png" alt="Banner" class="w-full">
    </div>

    <div class="title-apply-container">
        <h1 class="job-title">{{ $job->title }}</h1>
        <a href="#" class="apply-btn">Nộp hồ sơ</a>
    </div>

    <div class="job-info">
        <div><i class="fa-solid fa-clock"></i> {{ $job->type ?? 'Bán thời gian' }}</div>
        <div><i class="fa-solid fa-location-dot"></i> {{ $job->location }}</div>
    </div>

    <div class="card-row">
        <!-- Card bên trái -->
        <div class="card-left">
            <h2 class="font-semibold mb-2">Thông tin công việc</h2>
            <p><strong>Đơn vị:</strong> {{ $job->company ?? 'Chưa cập nhật' }}</p>
            <p><strong>Số lượng tuyển:</strong> {{ $job->quantity ?? '1' }}</p>
            <p><strong>Mức lương:</strong> {{ $job->salary ?? 'Lương thỏa thuận' }}</p>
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
                <h2 class="font-semibold mb-2">MÔ TẢ CÔNG VIỆC</h2>
                {!! nl2br(e($job->description)) !!}
            </div>

            <div class="job-requirements">
                <h2 class="font-semibold mb-2">YÊU CẦU</h2>
                {!! nl2br(e($job->experience_required)) !!}
            </div>

            <div class="job-benefits">
                <h2 class="font-semibold mb-2">QUYỀN LỢI</h2>
                {!! nl2br(e($job->benefits)) !!}
            </div>
        </div>

        <div class="card-right1 location">
            <div>
                <h3 class="font-semibold">Giới thiệu về công ty</h3>
                <p>{{ $job->company_intro ?? 'Chưa có thông tin' }}</p>
            </div>
        </div>
    </div>

    <div class="contact-info border rounded p-4 mt-6 shadow-md max-w-xl">
        <h2 class="font-semibold text-lg mb-4">Thông tin liên hệ:</h2>
        <p><strong>Người phụ trách:</strong> {{ $job->contact_person ?? 'Chưa cập nhật' }}</p>
        <p><strong>Email:</strong> {{ $job->contact_email ?? 'Chưa cập nhật' }}</p>
        <p><strong>SĐT di động:</strong> {{ $job->contact_phone ?? 'Chưa cập nhật' }}</p>
    </div>
</div>

@include('layout.footer')
@endsection
