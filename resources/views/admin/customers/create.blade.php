@extends('layout.admin')
@section('title', 'Thêm khách hàng')

@section('content')
    <h1 class="mb-4">Thêm khách hàng mới</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.customers.store') }}">
        @csrf
        @include('admin.customers.form')
        <button type="submit" class="btn btn-success">Lưu</button>
    </form>
@endsection
