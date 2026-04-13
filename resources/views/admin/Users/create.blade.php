@extends('layout.admin')
@section('title', 'Thêm người dùng')

@section('content')
    <h3>Thêm người dùng</h3>

    @if (session('message'))
        <div class="alert alert-danger">{{ session('message') }}</div>
    @endif

    <form action="{{ route('users.store') }}" method="post" class="w-50 p-4 shadow">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $item)
                    {{ $item }} <br>
                @endforeach
            </div>
        @endif

        <label>Họ tên</label>
        <input type="text" name="fullname" class="form-control mb-2" value="{{ old('fullname') }}">

        <label>Username</label>
        <input type="text" name="username" class="form-control mb-2" value="{{ old('username') }}">

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-2" value="{{ old('email') }}">

        <label>Mật khẩu</label>
        <input type="password" name="password" class="form-control mb-2">

        <label>Vai trò</label>
        <select name="role" class="form-control mb-3">
            <option value="1" {{ old('role') == 1 ? 'selected' : '' }}>Admin</option>
            <option value="0" {{ old('role') == 0 ? 'selected' : '' }}>User</option>
        </select>

        <a href="{{ route('users.index') }}" class="btn btn-secondary">&larr; Quay lại</a>
        <input type="submit" value="Thêm mới" class="btn btn-primary">
    </form>
@endsection
