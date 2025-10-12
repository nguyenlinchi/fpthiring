@extends('admin.dashboard')

@section('content')
<!-- Thêm CDN Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1 fw-bold text-primary">Quản lý Bài đăng</h2>
            <p class="text-muted mb-0">Tổng số: <span class="fw-semibold">{{ $posts->total() }}</span> bài đăng</p>
        </div>
        <a href="{{ route('post.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Thêm bài đăng mới
        </a>
    </div>

    <!-- Thông báo -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Danh sách bài đăng -->
    <div class="row g-4">
        @forelse($posts as $post)
            <div class="col-xl-6 col-lg-12">
                <div class="card job-card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <!-- Header bài đăng -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <h5 class="card-title fw-bold text-dark mb-2">
                                    {{ $post->title }}
                                    <span class="badge bg-warning ms-2">
                                        <i class="bi bi-lightning-charge-fill"></i>
                                    </span>
                                </h5>
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <span class="badge {{ $post->status === 'open' ? 'bg-success' : 'bg-secondary' }}">
                                        <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                        {{ $post->status === 'open' ? 'Đang tuyển' : 'Đã đóng' }}
                                    </span>
                                    <span class="text-muted d-flex align-items-center" style="gap: 6px;">
                                        <i class="bi bi-geo-alt"></i>
                                        <span>{{ $post->location }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Thông tin chi tiết -->
                        <div class="mb-3">
                            @if($post->deadline)
                                <div class="d-flex align-items-center text-muted mb-2" style="gap: 8px;">
                                    <i class="bi bi-calendar-event" style="min-width: 20px;"></i>
                                    <small>Hạn cuối: <strong>{{ \Carbon\Carbon::parse($post->deadline)->format('d/m/Y') }}</strong></small>
                                </div>
                            @endif
                            <div class="d-flex align-items-center text-muted" style="gap: 8px;">
                                <i class="bi bi-clock" style="min-width: 20px;"></i>
                                <small>Đăng: {{ $post->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>

                        <!-- Footer với lương và actions -->
                        <div class="mt-auto pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="salary-section">
                                    <span class="h5 fw-bold text-success mb-0">
                                        {{ number_format($post->salary, 3, ',', '.') }} VND
                                    </span>
                                    <small class="text-muted d-block">Mức lương</small>
                                </div>
                                <div class="action-buttons d-flex" style="gap: 15px; margin-left: 10px;">
                                    <a href="{{ route('post.edit', $post->id) }}" 
                                    class="btn btn-outline-primary btn-sm px-3 d-flex align-items-center gap-2"
                                    data-bs-toggle="tooltip" 
                                    title="Chỉnh sửa">
                                        <i class="bi bi-pencil-square"></i>
                                        <span class="d-none d-sm-inline">Sửa</span>
                                    </a>
                                    <form action="{{ route('post.destroy', $post->id) }}" 
                                        method="POST" 
                                        class="d-inline"
                                        onsubmit="return confirm('Bạn có chắc muốn xóa bài đăng này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-outline-danger btn-sm px-3 d-flex align-items-center gap-2"
                                                data-bs-toggle="tooltip" 
                                                title="Xóa bài đăng">
                                            <i class="bi bi-trash"></i>
                                            <span class="d-none d-sm-inline">Xóa</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <!-- Empty state -->
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="empty-state-icon mb-3">
                            <i class="bi bi-file-text display-1 text-muted"></i>
                        </div>
                        <h4 class="text-muted mb-3">Chưa có bài đăng nào</h4>
                        <p class="text-muted mb-4">Hãy tạo bài đăng đầu tiên để bắt đầu quản lý</p>
                        <a href="{{ route('post.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Tạo bài đăng mới
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Phân trang với CSS đẹp -->
    @if($posts->hasPages())
        <div class="mt-5">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <!-- Previous Page Link -->
                    @if($posts->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="bi bi-chevron-left"></i>
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $posts->previousPageUrl() }}" aria-label="Previous">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
                    @endif

                    <!-- Pagination Elements -->
                    @foreach($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                        @if($page == $posts->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach

                    <!-- Next Page Link -->
                    @if($posts->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $posts->nextPageUrl() }}" aria-label="Next">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="bi bi-chevron-right"></i>
                            </span>
                        </li>
                    @endif
                </ul>
                
                <!-- Hiển thị thông tin phân trang -->
                <div class="text-center mt-2">
                    <small class="text-muted">
                        Hiển thị <strong>{{ $posts->firstItem() ?? 0 }}-{{ $posts->lastItem() ?? 0 }}</strong> 
                        trong tổng số <strong>{{ $posts->total() }}</strong> bài đăng
                    </small>
                </div>
            </nav>
        </div>
    @endif
</div>

<style>
.job-card {
    transition: all 0.3s ease;
    border: 1px solid #e3f2fd;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
}

.job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 123, 255, 0.15);
    border-color: #2196f3;
}

.job-card .card-title {
    font-size: 1.1rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.salary-section {
    text-align: left;
}

.action-buttons .btn {
    border-radius: 8px;
    transition: all 0.2s ease;
}

.action-buttons .btn:hover {
    transform: scale(1.05);
}

.empty-state-icon {
    opacity: 0.7;
}

/* Pagination Styles */
.pagination {
    margin-bottom: 0;
}

.page-link {
    border: 1px solid #dee2e6;
    color: #495057;
    padding: 0.5rem 0.75rem;
    margin: 0 2px;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.page-link:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
    color: #495057;
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}

.page-item.disabled .page-link {
    color: #6c757d;
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

/* Responsive */
@media (max-width: 768px) {
    .job-card .card-body {
        padding: 1rem;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 0.5rem !important;
    }
    
    .action-buttons .btn {
        width: 100%;
        justify-content: center;
    }
    
    .salary-section {
        text-align: center;
    }
}

/* Badge styles */
.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

/* Tooltip */
.tooltip {
    font-size: 0.875rem;
}
</style>

<script>
// Khởi tạo tooltip
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>
@endsection