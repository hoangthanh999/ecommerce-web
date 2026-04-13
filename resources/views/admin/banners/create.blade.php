@extends('layout.admin')
@section('title', 'Thêm Banner')

@section('content')
    <div class="container mt-4">
        <h2>Thêm Banner</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Tiêu đề</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}">
            </div>

            <div class="mb-3">
                <label>Tiêu đề phụ</label>
                <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}">
            </div>

            <div class="mb-3">
                <label>Liên kết</label>
                <input type="text" name="link" class="form-control" value="{{ old('link') }}">
            </div>

            <div class="mb-3">
                <label>Vị trí</label>
                <select name="position" class="form-control">
                    @foreach (['home_top', 'home_bottom', 'sidebar'] as $pos)
                        <option value="{{ $pos }}" {{ old('position') == $pos ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $pos)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Thứ tự</label>
                <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}">
            </div>

            <div class="mb-3">
                <label>Ảnh banner</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="is_active" class="form-check-input" id="is_active" checked>
                <label class="form-check-label" for="is_active">Hiển thị</label>
            </div>

            <button type="submit" class="btn btn-success">Lưu</button>
        </form>
    </div>
@endsection
