@extends('layout.client')

@section('title', 'Tìm kiếm: ' . $keyword)

@section('content')
    <div class="container py-5">
        <h2>Kết quả tìm kiếm cho: <em>{{ $keyword }}</em></h2>

        @if ($products->isEmpty())
            <p>Không tìm thấy sản phẩm nào phù hợp.</p>
        @else
            <div class="row">
                @foreach ($products as $product)
                    <div class="col-md-3 col-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <a href="{{ route('product.detail', $product->id) }}">
                                <img src="{{ asset('storage/products/' . $product->image) }}" class="card-img-top"
                                    style="height:180px; object-fit:cover;" alt="{{ $product->proname }}">
                            </a>
                            <div class="card-body">
                                <h6 class="card-title">
                                    <a class="text-dark text-decoration-none"
                                        href="{{ route('product.detail', $product->id) }}">
                                        {{ Str::limit($product->proname, 40) }}
                                    </a>
                                </h6>
                                <p class="text-danger fw-bold">{{ number_format($product->price) }}₫</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center">
                {{ $products->appends(['keyword' => $keyword])->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
