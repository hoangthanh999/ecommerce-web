@extends('layout.client')
@section('title', 'Giỏ hàng')
@section('content')
    <div class="container py-5">
        <h2>Giỏ hàng của bạn</h2>

        @if ($cart)
            <table class="table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ number_format($item['price']) }}₫</td>
                            <td>
                                <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                        style="width:60px">
                                    <button class="btn btn-sm btn-outline-secondary">Cập nhật</button>
                                </form>
                            </td>
                            <td>{{ number_format($item['subtotal']) }}₫</td>
                            <td>
                                <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h4>Tổng: {{ number_format($total) }}₫</h4>

            <hr>
            <h3>Thông tin khách hàng</h3>
            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                <div class="mb-3"><input type="text" name="fullname" class="form-control" placeholder="Họ tên"
                        required></div>
                <div class="mb-3"><input type="text" name="phone" class="form-control" placeholder="Điện thoại"
                        required></div>
                <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <textarea name="address" class="form-control" placeholder="Địa chỉ" required></textarea>
                </div>
                <button class="btn btn-success">Xác nhận đặt hàng</button>
            </form>
        @else
            <p>Giỏ hàng trống.</p>
        @endif
    </div>
@endsection
