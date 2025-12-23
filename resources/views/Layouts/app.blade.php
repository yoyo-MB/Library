<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Bookory | Online Bookstore')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fb;
        }

        .brand-font {
            font-family: 'Playfair Display', serif;
        }

        .navbar {
            backdrop-filter: blur(10px);
        }

        .nav-link {
            font-weight: 500;
        }

        .cart-badge {
            position: absolute;
            top: 0;
            right: -6px;
            font-size: 0.7rem;
        }

        footer {
            background: #1c1f26;
            color: #bbb;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark fixed-top bg-dark bg-opacity-75 shadow-sm">
    <div class="container">

        {{-- LOGO --}}
        <a class="navbar-brand brand-font fw-bold fs-4" href="{{ route('home.index') }}">
            Bookory
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div id="nav" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-center gap-3">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home.index') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.book.index') }}">Books</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home.about') }}">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home.contact') }}">Contact</a>
                </li>

                {{-- 🛒 CART --}}
                <li class="nav-item position-relative">
                    <a class="nav-link position-relative" href="{{ route('user.cart.index') }}">
                        <i class="bi bi-cart3 fs-5"></i>

                        @auth('web')
                            @php
                                $cartCount = \App\Models\Cart::where('userId', auth('web')->id())->count();
                            @endphp

                            @if($cartCount > 0)
                                <span class="badge bg-danger rounded-pill cart-badge">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        @endauth
                    </a>
                </li>

                {{-- ACCOUNT --}}
                <li class="nav-item dropdown">
                    @auth('web')
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-1"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i>
                            {{ auth('web')->user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li>
                                <a class="dropdown-item" href="{{ route('orders.index') }}">
                                    <i class="bi bi-bag-check me-2"></i>
                                    My Orders
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('user.logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    @else
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-1"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i>
                            Account
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li>
                                <a class="dropdown-item" href="{{ route('user.login') }}">Login</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('user.register') }}">Register</a>
                            </li>
                        </ul>
                    @endauth
                </li>

            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1" style="margin-top: 90px;">
    @yield('content')
</main>

<footer class="py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">
            © {{ date('Y') }} Bookory — Crafted for book lovers
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
