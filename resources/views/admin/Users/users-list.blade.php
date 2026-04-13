<table class="table table-bordered">
    <thead>
        <tr>
            <th>STT</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>Username</th>
            <th>Vai trò</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $key => $user)
            <tr>
                <td>{{ ($users->currentPage() - 1) * $users->perPage() + $key + 1 }}</td>
                <td>{{ $user->fullname }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->role == 1 ? 'Admin' : 'User' }}</td>
                <td>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                        data-bs-target="#confirmdelete" data-info="{{ $user->fullname }}"
                        data-action="{{ route('users.destroy', ['id' => $user->id]) }}">
                        Xoá (modal)
                    </button>
                    <form action="{{ route('admin.users.reset-password', $user->id) }}" method="POST"
                        style="display:inline-block;"
                        onsubmit="return confirm('Bạn có chắc muốn đặt lại mật khẩu cho {{ $user->fullname }}?');">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Đặt lại mật khẩu</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<div class="d-flex">
    <select name="" id="" class="form-control pag-perpage" style="width: 80px;">
        <option value="5" data-url="{{ route('users.index') }}?perpage=5" {{ $perpage == 5 ? 'selected' : '' }}>
            5
        </option>
        <option value="10" data-url="{{ route('users.index') }}?perpage=10"
            {{ $perpage == 10 ? 'selected' : '' }}>
            10</option>
        <option value="15" data-url="{{ route('users.index') }}?perpage=15"
            {{ $perpage == 15 ? 'selected' : '' }}>
            15</option>
        <option value="100" data-url="{{ route('users.index') }}?perpage=100"
            {{ $perpage == 100 ? 'selected' : '' }}>100</option>
    </select>
    <div>
        {{ $users->appends(['perpage' => $perpage])->links('pagination::bootstrap-4') }}
    </div>
</div>
