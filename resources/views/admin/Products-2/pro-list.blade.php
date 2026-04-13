<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>STT</th>
            <th>Loại</th>
            <th>Thương Hiệu</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Ảnh</th>
            <th>Ảnh Phụ</th>
            <th>Hành Động</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($list as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->category->catename ?? 'N/A' }}</td>
                <td>{{ $item->brand->brandname ?? 'N/A' }}</td>
                <td>{{ $item->proname }}</td>
                <td>{{ number_format($item->price, 0, ',', '.') }}</td>

                {{-- Cột ảnh --}}
                <td>
                    {{-- Ảnh đại diện --}}
                    @if ($item->image)
                        <img src="{{ asset('storage/products/' . $item->image) }}" width="70" class="mb-1 d-block">
                    @else
                        <span class="d-block text-muted">Không có ảnh</span>
                    @endif


                </td>
                {{-- Ảnh phụ --}}
                <td>
                    @if ($item->images && $item->images->count())
                        @foreach ($item->images as $img)
                            <img src="{{ asset('storage/products/' . $img->filename) }}" width="50" class="me-1 mb-1">
                        @endforeach
                    @endif
                </td>



                {{-- Cột hành động --}}
                <td>
                    <a href="{{ route('product2.edit', $item->id) }}" class="btn btn-warning btn-sm">Sửa</a>

                    <button type="button" class="btn btn-danger btn-sm mx-1" data-bs-toggle="modal"
                        data-bs-target="#confirmdelete" data-info="{{ $item->proname }}"
                        data-action="{{ route('product2.delete', ['id' => $item->id]) }}">
                        Xóa
                    </button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>


<div class="d-flex">
    <select name="" id="" class="form-control pag-perpage" style="width: 80px;">
        <option value="5" data-url="{{ route('product2.index5') }}?perpage=5"
            {{ $perpage == 5 ? 'selected' : '' }}>
            5
        </option>
        <option value="10" data-url="{{ route('product2.index5') }}?perpage=10"
            {{ $perpage == 10 ? 'selected' : '' }}>
            10</option>
        <option value="15" data-url="{{ route('product2.index5') }}?perpage=15"
            {{ $perpage == 15 ? 'selected' : '' }}>
            15</option>
        <option value="100" data-url="{{ route('product2.index5') }}?perpage=100"
            {{ $perpage == 100 ? 'selected' : '' }}>100</option>
    </select>
    <div>
        {{ $list->appends(['perpage' => $perpage])->links('pagination::bootstrap-4') }}
    </div>
</div>
