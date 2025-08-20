@extends('admin.dashboard')

@section('content')
<div class="container" style="max-width: 800px;">
    <h2 class="mb-4">Đăng tin tuyển dụng</h2>

    {{-- Thông báo thành công --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Hiển thị lỗi --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('post.store') }}" method="POST">
        @csrf

        {{-- Ngành nghề --}}
        <div class="mb-3">
            <label class="form-label">Ngành nghề</label>
            <select name="job_category_id" class="form-control" required>
                <option value="">-- Chọn ngành nghề --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tiêu đề --}}
        <div class="mb-3">
            <label class="form-label">Tiêu đề công việc</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        {{-- Vị trí --}}
        <div class="mb-3">
            <label class="form-label">Vị trí</label>
            <input type="text" name="position" class="form-control" required>
        </div>

        {{-- Mức lương --}}
        <div class="mb-3">
            <label class="form-label">Mức lương</label>
            <input type="number" step="0.01" name="salary" class="form-control">
        </div>

        {{-- Địa điểm --}}
        <div class="mb-3">
            <label class="form-label">Địa điểm làm việc</label>
            <input type="text" name="location" class="form-control" required>
        </div>

        {{-- Kinh nghiệm --}}
        <div class="mb-3">
            <label class="form-label">Kinh nghiệm yêu cầu</label>
            <input type="text" name="experience_required" class="form-control">
        </div>

        {{-- Ngành công nghiệp --}}
        <div class="mb-3">
            <label class="form-label">Ngành công nghiệp</label>
            <input type="text" name="industry" class="form-control">
        </div>

        {{-- Số lượng --}}
        <div class="mb-3">
            <label class="form-label">Số lượng tuyển</label>
            <input type="number" name="quantity" class="form-control" value="1" required>
        </div>

        {{-- Mô tả --}}
        <div class="mb-3">
            <label class="form-label">Mô tả công việc</label>
            <textarea name="description" class="form-control" rows="5" required></textarea>
        </div>

        {{-- Quyền lợi --}}
        <div class="mb-3">
            <label class="form-label">Quyền lợi</label>
            <textarea name="benefits" class="form-control" rows="4"></textarea>
        </div>

        {{-- Ngày đăng & hạn nộp --}}
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Ngày đăng</label>
                <input type="date" name="posted_at" class="form-control" value="{{ date('Y-m-d') }}" readonly>
            </div>
            <div class="col">
                <label class="form-label">Hạn nộp hồ sơ</label>
                <input type="date" name="deadline" class="form-control" required>
            </div>
        </div>

        {{-- Trạng thái --}}
        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-control">
                <option value="open">Đang tuyển</option>
                <option value="closed">Đã đóng</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Đăng tin</button>
    </form>
</div>
@endsection
