<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'CycleHevan')</title>

    <!-- Icons & Bootstrap -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}" defer></script>

    <style>
        body {
            background: linear-gradient(to right, #f9f9f9, #e1f7f5);
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background-color: #ffffffd9;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .hero-section {
            background: linear-gradient(to right, #f5f7fa, #c3ecf5);
            padding: 60px 0;
        }

        .hero-img {
            max-width: 100%;
            height: auto;
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        footer {
            background-color: #f1f1f1;
            padding: 30px 0;
            text-align: center;
        }

        .badge-custom {
            font-size: 0.75rem;
            padding: 0.3em 0.5em;
            border-radius: 50%;
            vertical-align: top;
        }
    </style>
</head>

<body>
    @php
        // ✅ Safe defaults so no "Undefined variable" error
        $categories = $categories ?? \App\Models\Category::all();
        $cartCount = collect(session('cart', []))->sum('quantity');
        $wishlistCount = collect(session('wishlist', []))->count();
    @endphp

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ url('/home') }}">CycleHevan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAfterLogin">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarAfterLogin">
                <ul class="navbar-nav align-items-center">

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/home') }}">Home</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="bicyclesDropdown" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            Bicycles
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="bicyclesDropdown">
                            @foreach($categories as $category)
                                <li>
                                    <a class="dropdown-item" href="{{ route('afterlogin.category.show', $category->slug) }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="{{ url('/cart') }}">Cart</a></li>


                    <li class="nav-item"><a class="nav-link" href="{{ url('/wishlist') }}">wishlist</a></li>


                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('contact') }}">Contact Us</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/order_history') }}">Order History</a>
                    </li>

                    <!-- Profile Dropdown -->
                    <li class="nav-item dropdown nav-profile ms-3">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="{{ asset('images/undraw_bike-ride_ba0o.svg') }}"
                                 class="rounded-circle" width="40" height="40">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ url('/profile') }}">My Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ url('/') }}">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    @yield('content')

    <!-- Footer -->
    <footer>
        <div class="container">
            <p class="text-muted mb-1">© 2025 CycleVerse. All rights reserved.</p>
            <small>Made with ❤️ for bike lovers</small>
        </div>
    </footer>
</body>
</html>
