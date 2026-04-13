@extends('layout.admin')
@section('content')
    <div class="container mt-4">
        <h2>Cập nhật đơn hàng</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.orders.update', $order->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="customerid" class="form-label">Khách hàng</label>
                <select name="customerid" class="form-select" required>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->customerid }}"
                            {{ $order->customerid == $customer->customerid ? 'selected' : '' }}>
                            {{ $customer->fullname }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Ngày đặt</label>
                <input type="datetime-local" name="order_date" class="form-control"
                    value="{{ old('order_date', \Carbon\Carbon::parse($order->order_date)->format('Y-m-d\TH:i')) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select" required>
                    @foreach (['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tổng tiền</label>
                <input type="number" name="total" class="form-control" value="{{ $order->total }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phương thức thanh toán</label>
                <input type="text" name="payment_method" class="form-control" value="{{ $order->payment_method }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Địa chỉ giao hàng</label>
                <input type="text" name="shipping_address" class="form-control" value="{{ $order->shipping_address }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Ghi chú</label>
                <textarea name="note" class="form-control">{{ $order->note }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
@endsection
