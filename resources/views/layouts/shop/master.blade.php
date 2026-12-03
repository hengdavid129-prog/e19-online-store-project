<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'My Store')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/css/shop.css', 'resources/js/app.js'])
    @yield('style')
</head>

<body class="d-flex flex-column min-vh-100">
    @include('layouts.shop.navbar')

    <main class="flex-grow-1">
        <div class="container py-4">
            @yield('content')
        </div>
    </main>

    @include('layouts.shop.footer')

    @stack('script')
    @yield('script')

    @if (session('success'))
        <script type="module">toast(@json(session('success')))</script>
    @endif
    @if (session('message'))
        <script type="module">toast(@json(session('message')))</script>
    @endif
    @if (session('error'))
        <script type="module">toast(@json(session('error')), 'error')</script>
    @endif
</body>

</html>
