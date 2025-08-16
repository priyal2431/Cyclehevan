<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us - CycleVerse</title>

  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #e1f7f5, #ffffff);
    }

    .contact-container {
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

    .contact-form {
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

    @media (max-width: 768px) {
      .illustration {
        display: none;
      }
    }
  </style>
</head>

<body>

  <div class="container-fluid contact-container">
    <div class="row">
      <!-- Left: Illustration -->
      <div class="col-md-6 illustration">
        <img src="images/undraw_ride-a-bicycle_oozn.svg" alt="Contact Illustration">
      </div>

      <!-- Right: Contact Form -->
      <div class="col-md-6 d-flex align-items-center justify-content-center">
        <div class="contact-form w-100" style="max-width: 550px;">
          <h2 class="mb-4 text-center text-primary fw-bold">Get in Touch</h2>

          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          <form action="{{ route('contact.store') }}" method="POST">
            @csrf

            <!-- Name -->
            <div class="mb-3">
              <label for="name" class="form-label">Your Name</label>
              <input type="text" name="name" id="name"
                class="form-control shadow-sm @error('name') is-invalid @enderror"
                placeholder="e.g. Shihans Patel">
              @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" name="email" id="email"
                class="form-control shadow-sm @error('email') is-invalid @enderror"
                placeholder="you@example.com">
              @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Subject -->
            <div class="mb-3">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" name="subject" id="subject"
                class="form-control shadow-sm @error('subject') is-invalid @enderror"
                placeholder="Reason for contacting us">
              @error('subject')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Message -->
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea name="message" id="message" rows="4"
                class="form-control shadow-sm @error('message') is-invalid @enderror"
                placeholder="Write your message here..."></textarea>
              @error('message')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Submit -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>

</html>
