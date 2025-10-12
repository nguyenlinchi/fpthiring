@extends('admin.dashboard')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1 fw-bold text-primary">Quản lý Người dùng</h2>
            <p class="text-muted mb-0">Tổng số: <span class="fw-semibold">{{ $users->total() }}</span> người dùng</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-user-plus me-2"></i>Thêm người dùng
        </a>
    </div>

    <!-- Thông báo -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Bộ lọc và tìm kiếm -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.users.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Tìm theo tên, email, số điện thoại..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="level" class="form-select">
                            <option value="">Tất cả phân quyền</option>
                            <option value="1" {{ request('level') == '1' ? 'selected' : '' }}>Quản trị viên</option>
                            <option value="0" {{ request('level') == '0' ? 'selected' : '' }}>Người dùng</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Tất cả trạng thái</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Đang hoạt động</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Ngừng hoạt động</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100" style="background-color:green">
                            <i class="fa-solid fa-search me-1"></i>Lọc
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng người dùng -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Thông tin</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="fw-semibold">#{{ $user->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                            <span class="text-white fw-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $user->name }}</h6>
                                            <small class="text-muted">{{ $user->email }}</small>
                                            @if($user->phone)
                                                <br><small class="text-muted">{{ $user->phone }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $user->level == 1 ? 'bg-danger' : 'bg-secondary' }}">
                                        {{ $user->level == 1 ? 'Quản trị viên' : 'Người dùng' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $user->status == 1 ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $user->status == 1 ? 'Đang hoạt động' : 'Ngừng hoạt động' }}
                                    </span>
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="d-flex gap-2" style="gap: 15px;">
                                        <!-- <a href="{{ route('admin.users.edit', $user) }}" 
                                           class="btn btn-outline-primary btn-sm"
                                           data-bs-toggle="tooltip" 
                                           title="Chỉnh sửa">
                                            <i class="fa-solid fa-edit"></i>
                                        </a> -->
                                        
                                        <form action="{{ route('admin.users.toggleStatus', $user) }}" 
                                              method="POST" 
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    class="btn btn-outline-{{ $user->status == 'active' ? 'warning' : 'success' }} btn-sm"
                                                    data-bs-toggle="tooltip" 
                                                    title="{{ $user->status == 'active' ? 'Vô hiệu hóa' : 'Kích hoạt' }}">
                                                <i class="fa-solid fa-{{ $user->status == 'active' ? 'pause' : 'play' }}"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.users.destroy', $user) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-outline-danger btn-sm"
                                                    data-bs-toggle="tooltip" 
                                                    title="Xóa người dùng"
                                                    {{ Auth::id() === $user->id ? 'disabled' : '' }}>
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-users display-1 text-muted"></i>
                                        <h4 class="text-muted mt-3">Không có người dùng nào</h4>
                                        <p class="text-muted">Hãy thêm người dùng đầu tiên</p>
                                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                                            <i class="fa-solid fa-user-plus me-2"></i>Thêm người dùng
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Phân trang -->
            @if($users->hasPages())
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 1rem;
}
.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
    background-color: #f8f9fa;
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