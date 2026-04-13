@extends('layout.admin')
@section('title', 'Chi tiết đơn hàng')

@section('content')
    <div class="container mt-4">
        <h2>Chi tiết đơn hàng</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('admin.order-items.create') }}" class="btn btn-primary mb-3">+ Thêm</a>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Đơn hàng</th>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Giá</th>
                    <th>Tổng</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>#{{ $item->order->id ?? 'N/A' }}</td>

                        <td>{{ $item->product->proname ?? 'N/A' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price) }} đ</td>
                        <td>{{ number_format($item->total_price) }} đ</td>
                        <td>
                            <a href="{{ route('admin.order-items.edit', $item->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                            <form action="{{ route('admin.order-items.destroy', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Xóa mục này?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $items->links('pagination::bootstrap-4') }}
    </div>
@endsection
