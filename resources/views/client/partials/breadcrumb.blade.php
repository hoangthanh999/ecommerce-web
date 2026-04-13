<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm small">
        <li class="breadcrumb-item">
            <a href="{{ route('client.home') }}" class="text-primary text-decoration-none">Trang chủ</a>
        </li>

        {{-- Nếu là trang chi tiết sản phẩm --}}
        @if (isset($product))
            @if (isset($product->category) && $product->category->parent)
                <li class="breadcrumb-item">
                    <a class="text-primary text-decoration-none"
                        href="{{ route('client.category.show', $product->category->parent->cateid) }}">
                        {{ $product->category->parent->catename }}
                    </a>
                </li>
            @endif

            @if (isset($product->category))
                <li class="breadcrumb-item">
                    <a class="text-primary text-decoration-none"
                        href="{{ route('client.category.show', $product->category->cateid) }}">
                        {{ $product->category->catename }}
                    </a>
                </li>
            @endif

            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">
                {{ $product->proname }}
            </li>

            {{-- Nếu là trang danh mục --}}
        @elseif(isset($category))
            @if ($category->parent)
                <li class="breadcrumb-item">
                    <a class="text-primary text-decoration-none"
                        href="{{ route('client.category.show', $category->parent->cateid) }}">
                        {{ $category->parent->catename }}
                    </a>
                </li>
            @endif

            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">
                {{ $category->catename }}
            </li>
        @endif
    </ol>
</nav>
