@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Bài đăng gần đây</h2>

    <div class="row">
        @foreach($posts as $post)
            <div class="col-md-6 mb-4">
                <div class="job-card p-3 border rounded shadow-sm">
                    <h5>
                        {{ $post->title }} 
                        <span class="job-icon">⚡</span>
                    </h5>
                    <small class="text-muted">
                        {{ $post->status === 'open' ? 'Đang tuyển' : 'Đã đóng' }} | {{ $post->location }}
                    </small>
                    <br>
                    <span class="job-deadline">Thời hạn: {{ \Carbon\Carbon::parse($post->deadline)->format('d/m/Y') }}</span>
                    <span class="divider d-block my-2"></span>

                    <div class="job-footer d-flex justify-content-between align-items-center">
                        <span class="job-salary">{{ number_format($post->salary, 0, ',', '.') }} đồng</span>
                        <a href="{{ route('post.edit', $post->id) }}" class="btn btn-primary apply-btn">Chỉnh sửa</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($posts->isEmpty())
        <p>Chưa có bài đăng nào.</p>
    @endif
</div>

<style>
.job-card {
    background: #fff;
    transition: 0.3s;
}

.job-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.job-icon {
    color: #f39c12;
}

.job-deadline {
    font-size: 0.9rem;
    color: #888;
}

.job-footer {
    margin-top: 10px;
}

.apply-btn {
    font-size: 0.85rem;
    padding: 5px 10px;
}
</style>
@endsection
