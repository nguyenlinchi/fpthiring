@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1 fw-bold text-primary">Chỉnh sửa Danh mục: {{ $category->name }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Danh mục ngành nghề</a></li>
                    <li class="breadcrumb-item active">Chỉnh sửa</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <!-- Form chỉnh sửa danh mục -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fa-solid fa-edit me-2"></i>Chỉnh sửa thông tin danh mục
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.categories.update', $category) }}" method="POST" id="categoryForm">
                        @csrf
                        @method('PUT')

                        <!-- Tên danh mục -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                Tên danh mục <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $category->name) }}" 
                                   placeholder="Nhập tên danh mục ngành nghề" 
                                   required
                                   autofocus>
                            <div class="form-text">Tên danh mục sẽ được hiển thị trên website</div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mô tả -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">Mô tả danh mục</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      placeholder="Nhập mô tả chi tiết cho danh mục ngành nghề này...">{{ old('description', $category->description) }}</textarea>
                            <div class="form-text">Mô tả giúp người dùng hiểu rõ hơn về danh mục này (tối đa 500 ký tự)</div>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Trạng thái -->
                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">
                                Trạng thái <span class="text-danger">*</span>
                            </label>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <select class="form-select form-select-lg @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="">Chọn trạng thái</option>
                                        <option value="1" {{ old('status', $category->status) == '1' ? 'selected' : '' }}>
                                            <i class="fa-solid fa-circle-check text-success me-2"></i>Đang hoạt động
                                        </option>
                                        <option value="0" {{ old('status', $category->status) == '0' ? 'selected' : '' }}>
                                            <i class="fa-solid fa-circle-pause text-secondary me-2"></i>Ngừng hoạt động
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Preview Slug -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Đường dẫn (Slug)</label>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <span class="text-muted me-2">/danh-muc/</span>
                                        <span id="slugPreview" class="fw-semibold text-primary">{{ $category->slug }}</span>
                                    </div>
                                    <small class="text-muted">Slug sẽ được cập nhật tự động khi thay đổi tên danh mục</small>
                                </div>
                            </div>
                        </div>

                        <!-- Thông tin thêm -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Thông tin bổ sung</label>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted">Ngày tạo:</small>
                                            <div class="fw-semibold">{{ $category->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted">Số bài đăng:</small>
                                            <div class="fw-semibold text-info">{{ $category->posts_count ?? $category->posts()->count() }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Nút submit -->
                        <div class="d-flex gap-3 justify-content-end border-top pt-4">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fa-solid fa-times me-2"></i>Hủy bỏ
                            </a>
                            <button type="submit" class="btn btn-warning px-4" id="submitBtn">
                                <i class="fa-solid fa-save me-2"></i>Cập nhật danh mục
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 12px;
}
.card-header {
    border-radius: 12px 12px 0 0 !important;
}
.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #fd7e14;
    box-shadow: 0 0 0 0.2rem rgba(253, 126, 20, 0.1);
}
.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}
#slugPreview {
    background: #f8f9fa;
    padding: 4px 8px;
    border-radius: 4px;
    border: 1px dashed #fd7e14;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const slugPreview = document.getElementById('slugPreview');
    const form = document.getElementById('categoryForm');
    const submitBtn = document.getElementById('submitBtn');

    // Tự động tạo slug preview
    nameInput.addEventListener('input', function() {
        const slug = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        
        if (slug) {
            slugPreview.textContent = slug;
        }
    });

    // Xử lý submit form
    form.addEventListener('submit', function(e) {
        const name = nameInput.value.trim();
        const status = document.getElementById('status').value;

        if (!name) {
            e.preventDefault();
            showAlert('Vui lòng nhập tên danh mục!', 'danger');
            nameInput.focus();
            return;
        }

        if (!status) {
            e.preventDefault();
            showAlert('Vui lòng chọn trạng thái!', 'danger');
            return;
        }

        // Disable nút submit để tránh double click
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Đang xử lý...';
    });

    function showAlert(message, type) {
        const oldAlert = document.querySelector('.alert');
        if (oldAlert) {
            oldAlert.remove();
        }

        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show`;
        alert.innerHTML = `
            <i class="fa-solid fa-${type === 'danger' ? 'exclamation-triangle' : 'check-circle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        form.prepend(alert);
    }

    @if($errors->any())
        const firstError = `{{ $errors->first() }}`;
        showAlert(firstError, 'danger');
    @endif
});
</script>
@endsection