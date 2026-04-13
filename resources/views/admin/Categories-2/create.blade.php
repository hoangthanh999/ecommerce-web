@extends('layout.admin')
@section('title', 'Thêm loại sản phẩm')

@section('content')
    <h3 class="mb-3">Thêm loại sản phẩm (Eloquent ORM)</h3>

    <x-alert />

    <form action="{{ route('cate2.store') }}" method="POST" class="w-50 p-4 shadow" enctype="multipart/form-data">
        @csrf

        {{-- Hiển thị lỗi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tên danh mục --}}
        <div class="mb-3">
            <label for="f-catename" class="form-label fw-bold">Tên loại sản phẩm</label>
            <input type="text" name="catename" id="f-catename" value="{{ old('catename') }}" class="form-control"
                required>
        </div>

        {{-- Mô tả --}}
        <div class="mb-3">
            <label for="f-des" class="form-label fw-bold">Mô tả</label>
            <textarea name="description" id="f-des" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        {{-- Ảnh đại diện --}}
        <div class="mb-3">
            <label for="f-image" class="form-label fw-bold">Ảnh đại diện</label>
            <input type="file" name="image" id="f-image" class="form-control">
            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Nút --}}
        <div class="mt-3">
            <a href="{{ route('cate2.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Lưu
            </button>
        </div>
    </form>
@endsection
