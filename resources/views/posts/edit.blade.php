@extends('admin.dashboard')

@section('content')
<div class="container mt-4" style="max-width: 800px;">
    <h2 class="mb-4">Chỉnh sửa bài đăng</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('post.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Ngành nghề</label>
            <select name="job_category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $post->job_category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tiêu đề</label>
            <input type="text" name="title" class="form-control" value="{{ $post->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Vị trí</label>
            <input type="text" name="position" class="form-control" value="{{ $post->position }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mức lương</label>
            <input type="number" step="0.01" name="salary" class="form-control" value="{{ $post->salary }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Địa điểm làm việc</label>
            <input type="text" name="location" class="form-control" value="{{ $post->location }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kinh nghiệm</label>
            <input type="text" name="experience_required" class="form-control" value="{{ $post->experience_required }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Ngành công nghiệp</label>
            <input type="text" name="industry" class="form-control" value="{{ $post->industry }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Số lượng</label>
            <input type="number" name="quantity" class="form-control" value="{{ $post->quantity }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả công việc</label>
            <textarea name="description" class="form-control" rows="5" required>{{ $post->description }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Quyền lợi</label>
            <textarea name="benefits" class="form-control" rows="4">{{ $post->benefits }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Hạn nộp hồ sơ</label>
<input type="date" name="deadline" class="form-control" value="{{ \Carbon\Carbon::parse($post->deadline)->format('Y-m-d') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="open" {{ $post->status == 'open' ? 'selected' : '' }}>Đang tuyển</option>
                <option value="closed" {{ $post->status == 'closed' ? 'selected' : '' }}>Đã đóng</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
    </form>
</div>
@endsection
