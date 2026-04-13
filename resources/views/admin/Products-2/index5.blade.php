@extends('layout.admin')

@section('title', 'Danh sách sản phẩm')

@section('content')
    <h1>Danh sách sản phẩm của Hoàng Thanh Hồng</h1>
    <a href="{{ route('product2.create') }}" class="btn btn-primary mb-3">+ Thêm sản phẩm</a>
    <x-alert></x-alert>
    <div id="list">
        @include('admin.products-2.pro-list')
    </div>
    <x-modal></x-modal>
@endsection
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
<script src="{{ asset('js/modal.js') }}"></script>
<x-ajax-pagination></x-ajax-pagination>
