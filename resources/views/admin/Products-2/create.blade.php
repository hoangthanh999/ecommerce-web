@extends('layout.admin')
@section('title', 'Hoang Thanh Hong')

@section('content')
    <h1 class="mb-4">Thêm sản phẩm mới</h1>

    <x-alert></x-alert>

    {{-- Hiển thị tất cả lỗi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product2.store') }}" method="POST" enctype="multipart/form-data" class="w-50 p-4 shadow">

        @csrf

        {{-- Tên sản phẩm --}}
        <div class="mb-3">
            <label for="proname" class="form-label">Tên sản phẩm:</label>
            <input type="text" id="proname" name="proname" class="form-control" value="{{ old('proname') }}">
            @error('proname')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Giá --}}
        <div class="mb-3">
            <label for="price" class="form-label">Giá:</label>
            <input type="number" id="price" name="price" class="form-control" value="{{ old('price') }}">
            @error('price')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Mô tả --}}
        <div class="mb-3">
            <label for="description" class="form-label">Mô tả sản phẩm:</label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Danh mục --}}
        <div class="mb-3">
            <label for="cateid" class="form-label">Danh mục:</label>
            <select id="cateid" name="cateid" class="form-select">
                <option value="">-- Chọn danh mục --</option>
                @foreach ($categories as $cate)
                    <option value="{{ $cate->cateid }}" {{ old('cateid') == $cate->cateid ? 'selected' : '' }}>
                        {{ $cate->catename }}
                    </option>
                @endforeach
            </select>
            @error('cateid')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Thương hiệu --}}
        <div class="mb-3">
            <label for="brandid" class="form-label">Thương hiệu:</label>
            <select id="brandid" name="brandid" class="form-select">
                <option value="">-- Không chọn --</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brandid') == $brand->id ? 'selected' : '' }}>
                        {{ $brand->brandname }}
                    </option>
                @endforeach
            </select>
            @error('brandid')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            {{-- Ảnh đại diện chính --}}
            <label for="image" class="form-label">Ảnh đại diện</label>
            <input type="file" name="image" class="form-control">

            {{-- Ảnh chi tiết (nhiều ảnh) --}}
            <label for="images" class="form-label mt-3">Ảnh chi tiết (nhiều ảnh)</label>
            <input type="file" name="images[]" multiple class="form-control">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        {{-- Nút hành động --}}
        <div class="mt-4">
            <a href="{{ route('product2.index5') }}" class="btn btn-success">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
            <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
        </div>
    </form>
@endsection
