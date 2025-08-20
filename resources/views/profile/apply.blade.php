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

        <div class="mb-3">
            <label for="cover_letter" class="form-label">Thư xin việc</label>
            <textarea
                name="cover_letter"
                id="cover_letter"
                rows="6"
                class="form-control"
                placeholder="Giới thiệu bản thân, kinh nghiệm, lý do phù hợp…"
            >{{ old('cover_letter') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Gửi hồ sơ</button>
        <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-outline-secondary ms-2">Quay lại</a>
    </form>
</div>
@endsection
