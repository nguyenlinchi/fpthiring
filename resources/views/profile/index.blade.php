@extends('layout.header')

@section('content')
<div class="container mt-5 position-relative">

    <!-- Ảnh trang trí bên trái -->
    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755698189/fpt-right-element1_bn4dxg.png" 
         alt="Left Decor" 
         class="d-none d-lg-block" 
         style="position:fixed; top:80%; left:-70px; transform:translateY(-50%); width:250px; height:auto; z-index:-1;">

    <!-- Ảnh trang trí bên phải -->
    <img src="https://res.cloudinary.com/dumvx2lsj/image/upload/v1755698197/2_os2iu6.png" 
         alt="Right Decor" 
         class="d-none d-lg-block" 
         style="position:fixed; top:30%; right:-55px; transform:translateY(-50%); width:200px; height:auto; z-index:-1;">

    @php
        // Nếu có application thì lấy, nếu không thì tạo object rỗng
        $app = $applications->first() ?? new \App\Models\Application();
    @endphp

    <form method="POST" action="{{ isset($app->id) ? route('profile.update', $app->id) : route('profile.store') }}" 
          enctype="multipart/form-data" 
          class="mb-5 p-4 border rounded shadow-sm bg-light position-relative" style="z-index:1;">
        @csrf
        @if(isset($app->id))
            @method('PUT')
        @endif

        <!-- Avatar clickable -->
        <div class="text-center mb-4">
            <label for="avatar-{{ $app->id ?? 'new' }}" style="cursor:pointer;">
                @if($app->avatar)
                    <img src="{{ asset('storage/' . $app->avatar) }}" alt="Avatar" class="rounded-circle border" style="width:120px; height:120px; object-fit:cover;">
                @else
                    <img src="{{ asset('images/default-avatar.png') }}" alt="Avatar" class="rounded-circle border" style="width:120px; height:120px; object-fit:cover;">
                @endif
            </label>
            <input type="file" id="avatar-{{ $app->id ?? 'new' }}" name="avatar" style="display:none;" onchange="this.form.submit()">
        </div>

        <!-- Thông tin cá nhân -->
        <h4 class="text-center mb-3">Thông tin cá nhân</h4>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label>Họ</label>
                <input type="text" name="first_name" class="form-control" value="{{ $app->first_name ?? '' }}">
            </div>
            <div class="col-md-6">
                <label>Tên</label>
                <input type="text" name="last_name" class="form-control" value="{{ $app->last_name ?? '' }}">
            </div>
            <div class="col-md-6">
                <label>Ngày sinh</label>
                <input type="date" name="birth_date" class="form-control" value="{{ $app->birth_date ?? '' }}">
            </div>
            <div class="col-md-6">
                <label>Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="{{ $app->phone ?? '' }}">
            </div>
            <div class="col-12">
                <label>Địa chỉ</label>
                <input type="text" name="address" class="form-control" value="{{ $app->address ?? '' }}">
            </div>
        </div>
        <div class="text-center mb-4">
            <button type="submit" class="btn btn-primary px-5">Cập nhật</button>
        </div>

        <!-- Công việc đã ứng tuyển -->
        <h4 class="mb-3">Công việc đã ứng tuyển</h4>
        <div class="d-flex flex-wrap gap-3">
            @if($app->post)
                <div class="card p-3 shadow-sm" style="width: 300px;">
                    <div class="card-body">
                        <div class="mb-2">
                            <strong>Công việc:</strong>
                            <input type="text" class="form-control form-control-sm" value="{{ $app->post->title }}" disabled>
                        </div>
                        <div class="mb-2">
                            <strong>Trạng thái:</strong>
                            <input type="text" class="form-control form-control-sm" value="{{ ucfirst($app->status) }}" disabled>
                        </div>
                        <div class="mb-2">
                            <strong>Thư xin việc:</strong>
                            <textarea class="form-control form-control-sm" name="note" rows="3">{{ $app->note }}</textarea>
                        </div>
                    </div>
                </div>
            @else
                <p class="text-muted">Bạn chưa ứng tuyển công việc nào.</p>
            @endif
        </div>
        <div class="text-center mt-4">
        <a href="{{ route('logout') }}" class="btn btn-outline-danger">Đăng xuất</a>
    </div>
    </form>

</div>
@endsection
