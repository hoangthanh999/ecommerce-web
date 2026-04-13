<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>

    <!-- Bootstrap CSS (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS riêng của bạn -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #f3f3f3;
        }

        .container.py-5 {
            background: #fff;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        img {
            border: 2px solid rgba(255, 0, 0, 0.5);
            box-shadow: 0 4px 12px rgba(255, 0, 0, 0.3);
            border-radius: 4px;
        }

        .thumb-img {
            border: 2px solid rgba(255, 0, 0, 0.5);
            box-shadow: 0 2px 6px rgba(255, 0, 0, 0.3);
        }

        .scrollable-menu {
            max-height: calc(5 * 2.5rem);
            overflow-y: auto;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
            transition: all 0.3s ease-in-out;
        }

        .card-title a:hover {
            color: #007bff;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .category-box {
            width: 110px;
            transition: transform 0.2s ease-in-out;
        }

        .category-box:hover {
            transform: translateY(-4px);
            color: #007bff;
        }

        .category-img-wrapper {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            overflow: hidden;
            margin: 0 auto;
            background-color: #f9f9f9;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .category-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- NHẤT ĐỊNH chỉ include một lần --}}
    @include('client.partials.nav')
    @if (View::hasSection('breadcrumb'))
        @yield('breadcrumb')
    @endif

    {{-- Hiện thông báo success --}}
    <x-alertclient type="success" :message="session('success')" />

    {{-- Hiện thông báo lỗi validation --}}
    @foreach ($errors->all() as $err)
        <x-alertclient type="danger" :message="$err" />
    @endforeach


    <main class="py-4">
        @yield('content')
    </main>
    @include('client.partials.footer')
    <!-- Bootstrap JS (Chỉ 1 lần, trước </body>) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>

</html>
