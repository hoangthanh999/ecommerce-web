@extends('layout.admin')
@section('title', 'Sửa Banner')

@section('content')
    <div class="container mt-4">
        <h2>Sửa Banner</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Tiêu đề</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title) }}">
            </div>

            <div class="mb-3">
                <label>Tiêu đề phụ</label>
                <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $banner->subtitle) }}">
            </div>

            <div class="mb-3">
                <label>Liên kết</label>
                <input type="text" name="link" class="form-control" value="{{ old('link', $banner->link) }}">
            </div>

            <div class="mb-3">
                <label>Vị trí</label>
                <select name="position" class="form-control">
                    @foreach (['home_top', 'home_bottom', 'sidebar'] as $pos)
                        <option value="{{ $pos }}"
                            {{ old('position', $banner->position) == $pos ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $pos)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Thứ tự</label>
                <input type="number" name="order" class="form-control" value="{{ old('order', $banner->order) }}">
            </div>

            <div class="mb-3">
                <label>Ảnh hiện tại</label><br>
                <img src="{{ asset($banner->image) }}" width="150" class="mb-2"><br>
                <label>Chọn ảnh mới (nếu cần thay)</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="is_active" class="form-check-input" id="is_active"
                    {{ old('is_active', $banner->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Hiển thị</label>
            </div>

            <button type="submit" class="btn btn-success">Cập nhật</button>
        </form>
    </div>
@endsection
