<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('client.home') }}">
            <i class="fas fa-store"></i> Shop HT
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                {{-- Danh mục --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="categoryDropdown" role="button"
                        data-bs-toggle="dropdown">
                        <i class="fas fa-list"></i> Danh mục
                    </a>
                    <ul class="dropdown-menu scrollable-menu" aria-labelledby="categoryDropdown">
                        @foreach ($categories as $cat)
                            <li>
                                <a class="dropdown-item{{ request()->cateid == $cat->cateid ? ' active' : '' }}"
                                    href="{{ route('client.category.show', $cat->cateid) }}">
                                    <i class="fas fa-caret-right text-muted me-1"></i>
                                    {{ $cat->catename }}
                                    @if (isset($cat->products_count))
                                        <span class="badge bg-secondary float-end">{{ $cat->products_count }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link" href="{{ route('client.home') }}"><i
                            class="fas fa-home me-1"></i>Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-boxes-stacked me-1"></i>Sản
                        phẩm</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-users me-1"></i>Giới thiệu</a>
                </li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-envelope me-1"></i>Liên hệ</a>
                </li>
            </ul>

            {{-- Tìm kiếm --}}
            <form class="d-flex me-3" action="{{ route('client.search') }}" method="GET">
                <input class="form-control me-2 border-0 shadow-sm" type="search" name="keyword"
                    placeholder="Tìm sản phẩm..." value="{{ request('keyword') }}">
                <button class="btn btn-outline-light shadow-sm" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            {{-- Giỏ hàng --}}
            <ul class="navbar-nav">
                <li class="nav-item position-relative">
                    <a class="nav-link" href="{{ route('cart.index') }}">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        @if ($cartCount > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                </li>
            </ul>
            {{-- Nếu đã đăng nhập --}}
            @auth
                <ul class="navbar-nav ms-3">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->fullname }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="#">Thông tin cá nhân</a></li>
                            <li><a class="dropdown-item" href="#">Đơn hàng</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Đăng xuất</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            @endauth

            {{-- Nếu chưa đăng nhập --}}
            @guest
                <ul class="navbar-nav ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('ad.login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i> Đăng nhập
                        </a>
                    </li>

                </ul>
            @endguest

        </div>
    </div>
</nav>


{{-- BANNER --}}

<div id="carouselBanner" class="carousel slide mb-4" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach ($banners as $key => $banner)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}" data-bs-interval="2000">
                <img src="{{ asset($banner->image) }}" class="d-block w-100" style="height: 300px;"
                    alt="{{ $banner->title }}">
                @if ($banner->title || $banner->subtitle)
                    <div class="carousel-caption d-none d-md-block">
                        <h5>{{ $banner->title }}</h5>
                        <p>{{ $banner->subtitle }}</p>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanner" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselBanner" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
