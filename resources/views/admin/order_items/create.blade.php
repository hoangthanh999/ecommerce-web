@extends('layout.admin')
@section('title', 'Thêm chi tiết đơn hàng')

@section('content')
    <div class="container mt-4">
        <h2>Thêm chi tiết đơn hàng</h2>
        <form action="{{ route('admin.order-items.store') }}" method="POST">
            @csrf
            @include('admin.order_items.form')
        </form>
    </div>
@endsection
