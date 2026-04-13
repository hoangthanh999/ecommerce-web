@extends('layout.admin')
@section('title', 'Sửa loại sản phẩm')

@section('content')
    <h3 class="mb-3">Cập nhật loại sản phẩm</h3>

    @if (session('message'))
        <div class="alert alert-info">{{ session('message') }}</div>
    @endif

    <form action="{{ route('cate2.update', $category->cateid) }}" method="post" class="w-50 p-4 shadow"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Hiển thị lỗi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $item)
                    {{ $item }} <br>
                @endforeach
            </div>
        @endif

        {{-- Tên loại sản phẩm --}}
        <div class="mb-3">
            <label for="f-catename" class="form-label fw-bold">Tên Loại Sản Phẩm</label>
            <input type="text" name="catename" id="f-catename" class="form-control"
                value="{{ old('catename', $category->catename) }}" required>
        </div>

        {{-- Mô tả --}}
        <div class="mb-3">
            <label for="f-description" class="form-label fw-bold">Mô tả</label>
            <textarea name="description" id="f-description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
        </div>

        {{-- Ảnh hiện tại --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Ảnh hiện tại:</label><br>
            @if ($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="Ảnh hiện tại" width="120">
            @else
                <p>Không có ảnh</p>
            @endif
        </div>

        {{-- Chọn ảnh mới --}}
        <div class="mb-3">
            <label for="f-image" class="form-label fw-bold">Chọn ảnh mới</label>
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
