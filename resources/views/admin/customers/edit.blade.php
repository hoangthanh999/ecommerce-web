@extends('layout.admin')
@section('title', 'Chỉnh sửa khách hàng')

@section('content')
    <h1 class="mb-4">Chỉnh sửa khách hàng</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.customers.update', $customer->customerid) }}">
        @csrf @method('PUT')
        @include('admin.customers.form', ['customer' => $customer])
        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
@endsection
