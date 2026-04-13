<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th></th> {{-- icon expand/collapse --}}
            <th>ID</th>
            <th>Khách hàng</th>
            <th>Ngày đặt</th>
            <th>Trạng thái</th>
            <th>Tổng tiền</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($orders as $order)
            {{-- Main row --}}
            <tr class="table-clickable" data-bs-toggle="collapse" data-bs-target="#details-{{ $order->id }}"
                aria-expanded="false" style="cursor: pointer;">
                <td class="text-center align-middle">
                    <i class="fas fa-chevron-down"></i>
                </td>
                <td>{{ $order->id }}</td>
                <td>{{ $order->customer->fullname ?? 'N/A' }}</td>
                <td>{{ $order->order_date }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ number_format($order->total) }} đ</td>
                <td>
                    <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                    <button type="button" class="btn btn-danger btn-sm mx-1" data-bs-toggle="modal"
                        data-bs-target="#confirmdelete" data-info="Đơn Hàng: #{{ $order->id }}"
                        data-action="{{ route('admin.orders.destroy', $order->id) }}">
                        Xóa
                    </button>
                </td>
            </tr>

            {{-- Detail row (collapsed) --}}
            <tr>
                <td colspan="7" class="p-0 border-0">
                    <div id="details-{{ $order->id }}" class="collapse details-container">

                        {{-- Dòng tiêu đề với class mới --}}
                        <div class="details-header text-center py-2">
                            <strong>CHI TIẾT ĐƠN HÀNG</strong>
                        </div>

                        {{-- Container nhỏ gọn --}}
                        <div class="mx-auto" style="max-width: 90%;">
                            <table class="table table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>SP ID</th>
                                        <th>Sản phẩm</th>
                                        <th>SL</th>
                                        <th>Đơn giá</th>
                                        <th>Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->orderItems as $item)
                                        <tr>
                                            <td>{{ $item->product_id }}</td>
                                            <td>{{ $item->product->proname ?? 'N/A' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ number_format($item->price) }} đ</td>
                                            <td>{{ number_format($item->total_price) }} đ</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>


{{-- Dropdown chọn perpage --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <select class="form-control pag-perpage" style="width: 100px;">
        <option value="10" data-url="{{ route('admin.orders.index', ['perpage' => 5]) }}"
            {{ $perpage == 5 ? 'selected' : '' }}>5</option>
        <option value="10" data-url="{{ route('admin.orders.index', ['perpage' => 10]) }}"
            {{ $perpage == 10 ? 'selected' : '' }}>10</option>
        <option value="20" data-url="{{ route('admin.orders.index', ['perpage' => 20]) }}"
            {{ $perpage == 20 ? 'selected' : '' }}>20</option>
        <option value="50" data-url="{{ route('admin.orders.index', ['perpage' => 50]) }}"
            {{ $perpage == 50 ? 'selected' : '' }}>50</option>
    </select>
</div>

{{-- Phân trang --}}
<div class="d-flex justify-content-center mt-3">
    {{ $orders->appends(['perpage' => $perpage])->links('pagination::bootstrap-4') }}
</div>
