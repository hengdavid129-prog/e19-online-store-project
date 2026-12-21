<nav class="navbar navbar-expand-lg shop-navbar">
    <div class="container">
        <a class="navbar-brand" href="/">
            <div class="d-inline-block bg-primary text-light rounded rounded-1 px-2 py-1">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            My Store
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @guest
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link">
                            <i class="fa-solid fa-user"></i> Sign in
                        </a>
                    </li>
                @endguest
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-regular fa-user"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-item">
                                <h6>
                                    {{ auth()->user()->firstname }} {{ auth()->user()->lastname }} <br>
                                    <span class="text-dark text-opacity-50">{{ auth()->user()->email }}</span>
                                </h6>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            @can('access-admin')
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fa-solid fa-table-cells-large me-2"></i>Admin panel
                                    </a>
                                </li>
                            @endcan
                            <li>
                                <a class="dropdown-item" href="{{ route('orders.index') }}">
                                    <i class="fa-solid fa-file-invoice me-2"></i>My Order
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fa-solid fa-user me-2"></i> My Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('addresses.index') }}">
                                    <i class="fa-solid fa-location-dot me-2"></i>My Addresses
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item">
                                        <i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Sign out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
                <li class="nav-item">
                    @php
                        $cartCount = auth()->user()?->cart?->cartItems()->sum('quantity') ?? 0
                    @endphp
                    <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                        <i class="fa-solid fa-cart-shopping"></i>
                        @if ($cartCount > 0)
                            <span class="position-absolute top-25 start-100 translate-middle badge rounded-pill bg-primary">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                </li>
            </ul>
            <form method="GET" action="{{ route('shop') }}" class="d-flex w-50" role="search">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input class="form-control me-2" type="search" name="search" placeholder="Search" aria-label="Search"
                    value="{{ request('search') }}" />
                <button type="submit" class="btn btn-outline-primary">Search</button>
            </form>
        </div> 
    </div>
</nav>
