@extends('layout.admin')
@section('title', 'Danh sách đơn hàng')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Danh sách đơn hàng</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('admin.orders.create') }}" class="btn btn-primary mb-3">+ Tạo đơn hàng</a>

        {{-- PHẢI đặt div này để làm AJAX reload --}}
        <div id="list">
            @include('admin.orders.order-list')
        </div>
    </div>
    <x-modal></x-modal>
@endsection
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
<script src="{{ asset('js/modal.js') }}"></script>
<x-ajax-pagination></x-ajax-pagination>
