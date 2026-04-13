@extends('layout.admin')

@section('title', 'Hoang Thanh Hong')

@section('content')
    <h1>Danh sách loại sản phẩm của Hoàng Thanh Hồng</h1>

    <a href="{{ route('cate2.create') }}" class="btn btn-primary">&plus;
        Thêm
    </a>
    <x-alert></x-alert>

    <div id="list">
        @include('admin.categories-2.cate-list')
    </div>
    <x-modal></x-modal>

@endsection
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
<script src="{{ asset('js/modal.js') }}"></script>
<x-ajax-pagination></x-ajax-pagination>
