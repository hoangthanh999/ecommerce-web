<h2>Quên mật khẩu</h2>
@if (session('success'))
    <p class="text-success">{{ session('success') }}</p>
@endif
<form action="{{ route('password.email') }}" method="POST">
    @csrf
    <input type="email" name="email" placeholder="Nhập email" required>
    <button type="submit">Gửi liên kết đặt lại mật khẩu</button>
</form>
