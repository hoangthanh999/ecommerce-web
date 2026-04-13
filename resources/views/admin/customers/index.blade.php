@extends('layout.admin')

@section('content')
    <div class="container">
        <h1 class="mb-4">Quản Lý khách hàng</h1>

        {{-- Thông báo thành công --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Nút thêm khách hàng --}}
        <div class="mb-3">
            <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
                + Thêm khách hàng
            </a>
        </div>

        {{-- Bảng danh sách khách hàng --}}

        <div id="list">
            @include('admin.customers.customers-list')
        </div>

        {{-- Modal --}}
        <x-modal></x-modal>

    </div>
@endsection
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
<script src="{{ asset('js/modal.js') }}"></script>
<x-ajax-pagination></x-ajax-pagination>

