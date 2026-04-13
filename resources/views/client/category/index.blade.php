@extends('layout.client')

@section('title', $category->catename)
@section('breadcrumb')
    @include('client.partials.breadcrumb', ['category' => $category])
@endsection
@section('content')
    <div class="container py-5">
        <h2 class="mb-4">Danh mục: {{ $category->catename }}</h2>
        <p class="text-muted">Có {{ $category->products_count }} sản phẩm</p>

        @if ($products->isEmpty())
            <p>Chưa có sản phẩm nào trong danh mục này.</p>
        @else
            <div class="row">
                @foreach ($products as $product)
                    <div class="col-md-3 col-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            {{-- Ảnh + link đến detail --}}
                            <a href="{{ route('product.detail', $product->id) }}">
                                <img src="{{ asset('storage/products/' . $product->image) }}" class="card-img-top"
                                    style="height:180px; object-fit:cover;" alt="{{ $product->proname }}">
                            </a>

                            <div class="card-body d-flex flex-column">
                                {{-- Tên + giá --}}
                                <h6 class="card-title mb-2">
                                    <a class="text-dark text-decoration-none"
                                        href="{{ route('product.detail', $product->id) }}">
                                        {{ Str::limit($product->proname, 40) }}
                                    </a>
                                </h6>
                                <p class="text-danger fw-bold mb-3">{{ number_format($product->price) }}₫</p>

                                {{-- Form “Thêm vào giỏ” --}}
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-sm btn-primary w-100">
                                        <i class="fas fa-cart-plus me-1"></i>Thêm giỏ
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center">
                {{ $products->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
