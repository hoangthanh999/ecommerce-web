@extends('layout.admin')
@section('title', 'Hoang Thanh Hong')

@section('content')
    <h1>Thêm Thương Hiệu mới của Hoang Thanh Hong</h1>

    {{-- Hiển thị thông báo chung --}}
    <x-alert />

    <form action="{{ route('brand2.store') }}" method="POST" class="w-50 p-4 shadow" enctype="multipart/form-data">

        @csrf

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
            <input type="text" class="form-control" id="f-brandname" name="brandname" value="{{ old('brandname') }}">
            @error('brandname')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <label for="f-image" class="form-label">Ảnh</label>
        <input type="file" class="form-control" id="f-image" name="image">
        @error('image')
            <small class="text-danger">{{ $message }}</small>
        @enderror


        {{-- Mô tả --}}
        <div class="mb-3">
            <label for="f-des" class="form-label">Mô tả</label>
            <textarea name="description" id="f-des" class="form-control">{{ old('description') }}</textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <a href="{{ route('brand2.index') }}" class="btn btn-success">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
        <input type="submit" class="btn btn-primary" value="Lưu">
    </form>
@endsection
