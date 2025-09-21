@extends('admin.dashboard')

@section('title', 'Chi tiết hồ sơ ứng tuyển')

@section('content')
<div class="applications-container">
    <h2>Chi tiết hồ sơ ứng tuyển</h2>

    <div class="application-detail-card">
        <div class="avatar-section">
            <label for="avatar-{{ $application->id }}" style="cursor:pointer;">
                @if($application->avatar)
                    <img src="{{ asset('storage/' . $application->avatar) }}" alt="Avatar" class="rounded-circle border" style="width:120px; height:120px; object-fit:cover;">
                @else
                    <img src="{{ asset('images/default-avatar.png') }}" alt="Avatar" class="rounded-circle border" style="width:120px; height:120px; object-fit:cover;">
                @endif
            </label>
            <input type="file" id="avatar-{{ $application->id }}" name="avatar" style="display:none;" onchange="this.form.submit()">
        </div>         

        <div class="info-section">
            <p><strong>ID:</strong> {{ $application->id }}</p>
            <p><strong>Họ tên:</strong> {{ $application->first_name }} {{ $application->last_name }}</p>
            <p><strong>Ngày sinh:</strong> {{ $application->birth_date }}</p>
            <p><strong>Số điện thoại:</strong> {{ $application->phone }}</p>
            <p><strong>Địa chỉ:</strong> {{ $application->address }}</p>
            <p><strong>Vị trí ứng tuyển:</strong> {{ $application->position }}</p>
            <p><strong>Trạng thái:</strong> {{ $application->status }}</p>
            <p><strong>Ghi chú:</strong> {{ $application->note ?? 'Không có' }}</p>

            <form action="{{ route('admin.application.updateStatus', $application->id) }}" method="POST">
                @csrf
                <label for="status">Cập nhật trạng thái:</label>
                <select name="status" id="status" onchange="this.form.submit()">
                    <option value="Đang chờ" {{ $application->status=='Đang chờ' ? 'selected':'' }}>Đang chờ</option>
                    <option value="Duyệt" {{ $application->status=='Duyệt' ? 'selected':'' }}>Duyệt</option>
                    <option value="Từ chối" {{ $application->status=='Từ chối' ? 'selected':'' }}>Từ chối</option>
                </select>
            </form>

            <a href="{{ route('admin.applications') }}" class="btn-back">← Quay lại danh sách</a>
        </div>
    </div>
</div>
@endsection
