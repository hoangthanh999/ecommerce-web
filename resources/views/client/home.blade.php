@extends('layout.client') <!-- layout riêng cho Client -->

@section('title', 'Trang chủ')

@section('content')

    <div class="bg-white px-4 py-4 rounded shadow-sm mb-4">
        <h5 class="fw-bold mb-4">🔥 Danh mục nổi bật</h5>
        <div class="d-flex flex-wrap justify-content-center gap-4">
            @foreach ($categories as $cat)
                <a href="{{ route('client.category.show', $cat->cateid) }}"
                    class="text-decoration-none text-dark text-center category-box">
                    <div class="category-img-wrapper mb-2">
                        <img src="{{ asset('storage/' . $cat->image) }}" alt="{{ $cat->catename }}" class="img-fluid">
                    </div>
                    <small class="fw-semibold d-block">{{ $cat->catename }}</small>
                </a>
            @endforeach
        </div>
    </div>



    <div class="container mt-4">
        <h4 class="mb-4 fw-bold text-primary">✨ Sản phẩm mới nhất</h4>

        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100 shadow-sm border-0 rounded-4">
                        {{-- Ảnh sản phẩm --}}
                        <a href="{{ route('product.detail', $product->id) }}">
                            <img src="{{ asset('storage/products/' . $product->image) }}"
                                class="card-img-top img-fluid rounded-top"
                                style="height: 200px; object-fit: cover; transition: transform 0.3s;"
                                onmouseover="this.style.transform='scale(1.05)'"
                                onmouseout="this.style.transform='scale(1)'" alt="{{ $product->proname }}">
                        </a>

                        <div class="card-body d-flex flex-column">
                            {{-- Tên sản phẩm --}}
                            <h6 class="card-title mb-2 fw-semibold">
                                <a href="{{ route('product.detail', $product->id) }}"
                                    class="text-decoration-none text-dark">
                                    {{ $product->proname }}
                                </a>
                            </h6>

                            {{-- Giá --}}
                            <p class="card-text text-danger fw-bold mb-3">
                                {{ number_format($product->price) }} đ
                            </p>

                            {{-- Nút Chi tiết + Thêm giỏ --}}
                            <div class="mt-auto">
                                <a href="{{ route('product.detail', $product->id) }}"
                                    class="btn btn-outline-primary btn-sm w-100 mb-2">
                                    <i class="fas fa-eye me-1"></i> Xem chi tiết
                                </a>

                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                        <i class="fas fa-cart-plus me-1"></i> Thêm vào giỏ
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>


@endsection
