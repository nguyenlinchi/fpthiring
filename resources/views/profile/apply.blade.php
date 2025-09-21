@extends('layout.header')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Ứng tuyển công việc: <strong>{{ $job->title }}</strong></h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('profile.apply.store', $job->id) }}">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="first_name" class="form-label">Họ</label>
                <input type="text" name="first_name" id="first_name" class="form-control"
                       value="{{ old('first_name', $user->first_name ?? '') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="last_name" class="form-label">Tên</label>
                <input type="text" name="last_name" id="last_name" class="form-control"
                       value="{{ old('last_name', $user->last_name ?? '') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="birth_date" class="form-label">Ngày sinh</label>
                <input type="date" name="birth_date" id="birth_date" class="form-control"
                       value="{{ old('birth_date', $user->birth_date ?? '') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Số điện thoại</label>
                <input type="text" name="phone" id="phone" class="form-control"
                       value="{{ old('phone', $user->phone ?? '') }}">
            </div>

            <div class="col-md-12 mb-3">
                <label for="address" class="form-label">Địa chỉ</label>
                <input type="text" name="address" id="address" class="form-control"
                       value="{{ old('address', $user->address ?? '') }}">
            </div>

            <div class="col-md-12 mb-3">
                <label for="position" class="form-label">Vị trí ứng tuyển</label>
                <input type="text" name="position" id="position" class="form-control"
                       value="{{ old('position', $job->title ?? '') }}">
            </div>

            <div class="col-md-12 mb-3">
                <label for="cover_letter" class="form-label">Thư xin việc</label>
                <textarea name="cover_letter" id="cover_letter" rows="6" class="form-control"
                          placeholder="Giới thiệu bản thân, kinh nghiệm, lý do phù hợp…">{{ old('cover_letter') }}</textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Gửi hồ sơ</button>
        <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-outline-secondary ms-2">Quay lại</a>
    </form>
</div>
@endsection
