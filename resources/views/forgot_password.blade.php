<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CycleVerse - Forgot Password</title>

    <!-- Bootstrap -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #e1f7f5, #ffffff);
        }

        .forgot-container {
            min-height: 100vh;
        }

        .illustration {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .illustration img {
            max-width: 100%;
            height: auto;
            margin-top: 100px;
        }

        .forgot-form {
            padding: 2rem;
        }

        .form-control {
            border-radius: 0.75rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .btn-primary {
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0d6efd;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .text-danger {
            font-size: 0.875rem;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container-fluid forgot-container">
        <div class="row">
            <!-- Left: Illustration -->
            <div class="col-md-6 illustration">
                <img src="{{ asset('images/undraw_ride-a-bicycle_oozn.svg') }}" alt="Forgot Password Illustration">
            </div>

            <!-- Right: Forgot Password Form -->
            <div class="col-md-6 d-flex align-items-center justify-content-center">
                <div class="forgot-form w-100" style="max-width: 400px;">
                    <h2 class="mb-4 text-center text-primary fw-bold">Forgot Password</h2>
                    <p class="text-center text-muted mb-4">Enter your registered email and we’ll send you an OTP to reset your password.</p>

                    <!-- Success & Error Alerts -->
                    @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <!-- Forgot Password Form -->
                    <form action="{{ route('forgot.password') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control shadow-sm @error('email') is-invalid @enderror"
                                id="email" placeholder="abc.patel@example.com" required>
                            @error('email')
                            <div class="text-danger mt-1 fst-italic small fw-bold">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Send OTP</button>
                        </div>
                    </form>

                    <p class="mt-4 mb-0 text-center text-muted">
                        Remember your password? <a href="{{ url('/login') }}" class="text-primary">Back to Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>