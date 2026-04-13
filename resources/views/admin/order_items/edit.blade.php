@extends('layout.admin')
@section('title', 'Sửa chi tiết đơn hàng')

@section('content')
    <div class="container mt-4">
        <h2>Sửa chi tiết đơn hàng</h2>
        <form action="{{ route('admin.order-items.update', $order_item->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.order_items.form', ['order_item' => $order_item])
        </form>
    </div>
@endsection
