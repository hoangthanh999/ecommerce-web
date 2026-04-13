<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng ký người dùng</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background-color: #f2f4f7;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background-color: #fff;
            margin: 40px auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .form-label {
            font-weight: bold;
            margin-bottom: 6px;
            display: inline-block;
        }

        .form-control,
        .form-select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 15px;
            transition: border-color 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #007bff;
            outline: none;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-weight: bold;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
            width: 100%;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
            margin-top: 10px;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .alert {
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #842029;
        }

        .alert-info {
            background-color: #cff4fc;
            color: #055160;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Đăng ký người dùng mới</h2>

        {{-- Hiển thị thông báo nếu có --}}
        @if (session('message'))
            <div class="alert alert-info">{{ session('message') }}</div>
        @endif

        {{-- Hiển thị lỗi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users1.store') }}" method="POST">
            @csrf

            <label for="fullname" class="form-label">Họ tên</label>
            <input type="text" class="form-control" id="fullname" name="fullname" value="{{ old('fullname') }}"
                required>

            <label for="username" class="form-label">Tên đăng nhập</label>
            <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}"
                required>

            <label for="email" class="form-label">Địa chỉ Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                required>

            <label for="password" class="form-label">Mật khẩu</label>
            <input type="password" class="form-control" id="password" name="password" required>


            <input type="hidden" name="role" value="1">


            <button type="submit" class="btn btn-primary">Đăng ký</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Quay lại danh sách</a>
        </form>
    </div>
</body>

</html>
