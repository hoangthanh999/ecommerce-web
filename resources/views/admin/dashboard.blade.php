@extends('layout.admin')
@section('title', 'Dashboard')

@section('content')
    @if (session('success'))
        <div class="alert alert-success ">
            {{ session('success') }}
        </div>
    @endif

    <div class="p-4">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">📊 Dashboard</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <x-dashboard-card title="Tổng sản phẩm" :value="$totalProducts" color="from-purple-500 to-pink-500" />
            <x-dashboard-card title="Tổng đơn hàng" :value="$totalOrders" color="from-blue-500 to-indigo-500" />
            <x-dashboard-card title="Tổng khách hàng" :value="$totalCustomers" color="from-green-500 to-emerald-500" />
        </div>

        {{-- Sản phẩm mới nhất --}}
        <x-dashboard-section title="🛒 Sản phẩm mới nhất">
            <thead>
                <tr class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 text-sm uppercase">
                    <th class="px-6 py-3 text-left">Tên</th>
                    <th class="px-6 py-3 text-left">Giá</th>
                    <th class="px-6 py-3 text-left">Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($latestProducts as $product)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $product->proname }}</td>
                        <td class="px-6 py-4 text-red-600 font-semibold">{{ number_format($product->price) }}đ</td>
                        <td class="px-6 py-4">{{ $product->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </x-dashboard-section>

        {{-- Đơn hàng mới nhất --}}
        <x-dashboard-section title="📦 Đơn hàng mới nhất">
            <thead>
                <tr class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 text-sm uppercase">
                    <th class="px-6 py-3 text-left">Mã đơn</th>
                    <th class="px-6 py-3 text-left">Khách hàng</th>
                    <th class="px-6 py-3 text-left">Tổng tiền</th>
                    <th class="px-6 py-3 text-left">Ngày đặt</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($latestOrders as $order)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-blue-600">#{{ $order->id }}</td>
                        <td class="px-6 py-4">{{ $order->customer->fullname ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-green-600 font-semibold">{{ number_format($order->total) }}đ</td>
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </x-dashboard-section>
    </div>


    <script src="https://cdn.tailwindcss.com"></script>
@endsection
