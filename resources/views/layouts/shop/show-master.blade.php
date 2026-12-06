<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'My Store')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/css/shop.css', 'resources/js/app.js'])
    @yield('style')
</head>

<body class="d-flex flex-column min-vh-100" style="background-color: rgb(254, 254, 254)">
    <nav class="navbar navbar-expand-lg shop-navbar">
        <div class="container">
            <a type="button" href="{{ route('shop') }}" class="navbar-brand border-0 bg-transparent">
              <i class="fa-solid fa-angle-left"></i>  
              <span>My Store</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item" style="cursor: pointer">
                        @php
                            $cartCount = auth()->user()?->cart?->cartItems()->sum('quantity') ?? 0;
                        @endphp
                        <a class="nav-link fs-5 position-relative" href="{{ route('cart.index') }}">
                            <i class="fa-solid fa-cart-shopping"></i>
                            @if ($cartCount > 0)
                                <span class="position-absolute top-25 start-100 translate-middle badge rounded-pill bg-primary">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <div class="container">
            @yield('content')
        </div>
    </main>

    @stack('script')
    @yield('script')

    @if (session('success'))
        <script type="module">
            toast(@json(session('success')))
        </script>
    @endif
    @if (session('message'))
        <script type="module">
            toast(@json(session('message')))
        </script>
    @endif
    @if (session('error'))
        <script type="module">
            toast(@json(session('error')), 'error')
        </script>
    @endif
</body>

</html>
