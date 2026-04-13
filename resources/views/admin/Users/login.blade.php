<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Đăng nhập hệ thống</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>

    <div class="container mt-3">
        <form action="{{ route('ad.loginpost') }}" method="POST" class="mx-auto shadow-lg p-4 w-50 bg-light">
            @csrf
            <h2>Đăng nhập hệ thống</h2>

            {{-- Hiển thị thông báo flash lỗi --}}
            @if (session('message'))
                <div class="alert alert-danger">{{ session('message') }}</div>
            @endif

            {{-- Hiển thị lỗi validate --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-3 mt-3">
                <label for="f-username">Email</label>
                <input type="text" class="form-control" id="f-username" placeholder="Nhập email" name="email"
                    value="{{ old('email') }}">
            </div>

            <div class="mb-3">
                <label for="f-password">Mật khẩu</label>
                <input type="password" class="form-control" id="f-password" placeholder="Nhập mật khẩu" name="password">
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
            <div class="mt-2">
                <a href="{{ route('password.request') }}">Quên mật khẩu?</a>
            </div>
            <div class="mt-2">
                <a href="{{ route('users1.create') }}">Chưa có tài khoản? Đăng ký ngay</a>
            </div>
        </form>
    </div>
</body>

</html>
