@extends('layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <h3 class="text-primary mb-4">Thêm Khóa Học Mới</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf <div class="mb-3">
            <label class="form-label fw-bold">Tên khóa học</label>
            <input type="text" name="name" class="form-control" placeholder="Nhập tên khóa học..." value="{{ old('name') }}">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Giá (VNĐ)</label>
                <input type="number" name="price" class="form-control" placeholder="Ví dụ: 500000" value="{{ old('price') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="draft">Bản nháp (Draft)</option>
                    <option value="published">Công khai (Published)</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Mô tả khóa học</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Mô tả nội dung khóa học...">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Ảnh khóa học</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-4">Lưu khóa học</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary px-4">Hủy bỏ</a>
        </div>
    </form>
</div>
@endsection