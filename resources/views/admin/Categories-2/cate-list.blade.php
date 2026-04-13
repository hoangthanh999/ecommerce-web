<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>STT</th>
            <th>Tên Loại</th>
            <th>Ảnh</th>
            <th>Mô tả</th> <!-- ✅ Thêm cột mô tả -->
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($list as $key => $item)
            <tr>
                <td>{{ ($list->currentPage() - 1) * $list->perPage() + $key + 1 }}</td>
                <td>{{ $item->catename }}
                    <button class="btn btn-sm btn-link" data-bs-toggle="collapse" data-bs-target="#r{{ $loop->index }}"
                        aria-expanded="false" aria-controls="r{{ $loop->index }}">
                        🔽
                    </button>
                </td>
                <td>
                    @if ($item->image)
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->catename }}" width="60">
                        </div>
                    @else
                        <span class="text-muted">Không có ảnh</span>
                    @endif
                </td>

                <td>{{ $item->description }}</td> <!-- ✅ Hiển thị mô tả -->

                <td>
                    <a href="{{ route('cate2.edit', $item->cateid) }}" class="btn btn-warning">Sửa</a>
                    <form action="{{ route('cate2.destroy', $item->cateid) }}" method="post" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <input type="submit" value="Xóa" class="btn btn-danger mx-1">
                    </form>

                    <button type="button" class="btn btn-primary mx-1" data-bs-toggle="modal"
                        data-bs-target="#confirmdelete" data-info="{{ $item->catename }}"
                        data-action="{{ route('cate2.destroy', ['id' => $item->cateid]) }}">
                        Xóa(modal)
                    </button>
                </td>
            </tr>

            <!-- Hàng collapse -->
            <tr id="r{{ $loop->index }}" class="collapse">
                <td colspan="5">
                    <ul>
                        Các sản phẩm thuộc loại {{ $item->catename }}:
                        @foreach ($item->products as $pro)
                            <li>{{ $pro->proname }}</li>
                        @endforeach
                    </ul>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>



<div class="d-flex justify-content-between align-items-center mt-3">

    <select name="" id="" class="form-control pag-perpage" style="width: 80px;">
        <option value="5" data-url="{{ route('cate2.index') }}?perpage=5" {{ $perpage == 5 ? 'selected' : '' }}>
            5
        </option>
        <option value="10" data-url="{{ route('cate2.index') }}?perpage=10"
            {{ $perpage == 10 ? 'selected' : '' }}>
            10</option>
        <option value="15" data-url="{{ route('cate2.index') }}?perpage=15"
            {{ $perpage == 15 ? 'selected' : '' }}>
            15</option>
        <option value="100" data-url="{{ route('cate2.index') }}?perpage=100"
            {{ $perpage == 100 ? 'selected' : '' }}>100</option>
    </select>

    <div>
        {{ $list->appends(['perpage' => $perpage])->links('pagination::bootstrap-4') }}
    </div>
</div>
