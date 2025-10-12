@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1 fw-bold text-primary">Thêm Danh mục Ngành Nghề Mới</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Danh mục ngành nghề</a></li>
                    <li class="breadcrumb-item active">Thêm mới</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <!-- Form thêm danh mục -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fa-solid fa-plus-circle me-2"></i>Thông tin danh mục mới
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.categories.store') }}" method="POST" id="categoryForm">
                        @csrf

                        <!-- Tên danh mục -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                Tên danh mục <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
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
                                      placeholder="Nhập mô tả chi tiết cho danh mục ngành nghề này...">{{ old('description') }}</textarea>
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
                                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>
                                            <i class="fa-solid fa-circle-check text-success me-2"></i>Đang hoạt động
                                        </option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                                            <i class="fa-solid fa-circle-pause text-secondary me-2"></i>Ngừng hoạt động
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        

                        <!-- Nút submit -->
                        <div class="d-flex gap-3 justify-content-end border-top pt-4">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fa-solid fa-times me-2"></i>Hủy bỏ
                            </a>
                            <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                <i class="fa-solid fa-save me-2"></i>Thêm danh mục
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Thông tin hướng dẫn -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-info text-white">
                    <h6 class="card-title mb-0">
                        <i class="fa-solid fa-lightbulb me-2"></i>Hướng dẫn
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fa-solid fa-check text-success me-2"></i>
                            <strong>Tên danh mục:</strong> Nên ngắn gọn, rõ ràng và dễ hiểu
                        </li>
                        <li class="mb-2">
                            <i class="fa-solid fa-check text-success me-2"></i>
                            <strong>Mô tả:</strong> Giúp người dùng hiểu rõ về danh mục này
                        </li>
                        <li class="mb-0">
                            <i class="fa-solid fa-check text-success me-2"></i>
                            <strong>Trạng thái "Ngừng hoạt động":</strong> Danh mục sẽ không hiển thị trên website
                        </li>
                    </ul>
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
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
}
.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const form = document.getElementById('categoryForm');
    const submitBtn = document.getElementById('submitBtn');

   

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
        // Xóa alert cũ nếu có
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

    // Hiển thị thông báo lỗi từ server nếu có
    @if($errors->any())
        const firstError = `{{ $errors->first() }}`;
        showAlert(firstError, 'danger');
    @endif
});
</script>
@endsection