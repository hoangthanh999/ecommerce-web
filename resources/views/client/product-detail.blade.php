@extends('layout.client')

@section('title', $product->proname)
@section('breadcrumb')
    @include('client.partials.breadcrumb', ['product' => $product])
@endsection
@section('content')


    <div class="container py-5">
        <div class="row gx-5">
            {{-- Carousel sản phẩm --}}
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

            <div class="container py-5 animate__animated animate__fadeIn">
                <div class="row gx-5">
                    <!-- Carousel -->
                    <div class="col-lg-5 mb-4">
                        <div id="productCarousel" class="carousel slide border rounded shadow-sm" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="{{ asset('storage/products/' . $product->image) }}"
                                        class="d-block w-100 rounded-top" style="object-fit: cover; height: 400px;"
                                        alt="{{ $product->proname }}">
                                </div>
                                @foreach ($product->images as $img)
                                    <div class="carousel-item">
                                        <img src="{{ asset('storage/products/' . $img->filename) }}"
                                            class="d-block w-100 rounded-top" style="object-fit: cover; height: 400px;"
                                            alt="{{ $product->proname }}">
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#productCarousel"
                                data-bs-slide="next">
                                <span class="carouslel-control-next-icon"></span>
                            </button>
                        </div>

                        <div class="d-flex justify-content-center mt-3 flex-wrap gap-2">
                            <img src="{{ asset('storage/products/' . $product->image) }}"
                                class="thumb-img border rounded shadow-sm"
                                style="width:75px;height:75px;object-fit:cover;cursor:pointer"
                                data-bs-target="#productCarousel" data-bs-slide-to="0">
                            @foreach ($product->images as $idx => $img)
                                <img src="{{ asset('storage/products/' . $img->filename) }}"
                                    class="thumb-img border rounded shadow-sm"
                                    style="width:75px;height:75px;object-fit:cover;cursor:pointer"
                                    data-bs-target="#productCarousel" data-bs-slide-to="{{ $idx + 1 }}">
                            @endforeach
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="col-lg-7">
                        <h2 class="fw-bold">{{ $product->proname }}</h2>
                        <div class="mb-3">
                            <span class="badge bg-danger fs-5 px-3 py-2">{{ number_format($product->price) }}₫</span>
                            <span
                                class="ms-3 text-muted text-decoration-line-through">{{ number_format($product->price + 100000) }}₫</span>
                            <span class="badge bg-success ms-2">Giảm 10%</span>
                        </div>

                        <div class="product-rating mb-3">
                            <i class="fa-solid fa-star text-warning"></i>
                            <i class="fa-solid fa-star text-warning"></i>
                            <i class="fa-solid fa-star text-warning"></i>
                            <i class="fa-solid fa-star text-warning"></i>
                            <i class="fa-regular fa-star text-warning"></i>
                            <span class="ms-2">(34 đánh giá)</span>
                        </div>

                        <ul class="list-unstyled mb-4">
                            <li><strong>Thương hiệu:</strong> {{ $product->brand->brandname ?? 'N/A' }}</li>
                            <li><strong>Danh mục:</strong> {{ $product->category->catename ?? 'N/A' }}</li>
                            <li><strong>Tình trạng:</strong> {!! $product->status
                                ? '<span class="text-success">Còn hàng</span>'
                                : '<span class="text-danger">Hết hàng</span>' !!}</li>
                        </ul>

                        <div class="mb-3">
                            <label for="quantity" class="form-label"><strong>Số lượng:</strong></label>
                            <div class="input-group" style="width: 160px;">
                                <button class="btn btn-outline-secondary" id="decQty" type="button">−</button>
                                <input type="text" name="quantity" id="quantity" class="form-control text-center"
                                    value="1" min="1">
                                <button class="btn btn-outline-secondary" id="incQty" type="button">+</button>
                            </div>
                        </div>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" id="quantityHidden" value="1">
                            <button class="btn btn-primary btn-lg px-4 animate__animated animate__pulse">
                                <i class="fa-solid fa-cart-plus me-2"></i>Thêm vào giỏ hàng
                            </button>
                        </form>

                        <div class="mt-4 d-flex gap-2">
                            <a href="#" class="btn btn-outline-primary btn-sm"><i class="fab fa-facebook-f"></i>
                                Facebook</a>
                            <a href="#" class="btn btn-outline-info btn-sm"><i class="fab fa-twitter"></i> Twitter</a>
                            <a href="#" class="btn btn-outline-danger btn-sm"><i class="fab fa-pinterest"></i>
                                Pinterest</a>
                        </div>

                        <hr class="my-4">
                        <h4 class="fw-semibold">Mô tả sản phẩm</h4>
                        <p class="text-muted">{{ $product->description }}</p>
                    </div>
                </div>
            </div>

            {{-- Thông tin sản phẩm --}}

            {{-- ==== Sản phẩm liên quan ==== --}}
            @if ($relatedProducts->count())
                <div class="mt-5">
                    <h4 class="mb-4 fw-bold text-primary">🛒 Sản phẩm liên quan</h4>
                    <div class="row g-4">
                        @foreach ($relatedProducts as $item)
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="card h-100 border-0 shadow-sm position-relative">
                                    <a href="{{ route('product.detail', $item->id) }}">
                                        <img src="{{ asset('storage/products/' . $item->image) }}" class="card-img-top"
                                            alt="{{ $item->proname }}"
                                            style="height: 220px; object-fit: cover; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                                    </a>
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title fw-semibold text-truncate" title="{{ $item->proname }}">
                                            <a href="{{ route('product.detail', $item->id) }}"
                                                class="text-decoration-none text-dark">
                                                {{ $item->proname }}
                                            </a>
                                        </h6>
                                        <p class="text-danger fw-bold mb-2">{{ number_format($item->price) }}₫</p>
                                        <div class="mt-auto d-grid gap-2">
                                            <a href="{{ route('product.detail', $item->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye me-1"></i> Chi tiết
                                            </a>
                                            <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-cart-plus me-1"></i> Thêm giỏ
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    @endsection

    @push('scripts')
        <script>
            const qtyInput = document.getElementById('quantity');
            const hiddenQty = document.getElementById('quantityHidden');

            document.getElementById('decQty').addEventListener('click', () => {
                let val = Math.max(1, parseInt(qtyInput.value) - 1);
                qtyInput.value = val;
                hiddenQty.value = val;
            });

            document.getElementById('incQty').addEventListener('click', () => {
                let val = parseInt(qtyInput.value) + 1;
                qtyInput.value = val;
                hiddenQty.value = val;
            });

            qtyInput.addEventListener('input', () => {
                hiddenQty.value = qtyInput.value;
            });
        </script>
    @endpush
