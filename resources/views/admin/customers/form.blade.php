<div class="mb-3">
    <label for="fullname" class="form-label">Họ tên</label>
    <input type="text" name="fullname" class="form-control" value="{{ old('fullname', $customer->fullname ?? '') }}">
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Điện thoại</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone ?? '') }}">
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email ?? '') }}">
</div>

<div class="mb-3">
    <label for="address" class="form-label">Địa chỉ</label>
    <input type="text" name="address" class="form-control" value="{{ old('address', $customer->address ?? '') }}">
</div>

<div class="mb-3">
    <label for="dob" class="form-label">Ngày sinh</label>
    <input type="date" name="dob" class="form-control" value="{{ old('dob', $customer->dob ?? '') }}">
</div>

<div class="mb-3">
    <label for="gender" class="form-label">Giới tính</label>
    <select name="gender" class="form-select">
        <option value="">-- Chọn giới tính --</option>
        <option value="male" {{ old('gender', $customer->gender ?? '') == 'male' ? 'selected' : '' }}>Nam</option>
        <option value="female" {{ old('gender', $customer->gender ?? '') == 'female' ? 'selected' : '' }}>Nữ</option>
        <option value="other" {{ old('gender', $customer->gender ?? '') == 'other' ? 'selected' : '' }}>Khác</option>
    </select>
</div>
