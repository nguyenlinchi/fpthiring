@extends('admin.dashboard')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary">
        <i class="fa-solid fa-comments"></i> Bình luận
    </h2>

    <form method="GET" action="{{ route('admin.comments.index') }}" class="mb-4 d-flex align-items-center">
    <input type="text" name="search" class="form-control me-2 flex-grow-1" 
           placeholder="🔍 Tìm theo nội dung, User hoặc Post" 
           value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary d-flex align-items-center">
    <i class="fa-solid fa-search me-1"></i> 
    <span>Tìm kiếm</span>
</button>


</form>


    <div class="card shadow-lg rounded-3">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Người dùng</th>
                        <th>Bài viết</th>
                        <th>Mức độ hài lòng</th>
                        <th>Đánh giá</th>
                        <th>Nội dung</th>
                        <th>Ngày bình luận</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comments as $comment)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $comment->id }}</span></td>
                        <td>
                            <i class="fa-solid fa-user text-info"></i>
                            {{ $comment->user->name ?? 'N/A' }}
                        </td>
                        <td>
                            <i class="fa-solid fa-file-lines text-success"></i>
                            {{ $comment->post->title ?? 'N/A' }}
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $comment->satisfaction }}</span>
                        </td>
                        <td>
                            @for($i=1; $i<=5; $i++)
                                @if($i <= $comment->rating)
                                    <i class="fa-solid fa-star text-warning"></i>
                                @else
                                    <i class="fa-regular fa-star text-muted"></i>
                                @endif
                            @endfor
                        </td>
                        <td>{{ Str::limit($comment->content, 50) }}</td>
                        <td><small class="text-muted">{{ $comment->created_at->format('d/m/Y H:i') }}</small></td>
                        <td>
                            <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                        onclick="return confirm('Xóa bình luận này?')">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-3">
                            <i class="fa-regular fa-face-frown"></i> Không có bình luận nào.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- phân trang -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $comments->links() }}
    </div>
</div>
@endsection
