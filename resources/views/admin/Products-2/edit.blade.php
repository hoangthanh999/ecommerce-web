@extends('layout.admin')

@section('title', 'Chỉnh sửa sản phẩm')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Chỉnh sửa sản phẩm: <strong>{{ $product->proname }}</strong></h1>
        <x-alert></x-alert>

        <form action="{{ route('product2.update', ['id' => $product->id]) }}" method="POST" enctype="multipart/form-data"
            class="bg-white p-4 rounded shadow-sm w-75">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Đã có lỗi xảy ra:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tên sản phẩm --}}
            <div class="mb-3">
                <label for="proname" class="form-label">Tên sản phẩm</label>
                <input type="text" class="form-control @error('proname') is-invalid @enderror" id="proname"
                    name="proname" placeholder="Nhập tên sản phẩm" value="{{ old('proname', $product->proname) }}" required>
                @error('proname')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Giá --}}
            <div class="mb-3">
                <label for="price" class="form-label">Giá</label>
                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price"
                    name="price" placeholder="Nhập giá" value="{{ old('price', $product->price) }}" required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            {{-- Mô tả --}}
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả sản phẩm</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                    rows="5" placeholder="Nhập mô tả chi tiết sản phẩm">{{ old('description', $product->description ?? '') }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Danh mục --}}
            <div class="mb-3">
                <label for="cateid" class="form-label">Danh mục</label>
                <select class="form-select @error('cateid') is-invalid @enderror" id="cateid" name="cateid" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->cateid }}"
                            {{ old('cateid', $product->cateid) == $category->cateid ? 'selected' : '' }}>
                            {{ $category->catename }}
                        </option>
                    @endforeach
                </select>
                @error('cateid')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Thương hiệu --}}
            <div class="mb-3">
                <label for="brandid" class="form-label">Thương hiệu</label>
                <select class="form-select @error('brandid') is-invalid @enderror" id="brandid" name="brandid">
                    <option value="">-- Không chọn --</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ old('brandid', $product->brandid) == $brand->id ? 'selected' : '' }}>
                            {{ $brand->brandname }}
                        </option>
                    @endforeach
                </select>
                @error('brandid')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Ảnh sản phẩm --}}
            {{-- Ảnh sản phẩm --}}
            <div class="mb-3">
                {{-- Hiển thị ảnh đại diện --}}
                @if ($product->image)
                    <p>Ảnh đại diện hiện tại:</p>
                    <img src="{{ asset('storage/products/' . $product->image) }}" width="150">
                @endif

                {{-- Hiển thị ảnh chi tiết --}}
                @if ($product->images->count())
                    <p class="mt-3">Ảnh chi tiết hiện tại:</p>
                    @foreach ($product->images as $img)
                        <img src="{{ asset('storage/products/' . $img->filename) }}" width="120" class="me-2 mb-2">
                    @endforeach
                @endif

                {{-- Upload ảnh mới --}}
                <label for="image" class="form-label mt-3">Cập nhật ảnh đại diện mới</label>
                <input type="file" name="image" class="form-control">

                <label for="images" class="form-label mt-3">Thêm ảnh chi tiết mới (có thể chọn nhiều)</label>
                <input type="file" name="images[]" multiple class="form-control">

                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('product2.index5') }}" class="btn btn-success">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
            </div>
        </form>
    </div>
@endsection
