<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CycleVerse Signup</title>

  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" />
  <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #e1f7f5, #ffffff);
    }

    .signup-container {
      min-height: 100vh;
    }

    .illustration {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      height: 100vh;
    }

    .illustration img {
      max-width: 100%;
      height: auto;
    }

    .signup-form {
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

    @media (max-width: 768px) {
      .illustration {
        display: none;
      }
    }
  </style>
</head>

<body>

  <div class="container-fluid signup-container">
    <div class="row">
      <!-- Left: Illustration -->
      <div class="col-md-6 illustration">
        <img src="{{ asset('images/undraw_ride-a-bicycle_oozn.svg') }}" alt="Bike Illustration" class="hero-img" />
      </div>

      <!-- Right: Signup Form -->
      <div class="col-md-6 d-flex align-items-center justify-content-center">
        <div class="signup-form w-100" style="max-width: 550px;">
          <h2 class="mb-4 text-center text-primary fw-bold">Create Your Account</h2>

          <form action="{{ route('sign_up') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Full Name -->
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" name="name" id="name"
                class="form-control shadow-sm @error('name') is-invalid @enderror" placeholder="shihans patel"
                value="{{ old('name') }}" />
              @error('name')
                <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
              @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" name="email" id="email"
                class="form-control shadow-sm @error('email') is-invalid @enderror" placeholder="you@example.com"
                value="{{ old('email') }}" />
              @error('email')
                <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
              @enderror
            </div>

            <!-- Phone -->
            <div class="mb-3">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="tel" name="phone" id="phone"
                class="form-control shadow-sm @error('phone') is-invalid @enderror" placeholder="+91 9876543210"
                value="{{ old('phone') }}" />
              @error('phone')
                <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
              @enderror
            </div>

            <!-- Address -->
            <div class="mb-3">
              <label for="address" class="form-label">Address</label>
              <textarea name="address" id="address" rows="2"
                class="form-control shadow-sm @error('address') is-invalid @enderror"
                placeholder="123, Street Name, Area">{{ old('address') }}</textarea>
              @error('address')
                <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
              @enderror
            </div>

            <!-- City and State -->
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="city" class="form-label">City</label>
                <input type="text" name="city" id="city"
                  class="form-control shadow-sm @error('city') is-invalid @enderror" placeholder="City"
                  value="{{ old('city') }}" />
                @error('city')
                  <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label for="state" class="form-label">State</label>
                <input type="text" name="state" id="state"
                  class="form-control shadow-sm @error('state') is-invalid @enderror" placeholder="State"
                  value="{{ old('state') }}" />
                @error('state')
                  <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- PIN Code -->
            <div class="mb-3">
              <label for="pincode" class="form-label">PIN Code</label>
              <input type="text" name="pincode" id="pincode"
                class="form-control shadow-sm @error('pincode') is-invalid @enderror" placeholder="123456"
                value="{{ old('pincode') }}" />
              @error('pincode')
                <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
              @enderror
            </div>

            <!-- Gender -->
            <div class="mb-3">
              <label class="form-label d-block">Gender</label>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" id="gender_male" value="male"
                  {{ old('gender') == 'male' ? 'checked' : '' }} />
                <label class="form-check-label" for="gender_male">Male</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" id="gender_female" value="female"
                  {{ old('gender') == 'female' ? 'checked' : '' }} />
                <label class="form-check-label" for="gender_female">Female</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" id="gender_other" value="other"
                  {{ old('gender') == 'other' ? 'checked' : '' }} />
                <label class="form-check-label" for="gender_other">Other</label>
              </div>
              @error('gender')
                <div class="text-danger d-block mt-1 fst-italic small fw-bold">{{ $message }}</div>
              @enderror
            </div>

            <!-- Profile Picture -->
            <div class="mb-3">
              <label for="profile" class="form-label">Profile Picture</label>
              <input type="file" name="profile" id="profile"
                class="form-control shadow-sm @error('profile') is-invalid @enderror" accept="image/*" />
              @error('profile')
                <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
              @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="password" id="password"
                class="form-control shadow-sm @error('password') is-invalid @enderror" placeholder="••••••••" />
              @error('password')
                <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
              @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
              <label for="password_confirmation" class="form-label">Confirm Password</label>
              <input type="password" name="password_confirmation" id="password_confirmation"
                class="form-control shadow-sm @error('password_confirmation') is-invalid @enderror" placeholder="••••••••" />
              @error('password_confirmation')
                <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
              @enderror
            </div>

            <!-- Submit -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg">Sign Up</button>
            </div>
          </form>

          <p class="mt-4 mb-0 text-center text-muted">
            Already have an account? <a href="{{ url('/login') }}" class="text-primary">Login</a>
          </p>
        </div>
      </div>
    </div>
  </div>

</body>

</html>
