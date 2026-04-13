@extends('layout.admin')
@section('title', 'Quản lý Thương hiệu')

@section('content')
    <h1>Quản lý Thương hiệu</h1>

    {{-- Tìm kiếm --}}
    <form class="mb-3 d-flex" method="GET" action="#">
        <input type="text" name="search" class="form-control me-2" placeholder="Tìm kiếm thương hiệu...">
        <button class="btn btn-primary" type="submit">Tìm</button>
    </form>

    {{-- Nút thêm mới --}}
    <a href="{{ route('brand2.create') }}" class="btn btn-success mb-3">+ Thêm thương hiệu</a>

    {{-- Bảng danh sách --}}
    <x-alert></x-alert>
    <div id="list">
        @include('admin.Brands-2.brand-list')
    </div>
    <x-modal></x-modal>
@endsection
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
<script src="{{ asset('js/modal.js') }}"></script>
<x-ajax-pagination></x-ajax-pagination>
