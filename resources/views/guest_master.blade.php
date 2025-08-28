<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CycleHevan</title>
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
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">CycleHevan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAfterLogin">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarAfterLogin">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="bicyclesDropdown"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Bicycles
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="bicyclesDropdown">
                            @forelse($categories as $category)
                            <li>
                                <a class="dropdown-item" href="{{ url('category/'.$category->id) }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                            @empty
                            <li><span class="dropdown-item-text text-muted">No categories</span></li>
                            @endforelse
                        </ul>

                    </li>

                    <li class="nav-item"><a class="nav-link active" href="{{ url('contact') }}">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ url('/login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ url('/sign-up') }}">Sign Up</a></li>
                </ul>
            </div>
        </div>
    </nav>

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