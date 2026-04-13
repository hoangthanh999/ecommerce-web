@extends('layout.admin')
@section('title', 'Hoang Thanh Hong')

@section('content')
    <h1>Cập Nhật Thương Hiệu của Hoang Thanh Hong</h1>

    {{-- Hiển thị thông báo chung --}}
    <x-alert />

    <form action="{{ route('brand2.update', $brand->id) }}" method="POST" class="w-50 p-4 shadow"
        enctype="multipart/form-data">

        @csrf
        @method('PUT') {{-- Laravel yêu cầu khi update --}}

        {{-- Hiển thị tất cả lỗi nếu có --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tên thương hiệu --}}
        <div class="mb-3">
            <label for="f-brandname" class="form-label">Tên Thương Hiệu</label>
            <input type="text" class="form-control" id="f-brandname" name="brandname"
                value="{{ old('brandname', $brand->brandname) }}" required>
            @error('brandname')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Ảnh hiện tại --}}
        <div class="mb-3">
            <label class="form-label">Ảnh hiện tại:</label><br>
            @if ($brand->image)
                <img src="{{ asset('storage/' . $brand->image) }}" alt="Ảnh hiện tại" width="120">
            @else
                <p>Không có ảnh</p>
            @endif
        </div>

        {{-- Chọn ảnh mới --}}
        <div class="mb-3">
            <label for="f-image" class="form-label">Chọn ảnh mới</label>
            <input type="file" class="form-control" id="f-image" name="image">
            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>


        {{-- Mô tả --}}
        <div class="mb-3">
            <label for="f-des" class="form-label">Mô tả</label>
            <textarea name="description" id="f-des" class="form-control">{{ old('description', $brand->description) }}</textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Nút hành động --}}
        <a href="{{ route('brand2.index') }}" class="btn btn-success">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
        <input type="submit" class="btn btn-primary" value="Lưu">
    </form>
@endsection
