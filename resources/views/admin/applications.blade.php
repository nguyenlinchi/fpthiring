@extends('admin.dashboard')

@section('title', 'Quản lý hồ sơ ứng tuyển')

@section('content')
<div class="applications-container">
    <h2>Danh sách hồ sơ ứng tuyển</h2>

    <form method="GET" action="{{ route('admin.applications') }}" class="search-form">
        <input type="text" name="search" placeholder="Tìm kiếm theo tên hoặc vị trí" value="{{ request('search') }}">
        <button type="submit">Tìm</button>
    </form>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <table class="applications-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Vị trí</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applications as $app)
            <tr>
                <td>{{ $app->id }}</td>
                <td>{{ $app->first_name }} {{ $app->last_name }}</td>
                <td>{{ $app->position }}</td>
                <td>
    <span style="
        color: {{ $app->status == 'Đang chờ' ? 'orange' : ($app->status == 'Duyệt' ? 'green' : 'red') }};
        border: 1px solid {{ $app->status == 'Đang chờ' ? 'orange' : ($app->status == 'Duyệt' ? 'green' : 'red') }};
        padding: 6px 6px;
        border-radius: 10px;
        font-weight: bold;
        font-size: 15px;
        white-space: nowrap;
    ">
        {{ $app->status }}
    </span>
</td>



                <td>
                    <a href="{{ route('admin.application.detail', $app->id) }}">Xem chi tiết</a>
                    <form action="{{ route('admin.application.updateStatus', $app->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <select name="status" onchange="this.form.submit()">
                            <option value="Đang chờ" {{ $app->status=='Đang chờ' ? 'selected':'' }}>Đang chờ</option>
                            <option value="Duyệt" {{ $app->status=='Duyệt' ? 'selected':'' }}>Duyệt</option>
                            <option value="Từ chối" {{ $app->status=='Từ chối' ? 'selected':'' }}>Từ chối</option>
                        </select>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $applications->links() }}
</div>
@endsection
