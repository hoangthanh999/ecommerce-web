@extends('layout.admin')
@section('title', 'Sửa người dùng')

@section('content')
    <h3>Sửa người dùng</h3>

    @if (session('message'))
        <div class="alert alert-danger">{{ session('message') }}</div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="post" class="w-50 p-4 shadow">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $item)
                    {{ $item }} <br>
                @endforeach
            </div>
        @endif

        <label>Họ tên</label>
        <input type="text" name="fullname" class="form-control mb-2" value="{{ old('fullname', $user->fullname) }}">

        <label>Username</label>
        <input type="text" name="username" class="form-control mb-2" value="{{ old('username', $user->username) }}">

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-2" value="{{ old('email', $user->email) }}">

        <label>Vai trò</label>
        <select name="role" class="form-control mb-3">
            <option value="1" {{ old('role', $user->role) == 1 ? 'selected' : '' }}>Admin</option>
            <option value="0" {{ old('role', $user->role) == 0 ? 'selected' : '' }}>User</option>
        </select>

        <a href="{{ route('users.index') }}" class="btn btn-secondary">&larr; Quay lại</a>
        <input type="submit" value="Cập nhật" class="btn btn-primary">
    </form>
@endsection
