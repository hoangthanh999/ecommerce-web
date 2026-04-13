@extends('layout.admin')
@section('title', 'Quản lý Banner')

@section('content')
    <div class="container mt-4">
        <h2>Danh sách Banner</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary mb-3">+ Thêm Banner</a>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Ảnh</th>
                    <th>Tiêu đề</th>
                    <th>Vị trí</th>
                    <th>Thứ tự</th>
                    <th>Hiển thị</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($banners as $banner)
                    <tr>
                        <td><img src="{{ asset($banner->image) }}" width="100"></td>
                        <td>{{ $banner->title }}</td>
                        <td>{{ $banner->position }}</td>
                        <td>{{ $banner->order }}</td>
                        <td>{{ $banner->is_active ? '✔️' : '❌' }}</td>
                        <td>
                            <a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                            <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST"
                                style="display:inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $banners->links('pagination::bootstrap-4') }}
    </div>
@endsection
