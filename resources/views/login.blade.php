<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CycleVerse Login</title>

  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>


  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #e1f7f5, #ffffff);
    }

    .login-container {
      min-height: 100vh;
    }

    .illustration {
      /* background: linear-gradient(to bottom right, #c3ecf5, #f5f7fa); */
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

    .login-form {
      padding: 2rem;
    }

    .form-control {
      border-radius: 0.75rem;
    }

    .form-control:focus {
      box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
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

    /* @media (max-width: 768px) {
      .illustration {
        display: none;
      }
    } */
  </style>
</head>

<body>

  <div class="container-fluid login-container">
    <div class="row">
      <!-- Left: Illustration -->
      <div class="col-md-6 illustration">
        <img src="{{ asset('images/undraw_ride-a-bicycle_oozn.svg') }}" alt="Bike Image" class="hero-img">
      </div>

      <!-- Right: Login Form -->
      <div class="col-md-6 d-flex align-items-center justify-content-center">
        <div class="login-form w-100" style="max-width: 400px;">
          <h2 class="mb-4 text-center text-primary fw-bold">Welcome Back</h2>
          <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" name="email" class="form-control shadow-sm @error('email') is-invalid @enderror"
                id="email" placeholder="you@example.com" value="{{ old('email') }}" >
              @error('email')
              <div class="invalid-feedback fst-italic small fw-bold">
                {{ $message }}
              </div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="password" class="form-label d-flex justify-content-between">
                <span>Password</span>
                <a href="{{url('/forgot-password')}}" class="text-decoration-none small text-primary">Forgot?</a>
              </label>
              <input type="password" name="password" class="form-control shadow-sm @error('password') is-invalid @enderror"
                id="password" placeholder="••••••••" >
              @error('password')
              <div class="invalid-feedback fst-italic small fw-bold">
                {{ $message }}
              </div>
              @enderror
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg">Login</button>
            </div>
          </form>


          <p class="mt-4 mb-0 text-center text-muted">
            Don't have an account? <a href="{{url('/sign-up')}}" class="text-primary">Sign Up</a>
          </p>
        </div>
      </div>
    </div>
  </div>

</body>

</html>