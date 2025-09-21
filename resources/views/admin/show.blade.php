@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h3>Xin chào</h3>
    <h1>Admin Dashboard</h1>

    <!-- Thống kê nhanh -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card bg-danger text-white p-4 rounded shadow-sm text-center">
                <h5>Bài đăng</h5>
                <p class="fs-5">{{ $postsCount ?? 0 }} bài đăng</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-primary text-white p-4 rounded shadow-sm text-center">
                <h5>Hồ sơ ứng tuyển</h5>
                <p class="fs-5">{{ $applicationsCount ?? 0 }} hồ sơ</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-success text-white p-4 rounded shadow-sm text-center">
                <h5>Tin tức</h5>
                <p class="fs-5">{{ $newsCount ?? 0 }} tin</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-warning text-dark p-4 rounded shadow-sm text-center">
                <h5>Bình luận</h5>
                <p class="fs-5">{{ $commentsCount ?? 0 }} người</p>
            </div>
        </div>
    </div>

    <!-- Bài đăng gần đây -->
    <h2 class="mb-4">Bài đăng gần đây</h2>

    <div class="row row-cols-1 row-cols-md-2 g-4">
        @forelse($posts as $post)
            <div class="col">
                <div class="job-card p-3 border rounded shadow-sm h-100">
                    <h5>{{ $post->title }} <span class="job-icon">⚡</span></h5>
                    <small class="text-muted">
                        {{ $post->status === 'open' ? 'Đang tuyển' : 'Đã đóng' }} | {{ $post->location }}
                    </small>
                    <br>
                    <span class="job-deadline">Thời hạn: {{ \Carbon\Carbon::parse($post->deadline)->format('d/m/Y') }}</span>
                    <div class="job-footer d-flex justify-content-between align-items-center mt-2">
                        <span class="job-salary">{{ number_format($post->salary, 0, ',', '.') }} đồng</span>
                        <a href="{{ route('post.edit', $post->id) }}" class="btn btn-primary apply-btn">Chỉnh sửa</a>
                    </div>
                </div>
            </div>
        @empty
            <p>Chưa có bài đăng nào.</p>
        @endforelse
    </div>
</div>

<style>
.stat-card {
    transition: 0.3s;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.job-card {
    background: #fff;
    transition: 0.3s;
}
.job-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.job-icon { color: #f39c12; }
.job-deadline { font-size: 0.9rem; color: #888; }
.apply-btn { font-size: 0.85rem; padding: 5px 10px; }
</style>
@endsection
