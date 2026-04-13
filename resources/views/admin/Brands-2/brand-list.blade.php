@php use Illuminate\Support\Str; @endphp
<style>
    .description-cell {
        position: relative;
        cursor: pointer;
    }

    .description-cell .full-text {
        display: none;
    }

    .description-cell:hover .short-text {
        display: none;
    }

    .description-cell:hover .full-text {
        display: block;
        white-space: normal;
    }
</style>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th style="width: 60px;">STT</th>
            <th>Tên thương hiệu</th>
            <th>Ảnh</th>
            <th>Mô tả</th>
            <th style="width: 250px;">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($list as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->brandname }}</td>
                <td>
                    @if ($item->image)
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->brandname }}" width="60">
                        </div>
                    @else
                        <span class="text-muted">Không có ảnh</span>
                    @endif
                </td>
                <td class="description-cell">
                    <div class="short-text">{{ Str::words($item->description, 5, '...') }}</div>
                    <div class="full-text">{{ $item->description }}</div>
                </td>

                <td>
                    <div class="d-flex">
                        <a href="{{ route('brand2.edit', $item->id) }}" class="btn btn-warning">Sửa</a>
                        <button type="button" class="btn btn-primary mx-1" data-bs-toggle="modal"
                            data-bs-target="#confirmdelete" data-info="{{ $item->brandname }}"
                            data-action="{{ route('brand2.delete', ['id' => $item->id]) }}">
                            Xóa (modal)
                        </button>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>




<div class="d-flex justify-content-between align-items-center mt-3">

    <select name="" id="" class="form-control pag-perpage" style="width: 80px;">
        <option value="5" data-url="{{ route('brand2.index') }}?perpage=5" {{ $perpage == 5 ? 'selected' : '' }}>5
        </option>
        <option value="10" data-url="{{ route('brand2.index') }}?perpage=10"
            {{ $perpage == 10 ? 'selected' : '' }}>
            10</option>
        <option value="15" data-url="{{ route('brand2.index') }}?perpage=15"
            {{ $perpage == 15 ? 'selected' : '' }}>
            15</option>
        <option value="100" data-url="{{ route('brand2.index') }}?perpage=100"
            {{ $perpage == 100 ? 'selected' : '' }}>100</option>
    </select>

    <div>
        {{ $list->appends(['perpage' => $perpage])->links('pagination::bootstrap-4') }}
    </div>
</div>
