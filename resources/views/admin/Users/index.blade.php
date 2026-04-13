@extends('layout.admin')

@section('title', 'Danh sách người dùng')

@section('content')
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <script src="{{ asset('js/modal.js') }}"></script>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <x-ajax-pagination></x-ajax-pagination>
    <h1>Danh sách người dùng</h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">&plus; Thêm người dùng</a>

    <x-alert></x-alert>

    <div id="list">
        @include('admin.users.users-list')
    </div>

    <x-modal></x-modal>

@endsection
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
<script src="{{ asset('js/modal.js') }}"></script>
<x-ajax-pagination></x-ajax-pagination>
