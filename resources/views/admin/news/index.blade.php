@extends('admin.dashboard')

@section('content')
<div class="container">
    <h2>Danh sách tin tức</h2>
    <a href="{{ route('admin.news.create') }}" class="btn btn-primary">+ Thêm tin tức</a>
    <table class="table mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Tag</th>
                <th>Nội dung</th>
                <th>Ảnh</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($news as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->title }}</td>
                <td>{{ $item->tag }}</td>
                <td>
                    {{-- Chỉ hiển thị 100 ký tự đầu để bảng gọn hơn --}}
                    {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 100, '...') }}
                </td>
                <td>
                    @if($item->image_url)
                        <img src="{{ asset('storage/'.$item->image_url) }}" width="80">
                    @endif
                </td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.news.edit', $item->id) }}" class="action-btn btn-edit" title="Sửa">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn btn-delete" title="Xóa" onclick="return confirm('Xóa tin tức này?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>


            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $news->links() }}
</div>
@endsection
